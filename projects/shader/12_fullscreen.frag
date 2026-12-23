#version 300 es
precision highp float;
#define M_PI 3.14159265358979

uniform sampler2D u_pos;
uniform sampler2D u_normal;
uniform sampler2D u_albedo;

uniform float u_intensity;
uniform int nb_lum;
uniform vec3 pos_lum[100];
uniform vec3 col_lum[100];

out vec4 oFragmentColor;

//float noise(vec2 st)
//{
//	return fract(sin(dot(st.xy, vec2(12.9898, 78.233))) * 43758.5453123);
//}

void main()
{	

	//vec2 uv = mod(5.0 * texCoord, 1.0);

	//if (noise(uv).x <= 0.5) discard;

	//vec2 res = abs(vec2(0.5, 0.5) - texCoord);
	//float dist = 1 - sqrt(res.x*res.x + res.y*res.y);

	//float dist = length(vec2(0.5, 0.5) - texCoord);
	//float color = step(dist, 0.45) * step(1- dist, 0.65);

	//float dist2 = length(vec2(0.75, 0.5) - texCoord);
	//float color2 = step(dist2, 0.35) * step(1- dist2, 0.75) * step(dist, 0.45);


	//oFragmentColor = vec4(color+color2 + texCoord.x/3, color+color2, color+color2 + texCoord.x, 1.0);
	ivec2 coord = ivec2(gl_FragCoord.xy);
	float offset = 0.0;
	vec3 p_position = texelFetch(u_pos, coord, 0).xyz;
	vec3 p_normal = texelFetch(u_normal, coord, 0).xyz;
	vec3 p_albedo = texelFetch(u_albedo, coord, 0).xyz;
	if(p_albedo.x+p_albedo.y+p_albedo.z < 0.001) {
		discard;
	}

	/*ivec2 screen = textureSize(u_pos, 0);
	vec2 uv = vec2(coord) / vec2(screen);
	//vec3 p_position = texture(u_pos, uv).xyz;
	vec3 p_normal = texture(u_normal, uv).xyz;
	vec3 p_albedo = texture(u_albedo, uv).xyz;
	vec3 p_position = texelFetch(u_pos, coord, 0).xyz;*/

	// phong, ambiant + diffuse + specular
	vec3 normal = normalize(p_normal);

	vec3 color = vec3(0.0);
	//float u_intensity = 1.0;
	float uKa = 0.1;
	float uKd = 0.1;
	float uKs = 0.1;
	float uNs = 10.0;	

	for (int i = 0; i < nb_lum; ++i) {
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
