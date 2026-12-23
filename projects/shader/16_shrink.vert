#version 300 es

layout(location = 0) in vec3 a_pos;
layout(location = 1) in vec3 a_normal;
layout(location = 2) in vec3 a_centers;

uniform mat4 u_model;
uniform mat4 u_view;
uniform mat4 u_proj;
uniform float u_shrink;

//out vec3 normal;
//out float v_id;

out vec3 v_normal;
//out vec3 v_pos;

void main() {
	float v_id = float(gl_VertexID);
	float shrink = max(sin((u_shrink + v_id) / 32.0), 0.0);
	gl_Position = u_proj * u_view * u_model * vec4(mix(a_pos, a_centers, shrink), 1.0);
	v_normal = a_normal;
}