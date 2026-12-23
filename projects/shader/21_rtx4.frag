#version 300 es
precision highp float;
#define M_PI 3.14159265359
#define epsilon 0.001

uniform sampler2D u_previous;
uniform samplerCube TU;
uniform vec2 iResolution;
uniform vec3 origin;
uniform vec3 oz;
uniform vec3 ox;
uniform vec3 oy;
uniform vec3 light_pos;
uniform int u_accumulation;
uniform int u_frame;
uniform float u_ambient;
uniform float u_light_intensity;
uniform float u_reflection_roughness;
uniform int u_bounces;
uniform float u_transparency;
uniform int u_NBR;
uniform float u_fov;

out vec3 o_frag;

// O = ray origin point
// r = ray direction vector
// C = center point
// s = radius (size)

vec3 ip=vec3(0.0,0.0,0.0);
vec3 ino=vec3(0.0,0.0,0.0);
int iobj=0,nobj=0,obj=0;
float imirr=0.0;
float sdelta=0.0;
vec3 color_amb = vec3(0.3,0.35,0.4);
vec3 color_diff = vec3(1.0);
vec3 color_spec = vec3(0.8,0.8,0.8);
float Ns = 10.0;
float len;

float crossTri(vec3 O,vec3 r,vec3 A,vec3 B,vec3 C){vec3 AB=B-A,AC=C-A,v1=cross(r,AC);float d=dot(AB,v1);if(abs(d)<1e-6)return -1.0;d=1.0/d;vec3 v2=O-A;float u=dot(v2,v1)*d;if(u<0.0||u>1.0)return -1.0;vec3 v3=cross(v2,AB);float v=dot(r,v3)*d;if(v<0.0||u+v>1.0)return -1.0;float t=dot(AC,v3)*d;return(t>0.0)?t:-1.0;}
float crossQuad(vec3 O,vec3 r,vec3 A,vec3 U,vec3 V){vec3 B=A+U,C=A+V,D=A+U+V;float t1=crossTri(O,r,A,B,C),t2=crossTri(O,r,B,D,C);return t1>0.0?t1:t2;}
float crossSphere(vec3 O,vec3 r,vec3 C,float s){vec3 d=O-C;float b=dot(d,r),c=dot(d,d)-s*s,h=b*b-c;return h<0.0?-1.0:-b-sqrt(h);}
float crossCylinder(vec3 O,vec3 r,vec3 A,float h,float s){vec2 O2=O.xz-A.xz,r2=r.xz;float tf=-1.0,a=dot(r2,r2),b=2.0*dot(O2,r2),c=dot(O2,O2)-s*s,d=b*b-4.0*a*c;if(d>=0.0){float s=sqrt(d),a2=2.0*a,t1=(-b-s)/a2,t2=(-b+s)/a2;for(int i=0;i<2;i++){float t=(i==0)?t1:t2;if(t>0.0){float z=O.y+t*r.y;if(z>=A.y&&z<=A.y+h) {if(tf<0.0||t<tf)tf=t;}}}}return tf;}

bool check(float t){nobj+=1;if(t>0.0&&(t<len||len<0.0)&&(obj!=nobj||t>epsilon)){iobj=nobj;len=t;return true;}return false;}

bool Tri(vec3 O,vec3 r,vec3 A,vec3 B,vec3 C){float t=crossTri(O,r,A,B,C);if(check(t)){ip=O+t*r;ino=normalize(cross(B-A,C-A));return true;}return false;}
bool Quad(vec3 O,vec3 r,vec3 A,vec3 U,vec3 V){float t=crossQuad(O,r,A,U,V);if(check(t)){ip=O+t*r;ino=normalize(cross(U,V));return true;}return false;}
bool Sphere(vec3 O,vec3 r,vec3 C,float s){float t=crossSphere(O,r,C,s);if(check(t)){ip=O+t*r;ino=normalize(ip-C);return true;}return false;}
bool Cylinder(vec3 O,vec3 r,vec3 A,float h,float s){float t=crossCylinder(O,r,A,h,s);if(check(t)){ip=O+t*r;ino=normalize(vec3(ip.x-A.x,0.0,ip.z-A.z));return true;}return false;}

