#version 300 es

layout(location = 0) in vec3 position_in;
layout(location = 1) in vec2 texPos_in;

uniform mat4 u_proj_view;
uniform float uWaterLevel;

out vec3 v_pos;
out vec4 clipSpace;
out vec2 v_texcoord;

void main()
{
    vec4 Po4 = vec4(position_in.x, uWaterLevel, position_in.y, 1.f);

    Po4 = vec4(position_in, 1.0);
    Po4.y = uWaterLevel;


    v_pos = Po4.xyz;

    vec4 Po4Clip = u_proj_view * Po4;

    gl_Position = Po4Clip;

    //gl_Position = vec4(position_in, 1.0);

    v_texcoord = texPos_in;

    clipSpace = Po4Clip;

}