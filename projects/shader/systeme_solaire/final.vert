#version 300 es

out vec2 v_texcoord;

void main()
{
	// fullscreen triangle
	float x = -1.f + float((gl_VertexID & 1) << 2);
	float y = -1.f + float((gl_VertexID & 2) << 1);
	v_texcoord.x = x * 0.5 + 0.5;
	v_texcoord.y = y * 0.5 + 0.5;
	gl_Position = vec4(x, y, 0.f, 1.f);
}