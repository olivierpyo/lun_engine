#version 300 es
precision highp float;

// INPUT
layout(location = 0) in vec3 position_in;
layout(location = 1) in vec3 normales_in;
layout(location = 2) in vec2 a_texcoord;

// OUTPUT
out vec3 v_pos; // position in view space
out vec3 v_norm; // normal in view space
out float v_height; // position Y height
out vec3 v_norm2; // normal after noise
out vec2 v_texcoord;

// UNIFORM
uniform mat4 uModelMatrix;
uniform mat4 uViewMatrix;
uniform mat4 uProjectionMatrix;
uniform mat3 uMVnormalMatrix;
uniform float uTerrainElevation;
uniform vec2 uNoiseOffset;
uniform vec2 uNoiseScale;
uniform float uStartHeight;
uniform float uWeight;
uniform float uMult;
uniform float uNoisePower;
uniform int uFrequency;
uniform int uResolution;


// NOISE
float noise2_(vec2 p) {
	vec2 f = fract(p);
	p = floor(p);
	float v = p.x + p.y * 1000.0;
	vec4 r = vec4(v, v + 1.0, v + 1000.0, v + 1001.0);
	r = fract(10000.0 * sin(r * .001));
	f = f * f * (3.0 - 2.0 * f);
	return 2.0 * (mix(mix(r.x, r.y, f.x), mix(r.z, r.w, f.x), f.y)) - 1.0;
}

float vertexHeight(vec2 v) {
	vec2 st = vec2(v.x + uNoiseOffset.x, v.y + uNoiseOffset.y) * uNoiseScale;
	vec2 pos = vec2(st * uNoisePower);
	// fractal noise
	float h = uStartHeight;
	float w = uWeight;
	float m = uMult;
	for(int i = 0; i < uFrequency; ++i)
	{
		h += w * noise2_(pos * m);
		w *= 0.5;
		m *= 2.0;
	}
	return h / uTerrainElevation;
}

// NORMALES
vec3 computeNormalTri(vec3 A, vec3 B, vec3 C) {
	return normalize(cross(B - A, C - A));
}

vec3 computeNormal(vec3 pos) {
	float step = 1.f / float(uResolution - 1);

	// Get the 2D position of neighboring left, top, right, bottom, top-left and bottom-right vertices
	vec2 l2d = vec2(pos.x - step, pos.z);
	vec2 t2d = vec2(pos.x, pos.z - step);
	vec2 r2d = vec2(pos.x + step, pos.z);
	vec2 b2d = vec2(pos.x, pos.z + step);
	vec2 tl2d = vec2(pos.x - step, pos.z - step);
	vec2 br2d = vec2(pos.x + step, pos.z + step);
	
	// Get the 3D position of these 6 neighbors with the procedurale height
	vec3 l = vec3(l2d.x, vertexHeight(l2d), l2d.y);
	vec3 t = vec3(t2d.x, vertexHeight(t2d), t2d.y);
	vec3 r = vec3(r2d.x, vertexHeight(r2d), r2d.y);
	vec3 b = vec3(b2d.x, vertexHeight(b2d), b2d.y);
	vec3 tl = vec3(tl2d.x, vertexHeight(tl2d), tl2d.y);
	vec3 br = vec3(br2d.x, vertexHeight(br2d), br2d.y);
	
	// Compute the normal of the six neighboring triangles
	vec3 n1 = computeNormalTri(pos, l, tl);
	vec3 n2 = computeNormalTri(pos, tl, t);
	vec3 n3 = computeNormalTri(pos, t, r);
	vec3 n4 = computeNormalTri(pos, r, br);
	vec3 n5 = computeNormalTri(pos, br, b);
	vec3 n6 = computeNormalTri(pos, b, l);
	
	// Compute the normal based on the 6 neighbor's triangle normals
	vec3 normal = normalize(n1 + n2 + n3 + n4 + n5 + n6);
	
	return -normal;
}


// MAIN PROGRAM
void main() {
	v_texcoord = a_texcoord;
	// get the normal in view space
	v_norm = uMVnormalMatrix * normales_in;

	// apply noise
	float height = vertexHeight(vec2(position_in.xz));
	vec3 new_pos = vec3(position_in.x, height, position_in.z); // after noise, stored in "new_pos"

	// get the position in view space
	vec4 viewPos = uViewMatrix * uModelMatrix * vec4(new_pos, 1.0);
	v_pos = viewPos.xyz;

	// send to fragment, height, normals
	v_height = height;
	v_norm = uMVnormalMatrix * computeNormal(new_pos);

	// - write position with matrix transformations into screen space
	gl_Position = uProjectionMatrix * viewPos;
}

