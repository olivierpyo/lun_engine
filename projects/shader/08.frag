#version 300 es
precision highp float;
#define M_PI 3.14159265358979

// IN
in vec3 v_pos;
in vec3 v_norm;
in float v_height;
in vec3 v_norm2;
in vec2 v_texcoord;

// UNIFORM
uniform sampler2D u_tex;
uniform vec3 uLightIntensity;
uniform vec3 uLightPos;
uniform vec3 uKa;
uniform vec3 uKd;
uniform vec3 uKs;
uniform float uNs;

// CONSTANT
const vec3 gravelColor = vec3(0.29, 0.24, 0.22);
const vec3 dirtColor = vec3(0.45, 0.34, 0.19);
const vec3 grassColor = vec3(0.22, 0.63, 0.28);
const vec3 rockColor = vec3(0.33, 0.31, 0.31);
const vec3 snowColor = vec3(0.90, 0.90, 0.95);

// OUTPUT
out vec4 oFragmentColor;

// MAIN PROGRAM
void main() {
	// COLOR
	vec3 gravelDirt = mix(gravelColor, dirtColor, smoothstep(-0.5, 0.02, v_height));
	vec3 dirtGrass = mix(gravelDirt, grassColor, smoothstep(0.03, 0.06, v_height));
	vec3 grassRock = mix(dirtGrass, rockColor, smoothstep(0.09, 0.10, v_height));
	vec3 rockSnow = mix(grassRock, snowColor, smoothstep(0.14, 0.15, v_height));
	vec3 diffuse_color = rockSnow.rgb;


	vec3 normal = normalize(v_norm);
	if (gl_FrontFacing == false) normal = -normal;

	// Get the vector between the fragment position and the light position
	vec3 lightDir = normalize(uLightPos - v_pos); // Point light

	// Ambient lighting : approximation...
	vec3 Ia = uLightIntensity * uKa;

	// Diffuse lighting : lambert BRDF
	// Get the angle between the normal of the fragment and the light direction to the fragment
	float diffuseTerm = max(0.f, dot(normal, lightDir)); // "max" is used to avoid "back" lighting (when light is behind the object)
	vec3 Id = uLightIntensity * diffuse_color * uKd * vec3(diffuseTerm);
	Id = Id / M_PI; // normalization of the diffuse BRDF (for energy conservation)

	// Specular lighting : phong BRDF
	vec3 Is = vec3(0.0);
	if (diffuseTerm > 0.0)
	{
		vec3 viewDir = normalize(-v_pos.xyz); // "view direction" from current vertex position => because, in View space, "dir = vec3(0.0, 0.0, 0.0) - p"
		vec3 halfDir = normalize(viewDir + lightDir); // half-vector between view and light vectors
		float specularTerm = max(0.0, pow(dot(normal, halfDir), uNs)); // "Ns" control the size of the specular highlight
		Is = uLightIntensity * uKs * vec3(specularTerm);
		Is /= (uNs + 2.f) / (2.f * M_PI); // normalization of the specular BRDF (for energy conservation)
	}

	// Reflected intensity (i.e final color) from additif model
	vec3 finalColor = (0.02 * Ia) + (0.3 * Id) + (0.3 * Is);

	
	
	oFragmentColor = vec4(finalColor, 1.f);

	//oFragmentColor.rgb = normal;
	//oFragmentColor.rgb *= texture(u_tex, v_texcoord * 8.0).rgb;
}
