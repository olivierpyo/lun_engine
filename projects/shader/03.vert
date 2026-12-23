#version 300 es

layout(location = 0) in vec3 a_pos;
layout(location = 1) in vec3 a_color;

uniform mat4 u_world;
uniform mat4 u_view;
uniform mat4 u_proj;
uniform mat4 u_rot;

out vec3 v_pos;
out vec3 v_color;

void main() {
	v_pos = a_pos;
	v_color = a_color * vec3(1.5);
	gl_Position = u_proj * u_view * u_world * u_rot * vec4(a_pos, 1.0);
}