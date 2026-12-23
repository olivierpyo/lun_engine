<?php 
	$LUN_PATH = "../";
	//$LUN_PATH = "https://olivierpyo.com/lun_engine/1.2/";
?>

<!doctype html>
<html>
	<head>
		<title>Ray tracing</title>
		<link rel="icon" type="image/x-icon" href="favicon.png">
		<link rel="stylesheet" href="<?php echo $LUN_PATH; ?>lun.css">
	</head>
	<script src="<?php echo $LUN_PATH; ?>lun.js"></script>
	<?php require $LUN_PATH . "body.php";?>
</html>

<div id="shader_warning" style="position:fixed;top:5vh;left:0;width:100vw;text-align:center;color:white;font-size:32px;font-family:arial;">Compiling shaders ...<br>(It will freeze few seconds, this is normal)<br><br><span id="shader_percent">--- 0% ---</span></div>

<script id="_10_skybox_v" type="shader"><?php require "shader/10_skybox.vert";?></script>
<script id="_10_skybox_f" type="shader"><?php require "shader/10_skybox.frag";?></script>
<script id="_17_fullscreen_v" type="shader"><?php require "shader/17_fullscreen.vert";?></script>
<script id="_17_fullscreen_f" type="shader"><?php require "shader/17_fullscreen.frag";?></script>

<script id="_21_rtx1_v" type="shader"><?php require "shader/21_rtx1.vert";?></script>
<script id="_21_rtx1_f" type="shader"><?php require "shader/21_rtx1.frag";?></script>
<script id="_21_rtx2_v" type="shader"><?php require "shader/21_rtx2.vert";?></script>
<script id="_21_rtx2_f" type="shader"><?php require "shader/21_rtx2.frag";?></script>
<script id="_21_rtx3_v" type="shader"><?php require "shader/21_rtx3.vert";?></script>
<script id="_21_rtx3_f" type="shader"><?php require "shader/21_rtx3.frag";?></script>
<script id="_21_rtx4_v" type="shader"><?php require "shader/21_rtx4.vert";?></script>
<script id="_21_rtx4_f" type="shader"><?php require "shader/21_rtx4.frag";?></script>

<script>
<?php require $LUN_PATH . "variables.js";?>

var camera = new Camera();
var previous_position = [0,0,0];

var shader = new Shader();
var shaders = [];
for(var i = 1; i <= 5; i++) {
	shaders[i-1] = new Shader();
}
var shader_skybox = new Shader();
var shader_fullscreen = new Shader();
var renderer = new Renderer();
var renderer_skybox = new Renderer();
var obj = new Obj();
var texture_skybox = new TextureCubeMap();
var fbuffer1 = new FBuffer(); //view_width, view_height, gl.RGB, gl.RGB);
var fbuffer2 = new FBuffer(); //view_width, view_height, gl.RGB, gl.RGB);
var active_fbuffer = 1;

var spp = 1;
var is_accumulation = true;
var accumulation = 0;
var frame = 0;
var is_clamp = true;
var ambient = 1.0;
var light = 0.25;
var reflection_roughness = 0.65;
var bounces = 5;
var transparency = 1.0;

var mode = 4;

var gui = new Gui("Ray tracing");
gui.begin();
gui.value("FPS : ", fps, "fps");
//gui.button("Reload shaders", "loadShaders();");

gui.space();
gui.section("Mode");
gui.radio("mode", "Base", "select(1);");
gui.radio("mode", "Stochastic", "select(2);");
gui.radio("mode", "Path tracing (no reflexion)", "select(3);");
gui.radio("mode", "Path tracing", "select(4);", true);

gui.space();
gui.section("Rays");
gui.checkbox("Accumulation", is_accumulation, "is_accumulation", "accumulation = 0;");
gui.sliderInt("Sample per pixel", spp, "spp", 1, 5, 1, "accumulation = 0;");
//gui.checkbox("Clamp", is_clamp, "is_clamp", "accumulation = 0;");

