#version 300 es
precision highp float;

uniform vec3 u_color;

in vec2 v_pos;

out vec4 o_frag;

void main()
{
	o_frag = vec4(mix(vec3(v_pos, 0.f), u_color, 0.5), 1.f);
}