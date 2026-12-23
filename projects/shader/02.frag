#version 300 es
precision highp float;

uniform vec3 u_color;

out vec4 o_frag;

void main() {
	o_frag = vec4(u_color, 1.f);
}