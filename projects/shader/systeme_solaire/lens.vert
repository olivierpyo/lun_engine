#version 300 es
precision highp float;

layout(location = 0) in vec3 a_position;
layout(location = 1) in vec2 a_texcoord;

uniform mat4 u_world;
uniform mat4 u_view;
uniform mat4 u_proj;
uniform float u_width;
uniform float u_height;
uniform int u_id;
uniform float u_sun_visibility;

out vec2 v_texcoord;
out float v_intensity;

void main()
{
	v_texcoord = a_texcoord;
	vec4 sun_pos = u_proj * u_view * u_world * vec4(0.0, 0.0, 0.0, 1.0);
	//vec2 sun = vec2(sun_pos.x / 120.0, sun_pos.y / 150.0);
	vec2 sun = sun_pos.xy / sun_pos.z;
	if( u_id == 1 ) { sun *= 0.8; }
	if( u_id == 2 ) { sun *= 0.7; }
	if( u_id == 3 ) { sun *= 0.5; }
	if( u_id == 4 ) { sun *= 0.4; }
	if( u_id == 5 ) { sun *= 0.3; }
	if( u_id == 6 ) { sun *= -0.3; }
	if( u_id == 7 ) { sun *= -0.4; }
	if( u_id == 8 ) { sun *= -0.5; }
	if( u_id == 9 ) { sun *= -0.6; }
	if( u_id == 10 ) { sun *= -0.7; }

	// size is based on a vertical FHD (1080)
	//float size = 800.0 / 1080.0 * u_height; // let's simplify :
	float size = u_height;
	
	gl_Position = vec4(
		(a_position.x / u_width * size) + sun.x,
		(a_position.y / u_height * size) + sun.y,
		0.0,
		1.0
	);
	v_intensity = max(0.0, (1.0 - abs(sun.x)*3.0));
	if( u_id == 0 ) {
		v_intensity = 1.0;
	}
	if(sun_pos.z < 0.0) {
		v_intensity = 0.0;
	}

	v_intensity *= u_sun_visibility;
}