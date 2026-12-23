#version 300 es
precision highp float;

// INPUT
layout(location = 0) in vec3 a_position;

// UNIFORM
uniform mat4 u_world;
uniform mat4 u_view;
uniform mat4 u_proj;

// MAIN PROGRAM
void main()
{
	gl_Position = u_proj * u_view * u_world * vec4(a_position, 1.0);
}