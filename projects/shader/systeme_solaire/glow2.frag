#version 300 es
precision highp float;

in vec2 v_texcoord;
in float v_z;

out vec4 o_frag;

uniform sampler2D tex_glow2;
uniform sampler2D tex_planet;

void main()
{
	if(v_z < 0.0) {
		discard;
	}

	o_frag = texture(tex_planet, vec2(0.01, 0.01)) +
		texture(tex_planet, vec2(0.1, 0.01)) + 
		texture(tex_planet, vec2(0.01, 0.1)) + 
		texture(tex_planet, vec2(0.1, 0.1));
	o_frag /= 4.0;

	//o_frag.a = (glow_shape.r + glow_shape.g + glow_shape.b) / 3.0; // transparence
	o_frag.a = texture(tex_glow2, v_texcoord).r;
	
}