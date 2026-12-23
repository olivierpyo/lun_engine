#version 300 es
precision highp float;

uniform sampler2D tex;

in vec2 texCoord;

out vec4 oFragmentColor;

// MAIN PROGRAM
void main()
{
	oFragmentColor = texture(tex, texCoord);
	oFragmentColor.a = (oFragmentColor.r + oFragmentColor.b + oFragmentColor.b);
}