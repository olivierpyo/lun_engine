#version 300 es
precision highp float;

uniform sampler2D tex_rays;
uniform float u_ray_opacity;

in vec2 v_texcoord;
in float v_exposure;

out vec4 o_frag;

void main()
{
	if(v_exposure < 0.01) {
		discard;
	}
	o_frag = texture(tex_rays, v_texcoord) - vec4(0.1);
	o_frag = vec4(
		max(0.0, o_frag.r),
		max(0.0, o_frag.g),
		max(0.0, o_frag.b),
		1.0
	);
	o_frag.a = (o_frag.r + o_frag.g + o_frag.b) / 3.0; // transparence
	o_frag.a *= u_ray_opacity;

	// exposure
    o_frag.rgb = vec3(1.0) - exp(-o_frag.rgb * v_exposure);
	
}