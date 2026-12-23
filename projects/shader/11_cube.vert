#version 300 es
precision highp float;

layout(location = 0) in vec3 a_pos;
layout(location = 1) in vec2 a_texcoord;

out vec2 v_texcoord;

uniform mat4 u_model;
uniform mat4 u_view;
uniform mat4 u_proj;

void main() {
	v_texcoord = a_texcoord;
	//vec3 pos = vec3(a_pos.x, a_pos.y, a_pos.z + (texture(u_sampler, a_texcoord).r/3/2));
	gl_Position = u_proj * u_view * u_model * vec4(a_pos, 1.0);
}

