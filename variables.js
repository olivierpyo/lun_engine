var viewport = document.querySelector("#viewport");
var gl = viewport.getContext("webgl2");

var view_width = 1920, view_height = 1080;
var timestamp = Date.now();
var fps = 0.0, frame_time = 1.0 / 60.0;