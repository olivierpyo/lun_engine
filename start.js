var max_textures = TEXTURES_TO_LOAD[0];
var max_files = FILES_TO_LOAD[0];
var max_all = max_textures + max_files;

const loading_bar = document.querySelector("#bar");
const loading_img = document.querySelector("#loading");

if(max_all > 0) {
	if(DEBUG){console.log("Files to load : " + (TEXTURES_TO_LOAD[0] + FILES_TO_LOAD[0]))}
	loading_img.style.opacity = 1;
	loading_bar.style.opacity = 1;
}
else {
	loading_img.style.opacity = 0;
	loading_bar.style.opacity = 0;
}
document.querySelector(".gui").style.opacity = 0;

function loading() {
	if(TEXTURES_TO_LOAD[0] + FILES_TO_LOAD[0] > 0) {
		//console.log(TEXTURES_TO_LOAD[0] + FILES_TO_LOAD[0]);
		var percent = Math.floor((max_all - TEXTURES_TO_LOAD[0] - FILES_TO_LOAD[0]) / max_all * 100);
		loading_bar.children[0].style.width = percent + "%";
		requestAnimationFrame(loading);
	}
	else {
		loading_bar.children[0].style.width = "100%";
		loading_img.style.opacity = 0;
		loading_bar.style.opacity = 0;
		setTimeout(function() { 
			loading_img.style.display = "none";
			loading_bar.style.display = "none";
		}, 300);
		document.querySelector(".gui").style.opacity = 1;
		requestAnimationFrame(start);
	}
}
function start() {
	init();
	draw();
}
requestAnimationFrame(loading);