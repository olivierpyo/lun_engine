<?php 
	$LUN_PATH = "../";
	//$LUN_PATH = "https://olivierpyo.com/lun_engine/1.2/";
?>

<!doctype html>
<html>
	<head>
		<title>Matrices</title>
		<link rel="icon" type="image/x-icon" href="favicon.png">
		<link rel="stylesheet" href="<?php echo $LUN_PATH; ?>lun.css">
	</head>
	<script src="<?php echo $LUN_PATH; ?>lun.js"></script>
	<?php require $LUN_PATH . "body.php";?>
</html>

<script id="_01_v" type="shader"><?php require "shader/01.vert";?></script>
<script id="_01_f" type="shader"><?php require "shader/01.frag";?></script>

<script>
<?php require $LUN_PATH . "variables.js";?>

var shader = new Shader();
var renderer = new Renderer();
var color = [0.5, 0.65, 1];
var rotation = [0, 0, 45];
var transformation = [0, 0, 0];
var scale = 4;

var gui = new Gui("Matrices");
gui.begin();
gui.value("FPS : ", fps, "fps");
gui.button("Reload shaders", "loadShaders();");
gui.slider("Red", color[0], "color[0]", 0, 1, 0.01);
gui.slider("Green", color[1], "color[1]", 0, 1, 0.01);
gui.slider("Blue", color[2], "color[2]", 0, 1, 0.01);
gui.slider("Rotation X", rotation[0], "rotation[0]", 0, 360, 1);
gui.slider("Rotation Y", rotation[1], "rotation[1]", 0, 360, 1);
gui.slider("Rotation Z", rotation[2], "rotation[2]", 0, 360, 1);
gui.slider("Transformation X", transformation[0], "transformation[0]", -2, 2, 0.01);
gui.slider("Transformation Y", transformation[1], "transformation[1]", -2, 2, 0.01);
gui.slider("Transformation Z", transformation[2], "transformation[2]", -2, 2, 0.01);
gui.slider("Scale", scale, "scale", 0, 4, 0.01);
gui.end();

function loadShaders() {
	shader.load("01");
}

function init() {
	loadShaders();

	var position = new Float32Array([
		-0.5, -0.5,
		0.5, -0.5,
		-0.5, 0.5,
		0.5, -0.5,
		0.5, 0.5,
		-0.5, 0.5
	]);

	renderer.init(6);
	renderer.addAttrib2f(0, position);

    gl.clearColor(0.1, 0.1, 0.1, 1);
	gl.enable(gl.CULL_FACE);
	gl.cullFace(gl.FRONT);
	gl.frontFace(gl.CW);
}

function draw() {
	resize();
	gl.viewport(0, 0, view_width, view_height);
	gl.clear(gl.COLOR_BUFFER_BIT);
	gl.enable(gl.PROGRAM_POINT_SIZE);

	shader.bind();

	rotation[2] += 0.5;

	var mat_x = m4.xRotation(rotation[0] * DEG_TO_RAD);
	var mat_y = m4.yRotation(rotation[1] * DEG_TO_RAD);
	var mat_z = m4.zRotation(rotation[2] * DEG_TO_RAD);
	var mat_t = m4.xyzTranslation(transformation);
	var mat_s = m4.xyzScaling(scale);

	gl.uniformMatrix4fv(
		gl.getUniformLocation(shader.id(), "u_world"),
		false, new Float32Array(m4.multiplyAll([mat_x, mat_y, mat_z, mat_t, mat_s]))
	);
	gl.uniform3fv(gl.getUniformLocation(shader.id(), "u_color"), color);

	renderer.draw();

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
}

function updateFps() {
	fps_delay = (fps_delay + 1) % 20;
	if(fps_delay == 0) {
		var new_timestamp = Date.now();
		fps = parseInt(20000.0 / (new_timestamp - timestamp));
		timestamp = new_timestamp;
	}
}

function mousePress(e) 		{}
function mouseRelease(e) 	{}
function mouseMove(e) 		{}
function keyPress(e) 		{}
function keyRelease(e) 		{}
function mouseWheel(e) 		{}

function phonePress(e) 		{}
function phoneRelease(e) 	{}
function phoneMove(e) 		{}

<?php require $LUN_PATH . "start.js";?>
</script>
