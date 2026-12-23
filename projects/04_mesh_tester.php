<?php 
	$LUN_PATH = "../";
	//$LUN_PATH = "https://olivierpyo.com/lun_engine/1.2/";
?>

<!doctype html>
<html>
	<head>
		<title>Mesh tester</title>
		<link rel="icon" type="image/x-icon" href="favicon.png">
		<link rel="stylesheet" href="<?php echo $LUN_PATH; ?>lun.css">
	</head>
	<script src="<?php echo $LUN_PATH; ?>lun.js"></script>
	<?php require $LUN_PATH . "body.php";?>
</html>

<script id="_04_mesh_v" type="shader"><?php require "shader/04_mesh.vert";?></script>
<script id="_04_mesh_f" type="shader"><?php require "shader/04_mesh.frag";?></script>

<script>
<?php require $LUN_PATH . "variables.js";?>

var shader = new Shader();
var camera = new Camera();
var f_texture = new Texture2D();
const NB_OBJ = 8;
const SPACING = 3;
var renderer_cube = [];
var renderer_cornell_box = [];
var renderer_sphere = [];
var sphere_h = 16, sphere_v = 32, sphere_size = 1;
var renderer_grid = [];
var grid_h = 16, grid_v = 16, grid_dir = false;
var renderer_plane = [];
var plane_dir = false;
var renderer_torus = [];
var torus_h = 16, torus_v = 32, torus_diameter_v = 0.32, torus_size = 1, torus_dir = true;
var renderer_cylinder = [];
var cylinder_v = 32, cylinder_size = 1, cylinder_diameter_v = 1;
var renderer_moebius = [];
var moebius_h = 32, moebius_v = 8, moebius_diameter = 1, moebius_width = 1;
var animation = 0.0;
var animation_speed = 0.5;
var is_animated = false;
var cam_selection = 7;
var texture_visibility = 0.5;
var TBN = 3; 
var TBN_length = 0.6;

var gui = new Gui("Mesh tester");
gui.begin();
gui.value("FPS : ", fps, "fps");
gui.button("Reload shaders", "loadShaders();");
gui.space();
gui.slider("F-texture", texture_visibility, "texture_visibility", 0, 1, 0.005);
gui.space();
gui.text("TBN : Tangent / Bitangent / Normal");
gui.sliderInt("Type", TBN, "TBN", 1, 3, 1);
gui.slider("Length", TBN_length, "TBN_length", 0, 1, 0.005);
gui.space();
gui.checkbox("Animation", is_animated, "is_animated");
gui.slider("Speed", animation_speed, "animation_speed", -2.0, 2.0, 0.005);
gui.space();
gui.button("1: Plane", "cam_selection = 0; updateSelection();");
gui.checkbox("Facing Y", plane_dir, "plane_dir", "updatePlane();");
gui.space();
gui.button("2: Grid", "cam_selection = 1; updateSelection();");
gui.sliderInt("H", grid_h, "grid_h", 2, 64, 1, "updateGrid();");
gui.sliderInt("V", grid_v, "grid_v", 2, 64, 1, "updateGrid();");
gui.checkbox("Facing Y", grid_dir, "grid_dir", "updateGrid();");
gui.space();
gui.button("3: Cube", "cam_selection = 2; updateSelection();");
gui.space();
gui.button("4: Cornell Box", "cam_selection = 3; updateSelection();");
gui.space();
gui.button("5: Sphere", "cam_selection = 4; updateSelection();");
gui.sliderInt("Segments", sphere_v, "sphere_v", 3, 32, 1, "updateSphere();");
gui.sliderInt("Rings", sphere_h, "sphere_h", 2, 32, 1, "updateSphere();");
gui.slider("Diameter", sphere_size, "sphere_size", 0.1, 2, 0.001, "updateSphere();");
gui.text("(Always facing Y)");
gui.space();
gui.button("6: Torus", "cam_selection = 5; updateSelection();");
gui.sliderInt("Segments", torus_h, "torus_h", 2, 32, 1, "updateTorus();");
gui.sliderInt("Rings", torus_v, "torus_v", 2, 64, 1, "updateTorus();");
gui.slider("Main diameter", torus_size, "torus_size", 0.01, 2, 0.001, "updateTorus();");
gui.slider("Ring diameter", torus_diameter_v, "torus_diameter_v", 0.01, 0.9, 0.001, "updateTorus();");
gui.checkbox("Facing Y", torus_dir, "torus_dir", "updateTorus();");
gui.space();
gui.button("7: Cylinder", "cam_selection = 6; updateSelection();");
gui.sliderInt("Segments", cylinder_v, "cylinder_v", 3, 64, 1, "updateCylinder();");
gui.slider("Height", cylinder_size, "cylinder_size", 0.1, 2, 0.001, "updateCylinder();");
gui.slider("Diameter", cylinder_diameter_v, "cylinder_diameter_v", 0.1, 2, 0.001, "updateCylinder();");
gui.text("(Always facing Y)");
gui.button("8: Moebius", "cam_selection = 7; updateSelection();");
gui.sliderInt("H", moebius_h, "moebius_h", 3, 64, 1, "updateMoebius();");
gui.sliderInt("V", moebius_v, "moebius_v", 3, 64, 1, "updateMoebius();");
gui.slider("Diameter", moebius_diameter, "moebius_diameter", 0.1, 2, 0.001, "updateMoebius();");
gui.slider("Width", moebius_width, "moebius_width", 0.1, 2, 0.001, "updateMoebius();");
gui.text("(Always facing Y)");
<?php require $LUN_PATH . "camera_gui.js";?>
gui.end();

