<?php 
	$LUN_PATH = "../";
	//$LUN_PATH = "https://olivierpyo.com/lun_engine/1.2/";
?>

<!doctype html>
<html>
	<head>
		<title>Solar System</title>
		<link rel="icon" type="image/x-icon" href="favicon.png">
		<link rel="stylesheet" href="<?php echo $LUN_PATH; ?>lun.css">
	</head>
	<script src="<?php echo $LUN_PATH; ?>lun.js"></script>
	<?php require $LUN_PATH . "body.php";?>
</html>

<script id="_systeme_solaire/asteroid_v" type="shader"><?php require "shader/systeme_solaire/asteroid.vert";?></script>
<script id="_systeme_solaire/asteroid_f" type="shader"><?php require "shader/systeme_solaire/asteroid.frag";?></script>
<script id="_systeme_solaire/cubemap_v" type="shader"><?php require "shader/systeme_solaire/cubemap.vert";?></script>
<script id="_systeme_solaire/cubemap_f" type="shader"><?php require "shader/systeme_solaire/cubemap.frag";?></script>
<script id="_systeme_solaire/earth_v" type="shader"><?php require "shader/systeme_solaire/earth.vert";?></script>
<script id="_systeme_solaire/earth_f" type="shader"><?php require "shader/systeme_solaire/earth.frag";?></script>
<script id="_systeme_solaire/final_v" type="shader"><?php require "shader/systeme_solaire/final.vert";?></script>
<script id="_systeme_solaire/final_f" type="shader"><?php require "shader/systeme_solaire/final.frag";?></script>
<script id="_systeme_solaire/flat_v" type="shader"><?php require "shader/systeme_solaire/flat.vert";?></script>
<script id="_systeme_solaire/flat_f" type="shader"><?php require "shader/systeme_solaire/flat.frag";?></script>
<script id="_systeme_solaire/glow_v" type="shader"><?php require "shader/systeme_solaire/glow.vert";?></script>
<script id="_systeme_solaire/glow_f" type="shader"><?php require "shader/systeme_solaire/glow.frag";?></script>
<script id="_systeme_solaire/glow2_v" type="shader"><?php require "shader/systeme_solaire/glow2.vert";?></script>
<script id="_systeme_solaire/glow2_f" type="shader"><?php require "shader/systeme_solaire/glow2.frag";?></script>
<script id="_systeme_solaire/horizontal-blur_v" type="shader"><?php require "shader/systeme_solaire/horizontal-blur.vert";?></script>
<script id="_systeme_solaire/horizontal-blur_f" type="shader"><?php require "shader/systeme_solaire/horizontal-blur.frag";?></script>
<script id="_systeme_solaire/lens_v" type="shader"><?php require "shader/systeme_solaire/lens.vert";?></script>
<script id="_systeme_solaire/lens_f" type="shader"><?php require "shader/systeme_solaire/lens.frag";?></script>
<script id="_systeme_solaire/path_v" type="shader"><?php require "shader/systeme_solaire/path.vert";?></script>
<script id="_systeme_solaire/path_f" type="shader"><?php require "shader/systeme_solaire/path.frag";?></script>
<script id="_systeme_solaire/planet_v" type="shader"><?php require "shader/systeme_solaire/planet.vert";?></script>
<script id="_systeme_solaire/planet_f" type="shader"><?php require "shader/systeme_solaire/planet.frag";?></script>
<script id="_systeme_solaire/rays_v" type="shader"><?php require "shader/systeme_solaire/rays.vert";?></script>
<script id="_systeme_solaire/rays_f" type="shader"><?php require "shader/systeme_solaire/rays.frag";?></script>
<script id="_systeme_solaire/saturn-ring_v" type="shader"><?php require "shader/systeme_solaire/saturn-ring.vert";?></script>
<script id="_systeme_solaire/saturn-ring_f" type="shader"><?php require "shader/systeme_solaire/saturn-ring.frag";?></script>
<script id="_systeme_solaire/shadow_v" type="shader"><?php require "shader/systeme_solaire/shadow.vert";?></script>
<script id="_systeme_solaire/shadow_f" type="shader"><?php require "shader/systeme_solaire/shadow.frag";?></script>
<script id="_systeme_solaire/shadow-asteroid_v" type="shader"><?php require "shader/systeme_solaire/shadow-asteroid.vert";?></script>
<script id="_systeme_solaire/shadow-asteroid_f" type="shader"><?php require "shader/systeme_solaire/shadow-asteroid.frag";?></script>
<script id="_systeme_solaire/sun_v" type="shader"><?php require "shader/systeme_solaire/sun.vert";?></script>
<script id="_systeme_solaire/sun_f" type="shader"><?php require "shader/systeme_solaire/sun.frag";?></script>
<script id="_systeme_solaire/target-icon_v" type="shader"><?php require "shader/systeme_solaire/target-icon.vert";?></script>
<script id="_systeme_solaire/target-icon_f" type="shader"><?php require "shader/systeme_solaire/target-icon.frag";?></script>
<script id="_systeme_solaire/vertical-blur_v" type="shader"><?php require "shader/systeme_solaire/vertical-blur.vert";?></script>
<script id="_systeme_solaire/vertical-blur_f" type="shader"><?php require "shader/systeme_solaire/vertical-blur.frag";?></script>

<script>
<?php require $LUN_PATH . "variables.js";?>

var virtual_camera = new Camera();

const SUN = 0; // considéré comme une planète pour ce programme
const MERCURY = 1;
const VENUS = 2;
const EARTH = 3;
const MARS = 4;
const JUPITER = 5;
const SATURN = 6;
const URANUS = 7;
const NEPTUNE = 8;
const NB_PLANETS = 9;

const ASTEROID = 9;
const MOON = 10;

const NB_ASTEROIDS = 1000;

/*-----------------------------------------------------------------------------------------
*******************************************************************************************
	Classe Caméra 2 :  

		J'ai crée une classe caméra pour avoir mes propres matrices de vue/projection,
			elle contient également quelques fonctions utilitaires sur les vec3.

		Les fonctions v3/m4 sont inspirées des lessons WebGL Fundamentals,
			lessons que j'ai intégralement suivies à la maison en supplément du M1,
			pour un projet personnel WebGL2 sur le rubik's cube.
			Je préfère les écrire que d'utiliser une libraire.

		Cette classe caméra permet de faire des transitions smooth entre deux planètes/astres,
			elle prends 6 secondes pour passer de l'ancienne target à la nouvelle target,
			j'ai crée des fonctions d'interpolation smooth personnalisées (pas smoothstep traditionnel),
			elles sont des composées de fonctions, chaque fonction à sa description en commentaire.
			La position de la caméra est aussi déplacée de l'ancienne à la nouvelle planète,
			mais pour la position je fais un "recul" avec une autre fonction de smooth
			qui ressemble un peu à une courbe de gauss dans l'idée. La direction de ce 
			recul dépends de la position du gyroscope, à l'exception du Y qui est 
			proportionnellement réduit intentionnellement pour avoir une meilleure
			vision des autres planètes/du système lors de la transition. Les intensités des 
			interpolations sont réglées pour qu'on ait vraiment une sensation de
			"(1) on recule, (2) on regarde la nouvelle planete, (3) avance vers cette planete".
			La caméra (lorsque hors transition) a une distance partiellement relative à
			la taille de la planète, et partiellement fixe. Cela donne une sensation
			de changement de taille, sans pour autant être trop éloigné ou trop près.
			On peux donc voir le soleil assez grand sur l'écran, sans exagération,
			et mercure plus petit mais pas trop petit.

*******************************************************************************************
-----------------------------------------------------------------------------------------*/
class Camera_2 {
	constructor() {
		this.is_moving = true;
		this.current = [0, 0, 0];
		this.current_distance = 0.69634/2.0*8.0;
		this.startTime = 0;
		this.duration = 6000.0; // en millisecondes
		this.interpolation = 1.0;
	}

	/*----------------------------------
		Fonction personnalisée de
		smooth de degré 5 :
		16x^5 			dans l'intervalle [0, 0.5[
		16(x-1)^5 +1 	dans l'intervalle [0.5, 1]
	----------------------------------*/
	smooth5(x) {
		var s = Math.floor(x*2); // permet de compresser les deux équations en une équation
		var y = x-1; // simplification de x-1 pour la puissance
		return (16 * x*x*x*x*x * (1-s)) + ((16 * y*y*y*y*y + 1) * s);
	}

