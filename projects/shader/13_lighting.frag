#version 300 es
precision highp float;

#define M_PI 3.14159265358979

out vec4 frag_out;

uniform vec3 albedo;

in vec3 v_position;
in vec3 v_normal;

uniform float lightIntensity;
uniform int nb_lum;
uniform float gamma;
uniform float onoff;
uniform float exposure;
uniform vec3 pos_lum[4];
uniform vec3 col_lum[4];

void main()
{
	vec3 p = v_position;
	vec3 n = normalize(v_normal); // interpolated normal direction from current interpolated position in View space
	//n = vec3(1.0, 1.0, 0.0);
	//n = gl_FrontFacing ? n : -n;
	
	vec3 color = vec3(0);

	for (int i = 0; i < nb_lum; ++i)
	{
		// Reflected diffuse intensity
		vec3 lightDir = normalize(pos_lum[i] - p); // "light direction" from current interpolated position in View space
		float diffuseTerm = max(0.f, dot(n, lightDir)); // "max" is used to avoir "back" lighting (when light is behind the object)
		vec3 Id = (col_lum[i] * lightIntensity) * albedo * vec3(diffuseTerm);
		Id = Id / M_PI; // normalization of the diffuse BRDF (for energy conservation)
		
		// attenuation
		float len = length(p - pos_lum[i]);
		// Reflected intensity accumulation (i.e final color)
		color += (Id / (len * len)) * onoff + Id * (1.0 - onoff);
	}
	// correction gamma
	vec3 color2 = vec3(pow(color.r, 1.0 / gamma), pow(color.g, 1.0 / gamma), pow(color.b, 1.0 / gamma));

    frag_out = vec4(color2 * onoff + color * (1.0 - onoff), 1.f);

    frag_out.rgb = vec3(1.0) - exp(-frag_out.rgb * exposure);
    //frag_out.xyz = v_normal.xyz;
    //frag_out.xyz = p;
}