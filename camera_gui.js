gui.space();
gui.section("Camera");
gui.multiText([
	"- <strong>WASD</strong> to move on XZ plan",
	"- <strong>Space</strong> and <strong>Ctrl</strong> to move on Y axis",
	"- Hold <strong>Shift</strong> for faster movement",
	"- <strong>Left mouse</strong> button for gyroscope (Y oriented)",
	"- <strong>Mouse wheel</strong> for distance (3rd person only)",
	"- <strong>C</strong> for quick zoom",
	"- <strong>F2</strong> to show/hide UI",
	"- <strong>F11</strong> for navigator fullscreen"
]);
gui.button("Move to center", "camera.player = [0, 0, 0];");
gui.button("1st person", "camera.set1stPersonMode();");
gui.button("3rd person", "camera.set3rdPersonMode();");
gui.button("Y-oriented gyroscope", "camera.setYGyroMode();");
gui.button("Free gyroscope", "camera.setFreeGyroMode();");
gui.slider("fov", camera.fov, "camera.fov", 1.0, 100.0, 1);
gui.slider("near", camera.near, "camera.near", 0.01, 2, 0.001);
gui.slider("far", camera.far, "camera.far", 10, 200, 1);
gui.radio("test","one","",true);
gui.radio("test","two","",false);