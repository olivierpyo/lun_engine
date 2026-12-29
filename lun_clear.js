//------------------------------------------------------------------------------------------------------------------
//
//                                                 Lun Engine v1.3
//
//   Author : olivierpyo (Olivier Pillods)
//
//   Description :
//     A compact and efficient graphic engine and abstraction layer, developped for JavaScript,
//     using WebGL 2.0 canvas context and OpenGL ES 3.0 shaders
//
//   Functions
//     - curv           : Interpolations
//     - v1,v2,v3,v4    : Vector operations
//     - m3,m4          : Matrix operations
//     - array          : Array operations
//
//   Classes
//     - Camera         : Gyroscope based camera, smooth movement, 1st or 3rd, updates view and proj matrix
//     - Shader         : Shader loader (vert+frag), bind/unbind, uniform location function
//     - Renderer       : Custom attributes, or automatic from Mesh class. Can do instanced. Has draw functions
//     - Gui            : Side window, text/title/space/value/button/checkbox/slider(int/float, linear/logscale)
//     - GuiTextureManager : Draw textures on right-top screen
//     - Mesh           : Contains pos,normal,texcoord,tangent,bitangent and/or index,
//                        and primitives Plane,Grid,Cube,CornellBox,Sphere,Torus,Cylinder,Moebius
//     - Texture2D      : Load or create texture, bind/unbind and link to active, resize
//     - TextureCubeMap : Same, with 6 textures
//     - FBuffer        : Frame buffer manager, with 1 texture and 1 depth texture
//     - DBuffer        : Depth buffer manager, with only 1 depth texture
//     - GBuffer        : Geometry buffer manager, for deferred shading, 3 textures 1 depth
//     - Mtl            : Material object, ".mtl" file loader
//     - Obj            : Object object (lol), ".obj" file loader, material link to uniform, support multi-Mesh
//
//------------------------------------------------------------------------------------------------------------------

class Camera {
	constructor() {
		// third person view :
		// 		- camera position is at "player position" + "unit direction" * "distance"
		// 		- camera target is at "player position"
		//
		// first person view :
		// 		- camera position is at "player position"
		// 		- camera target is at "player position" - "unit direction" * "distance"
		//
		// free gyro :
		// 		- uses quaternion coordinates `this.rotation`
		// 		- identity is Z positive unit direction
		// 		- quaternion is represented as XYZW, scalar last
		// 		- keyboard movements will follow quaternion-relative XZ plan
		//
		// controlled gyro :
		// 		- uses spherical coordinates (y-oriented gyroscope) `this.azimuth` and `this.elevation`
		// 		- identity is Z positive unit direction
		// 		- elevation is an X clockwise rotation [-PI/2, PI/2]
		// 		- azimuth is a Y clockwise rotation [-PI, PI] full 360°
		// 		- keyboard movements will follow absolute XZ plan

		// camera position, rotation, distance, fov
		this.player = [0, 0, 0];
		this.rotation = quat.identity();
		this.azimuth = 0;
		this.elevation = 0;
		this.distance = 1.5;
		this.fov = 70;

		// displayed camera position
		this.displayed_player = this.player;
		this.displayed_rotation = this.rotation;
		this.displayed_azimuth = 0;
		this.displayed_elevation = 0;
		this.displayed_distance = this.distance;
		this.displayed_fov = this.fov;

		// other parameters
		this.aspect = 16.0/9.0;
		this.near = 0.01;
		this.far = 200.0;
		this.is_first_person = false; // first person VS third person
		this.is_free_gyro = true; // free gyro VS Y-oriented gyro
		this.is_transition_free_to_ygyro = false;
		this.animation_speed = 20;
		this.player_speed = 2;
		this.scroll_speed = 0.003;
		this.distance_min = 0.2;
		this.distance_max = 8;

		// events
		this.mouse_down = false;
		this.mouse_lock = false;
		this.mouse_x = 0;
		this.mouse_y = 0;
		this.key_W = false;
		this.key_S = false;
		this.key_A = false;
		this.key_D = false;
		this.key_C = false;
		this.key_space = false;
		this.key_shift = false;
		this.key_lalt = false;

		// out variables
		this.camera_matrix = m4.identity();
		this.view_matrix = m4.identity();
		this.proj_matrix = m4.identity();
		this.position = new Float32Array([0, 0, 0]);
		this.target = new Float32Array([0, 0, 0]);
	}
	moveToCenter()
	{
		this.player = [0, 0, 0];
	}
	moveTo(x, y, z)
	{
		this.player[0] = x;
		this.player[1] = y;
		this.player[2] = z;
	}
	resetRotation()
	{
		this.rotation = quat.identity();
		this.azimuth = 0;
		this.elevation = 0;
	}
	rotate(x_angle, y_angle)
	{
		if (this.is_free_gyro)
		{
			var inv = quat.inverse(this.rotation);
			this.rotation = quat.multiply(this.rotation, quat.axisRotation(y_angle, quat.multiply_v3(inv, [1, 0, 0])));
			this.rotation = quat.multiply(this.rotation, quat.axisRotation(x_angle, quat.multiply_v3(inv, [0, 1, 0])));
		}
		if (!this.is_free_gyro || this.is_transition_free_to_ygyro)
		{
			this.elevation += y_angle;
			this.azimuth += x_angle;
			// TODO : translate to english please
			// vérifie les limitations du gyroscope :
			//   - gyroscopeX est une rotation à 360° sans limites, mais on reste dans [-180°, 180°[ pour la variable
			//   - gyroscopeY est une rotation limitée entre 85° vers le haut et 85° vers le bas
			if(this.azimuth >= 180 * DEG_TO_RAD)
			{
				this.azimuth -= 360 * DEG_TO_RAD;
				this.displayed_azimuth -= 360 * DEG_TO_RAD;
			}
			if(this.azimuth < -180 * DEG_TO_RAD)
			{
				this.azimuth += 360 * DEG_TO_RAD;
				this.displayed_azimuth += 360 * DEG_TO_RAD;
			}
			if(this.elevation > 85 * DEG_TO_RAD) { this.elevation = 85 * DEG_TO_RAD; }
			if(this.elevation < -85 * DEG_TO_RAD) { this.elevation = -85 * DEG_TO_RAD; }
		}
		if (this.is_transition_free_to_ygyro)
		{
			// If we are animating between the two gyroscopes, but this rotate() function is called,
			// we still try to match the quaternion to the updated elevation+azimuth,
			// to end animation properly.
			this.rotation = quat.multiply(quat.identity(), quat.axisRotation(this.elevation, [1, 0, 0]));
			this.rotation = quat.multiply(this.rotation, quat.axisRotation(this.azimuth, [0, 1, 0]));
		}
	}
	setDistance(x)
	{
		this.distance = x;
	}
	moveInstantly() {
		v3.copy(this.displayed_player, this.player);
		v4.copy(this.displayed_rotation, this.rotation);
		this.displayed_azimuth = this.azimuth;
		this.displayed_elevation = this.elevation;
		this.displayed_distance = this.distance;
		this.displayed_fov = this.fov;
	}
	set1stPersonMode() { this.is_first_person = true; }
	set3rdPersonMode() { this.is_first_person = false; }
	setFreeGyroMode()
	{
		if (!this.is_free_gyro)
		{
			// Retrieve the other gyroscope rotations
			this.rotation = quat.multiply(quat.identity(), quat.axisRotation(this.elevation, [1, 0, 0]));
			this.rotation = quat.multiply(this.rotation, quat.axisRotation(this.azimuth, [0, 1, 0]));
			this.displayed_rotation = this.rotation;
			this.is_free_gyro = true;
		}
	}
	setYGyroMode()
	{
		if (this.is_free_gyro)
		{
			// Retrieve the other gyroscope rotations
			var res = spherical.from_quat(this.rotation);
			this.azimuth = res[0];
			this.elevation = res[1];
			this.displayed_azimuth = res[0];
			this.displayed_elevation = res[1];

			// We will animate from the "free position" to the "spherical position"
			// For this we need to copy back the "spherical position" into "free position"
			// And by delaying, to let the animation happend, before actually swapping mode
			this.rotation = quat.multiply(quat.identity(), quat.axisRotation(this.elevation, [1, 0, 0]));
			this.rotation = quat.multiply(this.rotation, quat.axisRotation(this.azimuth, [0, 1, 0]));
			this.is_transition_free_to_ygyro = true;
			setTimeout(() => {
				this.is_free_gyro = false;
				this.is_transition_free_to_ygyro = false;
			}, 500);
		}
	}
	update(time)
	{
		var speed = this.player_speed * time;
		if(this.key_shift) { speed *= 6; }

		// --- Compute keyboard interaction ---
		var dir = v3.normalize([
			(this.key_D ? 1 : 0) - (this.key_A ? 1 : 0),
			(this.key_space ? 1 : 0) - (this.key_lalt ? 1 : 0),
			(this.key_S ? 1 : 0) - (this.key_W ? 1 : 0)
		]);
		if (dir[0] != 0 || dir[1] != 0 || dir[2] != 0)
		{
			if (this.is_free_gyro)
			{
				/*
					We will move relatively to current rotation (unit quaternion).
					For this, we multiply the direction by the inverse of the quaternion converted into a 4x4 matrix.
					Here is a GLSL equivalent :
					`vec3 rotated_dir = vec3(inv_rotation * vec4(dir, 1.0));`
				*/
				var rotated_dir = m4.multiply_v4(m4.from_quat(quat.inverse(this.rotation)), v4.from_v3(dir, 1.0));
				this.player = v3.add(this.player, v3.multiply_v1(rotated_dir, speed));
			}
			else 
			{
				/*
					We will move on XZ plan whatever elevation has camera,
					but azimuth will influence direction.

					Considering our azimuth has clockwise rotation,
					X movement can be written as :
						X : cos(α)
						Z : sin(α)
					Z movement can be written as :
						X : -sin(α)
						Z : cos(α)
					Y is always Y.
				*/
				var cos = Math.cos(this.azimuth), sin = Math.sin(this.azimuth);
				var rotated_dir = [
					cos * dir[0] - sin * dir[2],
					dir[1],
					sin * dir[0] + cos * dir[2]
				];
				this.player = v3.add(this.player, v3.multiply_v1(rotated_dir, speed));
			}
		}
		
		// --- Compute animation ---
		var i = Math.pow(0.5, this.animation_speed * time);
		this.displayed_player = v3.mix(this.player, this.displayed_player, i);
		this.displayed_rotation = quat.nlerp(this.rotation, this.displayed_rotation, i);
		this.displayed_azimuth = v1.mix(this.azimuth, this.displayed_azimuth, i);
		this.displayed_elevation = v1.mix(this.elevation, this.displayed_elevation, i);
		this.displayed_distance = v1.mix(this.distance, this.displayed_distance, i);
		this.displayed_fov = v1.mix((this.key_C) ? this.fov / 4 : this.fov, this.displayed_fov, i);

		// --- Compute matrices ---
		this.target = this.displayed_player;
		if (this.is_free_gyro)
		{	
			var distance_matrix = m4.identity();
			if (!this.is_first_person)
			{
				distance_matrix = m4.translation(0, 0, -this.displayed_distance);
			}
			this.view_matrix = m4.multiplyAll([
				distance_matrix,
				m4.from_quat(this.displayed_rotation),
				m4.xyzTranslation(v3.multiply_v1(this.displayed_player, -1))
			]);
			this.camera_matrix = m4.inverse(this.view_matrix);
			this.position[0] = this.camera_matrix[12];
			this.position[1] = this.camera_matrix[13];
			this.position[2] = this.camera_matrix[14];
		}
		else
		{
			var gyro_dir = [
				-Math.sin(this.displayed_azimuth) * Math.cos(this.displayed_elevation),
				Math.sin(this.displayed_elevation),
				Math.cos(this.displayed_azimuth) * Math.cos(this.displayed_elevation)
			];
			if (this.is_first_person)
			{
				this.position = this.target;
				this.target = v3.add(
					this.position,
					v3.multiply_v1(gyro_dir, -this.displayed_distance)
				);
			}
			else
			{
				this.position = v3.add(
					this.target,
					v3.multiply_v1(gyro_dir, this.displayed_distance)
				);
			}
			this.camera_matrix = m4.lookAt(this.position, this.target, [0, 1, 0]);
			this.view_matrix = m4.inverse(this.camera_matrix);
		}
		this.proj_matrix = m4.perspective(this.displayed_fov * DEG_TO_RAD, this.aspect, this.near, this.far);
	}
	keyPress(key_code) {
		//console.log("key " + key_code + " pressed");
		switch (key_code) {
		case "KeyW": 	this.key_W = true; 		break; // W (Z fr)
		case "KeyS": 	this.key_S = true; 		break; // S
		case "KeyA": 	this.key_A = true; 		break; // A (Q fr)
		case "KeyD": 	this.key_D = true; 		break; // D
		case "KeyC": 	this.key_C = true; 		break; // C
		case "Space": 	this.key_space = true; 	break; // space
		case "ControlLeft": this.key_lalt = true; 	break; // lalt // exceptionnally ctrl for web
		case "ShiftLeft": 	this.key_shift = true; 	break; // lshift
		case "Tab": // TAB
			if(this.mouse_lock) { this.mouse_lock = false; }
			else { this.mouse_lock = true; }
			break;
		case "F2": document.body.classList.toggle("hide_UI"); break;
		}
	}
	keyRelease(key_code) {
		//console.log("key " + key_code + " released");
		switch (key_code) {
		case "KeyW": 	this.key_W = false; 		break; // W (Z fr)
		case "KeyS": 	this.key_S = false; 		break; // S
		case "KeyA": 	this.key_A = false; 		break; // A (Q fr)
		case "KeyD": 	this.key_D = false; 		break; // D
		case "KeyC": 	this.key_C = false; 		break; // C
		case "Space": 	this.key_space = false; 	break; // space
		case "ControlLeft": this.key_lalt = false; 	break; // left alt // exceptionnally ctrl for web
		case "ShiftLeft": 	this.key_shift = false; 	break; // left shift
		}
	}
	mousePress(button, x, y) {
		this.mouse_down = true;
		this.mouse_x = x;
		this.mouse_y = y;
	}
	mouseRelease(button, x, y) {
		this.mouse_down = false;
	}
	mouseMove(x, y) {
		if(this.mouse_down || this.mouse_lock) {
			// actualise le gyroscope
			var gyro_speed = 0.01;
			var x_angle = (x - this.mouse_x) * gyro_speed;
			var y_angle = (y - this.mouse_y) * gyro_speed;
			this.rotate(x_angle, y_angle);
			this.mouse_x = x;
			this.mouse_y = y;
		}		
	}
	mouseWheel(dx, dy) {
		this.distance += dy * this.distance * this.scroll_speed;
		if(this.distance > this.distance_max) { this.distance = this.distance_max; }
		if(this.distance < this.distance_min) { this.distance = this.distance_min; }
	}
}