float intersectScene(vec3 O, vec3 r)
{
	len = -1.0;
	nobj = 0;

	if(Sphere(O, r, vec3(0.25,0.25,0.0), 0.25)) {
		/*color_diff = vec3(
			1.0,
			(sin(dot(ino,vec3(0.0,1.0,0.0))*32.0)+1.0)/4.0,
			(sin(dot(ino,vec3(0.0,1.0,0.0))*32.0)+1.0)/4.0
		);*/
		color_diff = vec3(0.6);
		color_spec = vec3(2.0);
		Ns = 20.0;
		imirr=0.2*u_transparency;
		sdelta = 0.01;
	}

	if(Sphere(O, r, vec3(-0.375, 0.4375, -0.25), 0.1875)) {
		//color_diff = vec3(0.9,0.6,0.3);
		//imirr=0.2;
		color_diff = vec3(0.9,0.6,0.3);
		color_spec = vec3(2.0);
		Ns = 500.0;
		imirr=0.2*u_transparency;
		sdelta = 0.01;
	}

	if(Quad(O, r, vec3(-0.75, 0.0, 0.75), vec3(1.5, 0.0, 0.0), vec3(0.0, 0.0, -1.5))) {
		color_diff = vec3(0.2,0.6,0.3);
		color_spec = vec3(1.0,1.0,1.0);
		Ns = 5.0;
		imirr=0.3*u_transparency;
		sdelta = 0.04;
	}

	if(Cylinder(O, r, vec3(-0.375, 0.0, 0.5), 0.75, 0.175)) {
		color_diff = vec3(0.2,0.3,0.8);
		color_spec = vec3(0.0,0.0,0.0);
		imirr=0.0;
		sdelta = 0.0;
	}
	
	vec3 pos = vec3(-0.25,0.0,0.0);
	vec3 U = vec3(0.3125, 0.0, -0.25);
	vec3 V = vec3(-0.25,0.0,-0.3125);
	vec3 W = vec3(0.0,0.25,0.0);
	vec3 col = vec3(0.7,0.73,0.76);
	if(Quad(O, r, pos, U, W)) {
		color_diff = col;
		color_spec = vec3(0.0,0.0,0.0);
		imirr=0.0;
		sdelta = 0.0;
	}
	if(Quad(O, r, pos, V, W)) {
		color_diff = col;
		color_spec = vec3(0.0,0.0,0.0);
		imirr=0.0;	
		sdelta = 0.0;
	}
	if(Quad(O, r, pos+V, U, W)) {
		color_diff = col;
		color_spec = vec3(0.0,0.0,0.0);
		imirr=0.0;	
		sdelta = 0.0;
	}
	if(Quad(O, r, pos+U, V, W)) {
		color_diff = col;
		color_spec = vec3(0.0,0.0,0.0);
		imirr=0.0;	
		sdelta = 0.0;
	}
	if(Quad(O, r, pos+vec3(0.0,0.25,0.0), U, V)) {
		color_diff = col;
		color_spec = vec3(0.0,0.0,0.0);
		imirr=0.0;
		sdelta = 0.0;
	}
	
	return len;
}

vec3 lightU = vec3(0.4,0.0,0.0);
vec3 lightV = vec3(0.0, 0.4, 0.0);

float seed = 0.0;
float hash12(vec2 st) { return fract(sin(dot(st.xy, vec2(12.9898, 78.233))) * 43758.5453123); }
float random() { seed += M_PI; return hash12(gl_FragCoord.xy + vec2(seed, fract(float(u_frame)*0.01))); }

