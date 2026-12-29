<!DOCTYPE html>

<html>
<head>
	<meta charset="utf-8">
	<title>Lun Engine 1.3</title>
	<meta name="author" content="Olivier Pillods">
	<!--<meta name="viewport" content="width=device-width, initial-scale=1.0">-->
	<link rel="icon" type="image/x-icon" href="favicon.png">
	<style>

	:root {
		/* text */
		--text: #ccc;
		--highlight: #eee;
		--title: #628FEC;
		--blink: #ae9ae5; /*#5da5e4;*/
		--text-green: #60E87A;
		--text-blue: #628FEC;
		--text-purple: #B462EC;
		/* containers */
		--bg: #0E0E10;
		--shadow: 0px 0px 8px 2px black;
		--profile-bg: #1E1E1E55;
		--profile-shadow: 0px 0px 48px black, 0px 0px 32px black;
		--bg-before: #fff0;
		--input: #333;
		--input-border: #444;
		/* nav buttons */	
		--button-bg: rgb(24, 24, 37);
		--selected-bg: rgb(46, 46, 67);
		--icons: invert(100%);
		--button-hover: brightness(120%);
		/* cards */
		--card-bg: #060608;
		--card-shadow: inset 0px 0px 16px #171717, 8px 8px 16px #000;
		--card-border: #414141;
		--card-selected-shadow: inset 0px 0px 16px #3a2673, 0px 0px 4px #b197ea, 0px 0px 64px #a074e145;
		/*inset 0px 0px 16px #082874, 0px 0px 4px #4592e4, 0px 0px 64px #4592e444;*/
		--card-selected-border: #9a7bdd; /*#4592e4;*/
		/* gradients */
		--gradient-A: linear-gradient(to right, rgba(46, 46, 67, 1) 35%, rgba(46, 46, 67, 0.6));
		--gradient-B: linear-gradient(to right, rgba(24, 24, 37, 1) 35%, rgba(24, 24, 37, 0.6));
		/* transitions */
		--slow-transition: .6s;
	}

	* {
		box-sizing: border-box;
		margin: 0px;
		padding: 0px;
		color: #ccc;
		font-family: "arial";
	}
	html {
		background: #0E0E10;
		/*overflow: hidden;*/
	}
	body {
		/*overflow: hidden;*/
	}

	.project {
		text-align: center;
		/*width: 350px;
		height: 70px;*/
		padding: 10px 20px;
		background: #111;
		border: 1px solid #555;
		border-radius: 8px;
		margin: 3px auto;
		box-shadow: 8px 8px 16px #000;
		display: flex;
		justify-content: center;
		flex-direction: column;
	}
	.project:hover {
		/*filter: brightness(120%);
		background: #112;
		box-shadow: 0px 0px 4px #4592e4, 0px 0px 64px #4592e444;
		border: 1px solid #4592e4;*/
		filter: brightness(120%);
		/*background: #0e1823;
		box-shadow: 0px 0px 77px -4px #007cff;*/
		background: #550c2b;
		box-shadow: 0px 0px 77px -4px #ed1571;

		/*border: 2px solid #6bb3ff;*/
		border: 2px solid #ed1571;
	}
	h1 {
		font-size: 24px;
	}
	a {
		cursor: pointer;
	}

	#main-container { width: 300px; }

	.card-container {
		padding: 32px;
		margin: auto;
		display: grid;
		grid-template-columns: 1fr;
	}
	.card-container h1 {
		/*grid-column: 1/-1;*/
		text-align: center;
		font-size: 24px;
		color: var(--highlight);
		margin-bottom: 8px;
	}
	.card-container a {
		text-decoration: none;
		width: 100%;
		height: 100%;
		display: block;
		padding: 10px;
		padding-bottom: 32px;
		cursor: pointer;
	}
	.card-container article {
		position: relative;
		margin: 16px;
		border-radius: 6px;
		margin: 0px auto;
		margin-bottom: 24px;
		width: 256px;
		/*background: var(--card-bg);*/
		background: #1a1a1a;
		box-shadow: var(--card-shadow);
		border: 1px solid var(--card-border);
	}
	.card-container article:hover {
		filter: brightness(120%);
		/*rotate: -2deg;*/
		box-shadow: var(--card-selected-shadow);
		border: 1px solid var(--card-selected-border);
	}
	.card-container article:hover label {
		opacity: 1;
	}
	.card-container img {
		width: 100%;
		border-radius: 4px;
		margin-bottom: 8px;
	}
	.card-container p {
		padding: 0px 8px;
		margin-bottom: 8px;
	}
	.card-container label {
		color: var(--blink);
		/*padding-top: 8px;*/
		text-decoration: none;
		text-align: right;
		width: 94%;
		display: block;
		position: absolute;
		bottom: 8px;
		right: 8px;
		opacity: 0;
		transition: opacity .15s linear;
		font-size: 14px;
	}

	/* smartphone */
	@media (min-width: 768px) {
	}
	/* tablette */
	@media (min-width: 992px) {
	}
	/* ordinateur */
	@media (min-width: 1400px) {
	}

	/*
	Responsive spécifique pour le nombre de colonnes,
	300px par carte :
	*/
	@media (min-width: 600px) { #main-container { width: 600px; } .card-container { grid-template-columns: 1fr 1fr; } }
	@media (min-width: 900px) { #main-container { width: 900px; } .card-container { grid-template-columns: 1fr 1fr 1fr; } }
	@media (min-width: 1200px){ #main-container { width: 1200px;} .card-container { grid-template-columns: 1fr 1fr 1fr 1fr; } }
	@media (min-width: 1500px){ #main-container { width: 1500px;} .card-container { grid-template-columns: 1fr 1fr 1fr 1fr 1fr; } }
	@media (min-width: 1800px){ #main-container { width: 1800px;} .card-container { grid-template-columns: 1fr 1fr 1fr 1fr 1fr 1fr; } }

	/*
	@keyframes shake {
		0% { transform: translate(1px, 1px); }
		10% { transform: translate(-1px, -2px); }
		20% { transform: translate(-3px, 0px); }
		30% { transform: translate(3px, 2px); }
		40% { transform: translate(1px, -1px); }
		50% { transform: translate(-1px, 2px); }
		60% { transform: translate(-3px, 1px); }
		70% { transform: translate(3px, 1px); }
		80% { transform: translate(-1px, -1px); }
		90% { transform: translate(1px, 2px); }
		100% { transform: translate(1px, 1px); }
	}
	animation: shake 12s;
	animation-iteration-count: infinite;
	animation-timing-function: linear;
	*/

	.box {
		padding: 16px 32px;
	}

	</style>
</head>
<body>
	<div class="parallax" style="overflow: hidden;
	position: fixed;
	z-index: -2;
			width: 110vw;
			height: 110vh;
			background-image: url('projects/preview/tri_grid_gray.png');
			background-size: cover;"></div>
	<div class="halo" style="overflow: hidden;
	position: fixed;
	z-index: -1;
			width: 400vw;
			height: 400vw;
			background-image: url('projects/preview/halo2.png');
			background-size: cover;
			opacity: 0.5;"></div>
	<div id="follow_mouse" style="width: 84px; height: 84px; background: #fff; box-shadow: #fff 0px 0px 64px 64px; left: 963px; position: fixed; border-radius: 48px; z-index: -10; top: 207px;"></div>
	<div id="follow_mouse2" style="width: 84px; height: 84px; background: #fff; box-shadow: #fff 0px 0px 64px 64px; left: 963px; position: fixed; border-radius: 48px; z-index: -1; top: 207px; opacity: 0.1;"></div>

	<h1 style="text-align: center; padding: 64px; font-size: 48px;">Lun Engine v1.3</h1>
	<div style="width: 500px; margin: auto;">
		<p><strong>Github repository</strong> : <a href="https://github.com/olivierpyo/lun_engine">https://github.com/olivierpyo/lun_engine</a></p>
		<br>
		<p><strong>Author</strong> : olivierpyo (Olivier Pillods)</p>
		<br>
		<p><strong>Description</strong> : A JavaScript compact graphic engine, for WebGL 2.0 canvas context and OpenGL ES 3.0 shaders</p>
		<br>
	</div>
	<br><br>

	<section id="main-container">

		<section class="box"><h1>Projects :</h1><hr></section>
		<section id="projects" class="card-container"></section>

		<section class="box"><h1>Templates :</h1><hr></section>
		<section id="templates" class="card-container"></section>

	</section>

</body>
</html>

<script>
var data_projects = [
	{
		"title": "Path tracing",
		"name": "21_ray_tracing",
		"desc": "Comparison of multiple ray tracing and path tracing methods.",
	},
	{
		"title": "Solar system",
		"name": "20_solar_system_project",
		"desc": "Visualisation or planets and sun from our solar system, with smooth travelling and photographic effects.",
	},
	{
		"title": "Fractal",
		"name": "17_fractal",
		"desc": "Mandelbrot visualisation and navigation, with some presets. Possibility to view Julia aswell.",
	},
];

var data_templates = [
	{
		"title": "Aurora and mirrors",
		"name": "23_aurora",
		"desc": "Aurora fragment-shader with animated losange mirrors.",
	},
	{
		"title": "Mirrors",
		"name": "22_mirrors",
		"desc": "Animated losange mirrors.",
	},
	{
		"title": "Water",
		"name": "19_terrain_water",
		"desc": "Water distorsions and reflexions.",
	},
	{
		"title": "Volumic",
		"name": "18_volumic",
		"desc": "Volumic ray marching. Based on fractal perlin noise. (A file would be too big here).",
	},
	{
		"title": "Shrink triangles",
		"name": "16_shrink",
		"desc": "Each triangle is modified to shrink and grow. Originally using a geometry shader in OpenGL, I adapted to WebGL.",
	},
	{
		"title": "Billboard",
		"name": "15_billboard",
		"desc": "The best trees you've ever seen in your life.",
	},
	{
		"title": "Shadow",
		"name": "14_shadow",
		"desc": "Usage of shadow map, with a rotating point light around a sphere. Usage of normal maps.",
	},
	{
		"title": "Advanced lighting",
		"name": "13_advanced_lighting",
		"desc": "HDR lighting with intensity, gamma, exposure and attenuation.",
	},
	{
		"title": "Deferred shading",
		"name": "12_deferred",
		"desc": "Using geometry buffer with position, normal and albedo (not as efficient on webgl than opengl).",
	},
	{
		"title": "Cube on a cube",
		"name": "11_fbo",
		"desc": "Usage of framebuffer objects (FBO) to display a texture on a cube on a cube, with two cameras.",
	},
	{
		"title": "Skybox reflexion",
		"name": "10_skybox_reflexion",
		"desc": "Skybox display and envmap reflexions on an obj file.",
	},
	{
		"title": "Colormap",
		"name": "09_colormap",
		"desc": "Norway island visualised with a color map depending of height.",
	},
	{
		"title": "Terrain",
		"name": "08_terrain",
		"desc": "Procedural terrain with parameters.",
	},
	{
		"title": "Blinn-Phong",
		"name": "07_phong",
		"desc": "Blinn-Phong shading on an obj file.",
	},
	{
		"title": "Obj loader",
		"name": "06_obj",
		"desc": "Loading and visualisation of an obj file.",
	},
	{
		"title": "Waves",
		"name": "05_waves",
		"desc": "Visualisation of a sinusoïdal wave shape with noise.",
	},
	{
		"title": "Mesh tester",
		"name": "04_mesh_tester",
		"desc": "Plane, grid, cube, cornell box, sphere, torus, cylinder, moebius. TBN vectors, and texcoord.",
	},
	{
		"title": "Many torus",
		"name": "03_many_torus",
		"desc": "Yes, 1000 colored torus",
	},
	{
		"title": "Torus",
		"name": "02_torus",
		"desc": "A wireframed torus",
	},
	{
		"title": "Matrices",
		"name": "01_matrices",
		"desc": "Playground for translation, rotation and scaling matrices.",
	},
];


var projects = document.querySelector("#projects");
for(var i = 0; i < data_projects.length; i++) {
	var e = data_projects[i];
	projects.innerHTML += "<article><a href='projects/"+e.name+".php'><img src='projects/preview/"+e.name+".jpg'><h1>"+e.title+"</h1><p>"+e.desc+"</p><label>Click to start...</label></a></article>";
}


var templates = document.querySelector("#templates");
for(var i = 0; i < data_templates.length; i++) {
	var e = data_templates[i];
	templates.innerHTML += "<article><a href='projects/"+e.name+".php'><img src='projects/preview/"+e.name+".jpg'><h1>"+e.title+"</h1><p>"+e.desc+"</p><label>Click to start...</label></a></article>";
}

</script>

<script>

var bg_parallax = document.querySelector(".parallax");
var halo = document.querySelector(".halo");
var projects = document.querySelector("#projects");
var list_buttons = document.querySelectorAll(".project");

var glow = document.querySelector("#follow_mouse");
var glow2 = document.querySelector("#follow_mouse2");
var mouse_x = -1;
var mouse_y = -1;
var target_x = -1;
var target_y = -1;

function update_mouse(e) {
	target_x = e.clientX;
	target_y = e.clientY;
	if(mouse_x == -1) {
		mouse_x = target_x;
		mouse_y = target_y;
	}
}
document.onmousemove = update_mouse;

var is_hover = false;
var current_hovered = null;
function event_over(e) { set_over(i); }
function event_leave(e) { set_leave(i); }
function set_over(i) { is_hover = true; current_hovered = list_buttons[i]; console.log(i); }
function set_leave(i) { is_hover = false; current_hovered = null; }
for(var i = 0 ; i < list_buttons.length ; i++) {
	list_buttons[i].onmouseover = event_over.bind(this);
	list_buttons[i].onmouseleave = event_leave.bind(this);
	//console.log(button);
}

function random256() {
	return Math.floor(Math.random() * 256);
}

function update_follow_mouse() {
	mouse_x = Math.floor((6*mouse_x + target_x) / 7);
	mouse_y = Math.floor((6*mouse_y + target_y) / 7);
	//mouse_x = target_x;
	//mouse_y = target_y;
	glow.style.left = (mouse_x - 32) + "px";
	glow.style.top = (mouse_y - 32) + "px";
	glow2.style.left = (mouse_x - 32) + "px";
	glow2.style.top = (mouse_y - 32) + "px";
	var a = random256() / 237.0;
	//var r = a * 237;
	//var g = a * 21;
	//var b = a * 113;
	var r = a * 139;
	var g = a * 106;
	var b = a * 255;
	
	if(is_hover) {
		glow.style.background = "#000";
		glow.style.boxShadow = "#000 0px 0px 64px 64px";
		glow2.style.background = "#000";
		glow2.style.boxShadow = "#000 0px 0px 64px 64px";
		if(current_hovered != null) {
			current_hovered.style.boxShadow = "rgb("+r+","+g+","+b+") 0px 0px 77px -4px";
		}
	}
	else {
		glow.style.background = "rgb("+r+","+g+","+b+")";
		glow.style.boxShadow = "rgb("+r+","+g+","+b+") 0px 0px 64px 64px";
		glow2.style.background = "rgb("+r+","+g+","+b+")";
		glow2.style.boxShadow = "rgb("+r+","+g+","+b+") 0px 0px 256px 256px";
	}
	
	bg_parallax.style.left = (-mouse_x * 0.0) + "px";
	bg_parallax.style.top = (-mouse_y * 0.1) + "px";
	halo.style.left = "calc(" + mouse_x + "px - 200vw)";
	halo.style.top = "calc(" + mouse_y + "px - 200vw)";
	projects.style.left = "calc( 40vw + " + (-mouse_x * 0.0) + "px )";
	//projects.style.top = (-mouse_y * 0.2) + "px";
	requestAnimationFrame(update_follow_mouse);
}
requestAnimationFrame(update_follow_mouse);
</script>

<script>
	function changePage(name) {
		window.location = name;
	}
</script>