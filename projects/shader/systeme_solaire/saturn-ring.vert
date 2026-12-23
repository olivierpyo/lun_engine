#version 300 es
precision highp float;

layout(location = 0) in vec3 a_position;
layout(location = 1) in vec2 a_texcoord;

uniform mat4 u_world;
uniform mat4 u_view;
uniform mat4 u_proj;

out vec2 v_texcoord;

// MAIN PROGRAM
void main()
{
	v_texcoord = a_texcoord;
	gl_Position = u_proj * u_view * u_world * vec4(a_position, 1.0);
}