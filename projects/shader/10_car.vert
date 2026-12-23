#version 300 es

// INPUT
layout(location = 0) in vec3 position_in;
layout(location = 1) in vec3 normales_in;

// OUTPUT
out vec3 v_pos;
out vec3 v_norm;
out vec3 w_pos;
out vec3 w_norm;

// UNIFORM
uniform mat4 uModelMatrix;
uniform mat4 uViewMatrix;
uniform mat4 uProjectionMatrix;
uniform mat3 uMVnormalMatrix;
uniform mat3 uMnormalMatrix;

// MAIN PROGRAM
void main() {
	v_norm = uMVnormalMatrix * normales_in;
	w_norm = uMnormalMatrix * normales_in;

	vec4 worldPos = uModelMatrix * vec4(position_in, 1.0);
	vec4 viewPos = uViewMatrix * worldPos;
	vec4 finalPos = uProjectionMatrix * viewPos;

	w_pos = vec3(worldPos);	
	v_pos = vec3(viewPos);

	gl_Position = finalPos;
}