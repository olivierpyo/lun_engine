#version 300 es

layout(location = 0) in vec3 a_pos;
layout(location = 1) in vec3 a_normal;

out vec3 v_pos; // position in view space
out vec3 v_normal; // normal in view space

uniform mat4 u_world;
uniform mat4 u_view;
uniform mat4 u_proj;
uniform mat3 u_normal_matrix;

void main() {
	// get the normal in view space
	v_normal = u_normal_matrix * a_normal;

	// get the position in view space
	vec4 view_pos = u_view * u_world * vec4(a_pos, 1.0);
	v_pos = view_pos.xyz;
	
	// - write position with matrix transformations into screen space
	gl_Position = u_proj * view_pos;

	//v_pos = a_pos;
	//v_normal = a_normal;
}