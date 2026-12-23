#version 300 es

layout(location = 0) in vec3 a_pos;

uniform mat4 u_world;
uniform mat4 u_view;
uniform mat4 u_proj;

void main() {
	gl_Position = u_proj * u_view * u_world * vec4(a_pos, 1.0);
}