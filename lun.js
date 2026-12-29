const viewport=document.querySelector("#viewport"),
gl=viewport.getContext("webgl2"),

PI = 3.1415926535897932,
TWO_PI = 6.28318530718,
RAD_TO_DEG = 57.2957795131,
DEG_TO_RAD = 0.01745329251,

lun={
start(){var max_textures=lun.TEXTURES_TO_LOAD[0];var max_files=lun.FILES_TO_LOAD[0];var max_all=max_textures+max_files;const loading_bar=document.querySelector("#bar");const loading_img=document.querySelector("#loading");if(max_all > 0){if(lun.DEBUG){console.log("Files to load:"+(lun.TEXTURES_TO_LOAD[0]+lun.FILES_TO_LOAD[0]))}loading_img.style.opacity=1;loading_bar.style.opacity=1;}else{loading_img.style.opacity=0;loading_bar.style.opacity=0;}document.querySelector(".gui").style.opacity=0;function loading(){if(lun.TEXTURES_TO_LOAD[0]+lun.FILES_TO_LOAD[0]> 0){var percent=Math.floor((max_all-lun.TEXTURES_TO_LOAD[0]-lun.FILES_TO_LOAD[0])/max_all*100);loading_bar.children[0].style.width=percent+"%";requestAnimationFrame(loading);}else{loading_bar.children[0].style.width="100%";loading_img.style.opacity=0;loading_bar.style.opacity=0;setTimeout(function(){loading_img.style.display="none";loading_bar.style.display="none";},300);document.querySelector(".gui").style.opacity=1;requestAnimationFrame(main);}}function main(){init();draw();}requestAnimationFrame(loading);},
update(){var t=Date.now();lun.frame_time=(t-lun.timestamp)/1000.0;if(lun.frame_time > 1){lun.frame_time=1;}lun.fps=parseInt(1.0/lun.frame_time);lun.timestamp=t;lun.width=viewport.clientWidth;lun.height=viewport.clientHeight;if(viewport.width !==lun.width||viewport.height !==lun.height){viewport.width=lun.width;viewport.height=lun.height;}},
width:1920,
height:1080,
timestamp:Date.now(),
fps:0,
frame_time:0,
TEXTURES_TO_LOAD:[0],
FILES_TO_LOAD:[0],
DEBUG:false,
},

curv={
smoothStep(x){var x2=x*x;return 3*x2-(2*x2*x)},
smoothStep2(x){var x3=x*x*x;return 6*x3*x*x-(15*x3*x)+(10*x3)},
smoothStep3(x){var x3=x*x*x;return -20*x3*x3*x+(70*x3*x3)-(84*x3*x*x)+(35*x3*x)},
smooth(x){var s=Math.floor(x*2),y=x-1;return 2*x*x*(1-s)+(-2*y*y+1)*s},//2x^2 , -2(x-1)^2 +1
smooth2(x){var s=Math.floor(x*2),y=x-1;return 5*x*x*x*(1-s)+(4*y*y*y+1)*s},//5x^3 , 4(x-1)^3 +1
smooth3(x){var s=Math.floor(x*2),y=x-1;return 16*x*x*x*x*x*(1-s)+(16*y*y*y*y*y+1)*s},//16x^5 , 16(x-1)^5 +1
easeIn(x){return x*x}, 
easeOut(x){x--;return 1-(x*x)},
},

v1={
mix(s,e,i){return(s*(1-i))+(e*i)},
},

v2={
mix(s,e,i){return[s[0]*(1-i)+(e[0]*i),s[1]*(1-i)+(e[1]*i)]},
add(v,w){return[v[0]+w[0],v[1]+w[1]]},
substract(v,w){return[v[0]-w[0],v[1]-w[1]]},
multiply(v,w){return[v[0]*w[0],v[1]*w[1]]},
divide(v,w){return[v[0]/w[0],v[1]/w[1]]},
length(v){return Math.sqrt(v[0]*v[0]+v[1]*v[1])},
copy(v,w){v[0]=w[0];v[1]=w[1]},
},

v3={
from_v4(v){return[v[0],v[1],v[2]]},
mix(s,e,i){return[s[0]*(1-i)+(e[0]*i),s[1]*(1-i)+(e[1]*i),s[2]*(1-i)+(e[2]*i)]},
add(v,w){return[v[0]+w[0],v[1]+w[1],v[2]+w[2]]},
add_v1(v,w){return[v[0]+w,v[1]+w,v[2]+w]},
substract(v,w){return[v[0]-w[0],v[1]-w[1],v[2]-w[2]]},
multiply(v,w){return[v[0]*w[0],v[1]*w[1],v[2]*w[2]]},
multiply_v1(v,w){return[v[0]*w,v[1]*w,v[2]*w]},
divide(v,w){return[v[0]/w[0],v[1]/w[1],v[2]/w[2]]},
cross(v,w){return[v[1]*w[2]-v[2]*w[1],v[2]*w[0]-v[0]*w[2],v[0]*w[1]-v[1]*w[0]]},
dot(v,w){return v[0]*w[0]+v[1]*w[1]+v[2]*w[2]},
normalize(v){var l=Math.sqrt(v[0]*v[0]+v[1]*v[1]+v[2]*v[2]);if(l>0.00001){return[v[0]/l,v[1]/l,v[2]/l]}else{return[0, 0, 0]}},
length(v){return Math.sqrt(v[0]*v[0]+v[1]*v[1]+v[2]*v[2])},
copy(v,w){v[0]=w[0];v[1]=w[1];v[2]=w[2]},
},

v4={
from_v3(v,a){return[v[0],v[1],v[2],a]},
mix(s,e,i){return[s[0]*(1-i)+(e[0]*i),s[1]*(1-i)+(e[1]*i),s[2]*(1-i)+(e[2]*i),s[3]*(1-i)+(e[3]*i)]},
add(v,w){return[v[0]+w[0],v[1]+w[1],v[2]+w[2],v[3]+w[3]]},
substract(v,w){return[v[0]-w[0],v[1]-w[1],v[2]-w[2],v[3]-w[3]]},
multiply(v,w){return[v[0]*w[0],v[1]*w[1],v[2]*w[2],v[3]*w[3]]},
multiply_v1(v,w){return[v[0]*w,v[1]*w,v[2]*w,v[3]*w]},
divide(v,w){return[v[0]/w[0],v[1]/w[1],v[2]/w[2],v[3]/w[3]]},
copy(v,w){v[0]=w[0];v[1]=w[1];v[2]=w[2];v[3]=w[3]},
},

quat={ // Warning : I choose quaternion to be "scalar-last" : XYZW
	identity()
	{
		return [0, 0, 0, 1];
	},
	multiply(v,w) // quat, quat
	{
		// standard Hamilton product
		var c = v3.cross(v, w);
		return [
			v[3]*w[0] + w[3]*v[0] + c[0], 
			v[3]*w[1] + w[3]*v[1] + c[1], 
			v[3]*w[2] + w[3]*v[2] + c[2],
			v[3]*w[3] - v3.dot(v, w),
		];
	},
	multiply_v3(q,v) // quat, v3
	{
		uv = v3.cross(q, v);
		uuv = v3.cross(q, uv);
		return v3.add(v, v3.multiply_v1(v3.add(v3.multiply_v1(uv, q[3]), uuv), 2));
	},
	axisRotation(a,v) // radian, v3
	{
		var h = a * .5; // half angle
		var s = Math.sin(h);
		var w = Math.cos(h);
		return [v[0] * s, v[1] * s, v[2] * s, w];
	},
	inverse(q)
	{
		norm_sq = q[0]*q[0]+q[1]*q[1]+q[2]*q[2]+q[3]*q[3];
		// Prevent division by zero for a zero-quaternion
		if (norm_sq == 0.0) {
			return quat.identity();
		}
		inv_norm_sq = 1.0 / norm_sq;
		return [
			-q[0] * inv_norm_sq,
			-q[1] * inv_norm_sq,
			-q[2] * inv_norm_sq,
			q[3] * inv_norm_sq
		];
	},
	/**
	 * Normalized Linear Interpolation (NLERP) between two unit quaternions.
	 * @param s - Start unit quaternion XYZW
	 * @param e - End unit quaternion XYZW
	 * @param i - Interpolation factor in [0, 1]
	 * @returns Interpolated unit quaternion XYZW
	 */
	nlerp(s,e,i)
	{
		var x2 = e[0], y2 = e[1], z2 = e[2], w2 = e[3];

		// Shortest-path check: flip q2 if in the opposite hemisphere
		const dot = s[0] * x2 + s[1] * y2 + s[2] * z2 + s[3] * w2;
		if (dot < 0)
		{
			x2 = -x2;
			y2 = -y2;
			z2 = -z2;
			w2 = -w2;
		}

		// Linearly interpolate components
		const mi = 1 - i;
		const x = mi * s[0] + i * x2;
		const y = mi * s[1] + i * y2;
		const z = mi * s[2] + i * z2;
		const w = mi * s[3] + i * w2;

		// Normalize onto the unit hypersphere
		const l = x * x + y * y + z * z + w * w;
		if (l < 1e-12) {
			// Fallback if 's' and 'e' are exact opposites (180° apart with dot == 0)
			return [s[0], s[1], s[2], s[3]];
		}

		const il = 1 / Math.sqrt(l);
		return [x * il, y * il, z * il, w * il];
	},
},

spherical={
	/**
	 * Converts a quaternion into azimuth and elevation (with Y-up convention for Lun Engine).
	 * It will perform an intermediate conversion into an unit direction vector [x, y, z].
	 * @param q - Unit quaternion XYZW
	 * @returns Angles in radians
	 */
	from_quat(q)
	{
		// Convert quaternion into unit direction vector (with identity Z positive)
		// Warning : we need to inverse quaternion because spherical coordinates are camera-matrix based, not view-matrix based
		var v = quat.multiply_v3(quat.inverse(q), [0, 0, 1]);

		// Retrieve spherical coordinates from unit direction vector
		return [
			-Math.atan2(v[0], v[2]), // Azimuth
			Math.asin(v[1]) // Elevation
		];
	},
},