gui.space();
gui.section("Light");
gui.slider("Ambient", ambient, "ambient", 0, 1, 0.001, "accumulation = 0;");
gui.slider("Blinn-Phong", light, "light", 0, 1, 0.001, "accumulation = 0;");

gui.space();
gui.section("Reflection");
gui.slider("Intensity", transparency, "transparency", 0, 1, 0.001, "accumulation = 0;");
gui.slider("Roughness", reflection_roughness, "reflection_roughness", 0, 1, 0.001, "accumulation = 0;");
gui.sliderInt("Max bounces", bounces, "bounces", 0, 5, 1, "accumulation = 0;");


//gui.button("Stochastic recursive", "select(4);");
//gui.sliderInt("Precision N^2", mode_4_N, "mode_4_N", 1, 10, 1);
//gui.button("Path tracing", "select(5);");
//gui.sliderInt("Precision N^2", mode_5_N, "mode_5_N", 1, 10, 1);

/*gui.section("Water");
gui.slider("Water level", waterLevel, "waterLevel", -0.1, 0.1, 0.001);
gui.slider("Wave distorsion", wave_distorsion, "wave_distorsion", 0, 1, 0.001);
gui.texture(fbuffer.texture, 256);*/

gui.space();
gui.section("Camera");
gui.multiText([
	"- <strong>WASD</strong> to move on XZ plan",
	"- <strong>Space</strong> and <strong>Ctrl</strong> to move on Y axis",
	"- Hold <strong>Shift</strong> for faster movement",
	"- <strong>Left mouse</strong> button for gyroscope (Y oriented)",
	"- <strong>Mouse wheel</strong> for distance (3rd person only)",
	"- <strong>C</strong> for quick zoom",
	"- <strong>F2</strong> to show/hide UI",
	"- <strong>F11</strong> for navigator fullscreen"
]);
gui.button("Move to center", "camera.move(0, 0, 0); accumulation = 0;");
gui.button("1st person", "camera.set1stPersonMode();", "accumulation = 0;");
gui.button("3rd person", "camera.set3rdPersonMode();", "accumulation = 0;");
gui.slider("fov", camera.fov, "camera.fov", 1.0, 100.0, 1, "accumulation = 0;");

gui.end();

// --- ALL THAT IS INCLUDED IN LOADING BAR ---
texture_skybox.load(512, [
	"./resources/skybox/left.jpg",
	"./resources/skybox/right.jpg",
	"./resources/skybox/top.jpg",
	"./resources/skybox/bottom.jpg",
	"./resources/skybox/front.jpg",
	"./resources/skybox/back.jpg"
]);
/*texture_skybox.load(512, [
	"./resources/systeme_solaire/skybox/skybox_milky_way_1k.png",
	"./resources/systeme_solaire/skybox/skybox_milky_way_1k.png",
	"./resources/systeme_solaire/skybox/skybox_1k.png",
	"./resources/systeme_solaire/skybox/skybox_1k.png",
	"./resources/systeme_solaire/skybox/skybox_milky_way_1k.png",
	"./resources/systeme_solaire/skybox/skybox_milky_way_1k.png"
]);*/

	

function select(m) {
	mode = m;
	shader = shaders[m-1];
	accumulation = 0;
}

var SHADER_ID = 0;
var SHADER_READY = false;
var WAIT = false;

function loadLargeShader(id) {
	shaders[id].load("21_rtx" + (id+1));
	WAIT = false;
}

function loadShaders() {
	accumulation = 0;
	//var t,p;
	/*for(var i = 1; i <= 4; i++) {
		t = new Date();
		shaders[i-1].load("21_rtx" + i);
		p = new Date();
		console.log("21_rtx" + i + " : " + (p-t) + "ms");
		t = p;
		//document.querySelector("#shader_percent").innerHTML = "" + (i*20) + "%";
	}*/
	shader = shaders[mode-1];
	shader_skybox.load("10_skybox");
	//p = new Date();
	//console.log("10_skybox : " + (p-t) + "ms")
	//document.querySelector("#shader_percent").innerHTML = "80%";
	//t = p;
	shader_fullscreen.load("17_fullscreen");
	//p = new Date();
	//console.log("17_fullscreen : " + (p-t) + "ms")
	//t = p;
	document.querySelector("#shader_warning").remove();
}

