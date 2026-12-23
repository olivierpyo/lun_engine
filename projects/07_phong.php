<?php 
	$LUN_PATH = "../";
	//$LUN_PATH = "https://olivierpyo.com/lun_engine/1.2/";
?>

<!doctype html>
<html>
	<head>
		<title>Blinn-Phong</title>
		<link rel="icon" type="image/x-icon" href="favicon.png">
		<link rel="stylesheet" href="<?php echo $LUN_PATH; ?>lun.css">
	</head>
	<script src="<?php echo $LUN_PATH; ?>lun.js"></script>
	<?php require $LUN_PATH . "body.php";?>
</html>

<script id="_07_v" type="shader"><?php require "shader/07.vert";?></script>
<script id="_07_f" type="shader"><?php require "shader/07.frag";?></script>

<script>
<?php require $LUN_PATH . "variables.js";?>

var shader = new Shader();
var camera = new Camera();
var object = new Obj();

var lightPos = [100, 100, 10];
var intensity = 12;
var camera_rot = true;

var gui = new Gui("Blinn-Phong");
gui.begin();
gui.value("FPS : ", fps, "fps");
gui.button("Reload shaders", "loadShaders();");
gui.space();
gui.checkbox("Camera rotation", camera_rot, "camera_rot");
gui.space();
gui.slider("Intensity", intensity, "intensity", 0, 16, 0.01);
gui.slider("X", lightPos[0], "lightPos[0]", -100, 100, 0.1);
gui.slider("Y", lightPos[1], "lightPos[1]", -100, 100, 0.1);
gui.slider("Z", lightPos[2], "lightPos[2]", -100, 100, 0.1);
<?php require $LUN_PATH . "camera_gui.js";?>
gui.end();

// --- ALL THAT IS INCLUDED IN LOADING BAR ---
Obj.request(object, "./resources/models/", "mustang_GT.obj", "mustang_GT.mtl");

function loadShaders() {
	shader.load("07");
}

function init() {
	loadShaders();

	camera.set3rdPersonMode();	
	camera.gyro_x = PI*1.7;
	camera.gyro_y = -PI*0.05;
	camera.moveInstantly(0, 0, 0);

	object.load();
	object.initRenderer(Renderer.POSITION, Renderer.NORMAL);
	object.linkMaterialToUniform(shader.loc("uKa"), Mtl.AMBIENT);
	object.linkMaterialToUniform(shader.loc("uKd"), Mtl.DIFFUSE);
	object.linkMaterialToUniform(shader.loc("uKs"), Mtl.SPECULAR);
	object.linkMaterialToUniform(shader.loc("uNs"), Mtl.SHININESS);

    gl.clearColor(0.1, 0.1, 0.1, 1);
	gl.enable(gl.DEPTH_TEST);
}

function draw() {
	resize();
	gl.viewport(0, 0, view_width, view_height);
	gl.clear(gl.COLOR_BUFFER_BIT | gl.DEPTH_BUFFER_BIT);
	if(camera_rot) {
		camera.gyro_x += 0.001;
	}
	camera.update(view, proj, position);
	
	shader.bind();
	var model = m4.multiplyAll([m4.translation(0, -0.3, 0), m4.xRotation(-90 * DEG_TO_RAD), m4.xyzScaling(0.02)]);
	var view_model = m4.multiply(view, model);
	var inverse_view_model = m3.from_m4(m4.inverse(view_model));
	var light_pos_view = m3.multiply_v3(m3.from_m4(view_model), lightPos);

	gl.uniformMatrix4fv(shader.loc("u_world"), false, new Float32Array(model));
	gl.uniformMatrix4fv(shader.loc("u_view"), false, new Float32Array(view));
	gl.uniformMatrix4fv(shader.loc("u_proj"), false, new Float32Array(proj));
	gl.uniformMatrix3fv(shader.loc("u_normal_matrix"), true, new Float32Array(inverse_view_model));
	gl.uniform3f(shader.loc("uLightIntensity"), intensity, intensity, intensity);
	gl.uniform3fv(shader.loc("uLightPos"), new Float32Array(light_pos_view));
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
