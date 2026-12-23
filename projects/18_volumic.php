<?php 
	$LUN_PATH = "../";
	//$LUN_PATH = "https://olivierpyo.com/lun_engine/1.2/";
?>

<!doctype html>
<html>
	<head>
		<title>Volumic</title>
		<link rel="icon" type="image/x-icon" href="favicon.png">
		<link rel="stylesheet" href="<?php echo $LUN_PATH; ?>lun.css">
	</head>
	<script src="<?php echo $LUN_PATH; ?>lun.js"></script>
	<?php require $LUN_PATH . "body.php";?>
</html>

<script id="_18_cube_v" type="shader"><?php require "shader/18_cube.vert";?></script>
<script id="_18_cube_f" type="shader"><?php require "shader/18_cube.frag";?></script>
<script id="_18_cloud_v" type="shader"><?php require "shader/18_cloud.vert";?></script>
<script id="_18_cloud_f" type="shader"><?php require "shader/18_cloud.frag";?></script>
<script id="_18_noise_v" type="shader"><?php require "shader/18_noise.vert";?></script>
<script id="_18_noise_f" type="shader"><?php require "shader/18_noise.frag";?></script>

<script>
<?php require $LUN_PATH . "variables.js";?>
//gl.getExtension("EXT_color_buffer_float");

var camera = new Camera();
var shader_cube = new Shader();
var shader_cloud = new Shader();
var shader_noise = new Shader();
var renderer = new Renderer();
var fbuffer_close = new FBuffer();
var fbuffer_far = new FBuffer();
var fbuffer_noise = new FBuffer();

//var cloudColor = [0.7, 0.6, 1.5];
var cloudColor = [1.0, 1.0, 1.4];
var cloud_step = 0.015;
var opacity = 1;
var clearColor = 0.0;
//var model_inverse = m4.inverse(m4.translation(-0.5, -0.5, -0.5));
var model_inverse = m4.inverse(m4.identity());
var is_animated = false;
var is_cloud_animated = true;
var cloud_speed = 0.005;
var rotation = [0,0,0];
var cloud_time = 0.0;
var is_show_coordinate = false;
var iterations = 4;
var multiplier = 0.6;

var gui = new Gui("Volumic");
gui.begin();
gui.value("FPS : ", fps, "fps");
gui.button("Reload shaders", "loadShaders();");
gui.space();
gui.section("Cloud")
gui.checkbox("Animation", is_cloud_animated, "is_cloud_animated");
gui.slider("Speed", cloud_speed, "cloud_speed", -0.01, 0.01, 0.0001);
gui.slider("R", cloudColor[0], "cloudColor[0]", 0, 2, 0.001);
gui.slider("G", cloudColor[1], "cloudColor[1]", 0, 2, 0.001);
gui.slider("B", cloudColor[2], "cloudColor[2]", 0, 2, 0.001);
gui.sliderInt("Iterations", iterations, "iterations", 0, 12, 1);
gui.slider("Multiplier", multiplier, "multiplier", 0.1, 2, 0.001);
gui.section("Cube");
gui.checkbox("Animation", is_animated, "is_animated");
gui.checkbox("Show coordinates", is_show_coordinate, "is_show_coordinate");
gui.slider("Clear color", clearColor, "clearColor", 0, 1, 0.001);
gui.slider("Step", cloud_step, "cloud_step", 0.001, 0.1, 0.0001);
gui.slider("Opacity", opacity, "opacity", 0, 1, 0.001);
gui.texture(fbuffer_close.texture, 128);
gui.texture(fbuffer_far.texture, 128);
gui.texture(fbuffer_noise.texture, 128);
<?php require $LUN_PATH . "camera_gui.js";?>
gui.end();

function loadShaders() {
	shader_cube.load("18_cube");
	shader_cloud.load("18_cloud");
	shader_noise.load("18_noise");
}

function init() {
	loadShaders();

	camera.set3rdPersonMode();
	//camera.gyro_y = -PI*0.25;
	camera.moveInstantly(0, 0, 0);
	camera.setDistance(0.9);


	renderer.initFromMesh(Mesh.Cube(1), Renderer.POSITION);
	fbuffer_close.init(view_width, view_height);
	fbuffer_far.init(view_width, view_height);
	fbuffer_noise.init(256, 256);

    gl.clearColor(0.1, 0.1, 0.1, 1);
	gl.disable(gl.DEPTH_TEST);
	gui.textureManager.init();
}

