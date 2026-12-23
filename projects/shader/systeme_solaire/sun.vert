#version 300 es
precision highp float;

layout(location = 0) in vec3 a_position;
layout(location = 1) in vec3 a_normal;
layout(location = 2) in vec2 a_texcoord;

uniform mat4 u_world;
uniform mat4 u_proj_view;
uniform float u_time;

out vec3 v_normal;
out vec2 v_texcoord;
out float v_exposure;

float rand(float x, float y)
{
	return fract(sin(dot(vec2(x, y), vec2(12.9898, 78.233))) * 43758.5453);
}

void main()
{
	v_exposure = rand(u_time, u_time * 0.2)*0.3 + 1.0;
	v_normal = a_normal;
	v_texcoord = a_texcoord * vec2(2.0, 1.0);
	gl_Position = u_proj_view * u_world * vec4(a_position, 1.0);
}