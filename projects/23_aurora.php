<?php 
	$LUN_PATH = "../";
	//$LUN_PATH = "https://olivierpyo.com/lun_engine/1.2/";
?>

<!doctype html>
<html>
	<head>
		<title>Aurora</title>
		<link rel="icon" type="image/x-icon" href="favicon.png">
		<link rel="stylesheet" href="<?php echo $LUN_PATH; ?>lun.css">
	</head>
	<script src="<?php echo $LUN_PATH; ?>lun.js"></script>
	<?php require $LUN_PATH . "body.php";?>
</html>

<script id="_23_glass_aurora_v" type="shader"><?php require "shader/23_glass_aurora.vert";?></script>
<script id="_23_glass_aurora_f" type="shader"><?php require "shader/23_glass_aurora.frag";?></script>
<script id="_23_aurora_v" type="shader"><?php require "shader/23_aurora.vert";?></script>
<script id="_23_aurora_f" type="shader"><?php require "shader/23_aurora.frag";?></script>

<script>
<?php require $LUN_PATH . "variables.js";?>

var camera = new Camera();
var shader = new Shader();
var shader_skybox = new Shader();
var renderer = new Renderer();
var renderer_skybox = new Renderer();
var texture_skybox = new TextureCubeMap();
var rotation = 0;
var rotation_speed = 1.0;
var animation = 0.0;

var gui = new Gui("Aurora");
gui.begin();
gui.value("FPS : ", fps, "fps");
gui.button("Reload shaders", "loadShaders();");
gui.slider("Speed", rotation_speed, "rotation_speed", 0.0, 10.0, 0.01);
<?php require $LUN_PATH . "camera_gui.js";?>
gui.end();

// --- ALL THAT IS INCLUDED IN LOADING BAR ---
texture_skybox.load(2048, [
	"./resources/skybox/px.jpg",
	"./resources/skybox/nx.jpg",
	"./resources/skybox/py.jpg",
	"./resources/skybox/ny.jpg",
	"./resources/skybox/pz.jpg",
	"./resources/skybox/nz.jpg"
]);

function loadShaders() {
	shader.load("23_glass_aurora");
	shader_skybox.load("23_aurora");
}

function init() {
	loadShaders();

	camera.set3rdPersonMode();
	camera.distance = 10;
	camera.rotate(PI*0.15, PI*0.5);
	camera.rotate(PI * -0.08, -PI * 0.57);
	camera.moveInstantly();

	/*renderer.initFromMesh(
		Mesh.Sphere(2, 4, 1),
		Renderer.POSITION,
		Renderer.NORMAL
	);*/

	

	// Losange (let's do it manually with a custom renderer)
	//var pos = [0,-1,0,0.65,0,0,-0.65,0,0,0,1,0];
	//var nor = [0,0,1,0,0,1,0,0,1,0,0,1];
	//var ind = [0,1,2,2,1,3];
	var t = 0.05; // thickness
	var pos = [
		0,-1,t,0.65,0,t,-0.65,0,t,0,1,t,
		0,-1,-t,0.65,0,-t,-0.65,0,-t,0,1,-t,
		0,-1,t,-0.65,0,t,-0.65,0,-t,0,-1,-t,
		0,-1,-t,0.65,0,-t,0.65,0,t,0,-1,t,
		0,1,-t,-0.65,0,-t,-0.65,0,t,0,1,t,
		0,1,t,0.65,0,t,0.65,0,-t,0,1,-t
	];
	var nor = [
		0,0,1,0,0,1,0,0,1,0,0,1,
		0,0,-1,0,0,-1,0,0,-1,0,0,-1,
		-0.65,-1,0,-0.65,-1,0,-0.65,-1,0,-0.65,-1,0,
		0.65,-1,0,0.65,-1,0,0.65,-1,0,0.65,-1,0,
		-0.65,1,0,-0.65,1,0,-0.65,1,0,-0.65,1,0,
		0.65,1,0,0.65,1,0,0.65,1,0,0.65,1,0
	];
	var ind = [
		0,1,2,2,1,3,
		4,6,5,5,6,7,
		8,9,10,10,11,8,
		12,13,14,14,15,12,
		16,17,18,18,19,16,
		20,21,22,22,23,20
	];
	for(var i=0; i<pos.length; i++) {
		pos[i] *= 0.8;
	}
	renderer.init(24); // vertex count
	renderer.addAttrib3f(0, new Float32Array(pos)); // position
	renderer.addAttrib3f(1, new Float32Array(nor)); // normal
	renderer.addElementArray(new Uint16Array(ind)); // indices


	renderer_skybox.initFromMesh(Mesh.Cube(1), Renderer.POSITION, Renderer.TEXCOORD);
	

    gl.clearColor(0.1, 0.1, 0.1, 1);
	gl.enable(gl.DEPTH_TEST);
}

function draw() {
	resize();
	gl.viewport(0, 0, view_width, view_height);
	gl.clear(gl.COLOR_BUFFER_BIT | gl.DEPTH_BUFFER_BIT);
	camera.update(frame_time);
	var view = camera.view_matrix;
	var proj = camera.proj_matrix;
	var position = camera.position;

	rotation += rotation_speed;
	if(rotation > 180) { rotation -= 360; }
	animation += 0.1;

	gl.disable(gl.DEPTH_TEST);
	shader_skybox.bind();
	gl.uniformMatrix4fv(shader_skybox.loc("u_view"), false, m4.skybox(view));
	gl.uniformMatrix4fv(shader_skybox.loc("u_proj"), false, proj);
	gl.uniform1f(shader_skybox.loc("u_time"), animation);
	renderer_skybox.drawElements();
	
	gl.enable(gl.DEPTH_TEST);
	shader.bind();
	var world = m4.yRotation(rotation * DEG_TO_RAD);
	gl.uniformMatrix4fv(shader.loc("u_world"), false, new Float32Array(world));
	gl.uniformMatrix4fv(shader.loc("u_view"), false, new Float32Array(view));
	gl.uniformMatrix4fv(shader.loc("u_proj"), false, new Float32Array(proj));
	texture_skybox.linkAndBind(shader, "u_cubemap", 0);
	gl.uniform3fv(shader.loc("u_camera"), position);
	var s = 6;
	for(var y=-s; y<=s; y++) {
		for(var x=0; x<=s-Math.abs(y); x++) {
			var vx = x - 0.5 * (s - Math.abs(y));
			var vr = vx * 16 + y * 2 + rotation;
			gl.uniformMatrix4fv(shader.loc("u_world"), false, new Float32Array(
				m4.yRotation(vr * DEG_TO_RAD)
			));
			gl.uniform1f(shader.loc("u_x"), vx + Math.cos(vr * DEG_TO_RAD * 2.0) * 0.1);
			gl.uniform1f(shader.loc("u_y"), y);
			renderer.drawElements();
		}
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
function keyPress(e) 		{ camera.keyPress(e.key); }
function keyRelease(e) 		{ camera.keyRelease(e.key); }
function mouseWheel(e) 		{ camera.mouseWheel(e.deltaX, e.deltaY);}

function phonePress(e) 		{ camera.mousePress(null, e.touches[0].clientX, e.touches[0].clientY); }
function phoneRelease(e) 	{ camera.mouseRelease(null, e.touches[0].clientX, e.touches[0].clientY); }
function phoneMove(e) 		{ camera.mouseMove(e.touches[0].clientX, e.touches[0].clientY); }

<?php require $LUN_PATH . "start.js";?>
</script>
