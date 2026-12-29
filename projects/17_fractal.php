<?php 
	$LUN_PATH = "../";
	//$LUN_PATH = "https://olivierpyo.com/lun_engine/1.2/";
?>

<!doctype html>
<html>
	<head>
		<title>Fractal 2D</title>
		<link rel="icon" type="image/x-icon" href="favicon.png">
		<link rel="stylesheet" href="<?php echo $LUN_PATH; ?>lun.css">
	</head>
	<?php require $LUN_PATH . "body.php";?>
</html>

<script id="_17_fullscreen_v" type="shader"><?php require "shader/17_fullscreen.vert";?></script>
<script id="_17_fullscreen_f" type="shader"><?php require "shader/17_fullscreen.frag";?></script>
<script id="_17_fractal_v" type="shader"><?php require "shader/17_fractal.vert";?></script>
<script id="_17_fractal_f" type="shader"><?php require "shader/17_fractal.frag";?></script>

<script src="<?php echo $LUN_PATH; ?>lun.js"></script>

<script>
gl.getExtension("EXT_color_buffer_float");

var shader_fractal = new Shader();
var shader_fullscreen = new Shader();
var fbuffer = new FBuffer();

var uNbIterations = 80;
var zoom = 3.0, cam_zoom = 3.0;
var tx = 0.4, cam_tx = 0.4;
var ty = 0.0, cam_ty = 0.0;
var red = 1.0, green = 1.0, blue = 2.0;
var is_color_inverted = false;
var preset_animation = true;
var preset_id = 0;
var animation = 0;
var relative_time = 0;
var previous_frame = Date.now();
var animation_speed = 0.3;

var key_W = false;
var key_S = false;
var key_A = false;
var key_D = false;
var key_C = false;
var key_space = false;
var key_shift = false;
var key_lalt = false;
var mouse_down = false;
var mouse_x = -1;
var mouse_y = -1;
var Z_x = 0, Z_y = 0;
var fractal_type = true;

var gui = new Gui("Fractal 2D");
gui.begin();
gui.presetFPS();
gui.section("Preset");
gui.checkbox("Animation", preset_animation, "preset_animation", "animation = 0;");
gui.slider("Speed", animation_speed, "animation_speed", 0, 1, 0.001);
gui.button("Default", "preset(0);");
gui.button("Sun", "preset(1);");
gui.button("Dragons", "preset(2);");
gui.button("Dark forest", "preset(3);");
gui.button("Vortex", "preset(4);");
gui.button("Poisonous vines", "preset(5);");
gui.button("Star", "preset(6);");
gui.button("Yin Yang", "preset(7);");
gui.button("Flower nebula", "preset(8);");
gui.button("Electric", "preset(9);");
gui.button("Julia spiral", "preset(10);");
gui.space();
gui.section("Fractal");
gui.sliderIntLog("Iterations", uNbIterations, "uNbIterations", 1, 4000, 1);
gui.checkbox("ON:Mandelbrot / OFF:Julia", fractal_type, "fractal_type");
gui.text("Mandelbrot: c = screen, z = sliders");
gui.text("Julia: c = sliders, z = screen");
gui.button("Reset x and y", "Z_x = 0; Z_y = 0;");
gui.slider("x", Z_x, "Z_x", -PI, PI, 0.0001);
gui.slider("y", Z_y, "Z_y", -PI, PI, 0.0001);
gui.space();
gui.section("Coloring");
gui.checkbox("Invert result", is_color_inverted, "is_color_inverted");
gui.slider("Red", red, "red", 1, 8, 0.001);
gui.slider("Green", green, "green", 1, 8, 0.001);
gui.slider("Blue", blue, "blue", 1, 8, 0.001);
gui.space();
gui.section("2D Camera");
gui.multiText([
	"- <strong>Left mouse</strong> button to move on XY plan",
	"(alternative : <strong>WASD/ZSQD</strong>)",
	"- <strong>Mouse wheel</strong> to zoom in/out",
	"(alternative : <strong>Space</strong> and <strong>Ctrl</strong>)"
]);
gui.value("X : ", tx, "tx");
gui.value("Y : ", ty, "ty");
gui.value("Zoom : ", zoom, "zoom");
gui.end();

