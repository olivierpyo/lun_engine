var viewport = document.querySelector("#viewport");
var gl = viewport.getContext("webgl2");

var view_width = 1920, view_height = 1080;
var timestamp = Date.now();
var fps = 0.0, fps_delay = 0;
var view = new Array(16), proj = new Array(16), position = new Array(3), proj_view = new Array(16);