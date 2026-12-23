#version 300 es
precision highp float;
#define TWO_PI 6.28318530718

// INPUT
layout(location = 0) in vec3 a_position;
layout(location = 1) in vec3 a_normal;
layout(location = 2) in vec2 a_texcoord;
layout(location = 3) in vec3 a_misplacement;

// UNIFORM
uniform mat4 u_world;
uniform mat4 u_view;
uniform mat4 u_proj;
uniform float u_asteroid_spacement;
uniform float u_asteriod_size_multiplier;
uniform float u_time;
uniform float u_NB_ASTEROIDS;

//out vec3 v_position;
//out vec3 v_normal;
//out vec2 v_texcoord;
out float z_pos;

float rand(float x, float y)
{
	return fract(sin(dot(vec2(x, y), vec2(12.9898, 78.233))) * 43758.5453);
}

mat4 yRotation(float rad)
{
	float c = cos(rad), s = sin(rad);
	return mat4(
		c, 0,-s, 0,
		0, 1, 0, 0,
		s, 0, c, 0,
		0, 0, 0, 1
	);
}

mat4 zRotation(float rad)
{
	float c = cos(rad), s = sin(rad);
	return mat4(
		c,  s, 0, 0,
		-s, c, 0, 0,
		0,  0, 1, 0,
		0,  0, 0, 1
	);
}

void main()
{
	float ID = float(gl_InstanceID);
	float rand_val = rand(ID * 4.0, ID + 4.0);
	mat4 zsideral = zRotation(ID);
	mat4 sideral = yRotation(u_time * (rand_val - 0.5) * 4.0);
	mat4 rotation = sideral * zsideral;
	float size = (rand_val + 0.2) * u_asteriod_size_multiplier * 0.02;
	mat4 revolution = yRotation(ID * TWO_PI / u_NB_ASTEROIDS);

	vec4 world_pos = u_world * rotation * vec4(a_position * size, 1.0);
	world_pos.xyz += (a_misplacement * u_asteroid_spacement);
	world_pos = revolution * world_pos;

	//v_position = world_pos.xyz;
	//v_normal = vec3(u_nWorld * rotation * vec4(a_normal, 1.0));
	//v_normal = vec3(revolution * rotation * vec4(a_normal, 1.0));
	//v_texcoord = a_texcoord;

	gl_Position = u_proj * u_view * world_pos;
	z_pos = gl_Position.w / 10.0;
}