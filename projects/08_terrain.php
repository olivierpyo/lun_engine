<?php 
	$LUN_PATH = "../";
	//$LUN_PATH = "https://olivierpyo.com/lun_engine/1.2/";
?>

<!doctype html>
<html>
	<head>
		<title>Terrain</title>
		<link rel="icon" type="image/x-icon" href="favicon.png">
		<link rel="stylesheet" href="<?php echo $LUN_PATH; ?>lun.css">
	</head>
	<script src="<?php echo $LUN_PATH; ?>lun.js"></script>
	<?php require $LUN_PATH . "body.php";?>
</html>

<script id="_08_v" type="shader"><?php require "shader/08.vert";?></script>
<script id="_08_f" type="shader"><?php require "shader/08.frag";?></script>

<script>
<?php require $LUN_PATH . "variables.js";?>

var shader = new Shader();
var camera = new Camera();
var renderer = new Renderer();
var texture = new Texture2D();

var lightPos = [100, 100, 10];
var intensity = 12;
var ka = [1, 1, 1]; // Ambient
var kd = [1, 1, 1]; // Diffus
var ks = [1, 1, 1]; // Specular
var ns = 100; // Shininess
var terrainElevation = 20;
var noise = [9.1, 5.4];
var noiseScale = [0.5, 0.5];
var startHeight = 0.2;
var weight = 5;
var mult = 1;
var noisePower = 3.7;
var frequency = 10, resolution = 10;

var gui = new Gui("Terrain");
gui.begin();
gui.value("FPS : ", fps, "fps");
gui.button("Reload shaders", "loadShaders();");
gui.space();
gui.slider("Intensity", intensity, "intensity", 0, 16, 0.01);
gui.slider("X", lightPos[0], "lightPos[0]", -100, 100, 0.1);
gui.slider("Y", lightPos[1], "lightPos[1]", -100, 100, 0.1);
gui.slider("Z", lightPos[2], "lightPos[2]", -100, 100, 0.1);
gui.space();
gui.slider("R", kd[0], "kd[0]", 0, 1, 0.001);
gui.slider("G", kd[1], "kd[1]", 0, 1, 0.001);
gui.slider("B", kd[2], "kd[2]", 0, 1, 0.001);
gui.slider("Shiniess", ns, "ns", 0, 100, 0.1);
gui.space();
gui.text("Generation");
gui.slider("Elevation", terrainElevation, "terrainElevation", 0, 140, 0.1);
gui.slider("Noise X", noise[0], "noise[0]", -10, 10, 0.01);
gui.slider("Noise Y", noise[1], "noise[1]", -10, 10, 0.01);
gui.slider("Noise scale X", noiseScale[0], "noiseScale[0]", 0.5, 2, 0.001);
gui.slider("Noise scale Y", noiseScale[1], "noiseScale[1]", 0.5, 2, 0.001);
gui.slider("StartHeight", startHeight, "startHeight", 0.01, 10, 0.01);
gui.slider("Weight", weight, "weight", 0.01, 10, 0.01);
gui.slider("Mult", mult, "mult", 0.01, 10, 0.01);
gui.slider("Noise power", noisePower, "noisePower", 1, 20, 0.1);
gui.sliderInt("Frequency", frequency, "frequency", 1, 40, 1);
gui.sliderInt("Resolution", resolution, "resolution", 1, 40, 1);
<?php require $LUN_PATH . "camera_gui.js";?>
gui.end();

// --- ALL THAT IS INCLUDED IN LOADING BAR ---
texture.load("resources/textures/rock.png");

function loadShaders() {
	shader.load("08");
}

function init() {
	loadShaders();

	camera.set3rdPersonMode();	
	camera.gyro_x = PI*1.7;
	camera.gyro_y = -PI*0.1;
	camera.moveInstantly(0, 0, 0);

	renderer.initFromMesh(Mesh.Grid(255, 255, 4, true), Renderer.POSITION, Renderer.NORMAL, Renderer.TEXCOORD);

    gl.clearColor(0.1, 0.1, 0.1, 1);
	gl.enable(gl.DEPTH_TEST);
}

function draw() {
	resize();
	gl.viewport(0, 0, view_width, view_height);
	gl.clear(gl.COLOR_BUFFER_BIT | gl.DEPTH_BUFFER_BIT);
	camera.update(view, proj, position);
	
	shader.bind();
	var model = m4.identity();
	var view_model = m4.multiply(view, model);
	var inverse_view_model = m3.from_m4(m4.inverse(view_model));	
	var light_pos_view = m3.multiply_v3(m3.from_m4(view_model), lightPos);
	texture.linkAndBind(shader, "u_tex", 0);
	gl.uniformMatrix4fv(shader.loc("uModelMatrix"), false, model);
	gl.uniformMatrix4fv(shader.loc("uViewMatrix"), false, view);
	gl.uniformMatrix4fv(shader.loc("uProjectionMatrix"), false, proj);
	gl.uniformMatrix3fv(shader.loc("uMVnormalMatrix"), true, inverse_view_model);
	gl.uniform3f(shader.loc("uLightIntensity"), intensity, intensity, intensity);
	gl.uniform3fv(shader.loc("uLightPos"), light_pos_view);
	gl.uniform3fv(shader.loc("uKa"), ka);
	gl.uniform3fv(shader.loc("uKd"), kd);
	gl.uniform3fv(shader.loc("uKs"), ks);
	gl.uniform1f(shader.loc("uNs"), ns);
	gl.uniform1f(shader.loc("uTerrainElevation"), terrainElevation);
	gl.uniform2fv(shader.loc("uNoiseOffset"), noise);
	gl.uniform2fv(shader.loc("uNoiseScale"), noiseScale);
	gl.uniform1f(shader.loc("uStartHeight"), startHeight);
	gl.uniform1f(shader.loc("uWeight"), weight);
	gl.uniform1f(shader.loc("uMult"), mult);
	gl.uniform1f(shader.loc("uNoisePower"), noisePower);
	gl.uniform1i(shader.loc("uFrequency"), frequency);
	gl.uniform1i(shader.loc("uResolution"), resolution);
	renderer.drawElements();
	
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
