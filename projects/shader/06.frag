#version 300 es
precision highp float;

uniform vec3 u_Ka;
uniform vec3 u_Kd;
//uniform vec3 u_Ks;
//uniform float u_Ns;

out vec4 o_frag;

void main() {
	//o_frag = vec4(1.f, 0.5, 0.f, 1.f);
	o_frag = vec4(u_Kd, 1.0);
}