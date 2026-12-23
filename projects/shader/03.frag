#version 300 es
precision highp float;

in vec3 v_pos;
in vec3 v_color;

out vec4 o_frag;

void main() {
	//o_frag = vec4(v_color, 1.f);
	o_frag = vec4(
		v_pos.x * 1.f + 0.2f,
		v_pos.y * 0.5f + 0.2f,
		v_pos.z * 0.1f + 0.2f,
		1.f
	);
	o_frag.rgb = mix(o_frag.rgb, v_color, 0.1);
	//o_frag.rgb = mix(vec3(0.0, 0.5, 0.5), v_color, 0.5);
}