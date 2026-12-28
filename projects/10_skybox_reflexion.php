<?php 
	$LUN_PATH = "../";
	//$LUN_PATH = "https://olivierpyo.com/lun_engine/1.2/";
?>

<!doctype html>
<html>
	<head>
		<title>Skybox & Reflexion</title>
		<link rel="icon" type="image/x-icon" href="favicon.png">
		<link rel="stylesheet" href="<?php echo $LUN_PATH; ?>lun.css">
	</head>
	<script src="<?php echo $LUN_PATH; ?>lun.js"></script>
	<?php require $LUN_PATH . "body.php";?>
</html>

<script id="_10_car_v" type="shader"><?php require "shader/10_car.vert";?></script>
<script id="_10_car_f" type="shader"><?php require "shader/10_car.frag";?></script>
<script id="_10_skybox_v" type="shader"><?php require "shader/10_skybox.vert";?></script>
<script id="_10_skybox_f" type="shader"><?php require "shader/10_skybox.frag";?></script>

<script>
<?php require $LUN_PATH . "variables.js";?>

var camera = new Camera();
var shader_car = new Shader();
var car = new Obj();
var shader_skybox = new Shader();
var renderer_skybox = new Renderer();
var texture_skybox = new TextureCubeMap();

var lightPos = [100, 0, 100];
var intensity = 15;
var reflexion = 0.35;
var camera_rot = true;

var gui = new Gui("Skybox & Reflexion");
gui.begin();
gui.value("FPS : ", fps, "fps");
gui.button("Reload shaders", "loadShaders();");
gui.space();
gui.checkbox("Camera rotation", camera_rot, "camera_rot");
gui.space();
gui.section("Directional light");
gui.slider("Intensity", intensity, "intensity", 0, 32, 0.01);
gui.slider("X", lightPos[0], "lightPos[0]", -100, 100, 0.1);
gui.slider("Y", lightPos[1], "lightPos[1]", -100, 100, 0.1);
gui.slider("Z", lightPos[2], "lightPos[2]", -100, 100, 0.1);
gui.space();
gui.section("Material");
gui.slider("Reflexion", reflexion, "reflexion", 0, 1, 0.001);
<?php require $LUN_PATH . "camera_gui.js";?>
gui.end();

// --- ALL THAT IS INCLUDED IN LOADING BAR ---
Obj.request(car, "./resources/models/", "mustang_GT.obj", "mustang_GT.mtl");
texture_skybox.load(2048, [
	"./resources/skybox/px.jpg",
	"./resources/skybox/nx.jpg",
	"./resources/skybox/py.jpg",
	"./resources/skybox/ny.jpg",
	"./resources/skybox/pz.jpg",
	"./resources/skybox/nz.jpg"
]);

function loadShaders() {
	shader_car.load("10_car");
	shader_skybox.load("10_skybox");
}

function init() {
	loadShaders();

	camera.set3rdPersonMode();	
	camera.setYGyroMode();
	camera.rotate(PI * 1.3, PI * 0.05);
	camera.moveInstantly();

	car.load();
	car.initRenderer(Renderer.POSITION, Renderer.NORMAL);
	car.linkMaterialToUniform(shader_car.loc("uKa"), Mtl.AMBIENT);
	car.linkMaterialToUniform(shader_car.loc("uKd"), Mtl.DIFFUSE);
	car.linkMaterialToUniform(shader_car.loc("uKs"), Mtl.SPECULAR);
	car.linkMaterialToUniform(shader_car.loc("uNs"), Mtl.SHININESS);
	car.linkMaterialToUniform(shader_car.loc("uOpacity"), Mtl.OPACITY);

	renderer_skybox.initFromMesh(Mesh.Cube(1), Renderer.POSITION, Renderer.TEXCOORD);

    gl.clearColor(0.1, 0.1, 0.1, 1);
	gl.enable(gl.DEPTH_TEST);
	gl.depthFunc(gl.LEQUAL);
}

