#version 300 es
precision highp float;

layout(location = 0) in vec3 a_position;
layout(location = 1) in vec3 a_normal;
layout(location = 2) in vec2 a_texcoord;

uniform mat4 u_world;
uniform mat4 u_proj_view;
uniform mat4 u_nWorld;
uniform float u_cloud_position;

out vec3 v_position;
out vec3 v_normal;
out vec2 v_texcoord;
out vec2 v_texcoord_cloud;

void main()
{
	vec4 world_pos = u_world * vec4(a_position, 1.0);
	v_position = vec3(world_pos);
	v_normal = vec3(u_nWorld * vec4(a_normal, 1.0));
	v_texcoord = a_texcoord;
	v_texcoord_cloud = vec2(a_texcoord.x + u_cloud_position, a_texcoord.y);
	gl_Position = u_proj_view * world_pos;
}