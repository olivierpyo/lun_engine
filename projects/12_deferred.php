<?php 
	$LUN_PATH = "../";
	//$LUN_PATH = "https://olivierpyo.com/lun_engine/1.2/";
?>

<!doctype html>
<html>
	<head>
		<title>Deferred shading</title>
		<link rel="icon" type="image/x-icon" href="favicon.png">
		<link rel="stylesheet" href="<?php echo $LUN_PATH; ?>lun.css">
	</head>
	<script src="<?php echo $LUN_PATH; ?>lun.js"></script>
	<?php require $LUN_PATH . "body.php";?>
</html>

<script id="_12_classic_v" type="shader"><?php require "shader/12_classic.vert";?></script>
<script id="_12_classic_f" type="shader"><?php require "shader/12_classic.frag";?></script>
<script id="_12_forward_v" type="shader"><?php require "shader/12_forward.vert";?></script>
<script id="_12_forward_f" type="shader"><?php require "shader/12_forward.frag";?></script>
<script id="_12_fullscreen_v" type="shader"><?php require "shader/12_fullscreen.vert";?></script>
<script id="_12_fullscreen_f" type="shader"><?php require "shader/12_fullscreen.frag";?></script>

<script>
<?php require $LUN_PATH . "variables.js";?>
gl.getExtension("EXT_color_buffer_float");

var camera = new Camera();
var shader = new Shader();
var shader_classic = new Shader();
var shader_fullscreen = new Shader();
var renderer = new Renderer();
var gbuffer = new GBuffer();
gbuffer.init(view_width, view_height, gl.RGBA32F, gl.RGBA, gl.FLOAT, gl.NEAREST, gl.CLAMP_TO_EDGE);

//var light_pos = [];
//var light_color = [];
var lum_pos = new Float32Array(300);
var lum_color = new Float32Array(300);
var lum_pos1 = new Float32Array(300);
var lum_color1 = new Float32Array(300);
var lum_pos2 = new Float32Array(300);
var lum_color2 = new Float32Array(300);
var cubes_centers = new Float32Array(81000);
var nb_lights = 12;
var nb_lights_max = 100;
var nb_cubes_per_line = 25;
var intensity = 4.0;
var rotation = [0,0,0];
var is_animated = true;
var is_gbuffer = true;
var nb_instances = -1;
var cube_size = 1.0;
var light_animation = 0.0;
var light_animation_speed = 0.005;
var is_light_animation = true;

var gui = new Gui("Deferred shading");
gui.begin();
gui.value("FPS : ", fps, "fps");
gui.button("Reload shaders", "loadShaders();");
gui.space();
gui.section("Cubes");
gui.checkbox("Animation", is_animated, "is_animated");
gui.sliderInt("Instances", nb_cubes_per_line, "nb_cubes_per_line", 1, 30, 1, "updateCubes();");
gui.slider("Size", cube_size, "cube_size", 0.1, 4, 0.001, "updateCubes();");
gui.space();
gui.section("Light");
gui.sliderInt("nb Lights", nb_lights, "nb_lights", 1, nb_lights_max, 1);
gui.slider("Intensity", intensity, "intensity", 0, 10, 0.001);
gui.checkbox("Animation", is_light_animation, "is_light_animation");
gui.slider("Animation speed", light_animation_speed, "light_animation_speed", 0.001, 0.05, 0.0001);
gui.button("Randomize lights", "updateLights();");
gui.space();
gui.section("Deferred shading");
gui.checkbox("ON / OFF", is_gbuffer, "is_gbuffer");
gui.multiText(["0: Position","1: Normal","2: Albedo"]);
gui.texture(gbuffer.position, 128);
gui.texture(gbuffer.normal, 128);
gui.texture(gbuffer.albedo, 128);
<?php require $LUN_PATH . "camera_gui.js";?>
gui.end();

function loadShaders() {
	shader.load("12_forward");
	shader_classic.load("12_classic");
	shader_fullscreen.load("12_fullscreen");
}

function getRandomMinMax(min, max) {
	return min + (Math.random() * (max - min));
}

