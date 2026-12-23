<body onkeydown="keyPress(event)" onkeyup="keyRelease(event)" onmousedown="mousePress(event)" onmouseup="mouseRelease(event)" onmousemove="mouseMove(event)" onwheel="mouseWheel(event)" ontouchend="phoneRelease(event)" ontouchmove="phoneMove(event)" ontouchstart="phonePress(event)">
	<span id="open_UI" onclick="document.body.classList.toggle('hide_UI')"></span>
	<div class="console"></div>
	<div id="loading" class="rotating"></div>
	<div id="bar"><span></span></div>
	<canvas id="viewport"></canvas>
</body>