#version 300 es
precision highp float;

in vec2 v_texcoord;

out vec4 o_frag;

uniform sampler2D u_sampler_grass;

void main() {
	o_frag = texture(u_sampler_grass, v_texcoord);
}