function updateLights() { // create new set of lights, completely
	for(var i = 0; i < nb_lights_max; i++) {
		for(var j = 0; j < 3; j++) {
			var id = i * 3 + j;
			lum_pos1[id] = getRandomMinMax(-10, 10);
			lum_pos2[id] = getRandomMinMax(-10, 10);
			lum_color1[id] = Math.random();
			lum_color2[id] = Math.random();
		}
	}
	light_animation = 0.0;
	computeLights();
}

function nextLights() { // at end of animation we create next "keyframes"
	for(var i = 0; i < nb_lights_max; i++) {
		for(var j = 0; j < 3; j++) {
			var id = i * 3 + j;
			lum_pos1[id] = lum_pos2[id];
			lum_pos2[id] = getRandomMinMax(-10, 10);
			lum_color1[id] = lum_color2[id];
			lum_color2[id] = Math.random();
		}
	}
}

function computeLights() { // compute mix between light 1 and 2 (animation)
	for(var i = 0; i < nb_lights_max * 3; i++) {
		lum_pos[i] = lum_pos1[i]*(1-light_animation) + lum_pos2[i]*light_animation;
		lum_color[i] = lum_color1[i]*(1-light_animation) + lum_color2[i]*light_animation;
	}
}

function updateCubes() {
	var id = 0, test = 0;
	nb_instances = nb_cubes_per_line * nb_cubes_per_line * nb_cubes_per_line;
	for(var i = 0; i < nb_cubes_per_line; i++) {
		for(var j = 0; j < nb_cubes_per_line; j++) {
			for(var k = 0; k < nb_cubes_per_line; k++) {
				if(
					i == 0 || i == nb_cubes_per_line-1 ||
					j == 0 || j == nb_cubes_per_line-1 ||
					k == 0 || k == nb_cubes_per_line-1
				) {
					var x = k / (nb_cubes_per_line - 1);
					var y = j / (nb_cubes_per_line - 1);
					var z = i / (nb_cubes_per_line - 1);
					cubes_centers[id + 0] = x * 2 - 1;
					cubes_centers[id + 1] = y * 2 - 1;
					cubes_centers[id + 2] = z * 2 - 1;
					id += 3;
					test++;
				}
			}
		}
	}
	for(var i = 0; i < nb_cubes_per_line; i++) {
		for(var j = 0; j < nb_cubes_per_line; j++) {
			for(var k = 0; k < nb_cubes_per_line; ++k) {
				if(
					i != 0 && i != nb_cubes_per_line-1 &&
					j != 0 && j != nb_cubes_per_line-1 &&
					k != 0 && k != nb_cubes_per_line-1
				) {
					var x = k / (nb_cubes_per_line - 1);
					var y = j / (nb_cubes_per_line - 1);
					var z = i / (nb_cubes_per_line - 1);
					cubes_centers[id + 0] = x * 2 - 1;
					cubes_centers[id + 1] = y * 2 - 1;
					cubes_centers[id + 2] = z * 2 - 1;
					id += 3;
				}
			}
		}
	}
    renderer.initFromMesh(Mesh.Cube(cube_size), Renderer.POSITION, Renderer.NORMAL);
    renderer.enableInstancedMode(nb_instances);
    renderer.addInstancedAttrib3f(2, cubes_centers, 1);
}

function init() {
	loadShaders();

	camera.set3rdPersonMode();	
	//camera.gyro_x = PI*1.7;
	//camera.gyro_y = -PI*0.05;
	camera.moveInstantly(0, 0, 0);
	camera.setDistance(2.5);

	updateCubes();
	updateLights();
	computeLights();

    gl.clearColor(0.1, 0.1, 0.1, 1);
	gl.enable(gl.DEPTH_TEST);
	gl.enable(gl.CULL_FACE);
	gui.textureManager.init();
}