class Shader {
	constructor() {
		this.prog = null;
	}
	load(name) {
		this.prog = gl.createProgram();
		var vert = document.querySelector("#_" + name + "_v").text;
		var frag = document.querySelector("#_" + name + "_f").text;
		gl.attachShader(this.prog, this.createShader(gl.VERTEX_SHADER, vert));
		gl.attachShader(this.prog, this.createShader(gl.FRAGMENT_SHADER, frag));
		gl.linkProgram(this.prog);
		if (gl.getProgramParameter(this.prog, gl.LINK_STATUS)) {
			return;
		}
		console.log("Error while linking shader : " + name);
		console.log(gl.getProgramInfoLog(this.prog));
		gl.deleteProgram(this.prog);
	}
	loadText(text_vert, text_frag) {
		this.prog = gl.createProgram();
		gl.attachShader(this.prog, this.createShader(gl.VERTEX_SHADER, text_vert));
		gl.attachShader(this.prog, this.createShader(gl.FRAGMENT_SHADER, text_frag));
		gl.linkProgram(this.prog);
		if (gl.getProgramParameter(this.prog, gl.LINK_STATUS)) {
			return;
		}
		console.log(gl.getProgramInfoLog(this.prog));
		gl.deleteProgram(this.prog);
	}
	createShader(type, source) {
		var shader = gl.createShader(type);
		gl.shaderSource(shader, source);
		gl.compileShader(shader);
		if (gl.getShaderParameter(shader, gl.COMPILE_STATUS)) {
			return shader;
		}
		console.log(gl.getShaderInfoLog(shader));
		gl.deleteShader(shader);
	}
	bind() {
		gl.useProgram(this.prog);
	}
	id() {
		return this.prog;
	}
	loc(uniform_name) {
		return gl.getUniformLocation(this.prog, uniform_name);
	}
}