	/*----------------------------------
		Fonction personnalisée de
		smooth aller-retour de degré 6-2-6 :
		128x^6                dans l'intervalle [0, 0.4[
		-47.6 (x-0.5)^(2)+1   dans l'intervalle [0.4, 0.6[
		128(x-1)^6            dans l'intervalle [0.6, 1]
	----------------------------------*/
	doubleSmooth6_2_6(x) {
		if(x < 0.4) {
			return 128 * x*x*x*x*x*x;
		}
		else if(x < 0.6) {
			var y = x-0.5;
			return -47.6 * y*y + 1;
		}
		else {
			var y = x-1;
			return 128 * y*y*y*y*y*y;
		}
	}

	/*----------------------------------
		Fonction personnalisée de
		smooth aller-retour de degré 4 :
		128x^4                dans l'intervalle [0, 0.25[
		-128(x-0.5)^(4)+1     dans l'intervalle [0.25, 0.75[
		128(x-1)^4            dans l'intervalle [0.75, 1]
	----------------------------------*/
	doubleSmooth4(x) {
		if(x < 0.25) {
			return 128 * x*x*x*x;
		}
		else if(x < 0.75) {
			var y = x-0.5;
			return -128 * y*y*y*y + 1;
		}
		else {
			var y = x-1;
			return 128 * y*y*y*y;
		}
	}

	/*----------------------------------
		Fonction personnalisée de
		smooth aller-retour de degré 2 :
		8x^2                dans l'intervalle [0, 0.25[
		-8(x-0.5)^(2)+1     dans l'intervalle [0.25, 0.75[
		8(x-1)^2            dans l'intervalle [0.75, 1]
	----------------------------------*/
	doubleSmooth2(x) {
		if(x < 0.25) {
			return 8 * x*x;
		}
		else if(x < 0.75) {
			var y = x-0.5;
			return -8 * y*y + 1;
		}
		else {
			var y = x-1;
			return 8 * y*y;
		}
	}

	/*----------------------------------
		Démarrage du mouvement
		de caméra
	----------------------------------*/
	move() {
		this.startTime = Date.now();
		this.is_moving = true;
	}

	/*----------------------------------
		Mise-à-jour de la caméra
	----------------------------------*/
	update(start, end, start_distance, end_distance) {
		if(this.is_moving) {
			var currentTime = Date.now();
			this.interpolation = (currentTime - this.startTime) / this.duration;

			// mouvement de planète à planète avec smooth5()
			if(this.interpolation >= 0.999) {
				this.is_moving = false;
				this.interpolation = 1.0;
				this.current = end;
				this.current_distance = end_distance;
			}
			else {
				var i = this.smooth5(this.interpolation);
				this.current = v3.add(v3.multiply_v1(start, 1 - i), v3.multiply_v1(end, i));
				this.current_distance = (start_distance * (1 - i)) + (end_distance * i);
			}
		}
		else {
			this.current = end;
			this.current_distance = end_distance;
		}
	}

	/*----------------------------------
		Renvoie la position de la caméra
	----------------------------------*/
	getPosition(gx, gy) {
		var offset = v3.multiply_v1([
			Math.cos(gx) * Math.cos(gy),
			-Math.sin(gy),
			Math.sin(gx) * Math.cos(gy)
		], this.current_distance);
		// combinaison avec un mouvement de reculement de caméra
		var intensity = v1.mix(1, 15, this.doubleSmooth4(this.interpolation));
		return v3.add(this.current, v3.multiply_v1(offset, intensity));
	}

	getTarget() { return this.current; } // Renvoie la cible de la caméra
	getDistance() { return this.current_distance; } // Renvoie la distance de la caméra
	getInterpolation() { return this.interpolation; } // Renvoie l'interpolation actuelle
	isMoving() { return this.is_moving; } // Renvoie si la caméra bouge ou non
	forceTimeForward(ms) { this.startTime -= ms; } // Modifie l'interpolation en direct
}

var	shaderPlanet = new Shader();
var shaderEarth = new Shader();
var shaderSun = new Shader();
var shaderCubemap = new Shader();
var shaderFlat = new Shader();
var shaderAsteroid = new Shader();
var shaderPath = new Shader();
var shaderTargetIcon = new Shader();
var shaderHBlur = new Shader();
var shaderVBlur = new Shader();
var shaderGlow = new Shader();
var shaderGlow2 = new Shader();
var shaderFinal = new Shader();
var shaderLens = new Shader();
var shaderRays = new Shader();
var shaderSaturnRing = new Shader();
var shaderShadow = new Shader();
var shaderShadowAsteroid = new Shader();
var rendererPlanet = new Renderer();
var rendererCubemap = new Renderer();
var rendererSaturnRing = new Renderer();
var rendererTargetIcon = new Renderer();
var rendererLens = new Renderer();
var rendererPath = new Renderer();
var posPath = [];
var range = [];
var radius = [];
var texture = [];
var texture_lens = [];
var texture_icon = [];
var texture_earth_clouds = new Texture2D();
var texture_earth_night = new Texture2D();
var texture_grain = new Texture2D();
var texture_rock_gray = new Texture2D();
var texture_vignette = new Texture2D();
var texture_rays = new Texture2D();
var texture_saturnRing = new Texture2D();
var texture_saturnRingShadowed = new Texture2D();
var texture_glow2 = new Texture2D();
var texture_moon = new Texture2D();
var texture_envMap = new TextureCubeMap();
var fbo1 = new FBuffer();
var fbo2 = new FBuffer();
var fboFinal = new FBuffer();
var fboShadow = new FBuffer();
var nbVertex_rays, nbVertex_glow2;

var obj_asteroid = new Obj();
var rendererAsteroid = new Renderer();
var target_icon = [];
var asteroid_pos = [];
var asteroid_sideral = [];
var asteroid_size = [];

// planètes
var planetSpacing = 0.5; // coefficient manuel
var planetSizeMultipler = 100.0; // pour le GUI
// coefficient manuel, planetes 100x plus grandes que les distances, par choix :
var planetSize = planetSpacing * planetSizeMultipler; 
var planetSideralMultiplier = 100.0; // coefficient manuel, sidéral 100x plus lent par choix (c'est un diviseur)
var timeMultipler = 0.02; // coefficient manuel, 1.0 <=> 1 secondes = 1 an
var ratioPlanetSize = 1.0; // autre coeff manuel, utilisé pour avoir un glow plus large
// range_values      -> distance (en million de km)	
// radius_values     -> taille (rayon en million de km)	
// tilt_values       -> inclinaison (en degrés)
// sideral_values    -> periode sidérale (en heures)
// revolution_values -> révolution (en jours)
// texture_names     -> nom des textures
var range_values = [0, 58, 108, 150, 228, 779, 1428, 2884, 4525, 779/2, 0.3844];
var radius_values = [0.69634/20, 0.00488, 0.0121, 0.01276, 0.00679, 0.14294, 0.12054, 0.05112, 0.04953, 0.02, 0.00173];	
var tilt_values = [0.0, 0.1, 117, 23, 25, 3, 27, 98, 30, 0.0, 0.0];
var sideral_values = [100, 58.64*24, -243.01*2, 23.934, 24.62, 9.92, 10.65, 17.24, 16.11, 20, 27];
var revolution_values = [100, 88, 224.7, 365.25, 689, 11.87*365, 29.45*365, 84.07*365, 164.89*365, 1000, 27];	
var texture_names = ["sun", "mercury", "venus", "earth", "mars", "jupiter", "saturn", "uranus", "neptune", "astéroides", "moon"];
var earth_cloud_speed = 0.7;
var earth_cloud_rotation = 0.0;
var planet_path_opacity = 0.1;
var blur_pass_number = 18;
var blur_start_size_multiplier = 1.0;
var blur_spacing = 1;
var asteroid_spacement = 16.0;
var asteriod_size_multiplier = 50.0;
var sun_visibility = 1.0;

