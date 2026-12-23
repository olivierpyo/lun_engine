#version 300 es
precision highp float;

uniform sampler2D tex;
uniform sampler2D tex_grain;
uniform sampler2D tex_vignette;
uniform sampler2D tex_planets;
uniform bool u_chromatic;
uniform float u_randX;
uniform float u_randY;
uniform bool u_grain;
uniform bool u_vignette;
uniform float u_grain_multiplier;
uniform float u_chromatic_multiplier;
uniform float u_gamma;
uniform float u_exposure;
uniform vec3 u_camera_pos;
uniform vec3 u_camera_target;
uniform float u_aspect;
uniform vec2 u_window_size;
uniform float u_sun_visibility;
uniform vec3 u_view_camera_target;
uniform vec3 u_view_sun;
uniform float u_distance_sun;

in vec2 v_texcoord;

out vec4 o_frag;

void main()
{
	// chromatic aberration
	o_frag = texture(tex, v_texcoord);
	if(u_chromatic) {
		float g = u_chromatic_multiplier * 0.01;
		float b = u_chromatic_multiplier * 0.02;
		o_frag.g = texture(tex, v_texcoord * (1.0-g) + vec2(g/2.0)).g;
		o_frag.b = texture(tex, v_texcoord * (1.0-b) + vec2(b/2.0)).b;
	}

	// photographic glow
	vec3 coord = vec3(vec2(v_texcoord * 2.0 - 1.0), 0.0);
	coord.x *= u_aspect;
	float glow = dot(
		normalize(normalize(u_view_camera_target) + coord),
		normalize(u_view_sun - u_view_camera_target/2.0) // half, to avoid alignements
	);
	float distance_sun = u_distance_sun * 1.5;
	float glow_intensity = exp(-0.001 * distance_sun) * 0.4;
	vec3 glow_color = vec3(1.1, 0.69, 0.31) * u_sun_visibility;
	if(glow > 0.0) {
		float glow2 = glow*glow;
		float glow4 = glow2*glow2;
		o_frag.rgb += glow4 * glow_color * glow_intensity;
		if(distance_sun < 200.0) {
			glow_intensity = exp(-0.1 * distance_sun) * 7.5;
			o_frag.rgb += glow4 * glow_color * glow_intensity;
		}
	}

	// gamma
	o_frag.rgb = vec3(pow(o_frag.r, 1.0 / u_gamma), pow(o_frag.g, 1.0 / u_gamma), pow(o_frag.b, 1.0 / u_gamma));

	// exposure
    o_frag.rgb = vec3(1.0) - exp(-o_frag.rgb * u_exposure);


    if(u_grain) {
		o_frag += u_grain_multiplier * texture(tex_grain, v_texcoord + vec2(u_randX, u_randY));
	}
	if(u_vignette) {
		o_frag.rgb = mix(vec3(0.0), o_frag.rgb, texture(tex_vignette, v_texcoord).r);
	}

	o_frag.rgb = min(max(o_frag.rgb, 0.0), 1.0);
}