class Renderer {
	constructor() {
		this.vao = -1;
		this.ebo = -1;
		this.vertex_count = 0;
		this.index_count = 0;
		this.instance_count = 1;
		this.is_clearable = false;
		//this.list_data = [];
	}
	static POSITION = 1;
	static NORMAL = 2;
	static TEXCOORD = 3;
	static TANGENT = 4;
	static BITANGENT = 5;
	initAllFromMesh(mesh) {
		this.initFromMesh(mesh, 1, 2, 3, 4, 5)
	}
	initFromMesh(mesh, a0, a1, a2, a3, a4) {
		a1 = a1 || 0;
		a2 = a2 || 0;
		a3 = a3 || 0;
		a4 = a4 || 0;
		this.init(mesh.vertex_count);
		/*if(mesh.index_count > 0) {
			this.index_count = mesh.index_count;
		}*/
		var attribs = [a0,a1,a2,a3,a4];
		for(var location = 0; location <= 4; location++) {
			switch(attribs[location]) {
				case Renderer.POSITION: this.addAttrib3f(location, mesh.position); break;
				case Renderer.NORMAL: this.addAttrib3f(location, mesh.normal); break;
				case Renderer.TEXCOORD: this.addAttrib2f(location, mesh.texcoord); break;
				case Renderer.TANGENT: this.addAttrib3f(location, mesh.tangent); break;
				case Renderer.BITANGENT: this.addAttrib3f(location, mesh.bitangent); break;
				default: break;
			}
		}
		if(mesh.index_count > 0) {
			this.addElementArray(mesh.index);
		}
	}
	init(vertex_count) {
		this.clear();
		this.vertex_count = vertex_count;
		this.vao = gl.createVertexArray();
		this.is_clearable = true;
	}
	bind() {
		gl.bindVertexArray(this.vao);
	}
	unbind() {
		gl.bindVertexArray(null);
	}
	draw(mode) {
		this.bind();
		gl.drawArrays(mode || gl.TRIANGLES, 0, this.vertex_count);
		this.unbind();
	}
	drawElements(mode) {
		this.bind();
		gl.bindBuffer(gl.ELEMENT_ARRAY_BUFFER, this.ebo);
		gl.drawElements(mode || gl.TRIANGLES, this.index_count, gl.UNSIGNED_SHORT, 0);
		this.unbind();
	}
	drawInstanced(mode) {
		this.bind();
		gl.drawArraysInstanced(mode || gl.TRIANGLES, 0, this.vertex_count, this.instance_count);
		this.unbind();		
	}
	drawElementsInstanced(mode) {
		this.bind();
		gl.bindBuffer(gl.ELEMENT_ARRAY_BUFFER, this.ebo);
		gl.drawElementsInstanced(mode || gl.TRIANGLES, this.index_count, gl.UNSIGNED_SHORT, 0, this.instance_count);
		this.unbind();
	}
	addAttrib1f(location, data) { this.addAttrib(location, 1, data); }
	addAttrib2f(location, data) { this.addAttrib(location, 2, data); }
	addAttrib3f(location, data) { this.addAttrib(location, 3, data); }
	addAttrib(location, size, data) {
		this.bind();
		var vbo = gl.createBuffer();		
		gl.bindBuffer(gl.ARRAY_BUFFER, vbo);
		gl.bufferData(gl.ARRAY_BUFFER, data, gl.STATIC_DRAW);
		gl.enableVertexAttribArray(location);
		gl.vertexAttribPointer(location, size, gl.FLOAT, false, 0, 0);
		gl.bindBuffer(gl.ARRAY_BUFFER, null);
		this.unbind();
	}
	addInstancedAttrib1f(location, data, divisor) { this.addInstancedAttrib(location, 1, data, divisor); }
	addInstancedAttrib2f(location, data, divisor) { this.addInstancedAttrib(location, 2, data, divisor); }
	addInstancedAttrib3f(location, data, divisor) { this.addInstancedAttrib(location, 3, data, divisor); }
	addInstancedAttrib(location, size, data, divisor) {
		this.bind();
		var vbo = gl.createBuffer();
		gl.bindBuffer(gl.ARRAY_BUFFER, vbo);
		gl.bufferData(gl.ARRAY_BUFFER, data, gl.STATIC_DRAW);
		gl.enableVertexAttribArray(location);
		gl.vertexAttribPointer(location, size, gl.FLOAT, false, 0, 0);
		gl.vertexAttribDivisor(location, divisor);
		gl.bindBuffer(gl.ARRAY_BUFFER, null);
		this.unbind();
	}
	addElementArray(data) {
		this.ebo = gl.createBuffer();
		gl.bindBuffer(gl.ELEMENT_ARRAY_BUFFER, this.ebo);
		gl.bufferData(gl.ELEMENT_ARRAY_BUFFER, data, gl.STATIC_DRAW); 
		//gl.bindBuffer(gl.ELEMENT_ARRAY_BUFFER, null);
		this.index_count = data.length;
	}
	enableInstancedMode(instance_count)
	{
		if(instance_count > 1) {
			this.instance_count = instance_count;
		}
	}
	clear() {
		this.vao = -1;
		this.ebo = -1;
		this.vertex_count = 0;
		this.index_count = 0;
		this.instance_count = 1;
	}
}

// TODO : add function to disable entirely gui : 
// document.querySelector(".gui").style.opacity = 0;
// or something better actually

class Gui {
	constructor(title) {
		this.container = document.createElement("section");
		this.container.innerHTML = "<div class='title'>" + title + "</div>";
		this.content = document.createElement("section");
		this.container.appendChild(this.content);
		document.body.appendChild(this.container);
		this.container.className = "gui";
		this.content.className = "content";
		this.data = "";
		this.count = 0;
		this.textureManager = new GuiTextureManager();
	}
	begin() {
		this.data = "";
	}
	end() {
		this.content.innerHTML = this.data;
	}
	space() {
		this.data += "<div class='param'><br></div>";
	}
	section(text) {
		this.data += "<div class='param'><div class='section_title'>" + text + "</div></div>";
	}
	text(text) {
		this.data += "<div class='param'>" + text + "</div>";
	}
	multiText(text) {
		var multi = text[0];
		for(var i = 1; i < text.length; i++) {
			multi += "<br>" + text[i];
		}
		this.data += "<div class='param'>"+multi+"</div>";
	}
	value(text, value, variable) {
		this.data += "<div class='param to_update' value='"+value+"' onclick='this.innerText = \""+text+"\"+"+variable+";'>"+text+"</div>";
	}
	button(name, action) {
		this.data += "<div class='param'><button onclick='"+action+"'>"+name+"</button></div>";
	}
	slider(name, value, variable, min, max, step, action) {
		this.data += "<div class='param flex'><input type='range' value='"+value+"' min='"+min+"' max='"+max+"' step='"+step+"' oninput='"+variable+" = parseFloat(this.value);document.querySelector(\"#gui_param_"+this.count+"\").innerHTML = parseFloat(this.value);"+action+"'><label>"+name+" :</label><span id='gui_param_"+this.count+"'>"+value+"</span></div>";
		this.count++;
	}
	sliderInt(name, value, variable, min, max, step, action) {
		this.data += "<div class='param flex'><input type='range' value='"+value+"' min='"+min+"' max='"+max+"' step='"+step+"' oninput='"+variable+" = parseInt(this.value);document.querySelector(\"#gui_param_"+this.count+"\").innerHTML = parseInt(this.value);"+action+"'><label>"+name+"</label><span id='gui_param_"+this.count+"'>"+value+"</span></div>";
		this.count++;
	}
	sliderIntLog(name, value, variable, min, max, step, action) {
		this.data += "<div class='param flex log_scale'><input type='range' value='"+Math.log(value)+"' min='"+Math.log(min)+"' max='"+Math.log(max)+"' step='"+(step / max * Math.log(max))+"' oninput='"+variable+" = parseInt(Math.exp(this.value));document.querySelector(\"#gui_param_"+this.count+"\").innerHTML = parseInt(Math.exp(this.value));"+action+"'><label>"+name+"</label><span id='gui_param_"+this.count+"'>"+value+"</span></div>";
		this.count++;
	}
	checkbox(name, value, variable, action) {
		var checked = "";
		if(value) { checked = "checked"; }
		this.data += "<div class='param form-control'><input type='checkbox' name='checkbox' "+checked+" oninput='"+variable+" = this.checked;"+action+"' /><label>"+name+"</label></div>";
	}
	texture(tex, height) {
		//this.data += "<div class='param'><canvas id='gui_texture_"+this.textureManager.list.length+"' width='"+w+"' height='"+h+"'></canvas></div>";
		this.textureManager.texture(tex, height);
	}
	update() {
		var list = document.querySelectorAll(".to_update");
		for(var i = 0; i < list.length ; i++) {
			list[i].click();
		}
	}
}