// ON / OFF
var glowActivated = false;
var glow2Activated = false;
var chromaticActivated = true;
var gammaActivated = true;
var vignetteActivated = false;
var grainActivated = true;
var shakeActivated = true;	
var lensActivated = true;
var raysActivated = true;
var gyroscopeRotationActivated = true;
var timeActivated = true;
var sun_visible = true;

// caméra
var camera = new Camera_2();
var planet_start, planet_end = 0; // planète précédente et planète cible
var cam_start, cam_end;
var cam_start_distance, cam_end_distance = 0.69634/2.0*8.0;
var aspect = 1920.0 / 1080.0;
//var view_width = 1920.0, view_height = 1080.0;
var gyroscopeX = 30, gyroscopeY = -20;
var screenX = -1, screenY = -1;
var mouseDown = false;
var camSpeed = 0.01;
var cam_near = 0.1, cam_far = 5000, cam_fov = 50, cam_aspect = 16.0 / 9.0;
var cam_distance_multiplier = 200, cam_distance_multiplier_2 = 200;
var cam_randX = 0.0;
var cam_randY = 0.0;
var cam_randZ = 0.0;
var camera_is_moving = false;
var filmic_grain_multiplier = 0.03;
var chromatic_aberration_multilpier = 0.6;

// temps
var previousTimestamp_2, timestamp_2 = Date.now();
var years_passed = 0.0;

var gamma = 1.0;
var exposure = 1.5;

var gui = new Gui("Solar System");
gui.begin();
gui.value("FPS : ", fps, "fps");
//gui.button("Reload shaders", "loadShaders();");
gui.text("- <strong>F2</strong> to show/hide UI",);

gui.space();
gui.section("Temps");
gui.text("  Min: 1s réelle pour 3.65j");	
gui.text("  Max: 1s réelle pour 1an");
gui.checkbox("temps ON/OFF", timeActivated, "timeActivated");
gui.slider("coeff", timeMultipler, "timeMultipler", 0.01, 1, 0.001);

gui.space();
gui.section("Camera parameters");
gui.text("Gyroscope :");
gui.checkbox("légère rotation continue", gyroscopeRotationActivated, "gyroscopeRotationActivated");
gui.checkbox("tremblements", shakeActivated, "shakeActivated");
gui.slider("X", gyroscopeX, "gyroscopeX", 0, 360, 0.1);
gui.slider("Y", gyroscopeY, "gyroscopeY", -85, 85, 0.1);
gui.text("Caméra :");
gui.slider("near", cam_near, "cam_near", 0.1, 4, 0.01);
gui.slider("far", cam_far, "cam_far", 100, 5000, 1);
gui.slider("fov", cam_fov, "cam_fov", 10, 70, 0.1);
gui.slider("distance", cam_distance_multiplier, "cam_distance_multiplier", 100, 300, 1);

gui.space();
gui.section("Postprocessing");
gui.checkbox("aberration chromatique", chromaticActivated, "chromaticActivated");
gui.slider("intensité", chromatic_aberration_multilpier, "chromatic_aberration_multilpier", 0, 3, 0.001);
gui.checkbox("grain filmique", grainActivated, "grainActivated");
gui.slider("opacité grain", filmic_grain_multiplier, "filmic_grain_multiplier", 0, 0.2, 0.001);
gui.checkbox("vignette", vignetteActivated, "vignetteActivated");
gui.checkbox("reflets (lens flare)", lensActivated, "lensActivated");
gui.checkbox("rayons de soleil", raysActivated, "raysActivated");

gui.space();
gui.checkbox("correction gamma", gammaActivated, "gammaActivated");
gui.text("(planets already at 1.7 gamma)");
gui.slider("gamma (extra)", gamma, "gamma", 0, 2.2, 0.01);
gui.slider("exposure", exposure, "exposure", 0, 4, 0.01);

gui.space();
gui.section("Planètes");
gui.text("  Plus sympa en x100,");
gui.text("  vitesses sidérales aussi,");
gui.text("  mais taille originale possible.");
function setPlanetSize() {
	planetSize = planetSpacing * planetSizeMultipler; 
	for(var planet = 0 ; planet < NB_PLANETS ; planet++) {
		radius[planet] = m4.xyzScaling(planetSize * radius_values[planet]);
	}
	radius[MOON] = m4.xyzScaling(planetSize * radius_values[MOON]);
}
gui.slider("taille planètes", planetSizeMultipler, "planetSizeMultipler", 1, 100, 0.1, "setPlanetSize();");
gui.slider("diviseur sidéral", planetSideralMultiplier, "planetSideralMultiplier", 1, 100, 0.1);
gui.slider("opacité chemins", planet_path_opacity, "planet_path_opacity", 0, 1, 0.001);
gui.slider("nuages (terre)", earth_cloud_speed, "earth_cloud_speed", -8, 8, 0.01);
gui.text("Astéroïdes");
gui.slider("espacement", asteroid_spacement, "asteroid_spacement", 1, 50, 0.01);
gui.slider("taille astéroïdes", asteriod_size_multiplier, "asteriod_size_multiplier", 1, 100, 0.01);

gui.space();
gui.section("Glow effect");
gui.text("(1 est downsamplé de 4 donc x16");
gui.checkbox("(1) glow par convolution", glowActivated, "glowActivated", "if(glowActivated) { glow2Activated = false; }");
gui.slider("taille glow", blur_start_size_multiplier, "blur_start_size_multiplier", 0.9, 1.1, 0.0002);
gui.sliderInt("nb convolutions", blur_pass_number, "blur_pass_number", 1, 64, 1);
gui.sliderInt("espacement", blur_spacing, "blur_spacing", 1, 16, 1);
gui.checkbox("(2) glow rapide pré-rendu", glow2Activated, "glow2Activated", "if(glow2Activated) { glowActivated = false; }");


/*gui.texture(fbo1.texture, 128);
gui.texture(fbo2.texture, 128);
gui.texture(fboFinal.texture, 128);
gui.texture(fboShadow.texture, 128);*/
gui.end();

// --- ALL THAT IS INCLUDED IN LOADING BAR ---

var TEX_PATH = "resources/systeme_solaire/texture/";
var SKYBOX_PATH = "resources/systeme_solaire/skybox/";
for(var planet = 0 ; planet < NB_PLANETS ; planet++) {
	texture[planet] = new Texture2D();
	if(planet != EARTH) { texture[planet].load(TEX_PATH + "2k_" + texture_names[planet] + ".jpg"); }
	else { texture[planet].load(TEX_PATH + "2k_earth_daymap.jpg"); }
	texture_icon[planet] = new Texture2D();
	texture_icon[planet].load(
		TEX_PATH + "icon_" + texture_names[planet] + ".png",
		gl.RGBA, gl.RGBA, gl.UNSIGNED_BYTE, gl.LINEAR, gl.REPEAT, true);
}
texture_earth_clouds.load(TEX_PATH + "2k_earth_clouds.jpg", gl.RGBA, gl.RGBA, gl.UNSIGNED_BYTE, gl.LINEAR, gl.REPEAT);
//texture_earth_clouds.load(TEX_PATH + "2k_earth_clouds.jpg");
texture_earth_night.load(TEX_PATH + "2k_earth_nightmap.jpg");
// textures pour le postprocessing
texture_grain.load(TEX_PATH + "grain_1.png");
texture_vignette.load(TEX_PATH + "vignette2.jpg");
for(var lens = 0 ; lens <= 10 ; lens++) {
	texture_lens[lens] = new Texture2D();
	texture_lens[lens].load(TEX_PATH + "lens_" + lens + ".png");
}
// skybox
texture_envMap.load(1024, [
	SKYBOX_PATH + "skybox_milky_way_1k.png",
	SKYBOX_PATH + "skybox_milky_way_1k.png",
	SKYBOX_PATH + "skybox_1k.png",
	SKYBOX_PATH + "skybox_1k.png",
	SKYBOX_PATH + "skybox_milky_way_1k.png",
	SKYBOX_PATH + "skybox_milky_way_1k.png"
]);
// initialisation rays (méthode billboard)	
texture_rays.load(TEX_PATH + "rays2.jpg");
// initialisation glow2 pré-rendu (méthode billboard)
texture_glow2.load(TEX_PATH + "glow_prerender.jpg");
// anneaux de saturne (méthode simple carré)
texture_saturnRingShadowed.load(
	TEX_PATH + "saturn_ring_shadowed.jpg",
	gl.RGBA, gl.RGBA, gl.UNSIGNED_BYTE, gl.LINEAR, gl.REPEAT, true);
