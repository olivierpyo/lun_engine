#version 300 es
precision highp float;

uniform samplerCube uCubemap;

in vec3 v_pos;

out vec4 o_frag;

void main()
{
	o_frag = texture(uCubemap, v_pos);
}