function init() {
	camera.set3rdPersonMode();
	camera.gyro_x = -PI/2 * 0.8;
	camera.gyro_y = -PI*0.15;
	camera.moveInstantly(0, 0, 0);
	//camera.setDistance(3);

	renderer.initFromMesh(Mesh.Plane(2, false), Renderer.POSITION, Renderer.NORMAL);
	renderer_skybox.initFromMesh(Mesh.Cube(1), Renderer.POSITION, Renderer.TEXCOORD);

    fbuffer1.init(view_width, view_height);
	fbuffer2.init(view_width, view_height);

    gl.clearColor(0, 0, 0, 1);
	gl.enable(gl.DEPTH_TEST);
	gl.enable(gl.CULL_FACE);
	gui.textureManager.init(); document.body.classList.toggle("hide_UI");
}

function draw() {

	if(!SHADER_READY) {
		if(!WAIT) {
			if(SHADER_ID < 4) {
				WAIT = true;
				loadLargeShader(SHADER_ID);
				SHADER_ID++;
				document.querySelector("#shader_percent").innerHTML = "--- " + (SHADER_ID*25) + "% ---";
			}
			else {
				loadShaders();
				SHADER_READY = true;
			}
		}
	}
	else {

	resize();
	gl.clearColor(0, 0, 0, 1);
	fbuffer1.unbind();
	fbuffer2.unbind();
	gl.viewport(0, 0, view_width, view_height);
	gl.clear(gl.COLOR_BUFFER_BIT | gl.DEPTH_BUFFER_BIT);
	camera.update(view, proj, position);

	/*if(position[0] != previous_position[0]
		|| position[1] != previous_position[1]
		|| position[2] != previous_position[2]) {
		accumulation = 0;
	}
	v3.copy(previous_position, position);*/

	var view_inv = m4.inverse(view);

	shader_skybox.bind();
	gl.uniformMatrix4fv(shader_skybox.loc("u_view"), false, m4.skybox(view));
	gl.uniformMatrix4fv(shader_skybox.loc("u_proj"), false, proj);
	texture_skybox.linkAndBind(shader_skybox, "uCubemap", 0);
	renderer_skybox.drawElements();

	shader.bind();
	//Mat4 model = Mat4::translation(0, -0.2, 0);
	//Mat4 model = Mat4::xRotation(-90 * DEG_TO_RAD) * Mat4::scaling(0.2);
	//Mat4 model = Mat4::scaling(0.2);
	//gl.uniformMatrix4fv(2, 1, false, model.data());
	//gl.uniformMatrix4fv(1, 1, false, view);
	//gl.uniformMatrix4fv(2, 1, false, proj);

	gl.uniform2f(shader.loc("iResolution"), view_width, view_height);

	var orig = v3.from_v4(m4.multiply_v4(view_inv, [0,0,0,1]));
	var at = v3.from_v4(m4.multiply_v4(view_inv, [0,0,1,1]));
	var horiz = v3.from_v4(m4.multiply_v4(view_inv, [1,0,0,1]));
	var up = v3.from_v4(m4.multiply_v4(view_inv, [0,1,0,1]));

	var oz = v3.normalize(v3.substract(orig, at));
	var ox = v3.normalize(v3.substract(horiz, orig));
	var oy = v3.normalize(v3.substract(up, orig));

	gl.uniform3fv(shader.loc("origin"), orig);
	gl.uniform3fv(shader.loc("oz"), oz);
	gl.uniform3fv(shader.loc("ox"), ox);
	gl.uniform3fv(shader.loc("oy"), oy);
	gl.uniform3f(shader.loc("light_pos"), 0.25, 1.125, -1);
	gl.uniform1i(shader.loc("u_accumulation"), is_accumulation?(accumulation<0?0:accumulation):0);
	gl.uniform1i(shader.loc("u_frame"), frame);
	gl.uniform1f(shader.loc("u_ambient"), ambient);
	gl.uniform1f(shader.loc("u_light_intensity"), light);
	gl.uniform1f(shader.loc("u_reflection_roughness"), reflection_roughness);
	gl.uniform1i(shader.loc("u_bounces"), bounces);
	gl.uniform1f(shader.loc("u_transparency"), transparency);
	texture_skybox.linkAndBind(shader, "TU", 0);
	gl.uniform1i(shader.loc("u_NBR"), spp);
	gl.uniform1f(shader.loc("u_fov"), 1.0 / (camera.cam_fov * DEG_TO_RAD));

	if(active_fbuffer == 1) {
		fbuffer2.linkAndBindTexture(shader, "u_previous", 1);
		fbuffer1.bind();
	}
	else {
		fbuffer1.linkAndBindTexture(shader, "u_previous", 1);
		fbuffer2.bind();
	}
	gl.clearColor(0, 0, 0, 1);
	gl.clear(gl.COLOR_BUFFER_BIT | gl.DEPTH_BUFFER_BIT);

	renderer.drawElements();

	
	fbuffer1.unbind();
	fbuffer2.unbind();
	gl.clearColor(0, 0, 0, 1);
	gl.clear(gl.COLOR_BUFFER_BIT | gl.DEPTH_BUFFER_BIT);
	shader_fullscreen.bind();
	if(active_fbuffer == 1) {
		fbuffer1.linkAndBindTexture(shader_fullscreen, "u_sampler_tex", 0);
		active_fbuffer = 2;
	}
	else {
		fbuffer2.linkAndBindTexture(shader_fullscreen, "u_sampler_tex", 0);
		active_fbuffer = 1;
	}
	gl.drawArrays(gl.TRIANGLES, 0, 3);
	
	if(is_accumulation) {
		if(!camera.key_W && !camera.key_A && !camera.key_S && !camera.key_D && !camera.key_C)
			accumulation++;
	}
	else {
		accumulation = 0;
	}
	frame++;

	updateFps();
	gui.update();
	gui.textureManager.update(view_width, view_height);
	}
	requestAnimationFrame(draw);
}