texture_saturnRing.load(
	TEX_PATH + "saturn_ring_alpha.jpg",
	gl.RGBA, gl.RGBA, gl.UNSIGNED_BYTE, gl.LINEAR, gl.REPEAT, true);
// asteroid
texture_icon[ASTEROID] = new Texture2D();
texture_icon[ASTEROID].load(TEX_PATH + "icon_asteroid.png");
Obj.request(obj_asteroid, "./resources/systeme_solaire/model/", "asteroid_2.obj", "asteroid_2.mtl");
texture_rock_gray.load(TEX_PATH + "rock_gray.jpg");
// moon
texture_moon.load(TEX_PATH + "moon.jpg");


function loadShaders() {
	var p = "systeme_solaire\\/";
	shaderPlanet.load(p+"planet");
	shaderEarth.load(p+"earth");
	shaderSun.load(p+"sun");
	shaderCubemap.load(p+"cubemap");
	shaderFlat.load(p+"flat");
	shaderHBlur.load(p+"horizontal-blur");
	shaderVBlur.load(p+"vertical-blur");
	shaderGlow.load(p+"glow");
	shaderGlow2.load(p+"glow2");
	shaderFinal.load(p+"final");
	shaderLens.load(p+"lens");
	shaderRays.load(p+"rays");
	shaderSaturnRing.load(p+"saturn-ring");
	shaderAsteroid.load(p+"asteroid");
	shaderPath.load(p+"path");
	shaderTargetIcon.load(p+"target-icon");
	shaderShadow.load(p+"shadow");
	shaderShadowAsteroid.load(p+"shadow-asteroid");
}

function init() {
	loadShaders();

	// initialisation du temps
	previousTimestamp_2 = Date.now();
	
	// planètes
	rendererPlanet.initFromMesh(Mesh.Sphere(64, 64, 2.0), Renderer.POSITION, Renderer.NORMAL, Renderer.TEXCOORD);
	for(var planet = 0 ; planet < NB_PLANETS ; planet++) {
		range.push(m4.translation(planetSpacing * range_values[planet], 0, 0));
		radius.push(m4.xyzScaling(planetSize * radius_values[planet]));
	}
	radius.push(m4.xyzScaling(0.2 * planetSize * radius_values[ASTEROID]));
	range.push(m4.translation(planetSpacing * range_values[MOON], 0, 0));
	radius.push(m4.xyzScaling(planetSize * radius_values[MOON]));

	// skybox
	rendererCubemap.initFromMesh(Mesh.Cube(), 0, Renderer.POSITION);

	// initialisation des FBO's
	fbo1.init(view_width, view_height); //, gl.RGBA32F, gl.RGBA, gl.FLOAT, gl.NEAREST, gl.REPEAT);
	fbo2.init(view_width, view_height); //, gl.RGBA32F, gl.RGBA, gl.FLOAT, gl.NEAREST, gl.REPEAT);
	fboFinal.init(view_width, view_height); //, gl.RGBA32F, gl.RGBA, gl.FLOAT, gl.NEAREST, gl.REPEAT);
	fboShadow.init(view_width, view_height); //, gl.RGB, gl.RGB, gl.FLOAT, gl.NEAREST, gl.CLAMP_TO_EDGE);

	// initialisation lens
	rendererLens.initFromMesh(Mesh.Plane(1, false), Renderer.POSITION, Renderer.TEXCOORD);

	// chemins
	var two_pi_256 = TWO_PI/256.0;
	for(var i = 0; i < 256 ; i++) {
		posPath.push(i*two_pi_256);
		posPath.push(0);
		posPath.push(0);
	}
	rendererPath.init(256);
	rendererPath.addAttrib3f(0, new Float32Array(posPath));

	// anneaux de saturne (méthode simple carré)
	rendererSaturnRing.initFromMesh(Mesh.Plane(2 * 2.5, true), Renderer.POSITION, Renderer.TEXCOORD);

	// astéroïdes (pré calcul des aléatoires)
	asteroid_pos[0] = [0, 0, 0]; // le premier reste fixe
	for(var asteroid = 1 ; asteroid < NB_ASTEROIDS ; asteroid++) {
		asteroid_pos[asteroid] = [
			Math.random() - 0.5,
			Math.random() - 0.5,
			Math.random() - 0.5
		];
	}
	
	// initialisation astéroïdes (.obj blender que j'ai modélisé)
	obj_asteroid.load();
	obj_asteroid.initRenderer(Renderer.POSITION, Renderer.NORMAL, Renderer.TEXCOORD);
	var asteroid_pos_data = [];
	for(var asteroid = 0; asteroid < NB_ASTEROIDS; asteroid++)
	{
		var id = asteroid * 3;
		for(var i = 0; i < 3; i++)
		{
			asteroid_pos_data[id+i] = asteroid_pos[asteroid][i];
		}
	}
	obj_asteroid.renderer_list[0].enableInstancedMode(NB_ASTEROIDS / 4);
	obj_asteroid.renderer_list[0].addInstancedAttrib3f(3, asteroid_pos_data, 1);

	// initialisation interface des cibles (affichage en 2D)
	rendererTargetIcon.initFromMesh(Mesh.Plane(2.0, false), Renderer.POSITION, Renderer.TEXCOORD);
	for(var i = 0 ; i < NB_PLANETS+1 ; i++) {
		target_icon[i] = false;
	}

	// démarre la caméra custom, commence sur le soleil et va vers la terre
	camera.update(cam_start, cam_end, cam_start_distance, cam_end_distance);

	new_target(EARTH);
	camera.forceTimeForward(2500);

	//new_target(ASTEROID);
	//camera.forceTimeForward(5000);

    gl.clearColor(0, 0, 0, 1);
	gui.textureManager.init();
}

