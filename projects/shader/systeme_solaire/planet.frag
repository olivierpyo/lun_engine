#version 300 es
precision highp float;
#define M_PI 3.14159265358979

uniform sampler2D tex;
uniform bool u_gamma;

in vec3 v_position;
in vec3 v_normal;
in vec2 v_texcoord;

out vec4 o_frag;

void main()
{
	float uLightIntensity = 0.8;
	vec3 normal = normalize(v_normal);
	vec3 lightDir = normalize(-v_position);
	float diffuseTerm = max(0.0, dot(normal, lightDir));
	vec3 Id = vec3(diffuseTerm) / M_PI;
	vec3 Is = vec3(0.0);
	if (diffuseTerm > 0.0) {
		float specularTerm = max(0.0, pow(dot(normal, normalize(normalize(-v_position.xyz) + lightDir)), 1.0));
		Is = vec3(specularTerm) * M_PI;
	}
	vec3 phongColor = (0.5 * Id) + (0.5 * Is);
	float len = length(v_position);
	if(len < 200.0) { len = 200.0; }
	phongColor = phongColor / len * 150.0;
	o_frag = vec4(phongColor, 1.0) * texture(tex, v_texcoord);

	// correction gamma
	if(u_gamma) {
		float gamma = 1.7;
		o_frag.rgb = vec3(
			pow(o_frag.r, 1.0 / gamma),
			pow(o_frag.g, 1.0 / gamma),
			pow(o_frag.b, 1.0 / gamma)
		);
	}
}