#version 300 es
precision highp float;

uniform sampler2D tex_ring_shadowed;
uniform sampler2D tex_ring;

uniform bool u_gamma;

in vec2 v_texcoord;

// OUTPUT
out vec4 o_frag;

// MAIN PROGRAM
void main()
{
	o_frag = texture(tex_ring_shadowed, v_texcoord) - vec4(0.1);
	vec4 alpha = texture(tex_ring, v_texcoord) - vec4(0.1);

	// prévention valeure négative (car nightColor a été réduit pour être bien "noir" en dehors des lumières)
	o_frag = vec4(
		max(0.0, o_frag.r),
		max(0.0, o_frag.g),
		max(0.0, o_frag.b),
		1.0
	);
	
	// correction gamma
	if(u_gamma) {
		float gamma = 1.7;
		o_frag = vec4(
			pow(o_frag.r, 1.0 / gamma),
			pow(o_frag.g, 1.0 / gamma),
			pow(o_frag.b, 1.0 / gamma),
			1.0
		);
	}

	o_frag.a = (alpha.r + alpha.g + alpha.b) / 3.0; // transparence

	/*o_frag.gb = v_texcoord;
	o_frag.a = 1.0;
	o_frag = texture(tex_ring_shadowed, v_texcoord);*/

}