function draw() {
	resize();
	gl.viewport(0, 0, view_width, view_height);
	//gl.clear(gl.COLOR_BUFFER_BIT | gl.DEPTH_BUFFER_BIT);
	//camera.update(view, proj, position);

	// Clear all
	gl.clearColor(0, 0, 0, 1);
	gl.clear(gl.COLOR_BUFFER_BIT | gl.DEPTH_BUFFER_BIT);
	fbo1.bind();
	gl.clear(gl.COLOR_BUFFER_BIT);
	fbo1.unbind();
	fbo2.bind();
	gl.clear(gl.COLOR_BUFFER_BIT);
	fbo2.unbind();
	fboFinal.bind();
	gl.clear(gl.COLOR_BUFFER_BIT | gl.DEPTH_BUFFER_BIT);
	fboFinal.unbind();
	fboShadow.bind();
	gl.clear(gl.COLOR_BUFFER_BIT | gl.DEPTH_BUFFER_BIT);
	fboShadow.unbind();

	/*----------------------------------
		Actualise le temps
	----------------------------------*/
	timestamp_2 = Date.now();
	if(timeActivated) {
		var frame_time = (timestamp_2 - previousTimestamp_2) * 0.001 * timeMultipler; // base : 100 secondes réelles pour 1 an programme
		years_passed += frame_time;
		earth_cloud_rotation += frame_time * earth_cloud_speed;
	}
	previousTimestamp_2 = timestamp_2;

	/*----------------------------------
		Actualise le tremblement de
			caméra
	----------------------------------*/
	if(shakeActivated && timeActivated) {
		cam_randX += Math.random() / 1500.0 - 0.0005;
		cam_randY += Math.random() / 1500.0 - 0.0005;
		cam_randZ += Math.random() / 1500.0 - 0.0005;
		var limit = 0.01;
		if(cam_randX > limit)  { cam_randX = limit; }
		if(cam_randX < -limit) { cam_randX = -limit; }
		if(cam_randY > limit)  { cam_randY = limit; }
		if(cam_randY < -limit) { cam_randY = -limit; }
		if(cam_randZ > limit)  { cam_randZ = limit; }
		if(cam_randZ < -limit) { cam_randZ = -limit; }
	}
	else {
		cam_randX = 0.0;
		cam_randY = 0.0;
		cam_randZ = 0.0;
	}

	/*----------------------------------
		Actualise la caméra et
			le gyroscope
	----------------------------------*/
	cam_distance_multiplier_2 += (cam_distance_multiplier - cam_distance_multiplier_2) * 0.18;
	if(gyroscopeRotationActivated && timeActivated) {
		gyroscopeX += 0.01;
	}
	if(gyroscopeX >= 360) {
		gyroscopeX -= 360;
	}
	var multipler = cam_distance_multiplier_2 * 0.6;
	if(planetSizeMultipler > 30) {
		multipler = cam_distance_multiplier_2 * (planetSizeMultipler / 50.0);
	}
	camera.update(
		get_planet_position(planet_start),
		get_planet_position(planet_end),
		cam_start_distance * multipler * ((planet_start == SATURN) ? 1.7 : 1.0) * 0.5 + 0.25,
		cam_end_distance * multipler * ((planet_end == SATURN) ? 1.7 : 1.0) * 0.5 + 0.25
	);
	//camera_is_moving = camera.isMoving();
	camera_is_moving = !(camera.getInterpolation() > 0.9);

	/*----------------------------------
		Actualise les le "hover"
			des icones
	----------------------------------*/
	update_target_icon(screenX, screenY);

	/*----------------------------------
		Actualise les matrice vue et
			projection (view & proj)
			de ma caméra personnalisée
	----------------------------------*/
	var cameraPos = camera.getPosition(gyroscopeX * DEG_TO_RAD, gyroscopeY * DEG_TO_RAD);
	cameraPos = v3.add(cameraPos, [cam_randX, cam_randY, cam_randZ]);
	var target = camera.getTarget();
	var up = [0,1,0];
	var proj = m4.perspective(cam_fov * DEG_TO_RAD, cam_aspect, cam_near, cam_far);
	var viewInv = m4.lookAt(cameraPos, target, up);
	var view = m4.inverse(viewInv);
	var view_camera_target = v3.from_v4(m4.multiply_v4(view, v4.from_v3(target, 1)));
	var view_sun = v3.from_v4(m4.multiply_v4(view, [0,0,0,1]));
	var proj_view = m4.multiply(proj, view);
	var distance_sun = v3.length(cameraPos);

	// pré-calcul d'opacité des rayons de soleil et lens flare (pour les effacer quand proche)
	var ray_opacity = 1.0;
	if(planet_end == SUN && camera.getInterpolation() > 0.6) {
		ray_opacity = 1.0 - ((camera.getInterpolation() - 0.6) * 5);
	}
	else if(planet_start == SUN && camera.getInterpolation() < 0.4) {
		ray_opacity = 1.0 - (-(camera.getInterpolation() - 0.4) * 5);
	}
	var distance_to_sun = Math.sqrt(cameraPos[0]*cameraPos[0]+cameraPos[1]*cameraPos[1]+cameraPos[2]*cameraPos[2]);
	if(distance_to_sun < 100) {
		ray_opacity *= distance_to_sun / 100;
	}

	/*----------------------------------
		Affiche la skybox
	----------------------------------*/
	gl.disable(gl.CULL_FACE);
	gl.viewport(0, 0, view_width, view_height);
	fboFinal.bind();
	gl.disable(gl.DEPTH_TEST);
	gl.disable(gl.BLEND);
	shaderCubemap.bind();
	gl.uniformMatrix4fv(shaderCubemap.loc("uViewMatrix"), false, m4.skybox(view));
	gl.uniformMatrix4fv(shaderCubemap.loc("uProjectionMatrix"), false, proj);
	texture_envMap.linkAndBind(shaderCubemap, "uCubemap", 0);
	rendererCubemap.drawElements();
	fboFinal.unbind();
	gl.enable(gl.DEPTH_TEST);
	gl.enable(gl.BLEND);
	gl.blendFunc(gl.SRC_ALPHA, gl.ONE_MINUS_SRC_ALPHA);
	gl.enable(gl.CULL_FACE);

	/*----------------------------------
		Effet de glow sur les planètes
			(à l'aide de fbo1 et fbo2)
	----------------------------------*/
	if(glowActivated) {
		// dessin flat pour le blur
		gl.viewport(0, 0, view_width/4.0, view_height/4.0);
		fbo1.bind();
		gl.clear(gl.COLOR_BUFFER_BIT | gl.DEPTH_BUFFER_BIT);
		shaderFlat.bind();
		ratioPlanetSize = blur_start_size_multiplier;
		for(var planet = 0 ; planet < NB_PLANETS ; planet++) {
			gl.uniformMatrix4fv(shaderFlat.loc("u_world"), false, get_planet_world(planet));
			gl.uniformMatrix4fv(shaderFlat.loc("u_view"), false, view);
			gl.uniformMatrix4fv(shaderFlat.loc("u_proj"), false, proj);
			texture[planet].linkAndBind(shaderFlat, "tex", 0);
			rendererPlanet.drawElements();
		}
		ratioPlanetSize = 1.0;
		fbo1.unbind();
		for(var i = 0 ; i < blur_pass_number ; i++) {
			blurpass_horizontal_then_vertical(); // x1 passe de blur
		}
		
		// blend le résultat devant la skybox, sans depth test
		gl.viewport(0, 0, view_width, view_height);
		fboFinal.bind();
		gl.enable(gl.BLEND);		
		gl.disable(gl.DEPTH_TEST);
		shaderGlow.bind();
		fbo1.linkAndBindTexture(shaderGlow, "tex", 0);
		gl.drawArrays(gl.TRIANGLES, 0, 3);
		fboFinal.unbind();
	}

	fboFinal.bind();

	/*----------------------------------
		Méthode glow (2) pré-rendu
			(avant d'afficher les planètes)
	----------------------------------*/
	gl.disable(gl.CULL_FACE);
	if(glow2Activated) {
		shaderGlow2.bind();
		gl.disable(gl.DEPTH_TEST);
		gl.enable(gl.BLEND);
		gl.uniformMatrix4fv(shaderGlow2.loc("u_view"), false, view);
		gl.uniformMatrix4fv(shaderGlow2.loc("u_proj"), false, proj);
		gl.uniform1f(shaderGlow2.loc("u_width"), view_width);
		gl.uniform1f(shaderGlow2.loc("u_height"), view_height);
		texture_glow2.linkAndBind(shaderGlow2, "tex_glow2", 0);
		for(var planet = 0 ; planet < NB_PLANETS ; planet++) {
			gl.uniformMatrix4fv(shaderGlow2.loc("u_model"), false, get_planet_world(planet));
			gl.uniform1f(shaderGlow2.loc("u_planet_size"), radius_values[planet]);
			texture[planet].linkAndBind(shaderGlow2, "tex_planet", 1);
			rendererLens.drawElements(); // c'est un plan, je le réutilise
			//gl.drawArrays(gl.POINTS, 0, 3);
		}
	}
	else {
		shaderGlow2.bind();
		gl.disable(gl.DEPTH_TEST);
		gl.enable(gl.BLEND);
		gl.uniformMatrix4fv(shaderGlow2.loc("u_view"), false, view);
		gl.uniformMatrix4fv(shaderGlow2.loc("u_proj"), false, proj);
		gl.uniformMatrix4fv(shaderGlow2.loc("u_model"), false, get_planet_world(SUN));
		gl.uniform1f(shaderGlow2.loc("u_planet_size"), radius_values[SUN]);
		gl.uniform1f(shaderGlow2.loc("u_width"), view_width);
		gl.uniform1f(shaderGlow2.loc("u_height"), view_height);
		texture_glow2.linkAndBind(shaderGlow2, "tex_glow2", 0);
		texture[SUN].linkAndBind(shaderGlow2, "tex_planet", 1);
		rendererLens.drawElements(); // c'est un plan, je le réutilise
		//gl.drawArrays(gl.POINTS, 0, 3);
	}
	gl.enable(gl.CULL_FACE);

	/*----------------------------------
		Dessine les planètes
	----------------------------------*/
	for(var planet = 0 ; planet < NB_PLANETS ; planet++) {
		gl.disable(gl.BLEND);
		gl.enable(gl.DEPTH_TEST);
		if(planet == EARTH) {
			shaderEarth.bind();
			texture[planet].linkAndBind(shaderEarth, "tex", 0);
			texture_earth_clouds.linkAndBind(shaderEarth, "tex_clouds", 1);
			texture_earth_night.linkAndBind(shaderEarth, "tex_night", 2);
			gl.uniform1f(shaderEarth.loc("u_cloud_position"), earth_cloud_rotation);
			gl.uniform3fv(shaderEarth.loc("u_look_dir"), v3.substract(target, cameraPos));
			gl.uniformMatrix4fv(shaderEarth.loc("u_nWorld"), false, get_planet_nworld(planet)); // matrice monde mais seulement rotations
			gl.uniformMatrix4fv(shaderEarth.loc("u_world"), false, get_planet_world(planet));
			gl.uniformMatrix4fv(shaderEarth.loc("u_proj_view"), false, proj_view);
			gl.uniform1i(shaderEarth.loc("u_gamma"), gammaActivated);
		}
		else if(planet == SUN) {
			shaderSun.bind();
			gl.uniform1f(shaderSun.loc("u_time"), years_passed);
			texture[planet].linkAndBind(shaderSun, "tex", 0);
			gl.uniformMatrix4fv(shaderSun.loc("u_world"), false, get_planet_world(planet));
			gl.uniformMatrix4fv(shaderSun.loc("u_proj_view"), false, proj_view);
			gl.uniform1i(shaderSun.loc("u_gamma"), gammaActivated);
		}
		else { // toutes les autres planètes
			shaderPlanet.bind();
			texture[planet].linkAndBind(shaderPlanet, "tex", 0);
			gl.uniformMatrix4fv(shaderPlanet.loc("u_nWorld"), false, get_planet_nworld(planet)); // matrice monde mais seulement rotations
			gl.uniformMatrix4fv(shaderPlanet.loc("u_world"), false, get_planet_world(planet));
			gl.uniformMatrix4fv(shaderPlanet.loc("u_proj_view"), false, proj_view);
			gl.uniform1i(shaderPlanet.loc("u_gamma"), gammaActivated);
		}		
		rendererPlanet.drawElements();

		// lune
		if(planet == EARTH) {
			shaderPlanet.bind();
			var model = get_moon();
			gl.uniformMatrix4fv(shaderPlanet.loc("u_world"), false, model);
			gl.uniformMatrix4fv(shaderPlanet.loc("u_view"), false, view); // matrice de vue
			gl.uniformMatrix4fv(shaderPlanet.loc("u_proj"), false, proj); // matrice de projection
			gl.uniformMatrix4fv(shaderPlanet.loc("u_nWorld"), false, m4.skybox(model)); // matrice monde mais seulement rotations
			texture_moon.linkAndBind(shaderPlanet, "tex", 0);
			gl.uniform1i(shaderPlanet.loc("u_gamma"), gammaActivated);
			rendererPlanet.drawElements();
		}

		/*----------------------------------
			Affiche les rayons du soleil.
				On le fait ici déjà pour que
				les planètes cachent les
				rayons via le depthbuffer
		----------------------------------*/
		if(
			raysActivated && 
			planet == SUN && 
			!(planet_end == SUN && camera.getInterpolation() > 0.8) &&
			!(planet_start == SUN && camera.getInterpolation() < 0.2)
		) {
			shaderRays.bind();
			gl.disable(gl.DEPTH_TEST);
			gl.enable(gl.BLEND);
			gl.uniformMatrix4fv(shaderRays.loc("u_model"), false, get_planet_world(SUN));
			gl.uniformMatrix4fv(shaderRays.loc("u_view"), false, view);
			gl.uniformMatrix4fv(shaderRays.loc("u_proj"), false, proj);
			gl.uniform1f(shaderRays.loc("u_time"), years_passed);
			gl.uniform1f(shaderRays.loc("u_width"), view_width);
			gl.uniform1f(shaderRays.loc("u_height"), view_height);
			gl.uniform1f(shaderRays.loc("u_ray_opacity"), ray_opacity);
			texture_rays.linkAndBind(shaderRays, "tex_rays", 0);
			// c'est un plan aussi , j'utilise lens pour faire simple
			rendererLens.drawElements();
			//gl.drawArrays(gl.POINTS, 0, 3);
		}
	}

	/*----------------------------------
		Affiche les anneaux de saturne
	----------------------------------*/
	gl.disable(gl.CULL_FACE);
	shaderSaturnRing.bind();
	gl.enable(gl.DEPTH_TEST);
	gl.enable(gl.BLEND);
	gl.blendFunc(gl.SRC_ALPHA, gl.ONE_MINUS_SRC_ALPHA);
	var pos = get_planet_position(SATURN);
	var angle = years_passed * TWO_PI / (revolution_values[SATURN]/365.0);
	var saturn_ring_matrix = m4.multiplyAll([
		m4.translation(pos[0], pos[1], pos[2]),
		radius[SATURN],
		m4.zRotation(-tilt_values[SATURN] * DEG_TO_RAD),
		m4.yRotation(angle)
		//,	m4.xRotation(90.0 * DEG_TO_RAD)
	]);
	//gl.uniformMatrix4fv(shaderSaturnRing.loc("u_world"), false, m4.multiply(saturn_ring_matrix, m4.xyzScaling(2.5)));
	gl.uniformMatrix4fv(shaderSaturnRing.loc("u_world"), false, saturn_ring_matrix);
	gl.uniformMatrix4fv(shaderSaturnRing.loc("u_view"), false, view);
	gl.uniformMatrix4fv(shaderSaturnRing.loc("u_proj"), false, proj);
	gl.uniform1i(shaderSaturnRing.loc("u_gamma"), gammaActivated);
	texture_saturnRingShadowed.linkAndBind(shaderSaturnRing, "tex_ring_shadowed", 0);
	texture_saturnRing.linkAndBind(shaderSaturnRing, "tex_ring", 1);
	rendererSaturnRing.drawElements();
	gl.enable(gl.CULL_FACE);

	/*----------------------------------
		Affiche les astéroïdes
	----------------------------------*/
	/*shaderAsteroid.bind();
	gl.enable(gl.DEPTH_TEST);
	gl.disable(gl.BLEND);
	var pos2 = get_planet_position(ASTEROID);
	gl.uniformMatrix4fv(shaderAsteroid.loc("u_view"), false, view);
	gl.uniformMatrix4fv(shaderAsteroid.loc("u_proj"), false, proj);
	gl.uniform1i(shaderAsteroid.loc("u_gamma"), gammaActivated);
	var asteroid_matrix = m4.multiply(m4.translation(pos2[0], pos2[1], pos2[2]), radius[ASTEROID]);
	gl.uniformMatrix4fv(shaderAsteroid.loc("u_world"), false, asteroid_matrix);
	//Mtl mtl = obj_asteroid.getMeshList()[0].getMaterial();
	//gl.uniform3fv(6, 1, mtl.getAmbient().data());
	//gl.uniform3fv(7, 1, mtl.getDiffuse().data());
	//gl.uniform3fv(8, 1, mtl.getSpecular().data());
	//gl.uniform1f(9, mtl.getShininess());
	gl.uniform1f(shaderAsteroid.loc("u_asteroid_spacement"), asteroid_spacement);
	gl.uniform1f(shaderAsteroid.loc("u_asteriod_size_multiplier"), asteriod_size_multiplier);
	gl.uniform1f(shaderAsteroid.loc("u_time"), years_passed * TWO_PI / (sideral_values[ASTEROID]/24.0/365.0) / planetSideralMultiplier);
	gl.uniform1f(shaderAsteroid.loc("u_NB_ASTEROIDS"), NB_ASTEROIDS);
	texture_rock_gray.linkAndBind(shaderAsteroid, "tex_rock", 0);
	rendererAsteroid.drawInstanced();
*/

	// teste si le soleil est caché, et update la visibilité des lensflare et glow
	var pixel_sun = new Uint8Array(4);
	var proj_sun = m4.multiply_v4(proj_view, [0,0,0,1]);
	var x = (proj_sun[0]/proj_sun[2] + 1.0) / 2.0 * view_width;
	var y = (proj_sun[1]/proj_sun[2] + 1.0) / 2.0 * view_height;
	gl.readPixels(x, y, 1, 1, gl.RGBA, gl.UNSIGNED_BYTE, pixel_sun);
	sun_visible = true;
	if(pixel_sun[0] < 190 && x >= 0 && x < view_width && y >= 0 && y < view_height) {
		sun_visible = false;
		if(sun_visibility > 0.0) { sun_visibility -= 0.2; }
	}
	else {
		if(sun_visibility < 1.0) { sun_visibility += 0.2; }
	}	


	/*----------------------------------
		Affiche les chemins blancs
	----------------------------------*/
	if(planet_path_opacity > 0.0) {
		gl.disable(gl.CULL_FACE);
		shaderPath.bind();
		gl.enable(gl.DEPTH_TEST);
		gl.enable(gl.BLEND);
		gl.uniformMatrix4fv(shaderPath.loc("u_view"), false, view);
		gl.uniformMatrix4fv(shaderPath.loc("u_proj"), false, proj);
		gl.uniform1f(shaderPath.loc("u_opacity"), planet_path_opacity * camera.doubleSmooth2(camera.getInterpolation()));
		for(var planet = 0 ; planet < NB_PLANETS ; planet++) {
			gl.uniform1f(shaderPath.loc("u_range"), range_values[planet]);
			gl.uniform1f(shaderPath.loc("u_revolution"), years_passed * TWO_PI / (revolution_values[planet]/365.0));
			
			//rendererPath.draw(gl.TRIANGLE_STRIP);
			rendererPath.bind();
			gl.drawArrays(gl.LINE_LOOP, 0, rendererPath.vertex_count);
			rendererPath.unbind();
		}
		gl.enable(gl.CULL_FACE);
	}

	fboFinal.unbind();


	// Shadow
	//fboShadow.bind();

	/*gl.disable(gl.BLEND);
	gl.enable(gl.DEPTH_TEST);
	shaderShadow.bind();
	gl.uniformMatrix4fv(shaderShadow.loc("u_view"), false, view);
	gl.uniformMatrix4fv(shaderShadow.loc("u_proj"), false, proj);
	for(var planet = 1 ; planet < NB_PLANETS ; planet++) { // all except sun
		gl.uniformMatrix4fv(shaderShadow.loc("u_world"), false, get_planet_world(planet)); // matrice du monde	
		rendererPlanet.drawElements();
	}*/

	/*shaderShadowAsteroid.bind();
	gl.uniformMatrix4fv(shaderShadowAsteroid.loc("u_view"), false, view);
	gl.uniformMatrix4fv(shaderShadowAsteroid.loc("u_proj"), false, proj);
	//gl.uniform1i(4, gammaActivated);
	gl.uniformMatrix4fv(shaderShadowAsteroid.loc("u_world"), false,
		(m4.translation(get_planet_position(ASTEROID) * radius[ASTEROID])));
	//Mtl mtl = obj_asteroid.getMeshList()[0].getMaterial();
	//gl.uniform3fv(6, 1, mtl.getAmbient().data());
	//gl.uniform3fv(7, 1, mtl.getDiffuse().data());
	//gl.uniform3fv(8, 1, mtl.getSpecular().data());
	//gl.uniform1f(9, mtl.getShininess());
	gl.uniform1f(shaderShadowAsteroid.loc("u_asteroid_spacement"), asteroid_spacement);
	gl.uniform1f(shaderShadowAsteroid.loc("u_asteriod_size_multiplier"), asteriod_size_multiplier);
	gl.uniform1f(shaderShadowAsteroid.loc("u_time"), years_passed * TWO_PI / (sideral_values[ASTEROID]/24.0/365.0) / planetSideralMultiplier);
	gl.uniform1f(shaderShadowAsteroid.loc("u_NB_ASTEROIDS"), NB_ASTEROIDS);
	//texture_rock_gray.linkAndBind(shaderAsteroid, "tex_rock", 0);
	rendererAsteroid.drawInstanced();
	*/

	

	//fboShadow.unbind();


	/*----------------------------------
		Affiche l'image finale,
			(qui est dans fboFinal),
			avec les différents effets
			de postprocessing
	----------------------------------*/
	shaderFinal.bind();
	gl.disable(gl.DEPTH_TEST);
	gl.disable(gl.BLEND);
	fboFinal.linkAndBindTexture(shaderFinal, "tex", 0);
	texture_grain.linkAndBind(shaderFinal, "tex_grain", 1);
	texture_vignette.linkAndBind(shaderFinal, "tex_vignette", 2);
	fboShadow.linkAndBindTexture(shaderFinal, "tex_planets", 3);
	gl.uniform1i(shaderFinal.loc("u_chromatic"), chromaticActivated);
	gl.uniform1f(shaderFinal.loc("u_randX"), Math.random());
	gl.uniform1f(shaderFinal.loc("u_randY"), Math.random());
	gl.uniform1i(shaderFinal.loc("u_grain"), grainActivated);
	gl.uniform1i(shaderFinal.loc("u_vignette"), vignetteActivated);
	gl.uniform1f(shaderFinal.loc("u_grain_multiplier"), filmic_grain_multiplier);
	gl.uniform1f(shaderFinal.loc("u_chromatic_multiplier"), chromatic_aberration_multilpier);
	gl.uniform1f(shaderFinal.loc("u_gamma"), gamma);
	gl.uniform1f(shaderFinal.loc("u_exposure"), exposure);
	gl.uniform3fv(shaderFinal.loc("u_camera_pos"), cameraPos);
	gl.uniform3fv(shaderFinal.loc("u_camera_target"), target);
	gl.uniform1f(shaderFinal.loc("u_aspect"), view_width / view_height);
	gl.uniform2f(shaderFinal.loc("u_window_size"), view_width, view_height);
	gl.uniform1f(shaderFinal.loc("u_sun_visibility"), sun_visibility);
	gl.uniform3fv(shaderFinal.loc("u_view_camera_target"), view_camera_target);
	gl.uniform3fv(shaderFinal.loc("u_view_sun"), view_sun);
	gl.uniform1f(shaderFinal.loc("u_distance_sun"), distance_sun);
	gl.drawArrays(gl.TRIANGLES, 0, 3);




	/*----------------------------------
		Affiche les "lens flare",
			reflets venant du soleil
	----------------------------------*/
	if(
		lensActivated &&
		!(planet_end == SUN && camera.getInterpolation() > 0.8) &&
		!(planet_start == SUN && camera.getInterpolation() < 0.2)
	) {
		shaderLens.bind();
		gl.disable(gl.DEPTH_TEST);
		gl.enable(gl.BLEND);
		gl.blendFunc(gl.ONE, gl.ONE);
		//Vec4 sun_pos = proj * view * get_planet_world(SUN) * Vec4(0, 0, 0, 1);
		gl.uniformMatrix4fv(shaderLens.loc("u_world"), false, get_planet_world(SUN));
		gl.uniformMatrix4fv(shaderLens.loc("u_view"), false, view);
		gl.uniformMatrix4fv(shaderLens.loc("u_proj"), false, proj);
		gl.uniform1f(shaderLens.loc("u_width"), view_width);
		gl.uniform1f(shaderLens.loc("u_height"), view_height);
		gl.uniform1f(shaderLens.loc("u_ray_opacity"), ray_opacity);
		gl.uniform1f(shaderLens.loc("u_sun_visibility"), sun_visibility);
		//gl.drawArrays(gl.TRIANGLES, 0, 6 * 10);
		for(var lens = 0 ; lens <= 10 ; lens++) {
			gl.uniform1i(shaderLens.loc("u_id"), lens);
			texture_lens[lens].linkAndBind(shaderLens, "tex", 0);
			rendererLens.drawElements();
		}
	}

	/*----------------------------------
		Affiche l'interface de
			ciblage des planètes (à droite)
	----------------------------------*/
	shaderTargetIcon.bind();
	gl.disable(gl.DEPTH_TEST);
	gl.disable(gl.BLEND);
	gl.uniform1f(shaderTargetIcon.loc("u_width"), view_width);
	gl.uniform1f(shaderTargetIcon.loc("u_height"), view_height);
	gl.uniform1i(shaderTargetIcon.loc("u_ismoving"), camera_is_moving);
	gl.uniform1f(shaderTargetIcon.loc("u_target"), planet_end);
	for(var i = 0 ; i < NB_PLANETS+1 ; i++) {
		texture_icon[i].linkAndBind(shaderTargetIcon, "tex_icon", 0);
		gl.uniform1f(shaderTargetIcon.loc("u_id"), i); // id
		gl.uniform1i(shaderTargetIcon.loc("u_hover"), target_icon[i]); // is hover
		rendererTargetIcon.drawElements();
	}

	updateFps();
	gui.update();
	gui.textureManager.update(view_width, view_height);
	requestAnimationFrame(draw);
}

