#version 430
#define M_PI 3.14159265358979

//layout(location = 3) uniform float u_size;
layout(location = 1) uniform mat4 u_view;
layout(location = 2) uniform mat4 u_proj;
layout(location = 3) uniform float u_range;
layout(location = 4) uniform float u_revolution;

layout(points) in;
//layout(triangle_strip, max_vertices = 4) out;
layout(line_strip, max_vertices = 256) out;

void main() {
	//vec4 position = vec4(gl_in[0].gl_Position.xyz * vec3(0.015), 1.);

	float range = u_range / 2.0;

	/*vec3 points[] = {
		vec3(-range, 0.0, -range),
		vec3(-range, 0.0, range),
		vec3(range, 0.0, -range),
		vec3(range, 0.0, range)
	};*/

	vec3 points[256];

	for(int i=0 ; i < 256 ; i++) {
		float rad = float(i) * 360.0 / 255.0 / 180.0 * M_PI;
		points[i] = vec3(cos(rad + u_revolution) * range, 0.0, -sin(rad + u_revolution) * range);
	}


	for(int i=0 ; i < 256 ; i++) {
		gl_Position = u_proj * u_view * vec4(points[i], 1.0);
		EmitVertex();
	}
	EndPrimitive();

}