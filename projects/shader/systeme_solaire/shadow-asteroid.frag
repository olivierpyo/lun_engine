#version 300 es
precision highp float;

in float z_pos;

out vec4 o_frag;

void main()
{
	if(z_pos > 8.0) { discard; }
	o_frag = vec4(1.0, z_pos / 5.0, 0.0, 1.0);
}