m3={
identity(){return[1,0,0,0,1,0,0,0,1]},
from_m4(m){return[m[0],m[1],m[2],m[4],m[5],m[6],m[8],m[9],m[10]]},
translation(x,y){return[1,0,0,0,1,0,x,y,1]},
translate(m,x,y){return m3.multiply(m,m3.translation(x,y))},
rotation(a){var c=Math.cos(a),s=Math.sin(a);return[c,-s,0,s,c,0,0,0,1]},
rotate(m,a){return m3.multiply(m,m3.rotation(a))},
scaling(x,y){return[x,0,0,0,y,0,0,0,1]},
scale(m,x,y){return m3.multiply(m,m3.scaling(x,y))},
multiply(a,b){return[b[0]*a[0]+b[1]*a[3]+b[2]*a[6],b[0]*a[1]+b[1]*a[4]+b[2]*a[7],b[0]*a[2]+b[1]*a[5]+b[2]*a[8],b[3]*a[0]+b[4]*a[3]+b[5]*a[6],b[3]*a[1]+b[4]*a[4]+b[5]*a[7],b[3]*a[2]+b[4]*a[5]+b[5]*a[8],b[6]*a[0]+b[7]*a[3]+b[8]*a[6],b[6]*a[1]+b[7]*a[4]+b[8]*a[7],b[6]*a[2]+b[7]*a[5]+b[8]*a[8]]},
multiply_v3(m,v){var d=[];for(var i=0;i<3;++i){d[i]=0.;for(var j=0;j<3;++j){d[i]+=v[j]*m[j*3+i]}}return d},
projection(w,h){return[2/w,0,0,0,-2/h,0,-1,1,1]},
copy(m,n){for(var i=0;i<9;i++)m[i]=n[i]},
},

m4={
identity(){return[1,0,0,0,0,1,0,0,0,0,1,0,0,0,0,1]},
from_m3(m){return[m[0],m[1],m[2],0,m[3],m[4],m[5],0,m[6],m[7],m[8],0,0,0,0,1]},
	/**
	 * Converts a unit quaternion XYZW into a 4x4 column-major rotation matrix.
	 * @param q - Unit quaternion XYZW
	 * @returns 4x4 column-major matrix
	 */
	from_quat(q)
	{
		const x = q[0];
		const y = q[1];
		const z = q[2];
		const w = q[3];
		const xx = x * x;
		const yy = y * y;
		const zz = z * z;
		const xy = x * y;
		const xz = x * z;
		const yz = y * z;
		const wx = w * x;
		const wy = w * y;
		const wz = w * z;
		return [
			1 - 2 * (yy + zz), 2 * (xy + wz), 2 * (xz - wy), 0,
			2 * (xy - wz), 1 - 2 * (xx + zz), 2 * (yz + wx), 0,
			2 * (xz + wy), 2 * (yz - wx), 1 - 2 * (xx + yy), 0,
			0, 0, 0, 1
		];
	},
skybox(m){return[m[0],m[1],m[2],0,m[4],m[5],m[6],0,m[8],m[9],m[10],0,0,0,0,1]},
translation(x,y,z){return[1,0,0,0,0,1,0,0,0,0,1,0,x,y,z,1]},
xyzTranslation(v){return[1,0,0,0,0,1,0,0,0,0,1,0,v[0],v[1],v[2],1]},
xRotation(a){var c=Math.cos(a),s=Math.sin(a);return[1,0,0,0,0,c,s,0,0,-s,c,0,0,0,0,1]},
yRotation(a){var c=Math.cos(a),s=Math.sin(a);return[c,0,-s,0,0,1,0,0,s,0,c,0,0,0,0,1]},
zRotation(a){var c=Math.cos(a),s=Math.sin(a);return[c,s,0,0,-s,c,0,0,0,0,1,0,0,0,0,1]},
scaling(x,y,z){return[x,0,0,0,0,y,0,0,0,0,z,0,0,0,0,1]},
xyzScaling(a){return[a,0,0,0,0,a,0,0,0,0,a,0,0,0,0,1]},
multiply(a,b){return[b[0]*a[0]+b[1]*a[4]+b[2]*a[8]+b[3]*a[12],b[0]*a[1]+b[1]*a[5]+b[2]*a[9]+b[3]*a[13],b[0]*a[2]+b[1]*a[6]+b[2]*a[10]+b[3]*a[14],b[0]*a[3]+b[1]*a[7]+b[2]*a[11]+b[3]*a[15],b[4]*a[0]+b[5]*a[4]+b[6]*a[8]+b[7]*a[12],b[4]*a[1]+b[5]*a[5]+b[6]*a[9]+b[7]*a[13],b[4]*a[2]+b[5]*a[6]+b[6]*a[10]+b[7]*a[14],b[4]*a[3]+b[5]*a[7]+b[6]*a[11]+b[7]*a[15],b[8]*a[0]+b[9]*a[4]+b[10]*a[8]+b[11]*a[12],b[8]*a[1]+b[9]*a[5]+b[10]*a[9]+b[11]*a[13],b[8]*a[2]+b[9]*a[6]+b[10]*a[10]+b[11]*a[14],b[8]*a[3]+b[9]*a[7]+b[10]*a[11]+b[11]*a[15],b[12]*a[0]+b[13]*a[4]+b[14]*a[8]+b[15]*a[12],b[12]*a[1]+b[13]*a[5]+b[14]*a[9]+b[15]*a[13],b[12]*a[2]+b[13]*a[6]+b[14]*a[10]+b[15]*a[14],b[12]*a[3]+b[13]*a[7]+b[14]*a[11]+b[15]*a[15]]},
multiplyAll(m){var r,i=m.length-1;if(i>0){r=m[i];while(i>0){i--;r=m4.multiply(m[i],r)}}return r},
multiply_v4(m,v){var d=[];for(var i=0;i<4;++i){d[i]=0.;for(var j=0;j<4;++j){d[i]+=v[j]*m[j*4+i]}}return d},
projection(w,h,d){return[2/w,0,0,0,0,-2/h,0,0,0,0,2/d,0,-1,1,0,1,];},
perspective(v,a,n,f){var t=Math.tan(Math.PI*0.5-0.5*v),r=1./(n-f);return[t/a,0,0,0,0,t,0,0,0,0,(n+f)*r,-1,0,0,n*f*r*2,0]},
orthographic(l,r,b,t,n,f){return[2/(r-l),0,0,0,0,2/(t-b),0,0,0,0,2/(n-f),0,(l+r)/(l-r),(b+t)/(b-t),(n+f)/(n-f),1]},
inverse(m){var a0=m[10]*m[15],a1=m[14]*m[11],a2=m[6]*m[15],a3=m[14]*m[7],a4=m[6]*m[11],a5=m[10]*m[7],a6=m[2]*m[15],a7=m[14]*m[3],a8=m[2]*m[11],a9=m[10]*m[3],a10=m[2]*m[7],a11=m[6]*m[3],a12=m[8]*m[13],a13=m[12]*m[9],a14=m[4]*m[13],a15=m[12]*m[5],a16=m[4]*m[9],a17=m[8]*m[5],a18=m[0]*m[13],a19=m[12]*m[1],a20=m[0]*m[9],a21=m[8]*m[1],a22=m[0]*m[5],a23=m[4]*m[1],t0=(a0*m[5]+a3*m[9]+a4*m[13])-(a1*m[5]+a2*m[9]+a5*m[13]),t1=(a1*m[1]+a6*m[9]+a9*m[13])-(a0*m[1]+a7*m[9]+a8*m[13]),t2=(a2*m[1]+a7*m[5]+a10*m[13])-(a3*m[1]+a6*m[5]+a11*m[13]),t3=(a5*m[1]+a8*m[5]+a11*m[9])-(a4*m[1]+a9*m[5]+a10*m[9]),d=1.0/(m[0]*t0+m[4]*t1+m[8]*t2+m[12]*t3);return[d*t0,d*t1,d*t2,d*t3,d*((a1*m[4]+a2*m[8]+a5*m[12])-(a0*m[4]+a3*m[8]+a4*m[12])),d*((a0*m[0]+a7*m[8]+a8*m[12])-(a1*m[0]+a6*m[8]+a9*m[12])),d*((a3*m[0]+a6*m[4]+a11*m[12])-(a2*m[0]+a7*m[4]+a10*m[12])),d*((a4*m[0]+a9*m[4]+a10*m[8])-(a5*m[0]+a8*m[4]+a11*m[8])),d*((a12*m[7]+a15*m[11]+a16*m[15])-(a13*m[7]+a14*m[11]+a17*m[15])),d*((a13*m[3]+a18*m[11]+a21*m[15])-(a12*m[3]+a19*m[11]+a20*m[15])),d*((a14*m[3]+a19*m[7]+a22*m[15])-(a15*m[3]+a18*m[7]+a23*m[15])),d*((a17*m[3]+a20*m[7]+a23*m[11])-(a16*m[3]+a21*m[7]+a22*m[11])),d*((a14*m[10]+a17*m[14]+a13*m[6])-(a16*m[14]+a12*m[6]+a15*m[10])),d*((a20*m[14]+a12*m[2]+a19*m[10])-(a18*m[10]+a21*m[14]+a13*m[2])),d*((a18*m[6]+a23*m[14]+a15*m[2])-(a22*m[14]+a14*m[2]+a19*m[6])),d*((a22*m[10]+a16*m[2]+a21*m[6])-(a20*m[6]+a23*m[10]+a17*m[2]))]},
lookAt(c,t,u){var z=v3.normalize(v3.substract(c,t)),x=v3.normalize(v3.cross(u,z)),y=v3.normalize(v3.cross(z,x));return[x[0],x[1],x[2],0,y[0],y[1],y[2],0,z[0],z[1],z[2],0,c[0],c[1],c[2],1]},
transpose(m){return[m[0],m[4],m[8],m[12],m[1],m[5],m[9],m[13],m[2],m[6],m[10],m[14],m[3],m[7],m[11],m[15]]},
copy(m,n){for(var i=0;i<16;i++)m[i]=n[i]},
},

