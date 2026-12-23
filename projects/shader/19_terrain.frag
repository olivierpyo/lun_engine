#version 300 es
precision highp float;

#define M_PI 3.14159265358979

in vec4 w_position;
in vec3 w_normal;
in float height;
in vec2 v_texcoord;

uniform sampler2D u_tex_terrain;
uniform vec3 uLightPos;
uniform vec3 uLightIntensity;
uniform float u_waterLevel;
uniform bool u_clipPlane;

const vec3 gravelColor = vec3(0.29, 0.24, 0.22);
const vec3 dirtColor   = vec3(0.55, 0.44, 0.19);
const vec3 grassColor  = vec3(0.22, 0.53, 0.28);
const vec3 rockColor   = vec3(0.33, 0.31, 0.31);
const vec3 snowColor   = vec3(0.80, 0.80, 0.85);

out vec4 o_frag;

void main()
{
	if(dot(w_position, vec4(0.0, 0.1, 0.0, u_waterLevel)) < 0.0 && u_clipPlane == true) {
		discard;
	}

	float h = height / 2.0;
	vec2 texcoord = v_texcoord * 16.0;

	// COLOR
	vec3 gravelDirt = mix(gravelColor, dirtColor* texture(u_tex_terrain, texcoord).rgb,  smoothstep(-0.5, 0.01, h));
	vec3 dirtGrass  = mix(gravelDirt,  grassColor* texture(u_tex_terrain, texcoord).rgb, smoothstep(0.01, 0.10, h));
	vec3 grassRock  = mix(dirtGrass,   rockColor * texture(u_tex_terrain, texcoord).rgb,  smoothstep(0.16, 0.40, h));
	vec3 rockSnow   = mix(grassRock,   snowColor,  smoothstep(0.41, 0.80, h));

	//vec3 rockSnow   = mix(rockColor,   snowColor,  smoothstep(-0.5, 0.80, h));

	
	vec3 color = rockSnow.rgb;

	// LIGHTING
	vec3 normal = normalize(w_normal);
	//if (gl_FrontFacing == false) normal = -normal;

	vec3 lightDir = normalize(uLightPos - w_position.xyz); // Point light direction

	// Diffuse lighting : lambert BRDF
	float diffuseTerm = max(0.f, dot(normal, lightDir));
	vec3 Id = uLightIntensity * color * vec3(diffuseTerm);
	vec3 Ia = vec3(0.3);

	//o_frag = vec4(Ia + Id * 1.0, 1.0);
	o_frag = vec4(Ia + Id * 1.0, 1.0);
	o_frag.rgb *= texture(u_tex_terrain, v_texcoord * 16.0).rgb;
	//o_frag.rgb = (o_frag.rrr + o_frag.rgb)/2.0;

}