#version 300 es
precision highp float;

in vec2 v_pos_2d;

uniform sampler2D u_sampler;
uniform sampler2D u_rock;
uniform float u_light_intensity;
uniform vec4 u_color_map[255];

out vec4 o_frag;

void main() {
	float height = texture(u_sampler, v_pos_2d).r;
	if(int(height * 255.0) == 0) {
		discard;
	}	
	vec4 color = u_color_map[int(height * 255.0)];
	o_frag = vec4(vec3(u_light_intensity), 1.f) * color;
	//vec2 t = v_pos_2d + vec2(cos(v_pos_2d.y*100.0)/100.0, 0.0);
	o_frag.rgb = mix(o_frag.rgb, o_frag.rgb * texture(u_rock, v_pos_2d * 4.2).rgb, height);
}