array={
copy(v,w,n){for(var i=0;i<n;i++)v[i]=w[i]},
};

class Camera{
constructor(){this.player=[0,0,0];this.rotation=quat.identity();this.azimuth=0;this.elevation=0;this.distance=1.5;this.fov=70;this.displayed_player=this.player;this.displayed_rotation=this.rotation;this.displayed_azimuth=0;this.displayed_elevation=0;this.displayed_distance=this.distance;this.displayed_fov=this.fov;this.aspect=16.0/9.0;this.near=0.01;this.far=200.0;this.is_first_person=false;this.is_free_gyro=true;this.is_transition_free_to_ygyro=false;this.animation_speed=20;this.player_speed=2;this.scroll_speed=0.003;this.distance_min=0.2;this.distance_max=8;this.mouse_down=false;this.mouse_lock=false;this.mouse_x=0;this.mouse_y=0;this.key_W=false;this.key_S=false;this.key_A=false;this.key_D=false;this.key_C=false;this.key_space=false;this.key_shift=false;this.key_lalt=false;this.camera_matrix=m4.identity();this.view_matrix=m4.identity();this.proj_matrix=m4.identity();this.position=new Float32Array([0,0,0]);this.target=new Float32Array([0,0,0]);}
moveToCenter(){this.player=[0,0,0];}
moveTo(x,y,z){this.player[0]=x;this.player[1]=y;this.player[2]=z;}
resetRotation(){this.rotation=quat.identity();this.azimuth=0;this.elevation=0;}
rotate(x_angle,y_angle){if(this.is_free_gyro){var inv=quat.inverse(this.rotation);this.rotation=quat.multiply(this.rotation,quat.axisRotation(y_angle,quat.multiply_v3(inv,[1,0,0])));this.rotation=quat.multiply(this.rotation,quat.axisRotation(x_angle,quat.multiply_v3(inv,[0,1,0])));}if(!this.is_free_gyro||this.is_transition_free_to_ygyro){this.elevation+=y_angle;this.azimuth+=x_angle;if(this.azimuth >=180*DEG_TO_RAD){this.azimuth-=360*DEG_TO_RAD;this.displayed_azimuth-=360*DEG_TO_RAD;}if(this.azimuth <-180*DEG_TO_RAD){this.azimuth+=360*DEG_TO_RAD;this.displayed_azimuth+=360*DEG_TO_RAD;}if(this.elevation > 85*DEG_TO_RAD){this.elevation=85*DEG_TO_RAD;}if(this.elevation <-85*DEG_TO_RAD){this.elevation=-85*DEG_TO_RAD;}}if(this.is_transition_free_to_ygyro){this.rotation=quat.multiply(quat.identity(),quat.axisRotation(this.elevation,[1,0,0]));this.rotation=quat.multiply(this.rotation,quat.axisRotation(this.azimuth,[0,1,0]));}}
setDistance(x){this.distance=x}
moveInstantly(){v3.copy(this.displayed_player,this.player);v4.copy(this.displayed_rotation,this.rotation);this.displayed_azimuth=this.azimuth;this.displayed_elevation=this.elevation;this.displayed_distance=this.distance;this.displayed_fov=this.fov;}
set1stPersonMode(){this.is_first_person=true;}
set3rdPersonMode(){this.is_first_person=false;}
setFreeGyroMode(){if(!this.is_free_gyro){this.rotation=quat.multiply(quat.identity(),quat.axisRotation(this.elevation,[1,0,0]));this.rotation=quat.multiply(this.rotation,quat.axisRotation(this.azimuth,[0,1,0]));this.displayed_rotation=this.rotation;this.is_free_gyro=true;}}
setYGyroMode(){if(this.is_free_gyro){var res=spherical.from_quat(this.rotation);this.azimuth=res[0];this.elevation=res[1];this.displayed_azimuth=res[0];this.displayed_elevation=res[1];this.rotation=quat.multiply(quat.identity(),quat.axisRotation(this.elevation,[1,0,0]));this.rotation=quat.multiply(this.rotation,quat.axisRotation(this.azimuth,[0,1,0]));this.is_transition_free_to_ygyro=true;setTimeout(()=>{this.is_free_gyro=false;this.is_transition_free_to_ygyro=false;},500);}}
update(time){var speed=this.player_speed*time;if(this.key_shift){speed*=6;}var dir=v3.normalize([(this.key_D ? 1:0)-(this.key_A ? 1:0),(this.key_space ? 1:0)-(this.key_lalt ? 1:0),(this.key_S ? 1:0)-(this.key_W ? 1:0)]);if(dir[0]!=0||dir[1]!=0||dir[2]!=0){if(this.is_free_gyro){var rotated_dir=m4.multiply_v4(m4.from_quat(quat.inverse(this.rotation)),v4.from_v3(dir,1.0));this.player=v3.add(this.player,v3.multiply_v1(rotated_dir,speed));}else{var cos=Math.cos(this.azimuth),sin=Math.sin(this.azimuth);var rotated_dir=[cos*dir[0]-sin*dir[2],dir[1],sin*dir[0]+cos*dir[2]];this.player=v3.add(this.player,v3.multiply_v1(rotated_dir,speed));}}var i=Math.pow(0.5,this.animation_speed*time);this.displayed_player=v3.mix(this.player,this.displayed_player,i);this.displayed_rotation=quat.nlerp(this.rotation,this.displayed_rotation,i);this.displayed_azimuth=v1.mix(this.azimuth,this.displayed_azimuth,i);this.displayed_elevation=v1.mix(this.elevation,this.displayed_elevation,i);this.displayed_distance=v1.mix(this.distance,this.displayed_distance,i);this.displayed_fov=v1.mix((this.key_C)? this.fov/4:this.fov,this.displayed_fov,i);this.target=this.displayed_player;if(this.is_free_gyro){var distance_matrix=m4.identity();if(!this.is_first_person){distance_matrix=m4.translation(0,0,-this.displayed_distance);}this.view_matrix=m4.multiplyAll([distance_matrix,m4.from_quat(this.displayed_rotation),m4.xyzTranslation(v3.multiply_v1(this.displayed_player,-1))]);this.camera_matrix=m4.inverse(this.view_matrix);this.position[0]=this.camera_matrix[12];this.position[1]=this.camera_matrix[13];this.position[2]=this.camera_matrix[14];}else{var gyro_dir=[-Math.sin(this.displayed_azimuth)*Math.cos(this.displayed_elevation),Math.sin(this.displayed_elevation),Math.cos(this.displayed_azimuth)*Math.cos(this.displayed_elevation)];if(this.is_first_person){this.position=this.target;this.target=v3.add(this.position,v3.multiply_v1(gyro_dir,-this.displayed_distance));}else{this.position=v3.add(this.target,v3.multiply_v1(gyro_dir,this.displayed_distance));}this.camera_matrix=m4.lookAt(this.position,this.target,[0,1,0]);this.view_matrix=m4.inverse(this.camera_matrix);}this.proj_matrix=m4.perspective(this.displayed_fov*DEG_TO_RAD,this.aspect,this.near,this.far);}
keyPress(key_code){switch(key_code){case "KeyW":this.key_W=true;break;case "KeyS":this.key_S=true;break;case "KeyA":this.key_A=true;break;case "KeyD":this.key_D=true;break;case "KeyC":this.key_C=true;break;case "Space":this.key_space=true;break;case "ControlLeft":this.key_lalt=true;break;case "ShiftLeft":this.key_shift=true;break;case "Tab":if(this.mouse_lock){this.mouse_lock=false;}else{this.mouse_lock=true;}break;case "F2":document.body.classList.toggle("hide_UI");break;}}
keyRelease(key_code){switch(key_code){case "KeyW":this.key_W=false;break;case "KeyS":this.key_S=false;break;case "KeyA":this.key_A=false;break;case "KeyD":this.key_D=false;break;case "KeyC":this.key_C=false;break;case "Space":this.key_space=false;break;case "ControlLeft":this.key_lalt=false;break;case "ShiftLeft":this.key_shift=false;break;}}
mousePress(button,x,y){this.mouse_down=true;this.mouse_x=x;this.mouse_y=y;}
mouseRelease(button,x,y){this.mouse_down=false;}
mouseMove(x,y){if(this.mouse_down||this.mouse_lock){var gyro_speed=0.01;var x_angle=(x-this.mouse_x)*gyro_speed;var y_angle=(y-this.mouse_y)*gyro_speed;this.rotate(x_angle,y_angle);this.mouse_x=x;this.mouse_y=y;}}
mouseWheel(dx,dy){this.distance+=dy*this.distance*this.scroll_speed;if(this.distance > this.distance_max){this.distance=this.distance_max;}if(this.distance < this.distance_min){this.distance=this.distance_min;}}
}

class Shader{
constructor(){this.prog=null}
load(name){this.prog=gl.createProgram();var vert=document.querySelector("#_"+name+"_v").text,frag=document.querySelector("#_"+name+"_f").text;gl.attachShader(this.prog,this.createShader(gl.VERTEX_SHADER,vert));gl.attachShader(this.prog,this.createShader(gl.FRAGMENT_SHADER,frag));gl.linkProgram(this.prog);if(gl.getProgramParameter(this.prog,gl.LINK_STATUS)){return}console.log("Error while linking shader : "+name);console.log(gl.getProgramInfoLog(this.prog));gl.deleteProgram(this.prog)}
loadText(text_vert,text_frag){this.prog=gl.createProgram();gl.attachShader(this.prog,this.createShader(gl.VERTEX_SHADER,text_vert));gl.attachShader(this.prog,this.createShader(gl.FRAGMENT_SHADER,text_frag));gl.linkProgram(this.prog);if(gl.getProgramParameter(this.prog,gl.LINK_STATUS)){return}console.log(gl.getProgramInfoLog(this.prog));gl.deleteProgram(this.prog)}
createShader(type,source){var shader=gl.createShader(type);gl.shaderSource(shader,source);gl.compileShader(shader);if(gl.getShaderParameter(shader,gl.COMPILE_STATUS)){return shader}console.log(gl.getShaderInfoLog(shader));gl.deleteShader(shader)}
bind(){gl.useProgram(this.prog)}
id(){return this.prog}
loc(uniform_name){return gl.getUniformLocation(this.prog,uniform_name)}
}