function preset(i)
{
	fractal_type = true;
	Z_x = 0;
	Z_y = 0;
	switch (i)
	{
	case 0:
		tx = 0.4; ty = -0; zoom = 3; uNbIterations = 80;
		is_color_inverted = false; red = 1; green = 1; blue = 2; break;
	case 1:
		tx = 0.59995912; ty = -0.66437770; zoom = 0.0011978914; uNbIterations = 348; cam_zoom = 0.01;
		is_color_inverted = false; red = 2.5; green = 1.6; blue = 1; break;
	case 2:
		tx = 0.80284377; ty = -0.15813907; zoom = 0.0023088055; uNbIterations = 87;
		is_color_inverted = true; red = 4; green = 1; blue = 1; break;
	case 3:
		tx = 1.33500034; ty = -0.07125234; zoom = 0.0189551088; uNbIterations = 37;
		is_color_inverted = true; red = 1; green = 1; blue = 1; break;
	case 4:
		tx = 0.17666024; ty = -0.6508655; zoom = 0.00056182; uNbIterations = 700;
		is_color_inverted = true; red = 1; green = 1; blue = 2; break;
	case 5:
		tx = 0.92864776; ty =  0.26241829; zoom = 0.0001950093; uNbIterations = 163;
		is_color_inverted = true; red = 2.5; green = 8; blue = 3.54; break;
	case 6:
		tx = 1.98543943; ty = 0; zoom = 0.003397; uNbIterations = 20;
		is_color_inverted = false; red = 1.3; green = 1; blue = 1.77; break;
	case 7:
		tx = -0.254780034; ty = 0.000533789; zoom = 0.0000547545; uNbIterations = 1500;
		is_color_inverted = false; red = 1.5; green = 1.3; blue = 1; break;
	case 8:
		Z_x = 1.274607346; Z_y = 0.5341073464;
		tx = 0.2161576; ty = 0.69954101; zoom = 0.0207779799; uNbIterations = 320;
		is_color_inverted = false; red = 1; green = 1; blue = 2; break;
	case 9:
		fractal_type = false;
		Z_x = 0.004807346; Z_y = -0.835592653;
		tx = 0.6809322; ty = 0.7967056; zoom = 0.7365622; uNbIterations = 72;
		is_color_inverted = false; red = 1.5; green = 1.6; blue = 1; break;
	case 10:
		fractal_type = false;
		Z_x = -0.0274926535; Z_y = 0.6616073464;
		tx = 0.0593572; ty = 0.0592875; zoom = 2.23553; uNbIterations = 290;
		is_color_inverted = false; red = 1.78; green = 2.16; blue = 1.27; break;
	default:
	}
	// Julia with float errors at (0,-1.4057) zoomed in center, looks cool
	// Julia -0.2130525, -0.45721718, 0.12553130, and sliders -0.05389265, -0.65969265, 430 ite
}

function loadShaders()
{
	shader_fullscreen.load("17_fullscreen");
	shader_fractal.load("17_fractal");
}

function init()
{
	loadShaders();

	fbuffer.init(lun.width, lun.height, gl.RGBA32F, gl.RGBA, gl.FLOAT, gl.NEAREST, gl.CLAMP_TO_EDGE);

    gl.clearColor(0.1, 0.1, 0.1, 1);
	gl.disable(gl.DEPTH_TEST);
}