function resize() {
	view_width = viewport.clientWidth;
	view_height = viewport.clientHeight;
	var w = view_width;
	var h = view_height;
	if(viewport.width !== view_width || viewport.height !== view_height) {
		viewport.width = view_width;
		viewport.height = view_height;
		fbo1.resize(w/4, h/4);
		fbo2.resize(w/4, h/4);
		fboFinal.resize(w, h);
		fboShadow.resize(w, h);
		cam_aspect = view_width / view_height;
	}
}

function updateFps() {
	fps_delay = (fps_delay + 1) % 20;
	if(fps_delay == 0) {
		var new_timestamp = Date.now();
		fps = parseInt(20000.0 / (new_timestamp - timestamp));
		timestamp = new_timestamp;
	}
}

/*----------------------------------
	Vérifie si la souris est
		sur une icone ou pas
		et l'active si oui
----------------------------------*/
function update_target_icon(x, y) {
	var m_x = 2.0 / view_width;
	var m_y = 2.0 / view_height;
	for(var i = 0 ; i < NB_PLANETS+1 ; i++) {
		if(camera_is_moving) {
			target_icon[i] = false;
		}
		else {
			target_icon[i] = (
				(x-32) * m_x - 1.0 < 0.9 &&
				(x+32) * m_x - 1.0 > 0.9 &&
				(y-32-(i*82)) * m_y - 1.0 < -0.8 &&
				(y+32-(i*82)) * m_y - 1.0 > -0.8
			);
		}
	}
}


