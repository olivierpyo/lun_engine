#version 300 es

layout(location = 0) in vec3 a_pos;
layout(location = 1) in vec3 a_normal;
uniform mat4 u_world;
uniform mat4 u_view;
uniform mat4 u_proj;
uniform float u_offset;

void main() {
	gl_PointSize = 1.0;
	gl_Position = u_proj * u_view * u_world * vec4(a_normal * u_offset + a_pos, 1.0);
}