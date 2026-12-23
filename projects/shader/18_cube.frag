#version 300 es
precision highp float;

uniform vec3 u_camera;

in vec3 v_pos;

out vec4 frag_out;

void main()
{
	frag_out = vec4(vec3(length(u_camera - v_pos) / 2.0), 1.0);
}