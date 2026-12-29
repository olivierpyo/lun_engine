#version 300 es
precision highp float;

uniform samplerCube u_cubemap;
uniform vec3 u_camera;

in vec3 v_pos;
in vec3 v_normal;

out vec4 o_frag;

void main() {
	vec3 normal = normalize(v_normal);
	//if(gl_FrontFacing == false) normal = -normal;

	vec3 reflexion = texture(u_cubemap, normalize(reflect(normalize(v_pos - u_camera), normal))).rgb;
	vec3 base = vec3(0.0);

	float Ns = 160.0;
	vec3 H = normalize(normalize(u_camera - v_pos) + vec3(0,0,2));
	float specular = max(0.0, pow(dot(normal, H), Ns));
	specular /= (Ns + 2.0) / (2.0 * 3.1415);
	vec3 final_specular = vec3(specular*0.8, specular, specular);

	final_specular = max(vec3(0.0), final_specular);

	//final_specular = vec3(0.0);
	o_frag = vec4(mix(reflexion, base, 0.8) + (final_specular * 16.0), 1.0);
	//o_frag.rgb = normal;
	//if(gl_FrontFacing == false) o_frag.rgb = vec3(1.0);
}