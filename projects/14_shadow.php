<?php 
	$LUN_PATH = "../";
	//$LUN_PATH = "https://olivierpyo.com/lun_engine/1.2/";
?>

<!doctype html>
<html>
	<head>
		<title>Shadow map</title>
		<link rel="icon" type="image/x-icon" href="favicon.png">
		<link rel="stylesheet" href="<?php echo $LUN_PATH; ?>lun.css">
	</head>
	<script src="<?php echo $LUN_PATH; ?>lun.js"></script>
	<?php require $LUN_PATH . "body.php";?>
</html>

<script id="_14_lighting_v" type="shader"><?php require "shader/14_lighting.vert";?></script>
<script id="_14_lighting_f" type="shader"><?php require "shader/14_lighting.frag";?></script>
<script id="_14_shadow_v" type="shader"><?php require "shader/14_shadow.vert";?></script>
<script id="_14_shadow_f" type="shader"><?php require "shader/14_shadow.frag";?></script>

<script>
<?php require $LUN_PATH . "variables.js";?>

var camera = new Camera();
var shader = new Shader();
var shader_shadow = new Shader();
var renderer_cube = new Renderer();
var renderer_sphere = new Renderer();
var dbuffer = new DBuffer();
var tex_terracotta_c = new Texture2D();
var tex_terracotta_n = new Texture2D();
var tex_wood_c = new Texture2D();
var tex_wood_n = new Texture2D();
var tex_wood_ao = new Texture2D();

var light_pos_data = [0,3,-3,-1,-.9,1,1,-.8,0.5,0.5,-.7,-2];
var light_translation = [0.01,1,0.01];
var light_color_data = [50,50,50,5,0,0,0,0,5,0,5,0];
var light_orbiting = true;
var intensity = 0.5;
var gamma = 2.2;
var onoff = 1.0;
var exposure = 0.5;
var light_animation = 0;
const SHADOW_WIDTH = 4096, SHADOW_HEIGHT = 4096;

var gui = new Gui("Shadow map");
gui.begin();
gui.value("FPS : ", fps, "fps");
gui.button("Reload shaders", "loadShaders();");
gui.space();
gui.section("Main light");
gui.checkbox("Orbiting", light_orbiting, "light_orbiting");
gui.slider("X", light_translation[0], "light_translation[0]", -2, 2, 0.001);
gui.slider("Y", light_translation[1], "light_translation[1]", -2, 2, 0.001);
gui.slider("Z", light_translation[2], "light_translation[2]", -2, 2, 0.001);
gui.slider("Red", light_color_data[0], "light_color_data[0]", 0, 200, 0.1);
gui.slider("Green", light_color_data[1], "light_color_data[1]", 0, 200, 0.1);
gui.slider("Blue", light_color_data[2], "light_color_data[2]", 0, 200, 0.1);
gui.space();
gui.section("HDR");
gui.slider("Intensity", intensity, "intensity", 0, 8, 0.001);
gui.slider("Gamma", gamma, "gamma", 0, 8, 0.001);
gui.slider("Exposure", exposure, "exposure", 0, 5, 0.001);
gui.text("gamma+attenuation");
gui.slider("OFF-ON", onoff, "onoff", 0, 1, 0.001);
gui.texture(dbuffer.depth_texture, 256);
<?php require $LUN_PATH . "camera_gui.js";?>
gui.end();

// --- ALL THAT IS INCLUDED IN LOADING BAR ---
tex_terracotta_c.load("resources/textures/ground/Terracotta_Tiles_006_basecolor.jpg");
tex_terracotta_n.load("resources/textures/ground/Terracotta_Tiles_006_normal.jpg");
tex_wood_c.load("resources/textures/wood_025/Wood_025_basecolor.jpg");
tex_wood_n.load("resources/textures/wood_025/Wood_025_normal.jpg");
tex_wood_ao.load("resources/textures/wood_025/Wood_025_ambientOcclusion.jpg");

function loadShaders() {
	shader.load("14_lighting");
	shader_shadow.load("14_shadow");
}

function init() {
	loadShaders();

	camera.set3rdPersonMode();	
	//camera.gyro_x = PI*1.7;
	//camera.gyro_y = -PI*0.05;
	camera.moveInstantly(0, 0, 0);
	camera.setDistance(3);

	renderer_cube.initAllFromMesh(Mesh.Plane(1, true));
	renderer_sphere.initAllFromMesh(Mesh.Sphere());

	dbuffer.init(SHADOW_WIDTH, SHADOW_HEIGHT);

    gl.clearColor(0.1, 0.1, 0.1, 1);
	gl.enable(gl.DEPTH_TEST);
	gl.enable(gl.CULL_FACE);
	gui.textureManager.init();
}

