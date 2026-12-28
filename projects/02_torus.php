<?php 
	$LUN_PATH = "../";
	//$LUN_PATH = "https://olivierpyo.com/lun_engine/1.2/";
?>

<!doctype html>
<html>
	<head>
		<title>Torus</title>
		<link rel="icon" type="image/x-icon" href="favicon.png">
		<link rel="stylesheet" href="<?php echo $LUN_PATH; ?>lun.css">
	</head>
	<script src="<?php echo $LUN_PATH; ?>lun.js"></script>
	<?php require $LUN_PATH . "body.php";?>
</html>

<script id="_02_v" type="shader"><?php require "shader/02.vert";?></script>
<script id="_02_f" type="shader"><?php require "shader/02.frag";?></script>

<script>
<?php require $LUN_PATH . "variables.js";?>

var shader = new Shader();
var renderer = new Renderer();
var renderer2 = new Renderer();
var renderer3 = new Renderer();
var camera = new Camera();

var gui = new Gui("Torus");
gui.begin();
gui.value("FPS : ", fps, "fps");
gui.button("Reload shaders", "loadShaders();");
<?php require $LUN_PATH . "camera_gui.js";?>
gui.end();

function loadShaders() {
	shader.load("02");
}

function init() {
	loadShaders();

	camera.set3rdPersonMode();
	camera.setFreeGyroMode();
	camera.rotate(PI * 1.7, -PI * 0.05);
	camera.moveInstantly();

	var torus = Mesh.Torus(16, 48, 1.0, 0.32, true);
	var torus2 = Mesh.Torus(16, 48, 1.0, 0.32, true);
	torus2.convertToLines();

	renderer.initFromMesh(torus, Renderer.POSITION, Renderer.NORMAL);
	renderer2.initFromMesh(torus2, Renderer.POSITION, Renderer.NORMAL);
	//renderer3.initFromMesh(Mesh.Cylinder(48, 0.05, 1.5), Renderer.POSITION, Renderer.NORMAL);

    gl.clearColor(0.1, 0.1, 0.1, 1);
	gl.enable(gl.DEPTH_TEST);
}

function draw() {
	resize();
	gl.viewport(0, 0, view_width, view_height);
	gl.clear(gl.COLOR_BUFFER_BIT | gl.DEPTH_BUFFER_BIT);
	camera.update(frame_time);
	
	shader.bind();
	var world = m4.multiply(m4.xRotation(-60.0 * DEG_TO_RAD), m4.xyzScaling(1.0));
	gl.uniformMatrix4fv(shader.loc("u_world"), false, new Float32Array(world));
	gl.uniformMatrix4fv(shader.loc("u_view"), false, new Float32Array(camera.view_matrix));
	gl.uniformMatrix4fv(shader.loc("u_proj"), false, new Float32Array(camera.proj_matrix));
	gl.uniform3f(shader.loc("u_color"), 0.05, 0.05, 0.05);
	gl.uniform1f(shader.loc("u_offset"), 0);
	renderer.drawElements();
	gl.uniform3f(shader.loc("u_color"), 1, 1, 1);
	gl.uniform1f(shader.loc("u_offset"), 0.002);
	renderer2.drawElements(gl.LINES);
	
	/*gl.uniform3f(shader.loc("u_color"), 0.05, 0.05, 0.05);
	gl.uniform1f(shader.loc("u_offset"), 0);
	gl.uniformMatrix4fv(shader.loc("u_world"), false, m4.translation(0, -0.7, 0));
	renderer3.drawElements();*/
	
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
