// Shaders de las persianas de la página Contacto (GBlinds del diseño), copiados tal cual. No editar a mano.
// La duración de las ondas (RS) se interpola igual que en la referencia.
const RS = '1.60';
export const VERT = `#version 300 es
void main(){vec2 p=vec2(float((gl_VertexID<<1)&2),float(gl_VertexID&2));gl_Position=vec4(p*2.0-1.0,0.0,1.0);}`;
export const FRAG = `#version 300 es
precision highp float;precision highp int;
uniform vec2 uResolution;uniform float uTime;uniform vec2 uMouse;uniform float uAngle;uniform float uNoise;uniform float uBlindCount;uniform float uSpotlightRadius;uniform float uSpotlightSoftness;uniform float uSpotlightOpacity;uniform vec3 uColors[8];uniform int uColorCount;uniform float uShine;uniform float uRelief;uniform float uGlow;uniform float uSway;uniform float uSwayTime;uniform float uHover;uniform vec4 uWaves[4];uniform float uIntro;uniform float uGrainTime;uniform vec3 uLightColor;
out vec4 outColor;
float hash(vec2 p){vec3 q=fract(vec3(p.xyx)*0.1031);q+=dot(q,q.yzx+33.33);return fract((q.x+q.y)*q.z);}
vec2 rotate2D(vec2 p,float a){float c=cos(a);float s=sin(a);return mat2(c,-s,s,c)*p;}
vec2 blindSpace(vec2 uv0){float aspect=uResolution.x/uResolution.y;vec2 p=uv0*2.0-1.0;p.x*=aspect;vec2 pr=rotate2D(p,uAngle);pr.x/=aspect;return pr*0.5+0.5;}
vec3 gradientColor(float t){float tt=clamp(t,0.0,1.0);int count=max(uColorCount,2);float scaled=tt*float(count-1);int seg=min(int(floor(scaled)),count-2);float f=scaled-float(seg);if(tt>=1.0)return uColors[count-1];return mix(uColors[seg],uColors[seg+1],f);}
void main(){vec2 frag=gl_FragCoord.xy;vec2 uv0=frag/uResolution;vec2 uvMod=blindSpace(uv0);
float count=max(uBlindCount,1.0);float stripePhase=uvMod.x*count;
vec3 base=gradientColor(uvMod.x);
vec2 offset=uMouse/uResolution;float d=length(uv0-offset);float r=max(uSpotlightRadius,1e-4);
float spot=(1.0-2.0*pow(d/r,uSpotlightSoftness))*uSpotlightOpacity;
float slat=floor(stripePhase);float s=stripePhase-slat;
float stripeAA=clamp(count*1.25/min(uResolution.x,uResolution.y),0.001,0.12);
float edgeBlend=1.0-smoothstep(0.0,stripeAA,min(s,1.0-s));float across=mix(s,0.5,edgeBlend);float ramp=across;
float unit=min(uResolution.x,uResolution.y);float reach=max(uSpotlightRadius,0.05)*unit;vec2 toLight=uMouse-frag;float nearLight=exp(-dot(toLight,toLight)/(reach*reach));
float tilt=0.0;float pulse=0.0;
if(uSway>0.0){tilt+=uSway*0.5*sin(uSwayTime*0.9+slat*0.55)*(0.6+0.4*sin(uSwayTime*0.37+slat*0.21));}
tilt+=uHover*nearLight*0.7;
for(int i=0;i<4;i++){vec4 wave=uWaves[i];if(wave.w<=0.0)continue;float age=uTime-wave.z;if(age<0.0||age>${RS})continue;float life=age/${RS};vec2 origin=blindSpace(wave.xy/uResolution);float slats=abs(slat+0.5-origin.x*count);float front=age*max(count,4.0)*0.95;float k=(slats-front)/(0.8+life*1.2);float along=(uvMod.y-origin.y)/max(0.42+life*0.5,0.01);float fade=(1.0-life)*(1.0-life);float ring=exp(-k*k)*exp(-along*along)*fade*smoothstep(0.0,0.2,age);tilt+=ring*0.9;pulse+=ring;}
if(uIntro<1.0){float settle=smoothstep(0.0,1.0,clamp(uIntro*1.5-uv0.x*0.5,0.0,1.0));tilt-=(1.0-settle)*1.2;}
float edge=ramp;float calm=1.0-0.6*clamp(spot,0.0,1.0);
ramp=pow(clamp(ramp,0.0,1.0),exp(tilt*0.9));ramp*=1.0-0.3*min(pulse,1.0)*calm;
float crease=uRelief*0.38*smoothstep(0.62,1.0,ramp);
float sheen=uShine*exp(-pow((edge-0.035)/0.07,2.0))*(0.3+0.7*nearLight)*(1.0-edgeBlend);
vec3 lit=spot>0.0?uLightColor*spot:vec3(spot);lit+=uLightColor*min(pulse,1.0)*0.35*calm;
vec3 col=lit+base-vec3(ramp+crease);
vec3 haze=base*uGlow*0.4*smoothstep(0.0,1.0,spot)*(0.4+0.6*ramp);
col=col+haze+mix(base,uLightColor,0.45)*sheen*0.7;
vec3 over=max(col-0.8,0.0);col=min(col,vec3(0.8))+0.2*(1.0-exp(-over/0.2));
float luma=dot(clamp(col,0.0,1.0),vec3(0.2126,0.7152,0.0722));
float grain=0.5*(hash(frag+uGrainTime)+hash(frag.yx+uGrainTime*1.7))-0.5;col+=grain*uNoise*(0.45+0.55*smoothstep(0.0,0.5,luma));
col*=smoothstep(0.0,0.65,uIntro);outColor=vec4(clamp(col,0.0,1.0),1.0);}`;
