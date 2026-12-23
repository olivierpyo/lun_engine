#version 300 es

layout(location = 0) in vec3 a_radian;

uniform mat4 u_view;
uniform mat4 u_proj;
uniform float u_range;
uniform float u_revolution;

void main()
{
	float range = u_range / 2.0;
	float radian = a_radian.x + u_revolution;
	gl_Position = u_proj * u_view * vec4(
		cos(radian) * range,
		0.0,
		-sin(radian) * range,
		1.0
	);
}