// --- ALL THAT IS INCLUDED IN LOADING BAR ---
//f_texture.load("resources/systeme_solaire/texture/2k_sun.jpg");
f_texture.load("resources/textures/f-texture.png");
//f_texture.load("resources/textures/gems_003/Crystal_003_COLOR.png");

function loadShaders() {
	shader.load("04_mesh");
}

function init() {
	loadShaders();

	camera.set3rdPersonMode();
	camera.moveInstantly(0, 0, 0);
	updateSelection();

	for(var i = 0; i < 3; i++) {
		renderer_cube[i] = new Renderer();
		renderer_cornell_box[i] = new Renderer();
		renderer_sphere[i] = new Renderer();
		renderer_grid[i] = new Renderer();
		renderer_torus[i] = new Renderer();
		renderer_plane[i] = new Renderer();
		renderer_cylinder[i] = new Renderer();
		renderer_moebius[i] = new Renderer();
	}

	var mesh_cube1 = Mesh.Cube(1);
	var mesh_cube2 = Mesh.Cube(1);
	var mesh_cube3 = Mesh.Cube(1);
	mesh_cube2.convertToLines();
	mesh_cube3.convertToSticks();
	renderer_cube[0].initAllFromMesh(mesh_cube1);
	renderer_cube[1].initAllFromMesh(mesh_cube2);
	renderer_cube[2].initAllFromMesh(mesh_cube3);

	var mesh_cornell_box1 = Mesh.CornellBox(1);
	var mesh_cornell_box2 = Mesh.CornellBox(1);
	var mesh_cornell_box3 = Mesh.CornellBox(1);
	mesh_cornell_box2.convertToLines();
	mesh_cornell_box3.convertToSticks();
	renderer_cornell_box[0].initAllFromMesh(mesh_cornell_box1);
	renderer_cornell_box[1].initAllFromMesh(mesh_cornell_box2);
	renderer_cornell_box[2].initAllFromMesh(mesh_cornell_box3);

	updateSphere();
	updateGrid();
	updateTorus();
	updatePlane();
	updateCylinder();
	updateMoebius();

    gl.clearColor(0.1, 0.1, 0.1, 1);
	gl.enable(gl.DEPTH_TEST);
}

function updateSelection() {
	if(cam_selection < -1) { cam_selection = NB_OBJ-1; }
	if(cam_selection > NB_OBJ-1) { cam_selection = -1; }
	if(cam_selection == -1) {
		camera.move(NB_OBJ * 1.2, 0, NB_OBJ * 1.2);
	}
	else {
		camera.move(cam_selection * SPACING, 0, 0);
	}
}

function updateSphere() {
	var mesh1 = Mesh.Sphere(sphere_h, sphere_v, sphere_size);
	var mesh2 = Mesh.Sphere(sphere_h, sphere_v, sphere_size);
	var mesh3 = Mesh.Sphere(sphere_h, sphere_v, sphere_size);
	mesh2.convertToLines();
	mesh3.convertToSticks();
	renderer_sphere[0].initAllFromMesh(mesh1);	
	renderer_sphere[1].initAllFromMesh(mesh2);
	renderer_sphere[2].initAllFromMesh(mesh3);
}

function updateGrid() {
	var mesh1 = Mesh.Grid(grid_h, grid_v, 1, grid_dir);
	var mesh2 = Mesh.Grid(grid_h, grid_v, 1, grid_dir);
	var mesh3 = Mesh.Grid(grid_h, grid_v, 1, grid_dir);
	mesh2.convertToLines();
	mesh3.convertToSticks();
	renderer_grid[0].initAllFromMesh(mesh1);	
	renderer_grid[1].initAllFromMesh(mesh2);
	renderer_grid[2].initAllFromMesh(mesh3);
}

