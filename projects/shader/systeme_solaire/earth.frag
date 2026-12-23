#version 300 es
precision highp float;
#define M_PI 3.14159265358979

uniform sampler2D tex;
uniform sampler2D tex_clouds;
uniform sampler2D tex_night;

uniform bool u_gamma;
uniform vec3 u_look_dir;

in vec3 v_position;
in vec3 v_normal;
in vec2 v_texcoord;
in vec2 v_texcoord_cloud;

out vec4 o_frag;

void main()
{
	float uLightIntensity = 0.5;
	vec3 normal = normalize(v_normal);
	vec3 lightDir = normalize(-v_position);
	float diffuseTerm = max(0.0, dot(normal, lightDir));
	vec3 Id = vec3(diffuseTerm) / M_PI;
	vec3 Is = vec3(0.0);
	if(diffuseTerm > 0.0) {
		float specularTerm = max(0.0, pow(dot(normal, normalize(normalize(-v_position.xyz) + lightDir)), 1.0));
		Is = vec3(specularTerm) * M_PI;
	}
	vec3 phongColor = (Id + Is) / 2.0 * uLightIntensity;
	float len = length(v_position);
	phongColor = phongColor / len * 150.0;
	
	vec3 dayColor = texture(tex, v_texcoord).rgb;
	vec3 cloudColor = texture(tex_clouds, v_texcoord_cloud).rgb;
	vec3 nightColor = max((vec3(1.0) - phongColor) * (texture(tex_night, v_texcoord).rgb * 1.8 - 0.07) - vec3(0.14), 0.0);
	o_frag.rgb = (dayColor + cloudColor) / 2.0 * phongColor + nightColor;
	o_frag.a = 1.0;

	// atmosphere
	//float e = min(0.0 , (dot(normalize(v_normal), normalize(-u_look_dir)) - 0.8) * 0.001);
	//vec3 i_fog = vec3(pow(2.72, e), pow(2.72, e * 2.0), pow(2.72, e * 8.0)); 
	//o_frag.rgb = i_fog * o_frag.rgb + ((vec3(1.0) - i_fog) * vec3(0.70));
	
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