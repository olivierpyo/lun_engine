#version 300 es
precision highp float;
#define M_PI 3.14159265358979

uniform sampler2D tex;
uniform bool u_gamma;
uniform float u_time;

in vec3 v_normal;
in vec2 v_texcoord;
in float v_exposure;

out vec4 o_frag;

float rand(float x, float y)
{
	return fract(sin(dot(vec2(x, y), vec2(12.9898, 78.233))) * 43758.5453);
}

void main()
{
	o_frag = (
		texture(tex, vec2(v_texcoord.x - u_time, v_texcoord.y + u_time)) +
		texture(tex, vec2(v_texcoord.x + u_time * 2.0, v_texcoord.y))
	) / 2.0;

	// correction gamma
	if(u_gamma) {
		float gamma = 0.7;
		o_frag.rgb = vec3(
			pow(o_frag.r, 1.0 / gamma),
			pow(o_frag.g, 1.0 / gamma),
			pow(o_frag.b, 1.0 / gamma)
		);
	}

	//float exposure = rand(u_time + v_texcoord.x, u_time * 2.0 + v_texcoord.y)*50.3 + 1.0;
	//o_frag.rgb = vec3(1.0) - exp(-o_frag.rgb * v_exposure);
	o_frag.rgb *= 2.1;
}