class GuiTextureManager {
	constructor() {
		this.list = [];
	}
	texture(tex, height) {
		this.list.push({"tex_origin": tex, "height": height, "prog": null});
	}
	init() {
		for(var i = 0; i < this.list.length ; i++) {
			var l = this.list[i];			
			l["prog"] = gl.createProgram();
			var vert = gl.createShader(gl.VERTEX_SHADER);
			var frag = gl.createShader(gl.FRAGMENT_SHADER);
			gl.shaderSource(vert, "#version 300 es \nout vec2 v_texcoord;void main(){float x=-1.f+float((gl_VertexID&1)<<2);float y=-1.f+float((gl_VertexID&2)<<1);gl_Position=vec4(x,y,0.f,1.f);v_texcoord=vec2((x+1.0)/2.0,(y+1.0)/2.0);}");
			gl.shaderSource(frag, "#version 300 es \nprecision highp float;uniform sampler2D u_tex;in vec2 v_texcoord;out vec4 o_frag;void main(){o_frag=texture(u_tex,v_texcoord);}");
			gl.compileShader(vert);
			gl.compileShader(frag);
			gl.attachShader(l["prog"], vert);
			gl.attachShader(l["prog"], frag);
			gl.linkProgram(l["prog"]);
		}
	}
	update(view_w, view_h) {
		if(!document.body.classList.contains("hide_UI")) {
			for(var i = 0; i < this.list.length ; i++) {
				var l = this.list[i];
				var width = l["height"] * l["tex_origin"].width / l["tex_origin"].height;
				gl.enable(gl.SCISSOR_TEST);
				gl.scissor(view_w-width, view_h-l["height"]*(i+1), width, l["height"]);
				gl.clearColor(0.1, 0.1, 0.1, 1);
				gl.viewport(view_w-width, view_h-l["height"]*(i+1), width, l["height"]);
				gl.clear(gl.COLOR_BUFFER_BIT | gl.DEPTH_BUFFER_BIT);
				gl.useProgram(l["prog"]);
				gl.activeTexture(gl.TEXTURE0);
				gl.bindTexture(gl.TEXTURE_2D, l["tex_origin"].id());
				gl.uniform1i(gl.getUniformLocation(l["prog"], "u_tex"), 0);			
				gl.drawArrays(gl.TRIANGLES, 0, 3);
				gl.disable(gl.SCISSOR_TEST);
			}
		}
	}
}

