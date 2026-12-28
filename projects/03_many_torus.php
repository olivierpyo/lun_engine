<?php 
	$LUN_PATH = "../";
	//$LUN_PATH = "https://olivierpyo.com/lun_engine/1.2/";
?>

<!doctype html>
<html>
	<head>
		<title>Many Torus</title>
		<link rel="icon" type="image/x-icon" href="favicon.png">
		<link rel="stylesheet" href="<?php echo $LUN_PATH; ?>lun.css">
	</head>
	<script src="<?php echo $LUN_PATH; ?>lun.js"></script>
	<?php require $LUN_PATH . "body.php";?>
</html>

<script id="_03_v" type="shader"><?php require "shader/03.vert";?></script>
<script id="_03_f" type="shader"><?php require "shader/03.frag";?></script>

<script>
<?php require $LUN_PATH . "variables.js";?>

var shader = new Shader();
var renderer = new Renderer();
var camera = new Camera();

var matrices = [];
var nb_instances = 1000;
var camera_rot = true;
var torus_rot = true;
var animation = 0;

var gui = new Gui("Many Torus");
gui.begin();
gui.value("FPS : ", fps, "fps");
gui.button("Reload shaders", "loadShaders();");
gui.space();
gui.sliderInt("Instances", nb_instances, "nb_instances", 1, 1000, 1);
gui.checkbox("Camera rotation", camera_rot, "camera_rot");
gui.checkbox("Torus rotation", torus_rot, "torus_rot");
<?php require $LUN_PATH . "camera_gui.js";?>
gui.end();

function loadShaders() {
	shader.load("03");
}

function init() {
	loadShaders();

	camera.set3rdPersonMode();
	camera.distance = 4;
	camera.moveInstantly();

	var torus = Mesh.Torus(16, 32, 1.0, 0.32, true);
	renderer.initFromMesh(torus, Renderer.POSITION, Renderer.NORMAL);

	for(var i = 0; i < nb_instances; i++) {
		// Translations
		var tX = Math.random()-0.5;
		var tY = Math.random()-0.5;
		var tZ = Math.random()-0.5;
		// Scales
		var sc = Math.random()+0.2;
		// Rotations
		var rX = Math.random()-0.5;
		var rY = Math.random()-0.5;
		var rZ = Math.random()-0.5;
		var mat_x = m4.xRotation(rX*TWO_PI);
		var mat_y = m4.yRotation(rY*TWO_PI);
		var mat_z = m4.zRotation(rZ*TWO_PI);
		var mat_t = m4.translation(tX*5, tY*5, tZ*5);
		var mat_s = m4.xyzScaling(sc/4);
		matrices.push(m4.multiplyAll([mat_z, mat_y, mat_x, mat_t, mat_s]));
	}

    gl.clearColor(0.1, 0.1, 0.1, 1);
	gl.enable(gl.DEPTH_TEST);
}

function draw() {
	resize();
	gl.viewport(0, 0, view_width, view_height);
	gl.clear(gl.COLOR_BUFFER_BIT | gl.DEPTH_BUFFER_BIT);
	if(camera_rot) {
		camera.rotate(0.001, 0);
	}
	camera.update(frame_time);
	if(torus_rot) {
		animation++;
	}
	
	shader.bind();
	gl.uniformMatrix4fv(shader.loc("u_view"), false, new Float32Array(camera.view_matrix));
	gl.uniformMatrix4fv(shader.loc("u_proj"), false, new Float32Array(camera.proj_matrix));
	for(var i = 0; i < nb_instances; i++) {
		gl.uniformMatrix4fv(shader.loc("u_world"), false, new Float32Array(matrices[i]));
		gl.uniformMatrix4fv(shader.loc("u_rot"), false, new Float32Array(m4.zRotation(animation/1000*(i/100))));
		renderer.drawElements();
	}
	
	updateFps();
	gui.update();
	requestAnimationFrame(draw);
}

function resize() {
	view_width = viewport.clientWidth;
	view_height = viewport.clientHeight;
	if(viewport.width !== view_width ||  viewport.height !== view_height) {
		viewport.width = view_width;
		viewport.height = view_height;
	}
	camera.aspect = view_width / view_height;
}

function updateFps() {
	var new_timestamp = Date.now();
	frame_time = (new_timestamp - timestamp) / 1000.0;
	if (frame_time > 1) { frame_time = 1; }
	fps = parseInt(1.0 / frame_time);
	timestamp = new_timestamp;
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
