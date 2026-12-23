#version 300 es

layout(location = 0) in vec3 a_position;
layout(location = 1) in vec2 a_texcoord;

uniform mat4 u_model;
uniform mat4 u_view;
uniform mat4 u_proj;
uniform float u_width;
uniform float u_height;
uniform float u_time;

out vec2 v_texcoord;
out float v_exposure;

float rand(float x, float y)
{
	return fract(sin(dot(vec2(x, y), vec2(12.9898, 78.233))) * 43758.5453);
}

void main()
{
	v_texcoord = a_texcoord;

	v_exposure = rand(u_time, u_time * 0.2) * 0.3 + 1.5;

	vec4 sun_pos = u_proj * u_view * u_model * vec4(0.0, 0.0, 0.0, 1.0);
	vec2 sun = sun_pos.xy / sun_pos.z;

	// size is based on a vertical FHD (1080)
	float size = 50000.0 / 1080.0 * u_height / sun_pos.z;
	gl_Position = vec4(
		(a_position.x / u_width * size) + sun.x,
		(a_position.y / u_height * size) + sun.y,
		0.0,
		1.0
	);	

	if(sun_pos.z < 0.0) {
		v_exposure = 0.0;
	}
}