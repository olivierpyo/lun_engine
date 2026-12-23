#version 430

//layout(location = 3) uniform float u_size;
layout(location = 2) uniform mat4 u_proj;
layout(location = 5) uniform float u_planet_size;
layout(location = 6) uniform float u_multiplier;

layout(points) in;
layout(triangle_strip, max_vertices = 4) out;

out vec2 v_texCoord;

void main() {
	vec4 position = vec4(gl_in[0].gl_Position.xyz * vec3(0.0170 / u_planet_size / u_multiplier), 1.);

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
		gl_Position = u_proj * vec4(position + points[i]);
		v_texCoord = coord[i];
		EmitVertex();
	}
	EndPrimitive();

}