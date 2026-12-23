#version 300 es
precision highp float;

in vec2 v_texcoord;

out vec4 oFragmentColor;

uniform sampler2D tex_icon;

uniform float u_id;
uniform bool u_hover;
uniform bool u_ismoving;
uniform float u_target;

void main()
{
	oFragmentColor = texture(tex_icon, v_texcoord);

	if(u_ismoving) {
		if(u_id != u_target) {
			oFragmentColor.rgb *= 0.3;
		}		
	}
	else {
		if(u_hover) {
			oFragmentColor.rgb *= 1.3;
		}
	}


	//oFragmentColor.a = (oFragmentColor.r + oFragmentColor.g + oFragmentColor.b) / 3.0; // transparence
}