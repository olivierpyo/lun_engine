#version 300 es

layout(location = 0) in vec3 a_pos;
layout(location = 1) in vec3 a_normal;
layout(location = 2) in vec2 a_texcoord;
layout(location = 3) in vec3 a_tangent;
layout(location = 4) in vec3 a_bitangent;
uniform mat4 u_world;
uniform mat4 u_view;
uniform mat4 u_proj;
uniform mat4 u_rotation;
uniform bool u_displace;
uniform int u_choice_tbn;
uniform bool u_show_tbn;
uniform float u_tbn_length;

out vec3 v_normal;
out vec2 v_texcoord;

void main() {	
	v_normal = vec3(u_rotation * vec4(a_tangent, 1.0));
	if(u_choice_tbn == 2) {
		v_normal = vec3(u_rotation * vec4(a_bitangent, 1.0));
	}
	else if(u_choice_tbn == 3) {
		v_normal = vec3(u_rotation * vec4(a_normal, 1.0));
	}
	v_texcoord = a_texcoord;
	vec3 pos = a_pos;
	if(u_displace) {
		pos += a_normal * 0.002;
	}
	if(u_show_tbn) {
		if(u_choice_tbn == 1) {
			pos += a_tangent * 0.25 * u_tbn_length;
		}
		else if(u_choice_tbn == 2) {
			pos += a_bitangent * 0.25 * u_tbn_length;
		}
		else if(u_choice_tbn == 3) {
			pos += a_normal * 0.25 * u_tbn_length;
		}
	}
	gl_Position = u_proj * u_view * u_world * u_rotation * vec4(pos, 1.0);
}