function draw() {
	resize();
	gl.viewport(0, 0, view_width, view_height);
	gl.clear(gl.COLOR_BUFFER_BIT | gl.DEPTH_BUFFER_BIT);
	if (camera_rot)
	{
		camera.rotate(0.001, 0);
	}
	camera.update(frame_time);
	var view = camera.view_matrix;
	var proj = camera.proj_matrix;

	gl.disable(gl.BLEND);
	shader_skybox.bind();
	var view_skybox = m4.skybox(view);
	gl.uniformMatrix4fv(shader_skybox.loc("u_view"), false, view_skybox);
	gl.uniformMatrix4fv(shader_skybox.loc("u_proj"), false, proj);
	texture_skybox.linkAndBind(shader_skybox, "u_cubemap", 0);
	renderer_skybox.drawElements();

	gl.enable(gl.DEPTH_TEST);
	gl.enable(gl.BLEND);
	gl.blendFunc(gl.SRC_ALPHA, gl.ONE_MINUS_SRC_ALPHA);
	shader_car.bind();
	var model = m4.multiplyAll([
		m4.translation(0, -0.3, 0),
		m4.xRotation(-90 * DEG_TO_RAD),
		m4.xyzScaling(0.02)
	]);
	var model_view = m4.multiply(view, model);
	var inverse_model_view = m4.inverse(model_view);
	var inverse_model = m4.inverse(model);
	var camera_view_pos = m4.multiply_v4(m4.inverse(view), [0,0,0,1]);
	var light_model_view_pos = m3.multiply_v3(m3.from_m4(model_view), lightPos);
	gl.uniformMatrix4fv(shader_car.loc("uModelMatrix"), false, model);
	gl.uniformMatrix4fv(shader_car.loc("uViewMatrix"), false, view);
	gl.uniformMatrix4fv(shader_car.loc("uProjectionMatrix"), false, proj);
	gl.uniformMatrix3fv(shader_car.loc("uMVnormalMatrix"), true, m3.from_m4(inverse_model_view));
	gl.uniformMatrix3fv(shader_car.loc("uMnormalMatrix"), true, m3.from_m4(inverse_model));
	gl.uniform4fv(shader_car.loc("uCameraPos"), camera_view_pos);
	gl.uniform3f(shader_car.loc("uLightIntensity"), intensity, intensity, intensity);
	gl.uniform3fv(shader_car.loc("uLightPos"), light_model_view_pos);
	gl.uniform1f(shader_car.loc("uReflexion"), reflexion);
	texture_skybox.linkAndBind(shader_car, "uCubemap", 0);

	// custom drawing of .obj, non transparent firstly and transparent secondly
	for(var transparent = 0; transparent < 2; transparent++)
	{
		for(var i = 0; i < car.renderer_list.length; i++) {
			var material = car.mesh_list[i].material;
			for(var j = 0; j < car.location_list.length; j++) {				
				var type = car.material_type_list[j];
				var value;
				switch(type) {
					case Mtl.AMBIENT: value = material.ambient; break;
					case Mtl.DIFFUSE: value = material.diffuse; break;
					case Mtl.SPECULAR: value = material.specular; break;
					case Mtl.SHININESS: value = material.shininess; break;
					case Mtl.OPACITY: value = material.opacity; break;
					default: value = null;
				}
				if(type >= 4) {
					gl.uniform1f(car.location_list[j], value);
				}
				else {
					gl.uniform3fv(car.location_list[j], new Float32Array(value));
				}				
			}		
			if((transparent == 0 && material.opacity == 1.0) || (transparent == 1 && material.opacity < 1.0)) {
				car.renderer_list[i].draw();
			}
		}
	}
	//car.draw();
	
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
function keyPress(e) 		{ camera.keyPress(e.code); }
function keyRelease(e) 		{ camera.keyRelease(e.code); }
function mouseWheel(e) 		{ camera.mouseWheel(e.deltaX, e.deltaY);}

function phonePress(e) 		{ camera.mousePress(null, e.touches[0].clientX, e.touches[0].clientY); }
function phoneRelease(e) 	{ camera.mouseRelease(null, e.touches[0].clientX, e.touches[0].clientY); }
function phoneMove(e) 		{ camera.mouseMove(e.touches[0].clientX, e.touches[0].clientY); }

<?php require $LUN_PATH . "start.js";?>
</script>
