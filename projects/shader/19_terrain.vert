#version 300 es

layout(location = 0) in vec3 position_in;
layout(location = 1) in vec2 a_texcoord;

uniform mat4 u_proj_view;
uniform int uResolution;
uniform float uTerrainElevation;
uniform vec2 uNoiseOffset;
uniform vec2 uNoiseScale;
uniform float uStartHeight;
uniform float uWeight;
uniform float uMult;
uniform int uFrequency;
uniform float uNoisePower;
// uniform vec4 uWaterPlane;
uniform float u_waterLevel;
uniform bool u_clipPlane;

out vec4 w_position;
out vec3 w_normal;
out float height;
out vec2 v_texcoord;

// 2d Noise (http://shadertoy.wikia.com/wiki/Noise)
float noise2_(vec2 p)
{
    vec2 f = fract(p);
    p = floor(p);
    float v = p.x + p.y * 1000.0;
    vec4 r = vec4(v, v + 1.0, v + 1000.0, v + 1001.0);
    r = fract(10000.0 * sin(r * .001));
    f = f * f * (3.0 - 2.0 * f);
    return 2.0 * (mix(mix(r.x, r.y, f.x), mix(r.z, r.w, f.x), f.y)) - 1.0;
}

float vertexHeight(vec2 v)
{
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

vec3 computeNormalTri(vec3 A, vec3 B, vec3 C)
{
    return normalize(cross(B - A, C - A));
}

vec3 computeNormal(vec3 pos)
{
    float step = 1.f / float(uResolution - 1);

	// Compute the normal based on the 6 neighbor's triangle normals
	vec2 l2d = vec2(pos.x - step, pos.z);
	vec2 t2d = vec2(pos.x, pos.z - step);
	vec2 r2d = vec2(pos.x + step, pos.z);
	vec2 b2d = vec2(pos.x, pos.z + step);
	vec2 tl2d = vec2(pos.x - step, pos.z - step);
	vec2 br2d = vec2(pos.x + step, pos.z + step);

	vec3 l = vec3(l2d.x, vertexHeight(l2d), l2d.y);
	vec3 t = vec3(t2d.x, vertexHeight(t2d), t2d.y);
	vec3 r = vec3(r2d.x, vertexHeight(r2d), r2d.y);
	vec3 b = vec3(b2d.x, vertexHeight(b2d), b2d.y);
	vec3 tl = vec3(tl2d.x, vertexHeight(tl2d), tl2d.y);
	vec3 br = vec3(br2d.x, vertexHeight(br2d), br2d.y);

	vec3 n1 = computeNormalTri(pos, l, tl);
	vec3 n2 = computeNormalTri(pos, tl, t);
	vec3 n3 = computeNormalTri(pos, t, r);
	vec3 n4 = computeNormalTri(pos, r, br);
	vec3 n5 = computeNormalTri(pos, br, b);
	vec3 n6 = computeNormalTri(pos, b, l);

	vec3 normal = normalize(n1 + n2 + n3 + n4 + n5 + n6);
	return -normal;
}

void main()
{
	v_texcoord = a_texcoord;
    height = vertexHeight(position_in.xz/2.0);
    //if(u_clipPlane == true) { height += u_waterLevel; }
	vec3 pos = vec3(position_in.x, height*2.0, position_in.z);
	vec4 worldPos = vec4(pos, 1.f);

    w_position = worldPos;
    //w_normal = - (computeNormal(pos));
    w_normal = vec3(0.0, -1.0, 0.0);

    gl_Position = u_proj_view * worldPos;
}