/*----------------------------------
	Fait une passe horizontale
		et une passe verticale
		du glow / blur.
----------------------------------*/
function blurpass_horizontal_then_vertical() {
	// passe horizontale
	fbo2.bind();
	shaderHBlur.bind();
	fbo1.linkAndBindTexture(shaderHBlur, "tex", 0);
	gl.clear(gl.COLOR_BUFFER_BIT | gl.DEPTH_BUFFER_BIT);
	gl.uniform1f(shaderHBlur.loc("u_size"), view_width);
	gl.uniform1f(shaderHBlur.loc("u_spacing"), blur_spacing);
	gl.drawArrays(gl.TRIANGLES, 0, 3);
	fbo2.unbind();

	// passe verticale
	fbo1.bind();
	shaderVBlur.bind();
	fbo2.linkAndBindTexture(shaderVBlur, "tex", 0);
	gl.clear(gl.COLOR_BUFFER_BIT | gl.DEPTH_BUFFER_BIT);
	gl.uniform1f(shaderVBlur.loc("u_size"), view_height);
	gl.uniform1f(shaderVBlur.loc("u_spacing"), blur_spacing);
	gl.drawArrays(gl.TRIANGLES, 0, 3);
	fbo1.unbind();
}

/*----------------------------------
	Calcule la position d'une planète
----------------------------------*/
function get_planet_position(planet) {
	var distance = range_values[planet] * planetSpacing;
	var revolution = years_passed * TWO_PI / (revolution_values[planet]/365.0);
	return [Math.cos(revolution) * distance, 0, -Math.sin(revolution) * distance];
}

