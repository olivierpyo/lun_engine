#version 300 es

layout(location = 0) in vec3 a_pos;
layout(location = 1) in vec3 a_offset;
layout(location = 2) in vec2 a_texcoord;

uniform mat4 u_model;
uniform mat4 u_view;
uniform mat4 u_proj;
uniform float u_size;

out vec2 v_texcoord;

void main() {
	v_texcoord = a_texcoord;
	vec3 view_pos = vec3(u_view * u_model * vec4(a_pos, 1.0));
	vec3 offset = a_offset * u_size;
	gl_Position = u_proj * vec4(offset + view_pos, 1.0);
}