#version 300 es
precision highp float;

layout(location = 0) in vec3 a_pos;
layout(location = 1) in vec3 a_normal;
layout(location = 2) in vec2 a_texcoord;

uniform mat4 u_world;
uniform mat4 u_view;
uniform mat4 u_proj;

out float z_pos;

void main()
{
	gl_Position = u_proj * u_view * u_world * vec4(a_pos, 1.0);
	//z_pos = gl_Position.z / gl_Position.w * 2.0;
	z_pos = gl_Position.w / 10.0;
}