// TODO : check 0 value and eventual minimum values, the or trick doesn't work for zero's.
class Mesh {
	/*
		vc  : vertex_count
		ic  : index_count
		pos : position
		nor : normal
		tex : texcoord
		tan : tangent
		bit : bitangent
	*/
	constructor(vertex_count, position, normal, texcoord, tangent, bitangent, index_count, index) {
		// Vertex data
		this.vertex_count = vertex_count;
		this.position = position;
		this.normal = normal;
		this.texcoord = texcoord;
		this.tangent = tangent;
		this.bitangent = bitangent;		
		// Index data
		this.index_count = index_count;
		this.index = index;
		// Material data
		this.material = null;
	}
	convertToLines() {
		var id = 0;
		var new_index = new Uint16Array(this.index_count * 2);
		for(var i = 0; i < this.index_count / 3; i++) {
			new_index[id++] = this.index[i*3];
			new_index[id++] = this.index[i*3+1];
			new_index[id++] = this.index[i*3+1];
			new_index[id++] = this.index[i*3+2];
			new_index[id++] = this.index[i*3+2];
			new_index[id++] = this.index[i*3];
		}
		this.index = new_index;
		this.index_count *= 2;
	}
	/*convertToSticks() {
		for(var i = 0; i < this.vertex_count; i+=3) {
			var id0 = (i) * 3;
			var id1 = (i+1) * 3;
			var id2 = (i+2) * 3;
			for(var j = 0; j < 3; j++) {
				position[id1+j] = position[id0+j];
				position[id2+j] = position[id0+j];
			}
		}
	}*/
	convertToSticks() {
		var pos = new Float32Array(6 * this.vertex_count);
		var nor = new Float32Array(6 * this.vertex_count);
		var tex = new Float32Array(4 * this.vertex_count);
		var tan = new Float32Array(6 * this.vertex_count);
		var bit = new Float32Array(6 * this.vertex_count);
		var ind = new Uint16Array(2 * this.vertex_count);
		for(var i = 0; i < this.vertex_count; i++) {
			for(var j = 0; j < 3; j++) {
				pos[i*6+j] = this.position[i*3+j];
				pos[i*6+3+j] = this.position[i*3+j];
				nor[i*6+j] = this.normal[i*3+j];
				nor[i*6+3+j] = 0;
				tan[i*6+j] = this.tangent[i*3+j];
				tan[i*6+3+j] = 0;
				bit[i*6+j] = this.bitangent[i*3+j];
				bit[i*6+3+j] = 0;
			}
			for(var j = 0; j < 2; j++) {
				tex[i*4+j] = this.texcoord[i*2+j];
				tex[i*4+2+j] = this.texcoord[i*2+j];
			}
		}
		this.vertex_count = 2 * this.vertex_count;
		//this.index_count = this.vertex_count;
		/*for(var i = 0; i < this.index_count; i++){
			ind[i] = i;
		}*/
		this.position = pos;
		this.texcoord = tex;
		this.normal = nor;
		this.tangent = tan;
		this.bitangent = bit;
		//this.index = ind;
		this.index = null;
		this.index_count = 0;
	}
	static computeBitangent(vertex_count, normal, tangent, bitangent) {
		for(var i = 0; i < vertex_count; i++) {
			var id = i * 3;
			bitangent[id + 0] = normal[id + 1] * tangent[id + 2] - normal[id + 2] * tangent[id + 1];
			bitangent[id + 1] = normal[id + 2] * tangent[id + 0] - normal[id + 0] * tangent[id + 2];
			bitangent[id + 2] = normal[id + 0] * tangent[id + 1] - normal[id + 1] * tangent[id + 0];
		}
	}
	static ZtoY(vertex_count, position, normal, tangent, bitangent) {
		for(var i = 0; i < vertex_count; i++) {
			var id = i*3;
			var temp;
			temp = position[id+2];
			position[id+2] = -position[id+1];
			position[id+1] = temp;
			temp = normal[id+2];
			normal[id+2] = -normal[id+1];
			normal[id+1] = temp;
			temp = tangent[id+2];
			tangent[id+2] = -tangent[id+1];
			tangent[id+1] = temp;
			temp = bitangent[id+2];
			bitangent[id+2] = -bitangent[id+1];
			bitangent[id+1] = temp;
		}
	}
	static None() {
		var position = new Float32Array([0,0,0,0,0,0,0,0,0]);
		return new Mesh(3, position, null, null, null, null, 0, null);
	}
	static Plane(size, face_Y_axis)	{
		size = size || 1;
		var vertex_count = 4;
		var index_count = 6;
		var r = size / 2;
		var position = new Float32Array([-r,-r,0,-r,r,0,r,r,0,r,-r,0]);
		var normal = new Float32Array([0,0,1,0,0,1,0,0,1,0,0,1]);
		var texcoord = new Float32Array([0,1,0,0,1,0,1,1]);
		var tangent = new Float32Array([1,0,0,1,0,0,1,0,0,1,0,0]);
		var bitangent = new Float32Array([0,1,0,0,1,0,0,1,0,0,1,0]);
		var index = new Uint16Array([0,2,1,2,0,3]);
		if(face_Y_axis) { Mesh.ZtoY(vertex_count, position, normal, tangent, bitangent); }
		return new Mesh(vertex_count, position, normal, texcoord, tangent, bitangent, index_count, index);
	}
	static Grid(nb_h, nb_v, size, face_Y_axis) {
		nb_h = nb_h || 32;
		nb_v = nb_v || 32;
		size = size || 1;
		if(nb_v < 1 || nb_h < 1) { return Mesh.None(); }
		var vc = (nb_h + 1) * (nb_v + 1);
		var ic = nb_h * nb_v * 6;
		var pos = new Float32Array(3 * vc);
		var nor = new Float32Array(3 * vc);
		var tex = new Float32Array(2 * vc);
		var tan = new Float32Array(3 * vc);
		var bit = new Float32Array(3 * vc);
		var ind = new Uint16Array(ic);
		var id = 0, id2 = 0;
		for(var j = 0; j <= nb_h; j++) {
			var y = ((j / nb_h) - 0.5) * size;
			for(var i = 0; i <= nb_v; i++) {
				var x = ((i / nb_v) - 0.5) * size;
				pos[id] = x;
				nor[id] = 0;
				tan[id] = 1;
				bit[id] = 0;
				id++;
				pos[id] = -y;
				nor[id] = 0;
				tan[id] = 0;
				bit[id] = 1;
				id++;
				pos[id] = 0;
				nor[id] = 1;
				tan[id] = 0;
				bit[id] = 0;
				id++;
				tex[id2++] = i / nb_v;
				tex[id2++] = j / nb_h;
			}
		}
		id = 0;
		var c = 0;
		for(var j = 0; j < nb_h; j++) {
			for(var i = 0; i < nb_v; i++) {
				var ii = i+1;
				ind[id++] = c + i+nb_v+1; 	// bottom left 
				ind[id++] = c + ii; 			// top right
				ind[id++] = c + i; 			// top left
				ind[id++] = c + ii; 			// top right
				ind[id++] = c + i+nb_v+1; 	// bottom left 
				ind[id++] = c + ii+nb_v+1; 	// bottom right
			}
			c += nb_v+1;
		}
		if(face_Y_axis) { Mesh.ZtoY(vc, pos, nor, tan, bit); }
		return new Mesh(vc, pos, nor, tex, tan, bit, ic, ind);
	}
	static Cube(size) {
		size = size || 1;
		var vc = 6 * 4;
		var ic = 6 * 6;
		var pos = new Float32Array(3 * vc);
		var nor = new Float32Array(3 * vc);
		var tex = new Float32Array(2 * vc);
		var tan = new Float32Array(3 * vc);
		var bit = new Float32Array(3 * vc);
		var ind = new Uint16Array(ic);
		var d = 0.5 * size;
		var p = [
			[-d, -d, d, d],
			[-d, d, d, -d],
			[d, d, d, d]
		];
		var t = [1, 0, 0];
		var b = [0, 1, 0];
		var n = [0, 0, 1];
		var indices = [
			[0, 2, 0, 2, 0, 0],
			[1, 1, 1, 1, 2, 2],
			[2, 0, 2, 0, 1, 1]
		];
		var sign = [
			[1, 1, -1, -1, 1, 1],
			[1, 1, 1, 1, -1, 1],
			[1, -1, -1, 1, 1, -1]
		];
		var id = 0, id2 = 0, id3 = 0;
		for(var f = 0; f < 6; f++) { // face
			for(var v = 0; v < 4; v++) { // vertex
				for(var i = 0; i < 3; i++) { // x, y, z
					pos[id] = sign[i][f] * p[indices[i][f]][v];
					nor[id] = sign[i][f] * n[indices[i][f]];
					tan[id] = sign[i][f] * t[indices[i][f]];
					bit[id++] = sign[i][f] * b[indices[i][f]];
					if(i < 2) { // x, y
						var tmp = (p[i][v] < 0.0) ? 0.0 : 1.0;
						tex[id2++] = (i == 1) ? 1.0 - tmp : tmp;
					}
				}
			}
			var id_f = f * 4;
			ind[id3++] = id_f + 0;
			ind[id3++] = id_f + 2;
			ind[id3++] = id_f + 1;
			ind[id3++] = id_f + 2;
			ind[id3++] = id_f + 0;
			ind[id3++] = id_f + 3;
		}
		return new Mesh(vc, pos, nor, tex, tan, bit, ic, ind);
	}
	static CornellBox(size) {
		size = size || 1;
		var vc = 5 * 4;
		var ic = 5 * 6;
		var pos = new Float32Array(3 * vc);
		var nor = new Float32Array(3 * vc);
		var tex = new Float32Array(2 * vc);
		var tan = new Float32Array(3 * vc);
		var bit = new Float32Array(3 * vc);
		var ind = new Uint16Array(ic);
		var d = 0.5 * size;
		var p = [
			[-d, -d, d, d],
			[-d, d, d, -d],
			[d, d, d, d]
		];
		var t = [-1, 0, 0];
		var b = [0, 1, 0];
		var n = [0, 0, -1];
		var indices = [
			[2, 0, 2, 0, 0],
			[1, 1, 1, 2, 2],
			[0, 2, 0, 1, 1]
		];
		var sign = [
			[1, -1, -1, 1, 1],
			[1, 1, 1, -1, 1],
			[-1, -1, 1, 1, -1]
		];
		var id = 0, id2 = 0, id3 = 0;
		for(var f = 0; f < 5; f++) { // face
			for(var v = 0; v < 4; v++) { // vertex
				for(var i = 0; i < 3; i++) { // x, y, z
					pos[id] = sign[i][f] * p[indices[i][f]][v];
					nor[id] = sign[i][f] * n[indices[i][f]];
					tan[id] = sign[i][f] * t[indices[i][f]];
					bit[id++] = sign[i][f] * b[indices[i][f]];
					if(i < 2) { // x, y
						var tmp = (p[i][v] < 0.0) ? 0.0 : 1.0;
						tex[id2++] = (i == 1) ? 1.0 - tmp : tmp;
					}
				}
			}
			var id_f = f * 4;
			ind[id3++] = id_f + 3;
			ind[id3++] = id_f + 1;
			ind[id3++] = id_f + 2;
			ind[id3++] = id_f + 1;
			ind[id3++] = id_f + 3;
			ind[id3++] = id_f + 0;
		}
		return new Mesh(vc, pos, nor, tex, tan, bit, ic, ind);
	}
	static Sphere(nb_h, nb_v, size) {
		if(nb_v < 3 || nb_h < 2) { return Mesh.None(); }
		nb_h = nb_h || 16;
		nb_v = nb_v || 32;
		size = size || 1;
		var radius = size / 2.0;
		var vertex_count = (nb_h + 1) * (nb_v + 1) - 2;
		// nb_h +1 because north and south will be "a full turn" not just 1 vertex, for texture purpose.
		// nb_v +1 because the lattitude 0 will not be same vertices as lattitude 360, for texture purpose.
		// -2 because the north and south, we do tri instead of quad, so last vertex is unusued.
		var index_count = ((nb_h - 2) * (nb_v) * 6) + ((nb_v) * 2 * 3);
		var position = new Float32Array(3 * vertex_count);
		var normal = new Float32Array(3 * vertex_count);
		var texcoord = new Float32Array(2 * vertex_count);
		var tangent = new Float32Array(3 * vertex_count);
		var bitangent = new Float32Array(3 * vertex_count);
		var index = new Uint16Array(index_count);
		var id = 0, id2 = 0, id3 = 0;
		for(var j = 0; j <= nb_h; j++) {
			var h = (j * 180 / nb_h - 90) * DEG_TO_RAD;
			for(var i = 0; i <= nb_v; i++) {
				if(i != nb_v || (j != 0 && j != nb_h)) {
					var v = i * TWO_PI / nb_v;
					var v_tan = v + (PI / 2.0);
					normal[id++] = Math.cos(v) * Math.cos(h);
					normal[id++] = -Math.sin(h);
					normal[id++] = -Math.sin(v) * Math.cos(h);
					tangent[id3++] = Math.cos(v_tan);
					tangent[id3++] = 0;
					tangent[id3++] = -Math.sin(v_tan);
					texcoord[id2++] = i / nb_v;
					texcoord[id2++] = j / nb_h;
				}
			}
		}
		for(var i = 0; i < vertex_count * 3; i++) {
			position[i] = normal[i] * radius;
		}
		id = 0;
		var c = nb_v;
		for(var i = 0; i < nb_v; i++) {
			index[id++] = i; // north pole
			index[id++] = c+i;
			index[id++] = c+i+1;
		}
		for(var j = 1; j < nb_h - 1; j++) {
			for(var i = 0; i < nb_v; i++) {
				var ii = i+1;
				index[id++] = i+c+nb_v+1;
				index[id++] = ii+c;
				index[id++] = i+c;
				index[id++] = ii+c;
				index[id++] = i+c+nb_v+1;
				index[id++] = ii+c+nb_v+1;
			}
			c += nb_v+1;
		}
		for(var i = 0; i < nb_v; i++) {
			index[id++] = c+nb_v+1+i; // south pole
			index[id++] = c+i+1;
			index[id++] = c+i;
		}
		Mesh.computeBitangent(vertex_count, normal, tangent, bitangent);
		return new Mesh(vertex_count, position, normal, texcoord, tangent, bitangent, index_count, index);
	}
	static Torus(nb_h, nb_v, size, diameter_v, face_Y_axis)	{
		nb_h = nb_h || 16;
		nb_v = nb_v || 32;
		size = size || 1;
		diameter_v = diameter_v || 0.32;
		var vc = (nb_v + 1) * (nb_h + 1);
		var pos = new Float32Array(3 * vc);
		var nor = new Float32Array(3 * vc);
		var tex = new Float32Array(2 * vc);
		var tan = new Float32Array(3 * vc);
		var bit = new Float32Array(3 * vc);
		var ic = nb_v * nb_h * 6;
		var ind = new Uint16Array(ic);
		var lr = size / 2; // large radius
		var sr = diameter_v / 2; // small radius
		var id = 0, id2 = 0, id3 = 0, id4 = 0, id5 = 0;
		for(var i = 0; i <= nb_v; i++) {
			var a = i * 2.0 * PI / nb_v;
			for(var j = 0; j <= nb_h; j++) {
				var b = j * 2.0 * PI / nb_h;
				pos[id++] = (sr * Math.cos(b) + lr) * Math.cos(a);
				pos[id++] = (sr * Math.cos(b) + lr) * Math.sin(a);
				pos[id++] = sr * Math.sin(b);
				nor[id2++] = Math.cos(b) * Math.cos(a);
				nor[id2++] = Math.cos(b) * Math.sin(a);
				nor[id2++] = Math.sin(b);
				tan[id4++] = Math.cos(-PI/2+b) * Math.cos(a);
				tan[id4++] = Math.cos(-PI/2+b) * Math.sin(a);
				tan[id4++] = Math.sin(-PI/2+b);
				bit[id5++] = Math.cos(-PI/2+b) * Math.cos(PI/2+a);
				bit[id5++] = Math.cos(-PI/2+b) * Math.sin(PI/2+a);
				bit[id5++] = Math.sin(-PI/2+b);
				tex[id3++] = 1 - (i / nb_v);
				tex[id3++] = j / nb_h;
			}
		}
		id = 0;
		for(var i = 0; i < nb_v; i++) {
			for(var j = 0; j < nb_h; j++) {
				var i0 = i * (nb_h + 1);
				var i1 = (i + 1) * (nb_h + 1);
				ind[id++] = i1 + j;
				ind[id++] = i0 + j + 1;
				ind[id++] = i0 + j;
				ind[id++] = i0 + j + 1;
				ind[id++] = i1 + j;
				ind[id++] = i1 + j + 1;
			}
		}
		if(face_Y_axis) { Mesh.ZtoY(vc, pos, nor, tan, bit); }
		return new Mesh(vc, pos, nor, tex, tan, bit, ic, ind);
	}
	static Cylinder(nb_v, size, diameter_v) {
		nb_v = nb_v || 32;
		size = size || 1;
		diameter_v = diameter_v || 1;
		if(nb_v < 3) { return Mesh.None(); }
		var half = size / 2;
		var radius = diameter_v / 2;
		var vc = (nb_v+1) * 6;
		var ic = nb_v * 12;
		var pos = new Float32Array(3 * vc);
		var nor = new Float32Array(3 * vc);
		var tex = new Float32Array(2 * vc);
		var tan = new Float32Array(3 * vc);
		var bit = new Float32Array(3 * vc);
		var ind = new Uint16Array(ic);
		var id = 0, id2 = 0, id3 = 0, id4 = 0;
		for(var j = 0; j < 6; j++) {
			for(var i = 0; i <= nb_v; i++) {
				var v = i * TWO_PI / nb_v;
				var v_tan = v + (PI / 2.0);
				if(j == 0 || j == 5) {
					pos[id++] = 0;
					pos[id++] = (j == 0) ? (half) : (-half);
					pos[id++] = 0;
				}
				else {
					pos[id++] = Math.cos(v) * radius;
					pos[id++] = (j <= 2) ? (half) : (-half);
					pos[id++] = -Math.sin(v) * radius;
				}
				if(j <= 1) {
					nor[id2++] = 0;
					nor[id2++] = 1;
					nor[id2++] = 0;
				}
				else if(j <= 3) {
					nor[id2++] = Math.cos(v);
					nor[id2++] = 0;
					nor[id2++] = -Math.sin(v);
				}
				else {
					nor[id2++] = 0;
					nor[id2++] = -1;
					nor[id2++] = 0;
				}
				tan[id4++] = Math.cos(v_tan);
				tan[id4++] = 0;
				tan[id4++] = -Math.sin(v_tan);
				tex[id3++] = i / nb_v;
				tex[id3++] = (j % 2);
			}
		}
		id = 0;
		var c = nb_v+1;
		for(var i = 0; i < nb_v; i++) {
			ind[id++] = i; // north pole
			ind[id++] = c+i;
			ind[id++] = c+i+1;
		}
		c += nb_v+1;
		for(var i = 0; i < nb_v; i++) {
			var ii = i+1;
			ind[id++] = i+c+nb_v+1;
			ind[id++] = ii+c;
			ind[id++] = i+c;
			ind[id++] = ii+c;
			ind[id++] = i+c+nb_v+1;
			ind[id++] = ii+c+nb_v+1;
		}
		c += nb_v+1;
		c += nb_v+1;
		for(var i = 0; i < nb_v; i++) {
			ind[id++] = c+nb_v+1+i; // south pole
			ind[id++] = c+i+1;
			ind[id++] = c+i;
		}
		Mesh.computeBitangent(vc, nor, tan, bit);
		return new Mesh(vc, pos, nor, tex, tan, bit, ic, ind);
	}
	static Moebius(nb_h, nb_v, diameter, width, face_Y_axis) {
		nb_h = nb_h || 32;
		nb_v = nb_v || 32;
		diameter = diameter || 1;
		width = width || diameter;
		var radius = diameter / 2;
		if(nb_v < 1 || nb_h < 1) { return Mesh.None(); }
		var vc = (nb_h + 1) * (nb_v + 1);
		var ic = nb_h * nb_v * 6;
		var pos = new Float32Array(3 * vc);
		var nor = new Float32Array(3 * vc);
		var tex = new Float32Array(2 * vc);
		var tan = new Float32Array(3 * vc);
		var bit = new Float32Array(3 * vc);
		var ind = new Uint16Array(ic);
		var id = 0, id2 = 0;
		for(var j = 0; j <= nb_h; j++) {
			//var y = ((j / nb_h) - 0.5) * diameter;
			var y = Math.cos((j / nb_h) * TWO_PI) * radius;
			var z = Math.sin((j / nb_h) * TWO_PI) * radius;
			var N = [0, 1, 0, 1];
			var T = [1, 0, 0, 1];
			//var B = v3.cross(N, T).concat([1]);
			var B = [0, 0, -1, 1];
			var rot1 = m4.zRotation((j / nb_h) * PI);
			var rot2 = m4.xRotation((j / nb_h) * TWO_PI);
			T = m4.multiply_v4(rot1, T);
			B = m4.multiply_v4(rot1, B);
			N = m4.multiply_v4(rot1, N);
			//var T_onlyZ = T;
			T = m4.multiply_v4(rot2, T);
			B = m4.multiply_v4(rot2, B);
			N = m4.multiply_v4(rot2, N);
			//var TBN = [].concat(T, B, N);
			for(var i = 0; i <= nb_v; i++) {
				var x = ((i / nb_v) - 0.5) * width;
				var P = [x, 0, 0, 1];
				P = m4.multiply_v4(rot1, P);
				P[1] += radius;
				P = m4.multiply_v4(rot2, P);

				//var P = v3.multiply(T_onlyZ, [x, x, x]);
				//var P = 
				//var z = 0;
				//x *= Math.cos((j / nb_h) * PI);
				//z *= -Math.sin((j / nb_h) * PI);
				//z += y_z;
				pos[id] = P[0];
				nor[id] = N[0];
				tan[id] = T[0];
				bit[id] = B[0];
				id++;
				pos[id] = P[1];
				nor[id] = N[1];
				tan[id] = T[1];
				bit[id] = B[1];
				id++;
				pos[id] = P[2];
				nor[id] = N[2];
				tan[id] = T[2];
				bit[id] = B[2];
				id++;
				tex[id2++] = i / nb_v;
				tex[id2++] = j / nb_h;
			}
		}
		id = 0;
		var c = 0;
		for(var j = 0; j < nb_h; j++) {
			for(var i = 0; i < nb_v; i++) {
				var ii = i+1;
				ind[id++] = c + i+nb_v+1; 	// bottom left 
				ind[id++] = c + ii; 			// top right
				ind[id++] = c + i; 			// top left
				ind[id++] = c + ii; 			// top right
				ind[id++] = c + i+nb_v+1; 	// bottom left 
				ind[id++] = c + ii+nb_v+1; 	// bottom right
			}
			c += nb_v+1;
		}
		if(face_Y_axis) { Mesh.ZtoY(vc, pos, nor, tan, bit); }
		return new Mesh(vc, pos, nor, tex, tan, bit, ic, ind);
	}
}

