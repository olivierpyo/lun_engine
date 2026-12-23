<?php 
	$LUN_PATH = "../";
	//$LUN_PATH = "https://olivierpyo.com/lun_engine/1.2/";
?>

<!doctype html>
<html>
	<head>
		<title>Billboard</title>
		<link rel="icon" type="image/x-icon" href="favicon.png">
		<link rel="stylesheet" href="<?php echo $LUN_PATH; ?>lun.css">
	</head>
	<script src="<?php echo $LUN_PATH; ?>lun.js"></script>
	<?php require $LUN_PATH . "body.php";?>
</html>

<script id="_15_landscape_v" type="shader"><?php require "shader/15_landscape.vert";?></script>
<script id="_15_landscape_f" type="shader"><?php require "shader/15_landscape.frag";?></script>
<script id="_15_billboard_v" type="shader"><?php require "shader/15_billboard.vert";?></script>
<script id="_15_billboard_f" type="shader"><?php require "shader/15_billboard.frag";?></script>

<script>
<?php require $LUN_PATH . "variables.js";?>

var camera = new Camera();
var shader_landscape = new Shader();
var shader_billboard = new Shader();
var renderer_landscape = new Renderer();
var renderer_billboard = new Renderer();
var tex_grass = new Texture2D();
var tex_tree = new Texture2D();

var animation = 0;
var rot = 20;
var is_animation = true;
var tree_size = 1.0;

var gui = new Gui("Billboard");
gui.begin();
gui.value("FPS : ", fps, "fps");
gui.button("Reload shaders", "loadShaders();");
gui.space();
gui.checkbox("Animation", is_animation, "is_animation");
gui.slider("Tree size", tree_size, "tree_size", 0.5, 2, 0.001);
<?php require $LUN_PATH . "camera_gui.js";?>
gui.end();

// --- ALL THAT IS INCLUDED IN LOADING BAR ---
tex_grass.load("resources/textures/grass.jpg");
tex_tree.load("resources/textures/tree.png");

function loadShaders() {
	shader_landscape.load("15_landscape");
	shader_billboard.load("15_billboard");
}

function init() {
	loadShaders();

	camera.set3rdPersonMode();	
	//camera.gyro_x = PI*1.7;
	//camera.gyro_y = -PI*0.05;
	camera.moveInstantly(0, 0, 0);
	camera.setDistance(3);

	renderer_landscape.initFromMesh(
		Mesh.Grid(1, 1, 2, true),
		Renderer.POSITION, Renderer.TEXCOORD
	);

	var position = new Float32Array([
		-1, 0, 0,
		-1, 0, 0,
		-1, 0, 0,
		-1, 0, 0,
		1, 0, 0,
		1, 0, 0,
		1, 0, 0,
		1, 0, 0
	]);
	var offset = new Float32Array([
		-0.5, -0.5, 0,
		-0.5, 0.5, 0,
		0.5, 0.5, 0,
		0.5, -0.5, 0,		
		-0.5, -0.5, 0,
		-0.5, 0.5, 0,
		0.5, 0.5, 0,
		0.5, -0.5, 0		
	]);
	var texcoord = new Float32Array([
		0.0, 1.0,
		0.0, 0.0,
		1.0, 0.0,
		1.0, 1.0,
		0.0, 1.0,
		0.0, 0.0,
		1.0, 0.0,
		1.0, 1.0
	]);
	var index = new Uint16Array([
		0, 2, 1, 2, 0, 3,
		4, 6, 5, 6, 4, 7
	]);
	renderer_billboard.init(8);
	renderer_billboard.addAttrib3f(0, position);
	renderer_billboard.addAttrib3f(1, offset);
	renderer_billboard.addAttrib2f(2, texcoord);
	renderer_billboard.addElementArray(index);

    gl.clearColor(0.1, 0.1, 0.1, 1);
	gl.enable(gl.DEPTH_TEST);
	gl.enable(gl.BLEND);
	gl.blendFunc(gl.SRC_ALPHA, gl.ONE_MINUS_SRC_ALPHA);
}

function draw() {
	resize();
	gl.viewport(0, 0, view_width, view_height);
	gl.clear(gl.COLOR_BUFFER_BIT | gl.DEPTH_BUFFER_BIT);
	camera.update(view, proj, position);

	if(is_animation) {
		animation++;
	}
	rot = (rot * 7 + (20 + 95 * Math.sin(animation / 100) * DEG_TO_RAD)) / 8.0;

	var base = m4.multiplyAll([
		m4.yRotation(rot),
		m4.translation(0, -0.5, 0)
	]);
	var model = m4.multiplyAll([
		base,
		m4.translation(0, 0.5 * tree_size, 0)
	]);	
	var model2 = m4.multiplyAll([
		base,
		m4.xRotation(3 * DEG_TO_RAD),
		m4.xyzScaling(2)
	]);	

	shader_landscape.bind();
	gl.uniformMatrix4fv(shader_landscape.loc("u_model"), false, model2);
	gl.uniformMatrix4fv(shader_landscape.loc("u_view"), false, view);
	gl.uniformMatrix4fv(shader_landscape.loc("u_proj"), false, proj);
	tex_grass.linkAndBind(shader_landscape, "u_sampler_grass", 0);
	renderer_landscape.drawElements();

	shader_billboard.bind();
	gl.uniformMatrix4fv(shader_billboard.loc("u_model"), false, model);
	gl.uniformMatrix4fv(shader_billboard.loc("u_view"), false, view);
	gl.uniformMatrix4fv(shader_billboard.loc("u_proj"), false, proj);
	gl.uniform1f(shader_billboard.loc("u_size"), tree_size);
	tex_tree.linkAndBind(shader_billboard, "u_sampler_tree", 0);
	renderer_billboard.drawElements();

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
