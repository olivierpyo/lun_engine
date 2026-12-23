<?php 
	$LUN_PATH = "../";
	//$LUN_PATH = "https://olivierpyo.com/lun_engine/1.2/";
?>

<!doctype html>
<html>
	<head>
		<title>Framebuffers</title>
		<link rel="icon" type="image/x-icon" href="favicon.png">
		<link rel="stylesheet" href="<?php echo $LUN_PATH; ?>lun.css">
	</head>
	<script src="<?php echo $LUN_PATH; ?>lun.js"></script>
	<?php require $LUN_PATH . "body.php";?>
</html>

<script id="_11_cube_v" type="shader"><?php require "shader/11_cube.vert";?></script>
<script id="_11_cube_f" type="shader"><?php require "shader/11_cube.frag";?></script>
<script id="_11_fullscreen_v" type="shader"><?php require "shader/11_fullscreen.vert";?></script>
<script id="_11_fullscreen_f" type="shader"><?php require "shader/11_fullscreen.frag";?></script>

<script>
<?php require $LUN_PATH . "variables.js";?>

var camera = new Camera();
var camera2 = new Camera();
var shader_cube = new Shader();
var shader_fullscreen = new Shader();
var renderer = new Renderer();
var fbuffer = new FBuffer();
var fbuffer2 = new FBuffer();

var intensity = 1.0;
var rotation = [0, 0, 0];
var is_cube_rotation = true;
var is_cam_rotation = true;
var is_camera_2 = false;

var gui = new Gui("Framebuffers");
gui.begin();
gui.value("FPS : ", fps, "fps");
gui.button("Reload shaders", "loadShaders();");
gui.space();
gui.checkbox("Use secondary camera", is_camera_2, "is_camera_2");
gui.space();
gui.checkbox("Main camera rotation", is_cam_rotation, "is_cam_rotation");
gui.checkbox("Secondary Cube rotation", is_cube_rotation, "is_cube_rotation");
gui.space();
gui.slider("Light intensity", intensity, "intensity", 0, 4, 0.001);
<?php require $LUN_PATH . "camera_gui.js";?>
gui.space();
gui.section("Secondary Camera");
gui.button("Move to center", "camera2.moveInstantly(0, 0, 0);");
gui.button("1st person", "camera2.set1stPersonMode();");
gui.button("3rd person", "camera2.set3rdPersonMode();");
gui.slider("fov", camera2.fov, "camera2.fov", 1.0, 100.0, 1);
gui.slider("near", camera2.near, "camera2.near", 0.1, 2, 0.001);
gui.slider("far", camera2.far, "camera2.far", 10, 200, 1);
gui.end();

function loadShaders() {
	shader_cube.load("11_cube");
	shader_fullscreen.load("11_fullscreen");
}

function init() {
	loadShaders();

	camera.set3rdPersonMode();	
	//camera.gyro_x = PI*1.7;
	//camera.gyro_y = -PI*0.05;
	camera.moveInstantly(0, 0, 0);
	camera.setDistance(2);
	camera2.set3rdPersonMode();	
	camera2.moveInstantly(0, 0, 0);
	camera2.setDistance(1.5);

	renderer.initFromMesh(Mesh.Cube(1), Renderer.POSITION, Renderer.TEXCOORD);
	fbuffer.init(1024, 1024, gl.RGBA, gl.RGBA, gl.UNSIGNED_BYTE, gl.LINEAR, gl.CLAMP_TO_EDGES);
	fbuffer2.init(1024, 1024, gl.RGBA, gl.RGBA, gl.UNSIGNED_BYTE, gl.LINEAR, gl.CLAMP_TO_EDGES);

    gl.clearColor(0.1, 0.1, 0.1, 1);
	gl.enable(gl.DEPTH_TEST);
	gl.depthFunc(gl.LEQUAL);
}

