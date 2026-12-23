#version 300 es
precision highp float;

in vec2 v_texcoord;

out vec4 o_frag;

uniform sampler2D u_sampler_tree;

void main() {
	o_frag = texture(u_sampler_tree, v_texcoord);
	if(o_frag.w < 0.001) { discard; }
}