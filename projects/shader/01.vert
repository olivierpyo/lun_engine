#version 300 es

layout(location = 0) in vec3 a_pos;
uniform mat4 u_world;

out vec2 v_pos;

void main()
{
	v_pos = vec2(a_pos);
	gl_Position = vec4(u_world * vec4(a_pos, 1.0));
}