class Renderer{
constructor(){this.vao=-1;this.ebo=-1;this.vertex_count=0;this.index_count=0;this.instance_count=1;this.is_clearable=false}
static POSITION=1;
static NORMAL=2;
static TEXCOORD=3;
static TANGENT=4;
static BITANGENT=5;
initAllFromMesh(mesh){this.initFromMesh(mesh,1,2,3,4,5)}
initFromMesh(mesh,a0,a1,a2,a3,a4){a1=a1||0;a2=a2||0;a3=a3||0;a4=a4||0;this.init(mesh.vertex_count);var attribs=[a0,a1,a2,a3,a4];for(var l=0;l<=4;l++){switch(attribs[l]){case Renderer.POSITION:this.addAttrib3f(l,mesh.position);break;case Renderer.NORMAL:this.addAttrib3f(l,mesh.normal);break;case Renderer.TEXCOORD:this.addAttrib2f(l,mesh.texcoord);break;case Renderer.TANGENT:this.addAttrib3f(l,mesh.tangent);break;case Renderer.BITANGENT:this.addAttrib3f(l,mesh.bitangent);break;default:break}}if(mesh.index_count>0){this.addElementArray(mesh.index)}}
init(vertex_count){this.clear();this.vertex_count=vertex_count;this.vao=gl.createVertexArray();this.is_clearable=true}
bind(){gl.bindVertexArray(this.vao)}
unbind(){gl.bindVertexArray(null)}
draw(mode){this.bind();gl.drawArrays(mode||gl.TRIANGLES,0,this.vertex_count);this.unbind()}
drawElements(mode){this.bind();gl.bindBuffer(gl.ELEMENT_ARRAY_BUFFER,this.ebo);gl.drawElements(mode||gl.TRIANGLES,this.index_count,gl.UNSIGNED_SHORT,0);this.unbind()}
drawInstanced(mode){this.bind();gl.drawArraysInstanced(mode||gl.TRIANGLES,0,this.vertex_count,this.instance_count);this.unbind()}
drawElementsInstanced(mode){this.bind();gl.bindBuffer(gl.ELEMENT_ARRAY_BUFFER,this.ebo);gl.drawElementsInstanced(mode||gl.TRIANGLES,this.index_count,gl.UNSIGNED_SHORT,0,this.instance_count);this.unbind()}
addAttrib1f(loc,data){this.addAttrib(loc,1,data);}
addAttrib2f(loc,data){this.addAttrib(loc,2,data);}
addAttrib3f(loc,data){this.addAttrib(loc,3,data);}
addAttrib(loc,size,data){this.bind();var vbo=gl.createBuffer();gl.bindBuffer(gl.ARRAY_BUFFER,vbo);gl.bufferData(gl.ARRAY_BUFFER,data,gl.STATIC_DRAW);gl.enableVertexAttribArray(loc);gl.vertexAttribPointer(loc,size,gl.FLOAT,false,0,0);gl.bindBuffer(gl.ARRAY_BUFFER,null);this.unbind()}
addInstancedAttrib1f(loc,data,divisor){this.addInstancedAttrib(loc,1,data,divisor);}
addInstancedAttrib2f(loc,data,divisor){this.addInstancedAttrib(loc,2,data,divisor);}
addInstancedAttrib3f(loc,data,divisor){this.addInstancedAttrib(loc,3,data,divisor);}
addInstancedAttrib(loc,size,data,divisor){this.bind();var vbo=gl.createBuffer();gl.bindBuffer(gl.ARRAY_BUFFER,vbo);gl.bufferData(gl.ARRAY_BUFFER,data,gl.STATIC_DRAW);gl.enableVertexAttribArray(loc);gl.vertexAttribPointer(loc,size,gl.FLOAT,false,0,0);gl.vertexAttribDivisor(loc,divisor);gl.bindBuffer(gl.ARRAY_BUFFER,null);this.unbind()}
addElementArray(data){this.ebo=gl.createBuffer();gl.bindBuffer(gl.ELEMENT_ARRAY_BUFFER,this.ebo);gl.bufferData(gl.ELEMENT_ARRAY_BUFFER,data,gl.STATIC_DRAW);this.index_count=data.length}
enableInstancedMode(instance_count){if(instance_count>1){this.instance_count=instance_count}}
clear(){this.vao=-1;this.ebo=-1;this.vertex_count=0;this.index_count=0;this.instance_count=1}
}

class Gui{
constructor(title){this.container=document.createElement("section");this.container.innerHTML="<span id='close_UI' onclick='document.body.classList.toggle(\"hide_UI\")'></span><div class='title'>"+title+"</div>";this.content=document.createElement("section");this.container.appendChild(this.content);document.body.appendChild(this.container);this.container.className="gui";this.content.className="content";this.data="";this.count=0;this.textureManager=new GuiTextureManager()}
begin(){this.data=""}
end(){this.content.innerHTML=this.data}
space(){this.data+="<div class='param'><br></div>"}
section(text){this.data+="<div class='param'><div class='section_title'>"+text+"</div></div>"}
text(text){this.data+="<div class='param'>"+text+"</div>"}
multiText(text){var m=text[0];for(var i=1;i<text.length;i++){m+="<br>"+text[i]}this.data+="<div class='param'>"+m+"</div>"}
value(text,value,variable){this.data+="<div class='param to_update' value='"+value+"' onclick='this.innerText = \""+text+"\"+"+variable+";'>"+text+"</div>"}
button(name,action){this.data+="<div class='param'><button onclick='"+action+"'>"+name+"</button></div>"}
slider(name,value,variable,min,max,step,action)
{
	this.data += "<div class='param slider'><input type='range' value='"+value+"' min='"+min+"' max='"+max+"' step='"+step+"' oninput='"+variable+" = parseFloat(this.value);document.querySelector(\"#gui_param_"+this.count+"\").innerHTML = parseFloat(this.value);"+action+"'><span id='gui_param_"+this.count+"'>"+value+"</span><label>"+name+"</label></div>";this.count++;
}
slider3(name,value,variable,min,max,step,action)
{
	this.data += "<div class='param slider3'><div class='flex'><input type='range' value='"+value+"' min='"+min+"' max='"+max+"' step='"+step+"' oninput='"+variable[0]+" = parseFloat(this.value);document.querySelector(\"#gui_param_"+this.count+"\").innerHTML = parseFloat(this.value);"+action+"'><span id='gui_param_"+this.count+"'>"+value+"</span><label>"+name[0]+"</label></div><div class='flex'><input type='range' value='"+value+"' min='"+min+"' max='"+max+"' step='"+step+"' oninput='"+variable[1]+" = parseFloat(this.value);document.querySelector(\"#gui_param_"+(this.count+1)+"\").innerHTML = parseFloat(this.value);"+action+"'><span id='gui_param_"+(this.count+1)+"'>"+value+"</span><label>"+name[1]+"</label></div><div class='flex'><input type='range' value='"+value+"' min='"+min+"' max='"+max+"' step='"+step+"' oninput='"+variable[2]+" = parseFloat(this.value);document.querySelector(\"#gui_param_"+(this.count+2)+"\").innerHTML = parseFloat(this.value);"+action+"'><span id='gui_param_"+(this.count+2)+"'>"+value+"</span><label>"+name[2]+"</label></div></div>";this.count+=3;
}
sliderInt(name,value,variable,min,max,step,action)
{
	this.data += "<div class='param slider'><input type='range' value='"+value+"' min='"+min+"' max='"+max+"' step='"+step+"' oninput='"+variable+" = parseInt(this.value);document.querySelector(\"#gui_param_"+this.count+"\").innerHTML = parseInt(this.value);"+action+"'><label>"+name+"</label><span id='gui_param_"+this.count+"'>"+value+"</span></div>";this.count++
}
sliderIntLog(name,value,variable,min,max,step,action){this.data+="<div class='param flex log_scale'><input type='range' value='"+Math.log(value)+"' min='"+Math.log(min)+"' max='"+Math.log(max)+"' step='"+(step / max * Math.log(max))+"' oninput='"+variable+" = parseInt(Math.exp(this.value));document.querySelector(\"#gui_param_"+this.count+"\").innerHTML = parseInt(Math.exp(this.value));"+action+"'><label>"+name+"</label><span id='gui_param_"+this.count+"'>"+value+"</span></div>";this.count++}
checkbox(name,value,variable,action){var c="";if(value){c="checked"}this.data+="<div class='param form-control'><input type='checkbox' name='checkbox' "+c+" oninput='"+variable+" = this.checked;"+action+"' /><label>"+name+"</label></div>"}
radio(selector,name,action,is_selected){var s=is_selected?" selected":"";this.data+="<div class='param radio'><button class='"+selector+s+"' onclick='var l=document.querySelectorAll(\"."+selector+"\");for(var i=0;i<l.length;i++){l[i].className=\""+selector+"\";}this.classList.toggle(\"selected\");"+action+"'>"+name+"</button></div>"}
texture(tex,height){this.textureManager.texture(tex,height)}
update(){var list=document.querySelectorAll(".to_update");for(var i=0;i<list.length;i++){list[i].click()}}
presetFPS()
{
	this.value("FPS : ", lun.fps, "lun.fps");
	//this.button("Reload shaders", "loadShaders();");
	this.space();
}
presetCamera(cam)
{
	this.space();
	this.section("Camera");
	this.multiText([
		"- <strong>WASD</strong> to move on XZ plan",
		"- <strong>Space</strong> and <strong>Ctrl</strong> to move on Y axis",
		"- Hold <strong>Shift</strong> for faster movement",
		"- <strong>Left mouse</strong> button for gyroscope (Y oriented)",
		"- <strong>Mouse wheel</strong> for distance (3rd person only)",
		"- <strong>C</strong> for quick zoom",
		"- <strong>F2</strong> to show/hide UI",
		"- <strong>F11</strong> for navigator fullscreen"
	]);
	this.button("Move to center", "camera.moveToCenter();");
	this.button("1st person", "camera.set1stPersonMode();");
	this.button("3rd person", "camera.set3rdPersonMode();");
	this.button("Y-oriented gyroscope", "camera.setYGyroMode();");
	this.button("Free gyroscope", "camera.setFreeGyroMode();");
	this.slider("fov", cam.fov, "camera.fov", 1.0, 100.0, 1);
	this.slider("near", cam.near, "camera.near", 0.01, 2, 0.001);
	this.slider("far", cam.far, "camera.far", 10, 200, 1);
	this.radio("test","one","",true);
	this.radio("test","two","",false);
	this.space();
}
}

