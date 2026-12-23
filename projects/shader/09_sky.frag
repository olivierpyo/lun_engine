#version 300 es
precision highp float;
#define M_PI 3.14159265358979

in vec3 v_pos;

out vec4 o_frag;

void main() {
	if(v_pos.y < 0.0) {
		discard;
	}
	vec3 pos = normalize(v_pos);
	vec3 white = vec3(1.0);
	vec3 blue = vec3(0, 0.6372549, 0.88823529);

	vec3 color = mix(white, blue, 1.2 - (pow(0.1, pos.y * 4.0)));


	o_frag = vec4(color, 1.0);
}