#version 300 es
precision highp float;

layout(location = 0) in vec3 a_pos;
layout(location = 1) in vec2 a_pos_2d;

out vec2 v_pos_2d;

uniform sampler2D u_sampler;
uniform mat4 u_model;
uniform mat4 u_view;
uniform mat4 u_proj;
uniform float u_height_multiplier;

void main() {
	v_pos_2d = a_pos_2d;
	vec3 pos = a_pos;
	pos.y += texture(u_sampler, a_pos_2d).r / 3.0 / 2.0 * u_height_multiplier;
	gl_Position = u_proj * u_view * u_model * vec4(pos, 1.0);
}

