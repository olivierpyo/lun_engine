#version 300 es

layout(location = 0) in vec3 a_pos;
layout(location = 1) in vec3 a_normal;

uniform mat4 u_world;
uniform mat4 u_view;
uniform mat4 u_proj;
uniform float u_x;
uniform float u_y;

out vec3 v_pos;
out vec3 v_normal;

void main() {
	vec4 pos = u_world * vec4(a_pos, 1.0);
	pos.x += u_x;
	pos.y += u_y;
	vec4 normal = u_world * vec4(a_normal, 1.0);

	v_pos = pos.xyz;
	v_normal = normal.xyz;

	gl_Position = u_proj * u_view * pos;
	//gl_Position.x += u_x;
}