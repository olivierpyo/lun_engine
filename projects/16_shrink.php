<?php 
	$LUN_PATH = "../";
	//$LUN_PATH = "https://olivierpyo.com/lun_engine/1.2/";
?>

<!doctype html>
<html>
	<head>
		<title>Shrink triangles</title>
		<link rel="icon" type="image/x-icon" href="favicon.png">
		<link rel="stylesheet" href="<?php echo $LUN_PATH; ?>lun.css">
	</head>
	<script src="<?php echo $LUN_PATH; ?>lun.js"></script>
	<?php require $LUN_PATH . "body.php";?>
</html>

<script id="_16_shrink_v" type="shader"><?php require "shader/16_shrink.vert";?></script>
<script id="_16_shrink_f" type="shader"><?php require "shader/16_shrink.frag";?></script>

<script>
<?php require $LUN_PATH . "variables.js";?>

var camera = new Camera();
var shader = new Shader();
var car = new Obj();

var animation = 0;
var animation_speed = 1;

var gui = new Gui("Shrink triangles");
gui.begin();
gui.value("FPS : ", fps, "fps");
gui.button("Reload shaders", "loadShaders();");
gui.space();
gui.slider("Animation speed", animation_speed, "animation_speed", 0, 4, 0.001);
<?php require $LUN_PATH . "camera_gui.js";?>
gui.end();

// --- ALL THAT IS INCLUDED IN LOADING BAR ---
Obj.request(car, "./resources/models/", "mustang_GT.obj", "mustang_GT.mtl");

function loadShaders() {
	shader.load("16_shrink");
}

function init() {
	loadShaders();

	camera.set3rdPersonMode();	
	//camera.gyro_x = PI*1.7;
	//camera.gyro_y = -PI*0.05;
	camera.moveInstantly(0, 0, 0);
	camera.setDistance(1);

	car.load();
	car.initRenderer(Renderer.POSITION, Renderer.NORMAL);
	for(var i = 0; i < car.mesh_list.length; i++) {
		var centers = [];
		var list = car.mesh_list[i].position;
		for(var j = 0; j < list.length; j += 9) {
			var x = (list[j] + list[j+3] + list[j+6]) / 3;
			var y = (list[j+1] + list[j+4] + list[j+7]) / 3;
			var z = (list[j+2] + list[j+5] + list[j+8]) / 3;
			for(var k = 0; k < 3; k++) {
				centers.push(x);
				centers.push(y);
				centers.push(z);
			}
		}
		car.renderer_list[i].addAttrib3f(2, new Float32Array(centers));
	}

    gl.clearColor(0.1, 0.1, 0.1, 1);
	gl.enable(gl.DEPTH_TEST);
}

function draw() {
	resize();
	gl.viewport(0, 0, view_width, view_height);
	gl.clear(gl.COLOR_BUFFER_BIT | gl.DEPTH_BUFFER_BIT);
	camera.update(view, proj, position);

	animation += animation_speed;
	var model = m4.multiplyAll([
		m4.translation(0, -2, -0.2),
		m4.xyzScaling(0.1),
		m4.xRotation(-90 * DEG_TO_RAD)
	]);
	shader.bind();
	gl.uniformMatrix4fv(shader.loc("u_model"), false, model);
	gl.uniformMatrix4fv(shader.loc("u_view"), false, view);
	gl.uniformMatrix4fv(shader.loc("u_proj"), false, proj);
	gl.uniform1f(shader.loc("u_shrink"), animation);
	//gl.uniform3f(shader.loc("u_light_pos"), 1, 0.5, 1);
	car.draw();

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
