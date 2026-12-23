<?php 
	$LUN_PATH = "../";
	//$LUN_PATH = "https://olivierpyo.com/lun_engine/1.2/";
?>

<!doctype html>
<html>
	<head>
		<title>.obj</title>
		<link rel="icon" type="image/x-icon" href="favicon.png">
		<link rel="stylesheet" href="<?php echo $LUN_PATH; ?>lun.css">
	</head>
	<script src="<?php echo $LUN_PATH; ?>lun.js"></script>
	<?php require $LUN_PATH . "body.php";?>
</html>

<script id="_06_v" type="shader"><?php require "shader/06.vert";?></script>
<script id="_06_f" type="shader"><?php require "shader/06.frag";?></script>

<script>
<?php require $LUN_PATH . "variables.js";?>

var shader = new Shader();
var camera = new Camera();
var object = new Obj();

var gui = new Gui(".obj");
gui.begin();
gui.value("FPS : ", fps, "fps");
gui.button("Reload shaders", "loadShaders();");
<?php require $LUN_PATH . "camera_gui.js";?>
gui.end();

// --- ALL THAT IS INCLUDED IN LOADING BAR ---
Obj.request(object, "./resources/models/", "mustang_GT.obj", "mustang_GT.mtl");

function loadShaders() {
	shader.load("06");
}

function init() {
	loadShaders();

	camera.set3rdPersonMode();	
	camera.gyro_x = PI*1.7;
	camera.gyro_y = -PI*0.05;
	camera.moveInstantly(0, 0, 0);

	object.load();
	object.initRenderer(Renderer.POSITION);
	object.linkMaterialToUniform(shader.loc("u_Ka"), Mtl.AMBIENT);
	object.linkMaterialToUniform(shader.loc("u_Kd"), Mtl.DIFFUSE);

    gl.clearColor(0.1, 0.1, 0.1, 1);
	gl.enable(gl.DEPTH_TEST);
}

function draw() {
	resize();
	gl.viewport(0, 0, view_width, view_height);
	gl.clear(gl.COLOR_BUFFER_BIT | gl.DEPTH_BUFFER_BIT);
	camera.update(view, proj, position);
	
	shader.bind();
	var model = m4.multiplyAll([m4.translation(0, -0.3, 0), m4.xRotation(-90 * DEG_TO_RAD), m4.xyzScaling(0.02)]);
	gl.uniformMatrix4fv(shader.loc("u_world"), false, new Float32Array(model));
	gl.uniformMatrix4fv(shader.loc("u_view"), false, new Float32Array(view));
	gl.uniformMatrix4fv(shader.loc("u_proj"), false, new Float32Array(proj));
	object.draw();
	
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
