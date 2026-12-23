#version 300 es
precision highp float;

uniform sampler2D u_tex;
uniform bool u_white;
uniform float u_tex_visibility;

in vec3 v_normal;
in vec2 v_texcoord;

out vec4 o_frag;

void main()
{
	if(u_white) {
		o_frag.rgb = vec3(1.0);
	}
	else {
		vec3 normal = v_normal;
		if (gl_FrontFacing == false) {
			normal = vec3(0.0);
		}
		else {
			normal = vec3(max(0.0, normal.x), max(0.0, normal.y), max(0.0, normal.z));
		}
		vec4 t = texture(u_tex, v_texcoord);
		//vec4 t = vec4(0.5, 0.6, 0.9, 1.0);
		float grayscale = (t.r + t.b + t.g) / 3.0;
		o_frag = vec4(mix(normal, vec3(grayscale), u_tex_visibility), 1.0);
	}
}