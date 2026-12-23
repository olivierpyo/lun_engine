#version 300 es
precision highp float;

uniform float u_opacity;

out vec4 o_frag;

void main()
{
	o_frag = vec4(vec3(1.0), u_opacity);
}