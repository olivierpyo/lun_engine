#version 300 es

// INPUT
layout(location = 1) in vec3 position_in;

// OUTPUT
out vec3 v_pos; // position in view space

uniform mat4 uViewMatrix;
uniform mat4 uProjectionMatrix;

// MAIN PROGRAM
void main()
{
	vec4 viewPos = uViewMatrix * vec4(position_in, 1.0);
	v_pos = position_in;
	
	gl_Position = uProjectionMatrix * viewPos;
	gl_Position.z = gl_Position.w;
}