#version 300 es
precision highp float;
#define M_PI 3.14159265358979

uniform sampler2D tex;

// OUTPUT
out vec4 oFragmentColor;

// MAIN PROGRAM
void main()
{
	oFragmentColor = 
		texture(tex, vec2(0.01, 0.01)) +
		texture(tex, vec2(0.1, 0.01)) + 
		texture(tex, vec2(0.01, 0.1)) + 
		texture(tex, vec2(0.1, 0.1))
	;
	oFragmentColor.rgb /= 4.0;
	oFragmentColor.a = 1.0;
}