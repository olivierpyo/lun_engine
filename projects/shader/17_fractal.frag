#version 300 es
precision highp float;

uniform int uNbIterations;
uniform float u_zoom;
uniform float u_tx;
uniform float u_ty;
uniform float u_red;
uniform float u_green;
uniform float u_blue;
uniform float u_width;
uniform float u_height;
uniform float u_aspect;
uniform bool u_inverted;
uniform float u_relative_time;
uniform float u_zx;
uniform float u_zy;
uniform bool u_type;

out vec3 o_frag;

float smoothstep_(float t) {
	return t * t * (3.0 - 2.0 * t);
}

float fade_in_and_out(float t) {
	return min(-abs(4.0 * t - 2.0) + 2.0, 1.0);
}

void main() {
	vec2 value = vec2(gl_FragCoord.xy) / vec2(u_width, u_height);
	
	value *= 2.0;
	value = value - vec2(1.0);
	value /= 2.0;

	value.x *= u_aspect;

	value *= u_zoom;

	vec2 c, z;

	if(u_type) {
		// MANDELBROT
		c = vec2(value.x - u_tx, value.y - u_ty);
		//vec2 z = vec2(0.0, 0.0);
		z = vec2(u_zx, u_zy);
	}
	else {
		// JULIA
		z = vec2(value.x - u_tx, value.y - u_ty);
		c = vec2(u_zx, u_zy);
	}

	int iterations = 0;
	for (int i = 0; i < uNbIterations; ++i) {
		iterations = i;
		z = vec2(z.x * z.x - z.y * z.y + c.x, 2.f * z.x * z.y + c.y);
		if (length(z) > 2.f) break;
	}
	
	

	
	float res = float(iterations) / float(uNbIterations);

	if(u_inverted) {
		res = 1.0 - res;
	}

	o_frag = vec3(res*u_red, res*u_green, res*u_blue);

	o_frag = mix(vec3(0.0, 0.0, 0.0), o_frag, smoothstep_(fade_in_and_out(u_relative_time)));
}