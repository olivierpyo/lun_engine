#version 300 es
precision highp float;

#define M_PI 3.14159265358979

in vec3 v_pos;
//in vec3 v_normal;
in vec2 v_texcoord;
in vec4 v_shadow_pos;
in mat3 v_TBN;

uniform vec3 u_albedo;
uniform float u_lightIntensity;
uniform int u_nb_lum;
uniform float u_gamma;
uniform float u_onoff;
uniform float u_exposure;

uniform sampler2D u_sampler_albedo;
uniform sampler2D u_sampler_normal;
uniform sampler2D u_sampler_shadow;

uniform vec3 u_pos_lum[4];
uniform vec3 u_col_lum[4];

out vec4 frag_out;

void main()
{
	vec3 p = v_pos;
	//vec3 n = normalize(v_normal); // interpolated normal direction from current interpolated position in View space
	
	vec3 n = normalize(v_TBN * (vec3(texture(u_sampler_normal, v_texcoord)) * vec3(2.0) - vec3(1.0)));
	//vec3 n = normalize(v_normal);
	//vec3 n = normalize((vec3(texture(u_sampler_normal, v_texcoord)) * vec3(2.0) - vec3(1.0)));
	//vec3 n = normalize((vec3(texture(u_sampler_normal, v_texcoord))));


	//n = vec3(1.0, 1.0, 0.0);
	n = gl_FrontFacing ? n : -n;

	vec3 projCoords = v_shadow_pos.xyz / v_shadow_pos.w; // if perspective, do : / v_shadow_pos.w;
	projCoords = projCoords * 0.5 + 0.5; 
	float closestDepth = texture(u_sampler_shadow, projCoords.xy).r;
	float currentDepth = projCoords.z; 
	float bias = 0.005;
	bias = 0.05; // i saw glitches in webgl version, need more bias
	float shadow = currentDepth - bias > closestDepth  ? 1.0 : 0.0;  
	//float shadow = max(0.0, min(1.0, (currentDepth - bias - closestDepth) * 4.0));
	if(projCoords.z > 1.0)
        shadow = 0.0;


	vec3 albedo = vec3(texture(u_sampler_albedo, v_texcoord));

	vec3 diffuse = vec3(0.03) * albedo;

	vec3 color = vec3(0.0);

	for (int i = 0; i < u_nb_lum; ++i)
	{
		// Reflected diffuse intensity
		vec3 lightDir = normalize(u_pos_lum[i] - p); // "light direction" from current interpolated position in View space
		float diffuseTerm = max(0.f, dot(n, lightDir)); // "max" is used to avoir "back" lighting (when light is behind the object)
		vec3 Id = (u_col_lum[i] * u_lightIntensity) * albedo * vec3(diffuseTerm);
		Id = Id / M_PI; // normalization of the diffuse BRDF (for energy conservation)
		
		// attenuation
		float len = length(p - u_pos_lum[i]);
		// Reflected intensity accumulation (i.e final color)
		if(i == 0) {
			color += (1.0 - shadow) * ((Id / (len * len)) * u_onoff + Id * (1.0- u_onoff));
		}
		else {
			color += ((Id / (len * len)) * u_onoff + Id * (1.0- u_onoff));
		}
	}


	


	// correction gamma
	vec3 color2 = vec3(pow(color.r, 1.0 / u_gamma), pow(color.g, 1.0 / u_gamma), pow(color.b, 1.0 / u_gamma));

    frag_out = vec4(color2 * u_onoff + color * (1.0 - u_onoff), 1.f);

    frag_out.rgb = vec3(1.0) - exp(-frag_out.rgb * u_exposure);

    //frag_out.rgb *= vec3(texture(u_sampler_albedo, v_texcoord)); 

    
}