#version 300 es
precision highp float;

uniform sampler2D fbo1;
uniform sampler2D fbo2;

uniform float u_FoV;
uniform float u_step;
uniform vec3 u_cloudColor;
uniform float u_opacity;
uniform float u_width;
uniform float u_height;
uniform mat4 u_modelViewInv;
uniform bool u_show_coordinate;

out vec4 o_frag;

uniform sampler2D u_tex;

void main() {
	vec2 texelCoord = gl_FragCoord.xy;
	vec2 value = texelCoord / vec2(u_width, u_height);

	vec2 screenPosition = (value * 2.0 - 1.0) ;

	float aspectRatio = u_width / u_height;

	vec3 rayOrigin = vec3(0.0);
	vec3 rayDirection = normalize(vec3(screenPosition * tan(u_FoV / 2.0) * vec2(aspectRatio, 1.0), -1.0));

	float tEntry = texture(fbo1, value).x * 2.0;
	float tExit = texture(fbo2, value).x * 2.0;

	vec4 finalColor = vec4(0.0);
	float final_opacity = 1.0 - pow(1.0 - u_opacity, u_step);

	vec3 color_multiplier = vec3(u_step / 120.0);
	vec3 i_pos = tEntry * rayDirection;
	vec3 i_dir = u_step * rayDirection;
	for(float t = tEntry ; t < tExit ; t += u_step) {
		//vec3 samplingPosition = rayOrigin + t * rayDirection;
		//vec3 samplingPosition = vec3(u_modelViewInv * vec4(i_pos, 1.0));
		
		// Coordinates
		vec3 c = vec3(u_modelViewInv * vec4(i_pos, 1.0));
		vec3 sample3d = vec3(0.0);

		// Circle
		//vec3 sample3d = vec3(0.0);
		//if((length(c)) < 0.2) {
		//	sample3d = vec3(256.0);
		//}

		vec3 cloud = texture(u_tex, vec2(c.x, c.z) + 0.5).rgb * texture(u_tex, vec2(c.x, c.y) + 0.5).rgb;
		//vec3 cloud = texture(u_tex, vec2(c.x, c.z)/2.0 + 0.5).rgb;
		cloud *= max(0.0, (-c.y * c.y * 8.0) + 1.0);
		cloud *= u_cloudColor;

		sample3d = cloud * 256.0;

		if(u_show_coordinate) {
			sample3d += (c + vec3(0.5)) * 128.0;
			sample3d *= 0.5;
		}

		//vec4 sample3d = vec4(0.0, 255.0, 1.0, 1.0);
		i_pos += i_dir;

		//sample3d.rgb *= u_cloudColor;
		
		finalColor.a += final_opacity; // * (1 - finalColor.a);
		finalColor.rgb += sample3d;
		
		//finalColor.rgb += u_cloudColor * u_step / 1.0;

		//finalColor.rgb += samplingPosition * u_step / 1.0;
		//finalColor.rgb = samplingPosition;

	}

	finalColor.rgb *= color_multiplier;

	//finalColor.r = 1.0;
	
	o_frag = finalColor;
}