function resize() {
	view_width = viewport.clientWidth;
	view_height = viewport.clientHeight;
	if(viewport.width !== view_width || viewport.height !== view_height) {
		viewport.width = view_width;
		viewport.height = view_height;
		fbuffer1.resize(view_width, view_height);
		fbuffer2.resize(view_width, view_height);
	}
	camera.aspect = view_width / view_height;
}

function updateFps() {
	fps_delay = (fps_delay + 1) % 20;
	if(fps_delay == 0) {
		var new_timestamp = Date.now();
		fps = parseInt(20000.0 / (new_timestamp - timestamp));
		timestamp = new_timestamp;
	}
}

var acc_offset = -16;

function mousePress(e) 		{ camera.mousePress(e.button, e.clientX, e.clientY); accumulation = acc_offset; }
function mouseRelease(e) 	{ camera.mouseRelease(e.button, e.clientX, e.clientY); }
function mouseMove(e) 		{ camera.mouseMove(e.clientX, e.clientY); if(camera.mouse_down){accumulation = acc_offset;} }
function keyPress(e) 		{ camera.keyPress(e.code); accumulation = acc_offset; }
function keyRelease(e) 		{ camera.keyRelease(e.code); accumulation = acc_offset; }
function mouseWheel(e) 		{ camera.mouseWheel(e.deltaX, e.deltaY); accumulation = acc_offset; }

function phonePress(e) 		{ camera.mousePress(null, e.touches[0].clientX, e.touches[0].clientY); }
function phoneRelease(e) 	{ camera.mouseRelease(null, e.touches[0].clientX, e.touches[0].clientY); }
function phoneMove(e) 		{ camera.mouseMove(e.touches[0].clientX, e.touches[0].clientY); accumulation = acc_offset; }

<?php require $LUN_PATH . "start.js";?>
</script>
