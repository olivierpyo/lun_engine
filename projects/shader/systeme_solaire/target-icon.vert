#version 300 es

layout(location = 0) in vec3 a_position;
layout(location = 1) in vec2 a_texcoord;

uniform float u_width;
uniform float u_height;
uniform float u_id;
uniform bool u_hover;

out vec2 v_texcoord;

void main()
{
	float size = 64.0;
	float spacing = 100.0 + size; 
	float zoom = 1.1;
	if(u_hover) {
		zoom = 1.2;
	}

	v_texcoord = a_texcoord;
	vec2 position = vec2(
		0.9 + (a_position.x / u_width * size * zoom),
		0.8 + (a_position.y / u_height * size * zoom) - (u_id * spacing / u_height)
	);
	gl_Position = vec4(position, 0.0, 1.0);
}