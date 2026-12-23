<?php 
	$LUN_PATH = "../";
	//$LUN_PATH = "https://olivierpyo.com/lun_engine/1.2/";
?>

<!doctype html>
<html>
	<head>
		<title>Waves</title>
		<link rel="icon" type="image/x-icon" href="favicon.png">
		<link rel="stylesheet" href="<?php echo $LUN_PATH; ?>lun.css">
	</head>
	<script src="<?php echo $LUN_PATH; ?>lun.js"></script>
	<?php require $LUN_PATH . "body.php";?>
</html>

<script id="_05_v" type="shader"><?php require "shader/05.vert";?></script>
<script id="_05_f" type="shader"><?php require "shader/05.frag";?></script>

<script>
<?php require $LUN_PATH . "variables.js";?>

var shader = new Shader();
var renderer = new Renderer();
var camera = new Camera();

var nbVertices = 200;
var nbInstances = 3;
var animation = 0;

var gui = new Gui("Waves");
gui.begin();
gui.value("FPS : ", fps, "fps");
gui.button("Reload shaders", "loadShaders();");
gui.space();
gui.sliderInt("#Vertices", nbVertices, "nbVertices", 2, 256, 1);
gui.sliderInt("#Instances", nbInstances, "nbInstances", 3, 16, 1);
<?php require $LUN_PATH . "camera_gui.js";?>
gui.end();

function loadShaders() {
	shader.load("05");
}

function init() {
	loadShaders();

	camera.set3rdPersonMode();
	camera.moveInstantly(0, 0, 0);

	renderer.initFromMesh(Mesh.None(), Renderer.POSITION);

    gl.clearColor(0.1, 0.1, 0.1, 1);
	gl.enable(gl.DEPTH_TEST);
}

function draw() {
	resize();
	gl.viewport(0, 0, view_width, view_height);
	gl.clear(gl.COLOR_BUFFER_BIT | gl.DEPTH_BUFFER_BIT);
	camera.update(view, proj, position);
	animation++;
	
	shader.bind();
	gl.uniformMatrix4fv(shader.loc("u_world"), false, new Float32Array(m4.xyzScaling(4.5)));
	gl.uniformMatrix4fv(shader.loc("u_view"), false, new Float32Array(view));
	gl.uniformMatrix4fv(shader.loc("u_proj"), false, new Float32Array(proj));
	gl.uniform1i(shader.loc("u_nb_vertices"), nbVertices);
	gl.uniform1i(shader.loc("u_nb_instances"), nbInstances);
	gl.uniform1f(shader.loc("u_time"), animation);
	renderer.bind();
	gl.drawArraysInstanced(gl.LINE_STRIP, 0, nbVertices, nbInstances);
	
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
