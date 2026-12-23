#version 300 es
precision highp float;

uniform samplerCube u_cubemap;

in vec3 v_pos;
out vec4 o_frag;

void main()
{
	o_frag = texture(u_cubemap, v_pos);
}