class Texture2D {
	constructor() {
		this.texture = null;
		this.internal_format = null;
		this.format = null;
		this.type = null;
		this.width = 1;
		this.height = 1;
	}
	load(src, internal_format, format, type, filter_param, wrap_param) {
		internal_format = internal_format || gl.RGBA;
		format = format || gl.RGBA;
		type = type || gl.UNSIGNED_BYTE;
		filter_param = filter_param || gl.LINEAR;
		wrap_param = wrap_param || gl.MIRRORED_REPEAT;
		lun.TEXTURES_TO_LOAD[0]++;
		this.texture = gl.createTexture();
		this.bind();
		// Fill the texture with a 1x1 pixel.
		gl.texImage2D(gl.TEXTURE_2D, 0, internal_format, 1, 1, 0, format, type, new Uint8Array([50,50,50,255]));
		
		this.unbind();
		// Asynchronously load an image
		var img = new Image();
		img.src = src;
		img.gl = gl;
		img.texture = this.texture;
		img.to_load = lun.TEXTURES_TO_LOAD;
		img.addEventListener('load', function(e) {
			var gl = e.currentTarget.gl;
			var to_load = e.currentTarget.to_load;
			gl.bindTexture(gl.TEXTURE_2D, e.currentTarget.texture);
			gl.texImage2D(gl.TEXTURE_2D, 0, internal_format, format, type, img);
			gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_WRAP_S, wrap_param);
			gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_WRAP_T, wrap_param);
			gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_MIN_FILTER, filter_param);
			gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_MAG_FILTER, filter_param);
			gl.generateMipmap(gl.TEXTURE_2D);
			if (lun.DEBUG) {console.log(src + " --- OK")}
			to_load[0]--;
		});
	}
	setParameters(wrap_s, wrap_t, min_filter, mag_filter) {
		this.bind();
		gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_WRAP_S, wrap_s);
		gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_WRAP_T, wrap_t);
		gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_MIN_FILTER, min_filter);
		gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_MAG_FILTER, mag_filter);
		this.unbind();
	}
	create(w, h, internal_format, format, type, filter_param, wrap_param, is_mipmap) {
		w = w || 256;
		h = h || 256;
		this.width = w;
		this.height = h;
		internal_format = internal_format || gl.RGBA;
		format = format || gl.RGBA;
		type = type || gl.FLOAT;
		filter_param = filter_param || gl.NEAREST;
		wrap_param = wrap_param || gl.CLAMP_TO_EDGE;
		this.internal_format = internal_format;
		this.format = format;
		this.type = type;
		this.texture = gl.createTexture();
		this.bind();
		//console.log([w, h, internal_format, format, type, filter_param, wrap_param]);
		gl.texImage2D(gl.TEXTURE_2D, 0, internal_format, w, h, 0, format, type, null);
		gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_MIN_FILTER, filter_param);
		gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_MAG_FILTER, filter_param);
		gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_WRAP_S, wrap_param);
		gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_WRAP_T, wrap_param);
		if(is_mipmap) {
			gl.generateMipmap(gl.TEXTURE_2D);
		}
		this.unbind();
	}
	resize(w, h) {
		if (this.width != w || this.height != h)
		{
			this.width = w;
			this.height = h;
			this.bind();
			gl.texImage2D(gl.TEXTURE_2D, 0, this.internal_format, w, h, 0, this.format, this.type, null);
			this.unbind();
		}
	}
	bind() {
		gl.bindTexture(gl.TEXTURE_2D, this.texture);
	}
	unbind() {
		gl.bindTexture(gl.TEXTURE_2D, null);
	}
	linkAndBind(shader, uniform_name, tex_id) {
		gl.activeTexture(gl.TEXTURE0 + tex_id);
		this.bind();
		gl.uniform1i(shader.loc(uniform_name), tex_id);
		/*gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_MIN_FILTER, gl.NEAREST);
		gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_WRAP_S, gl.MIRRORED_REPEAT);
		gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_WRAP_T, gl.MIRRORED_REPEAT);*/
	}
	id() {
		return this.texture;
	}
}