vec3 randdir(vec3 no, float dd)
{
	vec3 up = abs(no.z) < 0.999 ? vec3(0.0, 0.0, 1.0) : vec3(1.0, 0.0, 0.0);
	vec3 t = normalize(cross(up, no));
	vec3 b = cross(no, t);
	float phi = 2.0 * M_PI * random();
	float theta = acos(1.0-random()*dd);
	vec3 rdir=vec3(cos(phi)*sin(theta),sin(phi)*sin(theta),cos(theta));
	return normalize( t * rdir.x + b * rdir.y + no * rdir.z );
}
vec3 randdir2(vec3 no)
{
	vec3 up = abs(no.z) < 0.999 ? vec3(0.0, 0.0, 1.0) : vec3(1.0, 0.0, 0.0);
	vec3 t = normalize(cross(up, no));
	vec3 b = cross(no, t);
	float phi = 2.0 * M_PI * random();
	float theta = 0.5*acos(1.0-2.0*random());
	vec3 rdir=vec3(cos(phi)*sin(theta),sin(phi)*sin(theta),cos(theta));
	return normalize( t * rdir.x + b * rdir.y + no * rdir.z );
}
vec3 shading(vec3 ro, vec3 rd, vec3 L)
{
	vec3 fout = vec3(0.0);
	vec3 E = -rd;
	float lamb = dot(ino,L);
	//float intensity = 1.0;
	if (lamb>0.0)
	{
		vec3 H = normalize(L+E);
		float spec = Ns==0.0 ? 0.0 : pow( max(dot(H,ino), 0.0), Ns);
		//fout = (color_diff+color_spec*spec)*lamb;
		//fout = min((color_diff+color_spec*spec)*(lamb*intensity),vec3(1.0));
		fout = (color_diff+color_spec*spec)*lamb;
	}
	return fout;
}
vec3 shading2(vec3 ro, vec3 rd, vec3 L)
{
	vec3 fout = vec3(0.0,0.0,0.0);
	vec3 E = -rd;
	float lamb = dot(ino,L);
	if (lamb>0.0)
	{
		vec3 H = normalize(L+E);
		float spec = Ns==0.0 ? 0.0 : pow( max(dot(H,ino), 0.0), Ns);
		fout =  (color_diff+color_spec*spec);
	}
	return fout;
}

void main()
{
	vec2 coord = gl_FragCoord.xy / iResolution.xy;

    color_amb *= u_ambient;

	//int v_r = u_frame*64;
	//seed = hash(uvec2(uint(v_r + int(gl_FragCoord.x)),uint(v_r + int(gl_FragCoord.y))));

	vec3 fragcol = vec3(0.0);
	for (int i=0; i<u_NBR; i++)
	{
	for (int j=0; j<u_NBR; j++)
	{
	// coordonnées normalisées entre -1 et 1
	vec2 pix = vec2(random()-0.5,random()-0.5);
    vec2 uv = 2.0*(gl_FragCoord.xy + pix - 0.5 * iResolution.xy) / iResolution.xy;
    uv.x *= iResolution.x / iResolution.y;

    // origine et direction du rayon
    vec3 ro = origin;      // origine caméra
    vec3 rd = normalize(u_fov*2.0*oz+ox*uv.x+oy*uv.y); // direction rayon

    // intersection
    float t = intersectScene(ro, rd);

    if (t > 0.0) {
		obj = iobj;
		if (dot(rd,ino)>0.0) ino=-ino;
		vec3 norm = ino;
		vec3 pos = ip;
		float wspec=imirr;
		vec3 refl;
		vec3 pathcol;
		if (random()<wspec) // speculair ou diffus
			{
			refl = randdir(reflect(rd,norm),sdelta);
			color_diff=vec3(0);
			pathcol = 20.0*shading(ro, rd, refl)/wspec*sdelta;
			}
		else
			{
			refl = randdir2(norm); 
			color_spec=vec3(0.0);
			pathcol = 1.5*shading2(ro, rd, refl)/(1.0-wspec);
			}		 
		float lambda = 0.0;
		while (lambda<0.8)
		{
			vec3 rpos = pos+epsilon*refl;
			float lmirr = intersectScene(rpos, refl);
			if (lmirr>0.0)
			{
				obj = iobj;
				rd = refl;
				if (dot(rd,ino)>0.0) ino=-ino;
				norm = ino;
				pos = ip; 
				vec3 nrefl = randdir2(norm);		 
				lambda = random();
				if (lambda<0.8) pathcol *= shading2(rpos, refl, nrefl)/0.8;
				else pathcol = vec3(0.0,0.0,0.0);
				refl=nrefl;
			}
			else 
			{
				pathcol *= texture(TU, -refl).rgb * u_ambient;
				lambda = 1.0;
			}
		}
		fragcol += pathcol;
	}	
	else
	{
		//fragcol += texture(TU, -yReverse(rd)).rgb;
		fragcol += texture(TU, rd).rgb * u_ambient;
	}

	}
	}
	o_frag = fragcol*(1.0/float(u_NBR*u_NBR));
	

	// accumulation
	o_frag.rgb = (float(u_accumulation) * texture(u_previous, coord).rgb + o_frag.rgb) / float(u_accumulation + 1);
}