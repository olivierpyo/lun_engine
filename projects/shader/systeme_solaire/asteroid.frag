#version 300 es
precision highp float;
#define M_PI 3.14159265358979

uniform sampler2D tex_rock;

uniform bool u_gamma;
uniform vec3 u_ka;
uniform vec3 u_kd;
uniform vec3 u_ks;
uniform float u_ns;

in vec3 v_position;
in vec3 v_normal;
in vec2 v_texcoord;

// OUTPUT
out vec4 oFragmentColor;

// MAIN PROGRAM
void main()
{
	float uLightIntensity = 2.0;
	vec3 uKa = u_ka; //vec3(1.0, 1.0, 1.0);
	vec3 uKd = u_kd; //vec3(1.0, 1.0, 1.0);
	vec3 uKs = u_ks; //vec3(1.0, 1.0, 1.0);
	float uNs = u_ns; //1.0;

	vec3 normal = normalize(v_normal);
	if(gl_FrontFacing == false) normal = -normal;
	vec3 lightDir = normalize(-v_position);
	vec3 Ia = uLightIntensity * uKa;
	float diffuseTerm = max(0.f, dot(normal, lightDir));
	vec3 Id = (uLightIntensity * uKd * vec3(diffuseTerm)) / M_PI;
	vec3 Is = vec3(0.0);
	if (diffuseTerm > 0.0) {
	float specularTerm = max(0.0, pow(dot(normal, normalize(normalize(-v_position.xyz) + lightDir)), uNs));
	Is = (uLightIntensity * uKs * vec3(specularTerm)) / ((uNs + 2.f) / (2.f * M_PI));
	}
	vec3 finalColor = (0.0 * Ia) + (0.5 * Id) + (0.5 * Is);

	//oFragmentColor = vec4(0.6f, 0.4f, 0.8f, 1.f);
	oFragmentColor = vec4(finalColor, 1.f) * texture(tex_rock, v_texcoord);
	//oFragmentColor = vec4(finalColor, 1.f);
	oFragmentColor.rgb *=  1.2;

	// correction gamma
	if(u_gamma) {
		float gamma = 1.7;
		oFragmentColor.rgb = vec3(
			pow(oFragmentColor.r, 1.0 / gamma),
			pow(oFragmentColor.g, 1.0 / gamma),
			pow(oFragmentColor.b, 1.0 / gamma)
		);
	}
	oFragmentColor.rgb = vec3(1.0) - exp(-oFragmentColor.rgb * 0.5);
}