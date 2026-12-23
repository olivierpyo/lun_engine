#version 300 es
precision highp float;

uniform float u_time;
uniform int u_iterations;
uniform float u_multiplier;

in vec2 v_texcoord;

out vec4 o_frag;

float s(float x) {
	//x = (x+1.0)/2.0;
	//float y = 3.0*x*x - (2.0*x*x*x);
	//return y*2.0 - 1.0;
	return x*x*(3.0-2.0*x);
}

float noise(vec2 st) {
	return fract(sin(dot(st.xy, vec2(12.9898, 78.233))) * 43758.5453123);
}

float gaussian_perlin(float divisor) {
	float x = abs((v_texcoord.x-u_time) * divisor);
	float y = abs(v_texcoord.y * divisor);
	float A = noise(vec2( int(x), int(y) ));
	float B = noise(vec2( int(x+1.0), int(y) ));
	float C = noise(vec2( int(x+1.0), int(y+1.0) ));
	float D = noise(vec2( int(x), int(y+1.0) ));
	float diff_x = (x) - float(int(x));
	float diff_y = (y) - float(int(y));
	float AB = mix(A, B, s(diff_x));
	float DC = mix(D, C, s(diff_x));
	return mix(AB, DC, s(diff_y));
}

void main() {
	float size = 4.0;
	float mul = 1.0;
	float mul_half = 1.0;
	float res = gaussian_perlin(size) * mul;
	float sum = 1.0;
	for(int i = 0; i < u_iterations; i++) {
		mul *= u_multiplier;
		mul_half *= 2.0;
		sum += mul;
		res += gaussian_perlin(size * mul_half) * mul;
	}
	res *= 1.0 / sum;
	o_frag = vec4(vec3(res), 1.0);
}