class GuiTextureManager{
constructor(){this.list=[]}
texture(tex,height){this.list.push({"tex_origin":tex,"height":height,"prog":null})}
init(){for(var i=0;i<this.list.length;i++){var l=this.list[i];l["prog"]=gl.createProgram();var vert=gl.createShader(gl.VERTEX_SHADER),frag=gl.createShader(gl.FRAGMENT_SHADER);gl.shaderSource(vert,"#version 300 es \nout vec2 v_texcoord;void main(){float x=-1.f+float((gl_VertexID&1)<<2);float y=-1.f+float((gl_VertexID&2)<<1);gl_Position=vec4(x,y,0.f,1.f);v_texcoord=vec2((x+1.0)/2.0,(y+1.0)/2.0);}");gl.shaderSource(frag,"#version 300 es \nprecision highp float;uniform sampler2D u_tex;in vec2 v_texcoord;out vec4 o_frag;void main(){o_frag=texture(u_tex,v_texcoord);}");gl.compileShader(vert);gl.compileShader(frag);gl.attachShader(l["prog"],vert);gl.attachShader(l["prog"],frag);gl.linkProgram(l["prog"])}}
update(view_w,view_h){if(!document.body.classList.contains("hide_UI")){for(var i=0;i<this.list.length;i++){var l=this.list[i],width=l["height"]*l["tex_origin"].width/l["tex_origin"].height;gl.enable(gl.SCISSOR_TEST);gl.scissor(view_w-width,view_h-l["height"]*(i+1),width,l["height"]);gl.clearColor(0.1,0.1,0.1,1);gl.viewport(view_w-width,view_h-l["height"]*(i+1),width,l["height"]);gl.clear(gl.COLOR_BUFFER_BIT|gl.DEPTH_BUFFER_BIT);gl.useProgram(l["prog"]);gl.activeTexture(gl.TEXTURE0);gl.bindTexture(gl.TEXTURE_2D,l["tex_origin"].id());gl.uniform1i(gl.getUniformLocation(l["prog"],"u_tex"),0);gl.drawArrays(gl.TRIANGLES,0,3);gl.disable(gl.SCISSOR_TEST)}}}
}