function draw() {
	resize();
	gl.clear(gl.COLOR_BUFFER_BIT | gl.DEPTH_BUFFER_BIT);
	camera.update(view, proj, position);

	if(is_animated) {
		rotation = v3.add(rotation, [0.2, 0.5, 0.3]);
		if(rotation[0] > 180) { rotation[0] -= 360; }
		if(rotation[1] > 180) { rotation[1] -= 360; }
		if(rotation[2] > 180) { rotation[2] -= 360; }
	}
	else {
		rotation = v3.multiply(rotation, [0.9, 0.9, 0.9]);
	}
	var model = m4.multiplyAll([
		m4.xRotation(rotation[0] * DEG_TO_RAD),
		m4.zRotation(rotation[1] * DEG_TO_RAD),
		m4.yRotation(rotation[2] * DEG_TO_RAD)
	]);

	if(is_cloud_animated) {
		cloud_time -= cloud_speed;
	}

	fbuffer_noise.bind();
	shader_noise.bind();
	gl.viewport(0, 0, 256, 256);
	gl.clearColor(0, 0, 0, 1);
	gl.clear(gl.COLOR_BUFFER_BIT | gl.DEPTH_BUFFER_BIT);
	gl.uniform1f(shader_noise.loc("u_time"), cloud_time);
	gl.uniform1i(shader_noise.loc("u_iterations"), iterations);
	gl.uniform1f(shader_noise.loc("u_multiplier"), multiplier);
	gl.drawArrays(gl.TRIANGLES, 0, 3);
	fbuffer_noise.unbind();

	gl.disable(gl.BLEND);
	gl.enable(gl.CULL_FACE);
	gl.viewport(0, 0, view_width, view_height);
	shader_cube.bind();
	//var model = m4.identity();
	gl.uniformMatrix4fv(shader_cube.loc("u_model"), false, model);
	gl.uniformMatrix4fv(shader_cube.loc("u_view"), false, view);
	gl.uniformMatrix4fv(shader_cube.loc("u_proj"), false, proj);
	gl.uniform3fv(shader_cube.loc("u_camera"), position);
	
	fbuffer_close.bind();
	gl.clearColor(0, 0, 0, 1);
	gl.clear(gl.COLOR_BUFFER_BIT | gl.DEPTH_BUFFER_BIT);
	gl.cullFace(gl.BACK);
	renderer.drawElements();
	fbuffer_close.unbind();

	fbuffer_far.bind();
	gl.clearColor(0, 0, 0, 1);
	gl.clear(gl.COLOR_BUFFER_BIT | gl.DEPTH_BUFFER_BIT);
	gl.cullFace(gl.FRONT);
	renderer.drawElements();
	fbuffer_far.unbind();

	shader_cloud.bind();
	gl.clearColor(clearColor, clearColor, clearColor, 1.0);
	gl.clear(gl.COLOR_BUFFER_BIT | gl.DEPTH_BUFFER_BIT);
	gl.disable(gl.CULL_FACE);
	gl.blendFunc(gl.SRC_ALPHA, gl.ONE_MINUS_SRC_ALPHA);
	gl.enable(gl.BLEND);
	gl.uniform1f(shader_cloud.loc("u_FoV"), camera.fov * DEG_TO_RAD);
	gl.uniform1f(shader_cloud.loc("u_step"), cloud_step);
	gl.uniform3fv(shader_cloud.loc("u_cloudColor"), cloudColor);
	gl.uniform1f(shader_cloud.loc("u_opacity"), opacity);
	gl.uniform1f(shader_cloud.loc("u_width"), view_width);
	gl.uniform1f(shader_cloud.loc("u_height"), view_height);
	gl.uniform1i(shader_cloud.loc("u_show_coordinate"), is_show_coordinate);
	model_inverse = m4.inverse(model);
	gl.uniformMatrix4fv(shader_cloud.loc("u_modelViewInv"), false, m4.multiply(model_inverse, m4.inverse(view)));
	fbuffer_close.texture.linkAndBind(shader_cloud, "fbo1", 0);
	fbuffer_far.texture.linkAndBind(shader_cloud, "fbo2", 1);
	fbuffer_noise.texture.linkAndBind(shader_cloud, "u_tex", 2);
	gl.drawArrays(gl.TRIANGLES, 0, 3);

	updateFps();
	gui.update();
	gui.textureManager.update(view_width, view_height);
	requestAnimationFrame(draw);
}

function resize() {
	view_width = viewport.clientWidth;
	view_height = viewport.clientHeight;
	if(viewport.width !== view_width || viewport.height !== view_height) {
		fbuffer_close.resize(view_width, view_height);
		fbuffer_far.resize(view_width, view_height);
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
