#version 300 es
precision highp float;

in vec2 v_texcoord;

uniform sampler2D u_sampler;
uniform vec3 u_light_intensity;

out vec4 o_frag;

void main() {
	o_frag = texture(u_sampler, v_texcoord) * vec4(u_light_intensity, 1.0);
}