class Mesh{
constructor(vertex_count,position,normal,texcoord,tangent,bitangent,index_count,index){this.vertex_count=vertex_count;this.position=position;this.normal=normal;this.texcoord=texcoord;this.tangent=tangent;this.bitangent=bitangent;this.index_count=index_count;this.index=index;this.material=null}
convertToLines(){var id=0,l=new Uint16Array(this.index_count*2);for(var i=0;i<this.index_count;i+=3){l[id++]=this.index[i];l[id++]=this.index[i+1];l[id++]=this.index[i+1];l[id++]=this.index[i+2];l[id++]=this.index[i+2];l[id++]=this.index[i]}this.index=l;this.index_count*=2}
convertToSticks(){var pos=new Float32Array(6*this.vertex_count),nor=new Float32Array(6*this.vertex_count),tex=new Float32Array(4*this.vertex_count),tan=new Float32Array(6*this.vertex_count),bit=new Float32Array(6*this.vertex_count),ind=new Uint16Array(2*this.vertex_count);for(var i=0;i<this.vertex_count;i++){for(var j=0;j<3;j++){pos[i*6+j]=this.position[i*3+j];pos[i*6+3+j]=this.position[i*3+j];nor[i*6+j]=this.normal[i*3+j];nor[i*6+3+j]=0;tan[i*6+j]=this.tangent[i*3+j];tan[i*6+3+j]=0;bit[i*6+j]=this.bitangent[i*3+j];bit[i*6+3+j]=0}for(var j=0;j<2;j++){tex[i*4+j]=this.texcoord[i*2+j];tex[i*4+2+j]=this.texcoord[i*2+j]}}this.vertex_count=2*this.vertex_count;this.position=pos;this.texcoord=tex;this.normal=nor;this.tangent=tan;this.bitangent=bit;this.index=null;this.index_count=0}
computeNormals() {
	var nor = new Float32Array(3 * this.vertex_count);
	var p = this.position;
	for(var i = 0; i < this.vertex_count; i+=3) {
		var id = i*3;
		var A = [p[id], p[id+1], p[id+2]];
		var B = [p[id+3], p[id+4], p[id+5]];
		var C = [p[id+6], p[id+7], p[id+8]];
		var result = v3.normalize(v3.cross(v3.substract(B, A), v3.substract(C, A)));
		for(var j = 0; j < 3; j++) {
			nor[j*3+id] = result[0];
			nor[j*3+id+1] = result[1];
			nor[j*3+id+2] = result[2];
		}
	}
	this.normal = nor;
}
smoothNormals() {
	return;
}
static computeBitangent(vertex_count,normal,tangent,bitangent){for(var i=0;i<vertex_count;i++){var i0=i*3,i1=i0+1,i2=i1+1;bitangent[i0]=normal[i1]*tangent[i2]-normal[i2]*tangent[i1];bitangent[i1]=normal[i2]*tangent[i0]-normal[i0]*tangent[i2];bitangent[i2]=normal[i0]*tangent[i1]-normal[i1]*tangent[i0]}}
static ZtoY(vertex_count,position,normal,tangent,bitangent){for(var i=0;i<vertex_count;i++){var id=i*3,t;t=position[id+2];position[id+2]=-position[id+1];position[id+1]=t;t=normal[id+2];normal[id+2]=-normal[id+1];normal[id+1]=t;t=tangent[id+2];tangent[id+2]=-tangent[id+1];tangent[id+1]=t;t=bitangent[id+2];bitangent[id+2]=-bitangent[id+1];bitangent[id+1]=t}}
static None(){return new Mesh(3,new Float32Array([0,0,0,0,0,0,0,0,0]),null,null,null,null,0,null)}
static Plane(size,face_Y_axis){size=size||1;var vc=4,ic=6,r=size/2,pos=new Float32Array([-r,-r,0,-r,r,0,r,r,0,r,-r,0]),nor=new Float32Array([0,0,1,0,0,1,0,0,1,0,0,1]),tex=new Float32Array([0,1,0,0,1,0,1,1]),tan=new Float32Array([1,0,0,1,0,0,1,0,0,1,0,0]),bit=new Float32Array([0,1,0,0,1,0,0,1,0,0,1,0]),ind=new Uint16Array([0,2,1,2,0,3]);if(face_Y_axis){Mesh.ZtoY(vc,pos,nor,tan,bit)}return new Mesh(vc,pos,nor,tex,tan,bit,ic,ind);}
static Grid(nb_h,nb_v,size,face_Y_axis){nb_h=nb_h||32;nb_v=nb_v||32;size=size||1;if(nb_v<1||nb_h<1){return Mesh.None()}var vc=(nb_h+1)*(nb_v+1),ic=nb_h*nb_v*6,pos=new Float32Array(3*vc),nor=new Float32Array(3*vc),tex=new Float32Array(2*vc),tan=new Float32Array(3*vc),bit=new Float32Array(3*vc),ind=new Uint16Array(ic),id=0,id2=0;for(var j=0;j<=nb_h;j++){var y=((j/nb_h)-0.5)*size;for(var i=0;i<=nb_v;i++){var x=((i/nb_v)-0.5)*size;pos[id]=x;nor[id]=0;tan[id]=1;bit[id]=0;id++;pos[id]=-y;nor[id]=0;tan[id]=0;bit[id]=1;id++;pos[id]=0;nor[id]=1;tan[id]=0;bit[id]=0;id++;tex[id2++]=i/nb_v;tex[id2++]=j/nb_h}}id=0;var c=0;for(var j=0;j<nb_h;j++){for(var i=0;i<nb_v;i++){var ii=i+1;ind[id++]=c+i+nb_v+1;ind[id++]=c+ii;ind[id++]=c+i;ind[id++]=c+ii;ind[id++]=c+i+nb_v+1;ind[id++]=c+ii+nb_v+1}c += nb_v+1}if(face_Y_axis){Mesh.ZtoY(vc,pos,nor,tan,bit)}return new Mesh(vc,pos,nor,tex,tan,bit,ic,ind)}
static Cube(size){size=size||1;var vc=6*4,ic=6*6,pos=new Float32Array(3*vc),nor=new Float32Array(3*vc),tex=new Float32Array(2*vc),tan=new Float32Array(3*vc),bit=new Float32Array(3*vc),ind=new Uint16Array(ic),d=0.5*size,p=[[-d,-d,d,d],[-d,d,d,-d],[d,d,d,d]],t=[1,0,0],b=[0,1,0],n=[0,0,1],indices=[[0,2,0,2,0,0],[1,1,1,1,2,2],[2,0,2,0,1,1]],sign=[[1,1,-1,-1,1,1],[1,1,1,1,-1,1],[1,-1,-1,1,1,-1]],id=0,id2=0,id3=0;for(var f=0;f<6;f++){for(var v=0;v<4;v++){for(var i=0;i<3;i++){pos[id]=sign[i][f]*p[indices[i][f]][v];nor[id]=sign[i][f]*n[indices[i][f]];tan[id]=sign[i][f]*t[indices[i][f]];bit[id++]=sign[i][f]*b[indices[i][f]];if(i<2){var tmp=(p[i][v]<0.0)?0.0:1.0;tex[id2++]=(i==1)?1.0-tmp:tmp}}}var id_f=f*4;ind[id3++]=id_f;ind[id3++]=id_f+2;ind[id3++]=id_f+1;ind[id3++]=id_f+2;ind[id3++]=id_f;ind[id3++]=id_f+3}return new Mesh(vc,pos,nor,tex,tan,bit,ic,ind)}
static CornellBox(size){size=size||1;var vc=5*4,ic=5*6,pos=new Float32Array(3*vc),nor=new Float32Array(3*vc),tex=new Float32Array(2*vc),tan=new Float32Array(3*vc),bit=new Float32Array(3*vc),ind=new Uint16Array(ic),d=0.5*size,p=[[-d,-d,d,d],[-d,d,d,-d],[d,d,d,d]],t=[-1,0,0],b=[0,1,0],n=[0,0,-1],indices=[[2,0,2,0,0],[1,1,1,2,2],[0,2,0,1,1]],sign=[[1,-1,-1,1,1],[1,1,1,-1,1],[-1,-1,1,1,-1]],id=0,id2=0,id3=0;for(var f=0;f<5;f++){for(var v=0;v<4;v++){for(var i=0;i<3;i++){pos[id]=sign[i][f]*p[indices[i][f]][v];nor[id]=sign[i][f]*n[indices[i][f]];tan[id]=sign[i][f]*t[indices[i][f]];bit[id++]=sign[i][f]*b[indices[i][f]];if(i<2){var tmp=(p[i][v]<0.0)?0.0:1.0;tex[id2++]=(i==1)?1.0-tmp:tmp}}}var id_f=f*4;ind[id3++]=id_f+3;ind[id3++]=id_f+1;ind[id3++]=id_f+2;ind[id3++]=id_f+1;ind[id3++]=id_f+3;ind[id3++]=id_f}return new Mesh(vc,pos,nor,tex,tan,bit,ic,ind)}
static Sphere(nb_h,nb_v,size){nb_h=nb_h||16;nb_v=nb_v||32;size=size||1;if(nb_v<3||nb_h<2){return Mesh.None()}var r=size/2.0,vc=(nb_h+1)*(nb_v+1)-2,ic=((nb_h-2)*(nb_v)*6)+((nb_v)*2*3),pos=new Float32Array(3*vc),nor=new Float32Array(3*vc),tex=new Float32Array(2*vc),tan=new Float32Array(3*vc),bit=new Float32Array(3*vc),ind=new Uint16Array(ic),id=0,id2=0,id3=0;for(var j=0;j<=nb_h;j++){var h=(j*180/nb_h-90)*DEG_TO_RAD;for(var i=0;i<=nb_v;i++){if(i!=nb_v||(j!=0&&j!=nb_h)){var v=i*TWO_PI/nb_v,v_tan=v+(PI/2);nor[id++]=Math.cos(v)*Math.cos(h);nor[id++]=-Math.sin(h);nor[id++]=-Math.sin(v)*Math.cos(h);tan[id3++]=Math.cos(v_tan);tan[id3++]=0;tan[id3++]=-Math.sin(v_tan);tex[id2++]=i/nb_v;tex[id2++]=j/nb_h}}}for(var i=0;i<vc*3;i++){pos[i]=nor[i]*r}id=0;var c=nb_v;for(var i=0;i<nb_v;i++){ind[id++]=i;ind[id++]=c+i;ind[id++]=c+i+1}for(var j=1;j<nb_h-1;j++){for(var i=0;i<nb_v;i++){var ii=i+1;ind[id++]=i+c+nb_v+1;ind[id++]=ii+c;ind[id++]=i+c;ind[id++]=ii+c;ind[id++]=i+c+nb_v+1;ind[id++]=ii+c+nb_v+1}c+=nb_v+1}for(var i=0;i<nb_v;i++){ind[id++]=c+nb_v+1+i;ind[id++]=c+i+1;ind[id++]=c+i}Mesh.computeBitangent(vc,nor,tan,bit);return new Mesh(vc,pos,nor,tex,tan,bit,ic,ind)}
static Torus(nb_h,nb_v,size,diameter_v,face_Y_axis){nb_h=nb_h||16;nb_v=nb_v||32;size=size||1;diameter_v=diameter_v||0.32;var vc=(nb_v+1)*(nb_h+1),pos=new Float32Array(3*vc),nor=new Float32Array(3*vc),tex=new Float32Array(2*vc),tan=new Float32Array(3*vc),bit=new Float32Array(3*vc),ic=nb_v*nb_h*6,ind=new Uint16Array(ic),lr=size/2,sr=diameter_v/2,id=0,id2=0,id3=0,id4=0,id5=0;for(var i=0;i<=nb_v;i++){var a=i*2*PI/nb_v;for(var j=0;j<=nb_h;j++){var b=j*2*PI/nb_h;pos[id++]=(sr*Math.cos(b)+lr)*Math.cos(a);pos[id++]=(sr*Math.cos(b)+lr)*Math.sin(a);pos[id++]=sr*Math.sin(b);nor[id2++]=Math.cos(b)*Math.cos(a);nor[id2++]=Math.cos(b)*Math.sin(a);nor[id2++]=Math.sin(b);tan[id4++]=Math.cos(-PI/2+b)*Math.cos(a);tan[id4++]=Math.cos(-PI/2+b)*Math.sin(a);tan[id4++]=Math.sin(-PI/2+b);bit[id5++]=Math.cos(-PI/2+b)*Math.cos(PI/2+a);bit[id5++]=Math.cos(-PI/2+b)*Math.sin(PI/2+a);bit[id5++]=Math.sin(-PI/2+b);tex[id3++]=1-(i/nb_v);tex[id3++]=j/nb_h}}id=0;for(var i=0;i<nb_v;i++){for(var j=0;j<nb_h;j++){var i0=i*(nb_h+1);var i1=(i+1)*(nb_h+1);ind[id++]=i1+j;ind[id++]=i0+j+1;ind[id++]=i0+j;ind[id++]=i0+j+1;ind[id++]=i1+j;ind[id++]=i1+j+1}}if(face_Y_axis){Mesh.ZtoY(vc,pos,nor,tan,bit)}return new Mesh(vc,pos,nor,tex,tan,bit,ic,ind)}
static Cylinder(nb_v,size,diameter_v){nb_v=nb_v||32;size=size||1;diameter_v=diameter_v||1;if(nb_v<3){return Mesh.None()}var half=size/2,radius=diameter_v/2,vc=(nb_v+1)*6,ic=nb_v*12,pos=new Float32Array(3*vc),nor=new Float32Array(3*vc),tex=new Float32Array(2*vc),tan=new Float32Array(3*vc),bit=new Float32Array(3*vc),ind=new Uint16Array(ic),id=0,id2=0,id3=0,id4=0;for(var j=0;j<6;j++){for(var i=0;i<=nb_v;i++){var v=i*TWO_PI/nb_v,v_tan=v+(PI/2);if(j==0||j==5){pos[id++]=0;pos[id++]=(j==0)?(half):(-half);pos[id++]=0}else{pos[id++]=Math.cos(v)*radius;pos[id++]=(j<=2)?(half):(-half);pos[id++]=-Math.sin(v)*radius}if(j<=1){nor[id2++]=0;nor[id2++]=1;nor[id2++]=0}else if(j<=3){nor[id2++]=Math.cos(v);nor[id2++]=0;nor[id2++]=-Math.sin(v)}else{nor[id2++]=0;nor[id2++]=-1;nor[id2++]=0}tan[id4++]=Math.cos(v_tan);tan[id4++]=0;tan[id4++]=-Math.sin(v_tan);tex[id3++]=i/nb_v;tex[id3++]=j%2}}id=0;var c=nb_v+1;for(var i=0;i<nb_v;i++){ind[id++]=i;ind[id++]=c+i;ind[id++]=c+i+1}c+=nb_v+1;for(var i=0;i<nb_v;i++){var ii=i+1;ind[id++]=i+c+nb_v+1;ind[id++]=ii+c;ind[id++]=i+c;ind[id++]=ii+c;ind[id++]=i+c+nb_v+1;ind[id++]=ii+c+nb_v+1}c+=nb_v+1;c+=nb_v+1;for(var i=0;i<nb_v;i++){ind[id++]=c+nb_v+1+i;ind[id++]=c+i+1;ind[id++]=c+i}Mesh.computeBitangent(vc,nor,tan,bit);return new Mesh(vc,pos,nor,tex,tan,bit,ic,ind)}
static Moebius(nb_h,nb_v,diameter,width,face_Y_axis){nb_h=nb_h||32;nb_v=nb_v||32;diameter=diameter||1;width=width||diameter;var radius=diameter/2;if(nb_v<1||nb_h<1){return Mesh.None()}var vc=(nb_h+1)*(nb_v+1),ic=nb_h*nb_v*6,pos=new Float32Array(3*vc),nor=new Float32Array(3*vc),tex=new Float32Array(2*vc),tan=new Float32Array(3*vc),bit=new Float32Array(3*vc),ind=new Uint16Array(ic),id=0,id2=0;for(var j=0;j<=nb_h;j++){var y=Math.cos((j/nb_h)*TWO_PI)*radius,z=Math.sin((j/nb_h)*TWO_PI)*radius,N=[0,1,0,1],T=[1,0,0,1],B=[0,0,-1,1],rot1=m4.zRotation((j/nb_h)*PI),rot2=m4.xRotation((j/nb_h)*TWO_PI);T=m4.multiply_v4(rot1,T);B=m4.multiply_v4(rot1,B);N=m4.multiply_v4(rot1,N);T=m4.multiply_v4(rot2,T);B=m4.multiply_v4(rot2,B);N=m4.multiply_v4(rot2,N);for(var i=0;i<=nb_v;i++){var x=((i/nb_v)-0.5)*width,P=[x,0,0,1];P=m4.multiply_v4(rot1,P);P[1]+=radius;P=m4.multiply_v4(rot2,P);pos[id]=P[0];nor[id]=N[0];tan[id]=T[0];bit[id]=B[0];id++;pos[id]=P[1];nor[id]=N[1];tan[id]=T[1];bit[id]=B[1];id++;pos[id]=P[2];nor[id]=N[2];tan[id]=T[2];bit[id]=B[2];id++;tex[id2++]=i/nb_v;tex[id2++]=j/nb_h;}}id=0;var c=0;for(var j=0;j<nb_h;j++){for(var i=0;i<nb_v;i++){var ii=i+1;ind[id++]=c+i+nb_v+1;ind[id++]=c+ii;ind[id++]=c+i;ind[id++]=c+ii;ind[id++]=c+i+nb_v+1;ind[id++]=c+ii+nb_v+1;}c+=nb_v+1;}if(face_Y_axis){Mesh.ZtoY(vc,pos,nor,tan,bit)}return new Mesh(vc,pos,nor,tex,tan,bit,ic,ind)}
}

