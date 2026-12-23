#version 300 es
precision highp float;

uniform sampler2D tex;
uniform float u_ray_opacity;

in vec2 v_texcoord;
in float v_intensity;

out vec4 o_frag;

void main()
{	
	vec3 color = texture(tex, v_texcoord).rgb * v_intensity;
	float alpha = min(1.0, (color.r + color.g + color.b) / 3.0);

	o_frag = vec4(color, alpha);

	// i need a more quick fade-out so i apply on all
	//o_frag.a *= u_ray_opacity;
	o_frag *= u_ray_opacity;

	//o_frag.r = 1.0;
	//o_frag.a = 1.0;
}