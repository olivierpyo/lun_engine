#version 300 es
precision highp float;

uniform sampler2D tex_reflection;
uniform sampler2D tex_distortion;
uniform float u_time;
uniform float u_wave_distorsion;
uniform vec3 u_camera;
uniform float u_wave_size;

in vec3 v_pos;
in vec4 clipSpace;
in vec2 v_texcoord;

out vec4 oFragColor;

void main()
{
	vec3 NDC = clipSpace.xyz / clipSpace.w;

	float t = u_time * 2.0;
	vec2 dist_tc = v_texcoord * 8.0 / u_wave_size;
	vec2 dist_x = texture(tex_distortion, vec2(dist_tc.x + t, dist_tc.y)).xy * 2.0 - 1.0;
	vec2 dist_y = texture(tex_distortion, vec2(dist_tc.x, dist_tc.y + t)).xy * 2.0 - 1.0;
	float waveStrength = 0.1 * u_wave_distorsion;
	NDC.xy += (dist_x + dist_y) * waveStrength;


	// passage de [-1,1] à [0,1]
	NDC += 1.0;
	NDC *= 0.5;

	
	vec4 waterColor = vec4(0.4f, 0.8f, 1.f, 0.3); // Bluish water color;
	
	//ivec2 coord = ivec2(gl_FragCoord.xy);
	//vec4 reflectColor = texelFetch(tex_reflection, coord, 0);	
	// j'avais essayé avec fragcoord, finalement je fais la méthode NDC :
	vec4 reflectColor = texture(tex_reflection, NDC.xy);
	reflectColor.a = 1.0;

	float fresnelFactor = abs(dot(normalize(u_camera - v_pos), vec3(0.0, 1.0, 0.0)));
	oFragColor = mix(waterColor, reflectColor, 1.0 - fresnelFactor);


	//oFragColor = vec4(vec3(fresnelFactor), 1.0);

	//oFragColor = mix(waterColor, reflectColor, 0.5);
	//oFragColor.a = 0.9;


	// c'est juste pour des tests cette ligne :
	//oFragColor = waterColor;


	// distorsion , j'ai fait une bidouille pour avoir un effet de vague à peu près
	//oFragColor = mix(oFragColor, texture(tex_distortion, NDC.xy * (0.8 + mod(time, 5)/10.0)), 0.2);


}