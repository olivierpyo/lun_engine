#version 300 es
precision highp float;

uniform sampler2D tex;
uniform float u_size;
uniform float u_spacing;

in vec2 texCoord;

out vec4 oFragmentColor;

// MAIN PROGRAM
void main()
{
	//float step = 0.005;
	float step = u_spacing * 4.0 / u_size;
	oFragmentColor = 
		0.090404 * texture(tex, texCoord + vec2(-2.0*step, 0.0)) +
		0.241812 * texture(tex, texCoord + vec2(-step, 0.0)) +
		0.335568 * texture(tex, texCoord + vec2( 0.0, 0.0)) +
		0.241812 * texture(tex, texCoord + vec2( step, 0.0)) +
		0.090404 * texture(tex, texCoord + vec2( 2.0*step, 0.0))
	;
	//oFragmentColor.r += 1.0;
}