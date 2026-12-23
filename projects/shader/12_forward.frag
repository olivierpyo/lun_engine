#version 300 es
precision highp float;
#define M_PI 3.14159265358979

in vec3 v_pos;
in vec3 v_normal;

uniform vec3 u_albedo;
// Light (Point light)
//layout(location = 5) uniform float lightIntensity;
//layout(location = 6) uniform int nb_lum;
//uniform vec3 pos_lum[100];
//uniform vec3 col_lum[100];

// OUTPUT
//out vec4 oFragmentColor;

layout (location = 0) out vec3 o_pos;
layout (location = 1) out vec3 o_normal;
layout (location = 2) out vec3 o_albedo;

// MAIN PROGRAM
void main() {
	// --------------------------------------
	// Lighting and shading: PER-FRAGMENT
	// - here, we "retrieve" mandatory information from the vertex shader (i.e. "position" and "normal")
	// --------------------------------------
	/*vec3 p = v_position;
	vec3 n = normalize(v_normal); // interpolated normal direction from current interpolated position in View space
	
	vec3 color = vec3(0);

	for (int i = 0; i < nb_lum; ++i)
	{
		// Reflected diffuse intensity
		vec3 lightDir = normalize(pos_lum[i] - p); // "light direction" from current interpolated position in View space
		float diffuseTerm = max(0.f, dot(n, lightDir)); // "max" is used to avoir "back" lighting (when light is behind the object)
		vec3 Id = (col_lum[i] * lightIntensity) * uAlbedo * vec3(diffuseTerm);
		Id = Id / M_PI; // normalization of the diffuse BRDF (for energy conservation)
		
		// Reflected intensity accumulation (i.e final color)
		color += Id;
	}*/
	// --------------------------------------
	
	//oFragmentColor = vec4(color, 1.f);
	//oFragmentColor = vec4(v_normal, 1.f);
	//float offset = 2147483648.0;
	o_pos = v_pos;
	o_normal = v_normal;
	o_albedo = u_albedo;
}