function draw()
{
	lun.update();
	fbuffer.resize(lun.width, lun.height);

	gl.viewport(0, 0, lun.width, lun.height);
	fbuffer.unbind();
	gl.clear(gl.COLOR_BUFFER_BIT | gl.DEPTH_BUFFER_BIT);

	var step = 0.015;
	if (key_W) { ty -= step * zoom; }
	if (key_S) { ty += step * zoom; }
	if (key_D) { tx -= step * zoom; }
	if (key_A) { tx += step * zoom; }
	if (key_lalt) { zoom *= 0.98; }
	if (key_space) { zoom *= 1.02; }
	//uNbIterations = (int)(100.0 * 6.0 / zoom );

	cam_zoom = (7 * cam_zoom + zoom) / 8;
	//cam_tx = (7 * cam_tx + tx) / 8;
	//cam_ty = (7 * cam_ty + ty) / 8;

	if (preset_animation)
	{		
		animation += (Date.now() - previous_frame)  / 1000 * animation_speed;	
		var new_id = parseInt(animation) % 11;
		relative_time = animation - parseInt(animation);
		if (new_id != preset_id)
		{
			preset_id = new_id;
			preset(preset_id);
			if (preset_id == 0)
			{
				animation = 0;
			}
		}
	}

	previous_frame = Date.now();

	fbuffer.bind();
	gl.clear(gl.COLOR_BUFFER_BIT | gl.DEPTH_BUFFER_BIT);
	shader_fractal.bind();
	gl.uniform1i(shader_fractal.loc("uNbIterations"), uNbIterations);
	gl.uniform1f(shader_fractal.loc("u_zoom"), cam_zoom);
	gl.uniform1f(shader_fractal.loc("u_tx"), tx);
	gl.uniform1f(shader_fractal.loc("u_ty"), ty);
	gl.uniform1f(shader_fractal.loc("u_red"), red);
	gl.uniform1f(shader_fractal.loc("u_green"), green);
	gl.uniform1f(shader_fractal.loc("u_blue"), blue);
	gl.uniform1f(shader_fractal.loc("u_width"), lun.width);
	gl.uniform1f(shader_fractal.loc("u_height"), lun.height);
	gl.uniform1f(shader_fractal.loc("u_aspect"), lun.width / lun.height);
	gl.uniform1i(shader_fractal.loc("u_inverted"), is_color_inverted);
	gl.uniform1f(shader_fractal.loc("u_zx"), Z_x);
	gl.uniform1f(shader_fractal.loc("u_zy"), Z_y);
	gl.uniform1i(shader_fractal.loc("u_type"), fractal_type);
	if (preset_animation)
	{
		gl.uniform1f(shader_fractal.loc("u_relative_time"), relative_time);
	}
	else
	{
		gl.uniform1f(shader_fractal.loc("u_relative_time"), 0.5);
	}
	gl.drawArrays(gl.TRIANGLES, 0, 3);
	fbuffer.unbind();

	shader_fullscreen.bind();
	fbuffer.texture.linkAndBind(shader_fullscreen, "u_sampler_tex", 0);
	gl.drawArrays(gl.TRIANGLES, 0, 3);

	gui.update();
	requestAnimationFrame(draw);
}

function mousePress(e)
{
	mouse_x = e.clientX;
	mouse_y = e.clientY;
	mouse_down = true;
}
function mouseRelease(e)
{
	mouse_down = false;
}
function mouseMove(e)
{
	if (mouse_down)
	{
		tx -= (zoom * (mouse_x - e.clientX) / lun.width) * (lun.width / lun.height);
		ty += zoom * (mouse_y - e.clientY) / lun.height;
		mouse_x = e.clientX;
		mouse_y = e.clientY;
	}	
}
function keyPress(e)
{
	switch (e.key.toLowerCase())
	{
		case 'z': 		key_W = true; 		break; // W (Z fr)
		case 's': 		key_S = true; 		break; // S
		case 'q': 		key_A = true; 		break; // A (Q fr)
		case 'd': 		key_D = true; 		break; // D
		case 'c': 		key_C = true; 		break; // C
		case ' ': 		key_space = true; 	break; // space
		case 'control': key_lalt = true; 	break; // lalt
		case 'shift': 	key_shift = true; 	break; // lshift
	}
}
function keyRelease(e)
{
	switch (e.key.toLowerCase())
	{
		case 'z': 		key_W = false; 		break; // W (Z fr)
		case 's': 		key_S = false; 		break; // S
		case 'q': 		key_A = false; 		break; // A (Q fr)
		case 'd': 		key_D = false; 		break; // D
		case 'c': 		key_C = false; 		break; // C
		case ' ': 		key_space = false; 	break; // space
		case 'control': key_lalt = false; 	break; // lalt
		case 'shift': 	key_shift = false; 	break; // lshift
	}
}
function mouseWheel(e)
{
	zoom *= (e.deltaY * 0.003) + 1.0;
}

function phonePress(e)
{ 
	mouse_x = e.touches[0].clientX;
	mouse_y = e.touches[0].clientY;
	mouse_down = true;
}
function phoneRelease(e)
{
	mouse_down = false;
}
function phoneMove(e)
{
	if(mouse_down)
	{
		tx -= (zoom * (mouse_x - e.touches[0].clientX) / lun.width) * (lun.width /lun.height);
		ty += zoom * (mouse_y - e.touches[0].clientY) / lun.height;
		mouse_x = e.touches[0].clientX;
		mouse_y = e.touches[0].clientY;
	}
}

lun.start();
</script>
