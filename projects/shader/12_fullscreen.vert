#version 300 es

void main() {
	float x = -1.f + float((gl_VertexID & 1) << 2);
	float y = -1.f + float((gl_VertexID & 2) << 1);
	gl_Position = vec4(x, y, 0.f, 1.f);
}