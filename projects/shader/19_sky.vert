#version 300 es

layout(location = 0) in vec3 a_pos;

uniform mat4 u_view;
uniform mat4 u_proj;

out vec3 v_pos;

void main()
{
	v_pos = a_pos;
	gl_Position = u_proj * u_view * vec4(a_pos, 1.0);
	gl_Position.z = gl_Position.w;
}
