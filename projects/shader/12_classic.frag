#version 300 es
precision highp float;
#define M_PI 3.14159265358979

in vec3 v_pos;
in vec3 v_normal;

uniform float u_intensity;
uniform int nb_lum;
uniform vec3 pos_lum[100];
uniform vec3 col_lum[100];

out vec4 oFragmentColor;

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



	ivec2 coord = ivec2(gl_FragCoord.xy);
	vec3 p_position = v_pos;
	vec3 p_normal = v_normal;
	vec3 p_albedo = vec3(1.0);

	// phong, ambiant + diffuse + specular
	vec3 normal = normalize(p_normal);

	vec3 color = vec3(0);
	//float u_intensity = 1.0;
	float uKa = 0.1;
	float uKd = 0.1;
	float uKs = 0.1;
	float uNs = 10.0;	

	for (int i = 0; i < nb_lum; ++i)
	{
		vec3 light = col_lum[i] * u_intensity;
		if(gl_FrontFacing == false) normal = -normal;
		vec3 lightDir = normalize(pos_lum[i] - p_position);
		vec3 Ia = light * uKa;
		float diffuseTerm = max(0.f, dot(normal, lightDir));
		vec3 Id = (light * p_albedo * vec3(diffuseTerm)) / M_PI;
		vec3 Is = vec3(0.0);
		if (diffuseTerm > 0.0) {
			float specularTerm = max(0.0, pow(dot(normal, normalize(normalize(-p_position) + lightDir)), uNs));
			Is = (light * uKs * vec3(specularTerm)) / ((uNs + 2.f) / (2.f * M_PI));
		}
		Ia = vec3(0.0);
		vec3 oneColor = (0.3 * Ia) + (0.3 * Id) + (0.0 * Is);
		
		// Reflected intensity accumulation (i.e final color)
		//oneColor = vec3(max(0.0, oneColor.r), max(0.0, oneColor.g), max(0.0, oneColor.b));
		color += oneColor;
	}

	//oFragmentColor = texelFetch(normal, coord, 0);

	oFragmentColor = vec4(color, 1.0);
}