class TextureCubeMap {
	constructor() {
		this.texture = null;
	}
	load(size, files) {
		this.texture = gl.createTexture();
		gl.bindTexture(gl.TEXTURE_CUBE_MAP, this.texture);
		[
			{ target: gl.TEXTURE_CUBE_MAP_POSITIVE_X, url: files[0], },
			{ target: gl.TEXTURE_CUBE_MAP_NEGATIVE_X, url: files[1], },
			{ target: gl.TEXTURE_CUBE_MAP_POSITIVE_Y, url: files[2], },
			{ target: gl.TEXTURE_CUBE_MAP_NEGATIVE_Y, url: files[3], },
			{ target: gl.TEXTURE_CUBE_MAP_NEGATIVE_Z, url: files[4], }, // Z is reverse in webgl
			{ target: gl.TEXTURE_CUBE_MAP_POSITIVE_Z, url: files[5], }, //
		].forEach((f) => {
			lun.TEXTURES_TO_LOAD[0]++;
			const {target, url} = f;
			// setup each face so it's immediately renderable
			// we also fill texture (with [255,255,255,255]) to prevent firefox warnings (but we lose a bit of time)			
			//var l=[],i=0,n=size*size*4;for(i;i<n;i++){l[i]=255} 
			gl.texImage2D(target, 0, gl.RGBA, size, size, 0, gl.RGBA, gl.UNSIGNED_BYTE, new Uint8Array(size*size*4));
			//gl.texImage2D(target, 0, gl.RGBA, size, size, 0, gl.RGBA, gl.UNSIGNED_BYTE, null);

			// Asynchronously load an image
			const img = new Image();
			img.src = url;
			img.gl = gl;
			img.texture = this.texture;
			img.to_load = lun.TEXTURES_TO_LOAD;
			img.addEventListener('load', function(e) {
				var gl = e.currentTarget.gl;
				var to_load = e.currentTarget.to_load;
				gl.bindTexture(gl.TEXTURE_CUBE_MAP, e.currentTarget.texture);
				gl.texImage2D(target, 0, gl.RGBA, gl.RGBA, gl.UNSIGNED_BYTE, img);
				/*gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_WRAP_S, gl.CLAMP_TO_EDGE);
				gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_WRAP_T, gl.CLAMP_TO_EDGE);
				gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_MIN_FILTER, gl.LINEAR);
				gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_MAG_FILTER, gl.LINEAR);*/
				//gl.generateMipmap(gl.TEXTURE_CUBE_MAP);
				to_load[0]--;
				if (lun.DEBUG) {console.log(url + " --- OK")}
			});
		});
		gl.generateMipmap(gl.TEXTURE_CUBE_MAP);
		gl.texParameteri(gl.TEXTURE_CUBE_MAP, gl.TEXTURE_MIN_FILTER, gl.LINEAR);
	}
	bind() {
		gl.bindTexture(gl.TEXTURE_CUBE_MAP, this.texture);
	}
	unbind() {
		gl.bindTexture(gl.TEXTURE_CUBE_MAP, null);
	}
	linkAndBind(shader, uniform_name, tex_id) {
		gl.activeTexture(gl.TEXTURE0 + tex_id);
		this.bind();
		gl.uniform1i(shader.loc(uniform_name), tex_id);
		/*gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_MIN_FILTER, gl.NEAREST);
		gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_WRAP_S, gl.MIRRORED_REPEAT);
		gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_WRAP_T, gl.MIRRORED_REPEAT);*/
	}
	id() {
		return this.texture;
	}
}

class FBuffer {
	constructor() {
		this.FBO = gl.createFramebuffer();
		this.texture = new Texture2D();
		this.depth_texture = new Texture2D();
	}
	init(w, h, internal_format, format, type, filter_param, wrap_param, is_mipmap) {
		w = w || 256;
		h = h || 256;
		internal_format = internal_format || gl.RGBA;
		format = format || gl.RGBA;
		type = type || gl.UNSIGNED_BYTE;
		filter_param = filter_param || gl.NEAREST;
		wrap_param = wrap_param || gl.CLAMP_TO_EDGE;
		this.texture.create(w, h, internal_format, format, type, filter_param, wrap_param, is_mipmap);
		this.depth_texture.create(w, h, gl.DEPTH_COMPONENT16, gl.DEPTH_COMPONENT, gl.UNSIGNED_INT, filter_param, wrap_param, is_mipmap);
		this.bind();
		gl.framebufferTexture2D(gl.FRAMEBUFFER, gl.COLOR_ATTACHMENT0, gl.TEXTURE_2D, this.texture.id(), 0);
		gl.framebufferTexture2D(gl.FRAMEBUFFER, gl.DEPTH_ATTACHMENT, gl.TEXTURE_2D, this.depth_texture.id(), 0);
		//gl.drawBuffer(gl.COLOR_ATTACHMENT0);
		//gl.renderbufferStorage(gl.RENDERBUFFER, gl.DEPTH24_STENCIL8, w, h);
		//gl.framebufferRenderbuffer(gl.FRAMEBUFFER, gl.DEPTH_STENCIL_ATTACHMENT, gl.RENDERBUFFER, RBO);
		this.unbind();
	}
	bind() {
		gl.bindFramebuffer(gl.FRAMEBUFFER, this.FBO);
		//gl.bindRenderbuffer(gl.RENDERBUFFER, RBO);
	}
	unbind() {
		gl.bindFramebuffer(gl.FRAMEBUFFER, null);
		//gl.bindRenderbuffer(gl.RENDERBUFFER, null);
	}
	linkAndBindTexture(shader, uniform_name, active_texture_id) {
		this.texture.linkAndBind(shader, uniform_name, active_texture_id);
	}
	resize(w, h) {
		this.texture.resize(w, h);
		this.depth_texture.resize(w, h);
		//gl.bindRenderbuffer(gl.RENDERBUFFER, 0);
		//gl.deleteRenderbuffers(RBO);
		//gl.genRenderbuffers(RBO);
		//gl.bindRenderbuffer(gl.RENDERBUFFER, RBO);
		//gl.renderbufferStorage(gl.RENDERBUFFER, gl.DEPTH24_STENCIL8, w, h);
		//gl.bindFramebuffer(gl.FRAMEBUFFER, this.id);
		//gl.framebufferRenderbuffer(gl.FRAMEBUFFER, gl.DEPTH_STENCIL_ATTACHMENT, gl.RENDERBUFFER, RBO);
	}
	id() {
		return this.FBO;
	}
}

