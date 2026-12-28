<?php 
	$LUN_PATH = "../";
	//$LUN_PATH = "https://olivierpyo.com/lun_engine/1.2/";
?>

<!doctype html>
<html>
	<head>
		<title>Water</title>
		<link rel="icon" type="image/x-icon" href="favicon.png">
		<link rel="stylesheet" href="<?php echo $LUN_PATH; ?>lun.css">
	</head>
	<script src="<?php echo $LUN_PATH; ?>lun.js"></script>
	<?php require $LUN_PATH . "body.php";?>
</html>

<script id="_19_terrain_v" type="shader"><?php require "shader/19_terrain.vert";?></script>
<script id="_19_terrain_f" type="shader"><?php require "shader/19_terrain.frag";?></script>
<script id="_19_water_v" type="shader"><?php require "shader/19_water.vert";?></script>
<script id="_19_water_f" type="shader"><?php require "shader/19_water.frag";?></script>
<script id="_19_sky_v" type="shader"><?php require "shader/19_sky.vert";?></script>
<script id="_19_sky_f" type="shader"><?php require "shader/19_sky.frag";?></script>

<script>
<?php require $LUN_PATH . "variables.js";?>

var camera = new Camera();

// Terrain
var shader_terrain = new Shader();
var renderer_terrain = new Renderer();
var texture = new Texture2D();
var resolution = 128;
var scale = 20.0;
var terrainElevation = 12.0;
var noise = [5.5, 2.0];
var noiseScale = [1.0, 1.0];
var startHeight = 0.01;
var weight = 10.0;
var mult = 0.3;
var noisePower = 2.0;
var frequency = 10;

// Env map
var shader_sky = new Shader();
var renderer_sky = new Renderer();
var texture_sky = new TextureCubeMap();

// Water
var shader_water = new Shader();
var renderer_water = new Renderer();
var waterLevel = 0.0;
var animation = 0.0;
var wave_distorsion = 0.5;
var wave_size = 0.5;

// Light
var lightPos = [0.0, -10.0, 0.0];
var lightIntensity = [1.0, 1.0, 1.0];

// TP
var fbuffer = new FBuffer();
var texture_distorsion = new Texture2D();

const REFLEXION_W = 1024, REFLEXION_H = 1024;

var gui = new Gui("Water");
gui.begin();
gui.value("FPS : ", fps, "fps");
gui.button("Reload shaders", "loadShaders();");
gui.space();
gui.section("Water");
gui.slider("Water level", waterLevel, "waterLevel", -0.1, 0.1, 0.001);
gui.slider("Wave distorsion", wave_distorsion, "wave_distorsion", 0, 1, 0.001);
gui.slider("Wave size", wave_size, "wave_size", 0.1, 2, 0.001);
//gui.texture(fbuffer.texture, 256);
<?php require $LUN_PATH . "camera_gui.js";?>
gui.end();

// --- ALL THAT IS INCLUDED IN LOADING BAR ---
texture.load("resources/textures/rock.png");
texture_distorsion.load("resources/distortion_map.png");
texture_sky.load(512, [
	"./resources/skybox/left.jpg",
	"./resources/skybox/right.jpg",
	"./resources/skybox/top.jpg",
	"./resources/skybox/bottom.jpg",
	"./resources/skybox/front.jpg",
	"./resources/skybox/back.jpg"
]);

function loadShaders() {
	shader_terrain.load("19_terrain");
	shader_water.load("19_water");
	shader_sky.load("19_sky");
}

function init() {
	loadShaders();

	camera.set3rdPersonMode();	
	//camera.gyro_x = 0;
	//camera.gyro_y = -PI*0.05;
	camera.distance = 0.5;
	camera.player = [6, 0.5, 2];
	camera.moveInstantly();
	

	renderer_terrain.initFromMesh(Mesh.Grid(resolution, resolution, scale, true), Renderer.POSITION, Renderer.TEXCOORD);
	renderer_water.initFromMesh(Mesh.Plane(scale, true), Renderer.POSITION, Renderer.TEXCOORD);
	renderer_sky.initFromMesh(Mesh.Cube(), Renderer.POSITION);

    // TP
    fbuffer.init(REFLEXION_W, REFLEXION_H);

    gl.clearColor(0.1, 0.1, 0.1, 1);
	gl.enable(gl.DEPTH_TEST);
	gl.enable(gl.CULL_FACE);
	gui.textureManager.init();
}