class Texture2D{
constructor(){this.texture=null;this.internal_format=null;this.format=null;this.type=null;this.width=1;this.height=1}
load(src,internal_format,format,type,filter_param,wrap_param){internal_format=internal_format||gl.RGBA;format=format||gl.RGBA;type=type||gl.UNSIGNED_BYTE;filter_param=filter_param||gl.LINEAR;wrap_param=wrap_param||gl.MIRRORED_REPEAT;lun.TEXTURES_TO_LOAD[0]++;this.texture=gl.createTexture();this.bind();gl.texImage2D(gl.TEXTURE_2D,0,internal_format,1,1,0,format,type,new Uint8Array([50,50,50,255]));this.unbind();var img=new Image();img.src=src;img.gl=gl;img.texture=this.texture;img.to_load=lun.TEXTURES_TO_LOAD;img.addEventListener('load',function(e){var gl=e.currentTarget.gl,to_load=e.currentTarget.to_load;gl.bindTexture(gl.TEXTURE_2D,e.currentTarget.texture);gl.texImage2D(gl.TEXTURE_2D,0,internal_format,format,type,img);gl.texParameteri(gl.TEXTURE_2D,gl.TEXTURE_WRAP_S,wrap_param);gl.texParameteri(gl.TEXTURE_2D,gl.TEXTURE_WRAP_T,wrap_param);gl.texParameteri(gl.TEXTURE_2D,gl.TEXTURE_MIN_FILTER,filter_param);gl.texParameteri(gl.TEXTURE_2D,gl.TEXTURE_MAG_FILTER,filter_param);gl.generateMipmap(gl.TEXTURE_2D);if(lun.DEBUG){console.log(src+" --- OK")}to_load[0]--})}
setParameters(wrap_s,wrap_t,min_filter,mag_filter){this.bind();gl.texParameteri(gl.TEXTURE_2D,gl.TEXTURE_WRAP_S,wrap_s);gl.texParameteri(gl.TEXTURE_2D,gl.TEXTURE_WRAP_T,wrap_t);gl.texParameteri(gl.TEXTURE_2D,gl.TEXTURE_MIN_FILTER,min_filter);gl.texParameteri(gl.TEXTURE_2D,gl.TEXTURE_MAG_FILTER,mag_filter);this.unbind()}
create(w,h,internal_format,format,type,filter_param,wrap_param,is_mipmap){w=w||256;h=h||256;this.width=w;this.height=h;internal_format=internal_format||gl.RGBA;format=format||gl.RGBA;type=type||gl.FLOAT;filter_param=filter_param||gl.NEAREST;wrap_param=wrap_param||gl.CLAMP_TO_EDGE;this.internal_format=internal_format;this.format=format;this.type=type;this.texture=gl.createTexture();this.bind();gl.texImage2D(gl.TEXTURE_2D,0,internal_format,w,h,0,format,type,null);gl.texParameteri(gl.TEXTURE_2D,gl.TEXTURE_MIN_FILTER,filter_param);gl.texParameteri(gl.TEXTURE_2D,gl.TEXTURE_MAG_FILTER,filter_param);gl.texParameteri(gl.TEXTURE_2D,gl.TEXTURE_WRAP_S,wrap_param);gl.texParameteri(gl.TEXTURE_2D,gl.TEXTURE_WRAP_T,wrap_param);if(is_mipmap){gl.generateMipmap(gl.TEXTURE_2D)}this.unbind()}
resize(w,h){if(this.width!=w||this.height!=h){this.width=w;this.height=h;this.bind();gl.texImage2D(gl.TEXTURE_2D,0,this.internal_format,w,h,0,this.format,this.type,null);this.unbind()}}
bind(){gl.bindTexture(gl.TEXTURE_2D,this.texture)}
unbind(){gl.bindTexture(gl.TEXTURE_2D,null)}
linkAndBind(shader,uniform_name,tex_id){gl.activeTexture(gl.TEXTURE0+tex_id);this.bind();gl.uniform1i(shader.loc(uniform_name),tex_id)}
id(){return this.texture}
}

class TextureCubeMap{
constructor(){this.texture=null}
load(size,files){this.texture=gl.createTexture();gl.bindTexture(gl.TEXTURE_CUBE_MAP,this.texture);[{target:gl.TEXTURE_CUBE_MAP_POSITIVE_X,url:files[0],},{target:gl.TEXTURE_CUBE_MAP_NEGATIVE_X,url:files[1],},{target:gl.TEXTURE_CUBE_MAP_POSITIVE_Y,url:files[2],},{target:gl.TEXTURE_CUBE_MAP_NEGATIVE_Y,url:files[3],},{target:gl.TEXTURE_CUBE_MAP_NEGATIVE_Z,url:files[4],},{target:gl.TEXTURE_CUBE_MAP_POSITIVE_Z,url:files[5],},].forEach((f)=>{lun.TEXTURES_TO_LOAD[0]++;const {target,url}=f;gl.texImage2D(target,0,gl.RGBA,size,size,0,gl.RGBA,gl.UNSIGNED_BYTE,new Uint8Array(size*size*4));const img=new Image();img.src=url;img.gl=gl;img.texture=this.texture;img.to_load=lun.TEXTURES_TO_LOAD;img.addEventListener('load',function(e){var gl=e.currentTarget.gl,to_load=e.currentTarget.to_load;gl.bindTexture(gl.TEXTURE_CUBE_MAP,e.currentTarget.texture);gl.texImage2D(target,0,gl.RGBA,gl.RGBA,gl.UNSIGNED_BYTE,img);to_load[0]--;if(lun.DEBUG){console.log(url+" --- OK")}});});gl.generateMipmap(gl.TEXTURE_CUBE_MAP);gl.texParameteri(gl.TEXTURE_CUBE_MAP,gl.TEXTURE_MIN_FILTER,gl.LINEAR)}
bind(){gl.bindTexture(gl.TEXTURE_CUBE_MAP,this.texture)}
unbind(){gl.bindTexture(gl.TEXTURE_CUBE_MAP,null)}
linkAndBind(shader,uniform_name,tex_id){gl.activeTexture(gl.TEXTURE0 + tex_id);this.bind();gl.uniform1i(shader.loc(uniform_name), tex_id)}
id(){return this.texture}
}

class FBuffer{
constructor(){this.FBO=gl.createFramebuffer();this.texture=new Texture2D();this.depth_texture=new Texture2D()}
init(w,h,internal_format,format,type,filter_param,wrap_param,is_mipmap){w=w||256;h=h||256;internal_format=internal_format||gl.RGBA;format=format||gl.RGBA;type=type||gl.UNSIGNED_BYTE;filter_param=filter_param||gl.NEAREST;wrap_param=wrap_param||gl.CLAMP_TO_EDGE;this.texture.create(w,h,internal_format,format,type,filter_param,wrap_param,is_mipmap);this.depth_texture.create(w,h,gl.DEPTH_COMPONENT16,gl.DEPTH_COMPONENT,gl.UNSIGNED_INT,filter_param,wrap_param,is_mipmap);this.bind();gl.framebufferTexture2D(gl.FRAMEBUFFER,gl.COLOR_ATTACHMENT0,gl.TEXTURE_2D,this.texture.id(),0);gl.framebufferTexture2D(gl.FRAMEBUFFER,gl.DEPTH_ATTACHMENT,gl.TEXTURE_2D,this.depth_texture.id(),0);this.unbind()}
bind(){gl.bindFramebuffer(gl.FRAMEBUFFER,this.FBO)}
unbind(){gl.bindFramebuffer(gl.FRAMEBUFFER, null)}
linkAndBindTexture(shader,uniform_name,active_texture_id){this.texture.linkAndBind(shader,uniform_name,active_texture_id)}
resize(w,h){this.texture.resize(w,h);this.depth_texture.resize(w,h)}
id(){return this.FBO}
}

class DBuffer{
constructor(){this.FBO=gl.createFramebuffer();this.depth_texture=new Texture2D()}
init(w,h,filter_param,wrap_param,is_mipmap){w=w||256;h=h||256;filter_param=filter_param||gl.NEAREST;wrap_param=wrap_param||gl.CLAMP_TO_EDGE;this.depth_texture.create(w,h,gl.DEPTH_COMPONENT16,gl.DEPTH_COMPONENT,gl.UNSIGNED_INT,filter_param,wrap_param,is_mipmap);this.bind();gl.framebufferTexture2D(gl.FRAMEBUFFER,gl.DEPTH_ATTACHMENT,gl.TEXTURE_2D,this.depth_texture.id(),0);this.unbind()}
bind(){gl.bindFramebuffer(gl.FRAMEBUFFER,this.FBO)}
unbind(){gl.bindFramebuffer(gl.FRAMEBUFFER,null)}
resize(w,h){this.depth_texture.resize(w,h)}
id(){return this.FBO}
}