function draw() {
	resize();
	gl.viewport(0, 0, view_width, view_height);
	gl.clear(gl.COLOR_BUFFER_BIT | gl.DEPTH_BUFFER_BIT);
	camera.update(view, proj, position);

	if(is_light_animation) {
		light_animation += light_animation_speed;
		if(light_animation > 1.0) {
			light_animation -= 1.0;
			nextLights();
		}
		computeLights();
	}

	if(is_animated) {
		rotation = v3.add(rotation, [0.2, 0.5, 0.3]);
		if(rotation[0] > 180) { rotation[0] -= 360; }
		if(rotation[1] > 180) { rotation[1] -= 360; }
		if(rotation[2] > 180) { rotation[2] -= 360; }
	}
	else {
		rotation = v3.multiply(rotation, [0.9, 0.9, 0.9]);
	}
	var model = m4.multiplyAll([
		m4.xRotation(rotation[0] * DEG_TO_RAD),
		m4.zRotation(rotation[1] * DEG_TO_RAD),
		m4.yRotation(rotation[2] * DEG_TO_RAD)
	]);

	if(is_gbuffer) {
		gl.clearColor(0.0, 0.0, 0.0, 1);
		gbuffer.bind();
		shader.bind();
		gl.clear(gl.COLOR_BUFFER_BIT | gl.DEPTH_BUFFER_BIT);
		gl.enable(gl.DEPTH_TEST);
		var inverse_view = m4.inverse(view);
		gl.uniformMatrix4fv(shader.loc("u_model"), false, model);
		gl.uniformMatrix4fv(shader.loc("u_view"), false, view);
		gl.uniformMatrix4fv(shader.loc("u_proj"), false, proj);
		gl.uniformMatrix3fv(shader.loc("u_normal_matrix"), true, m3.from_m4(inverse_view));
		gl.uniform3f(shader.loc("u_albedo"), 1, 1, 1);
		renderer.drawElementsInstanced();

		gl.clearColor(0.1, 0.1, 0.1, 1);
		gbuffer.unbind();
		shader_fullscreen.bind();
		gl.clear(gl.COLOR_BUFFER_BIT | gl.DEPTH_BUFFER_BIT);
		gbuffer.position.linkAndBind(shader_fullscreen, "u_pos", 0);
		gbuffer.normal.linkAndBind(shader_fullscreen, "u_normal", 1);
		gbuffer.albedo.linkAndBind(shader_fullscreen, "u_albedo", 2);
		gl.uniform1f(shader_fullscreen.loc("u_intensity"), intensity);
		gl.uniform1i(shader_fullscreen.loc("nb_lum"), nb_lights);
		gl.uniform3fv(shader_fullscreen.loc("pos_lum"), lum_pos);
		gl.uniform3fv(shader_fullscreen.loc("col_lum"), lum_color);
		gl.drawArrays(gl.TRIANGLES, 0, 3);
	}
	else {
		gl.clearColor(0.1, 0.1, 0.1, 1);
		gbuffer.unbind();
		shader_classic.bind();
		gl.clear(gl.COLOR_BUFFER_BIT | gl.DEPTH_BUFFER_BIT);
		gl.enable(gl.DEPTH_TEST);
		var inverse_view = m4.inverse(view);
		gl.uniformMatrix4fv(shader_classic.loc("u_model"), false, model);
		gl.uniformMatrix4fv(shader_classic.loc("u_view"), false, view);
		gl.uniformMatrix4fv(shader_classic.loc("u_proj"), false, proj);
		gl.uniformMatrix3fv(shader_classic.loc("u_normal_matrix"), true, m3.from_m4(inverse_view));
		gl.uniform1f(shader_classic.loc("u_intensity"), intensity);
		gl.uniform1i(shader_classic.loc("nb_lum"), nb_lights);
		gl.uniform3fv(shader_classic.loc("pos_lum"), lum_pos);
		gl.uniform3fv(shader_classic.loc("col_lum"), lum_color);
		/*for (int i = 0; i < nb_cubes_per_line * nb_cubes_per_line * nb_cubes_per_line; i++)
		{
			int id = i * 3;
			glUniform3f(4, cubes_centers[id + 0], cubes_centers[id + 1], cubes_centers[id + 2]);
			renderer.draw();
		}*/
		renderer.drawElementsInstanced();
	}

	updateFps();
	gui.update();
	gui.textureManager.update(view_width, view_height);
	requestAnimationFrame(draw);
}

function resize() {
	view_width = viewport.clientWidth;
	view_height = viewport.clientHeight;
	if(viewport.width !== view_width || viewport.height !== view_height) {
		gbuffer.resize(view_width, view_height);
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
