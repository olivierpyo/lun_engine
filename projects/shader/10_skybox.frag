#version 300 es
precision highp float;
#define M_PI 3.14159265358979

in vec3 v_pos;

uniform samplerCube u_cubemap;

out vec4 o_frag;

void main() {
	//o_frag = vec4(0.f, 128.f, 255.f, 1.f);
	o_frag = texture(u_cubemap, v_pos);
}