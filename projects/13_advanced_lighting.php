<?php 
	$LUN_PATH = "../";
	//$LUN_PATH = "https://olivierpyo.com/lun_engine/1.2/";
?>

<!doctype html>
<html>
	<head>
		<title>Advanced Lighting</title>
		<link rel="icon" type="image/x-icon" href="favicon.png">
		<link rel="stylesheet" href="<?php echo $LUN_PATH; ?>lun.css">
	</head>
	<script src="<?php echo $LUN_PATH; ?>lun.js"></script>
	<?php require $LUN_PATH . "body.php";?>
</html>

<script id="_13_lighting_v" type="shader"><?php require "shader/13_lighting.vert";?></script>
<script id="_13_lighting_f" type="shader"><?php require "shader/13_lighting.frag";?></script>

<script>
<?php require $LUN_PATH . "variables.js";?>

var camera = new Camera();
var shader = new Shader();
var renderer_cornel = new Renderer();
var renderer_sphere = new Renderer();

var light_pos_data = [0, 0, -18, -1.4, -1.9, 9, 0, -1.8, 4, 0.8, -1.7, 6];
var light_color_data = [50, 50, 50, 1, 0, 0, 0, 0, 1, 0, 1, 0];
var intensity = 1.0;
var gamma = 2.2;
var onoff = 1.0;
var exposure = 3.0;

var gui = new Gui("Advanced Lighting");
gui.begin();
gui.value("FPS : ", fps, "fps");
gui.button("Reload shaders", "loadShaders();");
gui.space();
gui.section("Main light");
gui.slider("X", light_pos_data[0], "light_pos_data[0]", -100, 100, 0.1);
gui.slider("Y", light_pos_data[1], "light_pos_data[1]", -100, 100, 0.1);
gui.slider("Z", light_pos_data[2], "light_pos_data[2]", -100, 100, 0.1);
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
<?php require $LUN_PATH . "camera_gui.js";?>
gui.end();

function loadShaders() {
	shader.load("13_lighting");
}

function init() {
	loadShaders();

	camera.set3rdPersonMode();	
	//camera.gyro_x = PI*1.7;
	//camera.gyro_y = -PI*0.05;
	camera.moveInstantly(0, 0, 0);
	camera.setDistance(15);

	renderer_cornel.initFromMesh(Mesh.CornellBox(2), Renderer.POSITION, Renderer.NORMAL);
	renderer_sphere.initFromMesh(Mesh.Sphere(16, 32, 2), Renderer.POSITION, Renderer.NORMAL);

    gl.clearColor(0.1, 0.1, 0.1, 1);
	gl.enable(gl.DEPTH_TEST);
	gl.enable(gl.CULL_FACE);
}

function draw() {
	resize();
	gl.viewport(0, 0, view_width, view_height);
	gl.clear(gl.COLOR_BUFFER_BIT | gl.DEPTH_BUFFER_BIT);
	camera.update(view, proj, position);

	shader.bind();
    var model_box = m4.scaling(2.5, 2.5, 20);
    var model_sphere = m4.scaling(1, 1, 1);
    gl.uniformMatrix4fv(shader.loc("u_model"), false, model_box);
	gl.uniformMatrix4fv(shader.loc("u_view"), false, view);
	gl.uniformMatrix4fv(shader.loc("u_proj"), false, proj);

	gl.uniform3f(shader.loc("albedo"), 1, 1, 1); // albedo
	gl.uniform1f(shader.loc("lightIntensity"), intensity);
	gl.uniform1i(shader.loc("nb_lum"), 4); // nb_lights
	gl.uniform1f(shader.loc("gamma"), gamma);
	gl.uniform1f(shader.loc("onoff"), onoff);
	gl.uniform1f(shader.loc("exposure"), exposure);
	gl.uniform3fv(shader.loc("pos_lum"), light_pos_data);
	gl.uniform3fv(shader.loc("col_lum"), light_color_data);
	renderer_cornel.drawElements();

	gl.uniformMatrix4fv(shader.loc("u_model"), false, model_sphere);
	renderer_sphere.drawElements();

	updateFps();
	gui.update();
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