function draw() {
	resize();
	//gl.viewport(0, 0, view_width, view_height);
	//gl.clear(gl.COLOR_BUFFER_BIT | gl.DEPTH_BUFFER_BIT);
	camera.update(frame_time);
	var view = camera.view_matrix;
	var proj = camera.proj_matrix;
	var position = camera.position;

	animation += 0.001;

    var reflectionTrans = [
		1.0, 0.0, 0.0, 0.0,
		0.0,-1.0, 0.0, 2.0 * waterLevel,
		0.0, 0.0, 1.0, 0.0,
		0.0, 0.0, 0.0, 1.0
	];
	var reflection_view = m4.multiply(view, reflectionTrans);
	var proj_view = m4.multiply(proj, view);
	var proj_reflection_view = m4.multiply(proj, reflection_view);

	fbuffer.bind();
	gl.viewport(0, 0, REFLEXION_W, REFLEXION_H);
	gl.clear(gl.COLOR_BUFFER_BIT | gl.DEPTH_BUFFER_BIT);
	drawEnvmap(proj, reflection_view);
	drawTerrain(proj_reflection_view, 1);
	fbuffer.unbind();

	gl.viewport(0, 0, view_width, view_height);
	gl.clear(gl.COLOR_BUFFER_BIT | gl.DEPTH_BUFFER_BIT);
	gl.blendFunc(gl.SRC_ALPHA, gl.ONE_MINUS_SRC_ALPHA);
    
    drawEnvmap(proj, view);
	drawTerrain(proj_view, 0);
	drawWater(proj_view, position);

	updateFps();
	gui.update();
	gui.textureManager.update(view_width, view_height);
	requestAnimationFrame(draw);
}

function drawEnvmap(proj, view) {
	gl.disable(gl.DEPTH_TEST);
	gl.disable(gl.CULL_FACE);
	gl.disable(gl.BLEND);
	shader_sky.bind();
	texture_sky.linkAndBind(shader_sky, "u_cubemap", 0);
	gl.uniformMatrix4fv(shader_sky.loc("u_view"), false, m4.skybox(view));
	gl.uniformMatrix4fv(shader_sky.loc("u_proj"), false, proj);
	renderer_sky.drawElements();
}

function drawTerrain(proj_view, clipPlane) {
	gl.enable(gl.DEPTH_TEST);
	gl.disable(gl.CULL_FACE);
	gl.disable(gl.BLEND);
	shader_terrain.bind();
	gl.uniformMatrix4fv(shader_terrain.loc("u_proj_view"), false, proj_view);
	gl.uniform1i(shader_terrain.loc("uResolution"), resolution);
	gl.uniform1f(shader_terrain.loc("uTerrainElevation"), terrainElevation);
	gl.uniform2fv(shader_terrain.loc("uNoiseOffset"), noise);
	gl.uniform2fv(shader_terrain.loc("uNoiseScale"), noiseScale);
	gl.uniform1f(shader_terrain.loc("uStartHeight"), startHeight);
	gl.uniform1f(shader_terrain.loc("uWeight"), weight);
	gl.uniform1f(shader_terrain.loc("uMult"), mult);
	gl.uniform1i(shader_terrain.loc("uFrequency"), frequency);
	gl.uniform1f(shader_terrain.loc("uNoisePower"), noisePower);
	gl.uniform1f(shader_terrain.loc("u_waterLevel"), waterLevel);
	gl.uniform1i(shader_terrain.loc("u_clipPlane"), clipPlane);
	gl.uniform3fv(shader_terrain.loc("uLightPos"), lightPos);
	gl.uniform3fv(shader_terrain.loc("uLightIntensity"), lightIntensity);
	texture.linkAndBind(shader_terrain, "u_tex_terrain", 0);
	renderer_terrain.drawElements();
}

function drawWater(proj_view, position) {
	gl.enable(gl.DEPTH_TEST);
	gl.disable(gl.CULL_FACE);
	gl.enable(gl.BLEND);
	shader_water.bind();
	fbuffer.linkAndBindTexture(shader_water, "tex_reflection", 0);
	texture_distorsion.linkAndBind(shader_water, "tex_distortion", 1);
	gl.uniformMatrix4fv(shader_water.loc("u_proj_view"), false, proj_view);
	gl.uniform1f(shader_water.loc("uWaterLevel"), waterLevel * 20.0);
	gl.uniform1f(shader_water.loc("u_time"), animation);
	gl.uniform1f(shader_water.loc("u_wave_distorsion"), wave_distorsion);
	gl.uniform1f(shader_water.loc("u_wave_size"), wave_size);
	gl.uniform3fv(shader_water.loc("u_camera"), position);
	renderer_water.drawElements();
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
