#version 300 es
precision highp float;

layout(location = 0) in vec3 a_pos;
layout(location = 1) in vec3 a_normal;
layout(location = 2) in vec2 a_texcoord;
layout(location = 3) in vec3 a_tangent;
layout(location = 4) in vec3 a_bitangent;

uniform mat4 u_model;
uniform mat4 u_view;
uniform mat4 u_proj;
uniform mat4 u_shadow_matrix;

out vec3 v_pos;
//out vec3 v_normal;
out vec2 v_texcoord;
out vec4 v_shadow_pos;
out mat3 v_TBN;

void main() {
	v_pos = vec3(u_model * vec4(a_pos, 1.0));
	//v_normal = a_normal;
	v_texcoord = a_texcoord;
	v_shadow_pos = u_shadow_matrix * vec4(v_pos, 1.0);
	v_TBN = mat3(a_tangent, a_bitangent, a_normal);

	gl_Position = u_proj * u_view * u_model * vec4(a_pos, 1);
}