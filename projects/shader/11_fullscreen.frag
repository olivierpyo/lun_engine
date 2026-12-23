#version 300 es
precision highp float;

in vec2 v_texcoord;

uniform float u_effect;

out vec4 o_frag;

float noise(vec2 st) {
	return fract(sin(dot(st.xy, vec2(12.9898, 78.233))) * 43758.5453123);
}

void main() {
	vec2 uv = mod(vec2(5.0) * v_texcoord, 1.0);

	//if (noise(uv).x <= 0.5) discard;
	//if (uv.x * uv.y <= 0.5) discard;

	//vec2 res = abs(vec2(0.5, 0.5) - v_texcoord);
	//float dist = 1 - sqrt(res.x*res.x + res.y*res.y);

	float dist = length(vec2(0.5, 0.5) - v_texcoord);
	float color = step(dist, 0.45) * step(1.0- dist, 0.65);

	float dist2 = length(vec2(0.75, 0.5) - v_texcoord);
	float color2 = step(dist2, 0.35) * step(1.0- dist2, 0.75) * step(dist, 0.45);


	o_frag = vec4(color+color2 + v_texcoord.x/3.0, color+color2, color+color2 + v_texcoord.x, 1.0);
	o_frag.rgb = min(o_frag.rgb, vec3(1));
	o_frag.rgb = mix(o_frag.rgb, vec3(0.03), u_effect);
	if(u_effect > 0.0) {
		o_frag.rgb *= 0.5;
	}
}
