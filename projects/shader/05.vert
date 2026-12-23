#version 300 es

uniform mat4 u_world;
uniform mat4 u_view;
uniform mat4 u_proj;
uniform int u_nb_vertices;
uniform int u_nb_instances;
uniform float u_time;

float s(float x) {
	x = (x+1.0)/2.0;
	float y = 3.0*x*x - (2.0*x*x*x);
	return y*2.0 - 1.0;
}

float noise(vec2 st) {
	return fract(sin(dot(st.xy, vec2(12.9898, 78.233))) * 43758.5453123);
}

void main() {
	// - let first create a parameter space (u,v) in [0.0;1.0]
	float u = float(gl_VertexID) / float(u_nb_vertices - 1);
	float v = float(gl_InstanceID) / float(u_nb_instances - 1);
	// - now remap to [-0.5;0.5] to center the grid
	vec2 position = vec2(u, v) - 0.5;
	// - add turbulence on the position
	float vertex_rand = 0.5 * sin(u_time / 100.0) + 0.5;
	float instance_rand = 0.5 * cos(u_time / 210.0) + 0.5;
	float turbulence = noise(vec2(position.x * vertex_rand, position.y * instance_rand));
	position.y += (turbulence * 0.005); // tune the height of turbulence
	position.y += s(cos(u*32.0 + (u_time/60.0))) * 0.05;

	gl_Position = u_proj * u_view * u_world * vec4(position, 0.0, 1.0);
}