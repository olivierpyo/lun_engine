#version 300 es
precision highp float;
#define M_PI 3.14159265358979

//uniform vec3 u_light_pos;

//in vec3 v_pos;
in vec3 v_normal;

out vec4 o_frag;

void main()
{
	/*vec3 N = normalize(v_normal);
	vec3 L = normalize(u_light_pos - v_pos);

	float intensity = 10.0;

	vec3 color = vec3(1.0);
	vec3 Ia = color * 0.2;
	vec3 Id = color * max(0.f, dot(N, L)) / M_PI;
	vec3 Is = vec3(1.0) * max(0.0, pow(dot(N, normalize(normalize(-v_pos) + L)), 16.0));
	vec3 final_color = intensity * ((0.3 * Ia) + (0.3 * Id) + (0.3 * Is));

	o_frag = vec4(final_color, 1.f);*/

	o_frag = vec4(v_normal, 1.f);
}