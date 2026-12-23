#version 300 es

layout(location = 0) in vec3 a_position;
layout(location = 1) in vec2 a_texcoord;

uniform mat4 u_model;
uniform mat4 u_view;
uniform mat4 u_proj;
uniform float u_width;
uniform float u_height;
uniform float u_planet_size;
uniform float u_multiplier;

out vec2 v_texcoord;
out float v_z;

void main()
{
	v_texcoord = a_texcoord;

	vec4 planet_pos = u_proj * u_view * u_model * vec4(0.0, 0.0, 0.0, 1.0);
	vec2 planet = planet_pos.xy / planet_pos.z;

	// size is based on a vertical FHD (1080)
	//float size = 800.0 / 1080.0 * u_height; // let's simplify :
	//float size = u_height;
	float size = 220000.0 / planet_pos.z * u_planet_size;
	//size = 500.0;
	gl_Position = vec4(
		(a_position.x / u_width * size) + planet.x,
		(a_position.y / u_height * size) + planet.y,
		0.0,
		1.0
	);

	v_z = planet_pos.z;
}