function updateTorus() {
	var mesh1 = Mesh.Torus(torus_h, torus_v, torus_size, torus_diameter_v, torus_dir);
	var mesh2 = Mesh.Torus(torus_h, torus_v, torus_size, torus_diameter_v, torus_dir);
	var mesh3 = Mesh.Torus(torus_h, torus_v, torus_size, torus_diameter_v, torus_dir);
	mesh2.convertToLines();
	mesh3.convertToSticks();
	renderer_torus[0].initAllFromMesh(mesh1);	
	renderer_torus[1].initAllFromMesh(mesh2);
	renderer_torus[2].initAllFromMesh(mesh3);
}

function updatePlane() {
	var mesh1 = Mesh.Plane(1, plane_dir);
	var mesh2 = Mesh.Plane(1, plane_dir);
	var mesh3 = Mesh.Plane(1, plane_dir);
	mesh2.convertToLines();
	mesh3.convertToSticks();
	renderer_plane[0].initAllFromMesh(mesh1);	
	renderer_plane[1].initAllFromMesh(mesh2);
	renderer_plane[2].initAllFromMesh(mesh3);
}

function updateCylinder() {
	var mesh1 = Mesh.Cylinder(cylinder_v, cylinder_size, cylinder_diameter_v);
	var mesh2 = Mesh.Cylinder(cylinder_v, cylinder_size, cylinder_diameter_v);
	var mesh3 = Mesh.Cylinder(cylinder_v, cylinder_size, cylinder_diameter_v);
	mesh2.convertToLines();
	mesh3.convertToSticks();
	renderer_cylinder[0].initAllFromMesh(mesh1);	
	renderer_cylinder[1].initAllFromMesh(mesh2);
	renderer_cylinder[2].initAllFromMesh(mesh3);
}

function updateMoebius() {
	var mesh1 = Mesh.Moebius(moebius_h, moebius_v, moebius_diameter, moebius_width);
	var mesh2 = Mesh.Moebius(moebius_h, moebius_v, moebius_diameter, moebius_width);
	var mesh3 = Mesh.Moebius(moebius_h, moebius_v, moebius_diameter, moebius_width);
	mesh2.convertToLines();
	mesh3.convertToSticks();
	renderer_moebius[0].initAllFromMesh(mesh1);	
	renderer_moebius[1].initAllFromMesh(mesh2);
	renderer_moebius[2].initAllFromMesh(mesh3);
}