class DBuffer {
	constructor() {
		this.FBO = gl.createFramebuffer();
		this.depth_texture = new Texture2D();
	}
	init(w, h, filter_param, wrap_param, is_mipmap) {
		w = w || 256;
		h = h || 256;
		filter_param = filter_param || gl.NEAREST;
		wrap_param = wrap_param || gl.CLAMP_TO_EDGE;
		this.depth_texture.create(w, h, gl.DEPTH_COMPONENT16, gl.DEPTH_COMPONENT, gl.UNSIGNED_INT, filter_param, wrap_param, is_mipmap);
		this.bind();
		gl.framebufferTexture2D(gl.FRAMEBUFFER, gl.DEPTH_ATTACHMENT, gl.TEXTURE_2D, this.depth_texture.id(), 0);
		//gl.drawBuffer(gl.COLOR_ATTACHMENT0);
		//gl.renderbufferStorage(gl.RENDERBUFFER, gl.DEPTH24_STENCIL8, w, h);
		//gl.framebufferRenderbuffer(gl.FRAMEBUFFER, gl.DEPTH_STENCIL_ATTACHMENT, gl.RENDERBUFFER, RBO);
		this.unbind();
	}
	bind() {
		gl.bindFramebuffer(gl.FRAMEBUFFER, this.FBO);
		//gl.bindRenderbuffer(gl.RENDERBUFFER, RBO);
	}
	unbind() {
		gl.bindFramebuffer(gl.FRAMEBUFFER, null);
		//gl.bindRenderbuffer(gl.RENDERBUFFER, null);
	}
	resize(w, h) {
		this.depth_texture.resize(w, h);
		//gl.bindRenderbuffer(gl.RENDERBUFFER, 0);
		//gl.deleteRenderbuffers(RBO);
		//gl.genRenderbuffers(RBO);
		//gl.bindRenderbuffer(gl.RENDERBUFFER, RBO);
		//gl.renderbufferStorage(gl.RENDERBUFFER, gl.DEPTH24_STENCIL8, w, h);
		//gl.bindFramebuffer(gl.FRAMEBUFFER, this.id);
		//gl.framebufferRenderbuffer(gl.FRAMEBUFFER, gl.DEPTH_STENCIL_ATTACHMENT, gl.RENDERBUFFER, RBO);
	}
	id() {
		return this.FBO;
	}
}

class GBuffer {
	constructor() {
		this.FBO = gl.createFramebuffer();
		this.position = new Texture2D();
		this.normal = new Texture2D();
		this.albedo = new Texture2D();
		this.depth_texture = new Texture2D();
	}
	init(w, h, internal_format, format, type, filter_param, wrap_param) {
		w = w || 256;
		h = h || 256;
		internal_format = internal_format || gl.RGBA;
		format = format || gl.RGBA;
		type = type || gl.UNSIGNED_BYTE;
		filter_param = filter_param || gl.NEAREST;
		wrap_param = wrap_param || gl.CLAMP_TO_EDGE;
		this.position.create(w, h, internal_format, format, type, filter_param, wrap_param);
		this.normal.create(w, h, internal_format, format, type, filter_param, wrap_param);
		this.albedo.create(w, h, internal_format, format, type, filter_param, wrap_param);
		this.depth_texture.create(w, h, gl.DEPTH_COMPONENT16, gl.DEPTH_COMPONENT, gl.UNSIGNED_INT, filter_param, wrap_param);
		this.bind();
		gl.framebufferTexture2D(gl.FRAMEBUFFER, gl.COLOR_ATTACHMENT0, gl.TEXTURE_2D, this.position.id(), 0);
		gl.framebufferTexture2D(gl.FRAMEBUFFER, gl.COLOR_ATTACHMENT1, gl.TEXTURE_2D, this.normal.id(), 0);
		gl.framebufferTexture2D(gl.FRAMEBUFFER, gl.COLOR_ATTACHMENT2, gl.TEXTURE_2D, this.albedo.id(), 0);
		gl.framebufferTexture2D(gl.FRAMEBUFFER, gl.DEPTH_ATTACHMENT, gl.TEXTURE_2D, this.depth_texture.id(), 0);
		gl.drawBuffers([gl.COLOR_ATTACHMENT0, gl.COLOR_ATTACHMENT1, gl.COLOR_ATTACHMENT2]);
		//gl.drawBuffer(gl.COLOR_ATTACHMENT0);
		//gl.renderbufferStorage(gl.RENDERBUFFER, gl.DEPTH24_STENCIL8, w, h);
		//gl.framebufferRenderbuffer(gl.FRAMEBUFFER, gl.DEPTH_STENCIL_ATTACHMENT, gl.RENDERBUFFER, RBO);
		this.unbind();
	}
	bind() {
		gl.bindFramebuffer(gl.FRAMEBUFFER, this.FBO);
		//gl.bindRenderbuffer(gl.RENDERBUFFER, RBO);
	}
	unbind() {
		gl.bindFramebuffer(gl.FRAMEBUFFER, null);
		//gl.bindRenderbuffer(gl.RENDERBUFFER, null);
	}
	resize(w, h) {
		this.position.resize(w, h);
		this.normal.resize(w, h);
		this.albedo.resize(w, h);
		this.depth_texture.resize(w, h);
		//gl.bindRenderbuffer(gl.RENDERBUFFER, 0);
		//gl.deleteRenderbuffers(RBO);
		//gl.genRenderbuffers(RBO);
		//gl.bindRenderbuffer(gl.RENDERBUFFER, RBO);
		//gl.renderbufferStorage(gl.RENDERBUFFER, gl.DEPTH24_STENCIL8, w, h);
		//gl.bindFramebuffer(gl.FRAMEBUFFER, this.id);
		//gl.framebufferRenderbuffer(gl.FRAMEBUFFER, gl.DEPTH_STENCIL_ATTACHMENT, gl.RENDERBUFFER, RBO);
	}
	id() {
		return this.FBO;
	}
}

const lun = {
	start()
	{
		var max_textures = lun.TEXTURES_TO_LOAD[0];
		var max_files = lun.FILES_TO_LOAD[0];
		var max_all = max_textures + max_files;

		const loading_bar = document.querySelector("#bar");
		const loading_img = document.querySelector("#loading");

		if (max_all > 0)
		{
			if (lun.DEBUG) { console.log("Files to load : " + (lun.TEXTURES_TO_LOAD[0] + lun.FILES_TO_LOAD[0])) }
			loading_img.style.opacity = 1;
			loading_bar.style.opacity = 1;
		}
		else
		{
			loading_img.style.opacity = 0;
			loading_bar.style.opacity = 0;
		}
		document.querySelector(".gui").style.opacity = 0;

		function loading() {
			if(lun.TEXTURES_TO_LOAD[0] + lun.FILES_TO_LOAD[0] > 0)
			{
				//console.log(lun.TEXTURES_TO_LOAD[0] + lun.FILES_TO_LOAD[0]);
				var percent = Math.floor((max_all - lun.TEXTURES_TO_LOAD[0] - lun.FILES_TO_LOAD[0]) / max_all * 100);
				loading_bar.children[0].style.width = percent + "%";
				requestAnimationFrame(loading);
			}
			else
			{
				loading_bar.children[0].style.width = "100%";
				loading_img.style.opacity = 0;
				loading_bar.style.opacity = 0;
				setTimeout(function() { 
					loading_img.style.display = "none";
					loading_bar.style.display = "none";
				}, 300);
				document.querySelector(".gui").style.opacity = 1;
				requestAnimationFrame(main);
			}
		}

		function main() {
			init();
			draw();
		}

		requestAnimationFrame(loading);
	},
	update()
	{
		// Update fps and frame_time
		var t = Date.now();
		lun.frame_time = (t - lun.timestamp) / 1000.0;
		if (lun.frame_time > 1) { lun.frame_time = 1; }
		lun.fps = parseInt(1.0 / lun.frame_time);
		lun.timestamp = t;

		// Resize width and height to main viewport
		lun.width = viewport.clientWidth;
		lun.height = viewport.clientHeight;
		if(viewport.width !== lun.width || viewport.height !== lun.height) {
			viewport.width = lun.width;
			viewport.height = lun.height;
		}
	},
	width: 1920,
	height: 1080,
	timestamp: Date.now(),
	fps: 0,
	frame_time: 0,
	TEXTURES_TO_LOAD: [0],
	FILES_TO_LOAD: [0],
	DEBUG: false,
};