class GBuffer{
constructor(){this.FBO=gl.createFramebuffer();this.position=new Texture2D();this.normal=new Texture2D();this.albedo=new Texture2D();this.depth_texture=new Texture2D()}
init(w,h,internal_format,format,type,filter_param,wrap_param){w=w||256;h=h||256;internal_format=internal_format||gl.RGBA;format=format||gl.RGBA;type=type||gl.UNSIGNED_BYTE;filter_param=filter_param||gl.NEAREST;wrap_param=wrap_param||gl.CLAMP_TO_EDGE;this.position.create(w,h,internal_format,format,type,filter_param,wrap_param);this.normal.create(w,h,internal_format,format,type,filter_param,wrap_param);this.albedo.create(w,h,internal_format,format,type,filter_param,wrap_param);this.depth_texture.create(w,h,gl.DEPTH_COMPONENT16,gl.DEPTH_COMPONENT,gl.UNSIGNED_INT,filter_param,wrap_param);this.bind();gl.framebufferTexture2D(gl.FRAMEBUFFER,gl.COLOR_ATTACHMENT0,gl.TEXTURE_2D,this.position.id(),0);gl.framebufferTexture2D(gl.FRAMEBUFFER,gl.COLOR_ATTACHMENT1,gl.TEXTURE_2D,this.normal.id(),0);gl.framebufferTexture2D(gl.FRAMEBUFFER,gl.COLOR_ATTACHMENT2,gl.TEXTURE_2D,this.albedo.id(),0);gl.framebufferTexture2D(gl.FRAMEBUFFER,gl.DEPTH_ATTACHMENT,gl.TEXTURE_2D,this.depth_texture.id(),0);gl.drawBuffers([gl.COLOR_ATTACHMENT0,gl.COLOR_ATTACHMENT1,gl.COLOR_ATTACHMENT2]);this.unbind()}
bind(){gl.bindFramebuffer(gl.FRAMEBUFFER, this.FBO)}
unbind(){gl.bindFramebuffer(gl.FRAMEBUFFER, null)}
resize(w,h){this.position.resize(w,h);this.normal.resize(w,h);this.albedo.resize(w,h);this.depth_texture.resize(w,h)}
id(){return this.FBO}
}

class Mtl {
	constructor() {
		this.name = "";
		this.ambient = null;
		this.diffuse = null;
		this.specular = null;
		this.shininess = 0;
		this.opacity = 1;
	}
	static AMBIENT = 1;
	static DIFFUSE = 2;
	static SPECULAR = 3;
	static SHININESS = 4;
	static OPACITY = 5;
	static load(data) {
		var material_list = [];
		var material;
		var ready = false;
		for(const line of data.split("\n")) {
			if(line.length < 2 && ready) {
				//console.log(material.name);
			}
			else {
				var word = line.split(" ");
				var head = word[0];
				if(head == "newmtl") {
					if(ready) {
						material_list.push(material);
					}
					material = new Mtl();
					ready = true;
					material.name = word[1];
				}
				else if(head == "Ka") {
					material.ambient = [parseFloat(word[1]), parseFloat(word[2]), parseFloat(word[3])];
				}
				else if(head == "Kd") {
					material.diffuse = [parseFloat(word[1]), parseFloat(word[2]), parseFloat(word[3])];
				}
				else if(head == "Ks") {
					material.specular = [parseFloat(word[1]), parseFloat(word[2]), parseFloat(word[3])];
				}
				else if(head == "Ns") {
					material.shininess = parseFloat(word[1]);
				}
				else if(head == "d") {
					material.opacity = parseFloat(word[1]);
				}
			}
			
		}
		material_list.push(material);
		//console.log(material_list);
		return material_list;
	}
}

class Obj {
	constructor() {
		this.mesh_list = [];
		this.renderer_list = [];
		this.location_list = [];
		this.material_type_list = [];
		this.path = "";
		this.text_obj = "";
		this.text_mtl = "";
	}
	setPath(path) {
		this.path = path;
	}
	static request(instance, path, obj_name, mtl_name) {
		lun.FILES_TO_LOAD[0]+=1;
		instance.setPath(path);
		fetch(path + obj_name)
		.then((res) => res.text())
		.then((text) => {
			instance.text_obj = text;
			lun.FILES_TO_LOAD[0]--;
			if(lun.DEBUG){console.log(path + obj_name + " --- OK")}
		})
		.catch((e) => console.error(e));
		if(mtl_name) {
			lun.FILES_TO_LOAD[0]+=1;
			fetch(path + mtl_name)
			.then((res) => res.text())
			.then((text) => {
				instance.text_mtl = text;
				lun.FILES_TO_LOAD[0]--;
				if(lun.DEBUG){console.log(path + mtl_name + " --- OK")}
			})
			.catch((e) => console.error(e));
		}
	}
	generate(v, vn, vt, f, fn, ft, material_list, material_active) {
		var n_vertex = f.length;
		var position = new Float32Array(3 * n_vertex);
		var normal = null;
		var texcoord = null;
		if(fn.length > 0) {
			normal = new Float32Array(3 * n_vertex);
		}
		if(ft.length > 0) {
			texcoord = new Float32Array(2 * n_vertex);
		}
		for(var i = 0; i < n_vertex; i++) { // face
			var id = i * 3;
			var id2 = i * 2;
			position[id + 0] = v[f[i]][0];
			position[id + 1] = v[f[i]][1];
			position[id + 2] = v[f[i]][2];
			if(fn.length > 0) {
				normal[id + 0] = vn[fn[i]][0];
				normal[id + 1] = vn[fn[i]][1];
				normal[id + 2] = vn[fn[i]][2];
			}
			if(ft.length > 0) {
				texcoord[id2 + 0] = vt[ft[i]][0];
				texcoord[id2 + 1] = vt[ft[i]][1];
			}
		}
		var mesh = new Mesh(n_vertex, position, normal, texcoord, null, null, 0, null);
		if(material_active != -1) {
			mesh.material = material_list[material_active];
		}
		//console.log(mesh);
		return mesh;
	}
	load() {
		var material_list = null;
		var material_active = -1;
		var v = [], vn = [], vt = [], f = [], fn = [], ft = [];
		var ready = false;
		for(const line of this.text_obj.split("\n")) {
			//console.log(line);
			var word = line.split(" ");
			var head = word[0];
			if(head == "mtllib") {
				material_list = Mtl.load(this.text_mtl);
			}
			if(head == "usemtl") {
				if(ready) {
					this.mesh_list.push(this.generate(v, vn, vt, f, fn, ft, material_list, material_active));
					f = []; fn = []; ft = [];
				}
				ready = true;
				for(var i = 0; i < material_list.length; i++) {
					if(material_list[i].name == word[1]) {
						material_active = i;
						i = material_list.length;
					}
				}
			}
			else if(head == "v") {
				v.push([parseFloat(word[1]), parseFloat(word[2]), parseFloat(word[3])]);
			}
			else if(head == "vt") {
				vt.push([parseFloat(word[1]), parseFloat(word[2])]);
			}
			else if(head == "vn") {
				vn.push([parseFloat(word[1]), parseFloat(word[2]), parseFloat(word[3])]);
			}
			else if(head == "f") {
				for(var i = 3; i >= 1; i--) {
					var subword = word[word.length - i].split("/");
					if(vt.length == 0 && vn.length == 0) {
						f.push(parseInt(subword[0]) - 1);
					}
					else if(vn.length == 0) {
						f.push(parseInt(subword[0]) - 1);
						ft.push(parseInt(subword[1]) - 1);
					}
					else if(vt.length == 0) {
						f.push(parseInt(subword[0]) - 1);
						fn.push(parseInt(subword[2]) - 1);
					}
					else {
						f.push(parseInt(subword[0]) - 1);
						ft.push(parseInt(subword[1]) - 1);
						fn.push(parseInt(subword[2]) - 1);
					}
				}
			}
		}
		this.mesh_list.push(this.generate(v, vn, vt, f, fn, ft, material_list, material_active));
	}
	computeNormals() {
		for(var i = 0; i < this.mesh_list.length; i++) {
			this.mesh_list[i].computeNormals();
		}
	}
	initRenderer(a0, a1, a2, a3, a4) {
		a0 = a0 || 1; // not supposed to have nothing - first attribute is obligatory
		a1 = a1 || 0;
		a2 = a2 || 0;
		a3 = a3 || 0;
		a4 = a4 || 0;
		for(var i = 0; i < this.mesh_list.length; i++) {
			var renderer = new Renderer();
			renderer.initFromMesh(this.mesh_list[i], a0, a1, a2, a3, a4);
			this.renderer_list.push(renderer);
		}
	}
	linkMaterialToUniform(location, material_type) {
		this.location_list.push(location);
		this.material_type_list.push(material_type);
	}
	draw(mode) {
		mode = mode || gl.TRIANGLES;
		for(var i = 0; i < this.renderer_list.length; i++) {
			var material = this.mesh_list[i].material;
			for(var j = 0; j < this.location_list.length; j++) {				
				var type = this.material_type_list[j];
				var value;
				switch(type) {
					case Mtl.AMBIENT: value = material.ambient; break;
					case Mtl.DIFFUSE: value = material.diffuse; break;
					case Mtl.SPECULAR: value = material.specular; break;
					case Mtl.SHININESS: value = material.shininess; break;
					case Mtl.OPACITY: value = material.opacity; break;
					default: value = null;
				}
				if(type >= 4) {
					gl.uniform1f(this.location_list[j], value);
				}
				else {
					gl.uniform3fv(this.location_list[j], new Float32Array(value));
				}				
			}		
			this.renderer_list[i].draw(mode);
		}
	}
}