function draw() {
	resize();
	gl.viewport(0, 0, view_width, view_height);
	gl.clear(gl.COLOR_BUFFER_BIT | gl.DEPTH_BUFFER_BIT);
	camera.update(view, proj, position);

	var model_plane = m4.translation(0, 0, 0);
	var model_grid = m4.translation(SPACING * 1, 0, 0);
	var model_cube = m4.translation(SPACING * 2, 0, 0);
	var model_cornell_box = m4.translation(SPACING * 3, 0, 0);
	var model_sphere = m4.translation(SPACING * 4, 0, 0);	
	var model_torus = m4.translation(SPACING * 5, 0, 0);
	var model_cylinder = m4.translation(SPACING * 6, 0, 0);
	var model_moebius = m4.translation(SPACING * 7, 0, 0);
	
	if(is_animated) {
		animation += parseFloat(animation_speed);
		if(animation > 180) { animation -= 360; }
		if(animation < -180) { animation += 360; }
	}
	else {
		if(animation > 0.05 || animation < -0.05) {
			animation = animation * 0.9;
		}
		else {
			animation = 0;
		}

	}
	var rotation = m4.yRotation(animation * DEG_TO_RAD);

	shader.bind();
	f_texture.linkAndBind(shader, "u_tex", 0);

	gl.uniformMatrix4fv(shader.loc("u_view"), false, new Float32Array(view));
	gl.uniformMatrix4fv(shader.loc("u_proj"), false, new Float32Array(proj));
	gl.uniformMatrix4fv(shader.loc("u_rotation"), false, new Float32Array(rotation));
	gl.uniform1i(shader.loc("u_white"), false);
	gl.uniform1f(shader.loc("u_tex_visibility"), texture_visibility);
	gl.uniform1f(shader.loc("u_displace"), false);
	gl.uniform1i(shader.loc("u_choice_tbn"), TBN);
	gl.uniform1f(shader.loc("u_show_tbn"), false);
	gl.uniform1f(shader.loc("u_tbn_length"), TBN_length);
	//f_texture.linkAndBind(shader, "u_tex", 0);

	gl.uniformMatrix4fv(shader.loc("u_world"), false, new Float32Array(model_cube));
	renderer_cube[0].drawElements();
	gl.uniformMatrix4fv(shader.loc("u_world"), false, new Float32Array(model_cornell_box));
	renderer_cornell_box[0].drawElements();
	gl.uniformMatrix4fv(shader.loc("u_world"), false, new Float32Array(model_sphere));
	renderer_sphere[0].drawElements();
	gl.uniformMatrix4fv(shader.loc("u_world"), false, new Float32Array(model_grid));
	renderer_grid[0].drawElements();
	gl.uniformMatrix4fv(shader.loc("u_world"), false, new Float32Array(model_torus));
	renderer_torus[0].drawElements();	
	gl.uniformMatrix4fv(shader.loc("u_world"), false, new Float32Array(model_plane));
	renderer_plane[0].drawElements();
	gl.uniformMatrix4fv(shader.loc("u_world"), false, new Float32Array(model_cylinder));
	renderer_cylinder[0].drawElements();
	gl.uniformMatrix4fv(shader.loc("u_world"), false, new Float32Array(model_moebius));
	renderer_moebius[0].drawElements();

	gl.uniform1f(shader.loc("u_white"), true);
	gl.uniform1f(shader.loc("u_displace"), true);

	gl.uniformMatrix4fv(shader.loc("u_world"), false, new Float32Array(model_cube));
	renderer_cube[1].drawElements(gl.LINES);
	gl.uniformMatrix4fv(shader.loc("u_world"), false, new Float32Array(model_cornell_box));
	renderer_cornell_box[1].drawElements(gl.LINES);
	gl.uniformMatrix4fv(shader.loc("u_world"), false, new Float32Array(model_sphere));
	renderer_sphere[1].drawElements(gl.LINES);
	gl.uniformMatrix4fv(shader.loc("u_world"), false, new Float32Array(model_grid));
	renderer_grid[1].drawElements(gl.LINES);
	gl.uniformMatrix4fv(shader.loc("u_world"), false, new Float32Array(model_torus));
	renderer_torus[1].drawElements(gl.LINES);	
	gl.uniformMatrix4fv(shader.loc("u_world"), false, new Float32Array(model_plane));
	renderer_plane[1].drawElements(gl.LINES);
	gl.uniformMatrix4fv(shader.loc("u_world"), false, new Float32Array(model_cylinder));
	renderer_cylinder[1].drawElements(gl.LINES);
	gl.uniformMatrix4fv(shader.loc("u_world"), false, new Float32Array(model_moebius));
	renderer_moebius[1].drawElements(gl.LINES);

	gl.uniform1f(shader.loc("u_show_tbn"), true);
	gl.uniform1f(shader.loc("u_white"), false);
	gl.uniform1f(shader.loc("u_tex_visibility"), 0);

	gl.uniformMatrix4fv(shader.loc("u_world"), false, new Float32Array(model_cube));
	renderer_cube[2].draw(gl.LINES);
	gl.uniformMatrix4fv(shader.loc("u_world"), false, new Float32Array(model_cornell_box));
	renderer_cornell_box[2].draw(gl.LINES);
	gl.uniformMatrix4fv(shader.loc("u_world"), false, new Float32Array(model_sphere));
	renderer_sphere[2].draw(gl.LINES);
	gl.uniformMatrix4fv(shader.loc("u_world"), false, new Float32Array(model_grid));
	renderer_grid[2].draw(gl.LINES);
	gl.uniformMatrix4fv(shader.loc("u_world"), false, new Float32Array(model_torus));
	renderer_torus[2].draw(gl.LINES);	
	gl.uniformMatrix4fv(shader.loc("u_world"), false, new Float32Array(model_plane));
	renderer_plane[2].draw(gl.LINES);
	gl.uniformMatrix4fv(shader.loc("u_world"), false, new Float32Array(model_cylinder));
	renderer_cylinder[2].draw(gl.LINES);
	gl.uniformMatrix4fv(shader.loc("u_world"), false, new Float32Array(model_moebius));
	renderer_moebius[2].draw(gl.LINES);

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
function keyPress(e) {
	camera.keyPress(e.code);
	switch(e.key) {
		case "ArrowRight": cam_selection++; updateSelection(); break;
		case "ArrowLeft": cam_selection--; updateSelection(); break;
		default: break;
	}
}
function keyRelease(e) 		{ camera.keyRelease(e.code); }
function mouseWheel(e) 		{ camera.mouseWheel(e.deltaX, e.deltaY);}

function phonePress(e) 		{ camera.mousePress(null, e.touches[0].clientX, e.touches[0].clientY); }
function phoneRelease(e) 	{ camera.mouseRelease(null, e.touches[0].clientX, e.touches[0].clientY); }
function phoneMove(e) 		{ camera.mouseMove(e.touches[0].clientX, e.touches[0].clientY); }

<?php require $LUN_PATH . "start.js";?>
</script>