function draw() {
	resize();
	gl.viewport(0, 0, 1024, 1024);
	gl.clear(gl.COLOR_BUFFER_BIT | gl.DEPTH_BUFFER_BIT);
	if(is_cam_rotation) {
		camera.gyro_x += 0.004;
	}
	camera2.aspect = 1.0;
	camera2.update(view, proj, position);

	fbuffer.bind();
	shader_fullscreen.bind();
	gl.clearColor(0, 0, 0, 1);
	gl.clear(gl.COLOR_BUFFER_BIT | gl.DEPTH_BUFFER_BIT);
	gl.uniform1f(shader_fullscreen.loc("u_effect"), 0.0);
	gl.drawArrays(gl.TRIANGLES, 0, 3);

	fbuffer.unbind();
	fbuffer2.bind();

	shader_fullscreen.bind();
	gl.clearColor(0, 0, 0, 1);
	gl.clear(gl.COLOR_BUFFER_BIT | gl.DEPTH_BUFFER_BIT);
	gl.disable(gl.DEPTH_TEST);
	gl.uniform1f(shader_fullscreen.loc("u_effect"), 0.95);
	gl.drawArrays(gl.TRIANGLES, 0, 3);
	gl.enable(gl.DEPTH_TEST);
	shader_cube.bind();
	//gl.clearColor(0.2, 0.2, 0.2, 1);
	//gl.clear(gl.COLOR_BUFFER_BIT | gl.DEPTH_BUFFER_BIT);
	if(is_cube_rotation) {
		rotation = v3.add(rotation, [0.2, 0.5, 0.3]);
		if(rotation[0] > 180.0) { rotation[0] -= 360; }
		if(rotation[1] > 180.0) { rotation[1] -= 360; }
		if(rotation[2] > 180.0) { rotation[2] -= 360; }
	}
	else {
		rotation[0] *= 0.9;
		rotation[1] *= 0.9;
		rotation[2] *= 0.9;
	}
	var model = m4.multiplyAll([
		m4.xRotation(rotation[0] * DEG_TO_RAD),
		m4.zRotation(rotation[2] * DEG_TO_RAD),
		m4.yRotation(rotation[1] * DEG_TO_RAD)
	]);
	gl.uniformMatrix4fv(shader_cube.loc("u_model"), false, model);
	gl.uniformMatrix4fv(shader_cube.loc("u_view"), false, view);
	gl.uniformMatrix4fv(shader_cube.loc("u_proj"), false, proj);
	gl.uniform3f(shader_cube.loc("u_light_intensity"), intensity, intensity, intensity);
	fbuffer.linkAndBindTexture(shader_cube, "u_sampler", 0);
	renderer.drawElements();
	fbuffer2.unbind();

	gl.viewport(0, 0, view_width, view_height);
	//camera.aspect = view_width / view_height;
	camera.update(view, proj, position);
	shader_cube.bind();
	gl.clearColor(0.1, 0.1, 0.1, 1);
	gl.clear(gl.COLOR_BUFFER_BIT | gl.DEPTH_BUFFER_BIT);
	gl.uniformMatrix4fv(shader_cube.loc("u_model"), false, m4.xyzScaling(1.1));
	gl.uniformMatrix4fv(shader_cube.loc("u_view"), false, view);
	gl.uniformMatrix4fv(shader_cube.loc("u_proj"), false, proj);
	gl.uniform3f(shader_cube.loc("u_light_intensity"), intensity, intensity, intensity);
	fbuffer2.linkAndBindTexture(shader_cube, "u_sampler", 0);
	renderer.drawElements();

	updateFps();
	gui.update();
	requestAnimationFrame(draw);
}

function resize() {
	view_width = viewport.clientWidth;
	view_height = viewport.clientHeight;
	if(viewport.width !== view_width || viewport.height !== view_height) {
		//fbuffer.resize(view_width, view_height);
		//fbuffer2.resize(view_width, view_height);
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

function mousePress(e) 		{ 
	if(is_camera_2) {
		camera2.mousePress(e.button, e.clientX, e.clientY);
	}
	else {
		camera.mousePress(e.button, e.clientX, e.clientY);
	}
}
function mouseRelease(e) 	{
	if(is_camera_2) {
		camera2.mouseRelease(e.button, e.clientX, e.clientY);
	}
	else {
		camera.mouseRelease(e.button, e.clientX, e.clientY);
	}
}
function mouseMove(e) 		{
	if(is_camera_2) {
		camera2.mouseMove(e.clientX, e.clientY);
	}
	else {
		camera.mouseMove(e.clientX, e.clientY);
	}
}
function keyPress(e) 		{
	if(is_camera_2) {
		camera2.keyPress(e.code);
	}
	else {
		camera.keyPress(e.code);
	}	
}
function keyRelease(e) 		{
	if(is_camera_2) {
		camera2.keyRelease(e.code);
	}
	else {
		camera.keyRelease(e.code);
	}	
}
function mouseWheel(e) 		{
	if(is_camera_2) {
		camera2.mouseWheel(e.deltaX, e.deltaY);
	}
	else {
		camera.mouseWheel(e.deltaX, e.deltaY);
	}	
}

function phonePress(e) 		{
	if(is_camera_2) {
		camera2.mousePress(null, e.touches[0].clientX, e.touches[0].clientY);camera2.keyPress(e.key);
	}
	else {
		camera.mousePress(null, e.touches[0].clientX, e.touches[0].clientY);
	}	
}
function phoneRelease(e) 	{
	if(is_camera_2) {
		camera2.mouseRelease(null, e.touches[0].clientX, e.touches[0].clientY);
	}
	else {
		camera.mouseRelease(null, e.touches[0].clientX, e.touches[0].clientY);
	}	
}
function phoneMove(e) 		{
	if(is_camera_2) {
		camera2.mouseMove(e.touches[0].clientX, e.touches[0].clientY);
	}
	else {
		camera.mouseMove(e.touches[0].clientX, e.touches[0].clientY);
	}	
}

<?php require $LUN_PATH . "start.js";?>
</script>
