#version 300 es

layout(location = 0) in vec3 a_pos;
layout(location = 1) in vec3 a_normal;
layout(location = 2) in vec3 a_center;

uniform mat4 u_model;
uniform mat4 u_view;
uniform mat4 u_proj;
uniform mat3 u_normal_matrix;

out vec3 v_pos;
out vec3 v_normal;

void main()
{
	vec4 view_pos = u_view * u_model * vec4(a_center + 0.04 * a_pos, 1.0); // the position is moved according to a center point and we apply a rescale
	v_pos = view_pos.xyz; // in View space
	v_normal = u_normal_matrix * (a_center + 0.03 * a_normal); // in View space
	//v_pos = vec3(u_model * vec4(a_center + 0.04 * a_pos, 1.0));

	gl_Position = u_proj * view_pos;
}