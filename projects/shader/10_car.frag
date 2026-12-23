#version 300 es
precision highp float;
#define M_PI 3.14159265358979

// IN
in vec3 v_pos;
in vec3 v_norm;
in vec3 w_pos;
in vec3 w_norm;

// UNIFORM
uniform samplerCube uCubemap;
uniform vec3 uLightIntensity;
uniform vec3 uLightPos;
uniform vec3 uKa;
uniform vec3 uKd;
uniform vec3 uKs;
uniform float uNs;
uniform float uOpacity;
uniform vec4 uCameraPos;
uniform float uReflexion;

// OUTPUT
out vec4 oFragmentColor;

// MAIN PROGRAM
void main() {
	vec3 v_normal = normalize(v_norm);
	vec3 w_normal = normalize(w_norm);
	//if (gl_FrontFacing == false) v_normal = -v_normal;
	//if (gl_FrontFacing == false) w_normal = -w_normal;

	// Get the vector between the fragment position and the light position
	vec3 lightDir = normalize(uLightPos - v_pos); // Point light

	// Ambient lighting : approximation...
	vec3 Ia = uLightIntensity * uKa;

	// Diffuse lighting : lambert BRDF
	// Get the angle between the normal of the fragment and the light direction to the fragment
	float diffuseTerm = max(0.f, dot(v_normal, lightDir)); // "max" is used to avoid "back" lighting (when light is behind the object)
	vec3 Id = uLightIntensity * uKd * vec3(diffuseTerm);
	Id = Id / M_PI; // normalization of the diffuse BRDF (for energy conservation)

	// Specular lighting : phong BRDF
	vec3 Is = vec3(0.0);
	if (diffuseTerm > 0.0)
	{
		vec3 viewDir = normalize(-v_pos.xyz); // "view direction" from current vertex position => because, in View space, "dir = vec3(0.0, 0.0, 0.0) - p"
		vec3 halfDir = normalize(viewDir + lightDir); // half-vector between view and light vectors
		float specularTerm = max(0.0, pow(dot(v_normal, halfDir), uNs)); // "Ns" control the size of the specular highlight
		Is = uLightIntensity * uKs * vec3(specularTerm);
		Is /= (uNs + 2.f) / (2.f * M_PI); // normalization of the specular BRDF (for energy conservation)
	}

	// Reflected intensity (i.e final color) from additif model
	vec3 finalColor = (0.02 * Ia) + (0.3 * Id) + (0.1 * Is);


	vec3 cameraDir = normalize(w_pos - vec3(uCameraPos));
	vec3 SKYBOX_REFLECTION = reflect(cameraDir, w_normal);
	vec3 finalReflexion = texture(uCubemap, normalize(SKYBOX_REFLECTION)).rgb;

	
	oFragmentColor = vec4(mix(finalColor, finalReflexion, uReflexion), uOpacity);
}