function draw() {
	resize();
	gl.viewport(0, 0, view_width, view_height);
	gl.clear(gl.COLOR_BUFFER_BIT | gl.DEPTH_BUFFER_BIT);
	camera.update(view, proj, position);

	if(light_orbiting) {
		light_animation = (light_animation + 1) % 360;
		light_pos_data[0] = (light_pos_data[0]*7 + Math.cos(light_animation * DEG_TO_RAD) + light_translation[0]) / 8;
		light_pos_data[1] = (light_pos_data[1]*7 + (Math.cos(light_animation * DEG_TO_RAD)*0.2) + light_translation[1]) / 8;
		light_pos_data[2] = (light_pos_data[2]*7 + Math.sin(light_animation * DEG_TO_RAD) + light_translation[2]) / 8;
	}
	else {
		light_pos_data[0] = (light_pos_data[0]*7 + light_translation[0]) / 8;
		light_pos_data[1] = (light_pos_data[1]*7 + light_translation[1]) / 8;
		light_pos_data[2] = (light_pos_data[2]*7 + light_translation[2]) / 8;
	}

	var shadow_view = m4.inverse(m4.lookAt(light_pos_data, [0,0,0], [0,1,0]));
	//var shadow_proj = m4.orthographic(4, -4, 4, -4, 0.1, 32);
	var shadow_proj = m4.perspective(100 * DEG_TO_RAD, 1, 1, 32);
	var shadow_matrix = m4.multiply(shadow_proj, shadow_view);
	var model = m4.multiply(m4.translation(0,-1,0), m4.xyzScaling(20));

	// Shadow
	gl.cullFace(gl.FRONT);
	gl.viewport(0, 0, SHADOW_WIDTH, SHADOW_HEIGHT);
	dbuffer.bind();
	gl.clear(gl.DEPTH_BUFFER_BIT);
	shader_shadow.bind();
	gl.uniformMatrix4fv(shader_shadow.loc("u_model"), false, m4.identity());
	gl.uniformMatrix4fv(shader_shadow.loc("u_shadow_matrix"), false, shadow_matrix);
	renderer_sphere.drawElements();
	gl.uniformMatrix4fv(shader_shadow.loc("u_model"), false, model);
    renderer_cube.drawElements();

	// Normal scene
	gl.cullFace(gl.BACK);
	gl.viewport(0, 0, view_width, view_height);
	dbuffer.unbind();
	gl.clear(gl.COLOR_BUFFER_BIT | gl.DEPTH_BUFFER_BIT);
	shader.bind();
	tex_wood_c.linkAndBind(shader, "uSampler_albedo", 0);
	tex_wood_n.linkAndBind(shader, "uSampler_normal", 1);
	gl.uniformMatrix4fv(shader.loc("u_model"), false, model);
	gl.uniformMatrix4fv(shader.loc("u_view"), false, view);
	gl.uniformMatrix4fv(shader.loc("u_proj"), false, proj);
	gl.uniformMatrix4fv(shader.loc("u_shadow_matrix"), false, shadow_matrix);
	gl.uniform3f(shader.loc("u_albedo"), 1, 1, 1); // albedo
	gl.uniform1f(shader.loc("u_lightIntensity"), intensity);
	gl.uniform1i(shader.loc("u_nb_lum"), 4); // nb_lights
	gl.uniform1f(shader.loc("u_gamma"), gamma);
	gl.uniform1f(shader.loc("u_onoff"), onoff);
	gl.uniform1f(shader.loc("u_exposure"), exposure);
	gl.uniform3fv(shader.loc("u_pos_lum"), light_pos_data);
	gl.uniform3fv(shader.loc("u_col_lum"), light_color_data);
	renderer_cube.drawElements();
	tex_terracotta_c.linkAndBind(shader, "u_sampler_albedo", 0);
	tex_terracotta_n.linkAndBind(shader, "u_sampler_normal", 1);
	dbuffer.depth_texture.linkAndBind(shader, "u_sampler_shadow", 2);
	gl.uniformMatrix4fv(shader.loc("u_model"), false, m4.identity());
	renderer_sphere.drawElements();
	gl.uniform1f(shader.loc("u_exposure"), 10.0);
	tex_wood_ao.linkAndBind(shader, "u_sampler_albedo", 0);
	gl.uniformMatrix4fv(shader.loc("u_model"), false, m4.multiply(m4.xyzTranslation(light_pos_data), m4.xyzScaling(0.02)));
	renderer_sphere.drawElements();

	updateFps();
	gui.update();
	gui.textureManager.update(view_width, view_height);
	requestAnimationFrame(draw);
}

function resize() {
	view_width = viewport.clientWidth;
	view_height = viewport.clientHeight;
	if(viewport.width !== view_width || viewport.height !== view_height) {
		viewport.width = view_width;
		viewport.height = view_height;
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

function mousePress(e) 		{ camera.mousePress(e.button, e.clientX, e.clientY); }
function mouseRelease(e) 	{ camera.mouseRelease(e.button, e.clientX, e.clientY); }
function mouseMove(e) 		{ camera.mouseMove(e.clientX, e.clientY); }
function keyPress(e) 		{ camera.keyPress(e.code); }
function keyRelease(e) 		{ camera.keyRelease(e.code); }
function mouseWheel(e) 		{ camera.mouseWheel(e.deltaX, e.deltaY);}

function phonePress(e) 		{ camera.mousePress(null, e.touches[0].clientX, e.touches[0].clientY); }
function phoneRelease(e) 	{ camera.mouseRelease(null, e.touches[0].clientX, e.touches[0].clientY); }
function phoneMove(e) 		{ camera.mouseMove(e.touches[0].clientX, e.touches[0].clientY); }

<?php require $LUN_PATH . "start.js";?>
</script>
