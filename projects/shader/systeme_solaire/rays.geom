#version 430

//layout(location = 3) uniform float u_size;
layout(location = 2) uniform mat4 u_proj;
layout(location = 3) uniform float u_time;

layout(points) in;
layout(triangle_strip, max_vertices = 4) out;

out vec2 v_texCoord;

out float v_exposure;

float rand(float x, float y)
{
	return fract(sin(dot(vec2(x, y), vec2(12.9898, 78.233))) * 43758.5453);
}

void main() {

	v_exposure = rand(u_time, u_time * 0.2)*0.3 + 1.5;

	vec4 position = vec4(gl_in[0].gl_Position.xyz * vec3(0.015), 1.);

	vec4 points[] = {
		vec4(-0.5f, -0.5f, 0., 0.),
		vec4(-0.5f, 0.5f, 0., 0.),
		vec4(0.5f, -0.5f, 0., 0.),
		vec4(0.5f, 0.5f, 0., 0.)
	};

	vec2 coord[] = {
		vec2(0., 0.),
		vec2(0., 1.),
		vec2(1., 0.),
		vec2(1., 1.)
	};

	for(int i=0 ; i < 4 ; i++) {
		gl_Position = u_proj * vec4(position + points[i]*0.5);
		v_texCoord = coord[i];
		EmitVertex();
	}
	EndPrimitive();

}