/*----------------------------------
	Cible une nouvelle planète
----------------------------------*/
function new_target(planet) {
	planet_start = planet_end;
	planet_end = planet;
	cam_start = camera.getTarget();
	cam_end = [range_values[planet] * planetSpacing, 0, 0];
	cam_start_distance = radius_values[planet_start];
	cam_end_distance = radius_values[planet];
	camera.move();
}

/*----------------------------------
	Matrice world d'une planète
----------------------------------*/
function get_planet_world(planet) {
	var pos = get_planet_position(planet);
	var angle = years_passed * TWO_PI / (sideral_values[planet]/24.0/365.0) / planetSideralMultiplier;
	return m4.multiplyAll([
		m4.translation(pos[0], pos[1], pos[2]),
		m4.xyzScaling(ratioPlanetSize),
		radius[planet],
		m4.zRotation(-tilt_values[planet] * DEG_TO_RAD),
		m4.yRotation(angle)
	]);
}

function get_moon() {
	var pos = get_planet_position(EARTH);
	var pos2 = get_planet_position(MOON);
	var angle2 = years_passed * TWO_PI / (sideral_values[MOON]/24.0/365.0) / planetSideralMultiplier;
	return m4.multiplyAll([
		m4.translation(pos),
		m4.translation(pos2 * (planetSizeMultipler / 10.0 + 0.9)),
		m4.xyzScaling(ratioPlanetSize),
		radius[MOON],
		m4.yRotation(angle2)
	]);
}

/*----------------------------------
	Matrice nWorld d'une planète
	(comme world mais juste les rotations)
	(c'est pour les normales)
----------------------------------*/
function get_planet_nworld(planet) {
	var angle = years_passed * TWO_PI / (sideral_values[planet]/24.0/365.0) / planetSideralMultiplier;
	return m4.multiplyAll([
		m4.zRotation(-tilt_values[planet] * DEG_TO_RAD),
		m4.yRotation(angle)
	]);
}

function mousePress(e) 		{
	virtual_camera.mousePress(e.button, e.clientX, e.clientY);
	mouseDown = true;
	screenX = e.clientX;
	screenY = e.clientY;

	if(!camera_is_moving) {
		// target
		var hover_id = -1;
		for(var i = 0 ; i < NB_PLANETS+1 ; i++) {
			if(target_icon[i]) {
				hover_id = i;
			}
		}
		if(hover_id >= 0) {
			new_target(hover_id);
		}
	}
}

function mouseRelease(e) 	{
	virtual_camera.mouseRelease(e.button, e.clientX, e.clientY);
	mouseDown = false;
}

function mouseMove(e) 		{
	virtual_camera.mouseMove(e.clientX, e.clientY);
	var x = e.clientX;
	var y = e.clientY;

	if(mouseDown && screenX != -1) {
		// actualise le gyroscope
		gyroscopeX += (x - screenX) / 1.8;
		gyroscopeY += (screenY - y) / 1.8;
		// vérifie les limitations du gyroscope :
		//   - gyroscopeX est une rotation à 360° sans limites, mais on reste dans [0, 360[ pour la variable
		//   - gyroscopeY est une rotation limitée entre 85° vers le haut et 85° vers le bas
		if(gyroscopeX >= 360)  { gyroscopeX -= 360; }
		if(gyroscopeX < 0)     { gyroscopeX += 360; }
		if(gyroscopeY > 85)    { gyroscopeY = 85;   }
		if(gyroscopeY < -85)   { gyroscopeY = -85;  }
	}
	screenX = x;
	screenY = y;

	update_target_icon(x, y);
}
function keyPress(e) 		{ virtual_camera.keyPress(e.code); }
function keyRelease(e) 		{ virtual_camera.keyRelease(e.code); }
function mouseWheel(e) 		{
	virtual_camera.mouseWheel(e.deltaX, e.deltaY);
	var dy = e.deltaY;
	cam_distance_multiplier += dy * 10.0;
	if(cam_distance_multiplier > 300) { cam_distance_multiplier = 300; }
	if(cam_distance_multiplier < 100) { cam_distance_multiplier = 100; }
}

function phonePress(e) {
	mousePress(e.touches[0]);
	virtual_camera.mousePress(null, e.touches[0].clientX, e.touches[0].clientY);
}
function phoneRelease(e) {
	mouseRelease(e.touches[0]);
	virtual_camera.mouseRelease(null, e.touches[0].clientX, e.touches[0].clientY);
}
function phoneMove(e) {
	mouseMove(e.touches[0]);
	virtual_camera.mouseMove(e.touches[0].clientX, e.touches[0].clientY);
}

<?php require $LUN_PATH . "start.js";?>
</script>
