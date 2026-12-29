/**
 * @license
 * Copyright 2010-2026 Three.js Authors
 * SPDX-License-Identifier: MIT
 */const ha="187";const kn="",jt="srgb",ns="srgb-linear",is="linear",xt="srgb";const ka="300 es";function Jl(n){for(let e=n.length-1;e>=0;--e)if(n[e]>=65535)return!0;return!1}function or(n){return document.createElementNS("http://www.w3.org/1999/xhtml",n)}function $l(){const n=or("canvas");return n.style.display="block",n}const Ha={};function rs(...n){const e="THREE."+n.shift();console.log(e,...n)}function nl(n){const e=n[0];if(typeof e=="string"&&e.startsWith("TSL:")){const t=n[1];t&&t.isStackTrace?n[0]+=" "+t.getLocation():n[1]='Stack trace not available. Enable "THREE.Node.captureStackTrace" to capture stack traces.'}return n}function qe(...n){n=nl(n);const e="THREE."+n.shift();{const t=n[0];t&&t.isStackTrace?console.warn(t.getError(e)):console.warn(e,...n)}}function pt(...n){n=nl(n);const e="THREE."+n.shift();{const t=n[0];t&&t.isStackTrace?console.error(t.getError(e)):console.error(e,...n)}}function jr(...n){const e=n.join(" ");e in Ha||(Ha[e]=!0,qe(...n))}function Ql(n,e,t){return new Promise(function(i,r){function s(){switch(n.clientWaitSync(e,n.SYNC_FLUSH_COMMANDS_BIT,0)){case n.WAIT_FAILED:r();break;case n.TIMEOUT_EXPIRED:setTimeout(s,t);break;default:i()}}setTimeout(s,t)})}const jl={0:0,2:6,4:4,3:5,1:1,6:2,7:7,5:3};class ri{addEventListener(e,t){this._listeners===void 0&&(this._listeners={});const i=this._listeners;i[e]===void 0&&(i[e]=[]),i[e].indexOf(t)===-1&&i[e].push(t)}hasEventListener(e,t){const i=this._listeners;return i===void 0?!1:i[e]!==void 0&&i[e].indexOf(t)!==-1}removeEventListener(e,t){const i=this._listeners;if(i===void 0)return;const r=i[e];if(r!==void 0){const s=r.indexOf(t);s!==-1&&r.splice(s,1)}}dispatchEvent(e){const t=this._listeners;if(t===void 0)return;const i=t[e.type];if(i!==void 0){e.target=this;const r=i.slice(0);for(let s=0,a=r.length;s<a;s++)r[s].call(this,e);e.target=null}}}const Yt=["00","01","02","03","04","05","06","07","08","09","0a","0b","0c","0d","0e","0f","10","11","12","13","14","15","16","17","18","19","1a","1b","1c","1d","1e","1f","20","21","22","23","24","25","26","27","28","29","2a","2b","2c","2d","2e","2f","30","31","32","33","34","35","36","37","38","39","3a","3b","3c","3d","3e","3f","40","41","42","43","44","45","46","47","48","49","4a","4b","4c","4d","4e","4f","50","51","52","53","54","55","56","57","58","59","5a","5b","5c","5d","5e","5f","60","61","62","63","64","65","66","67","68","69","6a","6b","6c","6d","6e","6f","70","71","72","73","74","75","76","77","78","79","7a","7b","7c","7d","7e","7f","80","81","82","83","84","85","86","87","88","89","8a","8b","8c","8d","8e","8f","90","91","92","93","94","95","96","97","98","99","9a","9b","9c","9d","9e","9f","a0","a1","a2","a3","a4","a5","a6","a7","a8","a9","aa","ab","ac","ad","ae","af","b0","b1","b2","b3","b4","b5","b6","b7","b8","b9","ba","bb","bc","bd","be","bf","c0","c1","c2","c3","c4","c5","c6","c7","c8","c9","ca","cb","cc","cd","ce","cf","d0","d1","d2","d3","d4","d5","d6","d7","d8","d9","da","db","dc","dd","de","df","e0","e1","e2","e3","e4","e5","e6","e7","e8","e9","ea","eb","ec","ed","ee","ef","f0","f1","f2","f3","f4","f5","f6","f7","f8","f9","fa","fb","fc","fd","fe","ff"];let Va=1234567;const er=Math.PI/180,lr=180/Math.PI;function Ln(){const n=Math.random()*4294967295|0,e=Math.random()*4294967295|0,t=Math.random()*4294967295|0,i=Math.random()*4294967295|0;return(Yt[n&255]+Yt[n>>8&255]+Yt[n>>16&255]+Yt[n>>24&255]+"-"+Yt[e&255]+Yt[e>>8&255]+"-"+Yt[e>>16&15|64]+Yt[e>>24&255]+"-"+Yt[t&63|128]+Yt[t>>8&255]+"-"+Yt[t>>16&255]+Yt[t>>24&255]+Yt[i&255]+Yt[i>>8&255]+Yt[i>>16&255]+Yt[i>>24&255]).toLowerCase()}function at(n,e,t){return Math.max(e,Math.min(t,n))}function da(n,e){return(n%e+e)%e}function ec(n,e,t,i,r){return i+(n-e)*(r-i)/(t-e)}function tc(n,e,t){return n!==e?(t-n)/(e-n):0}function tr(n,e,t){return(1-t)*n+t*e}function nc(n,e,t,i){return tr(n,e,1-Math.exp(-t*i))}function ic(n,e=1){return e-Math.abs(da(n,e*2)-e)}function rc(n,e,t){return n<=e?0:n>=t?1:(n=(n-e)/(t-e),n*n*(3-2*n))}function sc(n,e,t){return n<=e?0:n>=t?1:(n=(n-e)/(t-e),n*n*n*(n*(n*6-15)+10))}function ac(n,e){return n+Math.floor(Math.random()*(e-n+1))}function oc(n,e){return n+Math.random()*(e-n)}function lc(n){return n*(.5-Math.random())}function cc(n){n!==void 0&&(Va=n);let e=Va+=1831565813;return e=Math.imul(e^e>>>15,e|1),e^=e+Math.imul(e^e>>>7,e|61),((e^e>>>14)>>>0)/4294967296}function uc(n){return n*er}function fc(n){return n*lr}function hc(n){return n>0&&Number.isInteger(n)&&2**Math.round(Math.log2(n))===n}function dc(n){return Math.pow(2,Math.ceil(Math.log(n)/Math.LN2))}function il(n){return Math.pow(2,Math.floor(Math.log(n)/Math.LN2))}function pc(n,e,t,i,r){const s=Math.cos,a=Math.sin,o=s(t/2),u=a(t/2),l=s((e+i)/2),c=a((e+i)/2),h=s((e-i)/2),f=a((e-i)/2),d=s((i-e)/2),p=a((i-e)/2);switch(r){case"XYX":n.set(o*c,u*h,u*f,o*l);break;case"YZY":n.set(u*f,o*c,u*h,o*l);break;case"ZXZ":n.set(u*h,u*f,o*c,o*l);break;case"XZX":n.set(o*c,u*p,u*d,o*l);break;case"YXY":n.set(u*d,o*c,u*p,o*l);break;case"ZYZ":n.set(u*p,u*d,o*c,o*l);break;default:qe("MathUtils: .setQuaternionFromProperEuler() encountered an unknown order: "+r)}}function us(n){switch(n.constructor){case Uint32Array:return 4294967295;case Uint16Array:return 65535;case Uint8Array:case Uint8ClampedArray:return 255;case Int32Array:return 2147483647;case Int16Array:return 32767;case Int8Array:return 127;default:return}}function pa(n,e){if(e.constructor===Float32Array)return n;const t=us(e);if(t===void 0)throw new Error("THREE.MathUtils: Invalid component type.");return Math.max(n/t,-1)}function ma(n,e){if(e.constructor===Float32Array)return n;const t=us(e);if(t===void 0)throw new Error("THREE.MathUtils: Invalid component type.");return Math.round(n*t)}const dn={DEG2RAD:er,RAD2DEG:lr,generateUUID:Ln,clamp:at,euclideanModulo:da,mapLinear:ec,inverseLerp:tc,lerp:tr,damp:nc,pingpong:ic,smoothstep:rc,smootherstep:sc,randInt:ac,randFloat:oc,randFloatSpread:lc,seededRandom:cc,degToRad:uc,radToDeg:fc,isPowerOfTwo:hc,ceilPowerOfTwo:dc,floorPowerOfTwo:il,setQuaternionFromProperEuler:pc,normalize:ma,denormalize:pa},Ca=class Ca{constructor(e=0,t=0){this.x=e,this.y=t}get width(){return this.x}set width(e){this.x=e}get height(){return this.y}set height(e){this.y=e}set(e,t){return this.x=e,this.y=t,this}setScalar(e){return this.x=e,this.y=e,this}setX(e){return this.x=e,this}setY(e){return this.y=e,this}setComponent(e,t){switch(e){case 0:this.x=t;break;case 1:this.y=t;break;default:throw new Error("THREE.Vector2: index is out of range: "+e)}return this}getComponent(e){switch(e){case 0:return this.x;case 1:return this.y;default:throw new Error("THREE.Vector2: index is out of range: "+e)}}clone(){return new this.constructor(this.x,this.y)}copy(e){return this.x=e.x,this.y=e.y,this}add(e){return this.x+=e.x,this.y+=e.y,this}addScalar(e){return this.x+=e,this.y+=e,this}addVectors(e,t){return this.x=e.x+t.x,this.y=e.y+t.y,this}addScaledVector(e,t){return this.x+=e.x*t,this.y+=e.y*t,this}sub(e){return this.x-=e.x,this.y-=e.y,this}subScalar(e){return this.x-=e,this.y-=e,this}subVectors(e,t){return this.x=e.x-t.x,this.y=e.y-t.y,this}multiply(e){return this.x*=e.x,this.y*=e.y,this}multiplyScalar(e){return this.x*=e,this.y*=e,this}divide(e){return this.x/=e.x,this.y/=e.y,this}divideScalar(e){return this.multiplyScalar(1/e)}applyMatrix3(e){const t=this.x,i=this.y,r=e.elements;return this.x=r[0]*t+r[3]*i+r[6],this.y=r[1]*t+r[4]*i+r[7],this}min(e){return this.x=Math.min(this.x,e.x),this.y=Math.min(this.y,e.y),this}max(e){return this.x=Math.max(this.x,e.x),this.y=Math.max(this.y,e.y),this}clamp(e,t){return this.x=at(this.x,e.x,t.x),this.y=at(this.y,e.y,t.y),this}clampScalar(e,t){return this.x=at(this.x,e,t),this.y=at(this.y,e,t),this}clampLength(e,t){const i=this.length();return this.divideScalar(i||1).multiplyScalar(at(i,e,t))}floor(){return this.x=Math.floor(this.x),this.y=Math.floor(this.y),this}ceil(){return this.x=Math.ceil(this.x),this.y=Math.ceil(this.y),this}round(){return this.x=Math.round(this.x),this.y=Math.round(this.y),this}roundToZero(){return this.x=Math.trunc(this.x),this.y=Math.trunc(this.y),this}negate(){return this.x=-this.x,this.y=-this.y,this}dot(e){return this.x*e.x+this.y*e.y}cross(e){return this.x*e.y-this.y*e.x}lengthSq(){return this.x*this.x+this.y*this.y}length(){return Math.sqrt(this.x*this.x+this.y*this.y)}manhattanLength(){return Math.abs(this.x)+Math.abs(this.y)}normalize(){return this.divideScalar(this.length()||1)}angle(){return Math.atan2(-this.y,-this.x)+Math.PI}angleTo(e){const t=Math.sqrt(this.lengthSq()*e.lengthSq());if(t===0)return Math.PI/2;const i=this.dot(e)/t;return Math.acos(at(i,-1,1))}distanceTo(e){return Math.sqrt(this.distanceToSquared(e))}distanceToSquared(e){const t=this.x-e.x,i=this.y-e.y;return t*t+i*i}manhattanDistanceTo(e){return Math.abs(this.x-e.x)+Math.abs(this.y-e.y)}setLength(e){return this.normalize().multiplyScalar(e)}lerp(e,t){return this.x+=(e.x-this.x)*t,this.y+=(e.y-this.y)*t,this}lerpVectors(e,t,i){return this.x=e.x+(t.x-e.x)*i,this.y=e.y+(t.y-e.y)*i,this}equals(e){return e.x===this.x&&e.y===this.y}fromArray(e,t=0){return this.x=e[t],this.y=e[t+1],this}toArray(e=[],t=0){return e[t]=this.x,e[t+1]=this.y,e}fromBufferAttribute(e,t){return this.x=e.getX(t),this.y=e.getY(t),this}rotateAround(e,t){const i=Math.cos(t),r=Math.sin(t),s=this.x-e.x,a=this.y-e.y;return this.x=s*i-a*r+e.x,this.y=s*r+a*i+e.y,this}random(){return this.x=Math.random(),this.y=Math.random(),this}*[Symbol.iterator](){yield this.x,yield this.y}};Ca.prototype.isVector2=!0;let ue=Ca;class Ui{constructor(e=0,t=0,i=0,r=1){this.isQuaternion=!0,this._x=e,this._y=t,this._z=i,this._w=r}static slerpFlat(e,t,i,r,s,a,o){let u=i[r+0],l=i[r+1],c=i[r+2],h=i[r+3],f=s[a+0],d=s[a+1],p=s[a+2],_=s[a+3];if(h!==_||u!==f||l!==d||c!==p){let m=u*f+l*d+c*p+h*_;m<0&&(f=-f,d=-d,p=-p,_=-_,m=-m);let g=1-o;if(m<.9995){const x=Math.acos(m),M=Math.sin(x);g=Math.sin(g*x)/M,o=Math.sin(o*x)/M,u=u*g+f*o,l=l*g+d*o,c=c*g+p*o,h=h*g+_*o}else{u=u*g+f*o,l=l*g+d*o,c=c*g+p*o,h=h*g+_*o;const x=1/Math.sqrt(u*u+l*l+c*c+h*h);u*=x,l*=x,c*=x,h*=x}}e[t]=u,e[t+1]=l,e[t+2]=c,e[t+3]=h}static multiplyQuaternionsFlat(e,t,i,r,s,a){const o=i[r],u=i[r+1],l=i[r+2],c=i[r+3],h=s[a],f=s[a+1],d=s[a+2],p=s[a+3];return e[t]=o*p+c*h+u*d-l*f,e[t+1]=u*p+c*f+l*h-o*d,e[t+2]=l*p+c*d+o*f-u*h,e[t+3]=c*p-o*h-u*f-l*d,e}get x(){return this._x}set x(e){this._x=e,this._onChangeCallback()}get y(){return this._y}set y(e){this._y=e,this._onChangeCallback()}get z(){return this._z}set z(e){this._z=e,this._onChangeCallback()}get w(){return this._w}set w(e){this._w=e,this._onChangeCallback()}set(e,t,i,r){return this._x=e,this._y=t,this._z=i,this._w=r,this._onChangeCallback(),this}clone(){return new this.constructor(this._x,this._y,this._z,this._w)}copy(e){return this._x=e.x,this._y=e.y,this._z=e.z,this._w=e.w,this._onChangeCallback(),this}setFromEuler(e,t=!0){const i=e._x,r=e._y,s=e._z,a=e._order,o=Math.cos,u=Math.sin,l=o(i/2),c=o(r/2),h=o(s/2),f=u(i/2),d=u(r/2),p=u(s/2);switch(a){case"XYZ":this._x=f*c*h+l*d*p,this._y=l*d*h-f*c*p,this._z=l*c*p+f*d*h,this._w=l*c*h-f*d*p;break;case"YXZ":this._x=f*c*h+l*d*p,this._y=l*d*h-f*c*p,this._z=l*c*p-f*d*h,this._w=l*c*h+f*d*p;break;case"ZXY":this._x=f*c*h-l*d*p,this._y=l*d*h+f*c*p,this._z=l*c*p+f*d*h,this._w=l*c*h-f*d*p;break;case"ZYX":this._x=f*c*h-l*d*p,this._y=l*d*h+f*c*p,this._z=l*c*p-f*d*h,this._w=l*c*h+f*d*p;break;case"YZX":this._x=f*c*h+l*d*p,this._y=l*d*h+f*c*p,this._z=l*c*p-f*d*h,this._w=l*c*h-f*d*p;break;case"XZY":this._x=f*c*h-l*d*p,this._y=l*d*h-f*c*p,this._z=l*c*p+f*d*h,this._w=l*c*h+f*d*p;break;default:qe("Quaternion: .setFromEuler() encountered an unknown order: "+a)}return t===!0&&this._onChangeCallback(),this}setFromAxisAngle(e,t){const i=t/2,r=Math.sin(i);return this._x=e.x*r,this._y=e.y*r,this._z=e.z*r,this._w=Math.cos(i),this._onChangeCallback(),this}setFromRotationMatrix(e){const t=e.elements,i=t[0],r=t[4],s=t[8],a=t[1],o=t[5],u=t[9],l=t[2],c=t[6],h=t[10],f=i+o+h;if(f>0){const d=.5/Math.sqrt(f+1);this._w=.25/d,this._x=(c-u)*d,this._y=(s-l)*d,this._z=(a-r)*d}else if(i>o&&i>h){const d=2*Math.sqrt(1+i-o-h);this._w=(c-u)/d,this._x=.25*d,this._y=(r+a)/d,this._z=(s+l)/d}else if(o>h){const d=2*Math.sqrt(1+o-i-h);this._w=(s-l)/d,this._x=(r+a)/d,this._y=.25*d,this._z=(u+c)/d}else{const d=2*Math.sqrt(1+h-i-o);this._w=(a-r)/d,this._x=(s+l)/d,this._y=(u+c)/d,this._z=.25*d}return this._onChangeCallback(),this}setFromUnitVectors(e,t){let i=e.dot(t)+1;return i<1e-8?(i=0,Math.abs(e.x)>Math.abs(e.z)?(this._x=-e.y,this._y=e.x,this._z=0,this._w=i):(this._x=0,this._y=-e.z,this._z=e.y,this._w=i)):(this._x=e.y*t.z-e.z*t.y,this._y=e.z*t.x-e.x*t.z,this._z=e.x*t.y-e.y*t.x,this._w=i),this.normalize()}angleTo(e){return 2*Math.acos(Math.abs(at(this.dot(e),-1,1)))}rotateTowards(e,t){const i=this.angleTo(e);if(i===0)return this;const r=Math.min(1,t/i);return this.slerp(e,r),this}identity(){return this.set(0,0,0,1)}invert(){return this.conjugate()}conjugate(){return this._x*=-1,this._y*=-1,this._z*=-1,this._onChangeCallback(),this}dot(e){return this._x*e._x+this._y*e._y+this._z*e._z+this._w*e._w}lengthSq(){return this._x*this._x+this._y*this._y+this._z*this._z+this._w*this._w}length(){return Math.sqrt(this._x*this._x+this._y*this._y+this._z*this._z+this._w*this._w)}normalize(){let e=this.length();return e===0?(this._x=0,this._y=0,this._z=0,this._w=1):(e=1/e,this._x=this._x*e,this._y=this._y*e,this._z=this._z*e,this._w=this._w*e),this._onChangeCallback(),this}multiply(e){return this.multiplyQuaternions(this,e)}premultiply(e){return this.multiplyQuaternions(e,this)}multiplyQuaternions(e,t){const i=e._x,r=e._y,s=e._z,a=e._w,o=t._x,u=t._y,l=t._z,c=t._w;return this._x=i*c+a*o+r*l-s*u,this._y=r*c+a*u+s*o-i*l,this._z=s*c+a*l+i*u-r*o,this._w=a*c-i*o-r*u-s*l,this._onChangeCallback(),this}slerp(e,t){let i=e._x,r=e._y,s=e._z,a=e._w,o=this.dot(e);o<0&&(i=-i,r=-r,s=-s,a=-a,o=-o);let u=1-t;if(o<.9995){const l=Math.acos(o),c=Math.sin(l);u=Math.sin(u*l)/c,t=Math.sin(t*l)/c,this._x=this._x*u+i*t,this._y=this._y*u+r*t,this._z=this._z*u+s*t,this._w=this._w*u+a*t,this._onChangeCallback()}else this._x=this._x*u+i*t,this._y=this._y*u+r*t,this._z=this._z*u+s*t,this._w=this._w*u+a*t,this.normalize();return this}slerpQuaternions(e,t,i){return this.copy(e).slerp(t,i)}random(){const e=2*Math.PI*Math.random(),t=2*Math.PI*Math.random(),i=Math.random(),r=Math.sqrt(1-i),s=Math.sqrt(i);return this.set(r*Math.sin(e),r*Math.cos(e),s*Math.sin(t),s*Math.cos(t))}equals(e){return e._x===this._x&&e._y===this._y&&e._z===this._z&&e._w===this._w}fromArray(e,t=0){return this._x=e[t],this._y=e[t+1],this._z=e[t+2],this._w=e[t+3],this._onChangeCallback(),this}toArray(e=[],t=0){return e[t]=this._x,e[t+1]=this._y,e[t+2]=this._z,e[t+3]=this._w,e}fromBufferAttribute(e,t){return this._x=e.getX(t),this._y=e.getY(t),this._z=e.getZ(t),this._w=e.getW(t),this._onChangeCallback(),this}toJSON(){return this.toArray()}_onChange(e){return this._onChangeCallback=e,this}_onChangeCallback(){}*[Symbol.iterator](){yield this._x,yield this._y,yield this._z,yield this._w}}const Pa=class Pa{constructor(e=0,t=0,i=0){this.x=e,this.y=t,this.z=i}set(e,t,i){return i===void 0&&(i=this.z),this.x=e,this.y=t,this.z=i,this}setScalar(e){return this.x=e,this.y=e,this.z=e,this}setX(e){return this.x=e,this}setY(e){return this.y=e,this}setZ(e){return this.z=e,this}setComponent(e,t){switch(e){case 0:this.x=t;break;case 1:this.y=t;break;case 2:this.z=t;break;default:throw new Error("THREE.Vector3: index is out of range: "+e)}return this}getComponent(e){switch(e){case 0:return this.x;case 1:return this.y;case 2:return this.z;default:throw new Error("THREE.Vector3: index is out of range: "+e)}}clone(){return new this.constructor(this.x,this.y,this.z)}copy(e){return this.x=e.x,this.y=e.y,this.z=e.z,this}add(e){return this.x+=e.x,this.y+=e.y,this.z+=e.z,this}addScalar(e){return this.x+=e,this.y+=e,this.z+=e,this}addVectors(e,t){return this.x=e.x+t.x,this.y=e.y+t.y,this.z=e.z+t.z,this}addScaledVector(e,t){return this.x+=e.x*t,this.y+=e.y*t,this.z+=e.z*t,this}sub(e){return this.x-=e.x,this.y-=e.y,this.z-=e.z,this}subScalar(e){return this.x-=e,this.y-=e,this.z-=e,this}subVectors(e,t){return this.x=e.x-t.x,this.y=e.y-t.y,this.z=e.z-t.z,this}multiply(e){return this.x*=e.x,this.y*=e.y,this.z*=e.z,this}multiplyScalar(e){return this.x*=e,this.y*=e,this.z*=e,this}multiplyVectors(e,t){return this.x=e.x*t.x,this.y=e.y*t.y,this.z=e.z*t.z,this}applyEuler(e){return this.applyQuaternion(Wa.setFromEuler(e))}applyAxisAngle(e,t){return this.applyQuaternion(Wa.setFromAxisAngle(e,t))}applyMatrix3(e){const t=this.x,i=this.y,r=this.z,s=e.elements;return this.x=s[0]*t+s[3]*i+s[6]*r,this.y=s[1]*t+s[4]*i+s[7]*r,this.z=s[2]*t+s[5]*i+s[8]*r,this}applyNormalMatrix(e){return this.applyMatrix3(e).normalize()}applyMatrix4(e){const t=this.x,i=this.y,r=this.z,s=e.elements,a=1/(s[3]*t+s[7]*i+s[11]*r+s[15]);return this.x=(s[0]*t+s[4]*i+s[8]*r+s[12])*a,this.y=(s[1]*t+s[5]*i+s[9]*r+s[13])*a,this.z=(s[2]*t+s[6]*i+s[10]*r+s[14])*a,this}applyQuaternion(e){const t=this.x,i=this.y,r=this.z,s=e.x,a=e.y,o=e.z,u=e.w,l=2*(a*r-o*i),c=2*(o*t-s*r),h=2*(s*i-a*t);return this.x=t+u*l+a*h-o*c,this.y=i+u*c+o*l-s*h,this.z=r+u*h+s*c-a*l,this}project(e){return this.applyMatrix4(e.matrixWorldInverse).applyMatrix4(e.projectionMatrix)}unproject(e){return this.applyMatrix4(e.projectionMatrixInverse).applyMatrix4(e.matrixWorld)}transformDirection(e){const t=this.x,i=this.y,r=this.z,s=e.elements;return this.x=s[0]*t+s[4]*i+s[8]*r,this.y=s[1]*t+s[5]*i+s[9]*r,this.z=s[2]*t+s[6]*i+s[10]*r,this.normalize()}divide(e){return this.x/=e.x,this.y/=e.y,this.z/=e.z,this}divideScalar(e){return this.multiplyScalar(1/e)}min(e){return this.x=Math.min(this.x,e.x),this.y=Math.min(this.y,e.y),this.z=Math.min(this.z,e.z),this}max(e){return this.x=Math.max(this.x,e.x),this.y=Math.max(this.y,e.y),this.z=Math.max(this.z,e.z),this}clamp(e,t){return this.x=at(this.x,e.x,t.x),this.y=at(this.y,e.y,t.y),this.z=at(this.z,e.z,t.z),this}clampScalar(e,t){return this.x=at(this.x,e,t),this.y=at(this.y,e,t),this.z=at(this.z,e,t),this}clampLength(e,t){const i=this.length();return this.divideScalar(i||1).multiplyScalar(at(i,e,t))}floor(){return this.x=Math.floor(this.x),this.y=Math.floor(this.y),this.z=Math.floor(this.z),this}ceil(){return this.x=Math.ceil(this.x),this.y=Math.ceil(this.y),this.z=Math.ceil(this.z),this}round(){return this.x=Math.round(this.x),this.y=Math.round(this.y),this.z=Math.round(this.z),this}roundToZero(){return this.x=Math.trunc(this.x),this.y=Math.trunc(this.y),this.z=Math.trunc(this.z),this}negate(){return this.x=-this.x,this.y=-this.y,this.z=-this.z,this}dot(e){return this.x*e.x+this.y*e.y+this.z*e.z}lengthSq(){return this.x*this.x+this.y*this.y+this.z*this.z}length(){return Math.sqrt(this.x*this.x+this.y*this.y+this.z*this.z)}manhattanLength(){return Math.abs(this.x)+Math.abs(this.y)+Math.abs(this.z)}normalize(){return this.divideScalar(this.length()||1)}setLength(e){return this.normalize().multiplyScalar(e)}lerp(e,t){return this.x+=(e.x-this.x)*t,this.y+=(e.y-this.y)*t,this.z+=(e.z-this.z)*t,this}lerpVectors(e,t,i){return this.x=e.x+(t.x-e.x)*i,this.y=e.y+(t.y-e.y)*i,this.z=e.z+(t.z-e.z)*i,this}cross(e){return this.crossVectors(this,e)}crossVectors(e,t){const i=e.x,r=e.y,s=e.z,a=t.x,o=t.y,u=t.z;return this.x=r*u-s*o,this.y=s*a-i*u,this.z=i*o-r*a,this}projectOnVector(e){const t=e.lengthSq();if(t===0)return this.set(0,0,0);const i=e.dot(this)/t;return this.copy(e).multiplyScalar(i)}projectOnPlane(e){return xs.copy(this).projectOnVector(e),this.sub(xs)}reflect(e){return this.sub(xs.copy(e).multiplyScalar(2*this.dot(e)))}angleTo(e){const t=Math.sqrt(this.lengthSq()*e.lengthSq());if(t===0)return Math.PI/2;const i=this.dot(e)/t;return Math.acos(at(i,-1,1))}distanceTo(e){return Math.sqrt(this.distanceToSquared(e))}distanceToSquared(e){const t=this.x-e.x,i=this.y-e.y,r=this.z-e.z;return t*t+i*i+r*r}manhattanDistanceTo(e){return Math.abs(this.x-e.x)+Math.abs(this.y-e.y)+Math.abs(this.z-e.z)}setFromSpherical(e){return this.setFromSphericalCoords(e.radius,e.phi,e.theta)}setFromSphericalCoords(e,t,i){const r=Math.sin(t)*e;return this.x=r*Math.sin(i),this.y=Math.cos(t)*e,this.z=r*Math.cos(i),this}setFromCylindrical(e){return this.setFromCylindricalCoords(e.radius,e.theta,e.y)}setFromCylindricalCoords(e,t,i){return this.x=e*Math.sin(t),this.y=i,this.z=e*Math.cos(t),this}setFromMatrixPosition(e){const t=e.elements;return this.x=t[12],this.y=t[13],this.z=t[14],this}setFromMatrixScale(e){const t=this.setFromMatrixColumn(e,0).length(),i=this.setFromMatrixColumn(e,1).length(),r=this.setFromMatrixColumn(e,2).length();return this.x=t,this.y=i,this.z=r,this}setFromMatrixColumn(e,t){return this.fromArray(e.elements,t*4)}setFromMatrix3Column(e,t){return this.fromArray(e.elements,t*3)}setFromEuler(e){return this.x=e._x,this.y=e._y,this.z=e._z,this}setFromColor(e){return this.x=e.r,this.y=e.g,this.z=e.b,this}equals(e){return e.x===this.x&&e.y===this.y&&e.z===this.z}fromArray(e,t=0){return this.x=e[t],this.y=e[t+1],this.z=e[t+2],this}toArray(e=[],t=0){return e[t]=this.x,e[t+1]=this.y,e[t+2]=this.z,e}fromBufferAttribute(e,t){return this.x=e.getX(t),this.y=e.getY(t),this.z=e.getZ(t),this}random(){return this.x=Math.random(),this.y=Math.random(),this.z=Math.random(),this}randomDirection(){const e=Math.random()*Math.PI*2,t=Math.random()*2-1,i=Math.sqrt(1-t*t);return this.x=i*Math.cos(e),this.y=t,this.z=i*Math.sin(e),this}*[Symbol.iterator](){yield this.x,yield this.y,yield this.z}};Pa.prototype.isVector3=!0;let z=Pa;const xs=new z,Wa=new Ui,Da=class Da{constructor(e,t,i,r,s,a,o,u,l){this.elements=[1,0,0,0,1,0,0,0,1],e!==void 0&&this.set(e,t,i,r,s,a,o,u,l)}set(e,t,i,r,s,a,o,u,l){const c=this.elements;return c[0]=e,c[1]=r,c[2]=o,c[3]=t,c[4]=s,c[5]=u,c[6]=i,c[7]=a,c[8]=l,this}identity(){return this.set(1,0,0,0,1,0,0,0,1),this}copy(e){const t=this.elements,i=e.elements;return t[0]=i[0],t[1]=i[1],t[2]=i[2],t[3]=i[3],t[4]=i[4],t[5]=i[5],t[6]=i[6],t[7]=i[7],t[8]=i[8],this}extractBasis(e,t,i){return e.setFromMatrix3Column(this,0),t.setFromMatrix3Column(this,1),i.setFromMatrix3Column(this,2),this}setFromMatrix4(e){const t=e.elements;return this.set(t[0],t[4],t[8],t[1],t[5],t[9],t[2],t[6],t[10]),this}multiply(e){return this.multiplyMatrices(this,e)}premultiply(e){return this.multiplyMatrices(e,this)}multiplyMatrices(e,t){const i=e.elements,r=t.elements,s=this.elements,a=i[0],o=i[3],u=i[6],l=i[1],c=i[4],h=i[7],f=i[2],d=i[5],p=i[8],_=r[0],m=r[3],g=r[6],x=r[1],M=r[4],S=r[7],E=r[2],A=r[5],v=r[8];return s[0]=a*_+o*x+u*E,s[3]=a*m+o*M+u*A,s[6]=a*g+o*S+u*v,s[1]=l*_+c*x+h*E,s[4]=l*m+c*M+h*A,s[7]=l*g+c*S+h*v,s[2]=f*_+d*x+p*E,s[5]=f*m+d*M+p*A,s[8]=f*g+d*S+p*v,this}multiplyScalar(e){const t=this.elements;return t[0]*=e,t[3]*=e,t[6]*=e,t[1]*=e,t[4]*=e,t[7]*=e,t[2]*=e,t[5]*=e,t[8]*=e,this}determinant(){const e=this.elements,t=e[0],i=e[1],r=e[2],s=e[3],a=e[4],o=e[5],u=e[6],l=e[7],c=e[8];return t*a*c-t*o*l-i*s*c+i*o*u+r*s*l-r*a*u}invert(){const e=this.elements,t=e[0],i=e[1],r=e[2],s=e[3],a=e[4],o=e[5],u=e[6],l=e[7],c=e[8],h=c*a-o*l,f=o*u-c*s,d=l*s-a*u,p=t*h+i*f+r*d;if(p===0)return this.set(0,0,0,0,0,0,0,0,0);const _=1/p;return e[0]=h*_,e[1]=(r*l-c*i)*_,e[2]=(o*i-r*a)*_,e[3]=f*_,e[4]=(c*t-r*u)*_,e[5]=(r*s-o*t)*_,e[6]=d*_,e[7]=(i*u-l*t)*_,e[8]=(a*t-i*s)*_,this}transpose(){let e;const t=this.elements;return e=t[1],t[1]=t[3],t[3]=e,e=t[2],t[2]=t[6],t[6]=e,e=t[5],t[5]=t[7],t[7]=e,this}getNormalMatrix(e){return this.setFromMatrix4(e).invert().transpose()}transposeIntoArray(e){const t=this.elements;return e[0]=t[0],e[1]=t[3],e[2]=t[6],e[3]=t[1],e[4]=t[4],e[5]=t[7],e[6]=t[2],e[7]=t[5],e[8]=t[8],this}setUvTransform(e,t,i,r,s,a,o){const u=Math.cos(s),l=Math.sin(s);return this.set(i*u,i*l,-i*(u*a+l*o)+a+e,-r*l,r*u,-r*(-l*a+u*o)+o+t,0,0,1),this}scale(e,t){return jr("Matrix3: .scale() is deprecated. Use .makeScale() instead."),this.premultiply(vs.makeScale(e,t)),this}rotate(e){return jr("Matrix3: .rotate() is deprecated. Use .makeRotation() instead."),this.premultiply(vs.makeRotation(-e)),this}translate(e,t){return jr("Matrix3: .translate() is deprecated. Use .makeTranslation() instead."),this.premultiply(vs.makeTranslation(e,t)),this}makeTranslation(e,t){return e.isVector2?this.set(1,0,e.x,0,1,e.y,0,0,1):this.set(1,0,e,0,1,t,0,0,1),this}makeRotation(e){const t=Math.cos(e),i=Math.sin(e);return this.set(t,-i,0,i,t,0,0,0,1),this}makeScale(e,t){return this.set(e,0,0,0,t,0,0,0,1),this}equals(e){const t=this.elements,i=e.elements;for(let r=0;r<9;r++)if(t[r]!==i[r])return!1;return!0}fromArray(e,t=0){for(let i=0;i<9;i++)this.elements[i]=e[i+t];return this}toArray(e=[],t=0){const i=this.elements;return e[t]=i[0],e[t+1]=i[1],e[t+2]=i[2],e[t+3]=i[3],e[t+4]=i[4],e[t+5]=i[5],e[t+6]=i[6],e[t+7]=i[7],e[t+8]=i[8],e}clone(){return new this.constructor().fromArray(this.elements)}};Da.prototype.isMatrix3=!0;let Ke=Da;const vs=new Ke,Xa=new Ke().set(.4123908,.3575843,.1804808,.212639,.7151687,.0721923,.0193308,.1191948,.9505322),qa=new Ke().set(3.2409699,-1.5373832,-.4986108,-.9692436,1.8759675,.0415551,.0556301,-.203977,1.0569715);function mc(){const n={enabled:!0,workingColorSpace:ns,spaces:{},convert:function(r,s,a){return this.enabled===!1||s===a||!s||!a||(this.spaces[s].transfer===xt&&(r.r=Cn(r.r),r.g=Cn(r.g),r.b=Cn(r.b)),this.spaces[s].primaries!==this.spaces[a].primaries&&(r.applyMatrix3(this.spaces[s].toXYZ),r.applyMatrix3(this.spaces[a].fromXYZ)),this.spaces[a].transfer===xt&&(r.r=Pi(r.r),r.g=Pi(r.g),r.b=Pi(r.b))),r},workingToColorSpace:function(r,s){return this.convert(r,this.workingColorSpace,s)},colorSpaceToWorking:function(r,s){return this.convert(r,s,this.workingColorSpace)},getPrimaries:function(r){return this.spaces[r].primaries},getTransfer:function(r){return r===kn?is:this.spaces[r].transfer},getToneMappingMode:function(r){return this.spaces[r].outputColorSpaceConfig.toneMappingMode||"standard"},getLuminanceCoefficients:function(r,s=this.workingColorSpace){return r.fromArray(this.spaces[s].luminanceCoefficients)},define:function(r){Object.assign(this.spaces,r)},_getMatrix:function(r,s,a){return r.copy(this.spaces[a].fromXYZ).multiply(this.spaces[s].toXYZ)},_getDrawingBufferColorSpace:function(r){return this.spaces[r].outputColorSpaceConfig.drawingBufferColorSpace},_getUnpackColorSpace:function(r=this.workingColorSpace){return this.spaces[r].workingColorSpaceConfig.unpackColorSpace}},e=[.64,.33,.3,.6,.15,.06],t=[.2126,.7152,.0722],i=[.3127,.329];return n.define({[ns]:{primaries:e,whitePoint:i,transfer:is,toXYZ:Xa,fromXYZ:qa,luminanceCoefficients:t,workingColorSpaceConfig:{unpackColorSpace:jt},outputColorSpaceConfig:{drawingBufferColorSpace:jt}},[jt]:{primaries:e,whitePoint:i,transfer:xt,toXYZ:Xa,fromXYZ:qa,luminanceCoefficients:t,outputColorSpaceConfig:{drawingBufferColorSpace:jt}}}),n}const ut=mc();function Cn(n){return n<.04045?n*.0773993808:Math.pow(n*.9478672986+.0521327014,2.4)}function Pi(n){return n<.0031308?n*12.92:1.055*Math.pow(n,.41666)-.055}let li;class gc{static getDataURL(e,t="image/png"){if(/^data:/i.test(e.src)||typeof HTMLCanvasElement>"u")return e.src;let i;if(e instanceof HTMLCanvasElement)i=e;else{li===void 0&&(li=or("canvas")),li.width=e.width,li.height=e.height;const r=li.getContext("2d");e instanceof ImageData?r.putImageData(e,0,0):r.drawImage(e,0,0,e.width,e.height),i=li}return i.toDataURL(t)}static sRGBToLinear(e){if(typeof HTMLImageElement<"u"&&e instanceof HTMLImageElement||typeof HTMLCanvasElement<"u"&&e instanceof HTMLCanvasElement||typeof ImageBitmap<"u"&&e instanceof ImageBitmap){const t=or("canvas");t.width=e.width,t.height=e.height;const i=t.getContext("2d");i.drawImage(e,0,0,e.width,e.height);const r=i.getImageData(0,0,e.width,e.height),s=r.data;for(let a=0;a<s.length;a++)s[a]=Cn(s[a]/255)*255;return i.putImageData(r,0,0),t}else if(e.data){const t=e.data.slice(0);for(let i=0;i<t.length;i++)t instanceof Uint8Array||t instanceof Uint8ClampedArray?t[i]=Math.floor(Cn(t[i]/255)*255):t[i]=Cn(t[i]);return{data:t,width:e.width,height:e.height}}else return qe("ImageUtils.sRGBToLinear(): Unsupported image type. No color space conversion applied."),e}}let _c=0;class ga{constructor(e=null){this.isTextureSource=!0,Object.defineProperty(this,"id",{value:_c++}),this.uuid=Ln(),this.data=e,this.dataReady=!0,this.version=0}getSize(e){const t=this.data;return typeof HTMLVideoElement<"u"&&t instanceof HTMLVideoElement?e.set(t.videoWidth,t.videoHeight,0):typeof VideoFrame<"u"&&t instanceof VideoFrame?e.set(t.displayWidth,t.displayHeight,0):t!==null?e.set(t.width||0,t.height||0,t.depth||0):e.set(0,0,0),e}set needsUpdate(e){e===!0&&this.version++}toJSON(e){const t=e===void 0||typeof e=="string";if(!t&&e.images[this.uuid]!==void 0)return e.images[this.uuid];const i={uuid:this.uuid,url:""},r=this.data;if(r!==null){let s;if(Array.isArray(r)){s=[];for(let a=0,o=r.length;a<o;a++)r[a].isDataTexture?s.push(Ss(r[a].image)):s.push(Ss(r[a]))}else s=Ss(r);i.url=s}return t||(e.images[this.uuid]=i),i}}function Ss(n){return typeof HTMLImageElement<"u"&&n instanceof HTMLImageElement||typeof HTMLCanvasElement<"u"&&n instanceof HTMLCanvasElement||typeof ImageBitmap<"u"&&n instanceof ImageBitmap?gc.getDataURL(n):n.data?{data:Array.from(n.data),width:n.width,height:n.height,type:n.data.constructor.name}:(qe("Texture: Unable to serialize Texture."),{})}let xc=0;const Ms=new z;class Ht extends ri{constructor(e=Ht.DEFAULT_IMAGE,t=Ht.DEFAULT_MAPPING,i=1001,r=1001,s=1006,a=1008,o=1023,u=1009,l=Ht.DEFAULT_ANISOTROPY,c=kn){super(),this.isTexture=!0,Object.defineProperty(this,"id",{value:xc++}),this.uuid=Ln(),this.name="",this.source=new ga(e),this.mipmaps=[],this.mapping=t,this.channel=0,this.wrapS=i,this.wrapT=r,this.magFilter=s,this.minFilter=a,this.anisotropy=l,this.format=o,this.internalFormat=null,this.type=u,this.offset=new ue(0,0),this.repeat=new ue(1,1),this.center=new ue(0,0),this.rotation=0,this.matrixAutoUpdate=!0,this.matrix=new Ke,this.generateMipmaps=!0,this.mipmapsAutoUpdate=!0,this.premultiplyAlpha=!1,this.flipY=!0,this.unpackAlignment=4,this.colorSpace=c,this.userData={},this.updateRanges=[],this.version=0,this.onUpdate=null,this.renderTarget=null,this.isRenderTargetTexture=!1,this.isArrayTexture=!!(e&&e.depth&&e.depth>1),this.pmremVersion=0,this.isPMREMTexture=!1,this.normalized=!1}get width(){return this.source.getSize(Ms).x}get height(){return this.source.getSize(Ms).y}get depth(){return this.source.getSize(Ms).z}get image(){return this.source.data}set image(e){this.source.data=e}updateMatrix(){this.matrix.setUvTransform(this.offset.x,this.offset.y,this.repeat.x,this.repeat.y,this.rotation,this.center.x,this.center.y)}addUpdateRange(e,t){this.updateRanges.push({start:e,count:t})}clearUpdateRanges(){this.updateRanges.length=0}clone(){return new this.constructor().copy(this)}copy(e){return this.name=e.name,this.source=e.source,this.mipmaps=e.mipmaps.slice(0),this.mapping=e.mapping,this.channel=e.channel,this.wrapS=e.wrapS,this.wrapT=e.wrapT,this.magFilter=e.magFilter,this.minFilter=e.minFilter,this.anisotropy=e.anisotropy,this.format=e.format,this.internalFormat=e.internalFormat,this.type=e.type,this.normalized=e.normalized,this.offset.copy(e.offset),this.repeat.copy(e.repeat),this.center.copy(e.center),this.rotation=e.rotation,this.matrixAutoUpdate=e.matrixAutoUpdate,this.matrix.copy(e.matrix),this.generateMipmaps=e.generateMipmaps,this.mipmapsAutoUpdate=e.mipmapsAutoUpdate,this.premultiplyAlpha=e.premultiplyAlpha,this.flipY=e.flipY,this.unpackAlignment=e.unpackAlignment,this.colorSpace=e.colorSpace,this.renderTarget=e.renderTarget,this.isRenderTargetTexture=e.isRenderTargetTexture,this.isPMREMTexture=e.isPMREMTexture,this.isArrayTexture=e.isArrayTexture,this.userData=JSON.parse(JSON.stringify(e.userData)),this.needsUpdate=!0,this}setValues(e){for(const t in e){const i=e[t];if(i===void 0){qe(`Texture.setValues(): parameter '${t}' has value of undefined.`);continue}const r=this[t];if(r===void 0){qe(`Texture.setValues(): property '${t}' does not exist.`);continue}r&&i&&r.isVector2&&i.isVector2||r&&i&&r.isVector3&&i.isVector3||r&&i&&r.isMatrix3&&i.isMatrix3?r.copy(i):this[t]=i}}toJSON(e){const t=e===void 0||typeof e=="string";if(!t&&e.textures[this.uuid]!==void 0)return e.textures[this.uuid];const i={metadata:{version:4.7,type:"Texture",generator:"Texture.toJSON"},uuid:this.uuid,name:this.name,image:this.source.toJSON(e).uuid,mapping:this.mapping,channel:this.channel,repeat:[this.repeat.x,this.repeat.y],offset:[this.offset.x,this.offset.y],center:[this.center.x,this.center.y],rotation:this.rotation,wrap:[this.wrapS,this.wrapT],format:this.format,internalFormat:this.internalFormat,type:this.type,normalized:this.normalized,colorSpace:this.colorSpace,minFilter:this.minFilter,magFilter:this.magFilter,anisotropy:this.anisotropy,flipY:this.flipY,generateMipmaps:this.generateMipmaps,mipmapsAutoUpdate:this.mipmapsAutoUpdate,premultiplyAlpha:this.premultiplyAlpha,unpackAlignment:this.unpackAlignment};return Object.keys(this.userData).length>0&&(i.userData=this.userData),t||(e.textures[this.uuid]=i),i}dispose(){this.dispatchEvent({type:"dispose"})}transformUv(e){if(this.mapping!==300)return e;if(e.applyMatrix3(this.matrix),e.x<0||e.x>1)switch(this.wrapS){case 1e3:e.x=e.x-Math.floor(e.x);break;case 1001:e.x=e.x<0?0:1;break;case 1002:Math.abs(Math.floor(e.x)%2)===1?e.x=Math.ceil(e.x)-e.x:e.x=e.x-Math.floor(e.x);break}if(e.y<0||e.y>1)switch(this.wrapT){case 1e3:e.y=e.y-Math.floor(e.y);break;case 1001:e.y=e.y<0?0:1;break;case 1002:Math.abs(Math.floor(e.y)%2)===1?e.y=Math.ceil(e.y)-e.y:e.y=e.y-Math.floor(e.y);break}return this.flipY&&(e.y=1-e.y),e}set needsUpdate(e){e===!0&&(this.version++,this.source.needsUpdate=!0)}set needsPMREMUpdate(e){e===!0&&this.pmremVersion++}}Ht.DEFAULT_IMAGE=null;Ht.DEFAULT_MAPPING=300;Ht.DEFAULT_ANISOTROPY=1;const La=class La{constructor(e=0,t=0,i=0,r=1){this.x=e,this.y=t,this.z=i,this.w=r}get width(){return this.z}set width(e){this.z=e}get height(){return this.w}set height(e){this.w=e}set(e,t,i,r){return this.x=e,this.y=t,this.z=i,this.w=r,this}setScalar(e){return this.x=e,this.y=e,this.z=e,this.w=e,this}setX(e){return this.x=e,this}setY(e){return this.y=e,this}setZ(e){return this.z=e,this}setW(e){return this.w=e,this}setComponent(e,t){switch(e){case 0:this.x=t;break;case 1:this.y=t;break;case 2:this.z=t;break;case 3:this.w=t;break;default:throw new Error("THREE.Vector4: index is out of range: "+e)}return this}getComponent(e){switch(e){case 0:return this.x;case 1:return this.y;case 2:return this.z;case 3:return this.w;default:throw new Error("THREE.Vector4: index is out of range: "+e)}}clone(){return new this.constructor(this.x,this.y,this.z,this.w)}copy(e){return this.x=e.x,this.y=e.y,this.z=e.z,this.w=e.w!==void 0?e.w:1,this}add(e){return this.x+=e.x,this.y+=e.y,this.z+=e.z,this.w+=e.w,this}addScalar(e){return this.x+=e,this.y+=e,this.z+=e,this.w+=e,this}addVectors(e,t){return this.x=e.x+t.x,this.y=e.y+t.y,this.z=e.z+t.z,this.w=e.w+t.w,this}addScaledVector(e,t){return this.x+=e.x*t,this.y+=e.y*t,this.z+=e.z*t,this.w+=e.w*t,this}sub(e){return this.x-=e.x,this.y-=e.y,this.z-=e.z,this.w-=e.w,this}subScalar(e){return this.x-=e,this.y-=e,this.z-=e,this.w-=e,this}subVectors(e,t){return this.x=e.x-t.x,this.y=e.y-t.y,this.z=e.z-t.z,this.w=e.w-t.w,this}multiply(e){return this.x*=e.x,this.y*=e.y,this.z*=e.z,this.w*=e.w,this}multiplyScalar(e){return this.x*=e,this.y*=e,this.z*=e,this.w*=e,this}applyMatrix4(e){const t=this.x,i=this.y,r=this.z,s=this.w,a=e.elements;return this.x=a[0]*t+a[4]*i+a[8]*r+a[12]*s,this.y=a[1]*t+a[5]*i+a[9]*r+a[13]*s,this.z=a[2]*t+a[6]*i+a[10]*r+a[14]*s,this.w=a[3]*t+a[7]*i+a[11]*r+a[15]*s,this}divide(e){return this.x/=e.x,this.y/=e.y,this.z/=e.z,this.w/=e.w,this}divideScalar(e){return this.multiplyScalar(1/e)}setAxisAngleFromQuaternion(e){this.w=2*Math.acos(e.w);const t=Math.sqrt(1-e.w*e.w);return t<1e-4?(this.x=1,this.y=0,this.z=0):(this.x=e.x/t,this.y=e.y/t,this.z=e.z/t),this}setAxisAngleFromRotationMatrix(e){let t,i,r,s;const u=e.elements,l=u[0],c=u[4],h=u[8],f=u[1],d=u[5],p=u[9],_=u[2],m=u[6],g=u[10];if(Math.abs(c-f)<.01&&Math.abs(h-_)<.01&&Math.abs(p-m)<.01){if(Math.abs(c+f)<.1&&Math.abs(h+_)<.1&&Math.abs(p+m)<.1&&Math.abs(l+d+g-3)<.1)return this.set(1,0,0,0),this;t=Math.PI;const M=(l+1)/2,S=(d+1)/2,E=(g+1)/2,A=(c+f)/4,v=(h+_)/4,b=(p+m)/4;return M>S&&M>E?M<.01?(i=0,r=.707106781,s=.707106781):(i=Math.sqrt(M),r=A/i,s=v/i):S>E?S<.01?(i=.707106781,r=0,s=.707106781):(r=Math.sqrt(S),i=A/r,s=b/r):E<.01?(i=.707106781,r=.707106781,s=0):(s=Math.sqrt(E),i=v/s,r=b/s),this.set(i,r,s,t),this}let x=Math.sqrt((m-p)*(m-p)+(h-_)*(h-_)+(f-c)*(f-c));return Math.abs(x)<.001&&(x=1),this.x=(m-p)/x,this.y=(h-_)/x,this.z=(f-c)/x,this.w=Math.acos((l+d+g-1)/2),this}setFromMatrixPosition(e){const t=e.elements;return this.x=t[12],this.y=t[13],this.z=t[14],this.w=t[15],this}min(e){return this.x=Math.min(this.x,e.x),this.y=Math.min(this.y,e.y),this.z=Math.min(this.z,e.z),this.w=Math.min(this.w,e.w),this}max(e){return this.x=Math.max(this.x,e.x),this.y=Math.max(this.y,e.y),this.z=Math.max(this.z,e.z),this.w=Math.max(this.w,e.w),this}clamp(e,t){return this.x=at(this.x,e.x,t.x),this.y=at(this.y,e.y,t.y),this.z=at(this.z,e.z,t.z),this.w=at(this.w,e.w,t.w),this}clampScalar(e,t){return this.x=at(this.x,e,t),this.y=at(this.y,e,t),this.z=at(this.z,e,t),this.w=at(this.w,e,t),this}clampLength(e,t){const i=this.length();return this.divideScalar(i||1).multiplyScalar(at(i,e,t))}floor(){return this.x=Math.floor(this.x),this.y=Math.floor(this.y),this.z=Math.floor(this.z),this.w=Math.floor(this.w),this}ceil(){return this.x=Math.ceil(this.x),this.y=Math.ceil(this.y),this.z=Math.ceil(this.z),this.w=Math.ceil(this.w),this}round(){return this.x=Math.round(this.x),this.y=Math.round(this.y),this.z=Math.round(this.z),this.w=Math.round(this.w),this}roundToZero(){return this.x=Math.trunc(this.x),this.y=Math.trunc(this.y),this.z=Math.trunc(this.z),this.w=Math.trunc(this.w),this}negate(){return this.x=-this.x,this.y=-this.y,this.z=-this.z,this.w=-this.w,this}dot(e){return this.x*e.x+this.y*e.y+this.z*e.z+this.w*e.w}lengthSq(){return this.x*this.x+this.y*this.y+this.z*this.z+this.w*this.w}length(){return Math.sqrt(this.x*this.x+this.y*this.y+this.z*this.z+this.w*this.w)}manhattanLength(){return Math.abs(this.x)+Math.abs(this.y)+Math.abs(this.z)+Math.abs(this.w)}normalize(){return this.divideScalar(this.length()||1)}setLength(e){return this.normalize().multiplyScalar(e)}lerp(e,t){return this.x+=(e.x-this.x)*t,this.y+=(e.y-this.y)*t,this.z+=(e.z-this.z)*t,this.w+=(e.w-this.w)*t,this}lerpVectors(e,t,i){return this.x=e.x+(t.x-e.x)*i,this.y=e.y+(t.y-e.y)*i,this.z=e.z+(t.z-e.z)*i,this.w=e.w+(t.w-e.w)*i,this}equals(e){return e.x===this.x&&e.y===this.y&&e.z===this.z&&e.w===this.w}fromArray(e,t=0){return this.x=e[t],this.y=e[t+1],this.z=e[t+2],this.w=e[t+3],this}toArray(e=[],t=0){return e[t]=this.x,e[t+1]=this.y,e[t+2]=this.z,e[t+3]=this.w,e}fromBufferAttribute(e,t){return this.x=e.getX(t),this.y=e.getY(t),this.z=e.getZ(t),this.w=e.getW(t),this}random(){return this.x=Math.random(),this.y=Math.random(),this.z=Math.random(),this.w=Math.random(),this}*[Symbol.iterator](){yield this.x,yield this.y,yield this.z,yield this.w}};La.prototype.isVector4=!0;let At=La;class vc extends ri{constructor(e=1,t=1,i={}){super(),i=Object.assign({generateMipmaps:!1,internalFormat:null,minFilter:1006,depthBuffer:!0,stencilBuffer:!1,resolveColorBuffer:!0,resolveDepthBuffer:!0,resolveStencilBuffer:!0,storeMultisampledColorBuffer:!0,storeMultisampledDepthBuffer:!0,storeMultisampledStencilBuffer:!0,depthTexture:null,samples:0,count:1,depth:1,multiview:!1,useArrayDepthTexture:!1},i),this.isRenderTarget=!0,this.width=e,this.height=t,this.depth=i.depth,this.scissor=new At(0,0,e,t),this.scissorTest=!1,this.viewport=new At(0,0,e,t),this.textures=[];const r=i.count;for(let s=0;s<r;s++)this.textures[s]=new Ht({width:e,height:t,depth:i.depth}),this.textures[s].isRenderTargetTexture=!0,this.textures[s].renderTarget=this;this._setTextureOptions(i),this.depthBuffer=i.depthBuffer,this.stencilBuffer=i.stencilBuffer,this.resolveColorBuffer=i.resolveColorBuffer,this.resolveDepthBuffer=i.resolveDepthBuffer,this.resolveStencilBuffer=i.resolveStencilBuffer,this.storeMultisampledColorBuffer=i.storeMultisampledColorBuffer,this.storeMultisampledDepthBuffer=i.storeMultisampledDepthBuffer,this.storeMultisampledStencilBuffer=i.storeMultisampledStencilBuffer,this._depthTexture=null,this.depthTexture=i.depthTexture,this.samples=i.samples,this.multiview=i.multiview,this.useArrayDepthTexture=i.useArrayDepthTexture}_setTextureOptions(e={}){const t={minFilter:1006,generateMipmaps:!1,flipY:!1,internalFormat:null};e.mapping!==void 0&&(t.mapping=e.mapping),e.wrapS!==void 0&&(t.wrapS=e.wrapS),e.wrapT!==void 0&&(t.wrapT=e.wrapT),e.wrapR!==void 0&&(t.wrapR=e.wrapR),e.magFilter!==void 0&&(t.magFilter=e.magFilter),e.minFilter!==void 0&&(t.minFilter=e.minFilter),e.format!==void 0&&(t.format=e.format),e.type!==void 0&&(t.type=e.type),e.anisotropy!==void 0&&(t.anisotropy=e.anisotropy),e.colorSpace!==void 0&&(t.colorSpace=e.colorSpace),e.flipY!==void 0&&(t.flipY=e.flipY),e.generateMipmaps!==void 0&&(t.generateMipmaps=e.generateMipmaps),e.mipmapsAutoUpdate!==void 0&&(t.mipmapsAutoUpdate=e.mipmapsAutoUpdate),e.internalFormat!==void 0&&(t.internalFormat=e.internalFormat);for(let i=0;i<this.textures.length;i++)this.textures[i].setValues(t)}get texture(){return this.textures[0]}set texture(e){this.textures[0]=e}set depthTexture(e){this._depthTexture!==null&&this._depthTexture.renderTarget===this&&(this._depthTexture.renderTarget=null),e!==null&&e.renderTarget===null&&(e.renderTarget=this),this._depthTexture=e}get depthTexture(){return this._depthTexture}setSize(e,t,i=1){if(this.width!==e||this.height!==t||this.depth!==i){this.width=e,this.height=t,this.depth=i;for(let r=0,s=this.textures.length;r<s;r++)this.textures[r].image.width=e,this.textures[r].image.height=t,this.textures[r].image.depth=i,this.textures[r].isData3DTexture!==!0&&(this.textures[r].isArrayTexture=this.textures[r].image.depth>1);this.dispose()}this.viewport.set(0,0,e,t),this.scissor.set(0,0,e,t)}clone(){return new this.constructor().copy(this)}copy(e){this.width=e.width,this.height=e.height,this.depth=e.depth,this.scissor.copy(e.scissor),this.scissorTest=e.scissorTest,this.viewport.copy(e.viewport),this.textures.length=0;for(let t=0,i=e.textures.length;t<i;t++){this.textures[t]=e.textures[t].clone(),this.textures[t].isRenderTargetTexture=!0,this.textures[t].renderTarget=this;const r=Object.assign({},e.textures[t].image);this.textures[t].source=new ga(r)}if(this.depthBuffer=e.depthBuffer,this.stencilBuffer=e.stencilBuffer,this.resolveColorBuffer=e.resolveColorBuffer,this.resolveDepthBuffer=e.resolveDepthBuffer,this.resolveStencilBuffer=e.resolveStencilBuffer,this.storeMultisampledColorBuffer=e.storeMultisampledColorBuffer,this.storeMultisampledDepthBuffer=e.storeMultisampledDepthBuffer,this.storeMultisampledStencilBuffer=e.storeMultisampledStencilBuffer,e.depthTexture!==null)if(e.depthTexture.renderTarget===e){const t=e.depthTexture.clone();t.renderTarget=null,this.depthTexture=t}else this.depthTexture=e.depthTexture;else this.depthTexture=null;return this.samples=e.samples,this.multiview=e.multiview,this.useArrayDepthTexture=e.useArrayDepthTexture,this}dispose(){this.dispatchEvent({type:"dispose"})}}class Vt extends vc{constructor(e=1,t=1,i={}){super(e,t,i),this.isWebGLRenderTarget=!0}}class rl extends Ht{constructor(e=null,t=1,i=1,r=1){super(null),this.isDataArrayTexture=!0,this.image={data:e,width:t,height:i,depth:r},this.magFilter=1003,this.minFilter=1003,this.wrapR=1001,this.generateMipmaps=!1,this.flipY=!1,this.unpackAlignment=1,this.layerUpdates=new Set}copy(e){return super.copy(e),this.wrapR=e.wrapR,this}addLayerUpdate(e){this.layerUpdates.add(e)}clearLayerUpdates(){this.layerUpdates.clear()}}class Sc extends Ht{constructor(e=null,t=1,i=1,r=1){super(null),this.isData3DTexture=!0,this.image={data:e,width:t,height:i,depth:r},this.magFilter=1003,this.minFilter=1003,this.wrapR=1001,this.generateMipmaps=!1,this.flipY=!1,this.unpackAlignment=1}copy(e){return super.copy(e),this.wrapR=e.wrapR,this}}const cs=class cs{constructor(e,t,i,r,s,a,o,u,l,c,h,f,d,p,_,m){this.elements=[1,0,0,0,0,1,0,0,0,0,1,0,0,0,0,1],e!==void 0&&this.set(e,t,i,r,s,a,o,u,l,c,h,f,d,p,_,m)}set(e,t,i,r,s,a,o,u,l,c,h,f,d,p,_,m){const g=this.elements;return g[0]=e,g[4]=t,g[8]=i,g[12]=r,g[1]=s,g[5]=a,g[9]=o,g[13]=u,g[2]=l,g[6]=c,g[10]=h,g[14]=f,g[3]=d,g[7]=p,g[11]=_,g[15]=m,this}identity(){return this.set(1,0,0,0,0,1,0,0,0,0,1,0,0,0,0,1),this}clone(){return new cs().fromArray(this.elements)}copy(e){const t=this.elements,i=e.elements;return t[0]=i[0],t[1]=i[1],t[2]=i[2],t[3]=i[3],t[4]=i[4],t[5]=i[5],t[6]=i[6],t[7]=i[7],t[8]=i[8],t[9]=i[9],t[10]=i[10],t[11]=i[11],t[12]=i[12],t[13]=i[13],t[14]=i[14],t[15]=i[15],this}copyPosition(e){const t=this.elements,i=e.elements;return t[12]=i[12],t[13]=i[13],t[14]=i[14],this}setFromMatrix3(e){const t=e.elements;return this.set(t[0],t[3],t[6],0,t[1],t[4],t[7],0,t[2],t[5],t[8],0,0,0,0,1),this}extractBasis(e,t,i){return this.determinantAffine()===0?(e.set(1,0,0),t.set(0,1,0),i.set(0,0,1),this):(e.setFromMatrixColumn(this,0),t.setFromMatrixColumn(this,1),i.setFromMatrixColumn(this,2),this)}makeBasis(e,t,i){return this.set(e.x,t.x,i.x,0,e.y,t.y,i.y,0,e.z,t.z,i.z,0,0,0,0,1),this}extractRotation(e){if(e.determinantAffine()===0)return this.identity();const t=this.elements,i=e.elements,r=1/ci.setFromMatrixColumn(e,0).length(),s=1/ci.setFromMatrixColumn(e,1).length(),a=1/ci.setFromMatrixColumn(e,2).length();return t[0]=i[0]*r,t[1]=i[1]*r,t[2]=i[2]*r,t[3]=0,t[4]=i[4]*s,t[5]=i[5]*s,t[6]=i[6]*s,t[7]=0,t[8]=i[8]*a,t[9]=i[9]*a,t[10]=i[10]*a,t[11]=0,t[12]=0,t[13]=0,t[14]=0,t[15]=1,this}makeRotationFromEuler(e){const t=this.elements,i=e.x,r=e.y,s=e.z,a=Math.cos(i),o=Math.sin(i),u=Math.cos(r),l=Math.sin(r),c=Math.cos(s),h=Math.sin(s);if(e.order==="XYZ"){const f=a*c,d=a*h,p=o*c,_=o*h;t[0]=u*c,t[4]=-u*h,t[8]=l,t[1]=d+p*l,t[5]=f-_*l,t[9]=-o*u,t[2]=_-f*l,t[6]=p+d*l,t[10]=a*u}else if(e.order==="YXZ"){const f=u*c,d=u*h,p=l*c,_=l*h;t[0]=f+_*o,t[4]=p*o-d,t[8]=a*l,t[1]=a*h,t[5]=a*c,t[9]=-o,t[2]=d*o-p,t[6]=_+f*o,t[10]=a*u}else if(e.order==="ZXY"){const f=u*c,d=u*h,p=l*c,_=l*h;t[0]=f-_*o,t[4]=-a*h,t[8]=p+d*o,t[1]=d+p*o,t[5]=a*c,t[9]=_-f*o,t[2]=-a*l,t[6]=o,t[10]=a*u}else if(e.order==="ZYX"){const f=a*c,d=a*h,p=o*c,_=o*h;t[0]=u*c,t[4]=p*l-d,t[8]=f*l+_,t[1]=u*h,t[5]=_*l+f,t[9]=d*l-p,t[2]=-l,t[6]=o*u,t[10]=a*u}else if(e.order==="YZX"){const f=a*u,d=a*l,p=o*u,_=o*l;t[0]=u*c,t[4]=_-f*h,t[8]=p*h+d,t[1]=h,t[5]=a*c,t[9]=-o*c,t[2]=-l*c,t[6]=d*h+p,t[10]=f-_*h}else if(e.order==="XZY"){const f=a*u,d=a*l,p=o*u,_=o*l;t[0]=u*c,t[4]=-h,t[8]=l*c,t[1]=f*h+_,t[5]=a*c,t[9]=d*h-p,t[2]=p*h-d,t[6]=o*c,t[10]=_*h+f}return t[3]=0,t[7]=0,t[11]=0,t[12]=0,t[13]=0,t[14]=0,t[15]=1,this}makeRotationFromQuaternion(e){return this.compose(Mc,e,yc)}lookAt(e,t,i){const r=this.elements;return tn.subVectors(e,t),tn.lengthSq()===0&&(tn.z=1),tn.normalize(),Un.crossVectors(i,tn),Un.lengthSq()===0&&(Math.abs(i.z)===1?tn.x+=1e-4:tn.z+=1e-4,tn.normalize(),Un.crossVectors(i,tn)),Un.normalize(),Sr.crossVectors(tn,Un),r[0]=Un.x,r[4]=Sr.x,r[8]=tn.x,r[1]=Un.y,r[5]=Sr.y,r[9]=tn.y,r[2]=Un.z,r[6]=Sr.z,r[10]=tn.z,this}multiply(e){return this.multiplyMatrices(this,e)}premultiply(e){return this.multiplyMatrices(e,this)}multiplyMatrices(e,t){const i=e.elements,r=t.elements,s=this.elements,a=i[0],o=i[4],u=i[8],l=i[12],c=i[1],h=i[5],f=i[9],d=i[13],p=i[2],_=i[6],m=i[10],g=i[14],x=i[3],M=i[7],S=i[11],E=i[15],A=r[0],v=r[4],b=r[8],N=r[12],w=r[1],C=r[5],L=r[9],k=r[13],U=r[2],H=r[6],Q=r[10],P=r[14],Y=r[3],B=r[7],X=r[11],q=r[15];return s[0]=a*A+o*w+u*U+l*Y,s[4]=a*v+o*C+u*H+l*B,s[8]=a*b+o*L+u*Q+l*X,s[12]=a*N+o*k+u*P+l*q,s[1]=c*A+h*w+f*U+d*Y,s[5]=c*v+h*C+f*H+d*B,s[9]=c*b+h*L+f*Q+d*X,s[13]=c*N+h*k+f*P+d*q,s[2]=p*A+_*w+m*U+g*Y,s[6]=p*v+_*C+m*H+g*B,s[10]=p*b+_*L+m*Q+g*X,s[14]=p*N+_*k+m*P+g*q,s[3]=x*A+M*w+S*U+E*Y,s[7]=x*v+M*C+S*H+E*B,s[11]=x*b+M*L+S*Q+E*X,s[15]=x*N+M*k+S*P+E*q,this}multiplyScalar(e){const t=this.elements;return t[0]*=e,t[4]*=e,t[8]*=e,t[12]*=e,t[1]*=e,t[5]*=e,t[9]*=e,t[13]*=e,t[2]*=e,t[6]*=e,t[10]*=e,t[14]*=e,t[3]*=e,t[7]*=e,t[11]*=e,t[15]*=e,this}determinant(){const e=this.elements,t=e[0],i=e[4],r=e[8],s=e[12],a=e[1],o=e[5],u=e[9],l=e[13],c=e[2],h=e[6],f=e[10],d=e[14],p=e[3],_=e[7],m=e[11],g=e[15],x=u*d-l*f,M=o*d-l*h,S=o*f-u*h,E=a*d-l*c,A=a*f-u*c,v=a*h-o*c;return t*(_*x-m*M+g*S)-i*(p*x-m*E+g*A)+r*(p*M-_*E+g*v)-s*(p*S-_*A+m*v)}determinantAffine(){const e=this.elements,t=e[0],i=e[4],r=e[8],s=e[1],a=e[5],o=e[9],u=e[2],l=e[6],c=e[10];return t*(a*c-o*l)-i*(s*c-o*u)+r*(s*l-a*u)}transpose(){const e=this.elements;let t;return t=e[1],e[1]=e[4],e[4]=t,t=e[2],e[2]=e[8],e[8]=t,t=e[6],e[6]=e[9],e[9]=t,t=e[3],e[3]=e[12],e[12]=t,t=e[7],e[7]=e[13],e[13]=t,t=e[11],e[11]=e[14],e[14]=t,this}setPosition(e,t,i){const r=this.elements;return e.isVector3?(r[12]=e.x,r[13]=e.y,r[14]=e.z):(r[12]=e,r[13]=t,r[14]=i),this}invert(){const e=this.elements,t=e[0],i=e[1],r=e[2],s=e[3],a=e[4],o=e[5],u=e[6],l=e[7],c=e[8],h=e[9],f=e[10],d=e[11],p=e[12],_=e[13],m=e[14],g=e[15],x=t*o-i*a,M=t*u-r*a,S=t*l-s*a,E=i*u-r*o,A=i*l-s*o,v=r*l-s*u,b=c*_-h*p,N=c*m-f*p,w=c*g-d*p,C=h*m-f*_,L=h*g-d*_,k=f*g-d*m,U=x*k-M*L+S*C+E*w-A*N+v*b;if(U===0)return this.set(0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0);const H=1/U;return e[0]=(o*k-u*L+l*C)*H,e[1]=(r*L-i*k-s*C)*H,e[2]=(_*v-m*A+g*E)*H,e[3]=(f*A-h*v-d*E)*H,e[4]=(u*w-a*k-l*N)*H,e[5]=(t*k-r*w+s*N)*H,e[6]=(m*S-p*v-g*M)*H,e[7]=(c*v-f*S+d*M)*H,e[8]=(a*L-o*w+l*b)*H,e[9]=(i*w-t*L-s*b)*H,e[10]=(p*A-_*S+g*x)*H,e[11]=(h*S-c*A-d*x)*H,e[12]=(o*N-a*C-u*b)*H,e[13]=(t*C-i*N+r*b)*H,e[14]=(_*M-p*E-m*x)*H,e[15]=(c*E-h*M+f*x)*H,this}scale(e){const t=this.elements,i=e.x,r=e.y,s=e.z;return t[0]*=i,t[4]*=r,t[8]*=s,t[1]*=i,t[5]*=r,t[9]*=s,t[2]*=i,t[6]*=r,t[10]*=s,t[3]*=i,t[7]*=r,t[11]*=s,this}getMaxScaleOnAxis(){const e=this.elements,t=e[0]*e[0]+e[1]*e[1]+e[2]*e[2],i=e[4]*e[4]+e[5]*e[5]+e[6]*e[6],r=e[8]*e[8]+e[9]*e[9]+e[10]*e[10];return Math.sqrt(Math.max(t,i,r))}makeTranslation(e,t,i){return e.isVector3?this.set(1,0,0,e.x,0,1,0,e.y,0,0,1,e.z,0,0,0,1):this.set(1,0,0,e,0,1,0,t,0,0,1,i,0,0,0,1),this}makeRotationX(e){const t=Math.cos(e),i=Math.sin(e);return this.set(1,0,0,0,0,t,-i,0,0,i,t,0,0,0,0,1),this}makeRotationY(e){const t=Math.cos(e),i=Math.sin(e);return this.set(t,0,i,0,0,1,0,0,-i,0,t,0,0,0,0,1),this}makeRotationZ(e){const t=Math.cos(e),i=Math.sin(e);return this.set(t,-i,0,0,i,t,0,0,0,0,1,0,0,0,0,1),this}makeRotationAxis(e,t){const i=Math.cos(t),r=Math.sin(t),s=1-i,a=e.x,o=e.y,u=e.z,l=s*a,c=s*o;return this.set(l*a+i,l*o-r*u,l*u+r*o,0,l*o+r*u,c*o+i,c*u-r*a,0,l*u-r*o,c*u+r*a,s*u*u+i,0,0,0,0,1),this}makeScale(e,t,i){return this.set(e,0,0,0,0,t,0,0,0,0,i,0,0,0,0,1),this}makeShear(e,t,i,r,s,a){return this.set(1,i,s,0,e,1,a,0,t,r,1,0,0,0,0,1),this}compose(e,t,i){const r=this.elements,s=t._x,a=t._y,o=t._z,u=t._w,l=s+s,c=a+a,h=o+o,f=s*l,d=s*c,p=s*h,_=a*c,m=a*h,g=o*h,x=u*l,M=u*c,S=u*h,E=i.x,A=i.y,v=i.z;return r[0]=(1-(_+g))*E,r[1]=(d+S)*E,r[2]=(p-M)*E,r[3]=0,r[4]=(d-S)*A,r[5]=(1-(f+g))*A,r[6]=(m+x)*A,r[7]=0,r[8]=(p+M)*v,r[9]=(m-x)*v,r[10]=(1-(f+_))*v,r[11]=0,r[12]=e.x,r[13]=e.y,r[14]=e.z,r[15]=1,this}decompose(e,t,i){const r=this.elements;e.x=r[12],e.y=r[13],e.z=r[14];const s=this.determinantAffine();if(s===0)return i.set(1,1,1),t.identity(),this;let a=ci.set(r[0],r[1],r[2]).length();const o=ci.set(r[4],r[5],r[6]).length(),u=ci.set(r[8],r[9],r[10]).length();s<0&&(a=-a),cn.copy(this);const l=1/a,c=1/o,h=1/u;return cn.elements[0]*=l,cn.elements[1]*=l,cn.elements[2]*=l,cn.elements[4]*=c,cn.elements[5]*=c,cn.elements[6]*=c,cn.elements[8]*=h,cn.elements[9]*=h,cn.elements[10]*=h,t.setFromRotationMatrix(cn),i.x=a,i.y=o,i.z=u,this}makePerspective(e,t,i,r,s,a,o=2e3,u=!1){const l=this.elements,c=2*s/(t-e),h=2*s/(i-r),f=(t+e)/(t-e),d=(i+r)/(i-r);let p,_;if(u)p=s/(a-s),_=a*s/(a-s);else if(o===2e3)p=-(a+s)/(a-s),_=-2*a*s/(a-s);else if(o===2001)p=-a/(a-s),_=-a*s/(a-s);else throw new Error("THREE.Matrix4.makePerspective(): Invalid coordinate system: "+o);return l[0]=c,l[4]=0,l[8]=f,l[12]=0,l[1]=0,l[5]=h,l[9]=d,l[13]=0,l[2]=0,l[6]=0,l[10]=p,l[14]=_,l[3]=0,l[7]=0,l[11]=-1,l[15]=0,this}makeOrthographic(e,t,i,r,s,a,o=2e3,u=!1){const l=this.elements,c=2/(t-e),h=2/(i-r),f=-(t+e)/(t-e),d=-(i+r)/(i-r);let p,_;if(u)p=1/(a-s),_=a/(a-s);else if(o===2e3)p=-2/(a-s),_=-(a+s)/(a-s);else if(o===2001)p=-1/(a-s),_=-s/(a-s);else throw new Error("THREE.Matrix4.makeOrthographic(): Invalid coordinate system: "+o);return l[0]=c,l[4]=0,l[8]=0,l[12]=f,l[1]=0,l[5]=h,l[9]=0,l[13]=d,l[2]=0,l[6]=0,l[10]=p,l[14]=_,l[3]=0,l[7]=0,l[11]=0,l[15]=1,this}equals(e){const t=this.elements,i=e.elements;for(let r=0;r<16;r++)if(t[r]!==i[r])return!1;return!0}fromArray(e,t=0){for(let i=0;i<16;i++)this.elements[i]=e[i+t];return this}toArray(e=[],t=0){const i=this.elements;return e[t]=i[0],e[t+1]=i[1],e[t+2]=i[2],e[t+3]=i[3],e[t+4]=i[4],e[t+5]=i[5],e[t+6]=i[6],e[t+7]=i[7],e[t+8]=i[8],e[t+9]=i[9],e[t+10]=i[10],e[t+11]=i[11],e[t+12]=i[12],e[t+13]=i[13],e[t+14]=i[14],e[t+15]=i[15],e}};cs.prototype.isMatrix4=!0;let mt=cs;const ci=new z,cn=new mt,Mc=new z(0,0,0),yc=new z(1,1,1),Un=new z,Sr=new z,tn=new z,Ya=new mt,Za=new Ui;class Pn{constructor(e=0,t=0,i=0,r=Pn.DEFAULT_ORDER){this.isEuler=!0,this._x=e,this._y=t,this._z=i,this._order=r}get x(){return this._x}set x(e){this._x=e,this._onChangeCallback()}get y(){return this._y}set y(e){this._y=e,this._onChangeCallback()}get z(){return this._z}set z(e){this._z=e,this._onChangeCallback()}get order(){return this._order}set order(e){this._order=e,this._onChangeCallback()}set(e,t,i,r=this._order){return this._x=e,this._y=t,this._z=i,this._order=r,this._onChangeCallback(),this}clone(){return new this.constructor(this._x,this._y,this._z,this._order)}copy(e){return this._x=e._x,this._y=e._y,this._z=e._z,this._order=e._order,this._onChangeCallback(),this}setFromRotationMatrix(e,t=this._order,i=!0){const r=e.elements,s=r[0],a=r[4],o=r[8],u=r[1],l=r[5],c=r[9],h=r[2],f=r[6],d=r[10];switch(t){case"XYZ":this._y=Math.asin(at(o,-1,1)),Math.abs(o)<.9999999?(this._x=Math.atan2(-c,d),this._z=Math.atan2(-a,s)):(this._x=Math.atan2(f,l),this._z=0);break;case"YXZ":this._x=Math.asin(-at(c,-1,1)),Math.abs(c)<.9999999?(this._y=Math.atan2(o,d),this._z=Math.atan2(u,l)):(this._y=Math.atan2(-h,s),this._z=0);break;case"ZXY":this._x=Math.asin(at(f,-1,1)),Math.abs(f)<.9999999?(this._y=Math.atan2(-h,d),this._z=Math.atan2(-a,l)):(this._y=0,this._z=Math.atan2(u,s));break;case"ZYX":this._y=Math.asin(-at(h,-1,1)),Math.abs(h)<.9999999?(this._x=Math.atan2(f,d),this._z=Math.atan2(u,s)):(this._x=0,this._z=Math.atan2(-a,l));break;case"YZX":this._z=Math.asin(at(u,-1,1)),Math.abs(u)<.9999999?(this._x=Math.atan2(-c,l),this._y=Math.atan2(-h,s)):(this._x=0,this._y=Math.atan2(o,d));break;case"XZY":this._z=Math.asin(-at(a,-1,1)),Math.abs(a)<.9999999?(this._x=Math.atan2(f,l),this._y=Math.atan2(o,s)):(this._x=Math.atan2(-c,d),this._y=0);break;default:qe("Euler: .setFromRotationMatrix() encountered an unknown order: "+t)}return this._order=t,i===!0&&this._onChangeCallback(),this}setFromQuaternion(e,t,i){return Ya.makeRotationFromQuaternion(e),this.setFromRotationMatrix(Ya,t,i)}setFromVector3(e,t=this._order){return this.set(e.x,e.y,e.z,t)}reorder(e){return Za.setFromEuler(this),this.setFromQuaternion(Za,e)}equals(e){return e._x===this._x&&e._y===this._y&&e._z===this._z&&e._order===this._order}fromArray(e){return this._x=e[0],this._y=e[1],this._z=e[2],e[3]!==void 0&&(this._order=e[3]),this._onChangeCallback(),this}toArray(e=[],t=0){return e[t]=this._x,e[t+1]=this._y,e[t+2]=this._z,e[t+3]=this._order,e}_onChange(e){return this._onChangeCallback=e,this}_onChangeCallback(){}*[Symbol.iterator](){yield this._x,yield this._y,yield this._z,yield this._order}}Pn.DEFAULT_ORDER="XYZ";class sl{constructor(){this.mask=1}set(e){this.mask=(1<<e|0)>>>0}enable(e){this.mask|=1<<e|0}enableAll(){this.mask=-1}toggle(e){this.mask^=1<<e|0}disable(e){this.mask&=~(1<<e|0)}disableAll(){this.mask=0}test(e){return(this.mask&e.mask)!==0}isEnabled(e){return(this.mask&(1<<e|0))!==0}}let Tc=0;const Ka=new z,ui=new Ui,Tn=new mt,Mr=new z,Gi=new z,Ec=new z,bc=new Ui,Ja=new z(1,0,0),$a=new z(0,1,0),Qa=new z(0,0,1),ja={type:"added"},Ac={type:"removed"},fi={type:"childadded",child:null},ys={type:"childremoved",child:null};class Rt extends ri{constructor(){super(),this.isObject3D=!0,Object.defineProperty(this,"id",{value:Tc++}),this.uuid=Ln(),this.name="",this.type="Object3D",this.parent=null,this.children=[],this.up=Rt.DEFAULT_UP.clone();const e=new z,t=new Pn,i=new Ui,r=new z(1,1,1);function s(){i.setFromEuler(t,!1)}function a(){t.setFromQuaternion(i,void 0,!1)}t._onChange(s),i._onChange(a),Object.defineProperties(this,{position:{configurable:!0,enumerable:!0,value:e},rotation:{configurable:!0,enumerable:!0,value:t},quaternion:{configurable:!0,enumerable:!0,value:i},scale:{configurable:!0,enumerable:!0,value:r},modelViewMatrix:{value:new mt},normalMatrix:{value:new Ke}}),this.matrix=new mt,this.matrixWorld=new mt,this.matrixAutoUpdate=Rt.DEFAULT_MATRIX_AUTO_UPDATE,this.matrixWorldAutoUpdate=Rt.DEFAULT_MATRIX_WORLD_AUTO_UPDATE,this.matrixWorldNeedsUpdate=!1,this.layers=new sl,this.visible=!0,this.castShadow=!1,this.receiveShadow=!1,this.frustumCulled=!0,this.renderOrder=0,this.animations=[],this.customDepthMaterial=void 0,this.customDistanceMaterial=void 0,this.static=!1,this.userData={},this.pivot=null}onBeforeShadow(){}onAfterShadow(){}onBeforeRender(){}onAfterRender(){}applyMatrix4(e){this.matrixAutoUpdate&&this.updateMatrix(),this.matrix.premultiply(e),this.matrix.decompose(this.position,this.quaternion,this.scale),this.pivot!==null&&this.position.copy(this.pivot).applyMatrix4(this.matrix).sub(this.pivot)}applyQuaternion(e){return this.quaternion.premultiply(e),this}setRotationFromAxisAngle(e,t){this.quaternion.setFromAxisAngle(e,t)}setRotationFromEuler(e){this.quaternion.setFromEuler(e,!0)}setRotationFromMatrix(e){this.quaternion.setFromRotationMatrix(e)}setRotationFromQuaternion(e){this.quaternion.copy(e)}rotateOnAxis(e,t){return ui.setFromAxisAngle(e,t),this.quaternion.multiply(ui),this}rotateOnWorldAxis(e,t){return ui.setFromAxisAngle(e,t),this.quaternion.premultiply(ui),this}rotateX(e){return this.rotateOnAxis(Ja,e)}rotateY(e){return this.rotateOnAxis($a,e)}rotateZ(e){return this.rotateOnAxis(Qa,e)}translateOnAxis(e,t){return Ka.copy(e).applyQuaternion(this.quaternion),this.position.add(Ka.multiplyScalar(t)),this}translateX(e){return this.translateOnAxis(Ja,e)}translateY(e){return this.translateOnAxis($a,e)}translateZ(e){return this.translateOnAxis(Qa,e)}localToWorld(e){return this.updateWorldMatrix(!0,!1),e.applyMatrix4(this.matrixWorld)}worldToLocal(e){return this.updateWorldMatrix(!0,!1),e.applyMatrix4(Tn.copy(this.matrixWorld).invert())}lookAt(e,t,i){e.isVector3?Mr.copy(e):Mr.set(e,t,i);const r=this.parent;this.updateWorldMatrix(!0,!1),Gi.setFromMatrixPosition(this.matrixWorld),this.isCamera||this.isLight?Tn.lookAt(Gi,Mr,this.up):Tn.lookAt(Mr,Gi,this.up),this.quaternion.setFromRotationMatrix(Tn),r&&(Tn.extractRotation(r.matrixWorld),ui.setFromRotationMatrix(Tn),this.quaternion.premultiply(ui.invert()))}add(e){if(arguments.length>1){for(let t=0;t<arguments.length;t++)this.add(arguments[t]);return this}return e===this?(pt("Object3D.add: object can't be added as a child of itself.",e),this):(e&&e.isObject3D?(e.removeFromParent(),e.parent=this,this.children.push(e),e.dispatchEvent(ja),fi.child=e,this.dispatchEvent(fi),fi.child=null):pt("Object3D.add: object not an instance of THREE.Object3D.",e),this)}remove(e){if(arguments.length>1){for(let i=0;i<arguments.length;i++)this.remove(arguments[i]);return this}const t=this.children.indexOf(e);return t!==-1&&(e.parent=null,this.children.splice(t,1),e.dispatchEvent(Ac),ys.child=e,this.dispatchEvent(ys),ys.child=null),this}removeFromParent(){const e=this.parent;return e!==null&&e.remove(this),this}clear(){return this.remove(...this.children)}attach(e){return this.updateWorldMatrix(!0,!1),Tn.copy(this.matrixWorld).invert(),e.parent!==null&&(e.parent.updateWorldMatrix(!0,!1),Tn.multiply(e.parent.matrixWorld)),e.applyMatrix4(Tn),e.removeFromParent(),e.parent=this,this.children.push(e),e.updateWorldMatrix(!1,!0),e.dispatchEvent(ja),fi.child=e,this.dispatchEvent(fi),fi.child=null,this}getObjectById(e){return this.getObjectByProperty("id",e)}getObjectByName(e){return this.getObjectByProperty("name",e)}getObjectByProperty(e,t){if(this[e]===t)return this;for(let i=0,r=this.children.length;i<r;i++){const a=this.children[i].getObjectByProperty(e,t);if(a!==void 0)return a}}getObjectsByProperty(e,t,i=[]){this[e]===t&&i.push(this);const r=this.children;for(let s=0,a=r.length;s<a;s++)r[s].getObjectsByProperty(e,t,i);return i}getWorldPosition(e){return this.updateWorldMatrix(!0,!1),e.setFromMatrixPosition(this.matrixWorld)}getWorldQuaternion(e){return this.updateWorldMatrix(!0,!1),this.matrixWorld.decompose(Gi,e,Ec),e}getWorldScale(e){return this.updateWorldMatrix(!0,!1),this.matrixWorld.decompose(Gi,bc,e),e}getWorldDirection(e){this.updateWorldMatrix(!0,!1);const t=this.matrixWorld.elements;return e.set(t[8],t[9],t[10]).normalize()}raycast(){}intersectsFrustum(){return!0}traverse(e){e(this);const t=this.children;for(let i=0,r=t.length;i<r;i++)t[i].traverse(e)}traverseVisible(e){if(this.visible===!1)return;e(this);const t=this.children;for(let i=0,r=t.length;i<r;i++)t[i].traverseVisible(e)}traverseAncestors(e){const t=this.parent;t!==null&&(e(t),t.traverseAncestors(e))}updateMatrix(){this.matrix.compose(this.position,this.quaternion,this.scale);const e=this.pivot;if(e!==null){const t=e.x,i=e.y,r=e.z,s=this.matrix.elements;s[12]+=t-s[0]*t-s[4]*i-s[8]*r,s[13]+=i-s[1]*t-s[5]*i-s[9]*r,s[14]+=r-s[2]*t-s[6]*i-s[10]*r}this.matrixWorldNeedsUpdate=!0}updateMatrixWorld(e){this.matrixAutoUpdate&&this.updateMatrix(),(this.matrixWorldNeedsUpdate||e)&&(this.matrixWorldAutoUpdate===!0&&(this.parent===null?this.matrixWorld.copy(this.matrix):this.matrixWorld.multiplyMatrices(this.parent.matrixWorld,this.matrix)),this.matrixWorldNeedsUpdate=!1,e=!0);const t=this.children;for(let i=0,r=t.length;i<r;i++)t[i].updateMatrixWorld(e)}updateWorldMatrix(e,t,i=!1){const r=this.parent;if(e===!0&&r!==null&&r.updateWorldMatrix(!0,!1),this.matrixAutoUpdate&&this.updateMatrix(),(this.matrixWorldNeedsUpdate||i)&&(this.matrixWorldAutoUpdate===!0&&(this.parent===null?this.matrixWorld.copy(this.matrix):this.matrixWorld.multiplyMatrices(this.parent.matrixWorld,this.matrix)),this.matrixWorldNeedsUpdate=!1,i=!0),t===!0){const s=this.children;for(let a=0,o=s.length;a<o;a++)s[a].updateWorldMatrix(!1,!0,i)}}toJSON(e){const t=e===void 0||typeof e=="string",i={};t&&(e={geometries:{},materials:{},textures:{},images:{},shapes:{},skeletons:{},animations:{},nodes:{}},i.metadata={version:4.7,type:"Object",generator:"Object3D.toJSON"});const r={};r.uuid=this.uuid,r.type=this.type,r.name=this.name,r.castShadow=this.castShadow,r.receiveShadow=this.receiveShadow,r.visible=this.visible,r.frustumCulled=this.frustumCulled,r.renderOrder=this.renderOrder,r.static=this.static,r.matrixAutoUpdate=this.matrixAutoUpdate,Object.keys(this.userData).length>0&&(r.userData=this.userData),r.layers=this.layers.mask,r.matrix=this.matrix.toArray(),r.up=this.up.toArray(),this.pivot!==null&&(r.pivot=this.pivot.toArray()),this.morphTargetDictionary!==void 0&&(r.morphTargetDictionary=Object.assign({},this.morphTargetDictionary)),this.morphTargetInfluences!==void 0&&(r.morphTargetInfluences=this.morphTargetInfluences.slice()),this.isInstancedMesh&&(r.type="InstancedMesh",r.count=this.count,r.instanceMatrix=this.instanceMatrix.toJSON(),this.instanceColor!==null&&(r.instanceColor=this.instanceColor.toJSON())),this.isBatchedMesh&&(r.type="BatchedMesh",r.perObjectFrustumCulled=this.perObjectFrustumCulled,r.sortObjects=this.sortObjects,r.drawRanges=this._drawRanges,r.reservedRanges=this._reservedRanges,r.geometryInfo=this._geometryInfo.map(o=>({...o,boundingBox:o.boundingBox?o.boundingBox.toJSON():void 0,boundingSphere:o.boundingSphere?o.boundingSphere.toJSON():void 0})),r.instanceInfo=this._instanceInfo.map(o=>({...o})),r.availableInstanceIds=this._availableInstanceIds.slice(),r.availableGeometryIds=this._availableGeometryIds.slice(),r.nextIndexStart=this._nextIndexStart,r.nextVertexStart=this._nextVertexStart,r.geometryCount=this._geometryCount,r.maxInstanceCount=this._maxInstanceCount,r.maxVertexCount=this._maxVertexCount,r.maxIndexCount=this._maxIndexCount,r.geometryInitialized=this._geometryInitialized,r.matricesTexture=this._matricesTexture.toJSON(e),r.indirectTexture=this._indirectTexture.toJSON(e),this._colorsTexture!==null&&(r.colorsTexture=this._colorsTexture.toJSON(e)),this.boundingSphere!==null&&(r.boundingSphere=this.boundingSphere.toJSON()),this.boundingBox!==null&&(r.boundingBox=this.boundingBox.toJSON()));function s(o,u){return o[u.uuid]===void 0&&(o[u.uuid]=u.toJSON(e)),u.uuid}if(this.isScene)this.background&&(this.background.isColor?r.background=this.background.toJSON():this.background.isTexture&&(r.background=this.background.toJSON(e).uuid)),this.environment&&this.environment.isTexture&&this.environment.isRenderTargetTexture!==!0&&(r.environment=this.environment.toJSON(e).uuid);else if(this.isMesh||this.isLine||this.isPoints){r.geometry=s(e.geometries,this.geometry);const o=this.geometry.parameters;if(o!==void 0&&o.shapes!==void 0){const u=o.shapes;if(Array.isArray(u))for(let l=0,c=u.length;l<c;l++){const h=u[l];s(e.shapes,h)}else s(e.shapes,u)}}if(this.isSkinnedMesh&&(r.bindMode=this.bindMode,r.bindMatrix=this.bindMatrix.toArray(),this.skeleton!==void 0&&(s(e.skeletons,this.skeleton),r.skeleton=this.skeleton.uuid)),this.material!==void 0)if(Array.isArray(this.material)){const o=[];for(let u=0,l=this.material.length;u<l;u++)o.push(s(e.materials,this.material[u]));r.material=o}else r.material=s(e.materials,this.material);if(this.children.length>0){r.children=[];for(let o=0;o<this.children.length;o++)r.children.push(this.children[o].toJSON(e).object)}if(this.animations.length>0){r.animations=[];for(let o=0;o<this.animations.length;o++){const u=this.animations[o];r.animations.push(s(e.animations,u))}}if(t){const o=a(e.geometries),u=a(e.materials),l=a(e.textures),c=a(e.images),h=a(e.shapes),f=a(e.skeletons),d=a(e.animations),p=a(e.nodes);o.length>0&&(i.geometries=o),u.length>0&&(i.materials=u),l.length>0&&(i.textures=l),c.length>0&&(i.images=c),h.length>0&&(i.shapes=h),f.length>0&&(i.skeletons=f),d.length>0&&(i.animations=d),p.length>0&&(i.nodes=p)}return i.object=r,i;function a(o){const u=[];for(const l in o){const c=o[l];delete c.metadata,u.push(c)}return u}}clone(e){return new this.constructor().copy(this,e)}copy(e,t=!0){if(this.name=e.name,this.up.copy(e.up),this.position.copy(e.position),this.rotation.order=e.rotation.order,this.quaternion.copy(e.quaternion),this.scale.copy(e.scale),this.pivot=e.pivot!==null?e.pivot.clone():null,this.matrix.copy(e.matrix),this.matrixWorld.copy(e.matrixWorld),this.matrixAutoUpdate=e.matrixAutoUpdate,this.matrixWorldAutoUpdate=e.matrixWorldAutoUpdate,this.matrixWorldNeedsUpdate=e.matrixWorldNeedsUpdate,this.layers.mask=e.layers.mask,this.visible=e.visible,this.castShadow=e.castShadow,this.receiveShadow=e.receiveShadow,this.frustumCulled=e.frustumCulled,this.renderOrder=e.renderOrder,this.static=e.static,this.animations=e.animations.slice(),this.userData=JSON.parse(JSON.stringify(e.userData)),t===!0)for(let i=0;i<e.children.length;i++){const r=e.children[i];this.add(r.clone())}return this}dispose(){this.dispatchEvent({type:"dispose"})}}Rt.DEFAULT_UP=new z(0,1,0);Rt.DEFAULT_MATRIX_AUTO_UPDATE=!0;Rt.DEFAULT_MATRIX_WORLD_AUTO_UPDATE=!0;class $n extends Rt{constructor(){super(),this.isGroup=!0,this.type="Group"}}const wc={type:"move"};class Ts{constructor(){this._targetRay=null,this._grip=null,this._hand=null}getHandSpace(){return this._hand===null&&(this._hand=new $n,this._hand.matrixAutoUpdate=!1,this._hand.visible=!1,this._hand.joints={},this._hand.inputState={pinching:!1}),this._hand}getTargetRaySpace(){return this._targetRay===null&&(this._targetRay=new $n,this._targetRay.matrixAutoUpdate=!1,this._targetRay.visible=!1,this._targetRay.hasLinearVelocity=!1,this._targetRay.linearVelocity=new z,this._targetRay.hasAngularVelocity=!1,this._targetRay.angularVelocity=new z),this._targetRay}getGripSpace(){return this._grip===null&&(this._grip=new $n,this._grip.matrixAutoUpdate=!1,this._grip.visible=!1,this._grip.hasLinearVelocity=!1,this._grip.linearVelocity=new z,this._grip.hasAngularVelocity=!1,this._grip.angularVelocity=new z,this._grip.eventsEnabled=!1),this._grip}dispatchEvent(e){return this._targetRay!==null&&this._targetRay.dispatchEvent(e),this._grip!==null&&this._grip.dispatchEvent(e),this._hand!==null&&this._hand.dispatchEvent(e),this}connect(e){if(e&&e.hand){const t=this._hand;if(t)for(const i of e.hand.values())this._getHandJoint(t,i)}return this.dispatchEvent({type:"connected",data:e}),this}disconnect(e){return this.dispatchEvent({type:"disconnected",data:e}),this._targetRay!==null&&(this._targetRay.visible=!1),this._grip!==null&&(this._grip.visible=!1),this._hand!==null&&(this._hand.visible=!1),this}update(e,t,i){let r=null,s=null,a=null;const o=this._targetRay,u=this._grip,l=this._hand;if(e&&t.session.visibilityState!=="visible-blurred"){if(l&&e.hand){a=!0;for(const _ of e.hand.values()){const m=t.getJointPose(_,i),g=this._getHandJoint(l,_);m!==null&&(g.matrix.fromArray(m.transform.matrix),g.matrix.decompose(g.position,g.quaternion,g.scale),g.matrixWorldNeedsUpdate=!0,g.jointRadius=m.radius),g.visible=m!==null}const c=l.joints["index-finger-tip"],h=l.joints["thumb-tip"],f=c.position.distanceTo(h.position),d=.02,p=.005;l.inputState.pinching&&f>d+p?(l.inputState.pinching=!1,this.dispatchEvent({type:"pinchend",handedness:e.handedness,target:this})):!l.inputState.pinching&&f<=d-p&&(l.inputState.pinching=!0,this.dispatchEvent({type:"pinchstart",handedness:e.handedness,target:this}))}else u!==null&&e.gripSpace&&(s=t.getPose(e.gripSpace,i),s!==null&&(u.matrix.fromArray(s.transform.matrix),u.matrix.decompose(u.position,u.quaternion,u.scale),u.matrixWorldNeedsUpdate=!0,s.linearVelocity?(u.hasLinearVelocity=!0,u.linearVelocity.copy(s.linearVelocity)):u.hasLinearVelocity=!1,s.angularVelocity?(u.hasAngularVelocity=!0,u.angularVelocity.copy(s.angularVelocity)):u.hasAngularVelocity=!1,u.eventsEnabled&&u.dispatchEvent({type:"gripUpdated",data:e,target:this})));o!==null&&(r=t.getPose(e.targetRaySpace,i),r===null&&s!==null&&(r=s),r!==null&&(o.matrix.fromArray(r.transform.matrix),o.matrix.decompose(o.position,o.quaternion,o.scale),o.matrixWorldNeedsUpdate=!0,r.linearVelocity?(o.hasLinearVelocity=!0,o.linearVelocity.copy(r.linearVelocity)):o.hasLinearVelocity=!1,r.angularVelocity?(o.hasAngularVelocity=!0,o.angularVelocity.copy(r.angularVelocity)):o.hasAngularVelocity=!1,this.dispatchEvent(wc)))}return o!==null&&(o.visible=r!==null),u!==null&&(u.visible=s!==null),l!==null&&(l.visible=a!==null),this}_getHandJoint(e,t){if(e.joints[t.jointName]===void 0){const i=new $n;i.matrixAutoUpdate=!1,i.visible=!1,e.joints[t.jointName]=i,e.add(i)}return e.joints[t.jointName]}}const al={aliceblue:15792383,antiquewhite:16444375,aqua:65535,aquamarine:8388564,azure:15794175,beige:16119260,bisque:16770244,black:0,blanchedalmond:16772045,blue:255,blueviolet:9055202,brown:10824234,burlywood:14596231,cadetblue:6266528,chartreuse:8388352,chocolate:13789470,coral:16744272,cornflowerblue:6591981,cornsilk:16775388,crimson:14423100,cyan:65535,darkblue:139,darkcyan:35723,darkgoldenrod:12092939,darkgray:11119017,darkgreen:25600,darkgrey:11119017,darkkhaki:12433259,darkmagenta:9109643,darkolivegreen:5597999,darkorange:16747520,darkorchid:10040012,darkred:9109504,darksalmon:15308410,darkseagreen:9419919,darkslateblue:4734347,darkslategray:3100495,darkslategrey:3100495,darkturquoise:52945,darkviolet:9699539,deeppink:16716947,deepskyblue:49151,dimgray:6908265,dimgrey:6908265,dodgerblue:2003199,firebrick:11674146,floralwhite:16775920,forestgreen:2263842,fuchsia:16711935,gainsboro:14474460,ghostwhite:16316671,gold:16766720,goldenrod:14329120,gray:8421504,green:32768,greenyellow:11403055,grey:8421504,honeydew:15794160,hotpink:16738740,indianred:13458524,indigo:4915330,ivory:16777200,khaki:15787660,lavender:15132410,lavenderblush:16773365,lawngreen:8190976,lemonchiffon:16775885,lightblue:11393254,lightcoral:15761536,lightcyan:14745599,lightgoldenrodyellow:16448210,lightgray:13882323,lightgreen:9498256,lightgrey:13882323,lightpink:16758465,lightsalmon:16752762,lightseagreen:2142890,lightskyblue:8900346,lightslategray:7833753,lightslategrey:7833753,lightsteelblue:11584734,lightyellow:16777184,lime:65280,limegreen:3329330,linen:16445670,magenta:16711935,maroon:8388608,mediumaquamarine:6737322,mediumblue:205,mediumorchid:12211667,mediumpurple:9662683,mediumseagreen:3978097,mediumslateblue:8087790,mediumspringgreen:64154,mediumturquoise:4772300,mediumvioletred:13047173,midnightblue:1644912,mintcream:16121850,mistyrose:16770273,moccasin:16770229,navajowhite:16768685,navy:128,oldlace:16643558,olive:8421376,olivedrab:7048739,orange:16753920,orangered:16729344,orchid:14315734,palegoldenrod:15657130,palegreen:10025880,paleturquoise:11529966,palevioletred:14381203,papayawhip:16773077,peachpuff:16767673,peru:13468991,pink:16761035,plum:14524637,powderblue:11591910,purple:8388736,rebeccapurple:6697881,red:16711680,rosybrown:12357519,royalblue:4286945,saddlebrown:9127187,salmon:16416882,sandybrown:16032864,seagreen:3050327,seashell:16774638,sienna:10506797,silver:12632256,skyblue:8900331,slateblue:6970061,slategray:7372944,slategrey:7372944,snow:16775930,springgreen:65407,steelblue:4620980,tan:13808780,teal:32896,thistle:14204888,tomato:16737095,turquoise:4251856,violet:15631086,wheat:16113331,white:16777215,whitesmoke:16119285,yellow:16776960,yellowgreen:10145074},Fn={h:0,s:0,l:0},yr={h:0,s:0,l:0};function Es(n,e,t){return t<0&&(t+=1),t>1&&(t-=1),t<1/6?n+(e-n)*6*t:t<1/2?e:t<2/3?n+(e-n)*6*(2/3-t):n}class Ye{constructor(e,t,i){return this.isColor=!0,this.r=1,this.g=1,this.b=1,this.set(e,t,i)}set(e,t,i){if(t===void 0&&i===void 0){const r=e;r&&r.isColor?this.copy(r):typeof r=="number"?this.setHex(r):typeof r=="string"&&this.setStyle(r)}else this.setRGB(e,t,i);return this}setScalar(e){return this.r=e,this.g=e,this.b=e,this}setHex(e,t=jt){return e=Math.floor(e),this.r=(e>>16&255)/255,this.g=(e>>8&255)/255,this.b=(e&255)/255,ut.colorSpaceToWorking(this,t),this}setRGB(e,t,i,r=ut.workingColorSpace){return this.r=e,this.g=t,this.b=i,ut.colorSpaceToWorking(this,r),this}setHSL(e,t,i,r=ut.workingColorSpace){if(e=da(e,1),t=at(t,0,1),i=at(i,0,1),t===0)this.r=this.g=this.b=i;else{const s=i<=.5?i*(1+t):i+t-i*t,a=2*i-s;this.r=Es(a,s,e+1/3),this.g=Es(a,s,e),this.b=Es(a,s,e-1/3)}return ut.colorSpaceToWorking(this,r),this}setStyle(e,t=jt){function i(s){s!==void 0&&parseFloat(s)<1&&qe("Color: Alpha component of "+e+" will be ignored.")}let r;if(r=/^(\w+)\(([^\)]*)\)/.exec(e)){let s;const a=r[1],o=r[2];switch(a){case"rgb":case"rgba":if(s=/^\s*(\d+)\s*,\s*(\d+)\s*,\s*(\d+)\s*(?:,\s*(\d+(?:\.\d+)?|\.\d+)\s*)?$/.exec(o))return i(s[4]),this.setRGB(Math.min(255,parseInt(s[1],10))/255,Math.min(255,parseInt(s[2],10))/255,Math.min(255,parseInt(s[3],10))/255,t);if(s=/^\s*(\d+(?:\.\d+)?|\.\d+)\%\s*,\s*(\d+(?:\.\d+)?|\.\d+)\%\s*,\s*(\d+(?:\.\d+)?|\.\d+)\%\s*(?:,\s*(\d+(?:\.\d+)?|\.\d+)\s*)?$/.exec(o))return i(s[4]),this.setRGB(Math.min(100,parseFloat(s[1]))/100,Math.min(100,parseFloat(s[2]))/100,Math.min(100,parseFloat(s[3]))/100,t);break;case"hsl":case"hsla":if(s=/^\s*([+-]?(?:\d+(?:\.\d+)?|\.\d+))\s*,\s*(\d+(?:\.\d+)?|\.\d+)\%\s*,\s*(\d+(?:\.\d+)?|\.\d+)\%\s*(?:,\s*(\d+(?:\.\d+)?|\.\d+)\s*)?$/.exec(o))return i(s[4]),this.setHSL(parseFloat(s[1])/360,parseFloat(s[2])/100,parseFloat(s[3])/100,t);break;default:qe("Color: Unknown color model "+e)}}else if(r=/^\#([A-Fa-f\d]+)$/.exec(e)){const s=r[1],a=s.length;if(a===3)return this.setRGB(parseInt(s.charAt(0),16)/15,parseInt(s.charAt(1),16)/15,parseInt(s.charAt(2),16)/15,t);if(a===6)return this.setHex(parseInt(s,16),t);qe("Color: Invalid hex color "+e)}else if(e&&e.length>0)return this.setColorName(e,t);return this}setColorName(e,t=jt){const i=al[e.toLowerCase()];return i!==void 0?this.setHex(i,t):qe("Color: Unknown color "+e),this}clone(){return new this.constructor(this.r,this.g,this.b)}copy(e){return this.r=e.r,this.g=e.g,this.b=e.b,this}copySRGBToLinear(e){return this.r=Cn(e.r),this.g=Cn(e.g),this.b=Cn(e.b),this}copyLinearToSRGB(e){return this.r=Pi(e.r),this.g=Pi(e.g),this.b=Pi(e.b),this}convertSRGBToLinear(){return this.copySRGBToLinear(this),this}convertLinearToSRGB(){return this.copyLinearToSRGB(this),this}getHex(e=jt){return ut.workingToColorSpace(Zt.copy(this),e),Math.round(at(Zt.r*255,0,255))*65536+Math.round(at(Zt.g*255,0,255))*256+Math.round(at(Zt.b*255,0,255))}getHexString(e=jt){return("000000"+this.getHex(e).toString(16)).slice(-6)}getHSL(e,t=ut.workingColorSpace){ut.workingToColorSpace(Zt.copy(this),t);const i=Zt.r,r=Zt.g,s=Zt.b,a=Math.max(i,r,s),o=Math.min(i,r,s);let u,l;const c=(o+a)/2;if(o===a)u=0,l=0;else{const h=a-o;switch(l=c<=.5?h/(a+o):h/(2-a-o),a){case i:u=(r-s)/h+(r<s?6:0);break;case r:u=(s-i)/h+2;break;case s:u=(i-r)/h+4;break}u/=6}return e.h=u,e.s=l,e.l=c,e}getRGB(e,t=ut.workingColorSpace){return ut.workingToColorSpace(Zt.copy(this),t),e.r=Zt.r,e.g=Zt.g,e.b=Zt.b,e}getStyle(e=jt){ut.workingToColorSpace(Zt.copy(this),e);const t=Zt.r,i=Zt.g,r=Zt.b;return e!==jt?`color(${e} ${t.toFixed(3)} ${i.toFixed(3)} ${r.toFixed(3)})`:`rgb(${Math.round(t*255)},${Math.round(i*255)},${Math.round(r*255)})`}offsetHSL(e,t,i){return this.getHSL(Fn),this.setHSL(Fn.h+e,Fn.s+t,Fn.l+i)}add(e){return this.r+=e.r,this.g+=e.g,this.b+=e.b,this}addColors(e,t){return this.r=e.r+t.r,this.g=e.g+t.g,this.b=e.b+t.b,this}addScalar(e){return this.r+=e,this.g+=e,this.b+=e,this}sub(e){return this.r=Math.max(0,this.r-e.r),this.g=Math.max(0,this.g-e.g),this.b=Math.max(0,this.b-e.b),this}multiply(e){return this.r*=e.r,this.g*=e.g,this.b*=e.b,this}multiplyScalar(e){return this.r*=e,this.g*=e,this.b*=e,this}lerp(e,t){return this.r+=(e.r-this.r)*t,this.g+=(e.g-this.g)*t,this.b+=(e.b-this.b)*t,this}lerpColors(e,t,i){return this.r=e.r+(t.r-e.r)*i,this.g=e.g+(t.g-e.g)*i,this.b=e.b+(t.b-e.b)*i,this}lerpHSL(e,t){this.getHSL(Fn),e.getHSL(yr);const i=tr(Fn.h,yr.h,t),r=tr(Fn.s,yr.s,t),s=tr(Fn.l,yr.l,t);return this.setHSL(i,r,s),this}setFromVector3(e){return this.r=e.x,this.g=e.y,this.b=e.z,this}applyMatrix3(e){const t=this.r,i=this.g,r=this.b,s=e.elements;return this.r=s[0]*t+s[3]*i+s[6]*r,this.g=s[1]*t+s[4]*i+s[7]*r,this.b=s[2]*t+s[5]*i+s[8]*r,this}equals(e){return e.r===this.r&&e.g===this.g&&e.b===this.b}fromArray(e,t=0){return this.r=e[t],this.g=e[t+1],this.b=e[t+2],this}toArray(e=[],t=0){return e[t]=this.r,e[t+1]=this.g,e[t+2]=this.b,e}fromBufferAttribute(e,t){return this.r=e.getX(t),this.g=e.getY(t),this.b=e.getZ(t),this}toJSON(){return this.getHex()}*[Symbol.iterator](){yield this.r,yield this.g,yield this.b}}const Zt=new Ye;Ye.NAMES=al;class _a{constructor(e,t=25e-5){this.isFogExp2=!0,this.name="",this.color=new Ye(e),this.density=t}clone(){return new _a(this.color,this.density)}toJSON(){return{type:"FogExp2",name:this.name,color:this.color.getHex(),density:this.density}}}class eo extends Rt{constructor(){super(),this.isScene=!0,this.type="Scene",this.background=null,this.environment=null,this.fog=null,this.backgroundBlurriness=0,this.backgroundIntensity=1,this.backgroundRotation=new Pn,this.environmentIntensity=1,this.environmentRotation=new Pn,this.overrideMaterial=null,typeof __THREE_DEVTOOLS__<"u"&&__THREE_DEVTOOLS__.dispatchEvent(new CustomEvent("observe",{detail:this}))}copy(e,t){return super.copy(e,t),this.background=e.background!==null?e.background.clone():null,this.environment=e.environment!==null?e.environment.clone():null,this.fog=e.fog!==null?e.fog.clone():null,this.backgroundBlurriness=e.backgroundBlurriness,this.backgroundIntensity=e.backgroundIntensity,this.backgroundRotation.copy(e.backgroundRotation),this.environmentIntensity=e.environmentIntensity,this.environmentRotation.copy(e.environmentRotation),this.overrideMaterial=e.overrideMaterial!==null?e.overrideMaterial.clone():null,this.matrixAutoUpdate=e.matrixAutoUpdate,this}toJSON(e){const t=super.toJSON(e);return this.fog!==null&&(t.object.fog=this.fog.toJSON()),t.object.backgroundBlurriness=this.backgroundBlurriness,t.object.backgroundIntensity=this.backgroundIntensity,t.object.backgroundRotation=this.backgroundRotation.toArray(),t.object.environmentIntensity=this.environmentIntensity,t.object.environmentRotation=this.environmentRotation.toArray(),t}}const un=new z,En=new z,bs=new z,bn=new z,hi=new z,di=new z,to=new z,As=new z,ws=new z,Rs=new z,Cs=new At,Ps=new At,Ds=new At;class on{constructor(e=new z,t=new z,i=new z){this.a=e,this.b=t,this.c=i}static getNormal(e,t,i,r){r.subVectors(i,t),un.subVectors(e,t),r.cross(un);const s=r.lengthSq();return s>0?r.multiplyScalar(1/Math.sqrt(s)):r.set(0,0,0)}static getBarycoord(e,t,i,r,s){un.subVectors(r,t),En.subVectors(i,t),bs.subVectors(e,t);const a=un.dot(un),o=un.dot(En),u=un.dot(bs),l=En.dot(En),c=En.dot(bs),h=a*l-o*o;if(h===0)return s.set(0,0,0),null;const f=1/h,d=(l*u-o*c)*f,p=(a*c-o*u)*f;return s.set(1-d-p,p,d)}static containsPoint(e,t,i,r){return this.getBarycoord(e,t,i,r,bn)===null?!1:bn.x>=0&&bn.y>=0&&bn.x+bn.y<=1}static getInterpolation(e,t,i,r,s,a,o,u){return this.getBarycoord(e,t,i,r,bn)===null?(u.x=0,u.y=0,"z"in u&&(u.z=0),"w"in u&&(u.w=0),null):(u.setScalar(0),u.addScaledVector(s,bn.x),u.addScaledVector(a,bn.y),u.addScaledVector(o,bn.z),u)}static getInterpolatedAttribute(e,t,i,r,s,a){return Cs.setScalar(0),Ps.setScalar(0),Ds.setScalar(0),Cs.fromBufferAttribute(e,t),Ps.fromBufferAttribute(e,i),Ds.fromBufferAttribute(e,r),a.setScalar(0),a.addScaledVector(Cs,s.x),a.addScaledVector(Ps,s.y),a.addScaledVector(Ds,s.z),a}static isFrontFacing(e,t,i,r){return un.subVectors(i,t),En.subVectors(e,t),un.cross(En).dot(r)<0}set(e,t,i){return this.a.copy(e),this.b.copy(t),this.c.copy(i),this}setFromPointsAndIndices(e,t,i,r){return this.a.copy(e[t]),this.b.copy(e[i]),this.c.copy(e[r]),this}setFromAttributeAndIndices(e,t,i,r){return this.a.fromBufferAttribute(e,t),this.b.fromBufferAttribute(e,i),this.c.fromBufferAttribute(e,r),this}clone(){return new this.constructor().copy(this)}copy(e){return this.a.copy(e.a),this.b.copy(e.b),this.c.copy(e.c),this}getArea(){return un.subVectors(this.c,this.b),En.subVectors(this.a,this.b),un.cross(En).length()*.5}getMidpoint(e){return e.addVectors(this.a,this.b).add(this.c).multiplyScalar(1/3)}getNormal(e){return on.getNormal(this.a,this.b,this.c,e)}getPlane(e){return e.setFromCoplanarPoints(this.a,this.b,this.c)}getBarycoord(e,t){return on.getBarycoord(e,this.a,this.b,this.c,t)}getInterpolation(e,t,i,r,s){return on.getInterpolation(e,this.a,this.b,this.c,t,i,r,s)}containsPoint(e){return on.containsPoint(e,this.a,this.b,this.c)}isFrontFacing(e){return on.isFrontFacing(this.a,this.b,this.c,e)}intersectsBox(e){return e.intersectsTriangle(this)}closestPointToPoint(e,t){const i=this.a,r=this.b,s=this.c;let a,o;hi.subVectors(r,i),di.subVectors(s,i),As.subVectors(e,i);const u=hi.dot(As),l=di.dot(As);if(u<=0&&l<=0)return t.copy(i);ws.subVectors(e,r);const c=hi.dot(ws),h=di.dot(ws);if(c>=0&&h<=c)return t.copy(r);const f=u*h-c*l;if(f<=0&&u>=0&&c<=0&&u-c>0)return a=u/(u-c),t.copy(i).addScaledVector(hi,a);Rs.subVectors(e,s);const d=hi.dot(Rs),p=di.dot(Rs);if(p>=0&&d<=p)return t.copy(s);const _=d*l-u*p;if(_<=0&&l>=0&&p<=0)return o=l/(l-p),t.copy(i).addScaledVector(di,o);const m=c*p-d*h;if(m<=0&&h-c>=0&&d-p>=0)return to.subVectors(s,r),o=(h-c)/(h-c+(d-p)),t.copy(r).addScaledVector(to,o);const g=1/(m+_+f);return a=_*g,o=f*g,t.copy(i).addScaledVector(hi,a).addScaledVector(di,o)}equals(e){return e.a.equals(this.a)&&e.b.equals(this.b)&&e.c.equals(this.c)}}class si{constructor(e=new z(1/0,1/0,1/0),t=new z(-1/0,-1/0,-1/0)){this.isBox3=!0,this.min=e,this.max=t}set(e,t){return this.min.copy(e),this.max.copy(t),this}setFromArray(e){this.makeEmpty();for(let t=0,i=e.length;t<i;t+=3)this.expandByPoint(fn.fromArray(e,t));return this}setFromBufferAttribute(e){this.makeEmpty();for(let t=0,i=e.count;t<i;t++)this.expandByPoint(fn.fromBufferAttribute(e,t));return this}setFromPoints(e){this.makeEmpty();for(let t=0,i=e.length;t<i;t++)this.expandByPoint(e[t]);return this}setFromCenterAndSize(e,t){const i=fn.copy(t).multiplyScalar(.5);return this.min.copy(e).sub(i),this.max.copy(e).add(i),this}setFromObject(e,t=!1){return this.makeEmpty(),this.expandByObject(e,t)}clone(){return new this.constructor().copy(this)}copy(e){return this.min.copy(e.min),this.max.copy(e.max),this}makeEmpty(){return this.min.x=this.min.y=this.min.z=1/0,this.max.x=this.max.y=this.max.z=-1/0,this}isEmpty(){return this.max.x<this.min.x||this.max.y<this.min.y||this.max.z<this.min.z}getCenter(e){return this.isEmpty()?e.set(0,0,0):e.addVectors(this.min,this.max).multiplyScalar(.5)}getSize(e){return this.isEmpty()?e.set(0,0,0):e.subVectors(this.max,this.min)}expandByPoint(e){return this.min.min(e),this.max.max(e),this}expandByVector(e){return this.min.sub(e),this.max.add(e),this}expandByScalar(e){return this.min.addScalar(-e),this.max.addScalar(e),this}expandByObject(e,t=!1){e.updateWorldMatrix(!1,!1);const i=e.geometry;if(i!==void 0){const s=i.getAttribute("position");if(t===!0&&s!==void 0&&e.isInstancedMesh!==!0&&e.isBatchedMesh!==!0)for(let a=0,o=s.count;a<o;a++)e.isMesh===!0?e.getVertexPosition(a,fn):fn.fromBufferAttribute(s,a),fn.applyMatrix4(e.matrixWorld),this.expandByPoint(fn);else e.boundingBox!==void 0?(e.boundingBox===null&&e.computeBoundingBox(),Tr.copy(e.boundingBox)):(i.boundingBox===null&&i.computeBoundingBox(),Tr.copy(i.boundingBox)),Tr.applyMatrix4(e.matrixWorld),this.union(Tr)}const r=e.children;for(let s=0,a=r.length;s<a;s++)this.expandByObject(r[s],t);return this}containsPoint(e){return e.x>=this.min.x&&e.x<=this.max.x&&e.y>=this.min.y&&e.y<=this.max.y&&e.z>=this.min.z&&e.z<=this.max.z}containsBox(e){return this.min.x<=e.min.x&&e.max.x<=this.max.x&&this.min.y<=e.min.y&&e.max.y<=this.max.y&&this.min.z<=e.min.z&&e.max.z<=this.max.z}getParameter(e,t){return t.set((e.x-this.min.x)/(this.max.x-this.min.x),(e.y-this.min.y)/(this.max.y-this.min.y),(e.z-this.min.z)/(this.max.z-this.min.z))}intersectsBox(e){return e.max.x>=this.min.x&&e.min.x<=this.max.x&&e.max.y>=this.min.y&&e.min.y<=this.max.y&&e.max.z>=this.min.z&&e.min.z<=this.max.z}intersectsSphere(e){return this.clampPoint(e.center,fn),fn.distanceToSquared(e.center)<=e.radius*e.radius}intersectsPlane(e){let t,i;return e.normal.x>0?(t=e.normal.x*this.min.x,i=e.normal.x*this.max.x):(t=e.normal.x*this.max.x,i=e.normal.x*this.min.x),e.normal.y>0?(t+=e.normal.y*this.min.y,i+=e.normal.y*this.max.y):(t+=e.normal.y*this.max.y,i+=e.normal.y*this.min.y),e.normal.z>0?(t+=e.normal.z*this.min.z,i+=e.normal.z*this.max.z):(t+=e.normal.z*this.max.z,i+=e.normal.z*this.min.z),t<=-e.constant&&i>=-e.constant}intersectsTriangle(e){if(this.isEmpty())return!1;this.getCenter(ki),Er.subVectors(this.max,ki),pi.subVectors(e.a,ki),mi.subVectors(e.b,ki),gi.subVectors(e.c,ki),On.subVectors(mi,pi),Bn.subVectors(gi,mi),qn.subVectors(pi,gi);let t=[0,-On.z,On.y,0,-Bn.z,Bn.y,0,-qn.z,qn.y,On.z,0,-On.x,Bn.z,0,-Bn.x,qn.z,0,-qn.x,-On.y,On.x,0,-Bn.y,Bn.x,0,-qn.y,qn.x,0];return!Ls(t,pi,mi,gi,Er)||(t=[1,0,0,0,1,0,0,0,1],!Ls(t,pi,mi,gi,Er))?!1:(br.crossVectors(On,Bn),t=[br.x,br.y,br.z],Ls(t,pi,mi,gi,Er))}clampPoint(e,t){return t.copy(e).clamp(this.min,this.max)}distanceToPoint(e){return this.clampPoint(e,fn).distanceTo(e)}getBoundingSphere(e){return this.isEmpty()?e.makeEmpty():(this.getCenter(e.center),e.radius=this.getSize(fn).length()*.5),e}intersect(e){return this.min.max(e.min),this.max.min(e.max),this.isEmpty()&&this.makeEmpty(),this}union(e){return this.min.min(e.min),this.max.max(e.max),this}applyMatrix4(e){return this.isEmpty()?this:(An[0].set(this.min.x,this.min.y,this.min.z).applyMatrix4(e),An[1].set(this.min.x,this.min.y,this.max.z).applyMatrix4(e),An[2].set(this.min.x,this.max.y,this.min.z).applyMatrix4(e),An[3].set(this.min.x,this.max.y,this.max.z).applyMatrix4(e),An[4].set(this.max.x,this.min.y,this.min.z).applyMatrix4(e),An[5].set(this.max.x,this.min.y,this.max.z).applyMatrix4(e),An[6].set(this.max.x,this.max.y,this.min.z).applyMatrix4(e),An[7].set(this.max.x,this.max.y,this.max.z).applyMatrix4(e),this.setFromPoints(An),this)}translate(e){return this.min.add(e),this.max.add(e),this}equals(e){return e.min.equals(this.min)&&e.max.equals(this.max)}toJSON(){return{min:this.min.toArray(),max:this.max.toArray()}}fromJSON(e){return this.min.fromArray(e.min),this.max.fromArray(e.max),this}}const An=[new z,new z,new z,new z,new z,new z,new z,new z],fn=new z,Tr=new si,pi=new z,mi=new z,gi=new z,On=new z,Bn=new z,qn=new z,ki=new z,Er=new z,br=new z,Yn=new z;function Ls(n,e,t,i,r){for(let s=0,a=n.length-3;s<=a;s+=3){Yn.fromArray(n,s);const o=r.x*Math.abs(Yn.x)+r.y*Math.abs(Yn.y)+r.z*Math.abs(Yn.z),u=e.dot(Yn),l=t.dot(Yn),c=i.dot(Yn);if(Math.max(-Math.max(u,l,c),Math.min(u,l,c))>o)return!1}return!0}const Nt=new z,Ar=new ue;let Rc=0;class Mt extends ri{constructor(e,t,i=!1){if(super(),Array.isArray(e))throw new TypeError("THREE.BufferAttribute: array should be a Typed Array.");this.isBufferAttribute=!0,Object.defineProperty(this,"id",{value:Rc++}),this.name="",this.array=e,this.itemSize=t,this.count=e!==void 0?e.length/t:0,this.normalized=i,this.usage=35044,this.updateRanges=[],this.gpuType=1015,this.version=0,this._normalizationScale=e!==void 0?us(e):void 0}onUploadCallback(){}set needsUpdate(e){e===!0&&this.version++}setUsage(e){return this.usage=e,this}addUpdateRange(e,t){this.updateRanges.push({start:e,count:t})}clearUpdateRanges(){this.updateRanges.length=0}copy(e){return this.name=e.name,this.array=new e.array.constructor(e.array),this.itemSize=e.itemSize,this.count=e.count,this.normalized=e.normalized,this.usage=e.usage,this.gpuType=e.gpuType,this._normalizationScale=e._normalizationScale,this}copyAt(e,t,i){e*=this.itemSize,i*=t.itemSize;for(let r=0,s=this.itemSize;r<s;r++)this.array[e+r]=t.array[i+r];return this}copyArray(e){return this.array.set(e),this}applyMatrix3(e){if(this.itemSize===2)for(let t=0,i=this.count;t<i;t++)Ar.fromBufferAttribute(this,t),Ar.applyMatrix3(e),this.setXY(t,Ar.x,Ar.y);else if(this.itemSize===3)for(let t=0,i=this.count;t<i;t++)Nt.fromBufferAttribute(this,t),Nt.applyMatrix3(e),this.setXYZ(t,Nt.x,Nt.y,Nt.z);return this}applyMatrix4(e){for(let t=0,i=this.count;t<i;t++)Nt.fromBufferAttribute(this,t),Nt.applyMatrix4(e),this.setXYZ(t,Nt.x,Nt.y,Nt.z);return this}applyNormalMatrix(e){for(let t=0,i=this.count;t<i;t++)Nt.fromBufferAttribute(this,t),Nt.applyNormalMatrix(e),this.setXYZ(t,Nt.x,Nt.y,Nt.z);return this}transformDirection(e){for(let t=0,i=this.count;t<i;t++)Nt.fromBufferAttribute(this,t),Nt.transformDirection(e),this.setXYZ(t,Nt.x,Nt.y,Nt.z);return this}set(e,t=0){return this.array.set(e,t),this}getComponent(e,t){let i=this.array[e*this.itemSize+t];return this.normalized&&(i=this._denormalize(i)),i}setComponent(e,t,i){return this.normalized&&(i=this._normalize(i)),this.array[e*this.itemSize+t]=i,this}getX(e){let t=this.array[e*this.itemSize];return this.normalized&&(t=this._denormalize(t)),t}setX(e,t){return this.normalized&&(t=this._normalize(t)),this.array[e*this.itemSize]=t,this}getY(e){let t=this.array[e*this.itemSize+1];return this.normalized&&(t=this._denormalize(t)),t}setY(e,t){return this.normalized&&(t=this._normalize(t)),this.array[e*this.itemSize+1]=t,this}getZ(e){let t=this.array[e*this.itemSize+2];return this.normalized&&(t=this._denormalize(t)),t}setZ(e,t){return this.normalized&&(t=this._normalize(t)),this.array[e*this.itemSize+2]=t,this}getW(e){let t=this.array[e*this.itemSize+3];return this.normalized&&(t=this._denormalize(t)),t}setW(e,t){return this.normalized&&(t=this._normalize(t)),this.array[e*this.itemSize+3]=t,this}setXY(e,t,i){return e*=this.itemSize,this.normalized&&(t=this._normalize(t),i=this._normalize(i)),this.array[e+0]=t,this.array[e+1]=i,this}setXYZ(e,t,i,r){return e*=this.itemSize,this.normalized&&(t=this._normalize(t),i=this._normalize(i),r=this._normalize(r)),this.array[e+0]=t,this.array[e+1]=i,this.array[e+2]=r,this}setXYZW(e,t,i,r,s){return e*=this.itemSize,this.normalized&&(t=this._normalize(t),i=this._normalize(i),r=this._normalize(r),s=this._normalize(s)),this.array[e+0]=t,this.array[e+1]=i,this.array[e+2]=r,this.array[e+3]=s,this}onUpload(e){return this.onUploadCallback=e,this}clone(){return new this.constructor(this.array,this.itemSize).copy(this)}toJSON(){const e={itemSize:this.itemSize,type:this.array.constructor.name,array:Array.from(this.array),normalized:this.normalized};return e.name=this.name,e.usage=this.usage,e.gpuType=this.gpuType,e}dispose(){this.dispatchEvent({type:"dispose"})}_denormalize(e){const t=this._normalizationScale;return t!==void 0?Math.max(e/t,-1):pa(e,this.array)}_normalize(e){const t=this._normalizationScale;return t!==void 0?Math.round(e*t):ma(e,this.array)}}class ol extends Mt{constructor(e,t,i){super(new Uint16Array(e),t,i)}}class ll extends Mt{constructor(e,t,i){super(new Uint32Array(e),t,i)}}class Ct extends Mt{constructor(e,t,i){super(new Float32Array(e),t,i)}}const Cc=new si,Hi=new z,Ns=new z;class Fi{constructor(e=new z,t=-1){this.isSphere=!0,this.center=e,this.radius=t}set(e,t){return this.center.copy(e),this.radius=t,this}setFromPoints(e,t){const i=this.center;t!==void 0?i.copy(t):Cc.setFromPoints(e).getCenter(i);let r=0;for(let s=0,a=e.length;s<a;s++)r=Math.max(r,i.distanceToSquared(e[s]));return this.radius=Math.sqrt(r),this}copy(e){return this.center.copy(e.center),this.radius=e.radius,this}isEmpty(){return this.radius<0}makeEmpty(){return this.center.set(0,0,0),this.radius=-1,this}containsPoint(e){return e.distanceToSquared(this.center)<=this.radius*this.radius}distanceToPoint(e){return e.distanceTo(this.center)-this.radius}intersectsSphere(e){const t=this.radius+e.radius;return e.center.distanceToSquared(this.center)<=t*t}intersectsBox(e){return e.intersectsSphere(this)}intersectsPlane(e){return Math.abs(e.distanceToPoint(this.center))<=this.radius}clampPoint(e,t){const i=this.center.distanceToSquared(e);return t.copy(e),i>this.radius*this.radius&&(t.sub(this.center).normalize(),t.multiplyScalar(this.radius).add(this.center)),t}getBoundingBox(e){return this.isEmpty()?(e.makeEmpty(),e):(e.set(this.center,this.center),e.expandByScalar(this.radius),e)}applyMatrix4(e){return this.center.applyMatrix4(e),this.radius=this.radius*e.getMaxScaleOnAxis(),this}translate(e){return this.center.add(e),this}expandByPoint(e){if(this.isEmpty())return this.center.copy(e),this.radius=0,this;Hi.subVectors(e,this.center);const t=Hi.lengthSq();if(t>this.radius*this.radius){const i=Math.sqrt(t),r=(i-this.radius)*.5;this.center.addScaledVector(Hi,r/i),this.radius+=r}return this}union(e){return e.isEmpty()?this:this.isEmpty()?(this.copy(e),this):(this.center.equals(e.center)===!0?this.radius=Math.max(this.radius,e.radius):(Ns.subVectors(e.center,this.center).setLength(e.radius),this.expandByPoint(Hi.copy(e.center).add(Ns)),this.expandByPoint(Hi.copy(e.center).sub(Ns))),this)}equals(e){return e.center.equals(this.center)&&e.radius===this.radius}clone(){return new this.constructor().copy(this)}toJSON(){return{radius:this.radius,center:this.center.toArray()}}fromJSON(e){return this.radius=e.radius,this.center.fromArray(e.center),this}}let Pc=0;const sn=new mt,Is=new Rt,_i=new z,nn=new si,Vi=new si,Bt=new z;class Dt extends ri{constructor(){super(),this.isBufferGeometry=!0,Object.defineProperty(this,"id",{value:Pc++}),this.uuid=Ln(),this.name="",this.type="BufferGeometry",this.index=null,this.indirect=null,this.indirectOffset=0,this.attributes={},this.morphAttributes={},this.morphTargetsRelative=!1,this.groups=[],this.boundingBox=null,this.boundingSphere=null,this.drawRange={start:0,count:1/0},this.userData={},this._transformed=!1}getIndex(){return this.index}setIndex(e){return Array.isArray(e)?this.index=new(Jl(e)?ll:ol)(e,1):this.index=e,this}setIndirect(e,t=0){return this.indirect=e,this.indirectOffset=t,this}getIndirect(){return this.indirect}getAttribute(e){return this.attributes[e]}setAttribute(e,t){return this.attributes[e]=t,this}deleteAttribute(e){return delete this.attributes[e],this}hasAttribute(e){return this.attributes[e]!==void 0}addGroup(e,t,i=0){this.groups.push({start:e,count:t,materialIndex:i})}clearGroups(){this.groups=[]}setDrawRange(e,t){this.drawRange.start=e,this.drawRange.count=t}applyMatrix4(e){const t=this.attributes.position;t!==void 0&&(t.applyMatrix4(e),t.needsUpdate=!0);const i=this.attributes.normal;if(i!==void 0){const s=new Ke().getNormalMatrix(e);i.applyNormalMatrix(s),i.needsUpdate=!0}const r=this.attributes.tangent;return r!==void 0&&(r.transformDirection(e),r.needsUpdate=!0),this.boundingBox!==null&&this.computeBoundingBox(),this.boundingSphere!==null&&this.computeBoundingSphere(),this._transformed=!0,this}applyQuaternion(e){return sn.makeRotationFromQuaternion(e),this.applyMatrix4(sn),this}rotateX(e){return sn.makeRotationX(e),this.applyMatrix4(sn),this}rotateY(e){return sn.makeRotationY(e),this.applyMatrix4(sn),this}rotateZ(e){return sn.makeRotationZ(e),this.applyMatrix4(sn),this}translate(e,t,i){return sn.makeTranslation(e,t,i),this.applyMatrix4(sn),this}scale(e,t,i){return sn.makeScale(e,t,i),this.applyMatrix4(sn),this}lookAt(e){return Is.lookAt(e),Is.updateMatrix(),this.applyMatrix4(Is.matrix),this}center(){return this.computeBoundingBox(),this.boundingBox.getCenter(_i).negate(),this.translate(_i.x,_i.y,_i.z),this}setFromPoints(e){const t=this.getAttribute("position");if(t===void 0){const i=[];for(let r=0,s=e.length;r<s;r++){const a=e[r];i.push(a.x,a.y,a.z||0)}this.setAttribute("position",new Ct(i,3))}else{const i=Math.min(e.length,t.count);for(let r=0;r<i;r++){const s=e[r];t.setXYZ(r,s.x,s.y,s.z||0)}e.length>t.count&&qe("BufferGeometry: Buffer size too small for points data. Use .dispose() and create a new geometry."),t.needsUpdate=!0}return this}computeBoundingBox(){this.boundingBox===null&&(this.boundingBox=new si);const e=this.attributes.position,t=this.morphAttributes.position;if(e&&e.isGLBufferAttribute){pt("BufferGeometry.computeBoundingBox(): GLBufferAttribute requires a manual bounding box.",this),this.boundingBox.set(new z(-1/0,-1/0,-1/0),new z(1/0,1/0,1/0));return}if(e!==void 0){if(this.boundingBox.setFromBufferAttribute(e),t)for(let i=0,r=t.length;i<r;i++){const s=t[i];nn.setFromBufferAttribute(s),this.morphTargetsRelative?(Bt.addVectors(this.boundingBox.min,nn.min),this.boundingBox.expandByPoint(Bt),Bt.addVectors(this.boundingBox.max,nn.max),this.boundingBox.expandByPoint(Bt)):(this.boundingBox.expandByPoint(nn.min),this.boundingBox.expandByPoint(nn.max))}}else this.boundingBox.makeEmpty();(isNaN(this.boundingBox.min.x)||isNaN(this.boundingBox.min.y)||isNaN(this.boundingBox.min.z))&&pt('BufferGeometry.computeBoundingBox(): Computed min/max have NaN values. The "position" attribute is likely to have NaN values.',this)}computeBoundingSphere(){this.boundingSphere===null&&(this.boundingSphere=new Fi);const e=this.attributes.position,t=this.morphAttributes.position;if(e&&e.isGLBufferAttribute){pt("BufferGeometry.computeBoundingSphere(): GLBufferAttribute requires a manual bounding sphere.",this),this.boundingSphere.set(new z,1/0);return}if(e){const i=this.boundingSphere.center;if(nn.setFromBufferAttribute(e),t)for(let s=0,a=t.length;s<a;s++){const o=t[s];Vi.setFromBufferAttribute(o),this.morphTargetsRelative?(Bt.addVectors(nn.min,Vi.min),nn.expandByPoint(Bt),Bt.addVectors(nn.max,Vi.max),nn.expandByPoint(Bt)):(nn.expandByPoint(Vi.min),nn.expandByPoint(Vi.max))}nn.getCenter(i);let r=0;for(let s=0,a=e.count;s<a;s++)Bt.fromBufferAttribute(e,s),r=Math.max(r,i.distanceToSquared(Bt));if(t)for(let s=0,a=t.length;s<a;s++){const o=t[s],u=this.morphTargetsRelative;for(let l=0,c=o.count;l<c;l++)Bt.fromBufferAttribute(o,l),u&&(_i.fromBufferAttribute(e,l),Bt.add(_i)),r=Math.max(r,i.distanceToSquared(Bt))}this.boundingSphere.radius=Math.sqrt(r),isNaN(this.boundingSphere.radius)&&pt('BufferGeometry.computeBoundingSphere(): Computed radius is NaN. The "position" attribute is likely to have NaN values.',this)}}computeTangents(){const e=this.index,t=this.attributes;if(e===null||t.position===void 0||t.normal===void 0||t.uv===void 0){pt("BufferGeometry: .computeTangents() failed. Missing required attributes (index, position, normal or uv)");return}const i=t.position,r=t.normal,s=t.uv;let a=this.getAttribute("tangent");(a===void 0||a.count!==i.count)&&(a=new Mt(new Float32Array(4*i.count),4),this.setAttribute("tangent",a));const o=[],u=[],l=new Uint8Array(i.count);for(let N=0;N<i.count;N++)o[N]=new z,u[N]=new z;const c=new z,h=new z,f=new z,d=new ue,p=new ue,_=new ue,m=new z,g=new z;function x(N,w,C){l[N]=l[w]=l[C]=1,c.fromBufferAttribute(i,N),h.fromBufferAttribute(i,w),f.fromBufferAttribute(i,C),d.fromBufferAttribute(s,N),p.fromBufferAttribute(s,w),_.fromBufferAttribute(s,C),h.sub(c),f.sub(c),p.sub(d),_.sub(d);const L=1/(p.x*_.y-_.x*p.y);isFinite(L)&&(m.copy(h).multiplyScalar(_.y).addScaledVector(f,-p.y).multiplyScalar(L),g.copy(f).multiplyScalar(p.x).addScaledVector(h,-_.x).multiplyScalar(L),o[N].add(m),o[w].add(m),o[C].add(m),u[N].add(g),u[w].add(g),u[C].add(g))}let M=this.groups;M.length===0&&(M=[{start:0,count:e.count}]);for(let N=0,w=M.length;N<w;++N){const C=M[N],L=C.start,k=C.count;for(let U=L,H=L+k;U<H;U+=3)x(e.getX(U+0),e.getX(U+1),e.getX(U+2))}const S=new z,E=new z,A=new z,v=new z;function b(N){A.fromBufferAttribute(r,N),v.copy(A);const w=o[N];S.copy(w),S.sub(A.multiplyScalar(A.dot(w))).normalize(),E.crossVectors(v,w);const L=E.dot(u[N])<0?-1:1;a.setXYZW(N,S.x,S.y,S.z,L)}for(let N=0,w=i.count;N<w;++N)l[N]&&b(N);this._transformed=!0}computeVertexNormals(){const e=this.index,t=this.getAttribute("position");if(t!==void 0){let i=this.getAttribute("normal");if(i===void 0||i.count!==t.count)i=new Mt(new Float32Array(t.count*3),3),this.setAttribute("normal",i);else for(let f=0,d=i.count;f<d;f++)i.setXYZ(f,0,0,0);const r=new z,s=new z,a=new z,o=new z,u=new z,l=new z,c=new z,h=new z;if(e)for(let f=0,d=e.count;f<d;f+=3){const p=e.getX(f+0),_=e.getX(f+1),m=e.getX(f+2);r.fromBufferAttribute(t,p),s.fromBufferAttribute(t,_),a.fromBufferAttribute(t,m),c.subVectors(a,s),h.subVectors(r,s),c.cross(h),o.fromBufferAttribute(i,p),u.fromBufferAttribute(i,_),l.fromBufferAttribute(i,m),o.add(c),u.add(c),l.add(c),i.setXYZ(p,o.x,o.y,o.z),i.setXYZ(_,u.x,u.y,u.z),i.setXYZ(m,l.x,l.y,l.z)}else for(let f=0,d=t.count;f<d;f+=3)r.fromBufferAttribute(t,f+0),s.fromBufferAttribute(t,f+1),a.fromBufferAttribute(t,f+2),c.subVectors(a,s),h.subVectors(r,s),c.cross(h),i.setXYZ(f+0,c.x,c.y,c.z),i.setXYZ(f+1,c.x,c.y,c.z),i.setXYZ(f+2,c.x,c.y,c.z);this.normalizeNormals(),i.needsUpdate=!0}}normalizeNormals(){const e=this.attributes.normal;for(let t=0,i=e.count;t<i;t++)Bt.fromBufferAttribute(e,t),Bt.normalize(),e.setXYZ(t,Bt.x,Bt.y,Bt.z)}toNonIndexed(){function e(o,u){const l=o.array,c=o.itemSize,h=o.normalized,f=new l.constructor(u.length*c);let d=0,p=0;for(let _=0,m=u.length;_<m;_++){o.isInterleavedBufferAttribute?d=u[_]*o.data.stride+o.offset:d=u[_]*c;for(let g=0;g<c;g++)f[p++]=l[d++]}return new Mt(f,c,h)}if(this.index===null)return qe("BufferGeometry.toNonIndexed(): BufferGeometry is already non-indexed."),this;const t=new Dt,i=this.index.array,r=this.attributes;for(const o in r){const u=r[o],l=e(u,i);t.setAttribute(o,l)}const s=this.morphAttributes;for(const o in s){const u=[],l=s[o];for(let c=0,h=l.length;c<h;c++){const f=l[c],d=e(f,i);u.push(d)}t.morphAttributes[o]=u}t.morphTargetsRelative=this.morphTargetsRelative;const a=this.groups;for(let o=0,u=a.length;o<u;o++){const l=a[o];t.addGroup(l.start,l.count,l.materialIndex)}return t}toJSON(){const e={metadata:{version:4.7,type:"BufferGeometry",generator:"BufferGeometry.toJSON"}};if(e.uuid=this.uuid,e.type=this.parameters!==void 0&&this._transformed===!0?"BufferGeometry":this.type,e.name=this.name,Object.keys(this.userData).length>0&&(e.userData=this.userData),this.parameters!==void 0&&this._transformed!==!0){const u=this.parameters;for(const l in u)u[l]!==void 0&&(e[l]=u[l]);return e}e.data={attributes:{}};const t=this.index;t!==null&&(e.data.index={type:t.array.constructor.name,array:Array.prototype.slice.call(t.array)});const i=this.attributes;for(const u in i){const l=i[u];e.data.attributes[u]=l.toJSON(e.data)}const r={};let s=!1;for(const u in this.morphAttributes){const l=this.morphAttributes[u],c=[];for(let h=0,f=l.length;h<f;h++){const d=l[h];c.push(d.toJSON(e.data))}c.length>0&&(r[u]=c,s=!0)}s&&(e.data.morphAttributes=r,e.data.morphTargetsRelative=this.morphTargetsRelative);const a=this.groups;a.length>0&&(e.data.groups=JSON.parse(JSON.stringify(a)));const o=this.boundingSphere;return o!==null&&(e.data.boundingSphere=o.toJSON()),e}clone(){return new this.constructor().copy(this)}copy(e){this.index=null,this.attributes={},this.morphAttributes={},this.groups=[],this.boundingBox=null,this.boundingSphere=null;const t={};this.name=e.name;const i=e.index;i!==null&&this.setIndex(i.clone());const r=e.attributes;for(const l in r){const c=r[l];this.setAttribute(l,c.clone(t))}const s=e.morphAttributes;for(const l in s){const c=[],h=s[l];for(let f=0,d=h.length;f<d;f++)c.push(h[f].clone(t));this.morphAttributes[l]=c}this.morphTargetsRelative=e.morphTargetsRelative;const a=e.groups;for(let l=0,c=a.length;l<c;l++){const h=a[l];this.addGroup(h.start,h.count,h.materialIndex)}const o=e.boundingBox;o!==null&&(this.boundingBox=o.clone());const u=e.boundingSphere;return u!==null&&(this.boundingSphere=u.clone()),this.drawRange.start=e.drawRange.start,this.drawRange.count=e.drawRange.count,this.userData=e.userData,this._transformed=e._transformed,this}dispose(){this.dispatchEvent({type:"dispose"})}}class Dc{constructor(e,t){this.isInterleavedBuffer=!0,this.array=e,this.stride=t,this.count=e!==void 0?e.length/t:0,this.usage=35044,this.updateRanges=[],this.version=0,this.uuid=Ln()}onUploadCallback(){}set needsUpdate(e){e===!0&&this.version++}setUsage(e){return this.usage=e,this}addUpdateRange(e,t){this.updateRanges.push({start:e,count:t})}clearUpdateRanges(){this.updateRanges.length=0}copy(e){return this.array=new e.array.constructor(e.array),this.count=e.count,this.stride=e.stride,this.usage=e.usage,this}copyAt(e,t,i){e*=this.stride,i*=t.stride;for(let r=0,s=this.stride;r<s;r++)this.array[e+r]=t.array[i+r];return this}set(e,t=0){return this.array.set(e,t),this}clone(e){e.arrayBuffers===void 0&&(e.arrayBuffers={});const t=no(this.array);e.arrayBuffers[t]===void 0&&(e.arrayBuffers[t]=this.array.slice(0).buffer);const i=new this.array.constructor(e.arrayBuffers[t]),r=new this.constructor(i,this.stride);return r.setUsage(this.usage),r}onUpload(e){return this.onUploadCallback=e,this}toJSON(e){e.arrayBuffers===void 0&&(e.arrayBuffers={});const t=no(this.array);e.arrayBuffers[t]===void 0&&(e.arrayBuffers[t]=Array.from(new Uint32Array(this.array.slice(0).buffer)));const i={uuid:this.uuid,buffer:t,type:this.array.constructor.name,stride:this.stride};return i.usage=this.usage,i}}function no(n){return n.buffer._uuid===void 0&&(n.buffer._uuid=Ln()),n.byteOffset===0&&n.byteLength===n.buffer.byteLength?n.buffer._uuid:n.buffer._uuid+":"+n.byteOffset+":"+n.byteLength}const Jt=new z;class ss{constructor(e,t,i,r=!1){this.isInterleavedBufferAttribute=!0,this.name="",this.data=e,this.itemSize=t,this.offset=i,this.normalized=r,this._normalizationScale=e!==void 0?us(e.array):void 0}get count(){return this.data.count}get array(){return this.data.array}set needsUpdate(e){this.data.needsUpdate=e}applyMatrix4(e){for(let t=0,i=this.data.count;t<i;t++)Jt.fromBufferAttribute(this,t),Jt.applyMatrix4(e),this.setXYZ(t,Jt.x,Jt.y,Jt.z);return this}applyNormalMatrix(e){for(let t=0,i=this.count;t<i;t++)Jt.fromBufferAttribute(this,t),Jt.applyNormalMatrix(e),this.setXYZ(t,Jt.x,Jt.y,Jt.z);return this}transformDirection(e){for(let t=0,i=this.count;t<i;t++)Jt.fromBufferAttribute(this,t),Jt.transformDirection(e),this.setXYZ(t,Jt.x,Jt.y,Jt.z);return this}getComponent(e,t){let i=this.array[e*this.data.stride+this.offset+t];return this.normalized&&(i=this._denormalize(i)),i}setComponent(e,t,i){return this.normalized&&(i=this._normalize(i)),this.data.array[e*this.data.stride+this.offset+t]=i,this}setX(e,t){return this.normalized&&(t=this._normalize(t)),this.data.array[e*this.data.stride+this.offset]=t,this}setY(e,t){return this.normalized&&(t=this._normalize(t)),this.data.array[e*this.data.stride+this.offset+1]=t,this}setZ(e,t){return this.normalized&&(t=this._normalize(t)),this.data.array[e*this.data.stride+this.offset+2]=t,this}setW(e,t){return this.normalized&&(t=this._normalize(t)),this.data.array[e*this.data.stride+this.offset+3]=t,this}getX(e){let t=this.data.array[e*this.data.stride+this.offset];return this.normalized&&(t=this._denormalize(t)),t}getY(e){let t=this.data.array[e*this.data.stride+this.offset+1];return this.normalized&&(t=this._denormalize(t)),t}getZ(e){let t=this.data.array[e*this.data.stride+this.offset+2];return this.normalized&&(t=this._denormalize(t)),t}getW(e){let t=this.data.array[e*this.data.stride+this.offset+3];return this.normalized&&(t=this._denormalize(t)),t}setXY(e,t,i){return e=e*this.data.stride+this.offset,this.normalized&&(t=this._normalize(t),i=this._normalize(i)),this.data.array[e+0]=t,this.data.array[e+1]=i,this}setXYZ(e,t,i,r){return e=e*this.data.stride+this.offset,this.normalized&&(t=this._normalize(t),i=this._normalize(i),r=this._normalize(r)),this.data.array[e+0]=t,this.data.array[e+1]=i,this.data.array[e+2]=r,this}setXYZW(e,t,i,r,s){return e=e*this.data.stride+this.offset,this.normalized&&(t=this._normalize(t),i=this._normalize(i),r=this._normalize(r),s=this._normalize(s)),this.data.array[e+0]=t,this.data.array[e+1]=i,this.data.array[e+2]=r,this.data.array[e+3]=s,this}clone(e){if(e===void 0){rs("InterleavedBufferAttribute.clone(): Cloning an interleaved buffer attribute will de-interleave buffer data.");const t=[];for(let i=0;i<this.count;i++){const r=i*this.data.stride+this.offset;for(let s=0;s<this.itemSize;s++)t.push(this.data.array[r+s])}return new Mt(new this.array.constructor(t),this.itemSize,this.normalized)}else return e.interleavedBuffers===void 0&&(e.interleavedBuffers={}),e.interleavedBuffers[this.data.uuid]===void 0&&(e.interleavedBuffers[this.data.uuid]=this.data.clone(e)),new ss(e.interleavedBuffers[this.data.uuid],this.itemSize,this.offset,this.normalized)}toJSON(e){if(e===void 0){rs("InterleavedBufferAttribute.toJSON(): Serializing an interleaved buffer attribute will de-interleave buffer data.");const t=[];for(let i=0;i<this.count;i++){const r=i*this.data.stride+this.offset;for(let s=0;s<this.itemSize;s++)t.push(this.data.array[r+s])}return{itemSize:this.itemSize,type:this.array.constructor.name,array:t,normalized:this.normalized}}else return e.interleavedBuffers===void 0&&(e.interleavedBuffers={}),e.interleavedBuffers[this.data.uuid]===void 0&&(e.interleavedBuffers[this.data.uuid]=this.data.toJSON(e)),{isInterleavedBufferAttribute:!0,itemSize:this.itemSize,data:this.data.uuid,offset:this.offset,normalized:this.normalized}}_denormalize(e){const t=this._normalizationScale;return t!==void 0?Math.max(e/t,-1):pa(e,this.data.array)}_normalize(e){const t=this._normalizationScale;return t!==void 0?Math.round(e*t):ma(e,this.data.array)}}const Us=new z,Lc=new z,Nc=new Ke;class Gn{constructor(e=new z(1,0,0),t=0){this.isPlane=!0,this.normal=e,this.constant=t}set(e,t){return this.normal.copy(e),this.constant=t,this}setComponents(e,t,i,r){return this.normal.set(e,t,i),this.constant=r,this}setFromNormalAndCoplanarPoint(e,t){return this.normal.copy(e),this.constant=-t.dot(this.normal),this}setFromCoplanarPoints(e,t,i){const r=Us.subVectors(i,t).cross(Lc.subVectors(e,t)).normalize();return this.setFromNormalAndCoplanarPoint(r,e),this}copy(e){return this.normal.copy(e.normal),this.constant=e.constant,this}normalize(){const e=1/this.normal.length();return this.normal.multiplyScalar(e),this.constant*=e,this}negate(){return this.constant*=-1,this.normal.negate(),this}distanceToPoint(e){return this.normal.dot(e)+this.constant}distanceToSphere(e){return this.distanceToPoint(e.center)-e.radius}projectPoint(e,t){return t.copy(e).addScaledVector(this.normal,-this.distanceToPoint(e))}intersectLine(e,t,i=!0){const r=e.delta(Us),s=this.normal.dot(r);if(s===0)return this.distanceToPoint(e.start)===0?t.copy(e.start):null;const a=-(e.start.dot(this.normal)+this.constant)/s;return i===!0&&(a<0||a>1)?null:t.copy(e.start).addScaledVector(r,a)}intersectsLine(e){const t=this.distanceToPoint(e.start),i=this.distanceToPoint(e.end);return t<0&&i>0||i<0&&t>0}intersectsBox(e){return e.intersectsPlane(this)}intersectsSphere(e){return e.intersectsPlane(this)}coplanarPoint(e){return e.copy(this.normal).multiplyScalar(-this.constant)}applyMatrix4(e,t){const i=t||Nc.getNormalMatrix(e),r=this.coplanarPoint(Us).applyMatrix4(e),s=this.normal.applyMatrix3(i).normalize();return this.constant=-r.dot(s),this}translate(e){return this.constant-=e.dot(this.normal),this}equals(e){return e.normal.equals(this.normal)&&e.constant===this.constant}clone(){return new this.constructor().copy(this)}toJSON(){return{normal:this.normal.toArray(),constant:this.constant}}fromJSON(e){return this.normal.fromArray(e.normal),this.constant=e.constant,this}}let Ic=0;class Nn extends ri{constructor(){super(),this.isMaterial=!0,Object.defineProperty(this,"id",{value:Ic++}),this.uuid=Ln(),this.name="",this.type="Material",this.blending=1,this.side=0,this.vertexColors=!1,this.opacity=1,this.transparent=!1,this.alphaHash=!1,this.blendSrc=204,this.blendDst=205,this.blendEquation=100,this.blendSrcAlpha=null,this.blendDstAlpha=null,this.blendEquationAlpha=null,this.blendColor=new Ye(0,0,0),this.blendAlpha=0,this.depthFunc=3,this.depthTest=!0,this.depthWrite=!0,this.stencilWriteMask=255,this.stencilFunc=519,this.stencilRef=0,this.stencilFuncMask=255,this.stencilFail=7680,this.stencilZFail=7680,this.stencilZPass=7680,this.stencilWrite=!1,this.clippingPlanes=null,this.clipIntersection=!1,this.clipShadows=!1,this.shadowSide=null,this.colorWrite=!0,this.precision=null,this.polygonOffset=!1,this.polygonOffsetFactor=0,this.polygonOffsetUnits=0,this.dithering=!1,this.alphaToCoverage=!1,this.premultipliedAlpha=!1,this.forceSinglePass=!1,this.allowOverride=!0,this.visible=!0,this.toneMapped=!0,this.userData={},this.version=0,this._alphaTest=0}get alphaTest(){return this._alphaTest}set alphaTest(e){this._alphaTest>0!=e>0&&this.version++,this._alphaTest=e}onBeforeRender(){}onBeforeCompile(){}customProgramCacheKey(){return this.onBeforeCompile.toString()}setValues(e){if(e!==void 0)for(const t in e){const i=e[t];if(i===void 0){qe(`Material: parameter '${t}' has value of undefined.`);continue}const r=this[t];if(r===void 0){qe(`Material: '${t}' is not a property of THREE.${this.type}.`);continue}r&&r.isColor?r.set(i):r&&r.isVector2&&i&&i.isVector2||r&&r.isEuler&&i&&i.isEuler||r&&r.isVector3&&i&&i.isVector3?r.copy(i):this[t]=i}}toJSON(e){const t=e===void 0||typeof e=="string";t&&(e={textures:{},images:{}});const i={metadata:{version:4.7,type:"Material",generator:"Material.toJSON"}};i.uuid=this.uuid,i.type=this.type,i.blending=this.blending,i.side=this.side,i.shadowSide=this.shadowSide,i.vertexColors=this.vertexColors,i.opacity=this.opacity,i.transparent=this.transparent,i.blendSrc=this.blendSrc,i.blendDst=this.blendDst,i.blendEquation=this.blendEquation,i.blendSrcAlpha=this.blendSrcAlpha,i.blendDstAlpha=this.blendDstAlpha,i.blendEquationAlpha=this.blendEquationAlpha,i.blendColor=this.blendColor.getHex(),i.blendAlpha=this.blendAlpha,i.depthFunc=this.depthFunc,i.depthTest=this.depthTest,i.depthWrite=this.depthWrite,i.colorWrite=this.colorWrite,i.clipIntersection=this.clipIntersection,i.clipShadows=this.clipShadows,i.stencilWriteMask=this.stencilWriteMask,i.stencilFunc=this.stencilFunc,i.stencilRef=this.stencilRef,i.stencilFuncMask=this.stencilFuncMask,i.stencilFail=this.stencilFail,i.stencilZFail=this.stencilZFail,i.stencilZPass=this.stencilZPass,i.stencilWrite=this.stencilWrite,i.polygonOffset=this.polygonOffset,i.polygonOffsetFactor=this.polygonOffsetFactor,i.polygonOffsetUnits=this.polygonOffsetUnits,i.dithering=this.dithering,i.alphaTest=this.alphaTest,i.alphaHash=this.alphaHash,i.alphaToCoverage=this.alphaToCoverage,i.premultipliedAlpha=this.premultipliedAlpha,i.forceSinglePass=this.forceSinglePass,i.allowOverride=this.allowOverride,i.visible=this.visible,i.toneMapped=this.toneMapped,i.name=this.name,this.color&&this.color.isColor&&(i.color=this.color.getHex()),this.roughness!==void 0&&(i.roughness=this.roughness),this.metalness!==void 0&&(i.metalness=this.metalness),this.sheen!==void 0&&(i.sheen=this.sheen),this.sheenColor&&this.sheenColor.isColor&&(i.sheenColor=this.sheenColor.getHex()),this.sheenRoughness!==void 0&&(i.sheenRoughness=this.sheenRoughness),this.emissive&&this.emissive.isColor&&(i.emissive=this.emissive.getHex()),this.emissiveIntensity!==void 0&&(i.emissiveIntensity=this.emissiveIntensity),this.specular&&this.specular.isColor&&(i.specular=this.specular.getHex()),this.specularIntensity!==void 0&&(i.specularIntensity=this.specularIntensity),this.specularColor&&this.specularColor.isColor&&(i.specularColor=this.specularColor.getHex()),this.shininess!==void 0&&(i.shininess=this.shininess),this.clearcoat!==void 0&&(i.clearcoat=this.clearcoat),this.clearcoatRoughness!==void 0&&(i.clearcoatRoughness=this.clearcoatRoughness),this.diffuseRoughness!==void 0&&(i.diffuseRoughness=this.diffuseRoughness),this.diffuseRoughnessMap&&this.diffuseRoughnessMap.isTexture&&(i.diffuseRoughnessMap=this.diffuseRoughnessMap.toJSON(e).uuid),this.clearcoatMap&&this.clearcoatMap.isTexture&&(i.clearcoatMap=this.clearcoatMap.toJSON(e).uuid),this.clearcoatRoughnessMap&&this.clearcoatRoughnessMap.isTexture&&(i.clearcoatRoughnessMap=this.clearcoatRoughnessMap.toJSON(e).uuid),this.clearcoatNormalMap&&this.clearcoatNormalMap.isTexture&&(i.clearcoatNormalMap=this.clearcoatNormalMap.toJSON(e).uuid,i.clearcoatNormalScale=this.clearcoatNormalScale.toArray()),this.sheenColorMap&&this.sheenColorMap.isTexture&&(i.sheenColorMap=this.sheenColorMap.toJSON(e).uuid),this.sheenRoughnessMap&&this.sheenRoughnessMap.isTexture&&(i.sheenRoughnessMap=this.sheenRoughnessMap.toJSON(e).uuid),this.dispersion!==void 0&&(i.dispersion=this.dispersion),this.retroreflectivity!==void 0&&(i.retroreflectivity=this.retroreflectivity),this.iridescence!==void 0&&(i.iridescence=this.iridescence),this.iridescenceIOR!==void 0&&(i.iridescenceIOR=this.iridescenceIOR),this.iridescenceThicknessMinimum!==void 0&&(i.iridescenceThicknessMinimum=this.iridescenceThicknessMinimum),this.iridescenceThicknessMaximum!==void 0&&(i.iridescenceThicknessMaximum=this.iridescenceThicknessMaximum),this.iridescenceMap&&this.iridescenceMap.isTexture&&(i.iridescenceMap=this.iridescenceMap.toJSON(e).uuid),this.iridescenceThicknessMap&&this.iridescenceThicknessMap.isTexture&&(i.iridescenceThicknessMap=this.iridescenceThicknessMap.toJSON(e).uuid),this.anisotropy!==void 0&&(i.anisotropy=this.anisotropy),this.anisotropyRotation!==void 0&&(i.anisotropyRotation=this.anisotropyRotation),this.anisotropyMap&&this.anisotropyMap.isTexture&&(i.anisotropyMap=this.anisotropyMap.toJSON(e).uuid),this.map&&this.map.isTexture&&(i.map=this.map.toJSON(e).uuid),this.matcap&&this.matcap.isTexture&&(i.matcap=this.matcap.toJSON(e).uuid),this.alphaMap&&this.alphaMap.isTexture&&(i.alphaMap=this.alphaMap.toJSON(e).uuid),this.lightMap&&this.lightMap.isTexture&&(i.lightMap=this.lightMap.toJSON(e).uuid,i.lightMapIntensity=this.lightMapIntensity),this.aoMap&&this.aoMap.isTexture&&(i.aoMap=this.aoMap.toJSON(e).uuid,i.aoMapIntensity=this.aoMapIntensity),this.bumpMap&&this.bumpMap.isTexture&&(i.bumpMap=this.bumpMap.toJSON(e).uuid,i.bumpScale=this.bumpScale),this.normalMap&&this.normalMap.isTexture&&(i.normalMap=this.normalMap.toJSON(e).uuid,i.normalMapType=this.normalMapType,i.normalScale=this.normalScale.toArray()),this.displacementMap&&this.displacementMap.isTexture&&(i.displacementMap=this.displacementMap.toJSON(e).uuid,i.displacementScale=this.displacementScale,i.displacementBias=this.displacementBias),this.roughnessMap&&this.roughnessMap.isTexture&&(i.roughnessMap=this.roughnessMap.toJSON(e).uuid),this.metalnessMap&&this.metalnessMap.isTexture&&(i.metalnessMap=this.metalnessMap.toJSON(e).uuid),this.emissiveMap&&this.emissiveMap.isTexture&&(i.emissiveMap=this.emissiveMap.toJSON(e).uuid),this.specularMap&&this.specularMap.isTexture&&(i.specularMap=this.specularMap.toJSON(e).uuid),this.specularIntensityMap&&this.specularIntensityMap.isTexture&&(i.specularIntensityMap=this.specularIntensityMap.toJSON(e).uuid),this.specularColorMap&&this.specularColorMap.isTexture&&(i.specularColorMap=this.specularColorMap.toJSON(e).uuid),this.envMap&&this.envMap.isTexture&&(i.envMap=this.envMap.toJSON(e).uuid,this.combine!==void 0&&(i.combine=this.combine)),this.envMapRotation!==void 0&&(i.envMapRotation=this.envMapRotation.toArray()),this.envMapIntensity!==void 0&&(i.envMapIntensity=this.envMapIntensity),this.reflectivity!==void 0&&(i.reflectivity=this.reflectivity),this.refractionRatio!==void 0&&(i.refractionRatio=this.refractionRatio),this.gradientMap&&this.gradientMap.isTexture&&(i.gradientMap=this.gradientMap.toJSON(e).uuid),this.transmission!==void 0&&(i.transmission=this.transmission),this.transmissionMap&&this.transmissionMap.isTexture&&(i.transmissionMap=this.transmissionMap.toJSON(e).uuid),this.thickness!==void 0&&(i.thickness=this.thickness),this.thicknessMap&&this.thicknessMap.isTexture&&(i.thicknessMap=this.thicknessMap.toJSON(e).uuid),this.attenuationDistance!==void 0&&(i.attenuationDistance=this.attenuationDistance),this.attenuationColor!==void 0&&(i.attenuationColor=this.attenuationColor.getHex()),this.size!==void 0&&(i.size=this.size),this.sizeAttenuation!==void 0&&(i.sizeAttenuation=this.sizeAttenuation),Array.isArray(this.clippingPlanes)&&this.clippingPlanes.length>0&&(i.clippingPlanes=this.clippingPlanes.map(s=>s.toJSON())),this.rotation!==void 0&&(i.rotation=this.rotation),this.depthPacking!==void 0&&(i.depthPacking=this.depthPacking),this.linewidth!==void 0&&(i.linewidth=this.linewidth),this.linecap!==void 0&&(i.linecap=this.linecap),this.linejoin!==void 0&&(i.linejoin=this.linejoin),this.dashSize!==void 0&&(i.dashSize=this.dashSize),this.gapSize!==void 0&&(i.gapSize=this.gapSize),this.scale!==void 0&&(i.scale=this.scale),this.wireframe!==void 0&&(i.wireframe=this.wireframe),this.wireframeLinewidth!==void 0&&(i.wireframeLinewidth=this.wireframeLinewidth),this.wireframeLinecap!==void 0&&(i.wireframeLinecap=this.wireframeLinecap),this.wireframeLinejoin!==void 0&&(i.wireframeLinejoin=this.wireframeLinejoin),this.flatShading!==void 0&&(i.flatShading=this.flatShading),this.fog!==void 0&&(i.fog=this.fog),Object.keys(this.userData).length>0&&(i.userData=this.userData);function r(s){const a=[];for(const o in s){const u=s[o];delete u.metadata,a.push(u)}return a}if(t){const s=r(e.textures),a=r(e.images);s.length>0&&(i.textures=s),a.length>0&&(i.images=a)}return i}fromJSON(e,t){if(e.uuid!==void 0&&(this.uuid=e.uuid),e.name!==void 0&&(this.name=e.name),e.color!==void 0&&this.color!==void 0&&this.color.setHex(e.color),e.roughness!==void 0&&(this.roughness=e.roughness),e.metalness!==void 0&&(this.metalness=e.metalness),e.sheen!==void 0&&(this.sheen=e.sheen),e.sheenColor!==void 0&&(this.sheenColor=new Ye().setHex(e.sheenColor)),e.sheenRoughness!==void 0&&(this.sheenRoughness=e.sheenRoughness),e.emissive!==void 0&&this.emissive!==void 0&&this.emissive.setHex(e.emissive),e.specular!==void 0&&this.specular!==void 0&&this.specular.setHex(e.specular),e.specularIntensity!==void 0&&(this.specularIntensity=e.specularIntensity),e.specularColor!==void 0&&this.specularColor!==void 0&&this.specularColor.setHex(e.specularColor),e.shininess!==void 0&&(this.shininess=e.shininess),e.clearcoat!==void 0&&(this.clearcoat=e.clearcoat),e.clearcoatRoughness!==void 0&&(this.clearcoatRoughness=e.clearcoatRoughness),e.diffuseRoughness!==void 0&&(this.diffuseRoughness=e.diffuseRoughness),e.dispersion!==void 0&&(this.dispersion=e.dispersion),e.retroreflectivity!==void 0&&(this.retroreflectivity=e.retroreflectivity),e.iridescence!==void 0&&(this.iridescence=e.iridescence),e.iridescenceIOR!==void 0&&(this.iridescenceIOR=e.iridescenceIOR),e.iridescenceThicknessMinimum!==void 0&&(this.iridescenceThicknessMinimum=e.iridescenceThicknessMinimum),e.iridescenceThicknessMaximum!==void 0&&(this.iridescenceThicknessMaximum=e.iridescenceThicknessMaximum),e.iridescenceThicknessRange!==void 0&&(this.iridescenceThicknessMinimum=e.iridescenceThicknessRange[0],this.iridescenceThicknessMaximum=e.iridescenceThicknessRange[1]),e.transmission!==void 0&&(this.transmission=e.transmission),e.thickness!==void 0&&(this.thickness=e.thickness),e.attenuationDistance!==void 0&&(this.attenuationDistance=e.attenuationDistance),e.attenuationColor!==void 0&&this.attenuationColor!==void 0&&this.attenuationColor.setHex(e.attenuationColor),e.anisotropy!==void 0&&(this.anisotropy=e.anisotropy),e.anisotropyRotation!==void 0&&(this.anisotropyRotation=e.anisotropyRotation),e.fog!==void 0&&(this.fog=e.fog),e.flatShading!==void 0&&(this.flatShading=e.flatShading),e.blending!==void 0&&(this.blending=e.blending),e.combine!==void 0&&(this.combine=e.combine),e.side!==void 0&&(this.side=e.side),e.shadowSide!==void 0&&(this.shadowSide=e.shadowSide),e.opacity!==void 0&&(this.opacity=e.opacity),e.transparent!==void 0&&(this.transparent=e.transparent),e.alphaTest!==void 0&&(this.alphaTest=e.alphaTest),e.alphaHash!==void 0&&(this.alphaHash=e.alphaHash),e.depthFunc!==void 0&&(this.depthFunc=e.depthFunc),e.depthTest!==void 0&&(this.depthTest=e.depthTest),e.depthWrite!==void 0&&(this.depthWrite=e.depthWrite),e.colorWrite!==void 0&&(this.colorWrite=e.colorWrite),e.clippingPlanes!==void 0&&(this.clippingPlanes=e.clippingPlanes.map(i=>new Gn().fromJSON(i))),e.clipIntersection!==void 0&&(this.clipIntersection=e.clipIntersection),e.clipShadows!==void 0&&(this.clipShadows=e.clipShadows),e.depthPacking!==void 0&&(this.depthPacking=e.depthPacking),e.blendSrc!==void 0&&(this.blendSrc=e.blendSrc),e.blendDst!==void 0&&(this.blendDst=e.blendDst),e.blendEquation!==void 0&&(this.blendEquation=e.blendEquation),e.blendSrcAlpha!==void 0&&(this.blendSrcAlpha=e.blendSrcAlpha),e.blendDstAlpha!==void 0&&(this.blendDstAlpha=e.blendDstAlpha),e.blendEquationAlpha!==void 0&&(this.blendEquationAlpha=e.blendEquationAlpha),e.blendColor!==void 0&&this.blendColor!==void 0&&this.blendColor.setHex(e.blendColor),e.blendAlpha!==void 0&&(this.blendAlpha=e.blendAlpha),e.stencilWriteMask!==void 0&&(this.stencilWriteMask=e.stencilWriteMask),e.stencilFunc!==void 0&&(this.stencilFunc=e.stencilFunc),e.stencilRef!==void 0&&(this.stencilRef=e.stencilRef),e.stencilFuncMask!==void 0&&(this.stencilFuncMask=e.stencilFuncMask),e.stencilFail!==void 0&&(this.stencilFail=e.stencilFail),e.stencilZFail!==void 0&&(this.stencilZFail=e.stencilZFail),e.stencilZPass!==void 0&&(this.stencilZPass=e.stencilZPass),e.stencilWrite!==void 0&&(this.stencilWrite=e.stencilWrite),e.wireframe!==void 0&&(this.wireframe=e.wireframe),e.wireframeLinewidth!==void 0&&(this.wireframeLinewidth=e.wireframeLinewidth),e.wireframeLinecap!==void 0&&(this.wireframeLinecap=e.wireframeLinecap),e.wireframeLinejoin!==void 0&&(this.wireframeLinejoin=e.wireframeLinejoin),e.rotation!==void 0&&(this.rotation=e.rotation),e.linewidth!==void 0&&(this.linewidth=e.linewidth),e.linecap!==void 0&&(this.linecap=e.linecap),e.linejoin!==void 0&&(this.linejoin=e.linejoin),e.dashSize!==void 0&&(this.dashSize=e.dashSize),e.gapSize!==void 0&&(this.gapSize=e.gapSize),e.scale!==void 0&&(this.scale=e.scale),e.polygonOffset!==void 0&&(this.polygonOffset=e.polygonOffset),e.polygonOffsetFactor!==void 0&&(this.polygonOffsetFactor=e.polygonOffsetFactor),e.polygonOffsetUnits!==void 0&&(this.polygonOffsetUnits=e.polygonOffsetUnits),e.dithering!==void 0&&(this.dithering=e.dithering),e.alphaToCoverage!==void 0&&(this.alphaToCoverage=e.alphaToCoverage),e.premultipliedAlpha!==void 0&&(this.premultipliedAlpha=e.premultipliedAlpha),e.forceSinglePass!==void 0&&(this.forceSinglePass=e.forceSinglePass),e.allowOverride!==void 0&&(this.allowOverride=e.allowOverride),e.visible!==void 0&&(this.visible=e.visible),e.toneMapped!==void 0&&(this.toneMapped=e.toneMapped),e.userData!==void 0&&(this.userData=e.userData),e.vertexColors!==void 0&&(typeof e.vertexColors=="number"?this.vertexColors=e.vertexColors>0:this.vertexColors=e.vertexColors),e.size!==void 0&&(this.size=e.size),e.sizeAttenuation!==void 0&&(this.sizeAttenuation=e.sizeAttenuation),e.map!==void 0&&(this.map=t[e.map]||null),e.matcap!==void 0&&(this.matcap=t[e.matcap]||null),e.alphaMap!==void 0&&(this.alphaMap=t[e.alphaMap]||null),e.bumpMap!==void 0&&(this.bumpMap=t[e.bumpMap]||null),e.bumpScale!==void 0&&(this.bumpScale=e.bumpScale),e.normalMap!==void 0&&(this.normalMap=t[e.normalMap]||null),e.normalMapType!==void 0&&(this.normalMapType=e.normalMapType),e.normalScale!==void 0){let i=e.normalScale;Array.isArray(i)===!1&&(i=[i,i]),this.normalScale=new ue().fromArray(i)}return e.displacementMap!==void 0&&(this.displacementMap=t[e.displacementMap]||null),e.displacementScale!==void 0&&(this.displacementScale=e.displacementScale),e.displacementBias!==void 0&&(this.displacementBias=e.displacementBias),e.roughnessMap!==void 0&&(this.roughnessMap=t[e.roughnessMap]||null),e.metalnessMap!==void 0&&(this.metalnessMap=t[e.metalnessMap]||null),e.emissiveMap!==void 0&&(this.emissiveMap=t[e.emissiveMap]||null),e.emissiveIntensity!==void 0&&(this.emissiveIntensity=e.emissiveIntensity),e.specularMap!==void 0&&(this.specularMap=t[e.specularMap]||null),e.specularIntensityMap!==void 0&&(this.specularIntensityMap=t[e.specularIntensityMap]||null),e.specularColorMap!==void 0&&(this.specularColorMap=t[e.specularColorMap]||null),e.envMap!==void 0&&(this.envMap=t[e.envMap]||null),e.envMapRotation!==void 0&&this.envMapRotation.fromArray(e.envMapRotation),e.envMapIntensity!==void 0&&(this.envMapIntensity=e.envMapIntensity),e.reflectivity!==void 0&&(this.reflectivity=e.reflectivity),e.refractionRatio!==void 0&&(this.refractionRatio=e.refractionRatio),e.lightMap!==void 0&&(this.lightMap=t[e.lightMap]||null),e.lightMapIntensity!==void 0&&(this.lightMapIntensity=e.lightMapIntensity),e.aoMap!==void 0&&(this.aoMap=t[e.aoMap]||null),e.aoMapIntensity!==void 0&&(this.aoMapIntensity=e.aoMapIntensity),e.gradientMap!==void 0&&(this.gradientMap=t[e.gradientMap]||null),e.clearcoatMap!==void 0&&(this.clearcoatMap=t[e.clearcoatMap]||null),e.clearcoatRoughnessMap!==void 0&&(this.clearcoatRoughnessMap=t[e.clearcoatRoughnessMap]||null),e.clearcoatNormalMap!==void 0&&(this.clearcoatNormalMap=t[e.clearcoatNormalMap]||null),e.clearcoatNormalScale!==void 0&&(this.clearcoatNormalScale=new ue().fromArray(e.clearcoatNormalScale)),e.diffuseRoughnessMap!==void 0&&(this.diffuseRoughnessMap=t[e.diffuseRoughnessMap]||null),e.iridescenceMap!==void 0&&(this.iridescenceMap=t[e.iridescenceMap]||null),e.iridescenceThicknessMap!==void 0&&(this.iridescenceThicknessMap=t[e.iridescenceThicknessMap]||null),e.transmissionMap!==void 0&&(this.transmissionMap=t[e.transmissionMap]||null),e.thicknessMap!==void 0&&(this.thicknessMap=t[e.thicknessMap]||null),e.anisotropyMap!==void 0&&(this.anisotropyMap=t[e.anisotropyMap]||null),e.sheenColorMap!==void 0&&(this.sheenColorMap=t[e.sheenColorMap]||null),e.sheenRoughnessMap!==void 0&&(this.sheenRoughnessMap=t[e.sheenRoughnessMap]||null),this}clone(){return new this.constructor().copy(this)}copy(e){this.name=e.name,this.blending=e.blending,this.side=e.side,this.vertexColors=e.vertexColors,this.opacity=e.opacity,this.transparent=e.transparent,this.blendSrc=e.blendSrc,this.blendDst=e.blendDst,this.blendEquation=e.blendEquation,this.blendSrcAlpha=e.blendSrcAlpha,this.blendDstAlpha=e.blendDstAlpha,this.blendEquationAlpha=e.blendEquationAlpha,this.blendColor.copy(e.blendColor),this.blendAlpha=e.blendAlpha,this.depthFunc=e.depthFunc,this.depthTest=e.depthTest,this.depthWrite=e.depthWrite,this.stencilWriteMask=e.stencilWriteMask,this.stencilFunc=e.stencilFunc,this.stencilRef=e.stencilRef,this.stencilFuncMask=e.stencilFuncMask,this.stencilFail=e.stencilFail,this.stencilZFail=e.stencilZFail,this.stencilZPass=e.stencilZPass,this.stencilWrite=e.stencilWrite;const t=e.clippingPlanes;let i=null;if(t!==null){const r=t.length;i=new Array(r);for(let s=0;s!==r;++s)i[s]=t[s].clone()}return this.clippingPlanes=i,this.clipIntersection=e.clipIntersection,this.clipShadows=e.clipShadows,this.shadowSide=e.shadowSide,this.colorWrite=e.colorWrite,this.precision=e.precision,this.polygonOffset=e.polygonOffset,this.polygonOffsetFactor=e.polygonOffsetFactor,this.polygonOffsetUnits=e.polygonOffsetUnits,this.dithering=e.dithering,this.alphaTest=e.alphaTest,this.alphaHash=e.alphaHash,this.alphaToCoverage=e.alphaToCoverage,this.premultipliedAlpha=e.premultipliedAlpha,this.forceSinglePass=e.forceSinglePass,this.allowOverride=e.allowOverride,this.visible=e.visible,this.toneMapped=e.toneMapped,this.userData=JSON.parse(JSON.stringify(e.userData)),this}dispose(){this.dispatchEvent({type:"dispose"})}set needsUpdate(e){e===!0&&this.version++}}class cl extends Nn{constructor(e){super(),this.isSpriteMaterial=!0,this.type="SpriteMaterial",this.color=new Ye(16777215),this.map=null,this.alphaMap=null,this.rotation=0,this.sizeAttenuation=!0,this.transparent=!0,this.fog=!0,this.setValues(e)}copy(e){return super.copy(e),this.color.copy(e.color),this.map=e.map,this.alphaMap=e.alphaMap,this.rotation=e.rotation,this.sizeAttenuation=e.sizeAttenuation,this.fog=e.fog,this}}let xi;const Wi=new z,vi=new z,Si=new z,Mi=new ue,Xi=new ue,ul=new mt,wr=new z,qi=new z,Rr=new z,io=new ue,Fs=new ue,ro=new ue;class Uc extends Rt{constructor(e=new cl){if(super(),this.isSprite=!0,this.type="Sprite",xi===void 0){xi=new Dt;const t=new Float32Array([-.5,-.5,0,0,0,.5,-.5,0,1,0,.5,.5,0,1,1,-.5,.5,0,0,1]),i=new Dc(t,5);xi.setIndex([0,1,2,0,2,3]),xi.setAttribute("position",new ss(i,3,0,!1)),xi.setAttribute("uv",new ss(i,2,3,!1))}this.geometry=xi,this.material=e,this.center=new ue(.5,.5),this.count=1}intersectsFrustum(e){return e.intersectsSprite(this)}raycast(e,t){e.camera===null&&pt('Sprite: "Raycaster.camera" needs to be set in order to raycast against sprites.'),vi.setFromMatrixScale(this.matrixWorld),ul.copy(e.camera.matrixWorld),this.modelViewMatrix.multiplyMatrices(e.camera.matrixWorldInverse,this.matrixWorld),Si.setFromMatrixPosition(this.modelViewMatrix),e.camera.isPerspectiveCamera&&this.material.sizeAttenuation===!1&&vi.multiplyScalar(-Si.z);const i=this.material.rotation;let r,s;i!==0&&(s=Math.cos(i),r=Math.sin(i));const a=this.center;Cr(wr.set(-.5,-.5,0),Si,a,vi,r,s),Cr(qi.set(.5,-.5,0),Si,a,vi,r,s),Cr(Rr.set(.5,.5,0),Si,a,vi,r,s),io.set(0,0),Fs.set(1,0),ro.set(1,1);let o=e.ray.intersectTriangle(wr,qi,Rr,!1,Wi);if(o===null&&(Cr(qi.set(-.5,.5,0),Si,a,vi,r,s),Fs.set(0,1),o=e.ray.intersectTriangle(wr,Rr,qi,!1,Wi),o===null))return;const u=e.ray.origin.distanceTo(Wi);u<e.near||u>e.far||t.push({distance:u,point:Wi.clone(),uv:on.getInterpolation(Wi,wr,qi,Rr,io,Fs,ro,new ue),face:null,object:this})}copy(e,t){return super.copy(e,t),e.center!==void 0&&this.center.copy(e.center),this.material=e.material,this}toJSON(e){const t=super.toJSON(e);return t.object.center=this.center.toArray(),t}}function Cr(n,e,t,i,r,s){Mi.subVectors(n,t).addScalar(.5).multiply(i),r!==void 0?(Xi.x=s*Mi.x-r*Mi.y,Xi.y=r*Mi.x+s*Mi.y):Xi.copy(Mi),n.copy(e),n.x+=Xi.x,n.y+=Xi.y,n.applyMatrix4(ul)}const wn=new z,Os=new z,Pr=new z,Dr=new z;class fl{constructor(e=new z,t=new z(0,0,-1)){this.origin=e,this.direction=t}set(e,t){return this.origin.copy(e),this.direction.copy(t),this}copy(e){return this.origin.copy(e.origin),this.direction.copy(e.direction),this}at(e,t){return t.copy(this.origin).addScaledVector(this.direction,e)}lookAt(e){return this.direction.copy(e).sub(this.origin).normalize(),this}recast(e){return this.origin.copy(this.at(e,wn)),this}closestPointToPoint(e,t){t.subVectors(e,this.origin);const i=t.dot(this.direction);return i<0?t.copy(this.origin):t.copy(this.origin).addScaledVector(this.direction,i)}distanceToPoint(e){return Math.sqrt(this.distanceSqToPoint(e))}distanceSqToPoint(e){const t=wn.subVectors(e,this.origin).dot(this.direction);return t<0?this.origin.distanceToSquared(e):(wn.copy(this.origin).addScaledVector(this.direction,t),wn.distanceToSquared(e))}distanceSqToSegment(e,t,i,r){Os.copy(e).add(t).multiplyScalar(.5),Pr.copy(t).sub(e).normalize(),Dr.copy(this.origin).sub(Os);const s=e.distanceTo(t)*.5,a=-this.direction.dot(Pr),o=Dr.dot(this.direction),u=-Dr.dot(Pr),l=Dr.lengthSq(),c=Math.abs(1-a*a);let h,f,d,p;if(c>0)if(h=a*u-o,f=a*o-u,p=s*c,h>=0)if(f>=-p)if(f<=p){const _=1/c;h*=_,f*=_,d=h*(h+a*f+2*o)+f*(a*h+f+2*u)+l}else f=s,h=Math.max(0,-(a*f+o)),d=-h*h+f*(f+2*u)+l;else f=-s,h=Math.max(0,-(a*f+o)),d=-h*h+f*(f+2*u)+l;else f<=-p?(h=Math.max(0,-(-a*s+o)),f=h>0?-s:Math.min(Math.max(-s,-u),s),d=-h*h+f*(f+2*u)+l):f<=p?(h=0,f=Math.min(Math.max(-s,-u),s),d=f*(f+2*u)+l):(h=Math.max(0,-(a*s+o)),f=h>0?s:Math.min(Math.max(-s,-u),s),d=-h*h+f*(f+2*u)+l);else f=a>0?-s:s,h=Math.max(0,-(a*f+o)),d=-h*h+f*(f+2*u)+l;return i&&i.copy(this.origin).addScaledVector(this.direction,h),r&&r.copy(Os).addScaledVector(Pr,f),d}intersectSphere(e,t){if(e.radius<0)return null;wn.subVectors(e.center,this.origin);const i=wn.dot(this.direction),r=wn.dot(wn)-i*i,s=e.radius*e.radius;if(r>s)return null;const a=Math.sqrt(s-r),o=i-a,u=i+a;return u<0?null:o<0?this.at(u,t):this.at(o,t)}intersectsSphere(e){return e.radius<0?!1:this.distanceSqToPoint(e.center)<=e.radius*e.radius}distanceToPlane(e){const t=e.normal.dot(this.direction);if(t===0)return e.distanceToPoint(this.origin)===0?0:null;const i=-(this.origin.dot(e.normal)+e.constant)/t;return i>=0?i:null}intersectPlane(e,t){const i=this.distanceToPlane(e);return i===null?null:this.at(i,t)}intersectsPlane(e){const t=e.distanceToPoint(this.origin);return t===0||e.normal.dot(this.direction)*t<0}intersectBox(e,t){let i,r,s,a,o,u;const l=1/this.direction.x,c=1/this.direction.y,h=1/this.direction.z,f=this.origin;return l>=0?(i=(e.min.x-f.x)*l,r=(e.max.x-f.x)*l):(i=(e.max.x-f.x)*l,r=(e.min.x-f.x)*l),c>=0?(s=(e.min.y-f.y)*c,a=(e.max.y-f.y)*c):(s=(e.max.y-f.y)*c,a=(e.min.y-f.y)*c),i>a||s>r||((s>i||isNaN(i))&&(i=s),(a<r||isNaN(r))&&(r=a),h>=0?(o=(e.min.z-f.z)*h,u=(e.max.z-f.z)*h):(o=(e.max.z-f.z)*h,u=(e.min.z-f.z)*h),i>u||o>r)||((o>i||i!==i)&&(i=o),(u<r||r!==r)&&(r=u),r<0)?null:this.at(i>=0?i:r,t)}intersectsBox(e){return this.intersectBox(e,wn)!==null}intersectTriangle(e,t,i,r,s){const a=this.origin,o=this.direction,u=o.x,l=o.y,c=o.z,h=e.x-a.x,f=e.y-a.y,d=e.z-a.z,p=t.x-a.x,_=t.y-a.y,m=t.z-a.z,g=i.x-a.x,x=i.y-a.y,M=i.z-a.z,S=Math.abs(u),E=Math.abs(l),A=Math.abs(c);let v,b,N,w,C,L,k,U,H,Q,P,Y;if(S>=E&&S>=A?(N=u,L=h,H=p,Y=g,u>=0?(v=l,b=c,w=f,C=d,k=_,U=m,Q=x,P=M):(v=c,b=l,w=d,C=f,k=m,U=_,Q=M,P=x)):E>=A?(N=l,L=f,H=_,Y=x,l>=0?(v=c,b=u,w=d,C=h,k=m,U=p,Q=M,P=g):(v=u,b=c,w=h,C=d,k=p,U=m,Q=g,P=M)):(N=c,L=d,H=m,Y=M,c>=0?(v=u,b=l,w=h,C=f,k=p,U=_,Q=g,P=x):(v=l,b=u,w=f,C=h,k=_,U=p,Q=x,P=g)),N===0)return null;const B=v/N,X=b/N,q=1/N,fe=w-B*L,ae=C-X*L,J=k-B*H,le=U-X*H,we=Q-B*Y,ye=P-X*Y,ce=we*le-ye*J,Ie=fe*ye-ae*we,rt=J*ae-le*fe;if(r){if(ce<0||Ie<0||rt<0)return null}else if((ce<0||Ie<0||rt<0)&&(ce>0||Ie>0||rt>0))return null;const Be=ce+Ie+rt;if(Be===0)return null;const He=q*(ce*L+Ie*H+rt*Y);return(Be>0?He<0:He>0)?null:this.at(He/Be,s)}applyMatrix4(e){return this.origin.applyMatrix4(e),this.direction.transformDirection(e),this}equals(e){return e.origin.equals(this.origin)&&e.direction.equals(this.direction)}clone(){return new this.constructor().copy(this)}}class xa extends Nn{constructor(e){super(),this.isMeshBasicMaterial=!0,this.type="MeshBasicMaterial",this.color=new Ye(16777215),this.map=null,this.lightMap=null,this.lightMapIntensity=1,this.aoMap=null,this.aoMapIntensity=1,this.specularMap=null,this.alphaMap=null,this.envMap=null,this.envMapRotation=new Pn,this.combine=0,this.reflectivity=1,this.refractionRatio=.98,this.wireframe=!1,this.wireframeLinewidth=1,this.wireframeLinecap="round",this.wireframeLinejoin="round",this.fog=!0,this.setValues(e)}copy(e){return super.copy(e),this.color.copy(e.color),this.map=e.map,this.lightMap=e.lightMap,this.lightMapIntensity=e.lightMapIntensity,this.aoMap=e.aoMap,this.aoMapIntensity=e.aoMapIntensity,this.specularMap=e.specularMap,this.alphaMap=e.alphaMap,this.envMap=e.envMap,this.envMapRotation.copy(e.envMapRotation),this.combine=e.combine,this.reflectivity=e.reflectivity,this.refractionRatio=e.refractionRatio,this.wireframe=e.wireframe,this.wireframeLinewidth=e.wireframeLinewidth,this.wireframeLinecap=e.wireframeLinecap,this.wireframeLinejoin=e.wireframeLinejoin,this.fog=e.fog,this}}const so=new mt,Zn=new fl,Lr=new Fi,ao=new z,Nr=new z,Ir=new z,Ur=new z,Bs=new z,Fr=new z,oo=new z,Or=new z;class ft extends Rt{constructor(e=new Dt,t=new xa){super(),this.isMesh=!0,this.type="Mesh",this.geometry=e,this.material=t,this.morphTargetDictionary=void 0,this.morphTargetInfluences=void 0,this.count=1,this.updateMorphTargets()}copy(e,t){return super.copy(e,t),e.morphTargetInfluences!==void 0?this.morphTargetInfluences=e.morphTargetInfluences.slice():this.morphTargetInfluences=void 0,e.morphTargetDictionary!==void 0?this.morphTargetDictionary=Object.assign({},e.morphTargetDictionary):this.morphTargetDictionary=void 0,this.material=Array.isArray(e.material)?e.material.slice():e.material,this.geometry=e.geometry,this}updateMorphTargets(){const t=this.geometry.morphAttributes,i=Object.keys(t);if(i.length>0){const r=t[i[0]];if(r!==void 0){this.morphTargetInfluences=[],this.morphTargetDictionary={};for(let s=0,a=r.length;s<a;s++){const o=r[s].name||String(s);this.morphTargetInfluences.push(0),this.morphTargetDictionary[o]=s}}}}getVertexPosition(e,t){const i=this.geometry,r=i.attributes.position,s=i.morphAttributes.position,a=i.morphTargetsRelative;t.fromBufferAttribute(r,e);const o=this.morphTargetInfluences;if(s&&o){Fr.set(0,0,0);for(let u=0,l=s.length;u<l;u++){const c=o[u],h=s[u];c!==0&&(Bs.fromBufferAttribute(h,e),a?Fr.addScaledVector(Bs,c):Fr.addScaledVector(Bs.sub(t),c))}t.add(Fr)}return t}intersectsFrustum(e){return e.intersectsObject(this)}raycast(e,t){const i=this.geometry,r=this.material,s=this.matrixWorld;r!==void 0&&(i.boundingSphere===null&&i.computeBoundingSphere(),Lr.copy(i.boundingSphere),Lr.applyMatrix4(s),Zn.copy(e.ray).recast(e.near),!(Lr.containsPoint(Zn.origin)===!1&&(Zn.intersectSphere(Lr,ao)===null||Zn.origin.distanceToSquared(ao)>(e.far-e.near)**2))&&(so.copy(s).invert(),Zn.copy(e.ray).applyMatrix4(so),!(i.boundingBox!==null&&Zn.intersectsBox(i.boundingBox)===!1)&&this._computeIntersections(e,t,Zn)))}_computeIntersections(e,t,i){let r;const s=this.geometry,a=this.material,o=s.index,u=s.attributes.position,l=s.attributes.uv,c=s.attributes.uv1,h=s.attributes.normal,f=s.groups,d=s.drawRange;if(o!==null)if(Array.isArray(a))for(let p=0,_=f.length;p<_;p++){const m=f[p],g=a[m.materialIndex],x=Math.max(m.start,d.start),M=Math.min(o.count,Math.min(m.start+m.count,d.start+d.count));for(let S=x,E=M;S<E;S+=3){const A=o.getX(S),v=o.getX(S+1),b=o.getX(S+2);r=Br(this,g,e,i,l,c,h,A,v,b),r&&(r.faceIndex=Math.floor(S/3),r.face.materialIndex=m.materialIndex,t.push(r))}}else{const p=Math.max(0,d.start),_=Math.min(o.count,d.start+d.count);for(let m=p,g=_;m<g;m+=3){const x=o.getX(m),M=o.getX(m+1),S=o.getX(m+2);r=Br(this,a,e,i,l,c,h,x,M,S),r&&(r.faceIndex=Math.floor(m/3),t.push(r))}}else if(u!==void 0)if(Array.isArray(a))for(let p=0,_=f.length;p<_;p++){const m=f[p],g=a[m.materialIndex],x=Math.max(m.start,d.start),M=Math.min(u.count,Math.min(m.start+m.count,d.start+d.count));for(let S=x,E=M;S<E;S+=3){const A=S,v=S+1,b=S+2;r=Br(this,g,e,i,l,c,h,A,v,b),r&&(r.faceIndex=Math.floor(S/3),r.face.materialIndex=m.materialIndex,t.push(r))}}else{const p=Math.max(0,d.start),_=Math.min(u.count,d.start+d.count);for(let m=p,g=_;m<g;m+=3){const x=m,M=m+1,S=m+2;r=Br(this,a,e,i,l,c,h,x,M,S),r&&(r.faceIndex=Math.floor(m/3),t.push(r))}}}}function Fc(n,e,t,i,r,s,a,o){let u;if(e.side===1?u=i.intersectTriangle(a,s,r,!0,o):u=i.intersectTriangle(r,s,a,e.side===0,o),u===null)return null;Or.copy(o),Or.applyMatrix4(n.matrixWorld);const l=t.ray.origin.distanceTo(Or);return l<t.near||l>t.far?null:{distance:l,point:Or.clone(),object:n}}function Br(n,e,t,i,r,s,a,o,u,l){n.getVertexPosition(o,Nr),n.getVertexPosition(u,Ir),n.getVertexPosition(l,Ur);const c=Fc(n,e,t,i,Nr,Ir,Ur,oo);if(c){const h=new z;on.getBarycoord(oo,Nr,Ir,Ur,h),r&&(c.uv=on.getInterpolatedAttribute(r,o,u,l,h,new ue)),s&&(c.uv1=on.getInterpolatedAttribute(s,o,u,l,h,new ue)),a&&(c.normal=on.getInterpolatedAttribute(a,o,u,l,h,new z),c.normal.dot(i.direction)>0&&c.normal.multiplyScalar(-1));const f={a:o,b:u,c:l,normal:new z,materialIndex:0};on.getNormal(Nr,Ir,Ur,f.normal),c.face=f,c.barycoord=h}return c}class fs extends Ht{constructor(e=null,t=1,i=1,r,s,a,o,u,l=1003,c=1003,h,f){super(null,a,o,u,l,c,r,s,h,f),this.isDataTexture=!0,this.image={data:e,width:t,height:i},this.generateMipmaps=!1,this.flipY=!1,this.unpackAlignment=1}}class as extends Mt{constructor(e,t,i,r=1){super(e,t,i),this.isInstancedBufferAttribute=!0,this.meshPerAttribute=r}copy(e){return super.copy(e),this.meshPerAttribute=e.meshPerAttribute,this}toJSON(){const e=super.toJSON();return e.meshPerAttribute=this.meshPerAttribute,e.isInstancedBufferAttribute=!0,e}}const yi=new mt,lo=new mt,zr=[],co=new si,Oc=new mt,Yi=new ft,Zi=new Fi;class os extends ft{constructor(e,t,i){super(e,t),this.isInstancedMesh=!0,this.instanceMatrix=new as(new Float32Array(i*16),16),this.instanceColor=null,this.morphTexture=null,this.count=i,this.boundingBox=null,this.boundingSphere=null;for(let r=0;r<i;r++)this.setMatrixAt(r,Oc)}computeBoundingBox(){const e=this.geometry,t=this.count;this.boundingBox===null&&(this.boundingBox=new si),e.boundingBox===null&&e.computeBoundingBox(),this.boundingBox.makeEmpty();for(let i=0;i<t;i++)this.getMatrixAt(i,yi),co.copy(e.boundingBox).applyMatrix4(yi),this.boundingBox.union(co)}computeBoundingSphere(){const e=this.geometry,t=this.count;this.boundingSphere===null&&(this.boundingSphere=new Fi),e.boundingSphere===null&&e.computeBoundingSphere(),this.boundingSphere.makeEmpty();for(let i=0;i<t;i++)this.getMatrixAt(i,yi),Zi.copy(e.boundingSphere).applyMatrix4(yi),this.boundingSphere.union(Zi)}copy(e,t){return super.copy(e,t),this.instanceMatrix.copy(e.instanceMatrix),this.morphTexture=e.morphTexture!==null?e.morphTexture.clone():null,this.instanceColor=e.instanceColor!==null?e.instanceColor.clone():null,this.count=e.count,this.boundingBox=e.boundingBox!==null?e.boundingBox.clone():null,this.boundingSphere=e.boundingSphere!==null?e.boundingSphere.clone():null,this}getColorAt(e,t){return this.instanceColor===null?t.setRGB(1,1,1):t.fromArray(this.instanceColor.array,e*3)}getMatrixAt(e,t){return t.fromArray(this.instanceMatrix.array,e*16)}getMorphAt(e,t){const i=t.morphTargetInfluences,r=this.morphTexture.source.data.data,s=i.length+1,a=e*s+1;for(let o=0;o<i.length;o++)i[o]=r[a+o]}raycast(e,t){const i=this.matrixWorld,r=this.count;if(Yi.geometry=this.geometry,Yi.material=this.material,Yi.material!==void 0&&(this.boundingSphere===null&&this.computeBoundingSphere(),Zi.copy(this.boundingSphere),Zi.applyMatrix4(i),e.ray.intersectsSphere(Zi)!==!1))for(let s=0;s<r;s++){this.getMatrixAt(s,yi),lo.multiplyMatrices(i,yi),Yi.matrixWorld=lo,Yi.raycast(e,zr);for(let a=0,o=zr.length;a<o;a++){const u=zr[a];u.instanceId=s,u.object=this,t.push(u)}zr.length=0}}setColorAt(e,t){return this.instanceColor===null&&(this.instanceColor=new as(new Float32Array(this.instanceMatrix.count*3).fill(1),3)),t.toArray(this.instanceColor.array,e*3),this}setMatrixAt(e,t){return t.toArray(this.instanceMatrix.array,e*16),this}setMorphAt(e,t){const i=t.morphTargetInfluences,r=i.length+1;this.morphTexture===null&&(this.morphTexture=new fs(new Float32Array(r*this.count),r,this.count,1028,1015));const s=this.morphTexture.source.data.data;let a=0;for(let l=0;l<i.length;l++)a+=i[l];const o=this.geometry.morphTargetsRelative?1:1-a,u=r*e;return s[u]=o,s.set(i,u+1),this}updateMorphTargets(){}dispose(){super.dispose(),this.instanceMatrix.dispose(),this.instanceColor!==null&&this.instanceColor.dispose(),this.morphTexture!==null&&(this.morphTexture.dispose(),this.morphTexture=null)}}const Kn=new Fi,Bc=new ue(.5,.5),Gr=new z;class cr{constructor(e=new Gn,t=new Gn,i=new Gn,r=new Gn,s=new Gn,a=new Gn){this.planes=[e,t,i,r,s,a]}set(e,t,i,r,s,a){const o=this.planes;return o[0].copy(e),o[1].copy(t),o[2].copy(i),o[3].copy(r),o[4].copy(s),o[5].copy(a),this}copy(e){const t=this.planes;for(let i=0;i<6;i++)t[i].copy(e.planes[i]);return this}setFromProjectionMatrix(e,t=2e3,i=!1){const r=this.planes,s=e.elements,a=s[0],o=s[1],u=s[2],l=s[3],c=s[4],h=s[5],f=s[6],d=s[7],p=s[8],_=s[9],m=s[10],g=s[11],x=s[12],M=s[13],S=s[14],E=s[15];if(r[0].setComponents(l-a,d-c,g-p,E-x).normalize(),r[1].setComponents(l+a,d+c,g+p,E+x).normalize(),r[2].setComponents(l+o,d+h,g+_,E+M).normalize(),r[3].setComponents(l-o,d-h,g-_,E-M).normalize(),i)r[4].setComponents(u,f,m,S).normalize(),r[5].setComponents(l-u,d-f,g-m,E-S).normalize();else if(r[4].setComponents(l-u,d-f,g-m,E-S).normalize(),t===2e3)r[5].setComponents(l+u,d+f,g+m,E+S).normalize();else if(t===2001)r[5].setComponents(u,f,m,S).normalize();else throw new Error("THREE.Frustum.setFromProjectionMatrix(): Invalid coordinate system: "+t);return this}intersectsObject(e){if(e.boundingSphere!==void 0)e.boundingSphere===null&&e.computeBoundingSphere(),Kn.copy(e.boundingSphere).applyMatrix4(e.matrixWorld);else{const t=e.geometry;t.boundingSphere===null&&t.computeBoundingSphere(),Kn.copy(t.boundingSphere).applyMatrix4(e.matrixWorld)}return this.intersectsSphere(Kn)}intersectsSprite(e){Kn.center.set(0,0,0);const t=Bc.distanceTo(e.center);return Kn.radius=.7071067811865476+t,Kn.applyMatrix4(e.matrixWorld),this.intersectsSphere(Kn)}intersectsSphere(e){const t=this.planes,i=e.center,r=-e.radius;for(let s=0;s<6;s++)if(t[s].distanceToPoint(i)<r)return!1;return!0}intersectsBox(e){const t=this.planes;for(let i=0;i<6;i++){const r=t[i];if(Gr.x=r.normal.x>0?e.max.x:e.min.x,Gr.y=r.normal.y>0?e.max.y:e.min.y,Gr.z=r.normal.z>0?e.max.z:e.min.z,r.distanceToPoint(Gr)<0)return!1}return!0}containsPoint(e){const t=this.planes;for(let i=0;i<6;i++)if(t[i].distanceToPoint(e)<0)return!1;return!0}clone(){return new this.constructor().copy(this)}}const uo=new mt;class va{constructor(){this.coordinateSystem=2e3,this._frustums=[],this._count=0}setFromArrayCamera(e){const t=e.cameras,i=this._frustums;for(let r=0;r<t.length;r++){const s=t[r];uo.multiplyMatrices(s.projectionMatrix,s.matrixWorldInverse),i[r]===void 0&&(i[r]=new cr),i[r].setFromProjectionMatrix(uo,s.coordinateSystem,s.reversedDepth)}return this._count=t.length,this}getFrustum(e){return this._frustums[e]}intersectsObject(e){const t=this._frustums;for(let i=0;i<this._count;i++)if(t[i].intersectsObject(e))return!0;return!1}intersectsSprite(e){const t=this._frustums;for(let i=0;i<this._count;i++)if(t[i].intersectsSprite(e))return!0;return!1}intersectsSphere(e){const t=this._frustums;for(let i=0;i<this._count;i++)if(t[i].intersectsSphere(e))return!0;return!1}intersectsBox(e){const t=this._frustums;for(let i=0;i<this._count;i++)if(t[i].intersectsBox(e))return!0;return!1}containsPoint(e){const t=this._frustums;for(let i=0;i<this._count;i++)if(t[i].containsPoint(e))return!0;return!1}copy(e){this.coordinateSystem=e.coordinateSystem;const t=this._frustums,i=e._frustums;for(let r=0;r<e._count;r++)t[r]===void 0&&(t[r]=new cr),t[r].copy(i[r]);return this._count=e._count,this}clone(){return new va().copy(this)}}class zc extends Nn{constructor(e){super(),this.isPointsMaterial=!0,this.type="PointsMaterial",this.color=new Ye(16777215),this.map=null,this.alphaMap=null,this.size=1,this.sizeAttenuation=!0,this.fog=!0,this.setValues(e)}copy(e){return super.copy(e),this.color.copy(e.color),this.map=e.map,this.alphaMap=e.alphaMap,this.size=e.size,this.sizeAttenuation=e.sizeAttenuation,this.fog=e.fog,this}}const fo=new mt,na=new fl,kr=new Fi,Hr=new z;class Gc extends Rt{constructor(e=new Dt,t=new zc){super(),this.isPoints=!0,this.type="Points",this.geometry=e,this.material=t,this.morphTargetDictionary=void 0,this.morphTargetInfluences=void 0,this.updateMorphTargets()}copy(e,t){return super.copy(e,t),e.morphTargetInfluences!==void 0?this.morphTargetInfluences=e.morphTargetInfluences.slice():this.morphTargetInfluences=void 0,e.morphTargetDictionary!==void 0?this.morphTargetDictionary=Object.assign({},e.morphTargetDictionary):this.morphTargetDictionary=void 0,this.material=Array.isArray(e.material)?e.material.slice():e.material,this.geometry=e.geometry,this}intersectsFrustum(e){return e.intersectsObject(this)}raycast(e,t){const i=this.geometry,r=this.matrixWorld,s=e.params.Points.threshold,a=i.drawRange;if(i.boundingSphere===null&&i.computeBoundingSphere(),kr.copy(i.boundingSphere),kr.applyMatrix4(r),kr.radius+=s,e.ray.intersectsSphere(kr)===!1)return;fo.copy(r).invert(),na.copy(e.ray).applyMatrix4(fo);const o=s/((this.scale.x+this.scale.y+this.scale.z)/3),u=o*o,l=i.index,h=i.attributes.position;if(l!==null){const f=Math.max(0,a.start),d=Math.min(l.count,a.start+a.count);for(let p=f,_=d;p<_;p++){const m=l.getX(p);Hr.fromBufferAttribute(h,m),ho(Hr,m,u,r,e,t,this)}}else{const f=Math.max(0,a.start),d=Math.min(h.count,a.start+a.count);for(let p=f,_=d;p<_;p++)Hr.fromBufferAttribute(h,p),ho(Hr,p,u,r,e,t,this)}}updateMorphTargets(){const t=this.geometry.morphAttributes,i=Object.keys(t);if(i.length>0){const r=t[i[0]];if(r!==void 0){this.morphTargetInfluences=[],this.morphTargetDictionary={};for(let s=0,a=r.length;s<a;s++){const o=r[s].name||String(s);this.morphTargetInfluences.push(0),this.morphTargetDictionary[o]=s}}}}}function ho(n,e,t,i,r,s,a){const o=na.distanceSqToPoint(n);if(o<t){const u=new z;na.closestPointToPoint(n,u),u.applyMatrix4(i);const l=r.ray.origin.distanceTo(u);if(l<r.near||l>r.far)return;s.push({distance:l,distanceToRay:Math.sqrt(o),point:u,index:e,face:null,faceIndex:null,barycoord:null,object:a})}}class hl extends Ht{constructor(e=[],t=301,i,r,s,a,o,u,l,c){super(e,t,i,r,s,a,o,u,l,c),this.isCubeTexture=!0,this.flipY=!1}get images(){return this.image}set images(e){this.image=e}}class kc extends Ht{constructor(e,t,i,r,s,a,o,u,l){super(e,t,i,r,s,a,o,u,l),this.isCanvasTexture=!0,this.needsUpdate=!0}}class ei extends Ht{constructor(e,t,i=1014,r,s,a,o=1003,u=1003,l,c=1026,h=1){if(c!==1026&&c!==1027)throw new Error("THREE.DepthTexture: format must be either THREE.DepthFormat or THREE.DepthStencilFormat");const f={width:e,height:t,depth:h};super(f,r,s,a,o,u,c,i,l),this.isDepthTexture=!0,this.flipY=!1,this.generateMipmaps=!1,this.compareFunction=null}copy(e){return super.copy(e),this.source=new ga(Object.assign({},e.image)),this.compareFunction=e.compareFunction,this}toJSON(e){const t=super.toJSON(e);return t.compareFunction=this.compareFunction,t}}class dl extends ei{constructor(e,t=1014,i=301,r,s,a=1003,o=1003,u,l=1026){const c={width:e,height:e,depth:1},h=[c,c,c,c,c,c];super(e,e,t,i,r,s,a,o,u,l),this.image=h,this.isCubeDepthTexture=!0,this.isCubeTexture=!0}get images(){return this.image}set images(e){this.image=e}}class pl extends Ht{constructor(e=null){super(),this.sourceTexture=e,this.isExternalTexture=!0}copy(e){return super.copy(e),this.sourceTexture=e.sourceTexture,this}}class ht extends Dt{constructor(e=1,t=1,i=1,r=1,s=1,a=1){super(),this.type="BoxGeometry",this.parameters={width:e,height:t,depth:i,widthSegments:r,heightSegments:s,depthSegments:a};const o=this;r=Math.floor(r),s=Math.floor(s),a=Math.floor(a);const u=[],l=[],c=[],h=[];let f=0,d=0;p("z","y","x",-1,-1,i,t,e,a,s,0),p("z","y","x",1,-1,i,t,-e,a,s,1),p("x","z","y",1,1,e,i,t,r,a,2),p("x","z","y",1,-1,e,i,-t,r,a,3),p("x","y","z",1,-1,e,t,i,r,s,4),p("x","y","z",-1,-1,e,t,-i,r,s,5),this.setIndex(u),this.setAttribute("position",new Ct(l,3)),this.setAttribute("normal",new Ct(c,3)),this.setAttribute("uv",new Ct(h,2));function p(_,m,g,x,M,S,E,A,v,b,N){const w=S/v,C=E/b,L=S/2,k=E/2,U=A/2,H=v+1,Q=b+1;let P=0,Y=0;const B=new z;for(let X=0;X<Q;X++){const q=X*C-k;for(let fe=0;fe<H;fe++){const ae=fe*w-L;B[_]=ae*x,B[m]=q*M,B[g]=U,l.push(B.x,B.y,B.z),B[_]=0,B[m]=0,B[g]=A>0?1:-1,c.push(B.x,B.y,B.z),h.push(fe/v),h.push(1-X/b),P+=1}}for(let X=0;X<b;X++)for(let q=0;q<v;q++){const fe=f+q+H*X,ae=f+q+H*(X+1),J=f+(q+1)+H*(X+1),le=f+(q+1)+H*X;u.push(fe,ae,le),u.push(ae,J,le),Y+=6}o.addGroup(d,Y,N),d+=Y,f+=P}}copy(e){return super.copy(e),this.parameters=Object.assign({},e.parameters),this}static fromJSON(e){return new ht(e.width,e.height,e.depth,e.widthSegments,e.heightSegments,e.depthSegments)}}class Dn extends Dt{constructor(e=1,t=1,i=1,r=32,s=1,a=!1,o=0,u=Math.PI*2){super(),this.type="CylinderGeometry",this.parameters={radiusTop:e,radiusBottom:t,height:i,radialSegments:r,heightSegments:s,openEnded:a,thetaStart:o,thetaLength:u};const l=this;r=Math.floor(r),s=Math.floor(s);const c=[],h=[],f=[],d=[];let p=0;const _=[],m=i/2;let g=0;x(),a===!1&&(e>0&&M(!0),t>0&&M(!1)),this.setIndex(c),this.setAttribute("position",new Ct(h,3)),this.setAttribute("normal",new Ct(f,3)),this.setAttribute("uv",new Ct(d,2));function x(){const S=new z,E=new z;let A=0;const v=(t-e)/i;for(let b=0;b<=s;b++){const N=[],w=b/s,C=w*(t-e)+e;for(let L=0;L<=r;L++){const k=L/r,U=k*u+o,H=Math.sin(U),Q=Math.cos(U);E.x=C*H,E.y=-w*i+m,E.z=C*Q,h.push(E.x,E.y,E.z),S.set(H,v,Q).normalize(),f.push(S.x,S.y,S.z),d.push(k,1-w),N.push(p++)}_.push(N)}for(let b=0;b<r;b++)for(let N=0;N<s;N++){const w=_[N][b],C=_[N+1][b],L=_[N+1][b+1],k=_[N][b+1];(e>0||N!==0)&&(c.push(w,C,k),A+=3),(t>0||N!==s-1)&&(c.push(C,L,k),A+=3)}l.addGroup(g,A,0),g+=A}function M(S){const E=p,A=new ue,v=new z;let b=0;const N=S===!0?e:t,w=S===!0?1:-1;for(let L=1;L<=r;L++)h.push(0,m*w,0),f.push(0,w,0),d.push(.5,.5),p++;const C=p;for(let L=0;L<=r;L++){const U=L/r*u+o,H=Math.cos(U),Q=Math.sin(U);v.x=N*Q,v.y=m*w,v.z=N*H,h.push(v.x,v.y,v.z),f.push(0,w,0),A.x=H*.5+.5,A.y=Q*.5*w+.5,d.push(A.x,A.y),p++}for(let L=0;L<r;L++){const k=E+L,U=C+L;S===!0?c.push(U,U+1,k):c.push(U+1,U,k),b+=3}l.addGroup(g,b,S===!0?1:2),g+=b}}copy(e){return super.copy(e),this.parameters=Object.assign({},e.parameters),this}static fromJSON(e){return new Dn(e.radiusTop,e.radiusBottom,e.height,e.radialSegments,e.heightSegments,e.openEnded,e.thetaStart,e.thetaLength)}}class Sn{constructor(){this.type="Curve",this.arcLengthDivisions=200,this.needsUpdate=!1,this.cacheArcLengths=null}getPoint(){qe("Curve: .getPoint() not implemented.")}getPointAt(e,t){const i=this.getUtoTmapping(e);return this.getPoint(i,t)}getPoints(e=5){const t=[];for(let i=0;i<=e;i++)t.push(this.getPoint(i/e));return t}getSpacedPoints(e=5){const t=[];for(let i=0;i<=e;i++)t.push(this.getPointAt(i/e));return t}getLength(){const e=this.getLengths();return e[e.length-1]}getLengths(e=this.arcLengthDivisions){if(this.cacheArcLengths&&this.cacheArcLengths.length===e+1&&!this.needsUpdate)return this.cacheArcLengths;this.needsUpdate=!1;const t=[];let i,r=this.getPoint(0),s=0;t.push(0);for(let a=1;a<=e;a++)i=this.getPoint(a/e),s+=i.distanceTo(r),t.push(s),r=i;return this.cacheArcLengths=t,t}updateArcLengths(){this.needsUpdate=!0,this.getLengths()}getUtoTmapping(e,t=null){const i=this.getLengths();let r=0;const s=i.length;let a;t?a=t:a=e*i[s-1];let o=0,u=s-1,l;for(;o<=u;)if(r=Math.floor(o+(u-o)/2),l=i[r]-a,l<0)o=r+1;else if(l>0)u=r-1;else{u=r;break}if(r=u,i[r]===a)return r/(s-1);const c=i[r],f=i[r+1]-c,d=(a-c)/f;return(r+d)/(s-1)}getTangent(e,t){let r=e-1e-4,s=e+1e-4;r<0&&(r=0),s>1&&(s=1);const a=this.getPoint(r),o=this.getPoint(s),u=t||(a.isVector2?new ue:new z);return u.copy(o).sub(a).normalize(),u}getTangentAt(e,t){const i=this.getUtoTmapping(e);return this.getTangent(i,t)}computeFrenetFrames(e,t=!1){const i=new z,r=[],s=[],a=[],o=new z,u=new mt;for(let d=0;d<=e;d++){const p=d/e;r[d]=this.getTangentAt(p,new z)}s[0]=new z,a[0]=new z;let l=Number.MAX_VALUE;const c=Math.abs(r[0].x),h=Math.abs(r[0].y),f=Math.abs(r[0].z);c<=l&&(l=c,i.set(1,0,0)),h<=l&&(l=h,i.set(0,1,0)),f<=l&&i.set(0,0,1),o.crossVectors(r[0],i).normalize(),s[0].crossVectors(r[0],o),a[0].crossVectors(r[0],s[0]);for(let d=1;d<=e;d++){if(s[d]=s[d-1].clone(),a[d]=a[d-1].clone(),o.crossVectors(r[d-1],r[d]),o.length()>Number.EPSILON){o.normalize();const p=Math.acos(at(r[d-1].dot(r[d]),-1,1));s[d].applyMatrix4(u.makeRotationAxis(o,p))}a[d].crossVectors(r[d],s[d])}if(t===!0){let d=Math.acos(at(s[0].dot(s[e]),-1,1));d/=e,r[0].dot(o.crossVectors(s[0],s[e]))>0&&(d=-d);for(let p=1;p<=e;p++)s[p].applyMatrix4(u.makeRotationAxis(r[p],d*p)),a[p].crossVectors(r[p],s[p])}return{tangents:r,normals:s,binormals:a}}clone(){return new this.constructor().copy(this)}copy(e){return this.arcLengthDivisions=e.arcLengthDivisions,this.cacheArcLengths=null,this}toJSON(){const e={metadata:{version:4.7,type:"Curve",generator:"Curve.toJSON"}};return e.arcLengthDivisions=this.arcLengthDivisions,e.type=this.type,e}fromJSON(e){return this.arcLengthDivisions=e.arcLengthDivisions,this.cacheArcLengths=null,this}}class Sa extends Sn{constructor(e=0,t=0,i=1,r=1,s=0,a=Math.PI*2,o=!1,u=0){super(),this.isEllipseCurve=!0,this.type="EllipseCurve",this.aX=e,this.aY=t,this.xRadius=i,this.yRadius=r,this.aStartAngle=s,this.aEndAngle=a,this.aClockwise=o,this.aRotation=u}getPoint(e,t=new ue){const i=t,r=Math.PI*2;let s=this.aEndAngle-this.aStartAngle;const a=Math.abs(s)<Number.EPSILON;for(;s<0;)s+=r;for(;s>r;)s-=r;s<Number.EPSILON&&(a?s=0:s=r),this.aClockwise===!0&&!a&&(s===r?s=-r:s=s-r);const o=this.aStartAngle+e*s;let u=this.aX+this.xRadius*Math.cos(o),l=this.aY+this.yRadius*Math.sin(o);if(this.aRotation!==0){const c=Math.cos(this.aRotation),h=Math.sin(this.aRotation),f=u-this.aX,d=l-this.aY;u=f*c-d*h+this.aX,l=f*h+d*c+this.aY}return i.set(u,l)}copy(e){return super.copy(e),this.aX=e.aX,this.aY=e.aY,this.xRadius=e.xRadius,this.yRadius=e.yRadius,this.aStartAngle=e.aStartAngle,this.aEndAngle=e.aEndAngle,this.aClockwise=e.aClockwise,this.aRotation=e.aRotation,this}toJSON(){const e=super.toJSON();return e.aX=this.aX,e.aY=this.aY,e.xRadius=this.xRadius,e.yRadius=this.yRadius,e.aStartAngle=this.aStartAngle,e.aEndAngle=this.aEndAngle,e.aClockwise=this.aClockwise,e.aRotation=this.aRotation,e}fromJSON(e){return super.fromJSON(e),this.aX=e.aX,this.aY=e.aY,this.xRadius=e.xRadius,this.yRadius=e.yRadius,this.aStartAngle=e.aStartAngle,this.aEndAngle=e.aEndAngle,this.aClockwise=e.aClockwise,this.aRotation=e.aRotation,this}}class Hc extends Sa{constructor(e,t,i,r,s,a){super(e,t,i,i,r,s,a),this.isArcCurve=!0,this.type="ArcCurve"}}function Ma(){let n=0,e=0,t=0,i=0;function r(s,a,o,u){n=s,e=o,t=-3*s+3*a-2*o-u,i=2*s-2*a+o+u}return{initCatmullRom:function(s,a,o,u,l){r(a,o,l*(o-s),l*(u-a))},initNonuniformCatmullRom:function(s,a,o,u,l,c,h){let f=(a-s)/l-(o-s)/(l+c)+(o-a)/c,d=(o-a)/c-(u-a)/(c+h)+(u-o)/h;f*=c,d*=c,r(a,o,f,d)},calc:function(s){const a=s*s,o=a*s;return n+e*s+t*a+i*o}}}const po=new z,mo=new z,zs=new Ma,Gs=new Ma,ks=new Ma;class ml extends Sn{constructor(e=[],t=!1,i="centripetal",r=.5){super(),this.isCatmullRomCurve3=!0,this.type="CatmullRomCurve3",this.points=e,this.closed=t,this.curveType=i,this.tension=r}getPoint(e,t=new z){const i=t,r=this.points,s=r.length,a=(s-(this.closed?0:1))*e;let o=Math.floor(a),u=a-o;this.closed?o+=o>0?0:(Math.floor(Math.abs(o)/s)+1)*s:u===0&&o===s-1&&(o=s-2,u=1);let l,c;this.closed||o>0?l=r[(o-1)%s]:(mo.subVectors(r[0],r[1]).add(r[0]),l=mo);const h=r[o%s],f=r[(o+1)%s];if(this.closed||o+2<s?c=r[(o+2)%s]:(po.subVectors(r[s-1],r[s-2]).add(r[s-1]),c=po),this.curveType==="centripetal"||this.curveType==="chordal"){const d=this.curveType==="chordal"?.5:.25;let p=Math.pow(l.distanceToSquared(h),d),_=Math.pow(h.distanceToSquared(f),d),m=Math.pow(f.distanceToSquared(c),d);_<1e-4&&(_=1),p<1e-4&&(p=_),m<1e-4&&(m=_),zs.initNonuniformCatmullRom(l.x,h.x,f.x,c.x,p,_,m),Gs.initNonuniformCatmullRom(l.y,h.y,f.y,c.y,p,_,m),ks.initNonuniformCatmullRom(l.z,h.z,f.z,c.z,p,_,m)}else this.curveType==="catmullrom"&&(zs.initCatmullRom(l.x,h.x,f.x,c.x,this.tension),Gs.initCatmullRom(l.y,h.y,f.y,c.y,this.tension),ks.initCatmullRom(l.z,h.z,f.z,c.z,this.tension));return i.set(zs.calc(u),Gs.calc(u),ks.calc(u)),i}copy(e){super.copy(e),this.points=[];for(let t=0,i=e.points.length;t<i;t++){const r=e.points[t];this.points.push(r.clone())}return this.closed=e.closed,this.curveType=e.curveType,this.tension=e.tension,this}toJSON(){const e=super.toJSON();e.points=[];for(let t=0,i=this.points.length;t<i;t++){const r=this.points[t];e.points.push(r.toArray())}return e.closed=this.closed,e.curveType=this.curveType,e.tension=this.tension,e}fromJSON(e){super.fromJSON(e),this.points=[];for(let t=0,i=e.points.length;t<i;t++){const r=e.points[t];this.points.push(new z().fromArray(r))}return this.closed=e.closed,this.curveType=e.curveType,this.tension=e.tension,this}}function go(n,e,t,i,r){const s=(i-e)*.5,a=(r-t)*.5,o=n*n,u=n*o;return(2*t-2*i+s+a)*u+(-3*t+3*i-2*s-a)*o+s*n+t}function Vc(n,e){const t=1-n;return t*t*e}function Wc(n,e){return 2*(1-n)*n*e}function Xc(n,e){return n*n*e}function nr(n,e,t,i){return Vc(n,e)+Wc(n,t)+Xc(n,i)}function qc(n,e){const t=1-n;return t*t*t*e}function Yc(n,e){const t=1-n;return 3*t*t*n*e}function Zc(n,e){return 3*(1-n)*n*n*e}function Kc(n,e){return n*n*n*e}function ir(n,e,t,i,r){return qc(n,e)+Yc(n,t)+Zc(n,i)+Kc(n,r)}class gl extends Sn{constructor(e=new ue,t=new ue,i=new ue,r=new ue){super(),this.isCubicBezierCurve=!0,this.type="CubicBezierCurve",this.v0=e,this.v1=t,this.v2=i,this.v3=r}getPoint(e,t=new ue){const i=t,r=this.v0,s=this.v1,a=this.v2,o=this.v3;return i.set(ir(e,r.x,s.x,a.x,o.x),ir(e,r.y,s.y,a.y,o.y)),i}copy(e){return super.copy(e),this.v0.copy(e.v0),this.v1.copy(e.v1),this.v2.copy(e.v2),this.v3.copy(e.v3),this}toJSON(){const e=super.toJSON();return e.v0=this.v0.toArray(),e.v1=this.v1.toArray(),e.v2=this.v2.toArray(),e.v3=this.v3.toArray(),e}fromJSON(e){return super.fromJSON(e),this.v0.fromArray(e.v0),this.v1.fromArray(e.v1),this.v2.fromArray(e.v2),this.v3.fromArray(e.v3),this}}class Jc extends Sn{constructor(e=new z,t=new z,i=new z,r=new z){super(),this.isCubicBezierCurve3=!0,this.type="CubicBezierCurve3",this.v0=e,this.v1=t,this.v2=i,this.v3=r}getPoint(e,t=new z){const i=t,r=this.v0,s=this.v1,a=this.v2,o=this.v3;return i.set(ir(e,r.x,s.x,a.x,o.x),ir(e,r.y,s.y,a.y,o.y),ir(e,r.z,s.z,a.z,o.z)),i}copy(e){return super.copy(e),this.v0.copy(e.v0),this.v1.copy(e.v1),this.v2.copy(e.v2),this.v3.copy(e.v3),this}toJSON(){const e=super.toJSON();return e.v0=this.v0.toArray(),e.v1=this.v1.toArray(),e.v2=this.v2.toArray(),e.v3=this.v3.toArray(),e}fromJSON(e){return super.fromJSON(e),this.v0.fromArray(e.v0),this.v1.fromArray(e.v1),this.v2.fromArray(e.v2),this.v3.fromArray(e.v3),this}}class _l extends Sn{constructor(e=new ue,t=new ue){super(),this.isLineCurve=!0,this.type="LineCurve",this.v1=e,this.v2=t}getPoint(e,t=new ue){const i=t;return e===1?i.copy(this.v2):(i.copy(this.v2).sub(this.v1),i.multiplyScalar(e).add(this.v1)),i}getPointAt(e,t){return this.getPoint(e,t)}getTangent(e,t=new ue){return t.subVectors(this.v2,this.v1).normalize()}getTangentAt(e,t){return this.getTangent(e,t)}copy(e){return super.copy(e),this.v1.copy(e.v1),this.v2.copy(e.v2),this}toJSON(){const e=super.toJSON();return e.v1=this.v1.toArray(),e.v2=this.v2.toArray(),e}fromJSON(e){return super.fromJSON(e),this.v1.fromArray(e.v1),this.v2.fromArray(e.v2),this}}class $c extends Sn{constructor(e=new z,t=new z){super(),this.isLineCurve3=!0,this.type="LineCurve3",this.v1=e,this.v2=t}getPoint(e,t=new z){const i=t;return e===1?i.copy(this.v2):(i.copy(this.v2).sub(this.v1),i.multiplyScalar(e).add(this.v1)),i}getPointAt(e,t){return this.getPoint(e,t)}getTangent(e,t=new z){return t.subVectors(this.v2,this.v1).normalize()}getTangentAt(e,t){return this.getTangent(e,t)}copy(e){return super.copy(e),this.v1.copy(e.v1),this.v2.copy(e.v2),this}toJSON(){const e=super.toJSON();return e.v1=this.v1.toArray(),e.v2=this.v2.toArray(),e}fromJSON(e){return super.fromJSON(e),this.v1.fromArray(e.v1),this.v2.fromArray(e.v2),this}}class xl extends Sn{constructor(e=new ue,t=new ue,i=new ue){super(),this.isQuadraticBezierCurve=!0,this.type="QuadraticBezierCurve",this.v0=e,this.v1=t,this.v2=i}getPoint(e,t=new ue){const i=t,r=this.v0,s=this.v1,a=this.v2;return i.set(nr(e,r.x,s.x,a.x),nr(e,r.y,s.y,a.y)),i}copy(e){return super.copy(e),this.v0.copy(e.v0),this.v1.copy(e.v1),this.v2.copy(e.v2),this}toJSON(){const e=super.toJSON();return e.v0=this.v0.toArray(),e.v1=this.v1.toArray(),e.v2=this.v2.toArray(),e}fromJSON(e){return super.fromJSON(e),this.v0.fromArray(e.v0),this.v1.fromArray(e.v1),this.v2.fromArray(e.v2),this}}class Qc extends Sn{constructor(e=new z,t=new z,i=new z){super(),this.isQuadraticBezierCurve3=!0,this.type="QuadraticBezierCurve3",this.v0=e,this.v1=t,this.v2=i}getPoint(e,t=new z){const i=t,r=this.v0,s=this.v1,a=this.v2;return i.set(nr(e,r.x,s.x,a.x),nr(e,r.y,s.y,a.y),nr(e,r.z,s.z,a.z)),i}copy(e){return super.copy(e),this.v0.copy(e.v0),this.v1.copy(e.v1),this.v2.copy(e.v2),this}toJSON(){const e=super.toJSON();return e.v0=this.v0.toArray(),e.v1=this.v1.toArray(),e.v2=this.v2.toArray(),e}fromJSON(e){return super.fromJSON(e),this.v0.fromArray(e.v0),this.v1.fromArray(e.v1),this.v2.fromArray(e.v2),this}}class vl extends Sn{constructor(e=[]){super(),this.isSplineCurve=!0,this.type="SplineCurve",this.points=e}getPoint(e,t=new ue){const i=t,r=this.points,s=(r.length-1)*e,a=Math.floor(s),o=s-a,u=r[a===0?a:a-1],l=r[a],c=r[a>r.length-2?r.length-1:a+1],h=r[a>r.length-3?r.length-1:a+2];return i.set(go(o,u.x,l.x,c.x,h.x),go(o,u.y,l.y,c.y,h.y)),i}copy(e){super.copy(e),this.points=[];for(let t=0,i=e.points.length;t<i;t++){const r=e.points[t];this.points.push(r.clone())}return this}toJSON(){const e=super.toJSON();e.points=[];for(let t=0,i=this.points.length;t<i;t++){const r=this.points[t];e.points.push(r.toArray())}return e}fromJSON(e){super.fromJSON(e),this.points=[];for(let t=0,i=e.points.length;t<i;t++){const r=e.points[t];this.points.push(new ue().fromArray(r))}return this}}var ia=Object.freeze({__proto__:null,ArcCurve:Hc,CatmullRomCurve3:ml,CubicBezierCurve:gl,CubicBezierCurve3:Jc,EllipseCurve:Sa,LineCurve:_l,LineCurve3:$c,QuadraticBezierCurve:xl,QuadraticBezierCurve3:Qc,SplineCurve:vl});class jc extends Sn{constructor(){super(),this.type="CurvePath",this.curves=[],this.autoClose=!1,this.cacheLengths=null}add(e){this.curves.push(e)}closePath(){const e=this.curves[0].getPoint(0),t=this.curves[this.curves.length-1].getPoint(1);if(!e.equals(t)){const i=e.isVector2===!0?"LineCurve":"LineCurve3";this.curves.push(new ia[i](t,e))}return this}getPoint(e,t){const i=e*this.getLength(),r=this.getCurveLengths();let s=0;for(;s<r.length;){if(r[s]>=i){const a=r[s]-i,o=this.curves[s],u=o.getLength(),l=u===0?0:1-a/u;return o.getPointAt(l,t)}s++}return null}getLength(){const e=this.getCurveLengths();return e[e.length-1]}updateArcLengths(){this.needsUpdate=!0,this.cacheLengths=null,this.getCurveLengths()}getCurveLengths(){if(this.cacheLengths&&this.cacheLengths.length===this.curves.length)return this.cacheLengths;const e=[];let t=0;for(let i=0,r=this.curves.length;i<r;i++)t+=this.curves[i].getLength(),e.push(t);return this.cacheLengths=e,e}getSpacedPoints(e=40){const t=[];for(let i=0;i<=e;i++)t.push(this.getPoint(i/e));return this.autoClose&&t.push(t[0]),t}getPoints(e=12){const t=[];let i;for(let r=0,s=this.curves;r<s.length;r++){const a=s[r],o=a.isEllipseCurve?e*2:a.isLineCurve||a.isLineCurve3?1:a.isSplineCurve?e*a.points.length:e,u=a.getPoints(o);for(let l=0;l<u.length;l++){const c=u[l];i&&i.equals(c)||(t.push(c),i=c)}}return this.autoClose&&t.length>1&&!t[t.length-1].equals(t[0])&&t.push(t[0]),t}copy(e){super.copy(e),this.curves=[];for(let t=0,i=e.curves.length;t<i;t++){const r=e.curves[t];this.curves.push(r.clone())}return this.autoClose=e.autoClose,this.cacheLengths=null,this}toJSON(){const e=super.toJSON();e.autoClose=this.autoClose,e.curves=[];for(let t=0,i=this.curves.length;t<i;t++){const r=this.curves[t];e.curves.push(r.toJSON())}return e}fromJSON(e){super.fromJSON(e),this.autoClose=e.autoClose,this.curves=[];for(let t=0,i=e.curves.length;t<i;t++){const r=e.curves[t];this.curves.push(new ia[r.type]().fromJSON(r))}return this.cacheLengths=null,this}}class ra extends jc{constructor(e){super(),this.type="Path",this.currentPoint=new ue,e&&this.setFromPoints(e)}setFromPoints(e){this.moveTo(e[0].x,e[0].y);for(let t=1,i=e.length;t<i;t++)this.lineTo(e[t].x,e[t].y);return this}moveTo(e,t){return this.currentPoint.set(e,t),this}lineTo(e,t){const i=new _l(this.currentPoint.clone(),new ue(e,t));return this.curves.push(i),this.currentPoint.set(e,t),this}quadraticCurveTo(e,t,i,r){const s=new xl(this.currentPoint.clone(),new ue(e,t),new ue(i,r));return this.curves.push(s),this.currentPoint.set(i,r),this}bezierCurveTo(e,t,i,r,s,a){const o=new gl(this.currentPoint.clone(),new ue(e,t),new ue(i,r),new ue(s,a));return this.curves.push(o),this.currentPoint.set(s,a),this}splineThru(e){const t=[this.currentPoint.clone()].concat(e),i=new vl(t);return this.curves.push(i),this.currentPoint.copy(e[e.length-1]),this}arc(e,t,i,r,s,a){const o=this.currentPoint.x,u=this.currentPoint.y;return this.absarc(e+o,t+u,i,r,s,a),this}absarc(e,t,i,r,s,a){return this.absellipse(e,t,i,i,r,s,a),this}ellipse(e,t,i,r,s,a,o,u){const l=this.currentPoint.x,c=this.currentPoint.y;return this.absellipse(e+l,t+c,i,r,s,a,o,u),this}absellipse(e,t,i,r,s,a,o,u){const l=new Sa(e,t,i,r,s,a,o,u);if(this.curves.length>0){const h=l.getPoint(0);h.equals(this.currentPoint)||this.lineTo(h.x,h.y)}this.curves.push(l);const c=l.getPoint(1);return this.currentPoint.copy(c),this}copy(e){return super.copy(e),this.currentPoint.copy(e.currentPoint),this}toJSON(){const e=super.toJSON();return e.currentPoint=this.currentPoint.toArray(),e}fromJSON(e){return super.fromJSON(e),this.currentPoint.fromArray(e.currentPoint),this}}class ur extends ra{constructor(e){super(e),this.uuid=Ln(),this.type="Shape",this.holes=[]}getPointsHoles(e){const t=[];for(let i=0,r=this.holes.length;i<r;i++)t[i]=this.holes[i].getPoints(e);return t}extractPoints(e){return{shape:this.getPoints(e),holes:this.getPointsHoles(e)}}copy(e){super.copy(e),this.holes=[];for(let t=0,i=e.holes.length;t<i;t++){const r=e.holes[t];this.holes.push(r.clone())}return this}toJSON(){const e=super.toJSON();e.uuid=this.uuid,e.holes=[];for(let t=0,i=this.holes.length;t<i;t++){const r=this.holes[t];e.holes.push(r.toJSON())}return e}fromJSON(e){super.fromJSON(e),this.uuid=e.uuid,this.holes=[];for(let t=0,i=e.holes.length;t<i;t++){const r=e.holes[t];this.holes.push(new ra().fromJSON(r))}return this}}function eu(n,e,t=2){const i=e&&e.length,r=i?e[0]*t:n.length;let s=Sl(n,0,r,t,!0);const a=[];if(!s||s.next===s.prev)return a;let o,u,l;if(i&&(s=su(n,e,s,t)),n.length>80*t){o=n[0],u=n[1];let c=o,h=u;for(let f=t;f<r;f+=t){const d=n[f],p=n[f+1];d<o&&(o=d),p<u&&(u=p),d>c&&(c=d),p>h&&(h=p)}l=Math.max(c-o,h-u),l=l!==0?32767/l:0}return fr(s,a,t,o,u,l,0),a}function Sl(n,e,t,i,r){let s;if(r===gu(n,e,t,i)>0)for(let a=e;a<t;a+=i)s=_o(a/i|0,n[a],n[a+1],s);else for(let a=t-i;a>=e;a-=i)s=_o(a/i|0,n[a],n[a+1],s);return s&&Di(s,s.next)&&(dr(s),s=s.next),s}function ti(n,e){if(!n)return n;e||(e=n);let t=n,i;do if(i=!1,!t.steiner&&(Di(t,t.next)||wt(t.prev,t,t.next)===0)){if(dr(t),t=e=t.prev,t===t.next)break;i=!0}else t=t.next;while(i||t!==e);return e}function fr(n,e,t,i,r,s,a){if(!n)return;!a&&s&&uu(n,i,r,s);let o=n;for(;n.prev!==n.next;){const u=n.prev,l=n.next;if(s?nu(n,i,r,s):tu(n)){e.push(u.i,n.i,l.i),dr(n),n=l.next,o=l.next;continue}if(n=l,n===o){a?a===1?(n=iu(ti(n),e),fr(n,e,t,i,r,s,2)):a===2&&ru(n,e,t,i,r,s):fr(ti(n),e,t,i,r,s,1);break}}}function tu(n){const e=n.prev,t=n,i=n.next;if(wt(e,t,i)>=0)return!1;const r=e.x,s=t.x,a=i.x,o=e.y,u=t.y,l=i.y,c=Math.min(r,s,a),h=Math.min(o,u,l),f=Math.max(r,s,a),d=Math.max(o,u,l);let p=i.next;for(;p!==e;){if(p.x>=c&&p.x<=f&&p.y>=h&&p.y<=d&&Qi(r,o,s,u,a,l,p.x,p.y)&&wt(p.prev,p,p.next)>=0)return!1;p=p.next}return!0}function nu(n,e,t,i){const r=n.prev,s=n,a=n.next;if(wt(r,s,a)>=0)return!1;const o=r.x,u=s.x,l=a.x,c=r.y,h=s.y,f=a.y,d=Math.min(o,u,l),p=Math.min(c,h,f),_=Math.max(o,u,l),m=Math.max(c,h,f),g=sa(d,p,e,t,i),x=sa(_,m,e,t,i);let M=n.prevZ,S=n.nextZ;for(;M&&M.z>=g&&S&&S.z<=x;){if(M.x>=d&&M.x<=_&&M.y>=p&&M.y<=m&&M!==r&&M!==a&&Qi(o,c,u,h,l,f,M.x,M.y)&&wt(M.prev,M,M.next)>=0||(M=M.prevZ,S.x>=d&&S.x<=_&&S.y>=p&&S.y<=m&&S!==r&&S!==a&&Qi(o,c,u,h,l,f,S.x,S.y)&&wt(S.prev,S,S.next)>=0))return!1;S=S.nextZ}for(;M&&M.z>=g;){if(M.x>=d&&M.x<=_&&M.y>=p&&M.y<=m&&M!==r&&M!==a&&Qi(o,c,u,h,l,f,M.x,M.y)&&wt(M.prev,M,M.next)>=0)return!1;M=M.prevZ}for(;S&&S.z<=x;){if(S.x>=d&&S.x<=_&&S.y>=p&&S.y<=m&&S!==r&&S!==a&&Qi(o,c,u,h,l,f,S.x,S.y)&&wt(S.prev,S,S.next)>=0)return!1;S=S.nextZ}return!0}function iu(n,e){let t=n;do{const i=t.prev,r=t.next.next;!Di(i,r)&&yl(i,t,t.next,r)&&hr(i,r)&&hr(r,i)&&(e.push(i.i,t.i,r.i),dr(t),dr(t.next),t=n=r),t=t.next}while(t!==n);return ti(t)}function ru(n,e,t,i,r,s){let a=n;do{let o=a.next.next;for(;o!==a.prev;){if(a.i!==o.i&&du(a,o)){let u=Tl(a,o);a=ti(a,a.next),u=ti(u,u.next),fr(a,e,t,i,r,s,0),fr(u,e,t,i,r,s,0);return}o=o.next}a=a.next}while(a!==n)}function su(n,e,t,i){const r=[];for(let s=0,a=e.length;s<a;s++){const o=e[s]*i,u=s<a-1?e[s+1]*i:n.length,l=Sl(n,o,u,i,!1);l===l.next&&(l.steiner=!0),r.push(hu(l))}r.sort(au);for(let s=0;s<r.length;s++)t=ou(r[s],t);return t}function au(n,e){let t=n.x-e.x;if(t===0&&(t=n.y-e.y,t===0)){const i=(n.next.y-n.y)/(n.next.x-n.x),r=(e.next.y-e.y)/(e.next.x-e.x);t=i-r}return t}function ou(n,e){const t=lu(n,e);if(!t)return e;const i=Tl(t,n);return ti(i,i.next),ti(t,t.next)}function lu(n,e){let t=e;const i=n.x,r=n.y;let s=-1/0,a;if(Di(n,t))return t;do{if(Di(n,t.next))return t.next;if(r<=t.y&&r>=t.next.y&&t.next.y!==t.y){const h=t.x+(r-t.y)*(t.next.x-t.x)/(t.next.y-t.y);if(h<=i&&h>s&&(s=h,a=t.x<t.next.x?t:t.next,h===i))return a}t=t.next}while(t!==e);if(!a)return null;const o=a,u=a.x,l=a.y;let c=1/0;t=a;do{if(i>=t.x&&t.x>=u&&i!==t.x&&Ml(r<l?i:s,r,u,l,r<l?s:i,r,t.x,t.y)){const h=Math.abs(r-t.y)/(i-t.x);hr(t,n)&&(h<c||h===c&&(t.x>a.x||t.x===a.x&&cu(a,t)))&&(a=t,c=h)}t=t.next}while(t!==o);return a}function cu(n,e){return wt(n.prev,n,e.prev)<0&&wt(e.next,n,n.next)<0}function uu(n,e,t,i){let r=n;do r.z===0&&(r.z=sa(r.x,r.y,e,t,i)),r.prevZ=r.prev,r.nextZ=r.next,r=r.next;while(r!==n);r.prevZ.nextZ=null,r.prevZ=null,fu(r)}function fu(n){let e,t=1;do{let i=n,r;n=null;let s=null;for(e=0;i;){e++;let a=i,o=0;for(let l=0;l<t&&(o++,a=a.nextZ,!!a);l++);let u=t;for(;o>0||u>0&&a;)o!==0&&(u===0||!a||i.z<=a.z)?(r=i,i=i.nextZ,o--):(r=a,a=a.nextZ,u--),s?s.nextZ=r:n=r,r.prevZ=s,s=r;i=a}s.nextZ=null,t*=2}while(e>1);return n}function sa(n,e,t,i,r){return n=(n-t)*r|0,e=(e-i)*r|0,n=(n|n<<8)&16711935,n=(n|n<<4)&252645135,n=(n|n<<2)&858993459,n=(n|n<<1)&1431655765,e=(e|e<<8)&16711935,e=(e|e<<4)&252645135,e=(e|e<<2)&858993459,e=(e|e<<1)&1431655765,n|e<<1}function hu(n){let e=n,t=n;do(e.x<t.x||e.x===t.x&&e.y<t.y)&&(t=e),e=e.next;while(e!==n);return t}function Ml(n,e,t,i,r,s,a,o){return(r-a)*(e-o)>=(n-a)*(s-o)&&(n-a)*(i-o)>=(t-a)*(e-o)&&(t-a)*(s-o)>=(r-a)*(i-o)}function Qi(n,e,t,i,r,s,a,o){return!(n===a&&e===o)&&Ml(n,e,t,i,r,s,a,o)}function du(n,e){return n.next.i!==e.i&&n.prev.i!==e.i&&!pu(n,e)&&(hr(n,e)&&hr(e,n)&&mu(n,e)&&(wt(n.prev,n,e.prev)||wt(n,e.prev,e))||Di(n,e)&&wt(n.prev,n,n.next)>0&&wt(e.prev,e,e.next)>0)}function wt(n,e,t){return(e.y-n.y)*(t.x-e.x)-(e.x-n.x)*(t.y-e.y)}function Di(n,e){return n.x===e.x&&n.y===e.y}function yl(n,e,t,i){const r=Wr(wt(n,e,t)),s=Wr(wt(n,e,i)),a=Wr(wt(t,i,n)),o=Wr(wt(t,i,e));return!!(r!==s&&a!==o||r===0&&Vr(n,t,e)||s===0&&Vr(n,i,e)||a===0&&Vr(t,n,i)||o===0&&Vr(t,e,i))}function Vr(n,e,t){return e.x<=Math.max(n.x,t.x)&&e.x>=Math.min(n.x,t.x)&&e.y<=Math.max(n.y,t.y)&&e.y>=Math.min(n.y,t.y)}function Wr(n){return n>0?1:n<0?-1:0}function pu(n,e){let t=n;do{if(t.i!==n.i&&t.next.i!==n.i&&t.i!==e.i&&t.next.i!==e.i&&yl(t,t.next,n,e))return!0;t=t.next}while(t!==n);return!1}function hr(n,e){return wt(n.prev,n,n.next)<0?wt(n,e,n.next)>=0&&wt(n,n.prev,e)>=0:wt(n,e,n.prev)<0||wt(n,n.next,e)<0}function mu(n,e){let t=n,i=!1;const r=(n.x+e.x)/2,s=(n.y+e.y)/2;do t.y>s!=t.next.y>s&&t.next.y!==t.y&&r<(t.next.x-t.x)*(s-t.y)/(t.next.y-t.y)+t.x&&(i=!i),t=t.next;while(t!==n);return i}function Tl(n,e){const t=aa(n.i,n.x,n.y),i=aa(e.i,e.x,e.y),r=n.next,s=e.prev;return n.next=e,e.prev=n,t.next=r,r.prev=t,i.next=t,t.prev=i,s.next=i,i.prev=s,i}function _o(n,e,t,i){const r=aa(n,e,t);return i?(r.next=i.next,r.prev=i,i.next.prev=r,i.next=r):(r.prev=r,r.next=r),r}function dr(n){n.next.prev=n.prev,n.prev.next=n.next,n.prevZ&&(n.prevZ.nextZ=n.nextZ),n.nextZ&&(n.nextZ.prevZ=n.prevZ)}function aa(n,e,t){return{i:n,x:e,y:t,prev:null,next:null,z:0,prevZ:null,nextZ:null,steiner:!1}}function gu(n,e,t,i){let r=0;for(let s=e,a=t-i;s<t;s+=i)r+=(n[a]-n[s])*(n[s+1]+n[a+1]),a=s;return r}class _u{static triangulate(e,t,i=2){return eu(e,t,i)}}class wi{static area(e){const t=e.length;let i=0;for(let r=t-1,s=0;s<t;r=s++)i+=e[r].x*e[s].y-e[s].x*e[r].y;return i*.5}static isClockWise(e){return wi.area(e)<0}static triangulateShape(e,t){const i=[],r=[],s=[];xo(e),vo(i,e);let a=e.length;t.forEach(xo);for(let u=0;u<t.length;u++)r.push(a),a+=t[u].length,vo(i,t[u]);const o=_u.triangulate(i,r);for(let u=0;u<o.length;u+=3)s.push(o.slice(u,u+3));return s}}function xo(n){const e=n.length;e>2&&n[e-1].equals(n[0])&&n.pop()}function vo(n,e){for(let t=0;t<e.length;t++)n.push(e[t].x),n.push(e[t].y)}class Li extends Dt{constructor(e=new ur([new ue(.5,.5),new ue(-.5,.5),new ue(-.5,-.5),new ue(.5,-.5)]),t={}){super(),this.type="ExtrudeGeometry",this.parameters={shapes:e,options:t},e=Array.isArray(e)?e:[e];const i=this,r=[],s=[];for(let o=0,u=e.length;o<u;o++){const l=e[o];a(l)}this.setAttribute("position",new Ct(r,3)),this.setAttribute("uv",new Ct(s,2)),this.computeVertexNormals();function a(o){const u=[],l=t.curveSegments!==void 0?t.curveSegments:12,c=t.steps!==void 0?t.steps:1,h=t.depth!==void 0?t.depth:1;let f=t.bevelEnabled!==void 0?t.bevelEnabled:!0,d=t.bevelThickness!==void 0?t.bevelThickness:.2,p=t.bevelSize!==void 0?t.bevelSize:d-.1,_=t.bevelOffset!==void 0?t.bevelOffset:0,m=t.bevelSegments!==void 0?t.bevelSegments:3;const g=t.extrudePath,x=t.UVGenerator!==void 0?t.UVGenerator:xu;let M,S=!1,E,A,v,b;if(g){M=g.getSpacedPoints(c),S=!0,f=!1;const se=g.isCatmullRomCurve3?g.closed:!1;E=g.computeFrenetFrames(c,se),A=new z,v=new z,b=new z}f||(m=0,d=0,p=0,_=0);const N=o.extractPoints(l);let w=N.shape;const C=N.holes;if(!wi.isClockWise(w)){w=w.reverse();for(let se=0,de=C.length;se<de;se++){const ge=C[se];wi.isClockWise(ge)&&(C[se]=ge.reverse())}}function k(se){const ge=10000000000000001e-36;let Re=se[0];for(let Me=1;Me<=se.length;Me++){const Ve=Me%se.length,Ne=se[Ve],je=Ne.x-Re.x,Je=Ne.y-Re.y,st=je*je+Je*Je,F=Math.max(Math.abs(Ne.x),Math.abs(Ne.y),Math.abs(Re.x),Math.abs(Re.y)),vt=ge*F*F;if(st<=vt){se.splice(Ve,1),Me--;continue}Re=Ne}}k(w),C.forEach(k);const U=C.length,H=w;for(let se=0;se<U;se++){const de=C[se];w=w.concat(de)}function Q(se,de,ge){return de||pt("ExtrudeGeometry: vec does not exist"),se.clone().addScaledVector(de,ge)}const P=w.length;function Y(se,de,ge){let Re,Me,Ve;const Ne=se.x-de.x,je=se.y-de.y,Je=ge.x-se.x,st=ge.y-se.y,F=Ne*Ne+je*je,vt=Ne*st-je*Je;if(Math.abs(vt)>Number.EPSILON){const We=Math.sqrt(F),ot=Math.sqrt(Je*Je+st*st),xe=de.x-je/We,_t=de.y+Ne/We,De=ge.x-st/ot,ke=ge.y+Je/ot,R=((De-xe)*st-(ke-_t)*Je)/(Ne*st-je*Je);Re=xe+Ne*R-se.x,Me=_t+je*R-se.y;const y=Re*Re+Me*Me;if(y<=2)return new ue(Re,Me);Ve=Math.sqrt(y/2)}else{let We=!1;Ne>Number.EPSILON?Je>Number.EPSILON&&(We=!0):Ne<-Number.EPSILON?Je<-Number.EPSILON&&(We=!0):Math.sign(je)===Math.sign(st)&&(We=!0),We?(Re=-je,Me=Ne,Ve=Math.sqrt(F)):(Re=Ne,Me=je,Ve=Math.sqrt(F/2))}return new ue(Re/Ve,Me/Ve)}const B=[];for(let se=0,de=H.length,ge=de-1,Re=se+1;se<de;se++,ge++,Re++)ge===de&&(ge=0),Re===de&&(Re=0),B[se]=Y(H[se],H[ge],H[Re]);const X=[];let q,fe=B.concat();for(let se=0,de=U;se<de;se++){const ge=C[se];q=[];for(let Re=0,Me=ge.length,Ve=Me-1,Ne=Re+1;Re<Me;Re++,Ve++,Ne++)Ve===Me&&(Ve=0),Ne===Me&&(Ne=0),q[Re]=Y(ge[Re],ge[Ve],ge[Ne]);X.push(q),fe=fe.concat(q)}let ae;if(m===0)ae=wi.triangulateShape(H,C);else{const se=[],de=[];for(let ge=0;ge<m;ge++){const Re=ge/m,Me=d*Math.cos(Re*Math.PI/2),Ve=p*Math.sin(Re*Math.PI/2)+_;for(let Ne=0,je=H.length;Ne<je;Ne++){const Je=Q(H[Ne],B[Ne],Ve);Ie(Je.x,Je.y,-Me),Re===0&&se.push(Je)}for(let Ne=0,je=U;Ne<je;Ne++){const Je=C[Ne];q=X[Ne];const st=[];for(let F=0,vt=Je.length;F<vt;F++){const We=Q(Je[F],q[F],Ve);Ie(We.x,We.y,-Me),Re===0&&st.push(We)}Re===0&&de.push(st)}}ae=wi.triangulateShape(se,de)}const J=ae.length,le=p+_;for(let se=0;se<P;se++){const de=f?Q(w[se],fe[se],le):w[se];S?(v.copy(E.normals[0]).multiplyScalar(de.x),A.copy(E.binormals[0]).multiplyScalar(de.y),b.copy(M[0]).add(v).add(A),Ie(b.x,b.y,b.z)):Ie(de.x,de.y,0)}for(let se=1;se<=c;se++)for(let de=0;de<P;de++){const ge=f?Q(w[de],fe[de],le):w[de];S?(v.copy(E.normals[se]).multiplyScalar(ge.x),A.copy(E.binormals[se]).multiplyScalar(ge.y),b.copy(M[se]).add(v).add(A),Ie(b.x,b.y,b.z)):Ie(ge.x,ge.y,h/c*se)}for(let se=m-1;se>=0;se--){const de=se/m,ge=d*Math.cos(de*Math.PI/2),Re=p*Math.sin(de*Math.PI/2)+_;for(let Me=0,Ve=H.length;Me<Ve;Me++){const Ne=Q(H[Me],B[Me],Re);Ie(Ne.x,Ne.y,h+ge)}for(let Me=0,Ve=C.length;Me<Ve;Me++){const Ne=C[Me];q=X[Me];for(let je=0,Je=Ne.length;je<Je;je++){const st=Q(Ne[je],q[je],Re);S?Ie(st.x,st.y+M[c-1].y,M[c-1].x+ge):Ie(st.x,st.y,h+ge)}}}we(),ye();function we(){const se=r.length/3;if(f){let de=0,ge=P*de;for(let Re=0;Re<J;Re++){const Me=ae[Re];rt(Me[2]+ge,Me[1]+ge,Me[0]+ge)}de=c+m*2,ge=P*de;for(let Re=0;Re<J;Re++){const Me=ae[Re];rt(Me[0]+ge,Me[1]+ge,Me[2]+ge)}}else{for(let de=0;de<J;de++){const ge=ae[de];rt(ge[2],ge[1],ge[0])}for(let de=0;de<J;de++){const ge=ae[de];rt(ge[0]+P*c,ge[1]+P*c,ge[2]+P*c)}}i.addGroup(se,r.length/3-se,0)}function ye(){const se=r.length/3;let de=0;ce(H,de),de+=H.length;for(let ge=0,Re=C.length;ge<Re;ge++){const Me=C[ge];ce(Me,de),de+=Me.length}i.addGroup(se,r.length/3-se,1)}function ce(se,de){let ge=se.length;for(;--ge>=0;){const Re=ge;let Me=ge-1;Me<0&&(Me=se.length-1);for(let Ve=0,Ne=c+m*2;Ve<Ne;Ve++){const je=P*Ve,Je=P*(Ve+1),st=de+Re+je,F=de+Me+je,vt=de+Me+Je,We=de+Re+Je;Be(st,F,vt,We)}}}function Ie(se,de,ge){u.push(se),u.push(de),u.push(ge)}function rt(se,de,ge){He(se),He(de),He(ge);const Re=r.length/3,Me=x.generateTopUV(i,r,Re-3,Re-2,Re-1);Qe(Me[0]),Qe(Me[1]),Qe(Me[2])}function Be(se,de,ge,Re){He(se),He(de),He(Re),He(de),He(ge),He(Re);const Me=r.length/3,Ve=x.generateSideWallUV(i,r,Me-6,Me-3,Me-2,Me-1);Qe(Ve[0]),Qe(Ve[1]),Qe(Ve[3]),Qe(Ve[1]),Qe(Ve[2]),Qe(Ve[3])}function He(se){r.push(u[se*3+0]),r.push(u[se*3+1]),r.push(u[se*3+2])}function Qe(se){s.push(se.x),s.push(se.y)}}}copy(e){return super.copy(e),this.parameters=Object.assign({},e.parameters),this}toJSON(){const e=super.toJSON(),t=this.parameters.shapes,i=this.parameters.options;return vu(t,i,e)}static fromJSON(e,t){const i=[];for(let s=0,a=e.shapes.length;s<a;s++){const o=t[e.shapes[s]];i.push(o)}const r=e.options.extrudePath;return r!==void 0&&(e.options.extrudePath=new ia[r.type]().fromJSON(r)),new Li(i,e.options)}}const xu={generateTopUV:function(n,e,t,i,r){const s=e[t*3],a=e[t*3+1],o=e[i*3],u=e[i*3+1],l=e[r*3],c=e[r*3+1];return[new ue(s,a),new ue(o,u),new ue(l,c)]},generateSideWallUV:function(n,e,t,i,r,s){const a=e[t*3],o=e[t*3+1],u=e[t*3+2],l=e[i*3],c=e[i*3+1],h=e[i*3+2],f=e[r*3],d=e[r*3+1],p=e[r*3+2],_=e[s*3],m=e[s*3+1],g=e[s*3+2];return Math.abs(o-c)<Math.abs(a-l)?[new ue(a,1-u),new ue(l,1-h),new ue(f,1-p),new ue(_,1-g)]:[new ue(o,1-u),new ue(c,1-h),new ue(d,1-p),new ue(m,1-g)]}};function vu(n,e,t){if(t.shapes=[],Array.isArray(n))for(let i=0,r=n.length;i<r;i++){const s=n[i];t.shapes.push(s.uuid)}else t.shapes.push(n.uuid);return t.options=Object.assign({},e),e.extrudePath!==void 0&&(t.options.extrudePath=e.extrudePath.toJSON()),t}class Wt extends Dt{constructor(e=1,t=1,i=1,r=1){super(),this.type="PlaneGeometry",this.parameters={width:e,height:t,widthSegments:i,heightSegments:r};const s=e/2,a=t/2,o=Math.floor(i),u=Math.floor(r),l=o+1,c=u+1,h=e/o,f=t/u,d=[],p=[],_=[],m=[];for(let g=0;g<c;g++){const x=g*f-a;for(let M=0;M<l;M++){const S=M*h-s;p.push(S,-x,0),_.push(0,0,1),m.push(M/o),m.push(1-g/u)}}for(let g=0;g<u;g++)for(let x=0;x<o;x++){const M=x+l*g,S=x+l*(g+1),E=x+1+l*(g+1),A=x+1+l*g;d.push(M,S,A),d.push(S,E,A)}this.setIndex(d),this.setAttribute("position",new Ct(p,3)),this.setAttribute("normal",new Ct(_,3)),this.setAttribute("uv",new Ct(m,2))}copy(e){return super.copy(e),this.parameters=Object.assign({},e.parameters),this}static fromJSON(e){return new Wt(e.width,e.height,e.widthSegments,e.heightSegments)}}class hs extends Dt{constructor(e=1,t=32,i=16,r=0,s=Math.PI*2,a=0,o=Math.PI){super(),this.type="SphereGeometry",this.parameters={radius:e,widthSegments:t,heightSegments:i,phiStart:r,phiLength:s,thetaStart:a,thetaLength:o},t=Math.max(3,Math.floor(t)),i=Math.max(2,Math.floor(i));const u=Math.min(a+o,Math.PI);let l=0;const c=[],h=new z,f=new z,d=[],p=[],_=[],m=[];for(let g=0;g<=i;g++){const x=[],M=g/i,S=a+M*o,E=e*Math.cos(S),A=Math.sqrt(e*e-E*E);let v=0;g===0&&a===0?v=.5/t:g===i&&u===Math.PI&&(v=-.5/t);for(let b=0;b<=t;b++){const N=b/t,w=r+N*s;h.x=-A*Math.cos(w),h.y=E,h.z=A*Math.sin(w),p.push(h.x,h.y,h.z),f.copy(h).normalize(),_.push(f.x,f.y,f.z),m.push(N+v,1-M),x.push(l++)}c.push(x)}for(let g=0;g<i;g++)for(let x=0;x<t;x++){const M=c[g][x+1],S=c[g][x],E=c[g+1][x],A=c[g+1][x+1];(g!==0||a>0)&&d.push(M,S,A),(g!==i-1||u<Math.PI)&&d.push(S,E,A)}this.setIndex(d),this.setAttribute("position",new Ct(p,3)),this.setAttribute("normal",new Ct(_,3)),this.setAttribute("uv",new Ct(m,2))}copy(e){return super.copy(e),this.parameters=Object.assign({},e.parameters),this}static fromJSON(e){return new hs(e.radius,e.widthSegments,e.heightSegments,e.phiStart,e.phiLength,e.thetaStart,e.thetaLength)}}class mr extends Dt{constructor(e=1,t=.4,i=12,r=48,s=Math.PI*2,a=0,o=Math.PI*2){super(),this.type="TorusGeometry",this.parameters={radius:e,tube:t,radialSegments:i,tubularSegments:r,arc:s,thetaStart:a,thetaLength:o},i=Math.floor(i),r=Math.floor(r);const u=[],l=[],c=[],h=[],f=new z,d=new z,p=new z;for(let _=0;_<=i;_++){const m=a+_/i*o;for(let g=0;g<=r;g++){const x=g/r*s;d.x=(e+t*Math.cos(m))*Math.cos(x),d.y=(e+t*Math.cos(m))*Math.sin(x),d.z=t*Math.sin(m),l.push(d.x,d.y,d.z),f.x=e*Math.cos(x),f.y=e*Math.sin(x),p.subVectors(d,f).normalize(),c.push(p.x,p.y,p.z),h.push(g/r),h.push(_/i)}}for(let _=1;_<=i;_++)for(let m=1;m<=r;m++){const g=(r+1)*_+m-1,x=(r+1)*(_-1)+m-1,M=(r+1)*(_-1)+m,S=(r+1)*_+m;u.push(g,x,S),u.push(x,M,S)}this.setIndex(u),this.setAttribute("position",new Ct(l,3)),this.setAttribute("normal",new Ct(c,3)),this.setAttribute("uv",new Ct(h,2))}copy(e){return super.copy(e),this.parameters=Object.assign({},e.parameters),this}static fromJSON(e){return new mr(e.radius,e.tube,e.radialSegments,e.tubularSegments,e.arc,e.thetaStart,e.thetaLength)}}function Ni(n){const e={};for(const t in n){e[t]={};for(const i in n[t]){const r=n[t][i];if(So(r))r.isRenderTargetTexture?(qe("UniformsUtils: Textures of render targets cannot be cloned via cloneUniforms() or mergeUniforms()."),e[t][i]=null):e[t][i]=r.clone();else if(Array.isArray(r))if(So(r[0])){const s=[];for(let a=0,o=r.length;a<o;a++)s[a]=r[a].clone();e[t][i]=s}else e[t][i]=r.slice();else e[t][i]=r}}return e}function $t(n){const e={};for(let t=0;t<n.length;t++){const i=Ni(n[t]);for(const r in i)e[r]=i[r]}return e}function So(n){return n&&(n.isColor||n.isMatrix3||n.isMatrix4||n.isVector2||n.isVector3||n.isVector4||n.isTexture||n.isQuaternion)}function Su(n){const e=[];for(let t=0;t<n.length;t++)e.push(n[t].clone());return e}function El(n){const e=n.getRenderTarget();return e===null?n.outputColorSpace:e.isXRRenderTarget===!0?e.texture.colorSpace:ut.workingColorSpace}const vn={clone:Ni,merge:$t};var Mu=`void main() {
	gl_Position = projectionMatrix * modelViewMatrix * vec4( position, 1.0 );
}`,yu=`void main() {
	gl_FragColor = vec4( 1.0, 0.0, 0.0, 1.0 );
}`;class It extends Nn{constructor(e){super(),this.isShaderMaterial=!0,this.type="ShaderMaterial",this.defines={},this.uniforms={},this.uniformsGroups=[],this.vertexShader=Mu,this.fragmentShader=yu,this.linewidth=1,this.wireframe=!1,this.wireframeLinewidth=1,this.fog=!1,this.lights=!1,this.clipping=!1,this.forceSinglePass=!0,this.extensions={clipCullDistance:!1,multiDraw:!1},this.defaultAttributeValues={color:[1,1,1],uv:[0,0],uv1:[0,0]},this.index0AttributeName=void 0,this.uniformsNeedUpdate=!1,this.glslVersion=null,e!==void 0&&this.setValues(e)}copy(e){return super.copy(e),this.fragmentShader=e.fragmentShader,this.vertexShader=e.vertexShader,this.uniforms=Ni(e.uniforms),this.uniformsGroups=Su(e.uniformsGroups),this.defines=Object.assign({},e.defines),this.wireframe=e.wireframe,this.wireframeLinewidth=e.wireframeLinewidth,this.fog=e.fog,this.lights=e.lights,this.clipping=e.clipping,this.extensions=Object.assign({},e.extensions),this.glslVersion=e.glslVersion,this.defaultAttributeValues=Object.assign({},e.defaultAttributeValues),this.index0AttributeName=e.index0AttributeName,this.uniformsNeedUpdate=e.uniformsNeedUpdate,this}toJSON(e){const t=super.toJSON(e);t.glslVersion=this.glslVersion,t.uniforms={};for(const r in this.uniforms){const a=this.uniforms[r].value;a&&a.isTexture?t.uniforms[r]={type:"t",value:a.toJSON(e).uuid}:a&&a.isColor?t.uniforms[r]={type:"c",value:a.getHex()}:a&&a.isVector2?t.uniforms[r]={type:"v2",value:a.toArray()}:a&&a.isVector3?t.uniforms[r]={type:"v3",value:a.toArray()}:a&&a.isVector4?t.uniforms[r]={type:"v4",value:a.toArray()}:a&&a.isMatrix3?t.uniforms[r]={type:"m3",value:a.toArray()}:a&&a.isMatrix4?t.uniforms[r]={type:"m4",value:a.toArray()}:t.uniforms[r]={value:a}}Object.keys(this.defines).length>0&&(t.defines=this.defines),t.vertexShader=this.vertexShader,t.fragmentShader=this.fragmentShader,t.lights=this.lights,t.clipping=this.clipping;const i={};for(const r in this.extensions)this.extensions[r]===!0&&(i[r]=!0);return Object.keys(i).length>0&&(t.extensions=i),t}fromJSON(e,t){if(super.fromJSON(e,t),e.uniforms!==void 0)for(const i in e.uniforms){const r=e.uniforms[i];switch(this.uniforms[i]={},r.type){case"t":this.uniforms[i].value=t[r.value]||null;break;case"c":this.uniforms[i].value=new Ye().setHex(r.value);break;case"v2":this.uniforms[i].value=new ue().fromArray(r.value);break;case"v3":this.uniforms[i].value=new z().fromArray(r.value);break;case"v4":this.uniforms[i].value=new At().fromArray(r.value);break;case"m3":this.uniforms[i].value=new Ke().fromArray(r.value);break;case"m4":this.uniforms[i].value=new mt().fromArray(r.value);break;default:this.uniforms[i].value=r.value}}if(e.defines!==void 0&&(this.defines=e.defines),e.vertexShader!==void 0&&(this.vertexShader=e.vertexShader),e.fragmentShader!==void 0&&(this.fragmentShader=e.fragmentShader),e.glslVersion!==void 0&&(this.glslVersion=e.glslVersion),e.extensions!==void 0)for(const i in e.extensions)this.extensions[i]=e.extensions[i];return e.lights!==void 0&&(this.lights=e.lights),e.clipping!==void 0&&(this.clipping=e.clipping),this}}class bl extends It{constructor(e){super(e),this.isRawShaderMaterial=!0,this.type="RawShaderMaterial"}}class Tt extends Nn{constructor(e){super(),this.isMeshStandardMaterial=!0,this.type="MeshStandardMaterial",this.defines={STANDARD:""},this.color=new Ye(16777215),this.roughness=1,this.metalness=0,this.map=null,this.lightMap=null,this.lightMapIntensity=1,this.aoMap=null,this.aoMapIntensity=1,this.emissive=new Ye(0),this.emissiveIntensity=1,this.emissiveMap=null,this.bumpMap=null,this.bumpScale=1,this.normalMap=null,this.normalMapType=0,this.normalScale=new ue(1,1),this.displacementMap=null,this.displacementScale=1,this.displacementBias=0,this.roughnessMap=null,this.metalnessMap=null,this.alphaMap=null,this.envMap=null,this.envMapRotation=new Pn,this.envMapIntensity=1,this.wireframe=!1,this.wireframeLinewidth=1,this.wireframeLinecap="round",this.wireframeLinejoin="round",this.flatShading=!1,this.fog=!0,this.setValues(e)}copy(e){return super.copy(e),this.defines={STANDARD:""},this.color.copy(e.color),this.roughness=e.roughness,this.metalness=e.metalness,this.map=e.map,this.lightMap=e.lightMap,this.lightMapIntensity=e.lightMapIntensity,this.aoMap=e.aoMap,this.aoMapIntensity=e.aoMapIntensity,this.emissive.copy(e.emissive),this.emissiveMap=e.emissiveMap,this.emissiveIntensity=e.emissiveIntensity,this.bumpMap=e.bumpMap,this.bumpScale=e.bumpScale,this.normalMap=e.normalMap,this.normalMapType=e.normalMapType,this.normalScale.copy(e.normalScale),this.displacementMap=e.displacementMap,this.displacementScale=e.displacementScale,this.displacementBias=e.displacementBias,this.roughnessMap=e.roughnessMap,this.metalnessMap=e.metalnessMap,this.alphaMap=e.alphaMap,this.envMap=e.envMap,this.envMapRotation.copy(e.envMapRotation),this.envMapIntensity=e.envMapIntensity,this.wireframe=e.wireframe,this.wireframeLinewidth=e.wireframeLinewidth,this.wireframeLinecap=e.wireframeLinecap,this.wireframeLinejoin=e.wireframeLinejoin,this.flatShading=e.flatShading,this.fog=e.fog,this}}class Tu extends Nn{constructor(e){super(),this.isMeshNormalMaterial=!0,this.type="MeshNormalMaterial",this.bumpMap=null,this.bumpScale=1,this.normalMap=null,this.normalMapType=0,this.normalScale=new ue(1,1),this.displacementMap=null,this.displacementScale=1,this.displacementBias=0,this.wireframe=!1,this.wireframeLinewidth=1,this.flatShading=!1,this.setValues(e)}copy(e){return super.copy(e),this.bumpMap=e.bumpMap,this.bumpScale=e.bumpScale,this.normalMap=e.normalMap,this.normalMapType=e.normalMapType,this.normalScale.copy(e.normalScale),this.displacementMap=e.displacementMap,this.displacementScale=e.displacementScale,this.displacementBias=e.displacementBias,this.wireframe=e.wireframe,this.wireframeLinewidth=e.wireframeLinewidth,this.flatShading=e.flatShading,this}}class Eu extends Nn{constructor(e){super(),this.isMeshLambertMaterial=!0,this.type="MeshLambertMaterial",this.color=new Ye(16777215),this.map=null,this.lightMap=null,this.lightMapIntensity=1,this.aoMap=null,this.aoMapIntensity=1,this.emissive=new Ye(0),this.emissiveIntensity=1,this.emissiveMap=null,this.bumpMap=null,this.bumpScale=1,this.normalMap=null,this.normalMapType=0,this.normalScale=new ue(1,1),this.displacementMap=null,this.displacementScale=1,this.displacementBias=0,this.specularMap=null,this.alphaMap=null,this.envMap=null,this.envMapRotation=new Pn,this.combine=0,this.reflectivity=1,this.envMapIntensity=1,this.refractionRatio=.98,this.wireframe=!1,this.wireframeLinewidth=1,this.wireframeLinecap="round",this.wireframeLinejoin="round",this.flatShading=!1,this.fog=!0,this.setValues(e)}copy(e){return super.copy(e),this.color.copy(e.color),this.map=e.map,this.lightMap=e.lightMap,this.lightMapIntensity=e.lightMapIntensity,this.aoMap=e.aoMap,this.aoMapIntensity=e.aoMapIntensity,this.emissive.copy(e.emissive),this.emissiveMap=e.emissiveMap,this.emissiveIntensity=e.emissiveIntensity,this.bumpMap=e.bumpMap,this.bumpScale=e.bumpScale,this.normalMap=e.normalMap,this.normalMapType=e.normalMapType,this.normalScale.copy(e.normalScale),this.displacementMap=e.displacementMap,this.displacementScale=e.displacementScale,this.displacementBias=e.displacementBias,this.specularMap=e.specularMap,this.alphaMap=e.alphaMap,this.envMap=e.envMap,this.envMapRotation.copy(e.envMapRotation),this.combine=e.combine,this.reflectivity=e.reflectivity,this.envMapIntensity=e.envMapIntensity,this.refractionRatio=e.refractionRatio,this.wireframe=e.wireframe,this.wireframeLinewidth=e.wireframeLinewidth,this.wireframeLinecap=e.wireframeLinecap,this.wireframeLinejoin=e.wireframeLinejoin,this.flatShading=e.flatShading,this.fog=e.fog,this}}class Al extends Nn{constructor(e){super(),this.isMeshDepthMaterial=!0,this.type="MeshDepthMaterial",this.depthPacking=3200,this.map=null,this.alphaMap=null,this.displacementMap=null,this.displacementScale=1,this.displacementBias=0,this.wireframe=!1,this.wireframeLinewidth=1,this.setValues(e)}copy(e){return super.copy(e),this.depthPacking=e.depthPacking,this.map=e.map,this.alphaMap=e.alphaMap,this.displacementMap=e.displacementMap,this.displacementScale=e.displacementScale,this.displacementBias=e.displacementBias,this.wireframe=e.wireframe,this.wireframeLinewidth=e.wireframeLinewidth,this}}class bu extends Nn{constructor(e){super(),this.isMeshDistanceMaterial=!0,this.type="MeshDistanceMaterial",this.map=null,this.alphaMap=null,this.displacementMap=null,this.displacementScale=1,this.displacementBias=0,this.setValues(e)}copy(e){return super.copy(e),this.map=e.map,this.alphaMap=e.alphaMap,this.displacementMap=e.displacementMap,this.displacementScale=e.displacementScale,this.displacementBias=e.displacementBias,this}}const Hs={enabled:!1,files:{},add:function(n,e){this.enabled!==!1&&(Mo(n)||(this.files[n]=e))},get:function(n){if(this.enabled!==!1&&!Mo(n))return this.files[n]},remove:function(n){delete this.files[n]},clear:function(){this.files={}}};function Mo(n){try{const e=n.slice(n.indexOf(":")+1);return new URL(e).protocol==="blob:"}catch{return!1}}class wl{constructor(e,t,i){const r=this;let s=!1,a=0,o=0,u;const l=[];this.onStart=void 0,this.onLoad=e,this.onProgress=t,this.onError=i,this._abortController=null,this.itemStart=function(c){o++,s===!1&&r.onStart!==void 0&&r.onStart(c,a,o),s=!0},this.itemEnd=function(c){a++,r.onProgress!==void 0&&r.onProgress(c,a,o),a===o&&(s=!1,r.onLoad!==void 0&&r.onLoad())},this.itemError=function(c){r.onError!==void 0&&r.onError(c)},this.resolveURL=function(c){return c=c.normalize("NFC"),u?u(c):c},this.setURLModifier=function(c){return u=c,this},this.addHandler=function(c,h){return l.push(c,h),this},this.removeHandler=function(c){const h=l.indexOf(c);return h!==-1&&l.splice(h,2),this},this.getHandler=function(c){for(let h=0,f=l.length;h<f;h+=2){const d=l[h],p=l[h+1];if(d.global&&(d.lastIndex=0),d.test(c))return p}return null},this.abort=function(){return this.abortController.abort(),this._abortController=null,this}}get abortController(){return this._abortController||(this._abortController=new AbortController),this._abortController}}const Au=new wl;class ya{constructor(e){this.manager=e!==void 0?e:Au,this.crossOrigin="anonymous",this.withCredentials=!1,this.path="",this.resourcePath="",this.requestHeader={},this.priority="auto",this.cache="default",typeof __THREE_DEVTOOLS__<"u"&&__THREE_DEVTOOLS__.dispatchEvent(new CustomEvent("observe",{detail:this}))}load(){}loadAsync(e,t){const i=this;return new Promise(function(r,s){i.load(e,r,t,s)})}parse(){}setCrossOrigin(e){return this.crossOrigin=e,this}setWithCredentials(e){return this.withCredentials=e,this}setPath(e){return this.path=e,this}setResourcePath(e){return this.resourcePath=e,this}setRequestHeader(e){return this.requestHeader=e,this}setPriority(e){return this.priority=e,this}setCache(e){return this.cache=e,this}abort(){return this}}ya.DEFAULT_MATERIAL_NAME="__DEFAULT";const Ti=new WeakMap;class wu extends ya{constructor(e){super(e)}load(e,t,i,r){this.path!==void 0&&(e=this.path+e),e=this.manager.resolveURL(e);const s=this,a=Hs.get(`image:${e}`);if(a!==void 0){if(a.complete===!0)s.manager.itemStart(e),setTimeout(function(){t&&t(a),s.manager.itemEnd(e)},0);else{let h=Ti.get(a);h===void 0&&(h=[],Ti.set(a,h)),h.push({onLoad:t,onError:r})}return a}const o=or("img");function u(){c(),t&&t(this);const h=Ti.get(this)||[];for(let f=0;f<h.length;f++){const d=h[f];d.onLoad&&d.onLoad(this)}Ti.delete(this),s.manager.itemEnd(e)}function l(h){c(),r&&r(h),Hs.remove(`image:${e}`);const f=Ti.get(this)||[];for(let d=0;d<f.length;d++){const p=f[d];p.onError&&p.onError(h)}Ti.delete(this),s.manager.itemError(e),s.manager.itemEnd(e)}function c(){o.removeEventListener("load",u,!1),o.removeEventListener("error",l,!1)}return o.addEventListener("load",u,!1),o.addEventListener("error",l,!1),e.slice(0,5)!=="data:"&&this.crossOrigin!==void 0&&(o.crossOrigin=this.crossOrigin),Hs.add(`image:${e}`,o),s.manager.itemStart(e),o.fetchPriority=this.priority,o.src=e,o}}class Rl extends ya{constructor(e){super(e)}load(e,t,i,r){const s=new Ht,a=new wu(this.manager);return a.setPriority(this.priority),a.setCache(this.cache),a.setCrossOrigin(this.crossOrigin),a.setPath(this.path),a.load(e,function(o){s.image=o,s.needsUpdate=!0,t!==void 0&&t(s)},i,r),s}}class Ta extends Rt{static registerNode(e){this.prototype._lightNode=e}constructor(e,t=1){super(),this.isLight=!0,this.type="Light",this.color=new Ye(e),this.intensity=t}copy(e,t){return super.copy(e,t),this.color.copy(e.color),this.intensity=e.intensity,this}toJSON(e){const t=super.toJSON(e);return t.object.color=this.color.getHex(),t.object.intensity=this.intensity,t}}class Ru extends Ta{constructor(e,t,i){super(e,i),this.isHemisphereLight=!0,this.type="HemisphereLight",this.position.copy(Rt.DEFAULT_UP),this.updateMatrix(),this.groundColor=new Ye(t)}copy(e,t){return super.copy(e,t),this.groundColor.copy(e.groundColor),this}toJSON(e){const t=super.toJSON(e);return t.object.groundColor=this.groundColor.getHex(),t}}const Vs=new mt,yo=new z,To=new z;class Cl{constructor(e){this.camera=e,this.intensity=1,this.bias=0,this.biasNode=null,this.normalBias=0,this.radius=1,this.blurSamples=8,this.mapSize=new ue(512,512),this.mapType=1009,this.map=null,this.mapPass=null,this.matrix=new mt,this.autoUpdate=!0,this.needsUpdate=!1,this._frustum=new cr,this._frameExtents=new ue(1,1),this._viewportCount=1,this._viewports=[new At(0,0,1,1)]}getViewportCount(){return this._viewportCount}getCamera(){return this.camera}getFrustum(){return this._frustum}updateMatrices(e){const t=this.camera;yo.setFromMatrixPosition(e.matrixWorld),t.position.copy(yo),To.setFromMatrixPosition(e.target.matrixWorld),t.lookAt(To),t.updateMatrixWorld(),this._updateMatrix(t,this.matrix,this._frustum)}_updateMatrix(e,t,i,r){Vs.multiplyMatrices(e.projectionMatrix,e.matrixWorldInverse),i.setFromProjectionMatrix(Vs,e.coordinateSystem,e.reversedDepth);const s=this._frameExtents,a=r?r.z/s.x:1,o=r?r.w/s.y:1,u=r?r.x/s.x:0,l=r?r.y/s.y:0;e.coordinateSystem===2001||e.reversedDepth?t.set(.5*a,0,0,.5*a+u,0,.5*o,0,.5*o+l,0,0,1,0,0,0,0,1):t.set(.5*a,0,0,.5*a+u,0,.5*o,0,.5*o+l,0,0,.5,.5,0,0,0,1),t.multiply(Vs)}getViewport(e){return this._viewports[e]}getFrameExtents(){return this._frameExtents}dispose(){this.map&&this.map.dispose(),this.mapPass&&this.mapPass.dispose()}copy(e){return this.camera=e.camera.clone(),this.intensity=e.intensity,this.bias=e.bias,this.radius=e.radius,this.autoUpdate=e.autoUpdate,this.needsUpdate=e.needsUpdate,this.normalBias=e.normalBias,this.blurSamples=e.blurSamples,this.mapSize.copy(e.mapSize),this.mapType=e.mapType,this.biasNode=e.biasNode,this}clone(){return new this.constructor().copy(this)}toJSON(){const e={};return e.intensity=this.intensity,e.bias=this.bias,e.normalBias=this.normalBias,e.radius=this.radius,e.blurSamples=this.blurSamples,e.mapSize=this.mapSize.toArray(),e.mapType=this.mapType,e.camera=this.camera.toJSON(!1).object,delete e.camera.matrix,e}}const Xr=new z,qr=new Ui,pn=new z;class Pl extends Rt{constructor(){super(),this.isCamera=!0,this.type="Camera",this.matrixWorldInverse=new mt,this.projectionMatrix=new mt,this.projectionMatrixInverse=new mt,this.coordinateSystem=2e3,this._reversedDepth=!1}get reversedDepth(){return this._reversedDepth}copy(e,t){return super.copy(e,t),this.matrixWorldInverse.copy(e.matrixWorldInverse),this.projectionMatrix.copy(e.projectionMatrix),this.projectionMatrixInverse.copy(e.projectionMatrixInverse),this.coordinateSystem=e.coordinateSystem,this}getWorldDirection(e){return super.getWorldDirection(e).negate()}updateMatrixWorld(e){super.updateMatrixWorld(e),this.matrixWorld.decompose(Xr,qr,pn),pn.x===1&&pn.y===1&&pn.z===1?this.matrixWorldInverse.copy(this.matrixWorld).invert():this.matrixWorldInverse.compose(Xr,qr,pn.set(1,1,1)).invert()}updateWorldMatrix(e,t,i=!1){super.updateWorldMatrix(e,t,i),this.matrixWorld.decompose(Xr,qr,pn),pn.x===1&&pn.y===1&&pn.z===1?this.matrixWorldInverse.copy(this.matrixWorld).invert():this.matrixWorldInverse.compose(Xr,qr,pn.set(1,1,1)).invert()}clone(){return new this.constructor().copy(this)}}const zn=new z,Eo=new ue,bo=new ue;class an extends Pl{constructor(e=50,t=1,i=.1,r=2e3){super(),this.isPerspectiveCamera=!0,this.type="PerspectiveCamera",this.fov=e,this.zoom=1,this.near=i,this.far=r,this.focus=10,this.aspect=t,this.view=null,this.filmGauge=35,this.filmOffset=0,this.updateProjectionMatrix()}copy(e,t){return super.copy(e,t),this.fov=e.fov,this.zoom=e.zoom,this.near=e.near,this.far=e.far,this.focus=e.focus,this.aspect=e.aspect,this.view=e.view===null?null:Object.assign({},e.view),this.filmGauge=e.filmGauge,this.filmOffset=e.filmOffset,this}setFocalLength(e){const t=.5*this.getFilmHeight()/e;this.fov=lr*2*Math.atan(t),this.updateProjectionMatrix()}getFocalLength(){const e=Math.tan(er*.5*this.fov);return .5*this.getFilmHeight()/e}getEffectiveFOV(){return lr*2*Math.atan(Math.tan(er*.5*this.fov)/this.zoom)}getFilmWidth(){return this.filmGauge*Math.min(this.aspect,1)}getFilmHeight(){return this.filmGauge/Math.max(this.aspect,1)}getViewBounds(e,t,i){zn.set(-1,-1,.5).applyMatrix4(this.projectionMatrixInverse),t.set(zn.x,zn.y).multiplyScalar(-e/zn.z),zn.set(1,1,.5).applyMatrix4(this.projectionMatrixInverse),i.set(zn.x,zn.y).multiplyScalar(-e/zn.z)}getViewSize(e,t){return this.getViewBounds(e,Eo,bo),t.subVectors(bo,Eo)}setViewOffset(e,t,i,r,s,a){this.aspect=e/t,this.view===null&&(this.view={enabled:!0,fullWidth:1,fullHeight:1,offsetX:0,offsetY:0,width:1,height:1}),this.view.enabled=!0,this.view.fullWidth=e,this.view.fullHeight=t,this.view.offsetX=i,this.view.offsetY=r,this.view.width=s,this.view.height=a,this.updateProjectionMatrix()}clearViewOffset(){this.view!==null&&(this.view.enabled=!1),this.updateProjectionMatrix()}updateProjectionMatrix(){const e=this.near;let t=e*Math.tan(er*.5*this.fov)/this.zoom,i=2*t,r=this.aspect*i,s=-.5*r;const a=this.view;if(this.view!==null&&this.view.enabled){const u=a.fullWidth,l=a.fullHeight;s+=a.offsetX*r/u,t-=a.offsetY*i/l,r*=a.width/u,i*=a.height/l}const o=this.filmOffset;o!==0&&(s+=e*o/this.getFilmWidth()),this.projectionMatrix.makePerspective(s,s+r,t,t-i,e,this.far,this.coordinateSystem,this.reversedDepth),this.projectionMatrixInverse.copy(this.projectionMatrix).invert()}toJSON(e){const t=super.toJSON(e);return t.object.fov=this.fov,t.object.zoom=this.zoom,t.object.near=this.near,t.object.far=this.far,t.object.focus=this.focus,t.object.aspect=this.aspect,this.view!==null&&(t.object.view=Object.assign({},this.view)),t.object.filmGauge=this.filmGauge,t.object.filmOffset=this.filmOffset,t}}class Cu extends Cl{constructor(){super(new an(90,1,.5,500)),this.isPointLightShadow=!0}}class Ws extends Ta{constructor(e,t,i=0,r=2){super(e,t),this.isPointLight=!0,this.type="PointLight",this.distance=i,this.decay=r,this.shadow=new Cu}get power(){return this.intensity*4*Math.PI}set power(e){this.intensity=e/(4*Math.PI)}dispose(){super.dispose(),this.shadow.dispose()}copy(e,t){return super.copy(e,t),this.distance=e.distance,this.decay=e.decay,this.shadow=e.shadow.clone(),this}toJSON(e){const t=super.toJSON(e);return t.object.distance=this.distance,t.object.decay=this.decay,t.object.shadow=this.shadow.toJSON(),t}}class Ea extends Pl{constructor(e=-1,t=1,i=1,r=-1,s=.1,a=2e3){super(),this.isOrthographicCamera=!0,this.type="OrthographicCamera",this.zoom=1,this.view=null,this.left=e,this.right=t,this.top=i,this.bottom=r,this.near=s,this.far=a,this.updateProjectionMatrix()}copy(e,t){return super.copy(e,t),this.left=e.left,this.right=e.right,this.top=e.top,this.bottom=e.bottom,this.near=e.near,this.far=e.far,this.zoom=e.zoom,this.view=e.view===null?null:Object.assign({},e.view),this}setViewOffset(e,t,i,r,s,a){this.view===null&&(this.view={enabled:!0,fullWidth:1,fullHeight:1,offsetX:0,offsetY:0,width:1,height:1}),this.view.enabled=!0,this.view.fullWidth=e,this.view.fullHeight=t,this.view.offsetX=i,this.view.offsetY=r,this.view.width=s,this.view.height=a,this.updateProjectionMatrix()}clearViewOffset(){this.view!==null&&(this.view.enabled=!1),this.updateProjectionMatrix()}updateProjectionMatrix(){const e=(this.right-this.left)/(2*this.zoom),t=(this.top-this.bottom)/(2*this.zoom),i=(this.right+this.left)/2,r=(this.top+this.bottom)/2;let s=i-e,a=i+e,o=r+t,u=r-t;if(this.view!==null&&this.view.enabled){const l=(this.right-this.left)/this.view.fullWidth/this.zoom,c=(this.top-this.bottom)/this.view.fullHeight/this.zoom;s+=l*this.view.offsetX,a=s+l*this.view.width,o-=c*this.view.offsetY,u=o-c*this.view.height}this.projectionMatrix.makeOrthographic(s,a,o,u,this.near,this.far,this.coordinateSystem,this.reversedDepth),this.projectionMatrixInverse.copy(this.projectionMatrix).invert()}toJSON(e){const t=super.toJSON(e);return t.object.zoom=this.zoom,t.object.left=this.left,t.object.right=this.right,t.object.top=this.top,t.object.bottom=this.bottom,t.object.near=this.near,t.object.far=this.far,this.view!==null&&(t.object.view=Object.assign({},this.view)),t}}class Pu extends Cl{constructor(){super(new Ea(-5,5,5,-5,.5,500)),this.isDirectionalLightShadow=!0}}class Du extends Ta{constructor(e,t){super(e,t),this.isDirectionalLight=!0,this.type="DirectionalLight",this.position.copy(Rt.DEFAULT_UP),this.updateMatrix(),this.target=new Rt,this.shadow=new Pu}dispose(){super.dispose(),this.shadow.dispose()}copy(e){return super.copy(e),this.target=e.target.clone(),this.shadow=e.shadow.clone(),this}toJSON(e){const t=super.toJSON(e);return t.object.shadow=this.shadow.toJSON(),t.object.target=this.target.uuid,t}}class Lu extends Dt{constructor(){super(),this.isInstancedBufferGeometry=!0,this.type="InstancedBufferGeometry",this.instanceCount=1/0}copy(e){return super.copy(e),this.instanceCount=e.instanceCount,this}toJSON(){const e=super.toJSON();return e.instanceCount=this.instanceCount,e.isInstancedBufferGeometry=!0,e}}const Ei=-90,bi=1;class oa extends Rt{constructor(e,t,i){super(),this.type="CubeCamera",this.renderTarget=i,this.coordinateSystem=null,this.activeMipmapLevel=0;const r=new an(Ei,bi,e,t);r.layers=this.layers,this.add(r);const s=new an(Ei,bi,e,t);s.layers=this.layers,this.add(s);const a=new an(Ei,bi,e,t);a.layers=this.layers,this.add(a);const o=new an(Ei,bi,e,t);o.layers=this.layers,this.add(o);const u=new an(Ei,bi,e,t);u.layers=this.layers,this.add(u);const l=new an(Ei,bi,e,t);l.layers=this.layers,this.add(l)}updateCoordinateSystem(){const e=this.coordinateSystem,t=this.children.concat(),[i,r,s,a,o,u]=t;for(const l of t)this.remove(l);if(e===2e3)i.up.set(0,1,0),i.lookAt(1,0,0),r.up.set(0,1,0),r.lookAt(-1,0,0),s.up.set(0,0,-1),s.lookAt(0,1,0),a.up.set(0,0,1),a.lookAt(0,-1,0),o.up.set(0,1,0),o.lookAt(0,0,1),u.up.set(0,1,0),u.lookAt(0,0,-1);else if(e===2001)i.up.set(0,-1,0),i.lookAt(-1,0,0),r.up.set(0,-1,0),r.lookAt(1,0,0),s.up.set(0,0,1),s.lookAt(0,1,0),a.up.set(0,0,-1),a.lookAt(0,-1,0),o.up.set(0,-1,0),o.lookAt(0,0,1),u.up.set(0,-1,0),u.lookAt(0,0,-1);else throw new Error("THREE.CubeCamera.updateCoordinateSystem(): Invalid coordinate system: "+e);for(const l of t)this.add(l),l.updateMatrixWorld()}update(e,t){this.parent===null&&this.updateMatrixWorld();const{renderTarget:i,activeMipmapLevel:r}=this;this.coordinateSystem!==e.coordinateSystem&&(this.coordinateSystem=e.coordinateSystem,this.updateCoordinateSystem());const[s,a,o,u,l,c]=this.children,h=e.getRenderTarget(),f=e.getActiveCubeFace(),d=e.getActiveMipmapLevel(),p=e.xr.enabled;e.xr.enabled=!1;const _=i.texture.mipmapsAutoUpdate;i.texture.mipmapsAutoUpdate=!1;let m=!1;e.isWebGLRenderer===!0?m=e.state.buffers.depth.getReversed():m=e.reversedDepthBuffer,e.setRenderTarget(i,0,r),m&&e.autoClear===!1&&e.clearDepth(),e.render(t,s),e.setRenderTarget(i,1,r),m&&e.autoClear===!1&&e.clearDepth(),e.render(t,a),e.setRenderTarget(i,2,r),m&&e.autoClear===!1&&e.clearDepth(),e.render(t,o),e.setRenderTarget(i,3,r),m&&e.autoClear===!1&&e.clearDepth(),e.render(t,u),e.setRenderTarget(i,4,r),m&&e.autoClear===!1&&e.clearDepth(),e.render(t,l),i.texture.mipmapsAutoUpdate=_,e.setRenderTarget(i,5,r),m&&e.autoClear===!1&&e.clearDepth(),e.render(t,c),e.setRenderTarget(h,f,d),e.xr.enabled=p,i.texture.needsPMREMUpdate=!0}}class Nu extends an{constructor(e=[]){super(),this.isArrayCamera=!0,this.isMultiViewCamera=!1,this.cameras=e,this.perCameraFrustumCulled=!1}}class Iu{constructor(){this._previousTime=0,this._currentTime=0,this._startTime=performance.now(),this._delta=0,this._elapsed=0,this._timescale=1,this._document=null,this._pageVisibilityHandler=null}connect(e){this._document=e,e.hidden!==void 0&&(this._pageVisibilityHandler=Uu.bind(this),e.addEventListener("visibilitychange",this._pageVisibilityHandler,!1))}disconnect(){this._pageVisibilityHandler!==null&&(this._document.removeEventListener("visibilitychange",this._pageVisibilityHandler),this._pageVisibilityHandler=null),this._document=null}getDelta(){return this._delta/1e3}getElapsed(){return this._elapsed/1e3}getTimescale(){return this._timescale}setTimescale(e){return this._timescale=e,this}reset(){return this._currentTime=performance.now()-this._startTime,this}dispose(){this.disconnect()}update(e){return this._pageVisibilityHandler!==null&&this._document.hidden===!0?this._delta=0:(this._previousTime=this._currentTime,this._currentTime=(e!==void 0?e:performance.now())-this._startTime,this._delta=(this._currentTime-this._previousTime)*this._timescale,this._elapsed+=this._delta),this}}function Uu(){this._document.hidden===!1&&this.reset()}function Ao(n,e,t,i){const r=Fu(i);switch(t){case 1021:return n*e;case 1028:return n*e/r.components*r.byteLength;case 1029:return n*e/r.components*r.byteLength;case 1030:return n*e*2/r.components*r.byteLength;case 1031:return n*e*2/r.components*r.byteLength;case 1022:return n*e*3/r.components*r.byteLength;case 1023:return n*e*4/r.components*r.byteLength;case 1033:return n*e*4/r.components*r.byteLength;case 33776:case 33777:return Math.floor((n+3)/4)*Math.floor((e+3)/4)*8;case 33778:case 33779:return Math.floor((n+3)/4)*Math.floor((e+3)/4)*16;case 35841:case 35843:return Math.max(n,16)*Math.max(e,8)/4;case 35840:case 35842:return Math.max(n,8)*Math.max(e,8)/2;case 36196:case 37492:case 37488:case 37489:return Math.floor((n+3)/4)*Math.floor((e+3)/4)*8;case 37496:case 37490:case 37491:return Math.floor((n+3)/4)*Math.floor((e+3)/4)*16;case 37808:return Math.floor((n+3)/4)*Math.floor((e+3)/4)*16;case 37809:return Math.floor((n+4)/5)*Math.floor((e+3)/4)*16;case 37810:return Math.floor((n+4)/5)*Math.floor((e+4)/5)*16;case 37811:return Math.floor((n+5)/6)*Math.floor((e+4)/5)*16;case 37812:return Math.floor((n+5)/6)*Math.floor((e+5)/6)*16;case 37813:return Math.floor((n+7)/8)*Math.floor((e+4)/5)*16;case 37814:return Math.floor((n+7)/8)*Math.floor((e+5)/6)*16;case 37815:return Math.floor((n+7)/8)*Math.floor((e+7)/8)*16;case 37816:return Math.floor((n+9)/10)*Math.floor((e+4)/5)*16;case 37817:return Math.floor((n+9)/10)*Math.floor((e+5)/6)*16;case 37818:return Math.floor((n+9)/10)*Math.floor((e+7)/8)*16;case 37819:return Math.floor((n+9)/10)*Math.floor((e+9)/10)*16;case 37820:return Math.floor((n+11)/12)*Math.floor((e+9)/10)*16;case 37821:return Math.floor((n+11)/12)*Math.floor((e+11)/12)*16;case 36492:case 36494:case 36495:return Math.ceil(n/4)*Math.ceil(e/4)*16;case 36283:case 36284:return Math.ceil(n/4)*Math.ceil(e/4)*8;case 36285:case 36286:return Math.ceil(n/4)*Math.ceil(e/4)*16}throw new Error(`Unable to determine texture byte length for ${t} format.`)}function Fu(n){switch(n){case 1009:case 1010:return{byteLength:1,components:1};case 1012:case 1011:case 1016:return{byteLength:2,components:1};case 1017:case 1018:return{byteLength:2,components:4};case 1014:case 1013:case 1015:return{byteLength:4,components:1};case 35902:case 35899:return{byteLength:4,components:3}}throw new Error(`THREE.TextureUtils: Unknown texture type ${n}.`)}typeof __THREE_DEVTOOLS__<"u"&&__THREE_DEVTOOLS__.dispatchEvent(new CustomEvent("register",{detail:{revision:ha}}));typeof window<"u"&&(window.__THREE__?qe("WARNING: Multiple instances of Three.js being imported."):window.__THREE__=ha);/**
 * @license
 * Copyright 2010-2026 Three.js Authors
 * SPDX-License-Identifier: MIT
 */function Dl(){let n=null,e=!1,t=null,i=null;function r(s,a){i=n.requestAnimationFrame(r),t(s,a)}return{start:function(){e!==!0&&t!==null&&n!==null&&(i=n.requestAnimationFrame(r),e=!0)},stop:function(){n!==null&&n.cancelAnimationFrame(i),e=!1},setAnimationLoop:function(s){t=s},setContext:function(s){n=s}}}function Ou(n){const e=new WeakMap;function t(o,u){const l=o.array,c=o.usage,h=l.byteLength,f=n.createBuffer();n.bindBuffer(u,f),n.bufferData(u,l,c),o.onUploadCallback();let d;if(l instanceof Float32Array)d=n.FLOAT;else if(typeof Float16Array<"u"&&l instanceof Float16Array)d=n.HALF_FLOAT;else if(l instanceof Uint16Array)o.isFloat16BufferAttribute?d=n.HALF_FLOAT:d=n.UNSIGNED_SHORT;else if(l instanceof Int16Array)d=n.SHORT;else if(l instanceof Uint32Array)d=n.UNSIGNED_INT;else if(l instanceof Int32Array)d=n.INT;else if(l instanceof Int8Array)d=n.BYTE;else if(l instanceof Uint8Array)d=n.UNSIGNED_BYTE;else if(l instanceof Uint8ClampedArray)d=n.UNSIGNED_BYTE;else throw new Error("THREE.WebGLAttributes: Unsupported buffer data format: "+l);return{buffer:f,type:d,bytesPerElement:l.BYTES_PER_ELEMENT,version:o.version,size:h}}function i(o,u,l){const c=u.array,h=u.updateRanges;if(n.bindBuffer(l,o),h.length===0)n.bufferSubData(l,0,c);else{h.sort((d,p)=>d.start-p.start);let f=0;for(let d=1;d<h.length;d++){const p=h[f],_=h[d];_.start<=p.start+p.count+1?p.count=Math.max(p.count,_.start+_.count-p.start):(++f,h[f]=_)}h.length=f+1;for(let d=0,p=h.length;d<p;d++){const _=h[d];n.bufferSubData(l,_.start*c.BYTES_PER_ELEMENT,c,_.start,_.count)}u.clearUpdateRanges()}u.onUploadCallback()}function r(o){return o.isInterleavedBufferAttribute&&(o=o.data),e.get(o)}function s(o){o.isInterleavedBufferAttribute&&(o=o.data);const u=e.get(o);u&&(n.deleteBuffer(u.buffer),e.delete(o))}function a(o,u){if(o.isInterleavedBufferAttribute&&(o=o.data),o.isGLBufferAttribute){const c=e.get(o);(!c||c.version<o.version)&&e.set(o,{buffer:o.buffer,type:o.type,bytesPerElement:o.elementSize,version:o.version});return}const l=e.get(o);if(l===void 0)e.set(o,t(o,u));else if(l.version<o.version){if(l.size!==o.array.byteLength)throw new Error("THREE.WebGLAttributes: The size of the buffer attribute's array buffer does not match the original size. Resizing buffer attributes is not supported.");i(l.buffer,o,u),l.version=o.version}}return{get:r,remove:s,update:a}}var Bu=`#ifdef USE_ALPHAHASH
	if ( diffuseColor.a < getAlphaHashThreshold( vPosition ) ) discard;
#endif`,zu=`#ifdef USE_ALPHAHASH
	const float ALPHA_HASH_SCALE = 0.05;
	float hash2D( vec2 value ) {
		return fract( 1.0e4 * sin( 17.0 * value.x + 0.1 * value.y ) * ( 0.1 + abs( sin( 13.0 * value.y + value.x ) ) ) );
	}
	float hash3D( vec3 value ) {
		return hash2D( vec2( hash2D( value.xy ), value.z ) );
	}
	float getAlphaHashThreshold( vec3 position ) {
		float maxDeriv = max(
			length( dFdx( position.xyz ) ),
			length( dFdy( position.xyz ) )
		);
		float pixScale = 1.0 / ( ALPHA_HASH_SCALE * maxDeriv );
		vec2 pixScales = vec2(
			exp2( floor( log2( pixScale ) ) ),
			exp2( ceil( log2( pixScale ) ) )
		);
		vec2 alpha = vec2(
			hash3D( floor( pixScales.x * position.xyz ) ),
			hash3D( floor( pixScales.y * position.xyz ) )
		);
		float lerpFactor = fract( log2( pixScale ) );
		float x = ( 1.0 - lerpFactor ) * alpha.x + lerpFactor * alpha.y;
		float a = min( lerpFactor, 1.0 - lerpFactor );
		vec3 cases = vec3(
			x * x / ( 2.0 * a * ( 1.0 - a ) ),
			( x - 0.5 * a ) / ( 1.0 - a ),
			1.0 - ( ( 1.0 - x ) * ( 1.0 - x ) / ( 2.0 * a * ( 1.0 - a ) ) )
		);
		float threshold = ( x < ( 1.0 - a ) )
			? ( ( x < a ) ? cases.x : cases.y )
			: cases.z;
		return clamp( threshold , 1.0e-6, 1.0 );
	}
#endif`,Gu=`#ifdef USE_ALPHAMAP
	diffuseColor.a *= texture2D( alphaMap, vAlphaMapUv ).g;
#endif`,ku=`#ifdef USE_ALPHAMAP
	uniform sampler2D alphaMap;
#endif`,Hu=`#ifdef USE_ALPHATEST
	#ifdef ALPHA_TO_COVERAGE
	diffuseColor.a = smoothstep( alphaTest, alphaTest + fwidth( diffuseColor.a ), diffuseColor.a );
	if ( diffuseColor.a == 0.0 ) discard;
	#else
	if ( diffuseColor.a < alphaTest ) discard;
	#endif
#endif`,Vu=`#ifdef USE_ALPHATEST
	uniform float alphaTest;
#endif`,Wu=`#ifdef USE_AOMAP
	float ambientOcclusion = ( texture2D( aoMap, vAoMapUv ).r - 1.0 ) * aoMapIntensity + 1.0;
	reflectedLight.indirectDiffuse *= ambientOcclusion;
	#if defined( USE_CLEARCOAT ) 
		clearcoatSpecularIndirect *= ambientOcclusion;
	#endif
	#if defined( USE_SHEEN ) 
		sheenSpecularIndirect *= ambientOcclusion;
	#endif
	#if defined( USE_ENVMAP ) && defined( STANDARD )
		float dotNV = saturate( dot( geometryNormal, geometryViewDir ) );
		reflectedLight.indirectSpecular *= computeSpecularOcclusion( dotNV, ambientOcclusion, material.roughness );
	#endif
#endif`,Xu=`#ifdef USE_AOMAP
	uniform sampler2D aoMap;
	uniform float aoMapIntensity;
#endif`,qu=`#ifdef USE_BATCHING
	#if ! defined( GL_ANGLE_multi_draw )
	#define gl_DrawID _gl_DrawID
	uniform int _gl_DrawID;
	#endif
	uniform highp sampler2D batchingTexture;
	uniform highp usampler2D batchingIdTexture;
	mat4 getBatchingMatrix( const in float i ) {
		int size = textureSize( batchingTexture, 0 ).x;
		int j = int( i ) * 4;
		int x = j % size;
		int y = j / size;
		vec4 v1 = texelFetch( batchingTexture, ivec2( x, y ), 0 );
		vec4 v2 = texelFetch( batchingTexture, ivec2( x + 1, y ), 0 );
		vec4 v3 = texelFetch( batchingTexture, ivec2( x + 2, y ), 0 );
		vec4 v4 = texelFetch( batchingTexture, ivec2( x + 3, y ), 0 );
		return mat4( v1, v2, v3, v4 );
	}
	float getIndirectIndex( const in int i ) {
		int size = textureSize( batchingIdTexture, 0 ).x;
		int x = i % size;
		int y = i / size;
		return float( texelFetch( batchingIdTexture, ivec2( x, y ), 0 ).r );
	}
#endif
#ifdef USE_BATCHING_COLOR
	uniform sampler2D batchingColorTexture;
	vec4 getBatchingColor( const in float i ) {
		int size = textureSize( batchingColorTexture, 0 ).x;
		int j = int( i );
		int x = j % size;
		int y = j / size;
		return texelFetch( batchingColorTexture, ivec2( x, y ), 0 );
	}
#endif`,Yu=`#ifdef USE_BATCHING
	mat4 batchingMatrix = getBatchingMatrix( getIndirectIndex( gl_DrawID ) );
#endif`,Zu=`vec3 transformed = vec3( position );
#ifdef USE_ALPHAHASH
	vPosition = vec3( position );
#endif`,Ku=`vec3 objectNormal = vec3( normal );
#ifdef USE_TANGENT
	vec3 objectTangent = vec3( tangent.xyz );
#endif`,Ju=`float G_BlinnPhong_Implicit( ) {
	return 0.25;
}
float D_BlinnPhong( const in float shininess, const in float dotNH ) {
	return RECIPROCAL_PI * ( shininess * 0.5 + 1.0 ) * pow( dotNH, shininess );
}
vec3 BRDF_BlinnPhong( const in vec3 lightDir, const in vec3 viewDir, const in vec3 normal, const in vec3 specularColor, const in float shininess ) {
	vec3 halfDir = normalize( lightDir + viewDir );
	float dotNH = saturate( dot( normal, halfDir ) );
	float dotVH = saturate( dot( viewDir, halfDir ) );
	vec3 F = F_Schlick( specularColor, 1.0, dotVH );
	float G = G_BlinnPhong_Implicit( );
	float D = D_BlinnPhong( shininess, dotNH );
	return F * ( G * D );
} // validated`,$u=`#ifdef USE_IRIDESCENCE
	const mat3 XYZ_TO_REC709 = mat3(
		 3.2404542, -0.9692660,  0.0556434,
		-1.5371385,  1.8760108, -0.2040259,
		-0.4985314,  0.0415560,  1.0572252
	);
	vec3 Fresnel0ToIor( vec3 fresnel0 ) {
		vec3 sqrtF0 = sqrt( fresnel0 );
		return ( vec3( 1.0 ) + sqrtF0 ) / ( vec3( 1.0 ) - sqrtF0 );
	}
	vec3 IorToFresnel0( vec3 transmittedIor, float incidentIor ) {
		return pow2( ( transmittedIor - vec3( incidentIor ) ) / ( transmittedIor + vec3( incidentIor ) ) );
	}
	float IorToFresnel0( float transmittedIor, float incidentIor ) {
		return pow2( ( transmittedIor - incidentIor ) / ( transmittedIor + incidentIor ));
	}
	vec3 evalSensitivity( float OPD, vec3 shift ) {
		float phase = 2.0 * PI * OPD * 1.0e-9;
		vec3 val = vec3( 5.4856e-13, 4.4201e-13, 5.2481e-13 );
		vec3 pos = vec3( 1.6810e+06, 1.7953e+06, 2.2084e+06 );
		vec3 var = vec3( 4.3278e+09, 9.3046e+09, 6.6121e+09 );
		vec3 xyz = val * sqrt( 2.0 * PI * var ) * cos( pos * phase + shift ) * exp( - pow2( phase ) * var );
		xyz.x += 9.7470e-14 * sqrt( 2.0 * PI * 4.5282e+09 ) * cos( 2.2399e+06 * phase + shift[ 0 ] ) * exp( - 4.5282e+09 * pow2( phase ) );
		xyz /= 1.0685e-7;
		vec3 rgb = XYZ_TO_REC709 * xyz;
		return rgb;
	}
	vec3 evalIridescence( float outsideIOR, float eta2, float cosTheta1, float thinFilmThickness, vec3 baseF0 ) {
		vec3 I;
		float iridescenceIOR = mix( outsideIOR, eta2, smoothstep( 0.0, 0.03, thinFilmThickness ) );
		float sinTheta2Sq = pow2( outsideIOR / iridescenceIOR ) * ( 1.0 - pow2( cosTheta1 ) );
		float cosTheta2Sq = 1.0 - sinTheta2Sq;
		if ( cosTheta2Sq < 0.0 ) {
			return vec3( 1.0 );
		}
		float cosTheta2 = sqrt( cosTheta2Sq );
		float R0 = IorToFresnel0( iridescenceIOR, outsideIOR );
		float R12 = F_Schlick( R0, 1.0, cosTheta1 );
		float T121 = 1.0 - R12;
		float phi12 = 0.0;
		if ( iridescenceIOR < outsideIOR ) phi12 = PI;
		float phi21 = PI - phi12;
		vec3 baseIOR = Fresnel0ToIor( clamp( baseF0, 0.0, 0.9999 ) );		vec3 R1 = IorToFresnel0( baseIOR, iridescenceIOR );
		vec3 R23 = F_Schlick( R1, 1.0, cosTheta2 );
		vec3 phi23 = vec3( 0.0 );
		if ( baseIOR[ 0 ] < iridescenceIOR ) phi23[ 0 ] = PI;
		if ( baseIOR[ 1 ] < iridescenceIOR ) phi23[ 1 ] = PI;
		if ( baseIOR[ 2 ] < iridescenceIOR ) phi23[ 2 ] = PI;
		float OPD = 2.0 * iridescenceIOR * thinFilmThickness * cosTheta2;
		vec3 phi = vec3( phi21 ) + phi23;
		vec3 R123 = clamp( R12 * R23, 1e-5, 0.9999 );
		vec3 r123 = sqrt( R123 );
		vec3 Rs = pow2( T121 ) * R23 / ( vec3( 1.0 ) - R123 );
		vec3 C0 = R12 + Rs;
		I = C0;
		vec3 Cm = Rs - T121;
		for ( int m = 1; m <= 2; ++ m ) {
			Cm *= r123;
			vec3 Sm = 2.0 * evalSensitivity( float( m ) * OPD, float( m ) * phi );
			I += Cm * Sm;
		}
		return max( I, vec3( 0.0 ) );
	}
#endif`,Qu=`#ifdef USE_BUMPMAP
	uniform sampler2D bumpMap;
	uniform float bumpScale;
	vec2 dHdxy_fwd() {
		vec2 dSTdx = dFdx( vBumpMapUv );
		vec2 dSTdy = dFdy( vBumpMapUv );
		float Hll = bumpScale * texture2D( bumpMap, vBumpMapUv ).x;
		float dBx = bumpScale * texture2D( bumpMap, vBumpMapUv + dSTdx ).x - Hll;
		float dBy = bumpScale * texture2D( bumpMap, vBumpMapUv + dSTdy ).x - Hll;
		return vec2( dBx, dBy );
	}
	vec3 perturbNormalArb( vec3 surf_pos, vec3 surf_norm, vec2 dHdxy, float faceDirection ) {
		vec3 vSigmaX = normalize( dFdx( surf_pos.xyz ) );
		vec3 vSigmaY = normalize( dFdy( surf_pos.xyz ) );
		vec3 vN = surf_norm;
		vec3 R1 = cross( vSigmaY, vN );
		vec3 R2 = cross( vN, vSigmaX );
		float fDet = dot( vSigmaX, R1 ) * faceDirection;
		vec3 vGrad = sign( fDet ) * ( dHdxy.x * R1 + dHdxy.y * R2 );
		return normalize( abs( fDet ) * surf_norm - vGrad );
	}
#endif`,ju=`#if NUM_CLIPPING_PLANES > 0
	vec4 plane;
	#ifdef ALPHA_TO_COVERAGE
		float distanceToPlane, distanceGradient;
		float clipOpacity = 1.0;
		#pragma unroll_loop_start
		for ( int i = 0; i < UNION_CLIPPING_PLANES; i ++ ) {
			plane = clippingPlanes[ i ];
			distanceToPlane = - dot( vClipPosition, plane.xyz ) + plane.w;
			distanceGradient = fwidth( distanceToPlane ) / 2.0;
			clipOpacity *= smoothstep( - distanceGradient, distanceGradient, distanceToPlane );
			if ( clipOpacity == 0.0 ) discard;
		}
		#pragma unroll_loop_end
		#if UNION_CLIPPING_PLANES < NUM_CLIPPING_PLANES
			float unionClipOpacity = 1.0;
			#pragma unroll_loop_start
			for ( int i = UNION_CLIPPING_PLANES; i < NUM_CLIPPING_PLANES; i ++ ) {
				plane = clippingPlanes[ i ];
				distanceToPlane = - dot( vClipPosition, plane.xyz ) + plane.w;
				distanceGradient = fwidth( distanceToPlane ) / 2.0;
				unionClipOpacity *= 1.0 - smoothstep( - distanceGradient, distanceGradient, distanceToPlane );
			}
			#pragma unroll_loop_end
			clipOpacity *= 1.0 - unionClipOpacity;
		#endif
		diffuseColor.a *= clipOpacity;
		if ( diffuseColor.a == 0.0 ) discard;
	#else
		#pragma unroll_loop_start
		for ( int i = 0; i < UNION_CLIPPING_PLANES; i ++ ) {
			plane = clippingPlanes[ i ];
			if ( dot( vClipPosition, plane.xyz ) > plane.w ) discard;
		}
		#pragma unroll_loop_end
		#if UNION_CLIPPING_PLANES < NUM_CLIPPING_PLANES
			bool clipped = true;
			#pragma unroll_loop_start
			for ( int i = UNION_CLIPPING_PLANES; i < NUM_CLIPPING_PLANES; i ++ ) {
				plane = clippingPlanes[ i ];
				clipped = ( dot( vClipPosition, plane.xyz ) > plane.w ) && clipped;
			}
			#pragma unroll_loop_end
			if ( clipped ) discard;
		#endif
	#endif
#endif`,ef=`#if NUM_CLIPPING_PLANES > 0
	varying vec3 vClipPosition;
	uniform vec4 clippingPlanes[ NUM_CLIPPING_PLANES ];
#endif`,tf=`#if NUM_CLIPPING_PLANES > 0
	varying vec3 vClipPosition;
#endif`,nf=`#if NUM_CLIPPING_PLANES > 0
	vClipPosition = - mvPosition.xyz;
#endif`,rf=`#if defined( USE_COLOR ) || defined( USE_COLOR_ALPHA )
	diffuseColor *= vColor;
#endif`,sf=`#if defined( USE_COLOR ) || defined( USE_COLOR_ALPHA )
	varying vec4 vColor;
#endif`,af=`#if defined( USE_COLOR ) || defined( USE_COLOR_ALPHA ) || defined( USE_INSTANCING_COLOR ) || defined( USE_BATCHING_COLOR )
	varying vec4 vColor;
#endif`,of=`#if defined( USE_COLOR ) || defined( USE_COLOR_ALPHA ) || defined( USE_INSTANCING_COLOR ) || defined( USE_BATCHING_COLOR )
	vColor = vec4( 1.0 );
#endif
#ifdef USE_COLOR_ALPHA
	vColor *= color;
#elif defined( USE_COLOR )
	vColor.rgb *= color;
#endif
#ifdef USE_INSTANCING_COLOR
	vColor.rgb *= instanceColor.rgb;
#endif
#ifdef USE_BATCHING_COLOR
	vColor *= getBatchingColor( getIndirectIndex( gl_DrawID ) );
#endif`,lf=`#define PI 3.141592653589793
#define PI2 6.283185307179586
#define PI_HALF 1.5707963267948966
#define RECIPROCAL_PI 0.3183098861837907
#define RECIPROCAL_PI2 0.15915494309189535
#define EPSILON 1e-6
#ifndef saturate
#define saturate( a ) clamp( a, 0.0, 1.0 )
#endif
#define whiteComplement( a ) ( 1.0 - saturate( a ) )
float pow2( const in float x ) { return x*x; }
vec3 pow2( const in vec3 x ) { return x*x; }
float pow3( const in float x ) { return x*x*x; }
float pow4( const in float x ) { float x2 = x*x; return x2*x2; }
float max3( const in vec3 v ) { return max( max( v.x, v.y ), v.z ); }
float average( const in vec3 v ) { return dot( v, vec3( 0.3333333 ) ); }
highp float rand( const in vec2 uv ) {
	const highp float a = 12.9898, b = 78.233, c = 43758.5453;
	highp float dt = dot( uv.xy, vec2( a,b ) ), sn = mod( dt, PI );
	return fract( sin( sn ) * c );
}
#ifdef HIGH_PRECISION
	float precisionSafeLength( vec3 v ) { return length( v ); }
#else
	float precisionSafeLength( vec3 v ) {
		float maxComponent = max3( abs( v ) );
		return length( v / maxComponent ) * maxComponent;
	}
#endif
struct IncidentLight {
	vec3 color;
	vec3 direction;
	bool visible;
};
struct ReflectedLight {
	vec3 directDiffuse;
	vec3 directSpecular;
	vec3 indirectDiffuse;
	vec3 indirectSpecular;
};
#ifdef USE_ALPHAHASH
	varying vec3 vPosition;
#endif
vec3 transformDirection( in vec3 dir, in mat4 matrix ) {
	return normalize( ( matrix * vec4( dir, 0.0 ) ).xyz );
}
#define inverseTransformDirection transformDirectionByInverseViewMatrix
vec3 transformNormalByInverseViewMatrix( in vec3 normal, in mat4 viewMatrix ) {
	return normalize( ( vec4( normal, 0.0 ) * viewMatrix ).xyz );
}
vec3 transformDirectionByInverseViewMatrix( in vec3 dir, in mat4 viewMatrix ) {
	return normalize( ( vec4( dir, 0.0 ) * viewMatrix ).xyz );
}
bool isPerspectiveMatrix( mat4 m ) {
	return m[ 2 ][ 3 ] == - 1.0;
}
vec2 equirectUv( in vec3 dir ) {
	float u = atan( dir.z, dir.x ) * RECIPROCAL_PI2 + 0.5;
	float v = asin( clamp( dir.y, - 1.0, 1.0 ) ) * RECIPROCAL_PI + 0.5;
	return vec2( u, v );
}
vec3 BRDF_Lambert( const in vec3 diffuseColor ) {
	return RECIPROCAL_PI * diffuseColor;
}
vec3 F_Schlick( const in vec3 f0, const in float f90, const in float dotVH ) {
	float fresnel = exp2( ( - 5.55473 * dotVH - 6.98316 ) * dotVH );
	return f0 * ( 1.0 - fresnel ) + ( f90 * fresnel );
}
float F_Schlick( const in float f0, const in float f90, const in float dotVH ) {
	float fresnel = exp2( ( - 5.55473 * dotVH - 6.98316 ) * dotVH );
	return f0 * ( 1.0 - fresnel ) + ( f90 * fresnel );
} // validated`,cf=`vec3 transformedNormal = objectNormal;
#ifdef USE_TANGENT
	vec3 transformedTangent = objectTangent;
#endif
#ifdef USE_BATCHING
	mat3 bm = mat3( batchingMatrix );
	transformedNormal /= vec3( dot( bm[ 0 ], bm[ 0 ] ), dot( bm[ 1 ], bm[ 1 ] ), dot( bm[ 2 ], bm[ 2 ] ) );
	transformedNormal = bm * transformedNormal;
	#ifdef USE_TANGENT
		transformedTangent = bm * transformedTangent;
	#endif
#endif
#ifdef USE_INSTANCING
	mat3 im = mat3( instanceMatrix );
	transformedNormal /= vec3( dot( im[ 0 ], im[ 0 ] ), dot( im[ 1 ], im[ 1 ] ), dot( im[ 2 ], im[ 2 ] ) );
	transformedNormal = im * transformedNormal;
	#ifdef USE_TANGENT
		transformedTangent = im * transformedTangent;
	#endif
#endif
transformedNormal = normalMatrix * transformedNormal;
#ifdef FLIP_SIDED
	transformedNormal = - transformedNormal;
#endif
#ifdef USE_TANGENT
	transformedTangent = ( modelViewMatrix * vec4( transformedTangent, 0.0 ) ).xyz;
#endif`,uf=`#ifdef USE_DISPLACEMENTMAP
	uniform sampler2D displacementMap;
	uniform float displacementScale;
	uniform float displacementBias;
#endif`,ff=`#ifdef USE_DISPLACEMENTMAP
	transformed += normalize( objectNormal ) * ( texture2D( displacementMap, vDisplacementMapUv ).x * displacementScale + displacementBias );
#endif`,hf=`#ifdef USE_EMISSIVEMAP
	vec4 emissiveColor = texture2D( emissiveMap, vEmissiveMapUv );
	#ifdef DECODE_VIDEO_TEXTURE_EMISSIVE
		emissiveColor = sRGBTransferEOTF( emissiveColor );
	#endif
	totalEmissiveRadiance *= emissiveColor.rgb;
#endif`,df=`#ifdef USE_EMISSIVEMAP
	uniform sampler2D emissiveMap;
#endif`,pf="gl_FragColor = linearToOutputTexel( gl_FragColor );",mf=`vec4 LinearTransferOETF( in vec4 value ) {
	return value;
}
vec4 sRGBTransferEOTF( in vec4 value ) {
	return vec4( mix( pow( value.rgb * 0.9478672986 + vec3( 0.0521327014 ), vec3( 2.4 ) ), value.rgb * 0.0773993808, vec3( lessThanEqual( value.rgb, vec3( 0.04045 ) ) ) ), value.a );
}
vec4 sRGBTransferOETF( in vec4 value ) {
	return vec4( mix( pow( value.rgb, vec3( 0.41666 ) ) * 1.055 - vec3( 0.055 ), value.rgb * 12.92, vec3( lessThanEqual( value.rgb, vec3( 0.0031308 ) ) ) ), value.a );
}`,gf=`#ifdef USE_ENVMAP
	#ifdef ENV_WORLDPOS
		vec3 cameraToFrag;
		if ( isOrthographic ) {
			cameraToFrag = normalize( vec3( - viewMatrix[ 0 ][ 2 ], - viewMatrix[ 1 ][ 2 ], - viewMatrix[ 2 ][ 2 ] ) );
		} else {
			cameraToFrag = normalize( vWorldPosition - cameraPosition );
		}
		vec3 worldNormal = transformNormalByInverseViewMatrix( normal, viewMatrix );
		#ifdef ENVMAP_MODE_REFLECTION
			vec3 reflectVec = reflect( cameraToFrag, worldNormal );
		#else
			vec3 reflectVec = refract( cameraToFrag, worldNormal, refractionRatio );
		#endif
	#else
		vec3 reflectVec = vReflect;
	#endif
	#ifdef ENVMAP_TYPE_CUBE
		vec4 envColor = textureCube( envMap, envMapRotation * reflectVec );
		#ifdef ENVMAP_BLENDING_MULTIPLY
			outgoingLight = mix( outgoingLight, outgoingLight * envColor.xyz, specularStrength * reflectivity );
		#elif defined( ENVMAP_BLENDING_MIX )
			outgoingLight = mix( outgoingLight, envColor.xyz, specularStrength * reflectivity );
		#elif defined( ENVMAP_BLENDING_ADD )
			outgoingLight += envColor.xyz * specularStrength * reflectivity;
		#endif
	#endif
#endif`,_f=`#ifdef USE_ENVMAP
	uniform float envMapIntensity;
	uniform mat3 envMapRotation;
	uniform samplerCube envMap;
	#ifdef ENVMAP_TYPE_PMREM
		float roughnessToMip( const in float roughness ) {
			float r = clamp( roughness, 0.0, 1.0 );
			return ENVMAP_MAX_LOD * r * ( 2.0 - r );
		}
	#endif
#endif`,xf=`#ifdef USE_ENVMAP
	uniform float reflectivity;
	#if defined( USE_BUMPMAP ) || defined( USE_NORMALMAP ) || defined( PHONG ) || defined( LAMBERT )
		#define ENV_WORLDPOS
	#endif
	#ifdef ENV_WORLDPOS
		varying vec3 vWorldPosition;
		uniform float refractionRatio;
	#else
		varying vec3 vReflect;
	#endif
#endif`,vf=`#ifdef USE_ENVMAP
	#if defined( USE_BUMPMAP ) || defined( USE_NORMALMAP ) || defined( PHONG ) || defined( LAMBERT )
		#define ENV_WORLDPOS
	#endif
	#ifdef ENV_WORLDPOS
		
		varying vec3 vWorldPosition;
	#else
		varying vec3 vReflect;
		uniform float refractionRatio;
	#endif
#endif`,Sf=`#ifdef USE_ENVMAP
	#ifdef ENV_WORLDPOS
		vWorldPosition = worldPosition.xyz;
	#else
		vec3 cameraToVertex;
		if ( isOrthographic ) {
			cameraToVertex = normalize( vec3( - viewMatrix[ 0 ][ 2 ], - viewMatrix[ 1 ][ 2 ], - viewMatrix[ 2 ][ 2 ] ) );
		} else {
			cameraToVertex = normalize( worldPosition.xyz - cameraPosition );
		}
		vec3 worldNormal = transformNormalByInverseViewMatrix( transformedNormal, viewMatrix );
		#ifdef ENVMAP_MODE_REFLECTION
			vReflect = reflect( cameraToVertex, worldNormal );
		#else
			vReflect = refract( cameraToVertex, worldNormal, refractionRatio );
		#endif
	#endif
#endif`,Mf=`#ifdef USE_FOG
	vFogDepth = - mvPosition.z;
#endif`,yf=`#ifdef USE_FOG
	varying float vFogDepth;
#endif`,Tf=`#ifdef USE_FOG
	#ifdef FOG_EXP2
		float fogFactor = 1.0 - exp( - fogDensity * fogDensity * vFogDepth * vFogDepth );
	#else
		float fogFactor = smoothstep( fogNear, fogFar, vFogDepth );
	#endif
	gl_FragColor.rgb = mix( gl_FragColor.rgb, fogColor, fogFactor );
#endif`,Ef=`#ifdef USE_FOG
	uniform vec3 fogColor;
	varying float vFogDepth;
	#ifdef FOG_EXP2
		uniform float fogDensity;
	#else
		uniform float fogNear;
		uniform float fogFar;
	#endif
#endif`,bf=`#ifdef USE_GRADIENTMAP
	uniform sampler2D gradientMap;
#endif
vec3 getGradientIrradiance( vec3 normal, vec3 lightDirection ) {
	float dotNL = dot( normal, lightDirection );
	vec2 coord = vec2( dotNL * 0.5 + 0.5, 0.0 );
	#ifdef USE_GRADIENTMAP
		return vec3( texture2D( gradientMap, coord ).r );
	#else
		vec2 fw = fwidth( coord ) * 0.5;
		return mix( vec3( 0.7 ), vec3( 1.0 ), smoothstep( 0.7 - fw.x, 0.7 + fw.x, coord.x ) );
	#endif
}`,Af=`#ifdef USE_LIGHTMAP
	uniform sampler2D lightMap;
	uniform float lightMapIntensity;
#endif`,wf=`LambertMaterial material;
material.diffuseColor = diffuseColor.rgb;
material.specularStrength = specularStrength;`,Rf=`varying vec3 vViewPosition;
struct LambertMaterial {
	vec3 diffuseColor;
	float specularStrength;
};
void RE_Direct_Lambert( const in IncidentLight directLight, const in vec3 geometryPosition, const in vec3 geometryNormal, const in vec3 geometryViewDir, const in vec3 geometryClearcoatNormal, const in LambertMaterial material, inout ReflectedLight reflectedLight ) {
	float dotNL = saturate( dot( geometryNormal, directLight.direction ) );
	vec3 irradiance = dotNL * directLight.color;
	reflectedLight.directDiffuse += irradiance * BRDF_Lambert( material.diffuseColor );
}
void RE_IndirectDiffuse_Lambert( const in vec3 irradiance, const in vec3 geometryPosition, const in vec3 geometryNormal, const in vec3 geometryViewDir, const in vec3 geometryClearcoatNormal, const in LambertMaterial material, inout ReflectedLight reflectedLight ) {
	reflectedLight.indirectDiffuse += irradiance * BRDF_Lambert( material.diffuseColor );
}
#define RE_Direct				RE_Direct_Lambert
#define RE_IndirectDiffuse		RE_IndirectDiffuse_Lambert`,Cf=`uniform bool receiveShadow;
uniform vec3 ambientLightColor;
#if defined( USE_LIGHT_PROBES )
	uniform vec3 lightProbe[ 9 ];
#endif
vec3 shGetIrradianceAt( in vec3 normal, in vec3 shCoefficients[ 9 ] ) {
	float x = normal.x, y = normal.y, z = normal.z;
	vec3 result = shCoefficients[ 0 ] * 0.886227;
	result += shCoefficients[ 1 ] * 2.0 * 0.511664 * y;
	result += shCoefficients[ 2 ] * 2.0 * 0.511664 * z;
	result += shCoefficients[ 3 ] * 2.0 * 0.511664 * x;
	result += shCoefficients[ 4 ] * 2.0 * 0.429043 * x * y;
	result += shCoefficients[ 5 ] * 2.0 * 0.429043 * y * z;
	result += shCoefficients[ 6 ] * ( 0.743125 * z * z - 0.247708 );
	result += shCoefficients[ 7 ] * 2.0 * 0.429043 * x * z;
	result += shCoefficients[ 8 ] * 0.429043 * ( x * x - y * y );
	return result;
}
vec3 getLightProbeIrradiance( const in vec3 lightProbe[ 9 ], const in vec3 normal ) {
	vec3 worldNormal = transformNormalByInverseViewMatrix( normal, viewMatrix );
	vec3 irradiance = shGetIrradianceAt( worldNormal, lightProbe );
	return irradiance;
}
vec3 getAmbientLightIrradiance( const in vec3 ambientLightColor ) {
	vec3 irradiance = ambientLightColor;
	return irradiance;
}
float getDistanceAttenuation( const in float lightDistance, const in float cutoffDistance, const in float decayExponent ) {
	float distanceFalloff = 1.0 / max( pow( lightDistance, decayExponent ), 0.01 );
	if ( cutoffDistance > 0.0 ) {
		distanceFalloff *= pow2( saturate( 1.0 - pow4( lightDistance / cutoffDistance ) ) );
	}
	return distanceFalloff;
}
float getSpotAttenuation( const in float coneCosine, const in float penumbraCosine, const in float angleCosine ) {
	return smoothstep( coneCosine, penumbraCosine, angleCosine );
}
#if NUM_SUN_LIGHTS > 0
	struct SunLight {
		vec3 direction;
		vec3 color;
	};
	uniform SunLight sunLights[ NUM_SUN_LIGHTS ];
	void getSunLightInfo( const in SunLight sunLight, out IncidentLight light ) {
		light.color = sunLight.color;
		light.direction = sunLight.direction;
		light.visible = true;
	}
#endif
#if NUM_DIR_LIGHTS > 0
	struct DirectionalLight {
		vec3 direction;
		vec3 color;
	};
	uniform DirectionalLight directionalLights[ NUM_DIR_LIGHTS ];
	void getDirectionalLightInfo( const in DirectionalLight directionalLight, out IncidentLight light ) {
		light.color = directionalLight.color;
		light.direction = directionalLight.direction;
		light.visible = true;
	}
#endif
#if NUM_POINT_LIGHTS > 0
	struct PointLight {
		vec3 position;
		vec3 color;
		float distance;
		float decay;
	};
	uniform PointLight pointLights[ NUM_POINT_LIGHTS ];
	void getPointLightInfo( const in PointLight pointLight, const in vec3 geometryPosition, out IncidentLight light ) {
		vec3 lVector = pointLight.position - geometryPosition;
		light.direction = normalize( lVector );
		float lightDistance = length( lVector );
		light.color = pointLight.color;
		light.color *= getDistanceAttenuation( lightDistance, pointLight.distance, pointLight.decay );
		light.visible = ( light.color != vec3( 0.0 ) );
	}
#endif
#if NUM_SPOT_LIGHTS > 0
	struct SpotLight {
		vec3 position;
		vec3 direction;
		vec3 color;
		float distance;
		float decay;
		float coneCos;
		float penumbraCos;
	};
	uniform SpotLight spotLights[ NUM_SPOT_LIGHTS ];
	void getSpotLightInfo( const in SpotLight spotLight, const in vec3 geometryPosition, out IncidentLight light ) {
		vec3 lVector = spotLight.position - geometryPosition;
		light.direction = normalize( lVector );
		float angleCos = dot( light.direction, spotLight.direction );
		float spotAttenuation = getSpotAttenuation( spotLight.coneCos, spotLight.penumbraCos, angleCos );
		if ( spotAttenuation > 0.0 ) {
			float lightDistance = length( lVector );
			light.color = spotLight.color * spotAttenuation;
			light.color *= getDistanceAttenuation( lightDistance, spotLight.distance, spotLight.decay );
			light.visible = ( light.color != vec3( 0.0 ) );
		} else {
			light.color = vec3( 0.0 );
			light.visible = false;
		}
	}
#endif
#if NUM_RECT_AREA_LIGHTS > 0
	struct RectAreaLight {
		vec3 color;
		vec3 position;
		vec3 halfWidth;
		vec3 halfHeight;
	};
	uniform sampler2D ltc_1;	uniform sampler2D ltc_2;
	uniform RectAreaLight rectAreaLights[ NUM_RECT_AREA_LIGHTS ];
#endif
#if NUM_HEMI_LIGHTS > 0
	struct HemisphereLight {
		vec3 direction;
		vec3 skyColor;
		vec3 groundColor;
	};
	uniform HemisphereLight hemisphereLights[ NUM_HEMI_LIGHTS ];
	vec3 getHemisphereLightIrradiance( const in HemisphereLight hemiLight, const in vec3 normal ) {
		float dotNL = dot( normal, hemiLight.direction );
		float hemiDiffuseWeight = 0.5 * dotNL + 0.5;
		vec3 irradiance = mix( hemiLight.groundColor, hemiLight.skyColor, hemiDiffuseWeight );
		return irradiance;
	}
#endif
#include <lightprobes_pars_fragment>`,Pf=`#ifdef USE_ENVMAP
	vec3 getIBLIrradiance( const in vec3 normal ) {
		#ifdef ENVMAP_TYPE_PMREM
			vec3 worldNormal = transformNormalByInverseViewMatrix( normal, viewMatrix );
			vec4 envMapColor = textureLod( envMap, envMapRotation * worldNormal, ENVMAP_MAX_LOD );
			return PI * envMapColor.rgb * envMapIntensity;
		#else
			return vec3( 0.0 );
		#endif
	}
	vec3 getIBLRadiance( const in vec3 viewDir, const in vec3 normal, const in float roughness ) {
		#ifdef ENVMAP_TYPE_PMREM
			vec3 reflectVec = reflect( - viewDir, normal );
			reflectVec = normalize( mix( reflectVec, normal, pow4( roughness ) ) );
			reflectVec = transformDirectionByInverseViewMatrix( reflectVec, viewMatrix );
			vec4 envMapColor = textureLod( envMap, envMapRotation * reflectVec, roughnessToMip( roughness ) );
			return envMapColor.rgb * envMapIntensity;
		#else
			return vec3( 0.0 );
		#endif
	}
	#ifdef USE_RETROREFLECTION
		vec3 getIBLRetroRadiance( const in vec3 viewDir, const in vec3 normal, const in float roughness ) {
			#ifdef ENVMAP_TYPE_PMREM
				vec3 retroVec = normalize( mix( viewDir, normal, pow4( roughness ) ) );
				retroVec = transformDirectionByInverseViewMatrix( retroVec, viewMatrix );
				vec4 envMapColor = textureLod( envMap, envMapRotation * retroVec, roughnessToMip( roughness ) );
				return envMapColor.rgb * envMapIntensity;
			#else
				return vec3( 0.0 );
			#endif
		}
	#endif
	#ifdef USE_ANISOTROPY
		vec3 getIBLAnisotropyRadiance( const in vec3 viewDir, const in vec3 normal, const in float roughness, const in vec3 bitangent, const in float anisotropy ) {
			#ifdef ENVMAP_TYPE_PMREM
				vec3 bentNormal = cross( bitangent, viewDir );
				bentNormal = normalize( cross( bentNormal, bitangent ) );
				bentNormal = normalize( mix( bentNormal, normal, pow2( pow2( 1.0 - anisotropy * ( 1.0 - roughness ) ) ) ) );
				return getIBLRadiance( viewDir, bentNormal, roughness );
			#else
				return vec3( 0.0 );
			#endif
		}
		#ifdef USE_RETROREFLECTION
			vec3 getIBLAnisotropyRetroRadiance( const in vec3 viewDir, const in vec3 normal, const in float roughness, const in vec3 bitangent, const in float anisotropy ) {
				#ifdef ENVMAP_TYPE_PMREM
					vec3 bentNormal = cross( bitangent, viewDir );
					bentNormal = normalize( cross( bentNormal, bitangent ) );
					bentNormal = normalize( mix( bentNormal, normal, pow2( pow2( 1.0 - anisotropy * ( 1.0 - roughness ) ) ) ) );
					return getIBLRetroRadiance( viewDir, bentNormal, roughness );
				#else
					return vec3( 0.0 );
				#endif
			}
		#endif
	#endif
#endif`,Df=`ToonMaterial material;
material.diffuseColor = diffuseColor.rgb;`,Lf=`varying vec3 vViewPosition;
struct ToonMaterial {
	vec3 diffuseColor;
};
void RE_Direct_Toon( const in IncidentLight directLight, const in vec3 geometryPosition, const in vec3 geometryNormal, const in vec3 geometryViewDir, const in vec3 geometryClearcoatNormal, const in ToonMaterial material, inout ReflectedLight reflectedLight ) {
	vec3 irradiance = getGradientIrradiance( geometryNormal, directLight.direction ) * directLight.color;
	reflectedLight.directDiffuse += irradiance * BRDF_Lambert( material.diffuseColor );
}
void RE_IndirectDiffuse_Toon( const in vec3 irradiance, const in vec3 geometryPosition, const in vec3 geometryNormal, const in vec3 geometryViewDir, const in vec3 geometryClearcoatNormal, const in ToonMaterial material, inout ReflectedLight reflectedLight ) {
	reflectedLight.indirectDiffuse += irradiance * BRDF_Lambert( material.diffuseColor );
}
#define RE_Direct				RE_Direct_Toon
#define RE_IndirectDiffuse		RE_IndirectDiffuse_Toon`,Nf=`BlinnPhongMaterial material;
material.diffuseColor = diffuseColor.rgb;
material.specularColor = specular;
material.specularShininess = shininess;
material.specularStrength = specularStrength;`,If=`varying vec3 vViewPosition;
struct BlinnPhongMaterial {
	vec3 diffuseColor;
	vec3 specularColor;
	float specularShininess;
	float specularStrength;
};
void RE_Direct_BlinnPhong( const in IncidentLight directLight, const in vec3 geometryPosition, const in vec3 geometryNormal, const in vec3 geometryViewDir, const in vec3 geometryClearcoatNormal, const in BlinnPhongMaterial material, inout ReflectedLight reflectedLight ) {
	float dotNL = saturate( dot( geometryNormal, directLight.direction ) );
	vec3 irradiance = dotNL * directLight.color;
	reflectedLight.directDiffuse += irradiance * BRDF_Lambert( material.diffuseColor );
	reflectedLight.directSpecular += irradiance * BRDF_BlinnPhong( directLight.direction, geometryViewDir, geometryNormal, material.specularColor, material.specularShininess ) * material.specularStrength;
}
void RE_IndirectDiffuse_BlinnPhong( const in vec3 irradiance, const in vec3 geometryPosition, const in vec3 geometryNormal, const in vec3 geometryViewDir, const in vec3 geometryClearcoatNormal, const in BlinnPhongMaterial material, inout ReflectedLight reflectedLight ) {
	reflectedLight.indirectDiffuse += irradiance * BRDF_Lambert( material.diffuseColor );
}
#define RE_Direct				RE_Direct_BlinnPhong
#define RE_IndirectDiffuse		RE_IndirectDiffuse_BlinnPhong`,Uf=`PhysicalMaterial material;
material.diffuseColor = diffuseColor.rgb;
material.diffuseContribution = diffuseColor.rgb * ( 1.0 - metalnessFactor );
material.metalness = metalnessFactor;
vec3 dxy = max( abs( dFdx( nonPerturbedNormal ) ), abs( dFdy( nonPerturbedNormal ) ) );
float geometryRoughness = max( max( dxy.x, dxy.y ), dxy.z );
material.roughness = max( roughnessFactor, 0.045 );
material.roughness += geometryRoughness;
material.roughness = min( material.roughness, 1.0 );
#ifdef USE_DIFFUSE_ROUGHNESS
	float diffuseRoughnessFactor = diffuseRoughness;
	#ifdef USE_DIFFUSE_ROUGHNESSMAP
		diffuseRoughnessFactor *= texture2D( diffuseRoughnessMap, vDiffuseRoughnessMapUv ).r;
	#endif
	material.diffuseRoughness = saturate( diffuseRoughnessFactor );
#endif
#ifdef IOR
	material.ior = ior;
	#ifdef USE_SPECULAR
		float specularIntensityFactor = specularIntensity;
		vec3 specularColorFactor = specularColor;
		#ifdef USE_SPECULAR_COLORMAP
			specularColorFactor *= texture2D( specularColorMap, vSpecularColorMapUv ).rgb;
		#endif
		#ifdef USE_SPECULAR_INTENSITYMAP
			specularIntensityFactor *= texture2D( specularIntensityMap, vSpecularIntensityMapUv ).a;
		#endif
		material.specularF90 = mix( specularIntensityFactor, 1.0, metalnessFactor );
	#else
		float specularIntensityFactor = 1.0;
		vec3 specularColorFactor = vec3( 1.0 );
		material.specularF90 = 1.0;
	#endif
	material.specularColor = min( pow2( ( material.ior - 1.0 ) / ( material.ior + 1.0 ) ) * specularColorFactor, vec3( 1.0 ) ) * specularIntensityFactor;
	material.specularColorBlended = mix( material.specularColor, diffuseColor.rgb, metalnessFactor );
#else
	material.specularColor = vec3( 0.04 );
	material.specularColorBlended = mix( material.specularColor, diffuseColor.rgb, metalnessFactor );
	material.specularF90 = 1.0;
#endif
#ifdef USE_CLEARCOAT
	material.clearcoat = clearcoat;
	material.clearcoatRoughness = clearcoatRoughness;
	material.clearcoatF0 = vec3( 0.04 );
	material.clearcoatF90 = 1.0;
	#ifdef USE_CLEARCOATMAP
		material.clearcoat *= texture2D( clearcoatMap, vClearcoatMapUv ).x;
	#endif
	#ifdef USE_CLEARCOAT_ROUGHNESSMAP
		material.clearcoatRoughness *= texture2D( clearcoatRoughnessMap, vClearcoatRoughnessMapUv ).y;
	#endif
	material.clearcoat = saturate( material.clearcoat );	material.clearcoatRoughness = max( material.clearcoatRoughness, 0.045 );
	material.clearcoatRoughness += geometryRoughness;
	material.clearcoatRoughness = min( material.clearcoatRoughness, 1.0 );
#endif
#ifdef USE_DISPERSION
	material.dispersion = dispersion;
#endif
#ifdef USE_RETROREFLECTION
	material.retroreflectivity = retroreflectivity;
#endif
#ifdef USE_IRIDESCENCE
	material.iridescence = iridescence;
	material.iridescenceIOR = iridescenceIOR;
	#ifdef USE_IRIDESCENCEMAP
		material.iridescence *= texture2D( iridescenceMap, vIridescenceMapUv ).r;
	#endif
	#ifdef USE_IRIDESCENCE_THICKNESSMAP
		material.iridescenceThickness = (iridescenceThicknessMaximum - iridescenceThicknessMinimum) * texture2D( iridescenceThicknessMap, vIridescenceThicknessMapUv ).g + iridescenceThicknessMinimum;
	#else
		material.iridescenceThickness = iridescenceThicknessMaximum;
	#endif
#endif
#ifdef USE_SHEEN
	material.sheenColor = sheenColor;
	#ifdef USE_SHEEN_COLORMAP
		material.sheenColor *= texture2D( sheenColorMap, vSheenColorMapUv ).rgb;
	#endif
	material.sheenRoughness = clamp( sheenRoughness, 0.0001, 1.0 );
	#ifdef USE_SHEEN_ROUGHNESSMAP
		material.sheenRoughness *= texture2D( sheenRoughnessMap, vSheenRoughnessMapUv ).a;
	#endif
#endif
#ifdef USE_ANISOTROPY
	#ifdef USE_ANISOTROPYMAP
		mat2 anisotropyMat = mat2( anisotropyVector.x, anisotropyVector.y, - anisotropyVector.y, anisotropyVector.x );
		vec3 anisotropyPolar = texture2D( anisotropyMap, vAnisotropyMapUv ).rgb;
		vec2 anisotropyV = anisotropyMat * normalize( 2.0 * anisotropyPolar.rg - vec2( 1.0 ) ) * anisotropyPolar.b;
	#else
		vec2 anisotropyV = anisotropyVector;
	#endif
	material.anisotropy = length( anisotropyV );
	if( material.anisotropy == 0.0 ) {
		anisotropyV = vec2( 1.0, 0.0 );
	} else {
		anisotropyV /= material.anisotropy;
		material.anisotropy = saturate( material.anisotropy );
	}
	material.alphaT = mix( pow2( material.roughness ), 1.0, pow2( material.anisotropy ) );
	material.anisotropyT = tbn[ 0 ] * anisotropyV.x + tbn[ 1 ] * anisotropyV.y;
	material.anisotropyB = tbn[ 1 ] * anisotropyV.x - tbn[ 0 ] * anisotropyV.y;
#endif`,Ff=`uniform sampler2D dfgLUT;
struct PhysicalMaterial {
	vec3 diffuseColor;
	vec3 diffuseContribution;
	vec3 specularColor;
	vec3 specularColorBlended;
	float roughness;
	float metalness;
	float specularF90;
	float dispersion;
	vec2 dfg;
	vec3 multiScatteringCompensation;
	#ifdef USE_DIFFUSE_ROUGHNESS
		float diffuseRoughness;
	#endif
	#ifdef USE_RETROREFLECTION
		float retroreflectivity;
	#endif
	#ifdef USE_CLEARCOAT
		float clearcoat;
		float clearcoatRoughness;
		vec3 clearcoatF0;
		float clearcoatF90;
	#endif
	#ifdef USE_IRIDESCENCE
		float iridescence;
		float iridescenceIOR;
		float iridescenceThickness;
		vec3 iridescenceFresnel;
		vec3 iridescenceF0Dielectric;
		vec3 iridescenceF0Metallic;
	#endif
	#ifdef USE_SHEEN
		vec3 sheenColor;
		float sheenRoughness;
	#endif
	#ifdef IOR
		float ior;
	#endif
	#ifdef USE_TRANSMISSION
		float transmission;
		float transmissionAlpha;
		float thickness;
		float attenuationDistance;
		vec3 attenuationColor;
	#endif
	#ifdef USE_ANISOTROPY
		float anisotropy;
		float alphaT;
		vec3 anisotropyT;
		vec3 anisotropyB;
	#endif
};
vec3 clearcoatSpecularDirect = vec3( 0.0 );
vec3 clearcoatSpecularIndirect = vec3( 0.0 );
vec3 sheenSpecularDirect = vec3( 0.0 );
vec3 sheenSpecularIndirect = vec3(0.0 );
vec3 Schlick_to_F0( const in vec3 f, const in float f90, const in float dotVH ) {
    float x = clamp( 1.0 - dotVH, 0.0, 1.0 );
    float x2 = x * x;
    float x5 = clamp( x * x2 * x2, 0.0, 0.9999 );
    return ( f - vec3( f90 ) * x5 ) / ( 1.0 - x5 );
}
#ifdef USE_DIFFUSE_ROUGHNESS
	const float EON_EPSILON = 1e-7;
	float FON_DirectionalAlbedo( const in float mu, const in float roughness, const in float A ) {
		float muComp = 1.0 - mu;
		float gOverPi = muComp * ( 0.0571085289 + muComp * ( 0.491881867 + muComp * ( - 0.332181442 + muComp * 0.0714429953 ) ) );
		return A * ( 1.0 + roughness * gOverPi );
	}
	vec3 BRDF_EON( const in vec3 lightDir, const in vec3 viewDir, const in vec3 normal, const in vec3 diffuseColor, const in float roughness ) {
		vec3 rho = saturate( diffuseColor );
		if ( roughness <= EON_EPSILON ) return BRDF_Lambert( rho );
		float dotNL = saturate( dot( normal, lightDir ) );
		float dotNV = saturate( dot( normal, viewDir ) );
		float s = dot( lightDir, viewDir ) - dotNL * dotNV;
		float sOverT = ( s > 0.0 ) ? s / max( max( dotNL, dotNV ), EON_EPSILON ) : s;
		float A = 1.0 / ( 1.0 + ( 0.5 - 2.0 / ( 3.0 * PI ) ) * roughness );
		vec3 singleScatter = rho * RECIPROCAL_PI * A * ( 1.0 + roughness * sOverT );
		float averageAlbedo = A * ( 1.0 + ( 2.0 / 3.0 - 28.0 / ( 15.0 * PI ) ) * roughness );
		float albedoV = FON_DirectionalAlbedo( dotNV, roughness, A );
		float albedoL = FON_DirectionalAlbedo( dotNL, roughness, A );
		vec3 rhoMultiScatter = rho * rho * averageAlbedo / max( vec3( EON_EPSILON ), vec3( 1.0 ) - rho * ( 1.0 - averageAlbedo ) );
		vec3 multiScatter = rhoMultiScatter * RECIPROCAL_PI
			* max( EON_EPSILON, 1.0 - albedoV )
			* max( EON_EPSILON, 1.0 - albedoL )
			/ max( EON_EPSILON, 1.0 - averageAlbedo );
		return singleScatter + multiScatter;
	}
	vec3 EON_DirectionalAlbedo( const in vec3 diffuseColor, const in float roughness, const in float dotNV ) {
		vec3 rho = saturate( diffuseColor );
		if ( roughness <= EON_EPSILON ) return rho;
		float A = 1.0 / ( 1.0 + ( 0.5 - 2.0 / ( 3.0 * PI ) ) * roughness );
		float directionalAlbedo = FON_DirectionalAlbedo( dotNV, roughness, A );
		float averageAlbedo = A * ( 1.0 + ( 2.0 / 3.0 - 28.0 / ( 15.0 * PI ) ) * roughness );
		vec3 rhoMultiScatter = rho * rho * averageAlbedo / max( vec3( EON_EPSILON ), vec3( 1.0 ) - rho * ( 1.0 - averageAlbedo ) );
		return rho * directionalAlbedo + rhoMultiScatter * ( 1.0 - directionalAlbedo );
	}
#endif
float V_GGX_SmithCorrelated( const in float alpha, const in float dotNL, const in float dotNV ) {
	float a2 = pow2( alpha );
	float gv = dotNL * sqrt( a2 + ( 1.0 - a2 ) * pow2( dotNV ) );
	float gl = dotNV * sqrt( a2 + ( 1.0 - a2 ) * pow2( dotNL ) );
	return 0.5 / max( gv + gl, EPSILON );
}
float D_GGX( const in float alpha, const in float dotNH ) {
	float a2 = pow2( alpha );
	float denom = pow2( dotNH ) * ( a2 - 1.0 ) + 1.0;
	return RECIPROCAL_PI * a2 / pow2( denom );
}
#ifdef USE_ANISOTROPY
	float V_GGX_SmithCorrelated_Anisotropic( const in float alphaT, const in float alphaB, const in float dotTV, const in float dotBV, const in float dotTL, const in float dotBL, const in float dotNV, const in float dotNL ) {
		float gv = dotNL * length( vec3( alphaT * dotTV, alphaB * dotBV, dotNV ) );
		float gl = dotNV * length( vec3( alphaT * dotTL, alphaB * dotBL, dotNL ) );
		return 0.5 / max( gv + gl, EPSILON );
	}
	float D_GGX_Anisotropic( const in float alphaT, const in float alphaB, const in float dotNH, const in float dotTH, const in float dotBH ) {
		float a2 = alphaT * alphaB;
		highp vec3 v = vec3( alphaB * dotTH, alphaT * dotBH, a2 * dotNH );
		highp float v2 = dot( v, v );
		float w2 = a2 / v2;
		return RECIPROCAL_PI * a2 * pow2 ( w2 );
	}
#endif
#ifdef USE_CLEARCOAT
	vec3 BRDF_GGX_Clearcoat( const in vec3 lightDir, const in vec3 viewDir, const in vec3 normal, const in PhysicalMaterial material) {
		vec3 f0 = material.clearcoatF0;
		float f90 = material.clearcoatF90;
		float roughness = max( material.clearcoatRoughness, 0.045 );
		float alpha = pow2( roughness );
		vec3 halfDir = normalize( lightDir + viewDir );
		float dotNL = saturate( dot( normal, lightDir ) );
		float dotNV = saturate( dot( normal, viewDir ) );
		float dotNH = saturate( dot( normal, halfDir ) );
		float dotVH = saturate( dot( viewDir, halfDir ) );
		vec3 F = F_Schlick( f0, f90, dotVH );
		float V = V_GGX_SmithCorrelated( alpha, dotNL, dotNV );
		float D = D_GGX( alpha, dotNH );
		return F * ( V * D );
	}
#endif
vec3 BRDF_GGX( const in vec3 lightDir, const in vec3 viewDir, const in vec3 normal, const in PhysicalMaterial material ) {
	vec3 f0 = material.specularColorBlended;
	float f90 = material.specularF90;
	float roughness = max( material.roughness, 0.045 );
	float alpha = pow2( roughness );
	vec3 halfDir = normalize( lightDir + viewDir );
	float dotNL = saturate( dot( normal, lightDir ) );
	float dotNV = saturate( dot( normal, viewDir ) );
	float dotNH = saturate( dot( normal, halfDir ) );
	float dotVH = saturate( dot( viewDir, halfDir ) );
	vec3 F = F_Schlick( f0, f90, dotVH );
	#ifdef USE_IRIDESCENCE
		F = mix( F, material.iridescenceFresnel, material.iridescence );
	#endif
	#ifdef USE_ANISOTROPY
		float dotTL = dot( material.anisotropyT, lightDir );
		float dotTV = dot( material.anisotropyT, viewDir );
		float dotTH = dot( material.anisotropyT, halfDir );
		float dotBL = dot( material.anisotropyB, lightDir );
		float dotBV = dot( material.anisotropyB, viewDir );
		float dotBH = dot( material.anisotropyB, halfDir );
		float alphaT = max( material.alphaT, alpha );
		float V = V_GGX_SmithCorrelated_Anisotropic( alphaT, alpha, dotTV, dotBV, dotTL, dotBL, dotNV, dotNL );
		float D = D_GGX_Anisotropic( alphaT, alpha, dotNH, dotTH, dotBH );
	#else
		float V = V_GGX_SmithCorrelated( alpha, dotNL, dotNV );
		float D = D_GGX( alpha, dotNH );
	#endif
	return F * ( V * D );
}
vec2 LTC_Uv( const in vec3 N, const in vec3 V, const in float roughness ) {
	const float LUT_SIZE = 64.0;
	const float LUT_SCALE = ( LUT_SIZE - 1.0 ) / LUT_SIZE;
	const float LUT_BIAS = 0.5 / LUT_SIZE;
	float dotNV = saturate( dot( N, V ) );
	vec2 uv = vec2( roughness, sqrt( 1.0 - dotNV ) );
	uv = uv * LUT_SCALE + LUT_BIAS;
	return uv;
}
float LTC_ClippedSphereFormFactor( const in vec3 f ) {
	float l = length( f );
	return max( ( l * l + f.z ) / ( l + 1.0 ), 0.0 );
}
vec3 LTC_EdgeVectorFormFactor( const in vec3 v1, const in vec3 v2 ) {
	float x = dot( v1, v2 );
	float y = abs( x );
	float a = 0.8543985 + ( 0.4965155 + 0.0145206 * y ) * y;
	float b = 3.4175940 + ( 4.1616724 + y ) * y;
	float v = a / b;
	float theta_sintheta = ( x > 0.0 ) ? v : 0.5 * inversesqrt( max( 1.0 - x * x, 1e-7 ) ) - v;
	return cross( v1, v2 ) * theta_sintheta;
}
vec3 LTC_Evaluate( const in vec3 N, const in vec3 V, const in vec3 P, const in mat3 mInv, const in vec3 rectCoords[ 4 ] ) {
	vec3 v1 = rectCoords[ 1 ] - rectCoords[ 0 ];
	vec3 v2 = rectCoords[ 3 ] - rectCoords[ 0 ];
	vec3 lightNormal = cross( v1, v2 );
	if( dot( lightNormal, P - rectCoords[ 0 ] ) < 0.0 ) return vec3( 0.0 );
	vec3 T1, T2;
	T1 = normalize( V - N * dot( V, N ) );
	T2 = - cross( N, T1 );
	mat3 mat = mInv * transpose( mat3( T1, T2, N ) );
	vec3 coords[ 4 ];
	coords[ 0 ] = mat * ( rectCoords[ 0 ] - P );
	coords[ 1 ] = mat * ( rectCoords[ 1 ] - P );
	coords[ 2 ] = mat * ( rectCoords[ 2 ] - P );
	coords[ 3 ] = mat * ( rectCoords[ 3 ] - P );
	coords[ 0 ] = normalize( coords[ 0 ] );
	coords[ 1 ] = normalize( coords[ 1 ] );
	coords[ 2 ] = normalize( coords[ 2 ] );
	coords[ 3 ] = normalize( coords[ 3 ] );
	vec3 vectorFormFactor = vec3( 0.0 );
	vectorFormFactor += LTC_EdgeVectorFormFactor( coords[ 0 ], coords[ 1 ] );
	vectorFormFactor += LTC_EdgeVectorFormFactor( coords[ 1 ], coords[ 2 ] );
	vectorFormFactor += LTC_EdgeVectorFormFactor( coords[ 2 ], coords[ 3 ] );
	vectorFormFactor += LTC_EdgeVectorFormFactor( coords[ 3 ], coords[ 0 ] );
	float result = LTC_ClippedSphereFormFactor( vectorFormFactor );
	return vec3( result );
}
#if defined( USE_SHEEN )
float D_Charlie( float roughness, float dotNH ) {
	float alpha = pow2( roughness );
	float invAlpha = 1.0 / alpha;
	float cos2h = dotNH * dotNH;
	float sin2h = max( 1.0 - cos2h, 0.0078125 );
	return ( 2.0 + invAlpha ) * pow( sin2h, invAlpha * 0.5 ) / ( 2.0 * PI );
}
float V_Neubelt( float dotNV, float dotNL ) {
	return saturate( 1.0 / ( 4.0 * ( dotNL + dotNV - dotNL * dotNV ) ) );
}
vec3 BRDF_Sheen( const in vec3 lightDir, const in vec3 viewDir, const in vec3 normal, vec3 sheenColor, const in float sheenRoughness ) {
	vec3 halfDir = normalize( lightDir + viewDir );
	float dotNL = saturate( dot( normal, lightDir ) );
	float dotNV = saturate( dot( normal, viewDir ) );
	float dotNH = saturate( dot( normal, halfDir ) );
	float D = D_Charlie( sheenRoughness, dotNH );
	float V = V_Neubelt( dotNV, dotNL );
	return sheenColor * ( D * V );
}
#endif
float IBLSheenBRDF( const in vec3 normal, const in vec3 viewDir, const in float roughness ) {
	float dotNV = saturate( dot( normal, viewDir ) );
	float r2 = roughness * roughness;
	float rInv = 1.0 / ( roughness + 0.1 );
	float a = -1.9362 + 1.0678 * roughness + 0.4573 * r2 - 0.8469 * rInv;
	float b = -0.6014 + 0.5538 * roughness - 0.4670 * r2 - 0.1255 * rInv;
	float DG = exp( a * dotNV + b );
	return saturate( DG );
}
vec3 EnvironmentBRDF( const in vec3 normal, const in vec3 viewDir, const in vec3 specularColor, const in float specularF90, const in float roughness ) {
	float dotNV = saturate( dot( normal, viewDir ) );
	vec2 fab = texture2D( dfgLUT, vec2( roughness, dotNV ) ).rg;
	return specularColor * fab.x + specularF90 * fab.y;
}
#ifdef USE_IRIDESCENCE
void computeMultiscatteringIridescence( const in vec2 fab, const in vec3 specularColor, const in float specularF90, const in float iridescence, const in vec3 iridescenceF0, inout vec3 singleScatter, inout vec3 multiScatter ) {
#else
void computeMultiscattering( const in vec2 fab, const in vec3 specularColor, const in float specularF90, inout vec3 singleScatter, inout vec3 multiScatter ) {
#endif
	#ifdef USE_IRIDESCENCE
		vec3 Fr = mix( specularColor, iridescenceF0, iridescence );
	#else
		vec3 Fr = specularColor;
	#endif
	vec3 FssEss = Fr * fab.x + specularF90 * fab.y;
	float Ess = fab.x + fab.y;
	float Ems = 1.0 - Ess;
	vec3 Favg = Fr + ( 1.0 - Fr ) * 0.047619;	vec3 Fms = FssEss * Favg / ( 1.0 - Ems * Favg );
	singleScatter += FssEss;
	multiScatter += Fms * Ems;
}
#if NUM_RECT_AREA_LIGHTS > 0
	void RE_Direct_RectArea_Physical( const in RectAreaLight rectAreaLight, const in vec3 geometryPosition, const in vec3 geometryNormal, const in vec3 geometryViewDir, const in vec3 geometryClearcoatNormal, const in PhysicalMaterial material, inout ReflectedLight reflectedLight ) {
		vec3 normal = geometryNormal;
		vec3 viewDir = geometryViewDir;
		vec3 position = geometryPosition;
		vec3 lightPos = rectAreaLight.position;
		vec3 halfWidth = rectAreaLight.halfWidth;
		vec3 halfHeight = rectAreaLight.halfHeight;
		vec3 lightColor = rectAreaLight.color;
		float roughness = material.roughness;
		vec3 rectCoords[ 4 ];
		rectCoords[ 0 ] = lightPos + halfWidth - halfHeight;		rectCoords[ 1 ] = lightPos - halfWidth - halfHeight;
		rectCoords[ 2 ] = lightPos - halfWidth + halfHeight;
		rectCoords[ 3 ] = lightPos + halfWidth + halfHeight;
		vec2 uv = LTC_Uv( normal, viewDir, roughness );
		vec4 t1 = texture2D( ltc_1, uv );
		vec4 t2 = texture2D( ltc_2, uv );
		mat3 mInv = mat3(
			vec3( t1.x, 0, t1.y ),
			vec3(    0, 1,    0 ),
			vec3( t1.z, 0, t1.w )
		);
		vec3 fresnel = ( material.specularColorBlended * t2.x + ( material.specularF90 - material.specularColorBlended ) * t2.y );
		reflectedLight.directSpecular += lightColor * fresnel * LTC_Evaluate( normal, viewDir, position, mInv, rectCoords );
		reflectedLight.directDiffuse += lightColor * material.diffuseContribution * LTC_Evaluate( normal, viewDir, position, mat3( 1.0 ), rectCoords );
		#ifdef USE_CLEARCOAT
			vec3 Ncc = geometryClearcoatNormal;
			vec2 uvClearcoat = LTC_Uv( Ncc, viewDir, material.clearcoatRoughness );
			vec4 t1Clearcoat = texture2D( ltc_1, uvClearcoat );
			vec4 t2Clearcoat = texture2D( ltc_2, uvClearcoat );
			mat3 mInvClearcoat = mat3(
				vec3( t1Clearcoat.x, 0, t1Clearcoat.y ),
				vec3(             0, 1,             0 ),
				vec3( t1Clearcoat.z, 0, t1Clearcoat.w )
			);
			vec3 fresnelClearcoat = material.clearcoatF0 * t2Clearcoat.x + ( material.clearcoatF90 - material.clearcoatF0 ) * t2Clearcoat.y;
			clearcoatSpecularDirect += lightColor * fresnelClearcoat * LTC_Evaluate( Ncc, viewDir, position, mInvClearcoat, rectCoords );
		#endif
	}
#endif
void RE_Direct_Physical( const in IncidentLight directLight, const in vec3 geometryPosition, const in vec3 geometryNormal, const in vec3 geometryViewDir, const in vec3 geometryClearcoatNormal, const in PhysicalMaterial material, inout ReflectedLight reflectedLight ) {
	float dotNL = saturate( dot( geometryNormal, directLight.direction ) );
	vec3 irradiance = dotNL * directLight.color;
	#ifdef USE_CLEARCOAT
		float dotNLcc = saturate( dot( geometryClearcoatNormal, directLight.direction ) );
		vec3 ccIrradiance = dotNLcc * directLight.color;
		clearcoatSpecularDirect += ccIrradiance * BRDF_GGX_Clearcoat( directLight.direction, geometryViewDir, geometryClearcoatNormal, material );
	#endif
	#ifdef USE_SHEEN
 
 		sheenSpecularDirect += irradiance * BRDF_Sheen( directLight.direction, geometryViewDir, geometryNormal, material.sheenColor, material.sheenRoughness );
 
 		float sheenAlbedoV = IBLSheenBRDF( geometryNormal, geometryViewDir, material.sheenRoughness );
 		float sheenAlbedoL = IBLSheenBRDF( geometryNormal, directLight.direction, material.sheenRoughness );
 
 		float sheenEnergyComp = 1.0 - max3( material.sheenColor ) * max( sheenAlbedoV, sheenAlbedoL );
 
 		irradiance *= sheenEnergyComp;
 
 	#endif
	vec3 specularBRDF = BRDF_GGX( directLight.direction, geometryViewDir, geometryNormal, material );
	#ifdef USE_RETROREFLECTION
		vec3 retroViewDir = reflect( - geometryViewDir, geometryNormal );
		vec3 retroSpecularBRDF = BRDF_GGX( directLight.direction, retroViewDir, geometryNormal, material );
		specularBRDF = mix( specularBRDF, retroSpecularBRDF, saturate( material.retroreflectivity ) );
	#endif
	reflectedLight.directSpecular += irradiance * specularBRDF * material.multiScatteringCompensation;
	vec3 halfDir = normalize( directLight.direction + geometryViewDir );
	float dotVH = saturate( dot( geometryViewDir, halfDir ) );
	vec3 F = F_Schlick( material.specularColor, material.specularF90, dotVH );
	#ifdef USE_RETROREFLECTION
		vec3 retroHalfDir = normalize( directLight.direction + retroViewDir );
		float dotRetroVH = saturate( dot( retroViewDir, retroHalfDir ) );
		vec3 retroF = F_Schlick( material.specularColor, material.specularF90, dotRetroVH );
		F = mix( F, retroF, saturate( material.retroreflectivity ) );
	#endif
	#ifdef USE_DIFFUSE_ROUGHNESS
		vec3 diffuseBRDF = BRDF_EON( directLight.direction, geometryViewDir, geometryNormal, material.diffuseColor, material.diffuseRoughness ) * ( 1.0 - material.metalness );
	#else
		vec3 diffuseBRDF = BRDF_Lambert( material.diffuseContribution );
	#endif
	reflectedLight.directDiffuse += irradiance * diffuseBRDF * ( 1.0 - F );
}
void RE_IndirectDiffuse_Physical( const in vec3 irradiance, const in vec3 geometryPosition, const in vec3 geometryNormal, const in vec3 geometryViewDir, const in vec3 geometryClearcoatNormal, const in PhysicalMaterial material, inout ReflectedLight reflectedLight ) {
	vec3 singleScattering = vec3( 0.0 );
	vec3 multiScattering = vec3( 0.0 );
	#ifdef USE_IRIDESCENCE
		computeMultiscatteringIridescence( material.dfg, material.specularColor, material.specularF90, material.iridescence, material.iridescenceF0Dielectric, singleScattering, multiScattering );
	#else
		computeMultiscattering( material.dfg, material.specularColor, material.specularF90, singleScattering, multiScattering );
	#endif
	#ifdef USE_DIFFUSE_ROUGHNESS
		float dotNV = saturate( dot( geometryNormal, geometryViewDir ) );
		vec3 diffuseAlbedo = EON_DirectionalAlbedo( material.diffuseColor, material.diffuseRoughness, dotNV ) * ( 1.0 - material.metalness );
		vec3 diffuse = irradiance * RECIPROCAL_PI * diffuseAlbedo * ( 1.0 - singleScattering - multiScattering );
	#else
		vec3 diffuse = irradiance * BRDF_Lambert( material.diffuseContribution ) * ( 1.0 - singleScattering - multiScattering );
	#endif
	#ifdef USE_SHEEN
		float sheenAlbedo = IBLSheenBRDF( geometryNormal, geometryViewDir, material.sheenRoughness );
		sheenSpecularIndirect += irradiance * material.sheenColor * sheenAlbedo * RECIPROCAL_PI;
		float sheenEnergyComp = 1.0 - max3( material.sheenColor ) * sheenAlbedo;
		diffuse *= sheenEnergyComp;
	#endif
	reflectedLight.indirectDiffuse += diffuse;
}
void RE_IndirectSpecular_Physical( const in vec3 radiance, const in vec3 irradiance, const in vec3 clearcoatRadiance, const in vec3 geometryPosition, const in vec3 geometryNormal, const in vec3 geometryViewDir, const in vec3 geometryClearcoatNormal, const in PhysicalMaterial material, inout ReflectedLight reflectedLight) {
	#ifdef USE_CLEARCOAT
		clearcoatSpecularIndirect += clearcoatRadiance * EnvironmentBRDF( geometryClearcoatNormal, geometryViewDir, material.clearcoatF0, material.clearcoatF90, material.clearcoatRoughness );
	#endif
	#ifdef USE_SHEEN
		sheenSpecularIndirect += irradiance * material.sheenColor * IBLSheenBRDF( geometryNormal, geometryViewDir, material.sheenRoughness ) * RECIPROCAL_PI;
 	#endif
	vec3 singleScatteringDielectric = vec3( 0.0 );
	vec3 multiScatteringDielectric = vec3( 0.0 );
	vec3 singleScatteringMetallic = vec3( 0.0 );
	vec3 multiScatteringMetallic = vec3( 0.0 );
	#ifdef USE_IRIDESCENCE
		computeMultiscatteringIridescence( material.dfg, material.specularColor, material.specularF90, material.iridescence, material.iridescenceF0Dielectric, singleScatteringDielectric, multiScatteringDielectric );
		computeMultiscatteringIridescence( material.dfg, material.diffuseColor, material.specularF90, material.iridescence, material.iridescenceF0Metallic, singleScatteringMetallic, multiScatteringMetallic );
	#else
		computeMultiscattering( material.dfg, material.specularColor, material.specularF90, singleScatteringDielectric, multiScatteringDielectric );
		computeMultiscattering( material.dfg, material.diffuseColor, material.specularF90, singleScatteringMetallic, multiScatteringMetallic );
	#endif
	vec3 singleScattering = mix( singleScatteringDielectric, singleScatteringMetallic, material.metalness );
	vec3 multiScattering = mix( multiScatteringDielectric, multiScatteringMetallic, material.metalness );
	vec3 totalScatteringDielectric = singleScatteringDielectric + multiScatteringDielectric;
	#ifdef USE_DIFFUSE_ROUGHNESS
		float dotNV = saturate( dot( geometryNormal, geometryViewDir ) );
		vec3 diffuse = EON_DirectionalAlbedo( material.diffuseColor, material.diffuseRoughness, dotNV ) * ( 1.0 - material.metalness ) * ( 1.0 - totalScatteringDielectric );
	#else
		vec3 diffuse = material.diffuseContribution * ( 1.0 - totalScatteringDielectric );
	#endif
	vec3 cosineWeightedIrradiance = irradiance * RECIPROCAL_PI;
	vec3 indirectSpecular = radiance * singleScattering;
	indirectSpecular += multiScattering * cosineWeightedIrradiance;
	vec3 indirectDiffuse = diffuse * cosineWeightedIrradiance;
	#ifdef USE_SHEEN
		float sheenAlbedo = IBLSheenBRDF( geometryNormal, geometryViewDir, material.sheenRoughness );
		float sheenEnergyComp = 1.0 - max3( material.sheenColor ) * sheenAlbedo;
		indirectSpecular *= sheenEnergyComp;
		indirectDiffuse *= sheenEnergyComp;
	#endif
	reflectedLight.indirectSpecular += indirectSpecular;
	reflectedLight.indirectDiffuse += indirectDiffuse;
}
#define RE_Direct				RE_Direct_Physical
#define RE_Direct_RectArea		RE_Direct_RectArea_Physical
#define RE_IndirectDiffuse		RE_IndirectDiffuse_Physical
#define RE_IndirectSpecular		RE_IndirectSpecular_Physical
float computeSpecularOcclusion( const in float dotNV, const in float ambientOcclusion, const in float roughness ) {
	return saturate( pow( dotNV + ambientOcclusion, exp2( - 16.0 * roughness - 1.0 ) ) - 1.0 + ambientOcclusion );
}`,Of=`
vec3 geometryPosition = - vViewPosition;
vec3 geometryNormal = normal;
vec3 geometryViewDir = ( isOrthographic ) ? vec3( 0, 0, 1 ) : normalize( vViewPosition );
vec3 geometryClearcoatNormal = vec3( 0.0 );
#ifdef USE_CLEARCOAT
	geometryClearcoatNormal = clearcoatNormal;
#endif
#ifdef USE_IRIDESCENCE
	float dotNVi = saturate( dot( normal, geometryViewDir ) );
	if ( material.iridescenceThickness == 0.0 ) {
		material.iridescence = 0.0;
	} else {
		material.iridescence = saturate( material.iridescence );
	}
	if ( material.iridescence > 0.0 ) {
		vec3 iridescenceFresnelDielectric = evalIridescence( 1.0, material.iridescenceIOR, dotNVi, material.iridescenceThickness, material.specularColor );
		vec3 iridescenceFresnelMetallic = evalIridescence( 1.0, material.iridescenceIOR, dotNVi, material.iridescenceThickness, material.diffuseColor );
		material.iridescenceFresnel = mix( iridescenceFresnelDielectric, iridescenceFresnelMetallic, material.metalness );
		material.iridescenceF0Dielectric = Schlick_to_F0( iridescenceFresnelDielectric, 1.0, dotNVi );
		material.iridescenceF0Metallic = Schlick_to_F0( iridescenceFresnelMetallic, 1.0, dotNVi );
	}
#endif
#ifdef STANDARD
	float dotNVms = saturate( dot( geometryNormal, geometryViewDir ) );
	material.dfg = texture2D( dfgLUT, vec2( material.roughness, dotNVms ) ).rg;
	#if ( NUM_SUN_LIGHTS > 0 || NUM_DIR_LIGHTS > 0 || NUM_POINT_LIGHTS > 0 || NUM_SPOT_LIGHTS > 0 )
		float EssMs = material.dfg.x + material.dfg.y;
		material.multiScatteringCompensation = 1.0 + material.specularColorBlended * ( 1.0 / EssMs - 1.0 );
	#endif
#endif
IncidentLight directLight;
#if ( NUM_POINT_LIGHTS > 0 ) && defined( RE_Direct )
	PointLight pointLight;
	#if defined( USE_SHADOWMAP ) && NUM_POINT_LIGHT_SHADOWS > 0
	PointLightShadow pointLightShadow;
	#endif
	#pragma unroll_loop_start
	for ( int i = 0; i < NUM_POINT_LIGHTS; i ++ ) {
		pointLight = pointLights[ i ];
		getPointLightInfo( pointLight, geometryPosition, directLight );
		#if defined( USE_SHADOWMAP ) && ( UNROLLED_LOOP_INDEX < NUM_POINT_LIGHT_SHADOWS ) && ( defined( SHADOWMAP_TYPE_PCF ) || defined( SHADOWMAP_TYPE_BASIC ) )
		pointLightShadow = pointLightShadows[ i ];
		directLight.color *= ( directLight.visible && receiveShadow ) ? getPointShadow( pointShadowMap[ i ], pointLightShadow.shadowMapSize, pointLightShadow.shadowIntensity, pointLightShadow.shadowBias, pointLightShadow.shadowRadius, vPointShadowCoord[ i ], pointLightShadow.shadowCameraNear, pointLightShadow.shadowCameraFar ) : 1.0;
		#endif
		RE_Direct( directLight, geometryPosition, geometryNormal, geometryViewDir, geometryClearcoatNormal, material, reflectedLight );
	}
	#pragma unroll_loop_end
#endif
#if ( NUM_SPOT_LIGHTS > 0 ) && defined( RE_Direct )
	SpotLight spotLight;
	vec4 spotColor;
	vec3 spotLightCoord;
	bool inSpotLightMap;
	#if defined( USE_SHADOWMAP ) && NUM_SPOT_LIGHT_SHADOWS > 0
	SpotLightShadow spotLightShadow;
	#endif
	#pragma unroll_loop_start
	for ( int i = 0; i < NUM_SPOT_LIGHTS; i ++ ) {
		spotLight = spotLights[ i ];
		getSpotLightInfo( spotLight, geometryPosition, directLight );
		#if ( UNROLLED_LOOP_INDEX < NUM_SPOT_LIGHT_SHADOWS_WITH_MAPS )
		#define SPOT_LIGHT_MAP_INDEX UNROLLED_LOOP_INDEX
		#elif ( UNROLLED_LOOP_INDEX < NUM_SPOT_LIGHT_SHADOWS )
		#define SPOT_LIGHT_MAP_INDEX NUM_SPOT_LIGHT_MAPS
		#else
		#define SPOT_LIGHT_MAP_INDEX ( UNROLLED_LOOP_INDEX - NUM_SPOT_LIGHT_SHADOWS + NUM_SPOT_LIGHT_SHADOWS_WITH_MAPS )
		#endif
		#if ( SPOT_LIGHT_MAP_INDEX < NUM_SPOT_LIGHT_MAPS )
			spotLightCoord = vSpotLightCoord[ i ].xyz / vSpotLightCoord[ i ].w;
			inSpotLightMap = all( lessThan( abs( spotLightCoord * 2. - 1. ), vec3( 1.0 ) ) );
			spotColor = texture2D( spotLightMap[ SPOT_LIGHT_MAP_INDEX ], spotLightCoord.xy );
			directLight.color = inSpotLightMap ? directLight.color * spotColor.rgb : directLight.color;
		#endif
		#undef SPOT_LIGHT_MAP_INDEX
		#if defined( USE_SHADOWMAP ) && ( UNROLLED_LOOP_INDEX < NUM_SPOT_LIGHT_SHADOWS )
		spotLightShadow = spotLightShadows[ i ];
		directLight.color *= ( directLight.visible && receiveShadow ) ? getShadow( spotShadowMap[ i ], spotLightShadow.shadowMapSize, spotLightShadow.shadowIntensity, spotLightShadow.shadowBias, spotLightShadow.shadowRadius, vSpotLightCoord[ i ] ) : 1.0;
		#endif
		RE_Direct( directLight, geometryPosition, geometryNormal, geometryViewDir, geometryClearcoatNormal, material, reflectedLight );
	}
	#pragma unroll_loop_end
#endif
#if ( NUM_SUN_LIGHTS > 0 ) && defined( RE_Direct )
	SunLight sunLight;
	#if defined( USE_SHADOWMAP ) && NUM_SUN_LIGHT_SHADOWS > 0
	SunLightShadow sunLightShadow;
	#endif
	#pragma unroll_loop_start
	for ( int i = 0; i < NUM_SUN_LIGHTS; i ++ ) {
		sunLight = sunLights[ i ];
		getSunLightInfo( sunLight, directLight );
		#if defined( USE_SHADOWMAP ) && ( UNROLLED_LOOP_INDEX < NUM_SUN_LIGHT_SHADOWS )
		sunLightShadow = sunLightShadows[ i ];
		directLight.color *= ( directLight.visible && receiveShadow ) ? getSunShadow( sunShadowMap[ i ], sunLightShadow, UNROLLED_LOOP_INDEX ) : 1.0;
		#endif
		RE_Direct( directLight, geometryPosition, geometryNormal, geometryViewDir, geometryClearcoatNormal, material, reflectedLight );
	}
	#pragma unroll_loop_end
#endif
#if ( NUM_DIR_LIGHTS > 0 ) && defined( RE_Direct )
	DirectionalLight directionalLight;
	#if defined( USE_SHADOWMAP ) && NUM_DIR_LIGHT_SHADOWS > 0
	DirectionalLightShadow directionalLightShadow;
	#endif
	#pragma unroll_loop_start
	for ( int i = 0; i < NUM_DIR_LIGHTS; i ++ ) {
		directionalLight = directionalLights[ i ];
		getDirectionalLightInfo( directionalLight, directLight );
		#if defined( USE_SHADOWMAP ) && ( UNROLLED_LOOP_INDEX < NUM_DIR_LIGHT_SHADOWS )
		directionalLightShadow = directionalLightShadows[ i ];
		directLight.color *= ( directLight.visible && receiveShadow ) ? getShadow( directionalShadowMap[ i ], directionalLightShadow.shadowMapSize, directionalLightShadow.shadowIntensity, directionalLightShadow.shadowBias, directionalLightShadow.shadowRadius, vDirectionalShadowCoord[ i ] ) : 1.0;
		#endif
		RE_Direct( directLight, geometryPosition, geometryNormal, geometryViewDir, geometryClearcoatNormal, material, reflectedLight );
	}
	#pragma unroll_loop_end
#endif
#if ( NUM_RECT_AREA_LIGHTS > 0 ) && defined( RE_Direct_RectArea )
	RectAreaLight rectAreaLight;
	#pragma unroll_loop_start
	for ( int i = 0; i < NUM_RECT_AREA_LIGHTS; i ++ ) {
		rectAreaLight = rectAreaLights[ i ];
		RE_Direct_RectArea( rectAreaLight, geometryPosition, geometryNormal, geometryViewDir, geometryClearcoatNormal, material, reflectedLight );
	}
	#pragma unroll_loop_end
#endif
#if defined( RE_IndirectDiffuse )
	vec3 iblIrradiance = vec3( 0.0 );
	vec3 irradiance = getAmbientLightIrradiance( ambientLightColor );
	#if defined( USE_LIGHT_PROBES )
		irradiance += getLightProbeIrradiance( lightProbe, geometryNormal );
	#endif
	#if ( NUM_HEMI_LIGHTS > 0 )
		#pragma unroll_loop_start
		for ( int i = 0; i < NUM_HEMI_LIGHTS; i ++ ) {
			irradiance += getHemisphereLightIrradiance( hemisphereLights[ i ], geometryNormal );
		}
		#pragma unroll_loop_end
	#endif
	#if NUM_LIGHT_PROBE_GRIDS > 0
		vec3 probeWorldPos = ( ( vec4( geometryPosition, 1.0 ) - viewMatrix[ 3 ] ) * viewMatrix ).xyz;
		vec3 probeWorldNormal = transformNormalByInverseViewMatrix( geometryNormal, viewMatrix );
		int probeGrid = - 1;
		#pragma unroll_loop_start
		for ( int i = 0; i < NUM_LIGHT_PROBE_GRIDS; i ++ ) {
			if ( isInsideLightProbeGrid( probeWorldPos, probeWorldNormal, probesMin[ i ], probesMax[ i ], probesResolution[ i ] ) ) probeGrid = UNROLLED_LOOP_INDEX;
		}
		#pragma unroll_loop_end
		#pragma unroll_loop_start
		for ( int i = 0; i < NUM_LIGHT_PROBE_GRIDS; i ++ ) {
			if ( probeGrid == UNROLLED_LOOP_INDEX ) irradiance += getLightProbeGridIrradiance( probesSH[ i ], probesMin[ i ], probesMax[ i ], probesResolution[ i ], probeWorldPos, probeWorldNormal );
		}
		#pragma unroll_loop_end
	#endif
#endif
#if defined( RE_IndirectSpecular )
	vec3 radiance = vec3( 0.0 );
	vec3 clearcoatRadiance = vec3( 0.0 );
#endif`,Bf=`#if defined( RE_IndirectDiffuse )
	#ifdef USE_LIGHTMAP
		vec4 lightMapTexel = texture2D( lightMap, vLightMapUv );
		vec3 lightMapIrradiance = lightMapTexel.rgb * lightMapIntensity;
		irradiance += lightMapIrradiance;
	#endif
	#if defined( USE_ENVMAP ) && defined( ENVMAP_TYPE_PMREM )
		#if defined( STANDARD ) || defined( LAMBERT ) || defined( PHONG )
			iblIrradiance += getIBLIrradiance( geometryNormal );
		#endif
	#endif
#endif
#if defined( USE_ENVMAP ) && defined( RE_IndirectSpecular )
	#ifdef USE_ANISOTROPY
		vec3 iblRadiance = getIBLAnisotropyRadiance( geometryViewDir, geometryNormal, material.roughness, material.anisotropyB, material.anisotropy );
	#else
		vec3 iblRadiance = getIBLRadiance( geometryViewDir, geometryNormal, material.roughness );
	#endif
	#ifdef USE_RETROREFLECTION
		#ifdef USE_ANISOTROPY
			vec3 retroIBLRadiance = getIBLAnisotropyRetroRadiance( geometryViewDir, geometryNormal, material.roughness, material.anisotropyB, material.anisotropy );
		#else
			vec3 retroIBLRadiance = getIBLRetroRadiance( geometryViewDir, geometryNormal, material.roughness );
		#endif
		iblRadiance = mix( iblRadiance, retroIBLRadiance, saturate( material.retroreflectivity ) );
	#endif
	radiance += iblRadiance;
	#ifdef USE_CLEARCOAT
		clearcoatRadiance += getIBLRadiance( geometryViewDir, geometryClearcoatNormal, material.clearcoatRoughness );
	#endif
#endif`,zf=`#if defined( RE_IndirectDiffuse )
	#if defined( LAMBERT ) || defined( PHONG )
		irradiance += iblIrradiance;
	#endif
	RE_IndirectDiffuse( irradiance, geometryPosition, geometryNormal, geometryViewDir, geometryClearcoatNormal, material, reflectedLight );
#endif
#if defined( RE_IndirectSpecular )
	RE_IndirectSpecular( radiance, iblIrradiance, clearcoatRadiance, geometryPosition, geometryNormal, geometryViewDir, geometryClearcoatNormal, material, reflectedLight );
#endif`,Gf=`#if NUM_LIGHT_PROBE_GRIDS > 0
uniform highp sampler3D probesSH[ NUM_LIGHT_PROBE_GRIDS ];
uniform vec3 probesMin[ NUM_LIGHT_PROBE_GRIDS ];
uniform vec3 probesMax[ NUM_LIGHT_PROBE_GRIDS ];
uniform vec3 probesResolution[ NUM_LIGHT_PROBE_GRIDS ];
bool isInsideLightProbeGrid( vec3 worldPos, vec3 worldNormal, vec3 probesMin, vec3 probesMax, vec3 probesResolution ) {
	vec3 spacing = ( probesMax - probesMin ) / probesResolution;
	vec3 samplePos = worldPos + worldNormal * spacing * 0.5;
	vec3 margin = spacing * 0.01;
	return all( greaterThanEqual( samplePos, probesMin - margin ) ) && all( lessThanEqual( samplePos, probesMax + margin ) );
}
vec3 getLightProbeGridIrradiance( highp sampler3D probesSH, vec3 probesMin, vec3 probesMax, vec3 probesResolution, vec3 worldPos, vec3 worldNormal ) {
	vec3 res = probesResolution;
	vec3 gridRange = probesMax - probesMin;
	vec3 probeSpacing = gridRange / res;
	vec3 samplePos = worldPos + worldNormal * probeSpacing * 0.5;
	vec3 uvw = clamp( ( samplePos - probesMin ) / gridRange, 0.5 / res, 1.0 - 0.5 / res );
	float nz          = res.z;
	float paddedSlices = nz + 2.0;
	float atlasDepth  = 7.0 * paddedSlices;
	float uvZBase     = uvw.z * nz + 1.0;
	vec4 s0 = texture( probesSH, vec3( uvw.xy, ( uvZBase                       ) / atlasDepth ) );
	vec4 s1 = texture( probesSH, vec3( uvw.xy, ( uvZBase +       paddedSlices   ) / atlasDepth ) );
	vec4 s2 = texture( probesSH, vec3( uvw.xy, ( uvZBase + 2.0 * paddedSlices   ) / atlasDepth ) );
	vec4 s3 = texture( probesSH, vec3( uvw.xy, ( uvZBase + 3.0 * paddedSlices   ) / atlasDepth ) );
	vec4 s4 = texture( probesSH, vec3( uvw.xy, ( uvZBase + 4.0 * paddedSlices   ) / atlasDepth ) );
	vec4 s5 = texture( probesSH, vec3( uvw.xy, ( uvZBase + 5.0 * paddedSlices   ) / atlasDepth ) );
	vec4 s6 = texture( probesSH, vec3( uvw.xy, ( uvZBase + 6.0 * paddedSlices   ) / atlasDepth ) );
	vec3 c0 = s0.xyz;
	vec3 c1 = vec3( s0.w, s1.xy );
	vec3 c2 = vec3( s1.zw, s2.x );
	vec3 c3 = s2.yzw;
	vec3 c4 = s3.xyz;
	vec3 c5 = vec3( s3.w, s4.xy );
	vec3 c6 = vec3( s4.zw, s5.x );
	vec3 c7 = s5.yzw;
	vec3 c8 = s6.xyz;
	float x = worldNormal.x, y = worldNormal.y, z = worldNormal.z;
	vec3 result = c0 * 0.886227;
	result += c1 * 2.0 * 0.511664 * y;
	result += c2 * 2.0 * 0.511664 * z;
	result += c3 * 2.0 * 0.511664 * x;
	result += c4 * 2.0 * 0.429043 * x * y;
	result += c5 * 2.0 * 0.429043 * y * z;
	result += c6 * ( 0.743125 * z * z - 0.247708 );
	result += c7 * 2.0 * 0.429043 * x * z;
	result += c8 * 0.429043 * ( x * x - y * y );
	return max( result, vec3( 0.0 ) );
}
#endif`,kf=`#if defined( USE_LOGARITHMIC_DEPTH_BUFFER )
	gl_FragDepth = vIsPerspective == 0.0 ? gl_FragCoord.z : log2( vFragDepth ) * logDepthBufFC * 0.5;
#endif`,Hf=`#if defined( USE_LOGARITHMIC_DEPTH_BUFFER )
	uniform float logDepthBufFC;
	varying float vFragDepth;
	varying float vIsPerspective;
#endif`,Vf=`#ifdef USE_LOGARITHMIC_DEPTH_BUFFER
	varying float vFragDepth;
	varying float vIsPerspective;
#endif`,Wf=`#ifdef USE_LOGARITHMIC_DEPTH_BUFFER
	vFragDepth = 1.0 + gl_Position.w;
	vIsPerspective = float( isPerspectiveMatrix( projectionMatrix ) );
#endif`,Xf=`#ifdef USE_MAP
	vec4 sampledDiffuseColor = texture2D( map, vMapUv );
	#ifdef DECODE_VIDEO_TEXTURE
		sampledDiffuseColor = sRGBTransferEOTF( sampledDiffuseColor );
	#endif
	diffuseColor *= sampledDiffuseColor;
#endif`,qf=`#ifdef USE_MAP
	uniform sampler2D map;
#endif`,Yf=`#if defined( USE_MAP ) || defined( USE_ALPHAMAP )
	#if defined( USE_POINTS_UV )
		vec2 uv = vUv;
	#else
		vec2 uv = ( uvTransform * vec3( gl_PointCoord.x, 1.0 - gl_PointCoord.y, 1 ) ).xy;
	#endif
#endif
#ifdef USE_MAP
	diffuseColor *= texture2D( map, uv );
#endif
#ifdef USE_ALPHAMAP
	diffuseColor.a *= texture2D( alphaMap, uv ).g;
#endif`,Zf=`#if defined( USE_POINTS_UV )
	varying vec2 vUv;
#else
	#if defined( USE_MAP ) || defined( USE_ALPHAMAP )
		uniform mat3 uvTransform;
	#endif
#endif
#ifdef USE_MAP
	uniform sampler2D map;
#endif
#ifdef USE_ALPHAMAP
	uniform sampler2D alphaMap;
#endif`,Kf=`float metalnessFactor = metalness;
#ifdef USE_METALNESSMAP
	vec4 texelMetalness = texture2D( metalnessMap, vMetalnessMapUv );
	metalnessFactor *= texelMetalness.b;
#endif`,Jf=`#ifdef USE_METALNESSMAP
	uniform sampler2D metalnessMap;
#endif`,$f=`#ifdef USE_INSTANCING_MORPH
	float morphTargetInfluences[ MORPHTARGETS_COUNT ];
	float morphTargetBaseInfluence = texelFetch( morphTexture, ivec2( 0, gl_InstanceID ), 0 ).r;
	for ( int i = 0; i < MORPHTARGETS_COUNT; i ++ ) {
		morphTargetInfluences[i] =  texelFetch( morphTexture, ivec2( i + 1, gl_InstanceID ), 0 ).r;
	}
#endif`,Qf=`#if defined( USE_MORPHCOLORS )
	#if defined( USE_COLOR_ALPHA )
		vColor *= morphTargetBaseInfluence;
	#elif defined( USE_COLOR )
		vColor.rgb *= morphTargetBaseInfluence;
	#endif
	for ( int i = 0; i < MORPHTARGETS_COUNT; i ++ ) {
		#if defined( USE_COLOR_ALPHA )
			if ( morphTargetInfluences[ i ] != 0.0 ) vColor += getMorph( gl_VertexID, i, 2 ) * morphTargetInfluences[ i ];
		#elif defined( USE_COLOR )
			if ( morphTargetInfluences[ i ] != 0.0 ) vColor.rgb += getMorph( gl_VertexID, i, 2 ).rgb * morphTargetInfluences[ i ];
		#endif
	}
#endif`,jf=`#ifdef USE_MORPHNORMALS
	objectNormal *= morphTargetBaseInfluence;
	for ( int i = 0; i < MORPHTARGETS_COUNT; i ++ ) {
		if ( morphTargetInfluences[ i ] != 0.0 ) objectNormal += getMorph( gl_VertexID, i, 1 ).xyz * morphTargetInfluences[ i ];
	}
#endif`,eh=`#ifdef USE_MORPHTARGETS
	#ifndef USE_INSTANCING_MORPH
		uniform float morphTargetBaseInfluence;
		uniform float morphTargetInfluences[ MORPHTARGETS_COUNT ];
	#endif
	uniform sampler2DArray morphTargetsTexture;
	uniform ivec2 morphTargetsTextureSize;
	vec4 getMorph( const in int vertexIndex, const in int morphTargetIndex, const in int offset ) {
		int texelIndex = vertexIndex * MORPHTARGETS_TEXTURE_STRIDE + offset;
		int y = texelIndex / morphTargetsTextureSize.x;
		int x = texelIndex - y * morphTargetsTextureSize.x;
		ivec3 morphUV = ivec3( x, y, morphTargetIndex );
		return texelFetch( morphTargetsTexture, morphUV, 0 );
	}
#endif`,th=`#ifdef USE_MORPHTARGETS
	transformed *= morphTargetBaseInfluence;
	for ( int i = 0; i < MORPHTARGETS_COUNT; i ++ ) {
		if ( morphTargetInfluences[ i ] != 0.0 ) transformed += getMorph( gl_VertexID, i, 0 ).xyz * morphTargetInfluences[ i ];
	}
#endif`,nh=`float faceDirection = gl_FrontFacing ? 1.0 : - 1.0;
#ifdef FLAT_SHADED
	vec3 fdx = dFdx( vViewPosition );
	vec3 fdy = dFdy( vViewPosition );
	vec3 normal = normalize( cross( fdx, fdy ) );
#else
	vec3 normal = normalize( vNormal );
	#ifdef DOUBLE_SIDED
		normal *= faceDirection;
	#endif
#endif
#if defined( USE_NORMALMAP_TANGENTSPACE ) || defined( USE_CLEARCOAT_NORMALMAP ) || defined( USE_ANISOTROPY )
	#ifdef USE_TANGENT
		mat3 tbn = mat3( normalize( vTangent ), normalize( vBitangent ), normal );
	#else
		mat3 tbn = getTangentFrame( - vViewPosition, normal,
		#if defined( USE_NORMALMAP )
			vNormalMapUv
		#elif defined( USE_CLEARCOAT_NORMALMAP )
			vClearcoatNormalMapUv
		#else
			vUv
		#endif
		);
	#endif
	#ifdef DOUBLE_SIDED
		tbn[0] *= faceDirection;
		tbn[1] *= faceDirection;
	#endif
#endif
#ifdef USE_CLEARCOAT_NORMALMAP
	#ifdef USE_TANGENT
		mat3 tbn2 = mat3( normalize( vTangent ), normalize( vBitangent ), normal );
	#else
		mat3 tbn2 = getTangentFrame( - vViewPosition, normal, vClearcoatNormalMapUv );
	#endif
	#ifdef DOUBLE_SIDED
		tbn2[0] *= faceDirection;
		tbn2[1] *= faceDirection;
	#endif
#endif
vec3 nonPerturbedNormal = normal;`,ih=`#ifdef USE_NORMALMAP_OBJECTSPACE
	normal = texture2D( normalMap, vNormalMapUv ).xyz * 2.0 - 1.0;
	#ifdef FLIP_SIDED
		normal = - normal;
	#endif
	#ifdef DOUBLE_SIDED
		normal = normal * faceDirection;
	#endif
	normal = normalize( normalMatrix * normal );
#elif defined( USE_NORMALMAP_TANGENTSPACE )
	vec3 mapN = texture2D( normalMap, vNormalMapUv ).xyz * 2.0 - 1.0;
	#if defined( USE_PACKED_NORMALMAP )
		mapN = vec3( mapN.xy, sqrt( saturate( 1.0 - dot( mapN.xy, mapN.xy ) ) ) );
	#endif
	mapN.xy *= normalScale;
	normal = normalize( tbn * mapN );
#elif defined( USE_BUMPMAP )
	normal = perturbNormalArb( - vViewPosition, normal, dHdxy_fwd(), faceDirection );
#endif`,rh=`#ifndef FLAT_SHADED
	varying vec3 vNormal;
	#ifdef USE_TANGENT
		varying vec3 vTangent;
		varying vec3 vBitangent;
	#endif
#endif`,sh=`#ifndef FLAT_SHADED
	varying vec3 vNormal;
	#ifdef USE_TANGENT
		varying vec3 vTangent;
		varying vec3 vBitangent;
	#endif
#endif`,ah=`#ifndef FLAT_SHADED
	vNormal = normalize( transformedNormal );
	#ifdef USE_TANGENT
		vTangent = normalize( transformedTangent );
		vBitangent = normalize( cross( vNormal, vTangent ) * tangent.w );
		#ifdef FLIP_SIDED
			vBitangent = - vBitangent;
		#endif
	#endif
#endif`,oh=`#ifdef USE_NORMALMAP
	uniform sampler2D normalMap;
	uniform vec2 normalScale;
#endif
#ifdef USE_NORMALMAP_OBJECTSPACE
	uniform mat3 normalMatrix;
#endif
#if ! defined ( USE_TANGENT ) && ( defined ( USE_NORMALMAP_TANGENTSPACE ) || defined ( USE_CLEARCOAT_NORMALMAP ) || defined( USE_ANISOTROPY ) )
	mat3 getTangentFrame( vec3 eye_pos, vec3 surf_norm, vec2 uv ) {
		vec3 q0 = dFdx( eye_pos.xyz );
		vec3 q1 = dFdy( eye_pos.xyz );
		vec2 st0 = dFdx( uv.st );
		vec2 st1 = dFdy( uv.st );
		vec3 N = surf_norm;
		vec3 q1perp = cross( q1, N );
		vec3 q0perp = cross( N, q0 );
		vec3 T = q1perp * st0.x + q0perp * st1.x;
		vec3 B = q1perp * st0.y + q0perp * st1.y;
		float det = max( dot( T, T ), dot( B, B ) );
		float scale = ( det == 0.0 ) ? 0.0 : inversesqrt( det );
		return mat3( T * scale, B * scale, N );
	}
#endif`,lh=`#ifdef USE_CLEARCOAT
	vec3 clearcoatNormal = nonPerturbedNormal;
#endif`,ch=`#ifdef USE_CLEARCOAT_NORMALMAP
	vec3 clearcoatMapN = texture2D( clearcoatNormalMap, vClearcoatNormalMapUv ).xyz * 2.0 - 1.0;
	clearcoatMapN.xy *= clearcoatNormalScale;
	clearcoatNormal = normalize( tbn2 * clearcoatMapN );
#endif`,uh=`#ifdef USE_CLEARCOATMAP
	uniform sampler2D clearcoatMap;
#endif
#ifdef USE_CLEARCOAT_NORMALMAP
	uniform sampler2D clearcoatNormalMap;
	uniform vec2 clearcoatNormalScale;
#endif
#ifdef USE_CLEARCOAT_ROUGHNESSMAP
	uniform sampler2D clearcoatRoughnessMap;
#endif`,fh=`#ifdef USE_IRIDESCENCEMAP
	uniform sampler2D iridescenceMap;
#endif
#ifdef USE_IRIDESCENCE_THICKNESSMAP
	uniform sampler2D iridescenceThicknessMap;
#endif`,hh=`#ifdef OPAQUE
diffuseColor.a = 1.0;
#endif
#ifdef USE_TRANSMISSION
diffuseColor.a *= material.transmissionAlpha;
#endif
gl_FragColor = vec4( outgoingLight, diffuseColor.a );`,dh=`vec3 packNormalToRGB( const in vec3 normal ) {
	return normalize( normal ) * 0.5 + 0.5;
}
vec3 unpackRGBToNormal( const in vec3 rgb ) {
	return 2.0 * rgb.xyz - 1.0;
}
const float PackUpscale = 256. / 255.;const float UnpackDownscale = 255. / 256.;const float ShiftRight8 = 1. / 256.;
const float Inv255 = 1. / 255.;
const vec4 PackFactors = vec4( 1.0, 256.0, 256.0 * 256.0, 256.0 * 256.0 * 256.0 );
const vec2 UnpackFactors2 = vec2( UnpackDownscale, 1.0 / PackFactors.g );
const vec3 UnpackFactors3 = vec3( UnpackDownscale / PackFactors.rg, 1.0 / PackFactors.b );
const vec4 UnpackFactors4 = vec4( UnpackDownscale / PackFactors.rgb, 1.0 / PackFactors.a );
vec4 packDepthToRGBA( const in float v ) {
	if( v <= 0.0 )
		return vec4( 0., 0., 0., 0. );
	if( v >= 1.0 )
		return vec4( 1., 1., 1., 1. );
	float vuf;
	float af = modf( v * PackFactors.a, vuf );
	float bf = modf( vuf * ShiftRight8, vuf );
	float gf = modf( vuf * ShiftRight8, vuf );
	return vec4( vuf * Inv255, gf * PackUpscale, bf * PackUpscale, af );
}
vec3 packDepthToRGB( const in float v ) {
	if( v <= 0.0 )
		return vec3( 0., 0., 0. );
	if( v >= 1.0 )
		return vec3( 1., 1., 1. );
	float vuf;
	float bf = modf( v * PackFactors.b, vuf );
	float gf = modf( vuf * ShiftRight8, vuf );
	return vec3( vuf * Inv255, gf * PackUpscale, bf );
}
vec2 packDepthToRG( const in float v ) {
	if( v <= 0.0 )
		return vec2( 0., 0. );
	if( v >= 1.0 )
		return vec2( 1., 1. );
	float vuf;
	float gf = modf( v * 256., vuf );
	return vec2( vuf * Inv255, gf );
}
float unpackRGBAToDepth( const in vec4 v ) {
	return dot( v, UnpackFactors4 );
}
float unpackRGBToDepth( const in vec3 v ) {
	return dot( v, UnpackFactors3 );
}
float unpackRGToDepth( const in vec2 v ) {
	return v.r * UnpackFactors2.r + v.g * UnpackFactors2.g;
}
vec4 pack2HalfToRGBA( const in vec2 v ) {
	vec4 r = vec4( v.x, fract( v.x * 255.0 ), v.y, fract( v.y * 255.0 ) );
	return vec4( r.x - r.y / 255.0, r.y, r.z - r.w / 255.0, r.w );
}
vec2 unpackRGBATo2Half( const in vec4 v ) {
	return vec2( v.x + ( v.y / 255.0 ), v.z + ( v.w / 255.0 ) );
}
float viewZToOrthographicDepth( const in float viewZ, const in float near, const in float far ) {
	return ( viewZ + near ) / ( near - far );
}
float orthographicDepthToViewZ( const in float depth, const in float near, const in float far ) {
	#ifdef USE_REVERSED_DEPTH_BUFFER
	
		return depth * ( far - near ) - far;
	#else
		return depth * ( near - far ) - near;
	#endif
}
float viewZToPerspectiveDepth( const in float viewZ, const in float near, const in float far ) {
	return ( ( near + viewZ ) * far ) / ( ( far - near ) * viewZ );
}
float perspectiveDepthToViewZ( const in float depth, const in float near, const in float far ) {
	
	#ifdef USE_REVERSED_DEPTH_BUFFER
		return ( near * far ) / ( ( near - far ) * depth - near );
	#else
		return ( near * far ) / ( ( far - near ) * depth - far );
	#endif
}`,ph=`#ifdef PREMULTIPLIED_ALPHA
	gl_FragColor.rgb *= gl_FragColor.a;
#endif`,mh=`vec4 mvPosition = vec4( transformed, 1.0 );
#ifdef USE_BATCHING
	mvPosition = batchingMatrix * mvPosition;
#endif
#ifdef USE_INSTANCING
	mvPosition = instanceMatrix * mvPosition;
#endif
mvPosition = modelViewMatrix * mvPosition;
gl_Position = projectionMatrix * mvPosition;`,gh=`#ifdef DITHERING
	gl_FragColor.rgb = dithering( gl_FragColor.rgb );
#endif`,_h=`#ifdef DITHERING
	vec3 dithering( vec3 color ) {
		float grid_position = rand( gl_FragCoord.xy );
		vec3 dither_shift_RGB = vec3( 0.25 / 255.0, -0.25 / 255.0, 0.25 / 255.0 );
		dither_shift_RGB = mix( 2.0 * dither_shift_RGB, -2.0 * dither_shift_RGB, grid_position );
		return color + dither_shift_RGB;
	}
#endif`,xh=`float roughnessFactor = roughness;
#ifdef USE_ROUGHNESSMAP
	vec4 texelRoughness = texture2D( roughnessMap, vRoughnessMapUv );
	roughnessFactor *= texelRoughness.g;
#endif`,vh=`#ifdef USE_ROUGHNESSMAP
	uniform sampler2D roughnessMap;
#endif`,Sh=`#if NUM_SPOT_LIGHT_COORDS > 0
	varying vec4 vSpotLightCoord[ NUM_SPOT_LIGHT_COORDS ];
#endif
#if NUM_SPOT_LIGHT_MAPS > 0
	uniform sampler2D spotLightMap[ NUM_SPOT_LIGHT_MAPS ];
#endif
#ifdef USE_SHADOWMAP
	#if NUM_SUN_LIGHT_SHADOWS > 0
		#define SUN_LIGHT_CASCADES 2
		#if defined( SHADOWMAP_TYPE_PCF )
			uniform sampler2DShadow sunShadowMap[ NUM_SUN_LIGHT_SHADOWS ];
		#else
			uniform sampler2D sunShadowMap[ NUM_SUN_LIGHT_SHADOWS ];
		#endif
		uniform mat4 sunShadowMatrix[ NUM_SUN_LIGHT_SHADOWS * SUN_LIGHT_CASCADES ];
		uniform vec4 sunShadowCascade[ NUM_SUN_LIGHT_SHADOWS * SUN_LIGHT_CASCADES ];
		varying vec4 vSunShadowWorldPosition;
		varying vec3 vSunShadowWorldNormal;
		struct SunLightShadow {
			float shadowIntensity;
			float shadowBias;
			float shadowNormalBias;
			float shadowRadius;
			vec2 shadowMapSize;
		};
		uniform SunLightShadow sunLightShadows[ NUM_SUN_LIGHT_SHADOWS ];
	#endif
	#if NUM_DIR_LIGHT_SHADOWS > 0
		#if defined( SHADOWMAP_TYPE_PCF )
			uniform sampler2DShadow directionalShadowMap[ NUM_DIR_LIGHT_SHADOWS ];
		#else
			uniform sampler2D directionalShadowMap[ NUM_DIR_LIGHT_SHADOWS ];
		#endif
		varying vec4 vDirectionalShadowCoord[ NUM_DIR_LIGHT_SHADOWS ];
		struct DirectionalLightShadow {
			float shadowIntensity;
			float shadowBias;
			float shadowNormalBias;
			float shadowRadius;
			vec2 shadowMapSize;
		};
		uniform DirectionalLightShadow directionalLightShadows[ NUM_DIR_LIGHT_SHADOWS ];
	#endif
	#if NUM_SPOT_LIGHT_SHADOWS > 0
		#if defined( SHADOWMAP_TYPE_PCF )
			uniform sampler2DShadow spotShadowMap[ NUM_SPOT_LIGHT_SHADOWS ];
		#else
			uniform sampler2D spotShadowMap[ NUM_SPOT_LIGHT_SHADOWS ];
		#endif
		struct SpotLightShadow {
			float shadowIntensity;
			float shadowBias;
			float shadowNormalBias;
			float shadowRadius;
			vec2 shadowMapSize;
		};
		uniform SpotLightShadow spotLightShadows[ NUM_SPOT_LIGHT_SHADOWS ];
	#endif
	#if NUM_POINT_LIGHT_SHADOWS > 0
		#if defined( SHADOWMAP_TYPE_PCF )
			uniform samplerCubeShadow pointShadowMap[ NUM_POINT_LIGHT_SHADOWS ];
		#elif defined( SHADOWMAP_TYPE_BASIC )
			uniform samplerCube pointShadowMap[ NUM_POINT_LIGHT_SHADOWS ];
		#endif
		varying vec4 vPointShadowCoord[ NUM_POINT_LIGHT_SHADOWS ];
		struct PointLightShadow {
			float shadowIntensity;
			float shadowBias;
			float shadowNormalBias;
			float shadowRadius;
			vec2 shadowMapSize;
			float shadowCameraNear;
			float shadowCameraFar;
		};
		uniform PointLightShadow pointLightShadows[ NUM_POINT_LIGHT_SHADOWS ];
	#endif
	#if defined( SHADOWMAP_TYPE_PCF )
		float interleavedGradientNoise( vec2 position ) {
			return fract( 52.9829189 * fract( dot( position, vec2( 0.06711056, 0.00583715 ) ) ) );
		}
		vec2 vogelDiskSample( int sampleIndex, int samplesCount, float phi ) {
			const float goldenAngle = 2.399963229728653;
			float r = sqrt( ( float( sampleIndex ) + 0.5 ) / float( samplesCount ) );
			float theta = float( sampleIndex ) * goldenAngle + phi;
			return vec2( cos( theta ), sin( theta ) ) * r;
		}
	#endif
	#if defined( SHADOWMAP_TYPE_PCF )
		float getShadow( sampler2DShadow shadowMap, vec2 shadowMapSize, float shadowIntensity, float shadowBias, float shadowRadius, vec4 shadowCoord ) {
			float shadow = 1.0;
			shadowCoord.xyz /= shadowCoord.w;
			#ifdef USE_REVERSED_DEPTH_BUFFER
				shadowCoord.z -= shadowBias;
			#else
				shadowCoord.z += shadowBias;
			#endif
			bool inFrustum = shadowCoord.x >= 0.0 && shadowCoord.x <= 1.0 && shadowCoord.y >= 0.0 && shadowCoord.y <= 1.0;
			bool frustumTest = inFrustum && shadowCoord.z <= 1.0;
			if ( frustumTest ) {
				vec2 texelSize = vec2( 1.0 ) / shadowMapSize;
				vec2 radius = shadowRadius * texelSize;
				float phi = interleavedGradientNoise( gl_FragCoord.xy ) * PI2;
				shadow = (
					texture( shadowMap, vec3( shadowCoord.xy + vogelDiskSample( 0, 5, phi ) * radius, shadowCoord.z ) ) +
					texture( shadowMap, vec3( shadowCoord.xy + vogelDiskSample( 1, 5, phi ) * radius, shadowCoord.z ) ) +
					texture( shadowMap, vec3( shadowCoord.xy + vogelDiskSample( 2, 5, phi ) * radius, shadowCoord.z ) ) +
					texture( shadowMap, vec3( shadowCoord.xy + vogelDiskSample( 3, 5, phi ) * radius, shadowCoord.z ) ) +
					texture( shadowMap, vec3( shadowCoord.xy + vogelDiskSample( 4, 5, phi ) * radius, shadowCoord.z ) )
				) * 0.2;
			}
			return mix( 1.0, shadow, shadowIntensity );
		}
	#elif defined( SHADOWMAP_TYPE_VSM )
		float getShadow( sampler2D shadowMap, vec2 shadowMapSize, float shadowIntensity, float shadowBias, float shadowRadius, vec4 shadowCoord ) {
			float shadow = 1.0;
			shadowCoord.xyz /= shadowCoord.w;
			#ifdef USE_REVERSED_DEPTH_BUFFER
				shadowCoord.z -= shadowBias;
			#else
				shadowCoord.z += shadowBias;
			#endif
			bool inFrustum = shadowCoord.x >= 0.0 && shadowCoord.x <= 1.0 && shadowCoord.y >= 0.0 && shadowCoord.y <= 1.0;
			bool frustumTest = inFrustum && shadowCoord.z <= 1.0;
			if ( frustumTest ) {
				vec2 distribution = texture2D( shadowMap, shadowCoord.xy ).rg;
				float mean = distribution.x;
				float variance = distribution.y * distribution.y;
				#ifdef USE_REVERSED_DEPTH_BUFFER
					float hard_shadow = step( mean, shadowCoord.z );
				#else
					float hard_shadow = step( shadowCoord.z, mean );
				#endif
				
				if ( hard_shadow == 1.0 ) {
					shadow = 1.0;
				} else {
					variance = max( variance, 0.0000001 );
					float d = shadowCoord.z - mean;
					float p_max = variance / ( variance + d * d );
					p_max = clamp( ( p_max - 0.3 ) / 0.65, 0.0, 1.0 );
					shadow = max( hard_shadow, p_max );
				}
			}
			return mix( 1.0, shadow, shadowIntensity );
		}
	#else
		float getShadow( sampler2D shadowMap, vec2 shadowMapSize, float shadowIntensity, float shadowBias, float shadowRadius, vec4 shadowCoord ) {
			float shadow = 1.0;
			shadowCoord.xyz /= shadowCoord.w;
			#ifdef USE_REVERSED_DEPTH_BUFFER
				shadowCoord.z -= shadowBias;
			#else
				shadowCoord.z += shadowBias;
			#endif
			bool inFrustum = shadowCoord.x >= 0.0 && shadowCoord.x <= 1.0 && shadowCoord.y >= 0.0 && shadowCoord.y <= 1.0;
			bool frustumTest = inFrustum && shadowCoord.z <= 1.0;
			if ( frustumTest ) {
				float depth = texture2D( shadowMap, shadowCoord.xy ).r;
				#ifdef USE_REVERSED_DEPTH_BUFFER
					shadow = step( depth, shadowCoord.z );
				#else
					shadow = step( shadowCoord.z, depth );
				#endif
			}
			return mix( 1.0, shadow, shadowIntensity );
		}
	#endif
	#if NUM_SUN_LIGHT_SHADOWS > 0
		float getSunShadow(
			#if defined( SHADOWMAP_TYPE_PCF )
				sampler2DShadow shadowMap,
			#else
				sampler2D shadowMap,
			#endif
			SunLightShadow sunLightShadow,
			int shadowIndex
		) {
			vec4 shadowWorldPosition = vec4( vSunShadowWorldPosition.xyz + vSunShadowWorldNormal * sunLightShadow.shadowNormalBias, 1.0 );
			float viewDepth = vSunShadowWorldPosition.w;
			int cascadeOffset = shadowIndex * SUN_LIGHT_CASCADES;
			float shadow = 1.0;
			for ( int i = SUN_LIGHT_CASCADES - 1; i >= 0; i -- ) {
				vec4 cascade = sunShadowCascade[ cascadeOffset + i ];
				if ( viewDepth >= cascade.x && viewDepth < cascade.y ) {
					float cascadeShadow = getShadow(
						shadowMap,
						sunLightShadow.shadowMapSize,
						sunLightShadow.shadowIntensity,
						sunLightShadow.shadowBias,
						sunLightShadow.shadowRadius,
						sunShadowMatrix[ cascadeOffset + i ] * shadowWorldPosition
					);
					shadow = mix( cascadeShadow, shadow, smoothstep( cascade.z, cascade.y, viewDepth ) );
				}
			}
			return shadow;
		}
	#endif
	#if NUM_POINT_LIGHT_SHADOWS > 0
	#if defined( SHADOWMAP_TYPE_PCF )
	float getPointShadow( samplerCubeShadow shadowMap, vec2 shadowMapSize, float shadowIntensity, float shadowBias, float shadowRadius, vec4 shadowCoord, float shadowCameraNear, float shadowCameraFar ) {
		float shadow = 1.0;
		vec3 lightToPosition = shadowCoord.xyz;
		vec3 bd3D = normalize( lightToPosition );
		vec3 absVec = abs( lightToPosition );
		float viewSpaceZ = max( max( absVec.x, absVec.y ), absVec.z );
		if ( viewSpaceZ - shadowCameraFar <= 0.0 && viewSpaceZ - shadowCameraNear >= 0.0 ) {
			float lightDistance = length( lightToPosition );
			float depthRange = shadowCameraFar - shadowCameraNear;
			#ifdef USE_REVERSED_DEPTH_BUFFER
				float depthA = - shadowCameraNear / depthRange - shadowBias;
				float depthB = shadowCameraNear * shadowCameraFar / ( depthRange * lightDistance );
			#else
				float depthA = shadowCameraFar / depthRange + shadowBias;
				float depthB = - shadowCameraNear * shadowCameraFar / ( depthRange * lightDistance );
			#endif
			float texelSize = shadowRadius / shadowMapSize.x;
			vec3 absDir = abs( bd3D );
			vec3 tangent = absDir.x > absDir.z ? vec3( 0.0, 1.0, 0.0 ) : vec3( 1.0, 0.0, 0.0 );
			tangent = normalize( cross( bd3D, tangent ) );
			vec3 bitangent = cross( bd3D, tangent );
			float phi = interleavedGradientNoise( gl_FragCoord.xy ) * PI2;
			shadow = 0.0;
			for ( int i = 0; i < 5; i ++ ) {
				vec2 offset = vogelDiskSample( i, 5, phi );
				vec3 direction = bd3D + ( tangent * offset.x + bitangent * offset.y ) * texelSize;
				vec3 absDirection = abs( direction );
				float dp = depthA + depthB / max( max( absDirection.x, absDirection.y ), absDirection.z );
				shadow += texture( shadowMap, vec4( direction, dp ) );
			}
			shadow *= 0.2;
		}
		return mix( 1.0, shadow, shadowIntensity );
	}
	#elif defined( SHADOWMAP_TYPE_BASIC )
	float getPointShadow( samplerCube shadowMap, vec2 shadowMapSize, float shadowIntensity, float shadowBias, float shadowRadius, vec4 shadowCoord, float shadowCameraNear, float shadowCameraFar ) {
		float shadow = 1.0;
		vec3 lightToPosition = shadowCoord.xyz;
		vec3 absVec = abs( lightToPosition );
		float viewSpaceZ = max( max( absVec.x, absVec.y ), absVec.z );
		if ( viewSpaceZ - shadowCameraFar <= 0.0 && viewSpaceZ - shadowCameraNear >= 0.0 ) {
			float dp = ( shadowCameraFar * ( viewSpaceZ - shadowCameraNear ) ) / ( viewSpaceZ * ( shadowCameraFar - shadowCameraNear ) );
			dp += shadowBias;
			vec3 bd3D = normalize( lightToPosition );
			float depth = textureCube( shadowMap, bd3D ).r;
			#ifdef USE_REVERSED_DEPTH_BUFFER
				depth = 1.0 - depth;
			#endif
			shadow = step( dp, depth );
		}
		return mix( 1.0, shadow, shadowIntensity );
	}
	#endif
	#endif
#endif`,Mh=`#if NUM_SPOT_LIGHT_COORDS > 0
	uniform mat4 spotLightMatrix[ NUM_SPOT_LIGHT_COORDS ];
	varying vec4 vSpotLightCoord[ NUM_SPOT_LIGHT_COORDS ];
#endif
#ifdef USE_SHADOWMAP
	#if NUM_SUN_LIGHT_SHADOWS > 0
		varying vec4 vSunShadowWorldPosition;
		varying vec3 vSunShadowWorldNormal;
	#endif
	#if NUM_DIR_LIGHT_SHADOWS > 0
		uniform mat4 directionalShadowMatrix[ NUM_DIR_LIGHT_SHADOWS ];
		varying vec4 vDirectionalShadowCoord[ NUM_DIR_LIGHT_SHADOWS ];
		struct DirectionalLightShadow {
			float shadowIntensity;
			float shadowBias;
			float shadowNormalBias;
			float shadowRadius;
			vec2 shadowMapSize;
		};
		uniform DirectionalLightShadow directionalLightShadows[ NUM_DIR_LIGHT_SHADOWS ];
	#endif
	#if NUM_SPOT_LIGHT_SHADOWS > 0
		struct SpotLightShadow {
			float shadowIntensity;
			float shadowBias;
			float shadowNormalBias;
			float shadowRadius;
			vec2 shadowMapSize;
		};
		uniform SpotLightShadow spotLightShadows[ NUM_SPOT_LIGHT_SHADOWS ];
	#endif
	#if NUM_POINT_LIGHT_SHADOWS > 0
		uniform mat4 pointShadowMatrix[ NUM_POINT_LIGHT_SHADOWS ];
		varying vec4 vPointShadowCoord[ NUM_POINT_LIGHT_SHADOWS ];
		struct PointLightShadow {
			float shadowIntensity;
			float shadowBias;
			float shadowNormalBias;
			float shadowRadius;
			vec2 shadowMapSize;
			float shadowCameraNear;
			float shadowCameraFar;
		};
		uniform PointLightShadow pointLightShadows[ NUM_POINT_LIGHT_SHADOWS ];
	#endif
#endif`,yh=`#if ( defined( USE_SHADOWMAP ) && ( NUM_DIR_LIGHT_SHADOWS > 0 || NUM_SUN_LIGHT_SHADOWS > 0 || NUM_POINT_LIGHT_SHADOWS > 0 ) ) || ( NUM_SPOT_LIGHT_COORDS > 0 )
	#ifdef HAS_NORMAL
		vec3 shadowWorldNormal = transformNormalByInverseViewMatrix( transformedNormal, viewMatrix );
	#else
		vec3 shadowWorldNormal = vec3( 0.0 );
	#endif
	vec4 shadowWorldPosition;
#endif
#if defined( USE_SHADOWMAP )
	#if NUM_SUN_LIGHT_SHADOWS > 0
		vSunShadowWorldPosition = vec4( worldPosition.xyz, - mvPosition.z );
		vSunShadowWorldNormal = shadowWorldNormal;
	#endif
	#if NUM_DIR_LIGHT_SHADOWS > 0
		#pragma unroll_loop_start
		for ( int i = 0; i < NUM_DIR_LIGHT_SHADOWS; i ++ ) {
			shadowWorldPosition = worldPosition + vec4( shadowWorldNormal * directionalLightShadows[ i ].shadowNormalBias, 0 );
			vDirectionalShadowCoord[ i ] = directionalShadowMatrix[ i ] * shadowWorldPosition;
		}
		#pragma unroll_loop_end
	#endif
	#if NUM_POINT_LIGHT_SHADOWS > 0
		#pragma unroll_loop_start
		for ( int i = 0; i < NUM_POINT_LIGHT_SHADOWS; i ++ ) {
			shadowWorldPosition = worldPosition + vec4( shadowWorldNormal * pointLightShadows[ i ].shadowNormalBias, 0 );
			vPointShadowCoord[ i ] = pointShadowMatrix[ i ] * shadowWorldPosition;
		}
		#pragma unroll_loop_end
	#endif
#endif
#if NUM_SPOT_LIGHT_COORDS > 0
	#pragma unroll_loop_start
	for ( int i = 0; i < NUM_SPOT_LIGHT_COORDS; i ++ ) {
		shadowWorldPosition = worldPosition;
		#if ( defined( USE_SHADOWMAP ) && UNROLLED_LOOP_INDEX < NUM_SPOT_LIGHT_SHADOWS )
			shadowWorldPosition.xyz += shadowWorldNormal * spotLightShadows[ i ].shadowNormalBias;
		#endif
		vSpotLightCoord[ i ] = spotLightMatrix[ i ] * shadowWorldPosition;
	}
	#pragma unroll_loop_end
#endif`,Th=`float getShadowMask() {
	float shadow = 1.0;
	#ifdef USE_SHADOWMAP
	#if NUM_SUN_LIGHT_SHADOWS > 0
	SunLightShadow sunLight;
	#pragma unroll_loop_start
	for ( int i = 0; i < NUM_SUN_LIGHT_SHADOWS; i ++ ) {
		sunLight = sunLightShadows[ i ];
		shadow *= receiveShadow ? getSunShadow( sunShadowMap[ i ], sunLight, UNROLLED_LOOP_INDEX ) : 1.0;
	}
	#pragma unroll_loop_end
	#endif
	#if NUM_DIR_LIGHT_SHADOWS > 0
	DirectionalLightShadow directionalLight;
	#pragma unroll_loop_start
	for ( int i = 0; i < NUM_DIR_LIGHT_SHADOWS; i ++ ) {
		directionalLight = directionalLightShadows[ i ];
		shadow *= receiveShadow ? getShadow( directionalShadowMap[ i ], directionalLight.shadowMapSize, directionalLight.shadowIntensity, directionalLight.shadowBias, directionalLight.shadowRadius, vDirectionalShadowCoord[ i ] ) : 1.0;
	}
	#pragma unroll_loop_end
	#endif
	#if NUM_SPOT_LIGHT_SHADOWS > 0
	SpotLightShadow spotLight;
	#pragma unroll_loop_start
	for ( int i = 0; i < NUM_SPOT_LIGHT_SHADOWS; i ++ ) {
		spotLight = spotLightShadows[ i ];
		shadow *= receiveShadow ? getShadow( spotShadowMap[ i ], spotLight.shadowMapSize, spotLight.shadowIntensity, spotLight.shadowBias, spotLight.shadowRadius, vSpotLightCoord[ i ] ) : 1.0;
	}
	#pragma unroll_loop_end
	#endif
	#if NUM_POINT_LIGHT_SHADOWS > 0 && ( defined( SHADOWMAP_TYPE_PCF ) || defined( SHADOWMAP_TYPE_BASIC ) )
	PointLightShadow pointLight;
	#pragma unroll_loop_start
	for ( int i = 0; i < NUM_POINT_LIGHT_SHADOWS; i ++ ) {
		pointLight = pointLightShadows[ i ];
		shadow *= receiveShadow ? getPointShadow( pointShadowMap[ i ], pointLight.shadowMapSize, pointLight.shadowIntensity, pointLight.shadowBias, pointLight.shadowRadius, vPointShadowCoord[ i ], pointLight.shadowCameraNear, pointLight.shadowCameraFar ) : 1.0;
	}
	#pragma unroll_loop_end
	#endif
	#endif
	return shadow;
}`,Eh=`#ifdef USE_SKINNING
	mat4 boneMatX = getBoneMatrix( skinIndex.x );
	mat4 boneMatY = getBoneMatrix( skinIndex.y );
	mat4 boneMatZ = getBoneMatrix( skinIndex.z );
	mat4 boneMatW = getBoneMatrix( skinIndex.w );
#endif`,bh=`#ifdef USE_SKINNING
	uniform mat4 bindMatrix;
	uniform mat4 bindMatrixInverse;
	uniform highp sampler2D boneTexture;
	mat4 getBoneMatrix( const in float i ) {
		int size = textureSize( boneTexture, 0 ).x;
		int j = int( i ) * 4;
		int x = j % size;
		int y = j / size;
		vec4 v1 = texelFetch( boneTexture, ivec2( x, y ), 0 );
		vec4 v2 = texelFetch( boneTexture, ivec2( x + 1, y ), 0 );
		vec4 v3 = texelFetch( boneTexture, ivec2( x + 2, y ), 0 );
		vec4 v4 = texelFetch( boneTexture, ivec2( x + 3, y ), 0 );
		return mat4( v1, v2, v3, v4 );
	}
#endif`,Ah=`#ifdef USE_SKINNING
	vec4 skinVertex = bindMatrix * vec4( transformed, 1.0 );
	vec4 skinned = vec4( 0.0 );
	skinned += boneMatX * skinVertex * skinWeight.x;
	skinned += boneMatY * skinVertex * skinWeight.y;
	skinned += boneMatZ * skinVertex * skinWeight.z;
	skinned += boneMatW * skinVertex * skinWeight.w;
	transformed = ( bindMatrixInverse * skinned ).xyz;
#endif`,wh=`#ifdef USE_SKINNING
	mat4 skinMatrix = mat4( 0.0 );
	skinMatrix += skinWeight.x * boneMatX;
	skinMatrix += skinWeight.y * boneMatY;
	skinMatrix += skinWeight.z * boneMatZ;
	skinMatrix += skinWeight.w * boneMatW;
	skinMatrix = bindMatrixInverse * skinMatrix * bindMatrix;
	objectNormal = vec4( skinMatrix * vec4( objectNormal, 0.0 ) ).xyz;
	#ifdef USE_TANGENT
		objectTangent = vec4( skinMatrix * vec4( objectTangent, 0.0 ) ).xyz;
	#endif
#endif`,Rh=`float specularStrength;
#ifdef USE_SPECULARMAP
	vec4 texelSpecular = texture2D( specularMap, vSpecularMapUv );
	specularStrength = texelSpecular.r;
#else
	specularStrength = 1.0;
#endif`,Ch=`#ifdef USE_SPECULARMAP
	uniform sampler2D specularMap;
#endif`,Ph=`#if defined( TONE_MAPPING )
	gl_FragColor.rgb = toneMapping( gl_FragColor.rgb );
#endif`,Dh=`#ifndef saturate
#define saturate( a ) clamp( a, 0.0, 1.0 )
#endif
uniform float toneMappingExposure;
vec3 LinearToneMapping( vec3 color ) {
	return saturate( toneMappingExposure * color );
}
vec3 ReinhardToneMapping( vec3 color ) {
	color *= toneMappingExposure;
	return saturate( color / ( vec3( 1.0 ) + color ) );
}
vec3 CineonToneMapping( vec3 color ) {
	color *= toneMappingExposure;
	color = max( vec3( 0.0 ), color - 0.004 );
	return pow( ( color * ( 6.2 * color + 0.5 ) ) / ( color * ( 6.2 * color + 1.7 ) + 0.06 ), vec3( 2.2 ) );
}
vec3 RRTAndODTFit( vec3 v ) {
	vec3 a = v * ( v + 0.0245786 ) - 0.000090537;
	vec3 b = v * ( 0.983729 * v + 0.4329510 ) + 0.238081;
	return a / b;
}
vec3 ACESFilmicToneMapping( vec3 color ) {
	const mat3 ACESInputMat = mat3(
		vec3( 0.59719, 0.07600, 0.02840 ),		vec3( 0.35458, 0.90834, 0.13383 ),
		vec3( 0.04823, 0.01566, 0.83777 )
	);
	const mat3 ACESOutputMat = mat3(
		vec3(  1.60475, -0.10208, -0.00327 ),		vec3( -0.53108,  1.10813, -0.07276 ),
		vec3( -0.07367, -0.00605,  1.07602 )
	);
	color *= toneMappingExposure / 0.6;
	color = ACESInputMat * color;
	color = RRTAndODTFit( color );
	color = ACESOutputMat * color;
	return saturate( color );
}
const mat3 LINEAR_REC2020_TO_LINEAR_SRGB = mat3(
	vec3( 1.6605, - 0.1246, - 0.0182 ),
	vec3( - 0.5876, 1.1329, - 0.1006 ),
	vec3( - 0.0728, - 0.0083, 1.1187 )
);
const mat3 LINEAR_SRGB_TO_LINEAR_REC2020 = mat3(
	vec3( 0.6274, 0.0691, 0.0164 ),
	vec3( 0.3293, 0.9195, 0.0880 ),
	vec3( 0.0433, 0.0113, 0.8956 )
);
vec3 agxDefaultContrastApprox( vec3 x ) {
	vec3 x2 = x * x;
	vec3 x4 = x2 * x2;
	return + 15.5 * x4 * x2
		- 40.14 * x4 * x
		+ 31.96 * x4
		- 6.868 * x2 * x
		+ 0.4298 * x2
		+ 0.1191 * x
		- 0.00232;
}
vec3 AgXToneMapping( vec3 color ) {
	const mat3 AgXInsetMatrix = mat3(
		vec3( 0.856627153315983, 0.137318972929847, 0.11189821299995 ),
		vec3( 0.0951212405381588, 0.761241990602591, 0.0767994186031903 ),
		vec3( 0.0482516061458583, 0.101439036467562, 0.811302368396859 )
	);
	const mat3 AgXOutsetMatrix = mat3(
		vec3( 1.1271005818144368, - 0.1413297634984383, - 0.14132976349843826 ),
		vec3( - 0.11060664309660323, 1.157823702216272, - 0.11060664309660294 ),
		vec3( - 0.016493938717834573, - 0.016493938717834257, 1.2519364065950405 )
	);
	const float AgxMinEv = - 12.47393;	const float AgxMaxEv = 4.026069;
	color *= toneMappingExposure;
	color = LINEAR_SRGB_TO_LINEAR_REC2020 * color;
	color = AgXInsetMatrix * color;
	color = max( color, 1e-10 );	color = log2( color );
	color = ( color - AgxMinEv ) / ( AgxMaxEv - AgxMinEv );
	color = clamp( color, 0.0, 1.0 );
	color = agxDefaultContrastApprox( color );
	color = AgXOutsetMatrix * color;
	color = pow( max( vec3( 0.0 ), color ), vec3( 2.2 ) );
	color = LINEAR_REC2020_TO_LINEAR_SRGB * color;
	color = clamp( color, 0.0, 1.0 );
	return color;
}
vec3 NeutralToneMapping( vec3 color ) {
	const float StartCompression = 0.8 - 0.04;
	const float Desaturation = 0.15;
	color *= toneMappingExposure;
	float x = min( color.r, min( color.g, color.b ) );
	float offset = x < 0.08 ? x - 6.25 * x * x : 0.04;
	color -= offset;
	float peak = max( color.r, max( color.g, color.b ) );
	if ( peak < StartCompression ) return color;
	float d = 1. - StartCompression;
	float newPeak = 1. - d * d / ( peak + d - StartCompression );
	color *= newPeak / peak;
	float g = 1. - 1. / ( Desaturation * ( peak - newPeak ) + 1. );
	return mix( color, vec3( newPeak ), g );
}
vec3 CustomToneMapping( vec3 color ) { return color; }`,Lh=`#ifdef USE_TRANSMISSION
	material.transmission = transmission;
	material.transmissionAlpha = 1.0;
	material.thickness = thickness;
	material.attenuationDistance = attenuationDistance;
	material.attenuationColor = attenuationColor;
	#ifdef USE_TRANSMISSIONMAP
		material.transmission *= texture2D( transmissionMap, vTransmissionMapUv ).r;
	#endif
	#ifdef USE_THICKNESSMAP
		material.thickness *= texture2D( thicknessMap, vThicknessMapUv ).g;
	#endif
	vec3 pos = vWorldPosition;
	vec3 v = normalize( cameraPosition - pos );
	vec3 n = transformNormalByInverseViewMatrix( normal, viewMatrix );
	vec4 transmitted = getIBLVolumeRefraction(
		n, v, material.roughness, material.diffuseContribution, material.specularColorBlended, material.specularF90,
		pos, modelMatrix, viewMatrix, projectionMatrix, material.dispersion, material.ior, material.thickness,
		material.attenuationColor, material.attenuationDistance );
	material.transmissionAlpha = mix( material.transmissionAlpha, transmitted.a, material.transmission );
	totalDiffuse = mix( totalDiffuse, transmitted.rgb, material.transmission );
#endif`,Nh=`#ifdef USE_TRANSMISSION
	uniform float transmission;
	uniform float thickness;
	uniform float attenuationDistance;
	uniform vec3 attenuationColor;
	#ifdef USE_TRANSMISSIONMAP
		uniform sampler2D transmissionMap;
	#endif
	#ifdef USE_THICKNESSMAP
		uniform sampler2D thicknessMap;
	#endif
	uniform vec2 transmissionSamplerSize;
	uniform sampler2D transmissionSamplerMap;
	uniform mat4 modelMatrix;
	uniform mat4 projectionMatrix;
	varying vec3 vWorldPosition;
	float w0( float a ) {
		return ( 1.0 / 6.0 ) * ( a * ( a * ( - a + 3.0 ) - 3.0 ) + 1.0 );
	}
	float w1( float a ) {
		return ( 1.0 / 6.0 ) * ( a *  a * ( 3.0 * a - 6.0 ) + 4.0 );
	}
	float w2( float a ){
		return ( 1.0 / 6.0 ) * ( a * ( a * ( - 3.0 * a + 3.0 ) + 3.0 ) + 1.0 );
	}
	float w3( float a ) {
		return ( 1.0 / 6.0 ) * ( a * a * a );
	}
	float g0( float a ) {
		return w0( a ) + w1( a );
	}
	float g1( float a ) {
		return w2( a ) + w3( a );
	}
	float h0( float a ) {
		return - 1.0 + w1( a ) / ( w0( a ) + w1( a ) );
	}
	float h1( float a ) {
		return 1.0 + w3( a ) / ( w2( a ) + w3( a ) );
	}
	vec4 bicubic( sampler2D tex, vec2 uv, vec4 texelSize, float lod ) {
		uv = uv * texelSize.zw + 0.5;
		vec2 iuv = floor( uv );
		vec2 fuv = fract( uv );
		float g0x = g0( fuv.x );
		float g1x = g1( fuv.x );
		float h0x = h0( fuv.x );
		float h1x = h1( fuv.x );
		float h0y = h0( fuv.y );
		float h1y = h1( fuv.y );
		vec2 p0 = ( vec2( iuv.x + h0x, iuv.y + h0y ) - 0.5 ) * texelSize.xy;
		vec2 p1 = ( vec2( iuv.x + h1x, iuv.y + h0y ) - 0.5 ) * texelSize.xy;
		vec2 p2 = ( vec2( iuv.x + h0x, iuv.y + h1y ) - 0.5 ) * texelSize.xy;
		vec2 p3 = ( vec2( iuv.x + h1x, iuv.y + h1y ) - 0.5 ) * texelSize.xy;
		return g0( fuv.y ) * ( g0x * textureLod( tex, p0, lod ) + g1x * textureLod( tex, p1, lod ) ) +
			g1( fuv.y ) * ( g0x * textureLod( tex, p2, lod ) + g1x * textureLod( tex, p3, lod ) );
	}
	vec4 textureBicubic( sampler2D sampler, vec2 uv, float lod ) {
		vec2 fLodSize = vec2( textureSize( sampler, int( lod ) ) );
		vec2 cLodSize = vec2( textureSize( sampler, int( lod + 1.0 ) ) );
		vec2 fLodSizeInv = 1.0 / fLodSize;
		vec2 cLodSizeInv = 1.0 / cLodSize;
		vec4 fSample = bicubic( sampler, uv, vec4( fLodSizeInv, fLodSize ), floor( lod ) );
		vec4 cSample = bicubic( sampler, uv, vec4( cLodSizeInv, cLodSize ), ceil( lod ) );
		return mix( fSample, cSample, fract( lod ) );
	}
	vec3 getVolumeTransmissionRay( const in vec3 n, const in vec3 v, const in float thickness, const in float ior, const in mat4 modelMatrix ) {
		vec3 refractionVector = refract( - v, normalize( n ), 1.0 / ior );
		vec3 modelScale;
		modelScale.x = length( vec3( modelMatrix[ 0 ].xyz ) );
		modelScale.y = length( vec3( modelMatrix[ 1 ].xyz ) );
		modelScale.z = length( vec3( modelMatrix[ 2 ].xyz ) );
		return normalize( refractionVector ) * thickness * modelScale;
	}
	float applyIorToRoughness( const in float roughness, const in float ior ) {
		return roughness * clamp( ior * 2.0 - 2.0, 0.0, 1.0 );
	}
	vec4 getTransmissionSample( const in vec2 fragCoord, const in float roughness, const in float ior ) {
		float lod = log2( transmissionSamplerSize.x ) * applyIorToRoughness( roughness, ior );
		return textureBicubic( transmissionSamplerMap, fragCoord.xy, lod );
	}
	vec3 volumeAttenuation( const in float transmissionDistance, const in vec3 attenuationColor, const in float attenuationDistance ) {
		if ( isinf( attenuationDistance ) ) {
			return vec3( 1.0 );
		} else {
			vec3 attenuationCoefficient = -log( attenuationColor ) / attenuationDistance;
			vec3 transmittance = exp( - attenuationCoefficient * transmissionDistance );			return transmittance;
		}
	}
	vec4 getIBLVolumeRefraction( const in vec3 n, const in vec3 v, const in float roughness, const in vec3 diffuseColor,
		const in vec3 specularColor, const in float specularF90, const in vec3 position, const in mat4 modelMatrix,
		const in mat4 viewMatrix, const in mat4 projMatrix, const in float dispersion, const in float ior, const in float thickness,
		const in vec3 attenuationColor, const in float attenuationDistance ) {
		vec4 transmittedLight;
		vec3 transmittance;
		#ifdef USE_DISPERSION
			float halfSpread = ( ior - 1.0 ) * 0.025 * dispersion;
			vec3 iors = vec3( ior - halfSpread, ior, ior + halfSpread );
			for ( int i = 0; i < 3; i ++ ) {
				vec3 transmissionRay = getVolumeTransmissionRay( n, v, thickness, iors[ i ], modelMatrix );
				vec3 refractedRayExit = position + transmissionRay;
				vec4 ndcPos = projMatrix * viewMatrix * vec4( refractedRayExit, 1.0 );
				vec2 refractionCoords = ndcPos.xy / ndcPos.w;
				refractionCoords += 1.0;
				refractionCoords /= 2.0;
				vec4 transmissionSample = getTransmissionSample( refractionCoords, roughness, iors[ i ] );
				transmittedLight[ i ] = transmissionSample[ i ];
				transmittedLight.a += transmissionSample.a;
				transmittance[ i ] = diffuseColor[ i ] * volumeAttenuation( length( transmissionRay ), attenuationColor, attenuationDistance )[ i ];
			}
			transmittedLight.a /= 3.0;
		#else
			vec3 transmissionRay = getVolumeTransmissionRay( n, v, thickness, ior, modelMatrix );
			vec3 refractedRayExit = position + transmissionRay;
			vec4 ndcPos = projMatrix * viewMatrix * vec4( refractedRayExit, 1.0 );
			vec2 refractionCoords = ndcPos.xy / ndcPos.w;
			refractionCoords += 1.0;
			refractionCoords /= 2.0;
			transmittedLight = getTransmissionSample( refractionCoords, roughness, ior );
			transmittance = diffuseColor * volumeAttenuation( length( transmissionRay ), attenuationColor, attenuationDistance );
		#endif
		vec3 attenuatedColor = transmittance * transmittedLight.rgb;
		vec3 F = EnvironmentBRDF( n, v, specularColor, specularF90, roughness );
		float transmittanceFactor = ( transmittance.r + transmittance.g + transmittance.b ) / 3.0;
		return vec4( ( 1.0 - F ) * attenuatedColor, 1.0 - ( 1.0 - transmittedLight.a ) * transmittanceFactor );
	}
#endif`,Ih=`#if defined( USE_UV ) || defined( USE_ANISOTROPY )
	varying vec2 vUv;
#endif
#ifdef USE_MAP
	varying vec2 vMapUv;
#endif
#ifdef USE_ALPHAMAP
	varying vec2 vAlphaMapUv;
#endif
#ifdef USE_LIGHTMAP
	varying vec2 vLightMapUv;
#endif
#ifdef USE_AOMAP
	varying vec2 vAoMapUv;
#endif
#ifdef USE_BUMPMAP
	varying vec2 vBumpMapUv;
#endif
#ifdef USE_NORMALMAP
	varying vec2 vNormalMapUv;
#endif
#ifdef USE_EMISSIVEMAP
	varying vec2 vEmissiveMapUv;
#endif
#ifdef USE_METALNESSMAP
	varying vec2 vMetalnessMapUv;
#endif
#ifdef USE_ROUGHNESSMAP
	varying vec2 vRoughnessMapUv;
#endif
#ifdef USE_DIFFUSE_ROUGHNESSMAP
	varying vec2 vDiffuseRoughnessMapUv;
#endif
#ifdef USE_ANISOTROPYMAP
	varying vec2 vAnisotropyMapUv;
#endif
#ifdef USE_CLEARCOATMAP
	varying vec2 vClearcoatMapUv;
#endif
#ifdef USE_CLEARCOAT_NORMALMAP
	varying vec2 vClearcoatNormalMapUv;
#endif
#ifdef USE_CLEARCOAT_ROUGHNESSMAP
	varying vec2 vClearcoatRoughnessMapUv;
#endif
#ifdef USE_IRIDESCENCEMAP
	varying vec2 vIridescenceMapUv;
#endif
#ifdef USE_IRIDESCENCE_THICKNESSMAP
	varying vec2 vIridescenceThicknessMapUv;
#endif
#ifdef USE_SHEEN_COLORMAP
	varying vec2 vSheenColorMapUv;
#endif
#ifdef USE_SHEEN_ROUGHNESSMAP
	varying vec2 vSheenRoughnessMapUv;
#endif
#ifdef USE_SPECULARMAP
	varying vec2 vSpecularMapUv;
#endif
#ifdef USE_SPECULAR_COLORMAP
	varying vec2 vSpecularColorMapUv;
#endif
#ifdef USE_SPECULAR_INTENSITYMAP
	varying vec2 vSpecularIntensityMapUv;
#endif
#ifdef USE_TRANSMISSIONMAP
	uniform mat3 transmissionMapTransform;
	varying vec2 vTransmissionMapUv;
#endif
#ifdef USE_THICKNESSMAP
	uniform mat3 thicknessMapTransform;
	varying vec2 vThicknessMapUv;
#endif`,Uh=`#if defined( USE_UV ) || defined( USE_ANISOTROPY )
	varying vec2 vUv;
#endif
#ifdef USE_MAP
	uniform mat3 mapTransform;
	varying vec2 vMapUv;
#endif
#ifdef USE_ALPHAMAP
	uniform mat3 alphaMapTransform;
	varying vec2 vAlphaMapUv;
#endif
#ifdef USE_LIGHTMAP
	uniform mat3 lightMapTransform;
	varying vec2 vLightMapUv;
#endif
#ifdef USE_AOMAP
	uniform mat3 aoMapTransform;
	varying vec2 vAoMapUv;
#endif
#ifdef USE_BUMPMAP
	uniform mat3 bumpMapTransform;
	varying vec2 vBumpMapUv;
#endif
#ifdef USE_NORMALMAP
	uniform mat3 normalMapTransform;
	varying vec2 vNormalMapUv;
#endif
#ifdef USE_DISPLACEMENTMAP
	uniform mat3 displacementMapTransform;
	varying vec2 vDisplacementMapUv;
#endif
#ifdef USE_EMISSIVEMAP
	uniform mat3 emissiveMapTransform;
	varying vec2 vEmissiveMapUv;
#endif
#ifdef USE_METALNESSMAP
	uniform mat3 metalnessMapTransform;
	varying vec2 vMetalnessMapUv;
#endif
#ifdef USE_ROUGHNESSMAP
	uniform mat3 roughnessMapTransform;
	varying vec2 vRoughnessMapUv;
#endif
#ifdef USE_DIFFUSE_ROUGHNESSMAP
	uniform mat3 diffuseRoughnessMapTransform;
	varying vec2 vDiffuseRoughnessMapUv;
#endif
#ifdef USE_ANISOTROPYMAP
	uniform mat3 anisotropyMapTransform;
	varying vec2 vAnisotropyMapUv;
#endif
#ifdef USE_CLEARCOATMAP
	uniform mat3 clearcoatMapTransform;
	varying vec2 vClearcoatMapUv;
#endif
#ifdef USE_CLEARCOAT_NORMALMAP
	uniform mat3 clearcoatNormalMapTransform;
	varying vec2 vClearcoatNormalMapUv;
#endif
#ifdef USE_CLEARCOAT_ROUGHNESSMAP
	uniform mat3 clearcoatRoughnessMapTransform;
	varying vec2 vClearcoatRoughnessMapUv;
#endif
#ifdef USE_SHEEN_COLORMAP
	uniform mat3 sheenColorMapTransform;
	varying vec2 vSheenColorMapUv;
#endif
#ifdef USE_SHEEN_ROUGHNESSMAP
	uniform mat3 sheenRoughnessMapTransform;
	varying vec2 vSheenRoughnessMapUv;
#endif
#ifdef USE_IRIDESCENCEMAP
	uniform mat3 iridescenceMapTransform;
	varying vec2 vIridescenceMapUv;
#endif
#ifdef USE_IRIDESCENCE_THICKNESSMAP
	uniform mat3 iridescenceThicknessMapTransform;
	varying vec2 vIridescenceThicknessMapUv;
#endif
#ifdef USE_SPECULARMAP
	uniform mat3 specularMapTransform;
	varying vec2 vSpecularMapUv;
#endif
#ifdef USE_SPECULAR_COLORMAP
	uniform mat3 specularColorMapTransform;
	varying vec2 vSpecularColorMapUv;
#endif
#ifdef USE_SPECULAR_INTENSITYMAP
	uniform mat3 specularIntensityMapTransform;
	varying vec2 vSpecularIntensityMapUv;
#endif
#ifdef USE_TRANSMISSIONMAP
	uniform mat3 transmissionMapTransform;
	varying vec2 vTransmissionMapUv;
#endif
#ifdef USE_THICKNESSMAP
	uniform mat3 thicknessMapTransform;
	varying vec2 vThicknessMapUv;
#endif`,Fh=`#if defined( USE_UV ) || defined( USE_ANISOTROPY )
	vUv = vec3( uv, 1 ).xy;
#endif
#ifdef USE_MAP
	vMapUv = ( mapTransform * vec3( MAP_UV, 1 ) ).xy;
#endif
#ifdef USE_ALPHAMAP
	vAlphaMapUv = ( alphaMapTransform * vec3( ALPHAMAP_UV, 1 ) ).xy;
#endif
#ifdef USE_LIGHTMAP
	vLightMapUv = ( lightMapTransform * vec3( LIGHTMAP_UV, 1 ) ).xy;
#endif
#ifdef USE_AOMAP
	vAoMapUv = ( aoMapTransform * vec3( AOMAP_UV, 1 ) ).xy;
#endif
#ifdef USE_BUMPMAP
	vBumpMapUv = ( bumpMapTransform * vec3( BUMPMAP_UV, 1 ) ).xy;
#endif
#ifdef USE_NORMALMAP
	vNormalMapUv = ( normalMapTransform * vec3( NORMALMAP_UV, 1 ) ).xy;
#endif
#ifdef USE_DISPLACEMENTMAP
	vDisplacementMapUv = ( displacementMapTransform * vec3( DISPLACEMENTMAP_UV, 1 ) ).xy;
#endif
#ifdef USE_EMISSIVEMAP
	vEmissiveMapUv = ( emissiveMapTransform * vec3( EMISSIVEMAP_UV, 1 ) ).xy;
#endif
#ifdef USE_METALNESSMAP
	vMetalnessMapUv = ( metalnessMapTransform * vec3( METALNESSMAP_UV, 1 ) ).xy;
#endif
#ifdef USE_ROUGHNESSMAP
	vRoughnessMapUv = ( roughnessMapTransform * vec3( ROUGHNESSMAP_UV, 1 ) ).xy;
#endif
#ifdef USE_DIFFUSE_ROUGHNESSMAP
	vDiffuseRoughnessMapUv = ( diffuseRoughnessMapTransform * vec3( DIFFUSE_ROUGHNESSMAP_UV, 1 ) ).xy;
#endif
#ifdef USE_ANISOTROPYMAP
	vAnisotropyMapUv = ( anisotropyMapTransform * vec3( ANISOTROPYMAP_UV, 1 ) ).xy;
#endif
#ifdef USE_CLEARCOATMAP
	vClearcoatMapUv = ( clearcoatMapTransform * vec3( CLEARCOATMAP_UV, 1 ) ).xy;
#endif
#ifdef USE_CLEARCOAT_NORMALMAP
	vClearcoatNormalMapUv = ( clearcoatNormalMapTransform * vec3( CLEARCOAT_NORMALMAP_UV, 1 ) ).xy;
#endif
#ifdef USE_CLEARCOAT_ROUGHNESSMAP
	vClearcoatRoughnessMapUv = ( clearcoatRoughnessMapTransform * vec3( CLEARCOAT_ROUGHNESSMAP_UV, 1 ) ).xy;
#endif
#ifdef USE_IRIDESCENCEMAP
	vIridescenceMapUv = ( iridescenceMapTransform * vec3( IRIDESCENCEMAP_UV, 1 ) ).xy;
#endif
#ifdef USE_IRIDESCENCE_THICKNESSMAP
	vIridescenceThicknessMapUv = ( iridescenceThicknessMapTransform * vec3( IRIDESCENCE_THICKNESSMAP_UV, 1 ) ).xy;
#endif
#ifdef USE_SHEEN_COLORMAP
	vSheenColorMapUv = ( sheenColorMapTransform * vec3( SHEEN_COLORMAP_UV, 1 ) ).xy;
#endif
#ifdef USE_SHEEN_ROUGHNESSMAP
	vSheenRoughnessMapUv = ( sheenRoughnessMapTransform * vec3( SHEEN_ROUGHNESSMAP_UV, 1 ) ).xy;
#endif
#ifdef USE_SPECULARMAP
	vSpecularMapUv = ( specularMapTransform * vec3( SPECULARMAP_UV, 1 ) ).xy;
#endif
#ifdef USE_SPECULAR_COLORMAP
	vSpecularColorMapUv = ( specularColorMapTransform * vec3( SPECULAR_COLORMAP_UV, 1 ) ).xy;
#endif
#ifdef USE_SPECULAR_INTENSITYMAP
	vSpecularIntensityMapUv = ( specularIntensityMapTransform * vec3( SPECULAR_INTENSITYMAP_UV, 1 ) ).xy;
#endif
#ifdef USE_TRANSMISSIONMAP
	vTransmissionMapUv = ( transmissionMapTransform * vec3( TRANSMISSIONMAP_UV, 1 ) ).xy;
#endif
#ifdef USE_THICKNESSMAP
	vThicknessMapUv = ( thicknessMapTransform * vec3( THICKNESSMAP_UV, 1 ) ).xy;
#endif`,Oh=`#if defined( USE_ENVMAP ) || defined( DISTANCE ) || defined ( USE_SHADOWMAP ) || defined ( USE_TRANSMISSION ) || NUM_SPOT_LIGHT_COORDS > 0
	vec4 worldPosition = vec4( transformed, 1.0 );
	#ifdef USE_BATCHING
		worldPosition = batchingMatrix * worldPosition;
	#endif
	#ifdef USE_INSTANCING
		worldPosition = instanceMatrix * worldPosition;
	#endif
	worldPosition = modelMatrix * worldPosition;
#endif`;const Bh=`varying vec2 vUv;
uniform mat3 uvTransform;
void main() {
	vUv = ( uvTransform * vec3( uv, 1 ) ).xy;
	gl_Position = vec4( position.xy, 1.0, 1.0 );
}`,zh=`uniform sampler2D t2D;
uniform float backgroundIntensity;
varying vec2 vUv;
void main() {
	vec4 texColor = texture2D( t2D, vUv );
	#ifdef DECODE_VIDEO_TEXTURE
		texColor = vec4( mix( pow( texColor.rgb * 0.9478672986 + vec3( 0.0521327014 ), vec3( 2.4 ) ), texColor.rgb * 0.0773993808, vec3( lessThanEqual( texColor.rgb, vec3( 0.04045 ) ) ) ), texColor.w );
	#endif
	texColor.rgb *= backgroundIntensity;
	gl_FragColor = texColor;
	#include <tonemapping_fragment>
	#include <colorspace_fragment>
}`,Gh=`varying vec3 vWorldDirection;
#include <common>
void main() {
	vWorldDirection = transformDirection( position, modelMatrix );
	#include <begin_vertex>
	#include <project_vertex>
	gl_Position.z = gl_Position.w;
}`,kh=`uniform float backgroundBlurriness;
uniform float backgroundIntensity;
uniform mat3 backgroundRotation;
varying vec3 vWorldDirection;
#include <envmap_common_pars_fragment>
void main() {
	#ifdef ENVMAP_TYPE_PMREM
		vec4 texColor = textureLod( envMap, backgroundRotation * vWorldDirection, roughnessToMip( backgroundBlurriness ) );
	#else
		vec4 texColor = textureCube( envMap, backgroundRotation * vWorldDirection );
	#endif
	texColor.rgb *= backgroundIntensity;
	gl_FragColor = texColor;
	#include <tonemapping_fragment>
	#include <colorspace_fragment>
}`,Hh=`varying vec3 vWorldDirection;
#include <common>
void main() {
	vWorldDirection = transformDirection( position, modelMatrix );
	#include <begin_vertex>
	#include <project_vertex>
	gl_Position.z = gl_Position.w;
}`,Vh=`uniform samplerCube tCube;
uniform float tFlip;
uniform float opacity;
varying vec3 vWorldDirection;
void main() {
	vec4 texColor = textureCube( tCube, vec3( tFlip * vWorldDirection.x, vWorldDirection.yz ) );
	gl_FragColor = texColor;
	gl_FragColor.a *= opacity;
	#include <tonemapping_fragment>
	#include <colorspace_fragment>
}`,Wh=`#include <common>
#include <batching_pars_vertex>
#include <uv_pars_vertex>
#include <displacementmap_pars_vertex>
#include <morphtarget_pars_vertex>
#include <skinning_pars_vertex>
#include <logdepthbuf_pars_vertex>
#include <clipping_planes_pars_vertex>
varying vec2 vHighPrecisionZW;
void main() {
	#include <uv_vertex>
	#include <batching_vertex>
	#include <skinbase_vertex>
	#include <morphinstance_vertex>
	#ifdef USE_DISPLACEMENTMAP
		#include <beginnormal_vertex>
		#include <morphnormal_vertex>
		#include <skinnormal_vertex>
	#endif
	#include <begin_vertex>
	#include <morphtarget_vertex>
	#include <skinning_vertex>
	#include <displacementmap_vertex>
	#include <project_vertex>
	#include <logdepthbuf_vertex>
	#include <clipping_planes_vertex>
	vHighPrecisionZW = gl_Position.zw;
}`,Xh=`#if DEPTH_PACKING == 3200
	uniform float opacity;
#endif
#include <common>
#include <packing>
#include <uv_pars_fragment>
#include <map_pars_fragment>
#include <alphamap_pars_fragment>
#include <alphatest_pars_fragment>
#include <alphahash_pars_fragment>
#include <logdepthbuf_pars_fragment>
#include <clipping_planes_pars_fragment>
varying vec2 vHighPrecisionZW;
void main() {
	vec4 diffuseColor = vec4( 1.0 );
	#include <clipping_planes_fragment>
	#if DEPTH_PACKING == 3200
		diffuseColor.a = opacity;
	#endif
	#include <map_fragment>
	#include <alphamap_fragment>
	#include <alphatest_fragment>
	#include <alphahash_fragment>
	#include <logdepthbuf_fragment>
	#ifdef USE_REVERSED_DEPTH_BUFFER
		float fragCoordZ = vHighPrecisionZW[ 0 ] / vHighPrecisionZW[ 1 ];
	#else
		float fragCoordZ = 0.5 * vHighPrecisionZW[ 0 ] / vHighPrecisionZW[ 1 ] + 0.5;
	#endif
	#if DEPTH_PACKING == 3200
		gl_FragColor = vec4( vec3( 1.0 - fragCoordZ ), opacity );
	#elif DEPTH_PACKING == 3201
		gl_FragColor = packDepthToRGBA( fragCoordZ );
	#elif DEPTH_PACKING == 3202
		gl_FragColor = vec4( packDepthToRGB( fragCoordZ ), 1.0 );
	#elif DEPTH_PACKING == 3203
		gl_FragColor = vec4( packDepthToRG( fragCoordZ ), 0.0, 1.0 );
	#endif
}`,qh=`#define DISTANCE
varying vec3 vWorldPosition;
#include <common>
#include <batching_pars_vertex>
#include <uv_pars_vertex>
#include <displacementmap_pars_vertex>
#include <morphtarget_pars_vertex>
#include <skinning_pars_vertex>
#include <clipping_planes_pars_vertex>
void main() {
	#include <uv_vertex>
	#include <batching_vertex>
	#include <skinbase_vertex>
	#include <morphinstance_vertex>
	#ifdef USE_DISPLACEMENTMAP
		#include <beginnormal_vertex>
		#include <morphnormal_vertex>
		#include <skinnormal_vertex>
	#endif
	#include <begin_vertex>
	#include <morphtarget_vertex>
	#include <skinning_vertex>
	#include <displacementmap_vertex>
	#include <project_vertex>
	#include <worldpos_vertex>
	#include <clipping_planes_vertex>
	vWorldPosition = worldPosition.xyz;
}`,Yh=`#define DISTANCE
uniform vec3 referencePosition;
uniform float nearDistance;
uniform float farDistance;
varying vec3 vWorldPosition;
#include <common>
#include <uv_pars_fragment>
#include <map_pars_fragment>
#include <alphamap_pars_fragment>
#include <alphatest_pars_fragment>
#include <alphahash_pars_fragment>
#include <clipping_planes_pars_fragment>
void main() {
	vec4 diffuseColor = vec4( 1.0 );
	#include <clipping_planes_fragment>
	#include <map_fragment>
	#include <alphamap_fragment>
	#include <alphatest_fragment>
	#include <alphahash_fragment>
	float dist = length( vWorldPosition - referencePosition );
	dist = ( dist - nearDistance ) / ( farDistance - nearDistance );
	dist = saturate( dist );
	gl_FragColor = vec4( dist, 0.0, 0.0, 1.0 );
}`,Zh=`varying vec3 vWorldDirection;
#include <common>
void main() {
	vWorldDirection = transformDirection( position, modelMatrix );
	#include <begin_vertex>
	#include <project_vertex>
}`,Kh=`uniform sampler2D tEquirect;
varying vec3 vWorldDirection;
#include <common>
void main() {
	vec3 direction = normalize( vWorldDirection );
	vec2 sampleUV = equirectUv( direction );
	gl_FragColor = texture2D( tEquirect, sampleUV );
	#include <tonemapping_fragment>
	#include <colorspace_fragment>
}`,Jh=`uniform float scale;
attribute float lineDistance;
varying float vLineDistance;
#include <common>
#include <uv_pars_vertex>
#include <color_pars_vertex>
#include <fog_pars_vertex>
#include <morphtarget_pars_vertex>
#include <logdepthbuf_pars_vertex>
#include <clipping_planes_pars_vertex>
void main() {
	vLineDistance = scale * lineDistance;
	#include <uv_vertex>
	#include <color_vertex>
	#include <morphinstance_vertex>
	#include <morphcolor_vertex>
	#include <begin_vertex>
	#include <morphtarget_vertex>
	#include <project_vertex>
	#include <logdepthbuf_vertex>
	#include <clipping_planes_vertex>
	#include <fog_vertex>
}`,$h=`uniform vec3 diffuse;
uniform float opacity;
uniform float dashSize;
uniform float totalSize;
varying float vLineDistance;
#include <common>
#include <color_pars_fragment>
#include <uv_pars_fragment>
#include <map_pars_fragment>
#include <fog_pars_fragment>
#include <logdepthbuf_pars_fragment>
#include <clipping_planes_pars_fragment>
void main() {
	vec4 diffuseColor = vec4( diffuse, opacity );
	#include <clipping_planes_fragment>
	if ( mod( vLineDistance, totalSize ) > dashSize ) {
		discard;
	}
	vec3 outgoingLight = vec3( 0.0 );
	#include <logdepthbuf_fragment>
	#include <map_fragment>
	#include <color_fragment>
	outgoingLight = diffuseColor.rgb;
	#include <opaque_fragment>
	#include <tonemapping_fragment>
	#include <colorspace_fragment>
	#include <fog_fragment>
	#include <premultiplied_alpha_fragment>
}`,Qh=`#include <common>
#include <batching_pars_vertex>
#include <uv_pars_vertex>
#include <envmap_pars_vertex>
#include <color_pars_vertex>
#include <fog_pars_vertex>
#include <morphtarget_pars_vertex>
#include <skinning_pars_vertex>
#include <logdepthbuf_pars_vertex>
#include <clipping_planes_pars_vertex>
void main() {
	#include <uv_vertex>
	#include <color_vertex>
	#include <morphinstance_vertex>
	#include <morphcolor_vertex>
	#include <batching_vertex>
	#if defined ( USE_ENVMAP ) || defined ( USE_SKINNING )
		#include <beginnormal_vertex>
		#include <morphnormal_vertex>
		#include <skinbase_vertex>
		#include <skinnormal_vertex>
		#include <defaultnormal_vertex>
	#endif
	#include <begin_vertex>
	#include <morphtarget_vertex>
	#include <skinning_vertex>
	#include <project_vertex>
	#include <logdepthbuf_vertex>
	#include <clipping_planes_vertex>
	#include <worldpos_vertex>
	#include <envmap_vertex>
	#include <fog_vertex>
}`,jh=`uniform vec3 diffuse;
uniform float opacity;
#ifndef FLAT_SHADED
	varying vec3 vNormal;
#endif
#include <common>
#include <dithering_pars_fragment>
#include <color_pars_fragment>
#include <uv_pars_fragment>
#include <map_pars_fragment>
#include <alphamap_pars_fragment>
#include <alphatest_pars_fragment>
#include <alphahash_pars_fragment>
#include <aomap_pars_fragment>
#include <lightmap_pars_fragment>
#include <envmap_common_pars_fragment>
#include <envmap_pars_fragment>
#include <fog_pars_fragment>
#include <specularmap_pars_fragment>
#include <logdepthbuf_pars_fragment>
#include <clipping_planes_pars_fragment>
void main() {
	vec4 diffuseColor = vec4( diffuse, opacity );
	#include <clipping_planes_fragment>
	#include <logdepthbuf_fragment>
	#include <map_fragment>
	#include <color_fragment>
	#include <alphamap_fragment>
	#include <alphatest_fragment>
	#include <alphahash_fragment>
	#include <specularmap_fragment>
	ReflectedLight reflectedLight = ReflectedLight( vec3( 0.0 ), vec3( 0.0 ), vec3( 0.0 ), vec3( 0.0 ) );
	#ifdef USE_LIGHTMAP
		vec4 lightMapTexel = texture2D( lightMap, vLightMapUv );
		reflectedLight.indirectDiffuse += lightMapTexel.rgb * lightMapIntensity * RECIPROCAL_PI;
	#else
		reflectedLight.indirectDiffuse += vec3( 1.0 );
	#endif
	#include <aomap_fragment>
	reflectedLight.indirectDiffuse *= diffuseColor.rgb;
	vec3 outgoingLight = reflectedLight.indirectDiffuse;
	#include <envmap_fragment>
	#include <opaque_fragment>
	#include <tonemapping_fragment>
	#include <colorspace_fragment>
	#include <fog_fragment>
	#include <premultiplied_alpha_fragment>
	#include <dithering_fragment>
}`,ed=`#define LAMBERT
varying vec3 vViewPosition;
#include <common>
#include <batching_pars_vertex>
#include <uv_pars_vertex>
#include <displacementmap_pars_vertex>
#include <envmap_pars_vertex>
#include <color_pars_vertex>
#include <fog_pars_vertex>
#include <normal_pars_vertex>
#include <morphtarget_pars_vertex>
#include <skinning_pars_vertex>
#include <shadowmap_pars_vertex>
#include <logdepthbuf_pars_vertex>
#include <clipping_planes_pars_vertex>
void main() {
	#include <uv_vertex>
	#include <color_vertex>
	#include <morphinstance_vertex>
	#include <morphcolor_vertex>
	#include <batching_vertex>
	#include <beginnormal_vertex>
	#include <morphnormal_vertex>
	#include <skinbase_vertex>
	#include <skinnormal_vertex>
	#include <defaultnormal_vertex>
	#include <normal_vertex>
	#include <begin_vertex>
	#include <morphtarget_vertex>
	#include <skinning_vertex>
	#include <displacementmap_vertex>
	#include <project_vertex>
	#include <logdepthbuf_vertex>
	#include <clipping_planes_vertex>
	vViewPosition = - mvPosition.xyz;
	#include <worldpos_vertex>
	#include <envmap_vertex>
	#include <shadowmap_vertex>
	#include <fog_vertex>
}`,td=`#define LAMBERT
uniform vec3 diffuse;
uniform vec3 emissive;
uniform float opacity;
#include <common>
#include <dithering_pars_fragment>
#include <color_pars_fragment>
#include <uv_pars_fragment>
#include <map_pars_fragment>
#include <alphamap_pars_fragment>
#include <alphatest_pars_fragment>
#include <alphahash_pars_fragment>
#include <aomap_pars_fragment>
#include <lightmap_pars_fragment>
#include <emissivemap_pars_fragment>
#include <envmap_common_pars_fragment>
#include <envmap_pars_fragment>
#include <envmap_physical_pars_fragment>
#include <fog_pars_fragment>
#include <bsdfs>
#include <lights_pars_begin>
#include <normal_pars_fragment>
#include <lights_lambert_pars_fragment>
#include <shadowmap_pars_fragment>
#include <bumpmap_pars_fragment>
#include <normalmap_pars_fragment>
#include <specularmap_pars_fragment>
#include <logdepthbuf_pars_fragment>
#include <clipping_planes_pars_fragment>
void main() {
	vec4 diffuseColor = vec4( diffuse, opacity );
	#include <clipping_planes_fragment>
	ReflectedLight reflectedLight = ReflectedLight( vec3( 0.0 ), vec3( 0.0 ), vec3( 0.0 ), vec3( 0.0 ) );
	vec3 totalEmissiveRadiance = emissive;
	#include <logdepthbuf_fragment>
	#include <map_fragment>
	#include <color_fragment>
	#include <alphamap_fragment>
	#include <alphatest_fragment>
	#include <alphahash_fragment>
	#include <specularmap_fragment>
	#include <normal_fragment_begin>
	#include <normal_fragment_maps>
	#include <emissivemap_fragment>
	#include <lights_lambert_fragment>
	#include <lights_fragment_begin>
	#include <lights_fragment_maps>
	#include <lights_fragment_end>
	#include <aomap_fragment>
	vec3 outgoingLight = reflectedLight.directDiffuse + reflectedLight.indirectDiffuse + totalEmissiveRadiance;
	#include <envmap_fragment>
	#include <opaque_fragment>
	#include <tonemapping_fragment>
	#include <colorspace_fragment>
	#include <fog_fragment>
	#include <premultiplied_alpha_fragment>
	#include <dithering_fragment>
}`,nd=`#define MATCAP
varying vec3 vViewPosition;
#include <common>
#include <batching_pars_vertex>
#include <uv_pars_vertex>
#include <color_pars_vertex>
#include <displacementmap_pars_vertex>
#include <fog_pars_vertex>
#include <normal_pars_vertex>
#include <morphtarget_pars_vertex>
#include <skinning_pars_vertex>
#include <logdepthbuf_pars_vertex>
#include <clipping_planes_pars_vertex>
void main() {
	#include <uv_vertex>
	#include <color_vertex>
	#include <morphinstance_vertex>
	#include <morphcolor_vertex>
	#include <batching_vertex>
	#include <beginnormal_vertex>
	#include <morphnormal_vertex>
	#include <skinbase_vertex>
	#include <skinnormal_vertex>
	#include <defaultnormal_vertex>
	#include <normal_vertex>
	#include <begin_vertex>
	#include <morphtarget_vertex>
	#include <skinning_vertex>
	#include <displacementmap_vertex>
	#include <project_vertex>
	#include <logdepthbuf_vertex>
	#include <clipping_planes_vertex>
	#include <fog_vertex>
	vViewPosition = - mvPosition.xyz;
}`,id=`#define MATCAP
uniform vec3 diffuse;
uniform float opacity;
uniform sampler2D matcap;
varying vec3 vViewPosition;
#include <common>
#include <dithering_pars_fragment>
#include <color_pars_fragment>
#include <uv_pars_fragment>
#include <map_pars_fragment>
#include <alphamap_pars_fragment>
#include <alphatest_pars_fragment>
#include <alphahash_pars_fragment>
#include <fog_pars_fragment>
#include <normal_pars_fragment>
#include <bumpmap_pars_fragment>
#include <normalmap_pars_fragment>
#include <logdepthbuf_pars_fragment>
#include <clipping_planes_pars_fragment>
void main() {
	vec4 diffuseColor = vec4( diffuse, opacity );
	#include <clipping_planes_fragment>
	#include <logdepthbuf_fragment>
	#include <map_fragment>
	#include <color_fragment>
	#include <alphamap_fragment>
	#include <alphatest_fragment>
	#include <alphahash_fragment>
	#include <normal_fragment_begin>
	#include <normal_fragment_maps>
	vec3 viewDir = normalize( vViewPosition );
	vec3 x = normalize( vec3( viewDir.z, 0.0, - viewDir.x ) );
	vec3 y = cross( viewDir, x );
	vec2 uv = vec2( dot( x, normal ), dot( y, normal ) ) * 0.495 + 0.5;
	#ifdef USE_MATCAP
		vec4 matcapColor = texture2D( matcap, uv );
	#else
		vec4 matcapColor = vec4( vec3( mix( 0.2, 0.8, uv.y ) ), 1.0 );
	#endif
	vec3 outgoingLight = diffuseColor.rgb * matcapColor.rgb;
	#include <opaque_fragment>
	#include <tonemapping_fragment>
	#include <colorspace_fragment>
	#include <fog_fragment>
	#include <premultiplied_alpha_fragment>
	#include <dithering_fragment>
}`,rd=`#define NORMAL
#if defined( FLAT_SHADED ) || defined( USE_BUMPMAP ) || defined( USE_NORMALMAP_TANGENTSPACE )
	varying vec3 vViewPosition;
#endif
#include <common>
#include <batching_pars_vertex>
#include <uv_pars_vertex>
#include <displacementmap_pars_vertex>
#include <normal_pars_vertex>
#include <morphtarget_pars_vertex>
#include <skinning_pars_vertex>
#include <logdepthbuf_pars_vertex>
#include <clipping_planes_pars_vertex>
void main() {
	#include <uv_vertex>
	#include <batching_vertex>
	#include <beginnormal_vertex>
	#include <morphinstance_vertex>
	#include <morphnormal_vertex>
	#include <skinbase_vertex>
	#include <skinnormal_vertex>
	#include <defaultnormal_vertex>
	#include <normal_vertex>
	#include <begin_vertex>
	#include <morphtarget_vertex>
	#include <skinning_vertex>
	#include <displacementmap_vertex>
	#include <project_vertex>
	#include <logdepthbuf_vertex>
	#include <clipping_planes_vertex>
#if defined( FLAT_SHADED ) || defined( USE_BUMPMAP ) || defined( USE_NORMALMAP_TANGENTSPACE )
	vViewPosition = - mvPosition.xyz;
#endif
}`,sd=`#define NORMAL
uniform float opacity;
#if defined( FLAT_SHADED ) || defined( USE_BUMPMAP ) || defined( USE_NORMALMAP_TANGENTSPACE )
	varying vec3 vViewPosition;
#endif
#include <uv_pars_fragment>
#include <normal_pars_fragment>
#include <bumpmap_pars_fragment>
#include <normalmap_pars_fragment>
#include <logdepthbuf_pars_fragment>
#include <clipping_planes_pars_fragment>
void main() {
	vec4 diffuseColor = vec4( 0.0, 0.0, 0.0, opacity );
	#include <clipping_planes_fragment>
	#include <logdepthbuf_fragment>
	#include <normal_fragment_begin>
	#include <normal_fragment_maps>
	gl_FragColor = vec4( normalize( normal ) * 0.5 + 0.5, diffuseColor.a );
	#ifdef OPAQUE
		gl_FragColor.a = 1.0;
	#endif
}`,ad=`#define PHONG
varying vec3 vViewPosition;
#include <common>
#include <batching_pars_vertex>
#include <uv_pars_vertex>
#include <displacementmap_pars_vertex>
#include <envmap_pars_vertex>
#include <color_pars_vertex>
#include <fog_pars_vertex>
#include <normal_pars_vertex>
#include <morphtarget_pars_vertex>
#include <skinning_pars_vertex>
#include <shadowmap_pars_vertex>
#include <logdepthbuf_pars_vertex>
#include <clipping_planes_pars_vertex>
void main() {
	#include <uv_vertex>
	#include <color_vertex>
	#include <morphcolor_vertex>
	#include <batching_vertex>
	#include <beginnormal_vertex>
	#include <morphinstance_vertex>
	#include <morphnormal_vertex>
	#include <skinbase_vertex>
	#include <skinnormal_vertex>
	#include <defaultnormal_vertex>
	#include <normal_vertex>
	#include <begin_vertex>
	#include <morphtarget_vertex>
	#include <skinning_vertex>
	#include <displacementmap_vertex>
	#include <project_vertex>
	#include <logdepthbuf_vertex>
	#include <clipping_planes_vertex>
	vViewPosition = - mvPosition.xyz;
	#include <worldpos_vertex>
	#include <envmap_vertex>
	#include <shadowmap_vertex>
	#include <fog_vertex>
}`,od=`#define PHONG
uniform vec3 diffuse;
uniform vec3 emissive;
uniform vec3 specular;
uniform float shininess;
uniform float opacity;
#include <common>
#include <dithering_pars_fragment>
#include <color_pars_fragment>
#include <uv_pars_fragment>
#include <map_pars_fragment>
#include <alphamap_pars_fragment>
#include <alphatest_pars_fragment>
#include <alphahash_pars_fragment>
#include <aomap_pars_fragment>
#include <lightmap_pars_fragment>
#include <emissivemap_pars_fragment>
#include <envmap_common_pars_fragment>
#include <envmap_pars_fragment>
#include <envmap_physical_pars_fragment>
#include <fog_pars_fragment>
#include <bsdfs>
#include <lights_pars_begin>
#include <normal_pars_fragment>
#include <lights_phong_pars_fragment>
#include <shadowmap_pars_fragment>
#include <bumpmap_pars_fragment>
#include <normalmap_pars_fragment>
#include <specularmap_pars_fragment>
#include <logdepthbuf_pars_fragment>
#include <clipping_planes_pars_fragment>
void main() {
	vec4 diffuseColor = vec4( diffuse, opacity );
	#include <clipping_planes_fragment>
	ReflectedLight reflectedLight = ReflectedLight( vec3( 0.0 ), vec3( 0.0 ), vec3( 0.0 ), vec3( 0.0 ) );
	vec3 totalEmissiveRadiance = emissive;
	#include <logdepthbuf_fragment>
	#include <map_fragment>
	#include <color_fragment>
	#include <alphamap_fragment>
	#include <alphatest_fragment>
	#include <alphahash_fragment>
	#include <specularmap_fragment>
	#include <normal_fragment_begin>
	#include <normal_fragment_maps>
	#include <emissivemap_fragment>
	#include <lights_phong_fragment>
	#include <lights_fragment_begin>
	#include <lights_fragment_maps>
	#include <lights_fragment_end>
	#include <aomap_fragment>
	vec3 outgoingLight = reflectedLight.directDiffuse + reflectedLight.indirectDiffuse + reflectedLight.directSpecular + reflectedLight.indirectSpecular + totalEmissiveRadiance;
	#include <envmap_fragment>
	#include <opaque_fragment>
	#include <tonemapping_fragment>
	#include <colorspace_fragment>
	#include <fog_fragment>
	#include <premultiplied_alpha_fragment>
	#include <dithering_fragment>
}`,ld=`#define STANDARD
varying vec3 vViewPosition;
#ifdef USE_TRANSMISSION
	varying vec3 vWorldPosition;
#endif
#include <common>
#include <batching_pars_vertex>
#include <uv_pars_vertex>
#include <displacementmap_pars_vertex>
#include <color_pars_vertex>
#include <fog_pars_vertex>
#include <normal_pars_vertex>
#include <morphtarget_pars_vertex>
#include <skinning_pars_vertex>
#include <shadowmap_pars_vertex>
#include <logdepthbuf_pars_vertex>
#include <clipping_planes_pars_vertex>
void main() {
	#include <uv_vertex>
	#include <color_vertex>
	#include <morphinstance_vertex>
	#include <morphcolor_vertex>
	#include <batching_vertex>
	#include <beginnormal_vertex>
	#include <morphnormal_vertex>
	#include <skinbase_vertex>
	#include <skinnormal_vertex>
	#include <defaultnormal_vertex>
	#include <normal_vertex>
	#include <begin_vertex>
	#include <morphtarget_vertex>
	#include <skinning_vertex>
	#include <displacementmap_vertex>
	#include <project_vertex>
	#include <logdepthbuf_vertex>
	#include <clipping_planes_vertex>
	vViewPosition = - mvPosition.xyz;
	#include <worldpos_vertex>
	#include <shadowmap_vertex>
	#include <fog_vertex>
#ifdef USE_TRANSMISSION
	vWorldPosition = worldPosition.xyz;
#endif
}`,cd=`#define STANDARD
#ifdef PHYSICAL
	#define IOR
	#define USE_SPECULAR
#endif
uniform vec3 diffuse;
uniform vec3 emissive;
uniform float roughness;
uniform float metalness;
uniform float opacity;
#ifdef IOR
	uniform float ior;
#endif
#ifdef USE_SPECULAR
	uniform float specularIntensity;
	uniform vec3 specularColor;
	#ifdef USE_SPECULAR_COLORMAP
		uniform sampler2D specularColorMap;
	#endif
	#ifdef USE_SPECULAR_INTENSITYMAP
		uniform sampler2D specularIntensityMap;
	#endif
#endif
#ifdef USE_CLEARCOAT
	uniform float clearcoat;
	uniform float clearcoatRoughness;
#endif
#ifdef USE_DIFFUSE_ROUGHNESS
	uniform float diffuseRoughness;
	#ifdef USE_DIFFUSE_ROUGHNESSMAP
		uniform sampler2D diffuseRoughnessMap;
	#endif
#endif
#ifdef USE_DISPERSION
	uniform float dispersion;
#endif
#ifdef USE_RETROREFLECTION
	uniform float retroreflectivity;
#endif
#ifdef USE_IRIDESCENCE
	uniform float iridescence;
	uniform float iridescenceIOR;
	uniform float iridescenceThicknessMinimum;
	uniform float iridescenceThicknessMaximum;
#endif
#ifdef USE_SHEEN
	uniform vec3 sheenColor;
	uniform float sheenRoughness;
	#ifdef USE_SHEEN_COLORMAP
		uniform sampler2D sheenColorMap;
	#endif
	#ifdef USE_SHEEN_ROUGHNESSMAP
		uniform sampler2D sheenRoughnessMap;
	#endif
#endif
#ifdef USE_ANISOTROPY
	uniform vec2 anisotropyVector;
	#ifdef USE_ANISOTROPYMAP
		uniform sampler2D anisotropyMap;
	#endif
#endif
varying vec3 vViewPosition;
#include <common>
#include <dithering_pars_fragment>
#include <color_pars_fragment>
#include <uv_pars_fragment>
#include <map_pars_fragment>
#include <alphamap_pars_fragment>
#include <alphatest_pars_fragment>
#include <alphahash_pars_fragment>
#include <aomap_pars_fragment>
#include <lightmap_pars_fragment>
#include <emissivemap_pars_fragment>
#include <iridescence_fragment>
#include <envmap_common_pars_fragment>
#include <envmap_physical_pars_fragment>
#include <fog_pars_fragment>
#include <lights_pars_begin>
#include <normal_pars_fragment>
#include <lights_physical_pars_fragment>
#include <transmission_pars_fragment>
#include <shadowmap_pars_fragment>
#include <bumpmap_pars_fragment>
#include <normalmap_pars_fragment>
#include <clearcoat_pars_fragment>
#include <iridescence_pars_fragment>
#include <roughnessmap_pars_fragment>
#include <metalnessmap_pars_fragment>
#include <logdepthbuf_pars_fragment>
#include <clipping_planes_pars_fragment>
void main() {
	vec4 diffuseColor = vec4( diffuse, opacity );
	#include <clipping_planes_fragment>
	ReflectedLight reflectedLight = ReflectedLight( vec3( 0.0 ), vec3( 0.0 ), vec3( 0.0 ), vec3( 0.0 ) );
	vec3 totalEmissiveRadiance = emissive;
	#include <logdepthbuf_fragment>
	#include <map_fragment>
	#include <color_fragment>
	#include <alphamap_fragment>
	#include <alphatest_fragment>
	#include <alphahash_fragment>
	#include <roughnessmap_fragment>
	#include <metalnessmap_fragment>
	#include <normal_fragment_begin>
	#include <normal_fragment_maps>
	#include <clearcoat_normal_fragment_begin>
	#include <clearcoat_normal_fragment_maps>
	#include <emissivemap_fragment>
	#include <lights_physical_fragment>
	#include <lights_fragment_begin>
	#include <lights_fragment_maps>
	#include <lights_fragment_end>
	#include <aomap_fragment>
	vec3 totalDiffuse = reflectedLight.directDiffuse + reflectedLight.indirectDiffuse;
	vec3 totalSpecular = reflectedLight.directSpecular + reflectedLight.indirectSpecular;
	#include <transmission_fragment>
	vec3 outgoingLight = totalDiffuse + totalSpecular + totalEmissiveRadiance;
	#ifdef USE_SHEEN
 
		outgoingLight = outgoingLight + sheenSpecularDirect + sheenSpecularIndirect;
 
 	#endif
	#ifdef USE_CLEARCOAT
		float dotNVcc = saturate( dot( geometryClearcoatNormal, geometryViewDir ) );
		vec3 Fcc = F_Schlick( material.clearcoatF0, material.clearcoatF90, dotNVcc );
		outgoingLight = outgoingLight * ( 1.0 - material.clearcoat * Fcc ) + ( clearcoatSpecularDirect + clearcoatSpecularIndirect ) * material.clearcoat;
	#endif
	#include <opaque_fragment>
	#include <tonemapping_fragment>
	#include <colorspace_fragment>
	#include <fog_fragment>
	#include <premultiplied_alpha_fragment>
	#include <dithering_fragment>
}`,ud=`#define TOON
varying vec3 vViewPosition;
#include <common>
#include <batching_pars_vertex>
#include <uv_pars_vertex>
#include <displacementmap_pars_vertex>
#include <color_pars_vertex>
#include <fog_pars_vertex>
#include <normal_pars_vertex>
#include <morphtarget_pars_vertex>
#include <skinning_pars_vertex>
#include <shadowmap_pars_vertex>
#include <logdepthbuf_pars_vertex>
#include <clipping_planes_pars_vertex>
void main() {
	#include <uv_vertex>
	#include <color_vertex>
	#include <morphinstance_vertex>
	#include <morphcolor_vertex>
	#include <batching_vertex>
	#include <beginnormal_vertex>
	#include <morphnormal_vertex>
	#include <skinbase_vertex>
	#include <skinnormal_vertex>
	#include <defaultnormal_vertex>
	#include <normal_vertex>
	#include <begin_vertex>
	#include <morphtarget_vertex>
	#include <skinning_vertex>
	#include <displacementmap_vertex>
	#include <project_vertex>
	#include <logdepthbuf_vertex>
	#include <clipping_planes_vertex>
	vViewPosition = - mvPosition.xyz;
	#include <worldpos_vertex>
	#include <shadowmap_vertex>
	#include <fog_vertex>
}`,fd=`#define TOON
uniform vec3 diffuse;
uniform vec3 emissive;
uniform float opacity;
#include <common>
#include <dithering_pars_fragment>
#include <color_pars_fragment>
#include <uv_pars_fragment>
#include <map_pars_fragment>
#include <alphamap_pars_fragment>
#include <alphatest_pars_fragment>
#include <alphahash_pars_fragment>
#include <aomap_pars_fragment>
#include <lightmap_pars_fragment>
#include <emissivemap_pars_fragment>
#include <gradientmap_pars_fragment>
#include <fog_pars_fragment>
#include <bsdfs>
#include <lights_pars_begin>
#include <normal_pars_fragment>
#include <lights_toon_pars_fragment>
#include <shadowmap_pars_fragment>
#include <bumpmap_pars_fragment>
#include <normalmap_pars_fragment>
#include <logdepthbuf_pars_fragment>
#include <clipping_planes_pars_fragment>
void main() {
	vec4 diffuseColor = vec4( diffuse, opacity );
	#include <clipping_planes_fragment>
	ReflectedLight reflectedLight = ReflectedLight( vec3( 0.0 ), vec3( 0.0 ), vec3( 0.0 ), vec3( 0.0 ) );
	vec3 totalEmissiveRadiance = emissive;
	#include <logdepthbuf_fragment>
	#include <map_fragment>
	#include <color_fragment>
	#include <alphamap_fragment>
	#include <alphatest_fragment>
	#include <alphahash_fragment>
	#include <normal_fragment_begin>
	#include <normal_fragment_maps>
	#include <emissivemap_fragment>
	#include <lights_toon_fragment>
	#include <lights_fragment_begin>
	#include <lights_fragment_maps>
	#include <lights_fragment_end>
	#include <aomap_fragment>
	vec3 outgoingLight = reflectedLight.directDiffuse + reflectedLight.indirectDiffuse + totalEmissiveRadiance;
	#include <opaque_fragment>
	#include <tonemapping_fragment>
	#include <colorspace_fragment>
	#include <fog_fragment>
	#include <premultiplied_alpha_fragment>
	#include <dithering_fragment>
}`,hd=`uniform float size;
uniform float scale;
#include <common>
#include <color_pars_vertex>
#include <fog_pars_vertex>
#include <morphtarget_pars_vertex>
#include <logdepthbuf_pars_vertex>
#include <clipping_planes_pars_vertex>
#ifdef USE_POINTS_UV
	varying vec2 vUv;
	uniform mat3 uvTransform;
#endif
void main() {
	#ifdef USE_POINTS_UV
		vUv = ( uvTransform * vec3( uv, 1 ) ).xy;
	#endif
	#include <color_vertex>
	#include <morphinstance_vertex>
	#include <morphcolor_vertex>
	#include <begin_vertex>
	#include <morphtarget_vertex>
	#include <project_vertex>
	gl_PointSize = size;
	#ifdef USE_SIZEATTENUATION
		bool isPerspective = isPerspectiveMatrix( projectionMatrix );
		if ( isPerspective ) gl_PointSize *= ( scale / - mvPosition.z );
	#endif
	#include <logdepthbuf_vertex>
	#include <clipping_planes_vertex>
	#include <worldpos_vertex>
	#include <fog_vertex>
}`,dd=`uniform vec3 diffuse;
uniform float opacity;
#include <common>
#include <color_pars_fragment>
#include <map_particle_pars_fragment>
#include <alphatest_pars_fragment>
#include <alphahash_pars_fragment>
#include <fog_pars_fragment>
#include <logdepthbuf_pars_fragment>
#include <clipping_planes_pars_fragment>
void main() {
	vec4 diffuseColor = vec4( diffuse, opacity );
	#include <clipping_planes_fragment>
	vec3 outgoingLight = vec3( 0.0 );
	#include <logdepthbuf_fragment>
	#include <map_particle_fragment>
	#include <color_fragment>
	#include <alphatest_fragment>
	#include <alphahash_fragment>
	outgoingLight = diffuseColor.rgb;
	#include <opaque_fragment>
	#include <tonemapping_fragment>
	#include <colorspace_fragment>
	#include <fog_fragment>
	#include <premultiplied_alpha_fragment>
}`,pd=`#include <common>
#include <batching_pars_vertex>
#include <fog_pars_vertex>
#include <morphtarget_pars_vertex>
#include <skinning_pars_vertex>
#include <logdepthbuf_pars_vertex>
#include <shadowmap_pars_vertex>
void main() {
	#include <batching_vertex>
	#include <beginnormal_vertex>
	#include <morphinstance_vertex>
	#include <morphnormal_vertex>
	#include <skinbase_vertex>
	#include <skinnormal_vertex>
	#include <defaultnormal_vertex>
	#include <begin_vertex>
	#include <morphtarget_vertex>
	#include <skinning_vertex>
	#include <project_vertex>
	#include <logdepthbuf_vertex>
	#include <worldpos_vertex>
	#include <shadowmap_vertex>
	#include <fog_vertex>
}`,md=`uniform vec3 color;
uniform float opacity;
#include <common>
#include <fog_pars_fragment>
#include <bsdfs>
#include <lights_pars_begin>
#include <logdepthbuf_pars_fragment>
#include <shadowmap_pars_fragment>
#include <shadowmask_pars_fragment>
void main() {
	#include <logdepthbuf_fragment>
	gl_FragColor = vec4( color, opacity * ( 1.0 - getShadowMask() ) );
	#include <tonemapping_fragment>
	#include <colorspace_fragment>
	#include <fog_fragment>
	#include <premultiplied_alpha_fragment>
}`,gd=`uniform float rotation;
uniform vec2 center;
#include <common>
#include <uv_pars_vertex>
#include <fog_pars_vertex>
#include <logdepthbuf_pars_vertex>
#include <clipping_planes_pars_vertex>
void main() {
	#include <uv_vertex>
	vec4 mvPosition = modelViewMatrix[ 3 ];
	vec2 scale = vec2( length( modelMatrix[ 0 ].xyz ), length( modelMatrix[ 1 ].xyz ) );
	#ifndef USE_SIZEATTENUATION
		bool isPerspective = isPerspectiveMatrix( projectionMatrix );
		if ( isPerspective ) scale *= - mvPosition.z;
	#endif
	vec2 alignedPosition = ( position.xy - ( center - vec2( 0.5 ) ) ) * scale;
	vec2 rotatedPosition;
	rotatedPosition.x = cos( rotation ) * alignedPosition.x - sin( rotation ) * alignedPosition.y;
	rotatedPosition.y = sin( rotation ) * alignedPosition.x + cos( rotation ) * alignedPosition.y;
	mvPosition.xy += rotatedPosition;
	gl_Position = projectionMatrix * mvPosition;
	#include <logdepthbuf_vertex>
	#include <clipping_planes_vertex>
	#include <fog_vertex>
}`,_d=`uniform vec3 diffuse;
uniform float opacity;
#include <common>
#include <uv_pars_fragment>
#include <map_pars_fragment>
#include <alphamap_pars_fragment>
#include <alphatest_pars_fragment>
#include <alphahash_pars_fragment>
#include <fog_pars_fragment>
#include <logdepthbuf_pars_fragment>
#include <clipping_planes_pars_fragment>
void main() {
	vec4 diffuseColor = vec4( diffuse, opacity );
	#include <clipping_planes_fragment>
	vec3 outgoingLight = vec3( 0.0 );
	#include <logdepthbuf_fragment>
	#include <map_fragment>
	#include <alphamap_fragment>
	#include <alphatest_fragment>
	#include <alphahash_fragment>
	outgoingLight = diffuseColor.rgb;
	#include <opaque_fragment>
	#include <tonemapping_fragment>
	#include <colorspace_fragment>
	#include <fog_fragment>
}`,nt={alphahash_fragment:Bu,alphahash_pars_fragment:zu,alphamap_fragment:Gu,alphamap_pars_fragment:ku,alphatest_fragment:Hu,alphatest_pars_fragment:Vu,aomap_fragment:Wu,aomap_pars_fragment:Xu,batching_pars_vertex:qu,batching_vertex:Yu,begin_vertex:Zu,beginnormal_vertex:Ku,bsdfs:Ju,iridescence_fragment:$u,bumpmap_pars_fragment:Qu,clipping_planes_fragment:ju,clipping_planes_pars_fragment:ef,clipping_planes_pars_vertex:tf,clipping_planes_vertex:nf,color_fragment:rf,color_pars_fragment:sf,color_pars_vertex:af,color_vertex:of,common:lf,defaultnormal_vertex:cf,displacementmap_pars_vertex:uf,displacementmap_vertex:ff,emissivemap_fragment:hf,emissivemap_pars_fragment:df,colorspace_fragment:pf,colorspace_pars_fragment:mf,envmap_fragment:gf,envmap_common_pars_fragment:_f,envmap_pars_fragment:xf,envmap_pars_vertex:vf,envmap_physical_pars_fragment:Pf,envmap_vertex:Sf,fog_vertex:Mf,fog_pars_vertex:yf,fog_fragment:Tf,fog_pars_fragment:Ef,gradientmap_pars_fragment:bf,lightmap_pars_fragment:Af,lights_lambert_fragment:wf,lights_lambert_pars_fragment:Rf,lights_pars_begin:Cf,lights_toon_fragment:Df,lights_toon_pars_fragment:Lf,lights_phong_fragment:Nf,lights_phong_pars_fragment:If,lights_physical_fragment:Uf,lights_physical_pars_fragment:Ff,lights_fragment_begin:Of,lights_fragment_maps:Bf,lights_fragment_end:zf,lightprobes_pars_fragment:Gf,logdepthbuf_fragment:kf,logdepthbuf_pars_fragment:Hf,logdepthbuf_pars_vertex:Vf,logdepthbuf_vertex:Wf,map_fragment:Xf,map_pars_fragment:qf,map_particle_fragment:Yf,map_particle_pars_fragment:Zf,metalnessmap_fragment:Kf,metalnessmap_pars_fragment:Jf,morphinstance_vertex:$f,morphcolor_vertex:Qf,morphnormal_vertex:jf,morphtarget_pars_vertex:eh,morphtarget_vertex:th,normal_fragment_begin:nh,normal_fragment_maps:ih,normal_pars_fragment:rh,normal_pars_vertex:sh,normal_vertex:ah,normalmap_pars_fragment:oh,clearcoat_normal_fragment_begin:lh,clearcoat_normal_fragment_maps:ch,clearcoat_pars_fragment:uh,iridescence_pars_fragment:fh,opaque_fragment:hh,packing:dh,premultiplied_alpha_fragment:ph,project_vertex:mh,dithering_fragment:gh,dithering_pars_fragment:_h,roughnessmap_fragment:xh,roughnessmap_pars_fragment:vh,shadowmap_pars_fragment:Sh,shadowmap_pars_vertex:Mh,shadowmap_vertex:yh,shadowmask_pars_fragment:Th,skinbase_vertex:Eh,skinning_pars_vertex:bh,skinning_vertex:Ah,skinnormal_vertex:wh,specularmap_fragment:Rh,specularmap_pars_fragment:Ch,tonemapping_fragment:Ph,tonemapping_pars_fragment:Dh,transmission_fragment:Lh,transmission_pars_fragment:Nh,uv_pars_fragment:Ih,uv_pars_vertex:Uh,uv_vertex:Fh,worldpos_vertex:Oh,background_vert:Bh,background_frag:zh,backgroundCube_vert:Gh,backgroundCube_frag:kh,cube_vert:Hh,cube_frag:Vh,depth_vert:Wh,depth_frag:Xh,distance_vert:qh,distance_frag:Yh,equirect_vert:Zh,equirect_frag:Kh,linedashed_vert:Jh,linedashed_frag:$h,meshbasic_vert:Qh,meshbasic_frag:jh,meshlambert_vert:ed,meshlambert_frag:td,meshmatcap_vert:nd,meshmatcap_frag:id,meshnormal_vert:rd,meshnormal_frag:sd,meshphong_vert:ad,meshphong_frag:od,meshphysical_vert:ld,meshphysical_frag:cd,meshtoon_vert:ud,meshtoon_frag:fd,points_vert:hd,points_frag:dd,shadow_vert:pd,shadow_frag:md,sprite_vert:gd,sprite_frag:_d},Ce={common:{diffuse:{value:new Ye(16777215)},opacity:{value:1},map:{value:null},mapTransform:{value:new Ke},alphaMap:{value:null},alphaMapTransform:{value:new Ke},alphaTest:{value:0}},specularmap:{specularMap:{value:null},specularMapTransform:{value:new Ke}},envmap:{envMap:{value:null},envMapRotation:{value:new Ke},reflectivity:{value:1},ior:{value:1.5},refractionRatio:{value:.98},dfgLUT:{value:null}},aomap:{aoMap:{value:null},aoMapIntensity:{value:1},aoMapTransform:{value:new Ke}},lightmap:{lightMap:{value:null},lightMapIntensity:{value:1},lightMapTransform:{value:new Ke}},bumpmap:{bumpMap:{value:null},bumpMapTransform:{value:new Ke},bumpScale:{value:1}},normalmap:{normalMap:{value:null},normalMapTransform:{value:new Ke},normalScale:{value:new ue(1,1)}},displacementmap:{displacementMap:{value:null},displacementMapTransform:{value:new Ke},displacementScale:{value:1},displacementBias:{value:0}},emissivemap:{emissiveMap:{value:null},emissiveMapTransform:{value:new Ke}},metalnessmap:{metalnessMap:{value:null},metalnessMapTransform:{value:new Ke}},roughnessmap:{roughnessMap:{value:null},roughnessMapTransform:{value:new Ke}},gradientmap:{gradientMap:{value:null}},fog:{fogDensity:{value:25e-5},fogNear:{value:1},fogFar:{value:2e3},fogColor:{value:new Ye(16777215)}},lights:{ambientLightColor:{value:[]},lightProbe:{value:[]},sunLights:{value:[],properties:{direction:{},color:{}}},sunLightShadows:{value:[],properties:{shadowIntensity:1,shadowBias:{},shadowNormalBias:{},shadowRadius:{},shadowMapSize:{}}},sunShadowMatrix:{value:[]},sunShadowCascade:{value:[]},directionalLights:{value:[],properties:{direction:{},color:{}}},directionalLightShadows:{value:[],properties:{shadowIntensity:1,shadowBias:{},shadowNormalBias:{},shadowRadius:{},shadowMapSize:{}}},directionalShadowMatrix:{value:[]},spotLights:{value:[],properties:{color:{},position:{},direction:{},distance:{},coneCos:{},penumbraCos:{},decay:{}}},spotLightShadows:{value:[],properties:{shadowIntensity:1,shadowBias:{},shadowNormalBias:{},shadowRadius:{},shadowMapSize:{}}},spotLightMap:{value:[]},spotLightMatrix:{value:[]},pointLights:{value:[],properties:{color:{},position:{},decay:{},distance:{}}},pointLightShadows:{value:[],properties:{shadowIntensity:1,shadowBias:{},shadowNormalBias:{},shadowRadius:{},shadowMapSize:{},shadowCameraNear:{},shadowCameraFar:{}}},pointShadowMatrix:{value:[]},hemisphereLights:{value:[],properties:{direction:{},skyColor:{},groundColor:{}}},rectAreaLights:{value:[],properties:{color:{},position:{},width:{},height:{}}},ltc_1:{value:null},ltc_2:{value:null},probesSH:{value:[]},probesMin:{value:[]},probesMax:{value:[]},probesResolution:{value:[]}},points:{diffuse:{value:new Ye(16777215)},opacity:{value:1},size:{value:1},scale:{value:1},map:{value:null},alphaMap:{value:null},alphaMapTransform:{value:new Ke},alphaTest:{value:0},uvTransform:{value:new Ke}},sprite:{diffuse:{value:new Ye(16777215)},opacity:{value:1},center:{value:new ue(.5,.5)},rotation:{value:0},map:{value:null},mapTransform:{value:new Ke},alphaMap:{value:null},alphaMapTransform:{value:new Ke},alphaTest:{value:0}}},xn={basic:{uniforms:$t([Ce.common,Ce.specularmap,Ce.envmap,Ce.aomap,Ce.lightmap,Ce.fog]),vertexShader:nt.meshbasic_vert,fragmentShader:nt.meshbasic_frag},lambert:{uniforms:$t([Ce.common,Ce.specularmap,Ce.envmap,Ce.aomap,Ce.lightmap,Ce.emissivemap,Ce.bumpmap,Ce.normalmap,Ce.displacementmap,Ce.fog,Ce.lights,{emissive:{value:new Ye(0)},envMapIntensity:{value:1}}]),vertexShader:nt.meshlambert_vert,fragmentShader:nt.meshlambert_frag},phong:{uniforms:$t([Ce.common,Ce.specularmap,Ce.envmap,Ce.aomap,Ce.lightmap,Ce.emissivemap,Ce.bumpmap,Ce.normalmap,Ce.displacementmap,Ce.fog,Ce.lights,{emissive:{value:new Ye(0)},specular:{value:new Ye(1118481)},shininess:{value:30},envMapIntensity:{value:1}}]),vertexShader:nt.meshphong_vert,fragmentShader:nt.meshphong_frag},standard:{uniforms:$t([Ce.common,Ce.envmap,Ce.aomap,Ce.lightmap,Ce.emissivemap,Ce.bumpmap,Ce.normalmap,Ce.displacementmap,Ce.roughnessmap,Ce.metalnessmap,Ce.fog,Ce.lights,{emissive:{value:new Ye(0)},roughness:{value:1},metalness:{value:0},envMapIntensity:{value:1}}]),vertexShader:nt.meshphysical_vert,fragmentShader:nt.meshphysical_frag},toon:{uniforms:$t([Ce.common,Ce.aomap,Ce.lightmap,Ce.emissivemap,Ce.bumpmap,Ce.normalmap,Ce.displacementmap,Ce.gradientmap,Ce.fog,Ce.lights,{emissive:{value:new Ye(0)}}]),vertexShader:nt.meshtoon_vert,fragmentShader:nt.meshtoon_frag},matcap:{uniforms:$t([Ce.common,Ce.bumpmap,Ce.normalmap,Ce.displacementmap,Ce.fog,{matcap:{value:null}}]),vertexShader:nt.meshmatcap_vert,fragmentShader:nt.meshmatcap_frag},points:{uniforms:$t([Ce.points,Ce.fog]),vertexShader:nt.points_vert,fragmentShader:nt.points_frag},dashed:{uniforms:$t([Ce.common,Ce.fog,{scale:{value:1},dashSize:{value:1},totalSize:{value:2}}]),vertexShader:nt.linedashed_vert,fragmentShader:nt.linedashed_frag},depth:{uniforms:$t([Ce.common,Ce.displacementmap]),vertexShader:nt.depth_vert,fragmentShader:nt.depth_frag},normal:{uniforms:$t([Ce.common,Ce.bumpmap,Ce.normalmap,Ce.displacementmap,{opacity:{value:1}}]),vertexShader:nt.meshnormal_vert,fragmentShader:nt.meshnormal_frag},sprite:{uniforms:$t([Ce.sprite,Ce.fog]),vertexShader:nt.sprite_vert,fragmentShader:nt.sprite_frag},background:{uniforms:{uvTransform:{value:new Ke},t2D:{value:null},backgroundIntensity:{value:1}},vertexShader:nt.background_vert,fragmentShader:nt.background_frag},backgroundCube:{uniforms:{envMap:{value:null},backgroundBlurriness:{value:0},backgroundIntensity:{value:1},backgroundRotation:{value:new Ke}},vertexShader:nt.backgroundCube_vert,fragmentShader:nt.backgroundCube_frag},cube:{uniforms:{tCube:{value:null},tFlip:{value:-1},opacity:{value:1}},vertexShader:nt.cube_vert,fragmentShader:nt.cube_frag},equirect:{uniforms:{tEquirect:{value:null}},vertexShader:nt.equirect_vert,fragmentShader:nt.equirect_frag},distance:{uniforms:$t([Ce.common,Ce.displacementmap,{referencePosition:{value:new z},nearDistance:{value:1},farDistance:{value:1e3}}]),vertexShader:nt.distance_vert,fragmentShader:nt.distance_frag},shadow:{uniforms:$t([Ce.lights,Ce.fog,{color:{value:new Ye(0)},opacity:{value:1}}]),vertexShader:nt.shadow_vert,fragmentShader:nt.shadow_frag}};xn.physical={uniforms:$t([xn.standard.uniforms,{clearcoat:{value:0},clearcoatMap:{value:null},clearcoatMapTransform:{value:new Ke},clearcoatNormalMap:{value:null},clearcoatNormalMapTransform:{value:new Ke},clearcoatNormalScale:{value:new ue(1,1)},clearcoatRoughness:{value:0},clearcoatRoughnessMap:{value:null},clearcoatRoughnessMapTransform:{value:new Ke},diffuseRoughness:{value:0},diffuseRoughnessMap:{value:null},diffuseRoughnessMapTransform:{value:new Ke},dispersion:{value:0},retroreflectivity:{value:0},iridescence:{value:0},iridescenceMap:{value:null},iridescenceMapTransform:{value:new Ke},iridescenceIOR:{value:1.3},iridescenceThicknessMinimum:{value:100},iridescenceThicknessMaximum:{value:400},iridescenceThicknessMap:{value:null},iridescenceThicknessMapTransform:{value:new Ke},sheen:{value:0},sheenColor:{value:new Ye(0)},sheenColorMap:{value:null},sheenColorMapTransform:{value:new Ke},sheenRoughness:{value:1},sheenRoughnessMap:{value:null},sheenRoughnessMapTransform:{value:new Ke},transmission:{value:0},transmissionMap:{value:null},transmissionMapTransform:{value:new Ke},transmissionSamplerSize:{value:new ue},transmissionSamplerMap:{value:null},thickness:{value:0},thicknessMap:{value:null},thicknessMapTransform:{value:new Ke},attenuationDistance:{value:0},attenuationColor:{value:new Ye(0)},specularColor:{value:new Ye(1,1,1)},specularColorMap:{value:null},specularColorMapTransform:{value:new Ke},specularIntensity:{value:1},specularIntensityMap:{value:null},specularIntensityMapTransform:{value:new Ke},anisotropyVector:{value:new ue},anisotropyMap:{value:null},anisotropyMapTransform:{value:new Ke}}]),vertexShader:nt.meshphysical_vert,fragmentShader:nt.meshphysical_frag};const Yr={r:0,b:0,g:0},xd=new mt,Ll=new Ke;Ll.set(-1,0,0,0,1,0,0,0,1);function vd(n,e,t,i,r,s){const a=new Ye(0);let o=r===!0?0:1,u,l,c=null,h=0,f=null;function d(x){let M=x.isScene===!0?x.background:null;if(M&&M.isTexture){const S=x.backgroundBlurriness>0;M=e.get(M,S)}return M}function p(x){let M=!1;const S=d(x);S===null?m(a,o):S&&S.isColor&&(m(S,1),M=!0);const E=n.xr.getEnvironmentBlendMode();E==="additive"?t.buffers.color.setClear(0,0,0,1,s):E==="alpha-blend"&&t.buffers.color.setClear(0,0,0,0,s),(n.autoClear||M)&&(t.buffers.depth.setTest(!0),t.buffers.depth.setMask(!0),t.buffers.color.setMask(!0),n.clear(n.autoClearColor,n.autoClearDepth,n.autoClearStencil))}function _(x,M){const S=d(M);S&&S.isCubeTexture?(l===void 0&&(l=new ft(new ht(1,1,1),new It({name:"BackgroundCubeMaterial",uniforms:Ni(xn.backgroundCube.uniforms),vertexShader:xn.backgroundCube.vertexShader,fragmentShader:xn.backgroundCube.fragmentShader,side:1,depthTest:!1,depthWrite:!1,fog:!1,allowOverride:!1})),l.geometry.deleteAttribute("normal"),l.geometry.deleteAttribute("uv"),l.onBeforeRender=function(E,A,v){this.matrixWorld.copyPosition(v.matrixWorld)},Object.defineProperty(l.material,"envMap",{get:function(){return this.uniforms.envMap.value}}),i.update(l)),l.material.uniforms.envMap.value=S,l.material.uniforms.backgroundBlurriness.value=M.backgroundBlurriness,l.material.uniforms.backgroundIntensity.value=M.backgroundIntensity,l.material.uniforms.backgroundRotation.value.setFromMatrix4(xd.makeRotationFromEuler(M.backgroundRotation)).transpose(),S.isRenderTargetTexture===!1&&l.material.uniforms.backgroundRotation.value.premultiply(Ll),l.material.toneMapped=ut.getTransfer(S.colorSpace)!==xt,(c!==S||h!==S.version||f!==n.toneMapping)&&(l.material.needsUpdate=!0,c=S,h=S.version,f=n.toneMapping),l.layers.enableAll(),x.unshift(l,l.geometry,l.material,0,0,null)):S&&S.isTexture&&(u===void 0&&(u=new ft(new Wt(2,2),new It({name:"BackgroundMaterial",uniforms:Ni(xn.background.uniforms),vertexShader:xn.background.vertexShader,fragmentShader:xn.background.fragmentShader,side:0,depthTest:!1,depthWrite:!1,fog:!1,allowOverride:!1})),u.geometry.deleteAttribute("normal"),Object.defineProperty(u.material,"map",{get:function(){return this.uniforms.t2D.value}}),i.update(u)),u.material.uniforms.t2D.value=S,u.material.uniforms.backgroundIntensity.value=M.backgroundIntensity,u.material.toneMapped=ut.getTransfer(S.colorSpace)!==xt,S.matrixAutoUpdate===!0&&S.updateMatrix(),u.material.uniforms.uvTransform.value.copy(S.matrix),(c!==S||h!==S.version||f!==n.toneMapping)&&(u.material.needsUpdate=!0,c=S,h=S.version,f=n.toneMapping),u.layers.enableAll(),x.unshift(u,u.geometry,u.material,0,0,null))}function m(x,M){x.getRGB(Yr,El(n)),t.buffers.color.setClear(Yr.r,Yr.g,Yr.b,M,s)}function g(){l!==void 0&&(l.geometry.dispose(),l.material.dispose(),l=void 0),u!==void 0&&(u.geometry.dispose(),u.material.dispose(),u=void 0)}return{getClearColor:function(){return a},setClearColor:function(x,M=1){a.set(x),o=M,m(a,o)},getClearAlpha:function(){return o},setClearAlpha:function(x){o=x,m(a,o)},render:p,addToRenderList:_,dispose:g}}function Sd(n,e){const t=n.getParameter(n.MAX_VERTEX_ATTRIBS),i={},r=f(null);let s=r,a=!1;function o(C,L,k,U,H){let Q=!1;const P=h(C,U,k,L);s!==P&&(s=P,l(s.object)),Q=d(C,U,k,H),Q&&p(C,U,k,H),H!==null&&e.update(H,n.ELEMENT_ARRAY_BUFFER),(Q||a)&&(a=!1,S(C,L,k,U),H!==null&&n.bindBuffer(n.ELEMENT_ARRAY_BUFFER,e.get(H).buffer))}function u(){return n.createVertexArray()}function l(C){return n.bindVertexArray(C)}function c(C){return n.deleteVertexArray(C)}function h(C,L,k,U){const H=U.wireframe===!0;let Q=i[L.id];Q===void 0&&(Q={},i[L.id]=Q);const P=C.isInstancedMesh===!0?C.id:0;let Y=Q[P];Y===void 0&&(Y={},Q[P]=Y);let B=Y[k.id];B===void 0&&(B={},Y[k.id]=B);let X=B[H];return X===void 0&&(X=f(u()),B[H]=X),X}function f(C){const L=[],k=[],U=[];for(let H=0;H<t;H++)L[H]=0,k[H]=0,U[H]=0;return{geometry:null,program:null,wireframe:!1,newAttributes:L,enabledAttributes:k,attributeDivisors:U,object:C,attributes:{},index:null}}function d(C,L,k,U){const H=s.attributes,Q=L.attributes;let P=0;const Y=k.getAttributes();for(const B in Y)if(Y[B].location>=0){const q=H[B];let fe=Q[B];if(fe===void 0&&(B==="instanceMatrix"&&C.instanceMatrix&&(fe=C.instanceMatrix),B==="instanceColor"&&C.instanceColor&&(fe=C.instanceColor)),q===void 0||q.attribute!==fe||fe&&q.data!==fe.data)return!0;P++}return s.attributesNum!==P||s.index!==U}function p(C,L,k,U){const H={},Q=L.attributes;let P=0;const Y=k.getAttributes();for(const B in Y)if(Y[B].location>=0){let q=Q[B];q===void 0&&(B==="instanceMatrix"&&C.instanceMatrix&&(q=C.instanceMatrix),B==="instanceColor"&&C.instanceColor&&(q=C.instanceColor));const fe={};fe.attribute=q,q&&q.data&&(fe.data=q.data),H[B]=fe,P++}s.attributes=H,s.attributesNum=P,s.index=U}function _(){const C=s.newAttributes;for(let L=0,k=C.length;L<k;L++)C[L]=0}function m(C){g(C,0)}function g(C,L){const k=s.newAttributes,U=s.enabledAttributes,H=s.attributeDivisors;k[C]=1,U[C]===0&&(n.enableVertexAttribArray(C),U[C]=1),H[C]!==L&&(n.vertexAttribDivisor(C,L),H[C]=L)}function x(){const C=s.newAttributes,L=s.enabledAttributes;for(let k=0,U=L.length;k<U;k++)L[k]!==C[k]&&(n.disableVertexAttribArray(k),L[k]=0)}function M(C,L,k,U,H,Q,P){P===!0?n.vertexAttribIPointer(C,L,k,H,Q):n.vertexAttribPointer(C,L,k,U,H,Q)}function S(C,L,k,U){_();const H=U.attributes,Q=k.getAttributes(),P=L.defaultAttributeValues;for(const Y in Q){const B=Q[Y];if(B.location>=0){let X=H[Y];if(X===void 0&&(Y==="instanceMatrix"&&C.instanceMatrix&&(X=C.instanceMatrix),Y==="instanceColor"&&C.instanceColor&&(X=C.instanceColor)),X!==void 0){const q=X.normalized,fe=X.itemSize,ae=e.get(X);if(ae===void 0)continue;const J=ae.buffer,le=ae.type,we=ae.bytesPerElement,ye=le===n.INT||le===n.UNSIGNED_INT||X.gpuType===1013;if(X.isInterleavedBufferAttribute){const ce=X.data,Ie=ce.isInterleavedBuffer===!0?ce.stride:ce.itemSize,rt=X.offset;if(ce.isInstancedInterleavedBuffer||ce.isInstancedBufferAttribute){for(let Be=0;Be<B.locationSize;Be++)g(B.location+Be,ce.meshPerAttribute);C.isInstancedMesh!==!0&&U._maxInstanceCount===void 0&&(U._maxInstanceCount=ce.meshPerAttribute*ce.count)}else for(let Be=0;Be<B.locationSize;Be++)m(B.location+Be);n.bindBuffer(n.ARRAY_BUFFER,J);for(let Be=0;Be<B.locationSize;Be++)M(B.location+Be,fe/B.locationSize,le,q,Ie*we,(rt+fe/B.locationSize*Be)*we,ye)}else{if(X.isInstancedBufferAttribute){for(let ce=0;ce<B.locationSize;ce++)g(B.location+ce,X.meshPerAttribute);C.isInstancedMesh!==!0&&U._maxInstanceCount===void 0&&(U._maxInstanceCount=X.meshPerAttribute*X.count)}else for(let ce=0;ce<B.locationSize;ce++)m(B.location+ce);n.bindBuffer(n.ARRAY_BUFFER,J);for(let ce=0;ce<B.locationSize;ce++)M(B.location+ce,fe/B.locationSize,le,q,fe*we,fe/B.locationSize*ce*we,ye)}}else if(P!==void 0){const q=P[Y];if(q!==void 0)switch(q.length){case 2:n.vertexAttrib2fv(B.location,q);break;case 3:n.vertexAttrib3fv(B.location,q);break;case 4:n.vertexAttrib4fv(B.location,q);break;default:n.vertexAttrib1fv(B.location,q)}}}}x()}function E(){N();for(const C in i){const L=i[C];for(const k in L){const U=L[k];for(const H in U){const Q=U[H];for(const P in Q)c(Q[P].object),delete Q[P];delete U[H]}}delete i[C]}}function A(C){if(i[C.id]===void 0)return;const L=i[C.id];for(const k in L){const U=L[k];for(const H in U){const Q=U[H];for(const P in Q)c(Q[P].object),delete Q[P];delete U[H]}}delete i[C.id]}function v(C){for(const L in i){const k=i[L];for(const U in k){const H=k[U];if(H[C.id]===void 0)continue;const Q=H[C.id];for(const P in Q)c(Q[P].object),delete Q[P];delete H[C.id]}}}function b(C){for(const L in i){const k=i[L],U=C.isInstancedMesh===!0?C.id:0,H=k[U];if(H!==void 0){for(const Q in H){const P=H[Q];for(const Y in P)c(P[Y].object),delete P[Y];delete H[Q]}delete k[U],Object.keys(k).length===0&&delete i[L]}}}function N(){w(),a=!0,s!==r&&(s=r,l(s.object))}function w(){r.geometry=null,r.program=null,r.wireframe=!1}return{setup:o,reset:N,resetDefaultState:w,dispose:E,releaseStatesOfGeometry:A,releaseStatesOfObject:b,releaseStatesOfProgram:v,initAttributes:_,enableAttribute:m,disableUnusedAttributes:x}}function Md(n,e,t){let i;function r(u){i=u}function s(u,l){n.drawArrays(i,u,l),t.update(l,i,1)}function a(u,l,c){c!==0&&(n.drawArraysInstanced(i,u,l,c),t.update(l,i,c))}function o(u,l,c){if(c===0)return;e.get("WEBGL_multi_draw").multiDrawArraysWEBGL(i,u,0,l,0,c);let f=0;for(let d=0;d<c;d++)f+=l[d];t.update(f,i,1)}this.setMode=r,this.render=s,this.renderInstances=a,this.renderMultiDraw=o}function yd(n,e,t,i){let r;function s(){if(r!==void 0)return r;if(e.has("EXT_texture_filter_anisotropic")===!0){const v=e.get("EXT_texture_filter_anisotropic");r=n.getParameter(v.MAX_TEXTURE_MAX_ANISOTROPY_EXT)}else r=0;return r}function a(v){return!(v!==1023&&i.convert(v)!==n.getParameter(n.IMPLEMENTATION_COLOR_READ_FORMAT))}function o(v){const b=v===1016&&(e.has("EXT_color_buffer_half_float")||e.has("EXT_color_buffer_float"));return!(v!==1009&&v!==1015&&!b&&i.convert(v)!==n.getParameter(n.IMPLEMENTATION_COLOR_READ_TYPE))}function u(v){if(v==="highp"){if(n.getShaderPrecisionFormat(n.VERTEX_SHADER,n.HIGH_FLOAT).precision>0&&n.getShaderPrecisionFormat(n.FRAGMENT_SHADER,n.HIGH_FLOAT).precision>0)return"highp";v="mediump"}return v==="mediump"&&n.getShaderPrecisionFormat(n.VERTEX_SHADER,n.MEDIUM_FLOAT).precision>0&&n.getShaderPrecisionFormat(n.FRAGMENT_SHADER,n.MEDIUM_FLOAT).precision>0?"mediump":"lowp"}let l=t.precision!==void 0?t.precision:"highp";const c=u(l);c!==l&&(qe("WebGLRenderer:",l,"not supported, using",c,"instead."),l=c);const h=t.reversedDepthBuffer===!0&&e.has("EXT_clip_control"),f=t.logarithmicDepthBuffer===!0&&h===!1;t.reversedDepthBuffer===!0&&h===!1&&qe("WebGLRenderer: Unable to use reversed depth buffer due to missing EXT_clip_control extension. Fallback to default depth buffer."),t.logarithmicDepthBuffer===!0&&h===!0&&qe("WebGLRenderer: Logarithmic depth buffer is ignored when reversed depth buffer is enabled.");const d=n.getParameter(n.MAX_TEXTURE_IMAGE_UNITS),p=n.getParameter(n.MAX_VERTEX_TEXTURE_IMAGE_UNITS),_=n.getParameter(n.MAX_TEXTURE_SIZE),m=n.getParameter(n.MAX_CUBE_MAP_TEXTURE_SIZE),g=n.getParameter(n.MAX_VERTEX_ATTRIBS),x=n.getParameter(n.MAX_VERTEX_UNIFORM_VECTORS),M=n.getParameter(n.MAX_VARYING_VECTORS),S=n.getParameter(n.MAX_FRAGMENT_UNIFORM_VECTORS),E=n.getParameter(n.MAX_SAMPLES),A=n.getParameter(n.SAMPLES);return{isWebGL2:!0,getMaxAnisotropy:s,getMaxPrecision:u,textureFormatReadable:a,textureTypeReadable:o,precision:l,logarithmicDepthBuffer:f,reversedDepthBuffer:h,maxTextures:d,maxVertexTextures:p,maxTextureSize:_,maxCubemapSize:m,maxAttributes:g,maxVertexUniforms:x,maxVaryings:M,maxFragmentUniforms:S,maxSamples:E,samples:A}}function Td(n){const e=this;let t=null,i=0,r=!1,s=!1;const a=new Gn,o=new Ke,u={value:null,needsUpdate:!1};this.uniform=u,this.numPlanes=0,this.numIntersection=0,this.init=function(h,f){const d=h.length!==0||f||i!==0||r;return r=f,i=h.length,d},this.beginShadows=function(){s=!0,c(null)},this.endShadows=function(){s=!1},this.setGlobalState=function(h,f){t=c(h,f,0)},this.setState=function(h,f,d){const p=h.clippingPlanes,_=h.clipIntersection,m=h.clipShadows,g=n.get(h);if(!r||p===null||p.length===0||s&&!m)s?c(null):l();else{const x=s?0:i,M=x*4;let S=g.clippingState||null;u.value=S,S=c(p,f,M,d);for(let E=0;E!==M;++E)S[E]=t[E];g.clippingState=S,this.numIntersection=_?this.numPlanes:0,this.numPlanes+=x}};function l(){u.value!==t&&(u.value=t,u.needsUpdate=i>0),e.numPlanes=i,e.numIntersection=0}function c(h,f,d,p){const _=h!==null?h.length:0;let m=null;if(_!==0){if(m=u.value,p!==!0||m===null){const g=d+_*4,x=f.matrixWorldInverse;o.getNormalMatrix(x),(m===null||m.length<g)&&(m=new Float32Array(g));for(let M=0,S=d;M!==_;++M,S+=4)a.copy(h[M]).applyMatrix4(x,o),a.normal.toArray(m,S),m[S+3]=a.constant}u.value=m,u.needsUpdate=!0}return e.numPlanes=_,e.numIntersection=0,m}}class ba extends Vt{constructor(e=1,t={}){super(e,e,t),this.isWebGLCubeRenderTarget=!0;const i={width:e,height:e,depth:1},r=[i,i,i,i,i,i];this.texture=new hl(r),this._setTextureOptions(t),this.texture.isRenderTargetTexture=!0}fromEquirectangularTexture(e,t){this.texture.type=t.type,this.texture.colorSpace=t.colorSpace,this.texture.generateMipmaps=t.generateMipmaps,this.texture.minFilter=t.minFilter,this.texture.magFilter=t.magFilter;const i={uniforms:{tEquirect:{value:null}},vertexShader:`

				varying vec3 vWorldDirection;

				vec3 transformDirection( in vec3 dir, in mat4 matrix ) {

					return normalize( ( matrix * vec4( dir, 0.0 ) ).xyz );

				}

				void main() {

					vWorldDirection = transformDirection( position, modelMatrix );

					#include <begin_vertex>
					#include <project_vertex>

				}
			`,fragmentShader:`

				uniform sampler2D tEquirect;

				varying vec3 vWorldDirection;

				#include <common>

				void main() {

					vec3 direction = normalize( vWorldDirection );

					vec2 sampleUV = equirectUv( direction );

					gl_FragColor = texture2D( tEquirect, sampleUV );

				}
			`},r=new ht(5,5,5),s=new It({name:"CubemapFromEquirect",uniforms:Ni(i.uniforms),vertexShader:i.vertexShader,fragmentShader:i.fragmentShader,side:1,blending:0});s.uniforms.tEquirect.value=t;const a=new ft(r,s),o=t.minFilter;return t.minFilter===1008&&(t.minFilter=1006),new oa(1,10,this).update(e,a),t.minFilter=o,a.geometry.dispose(),a.material.dispose(),this}clear(e,t=!0,i=!0,r=!0){const s=e.getRenderTarget();for(let a=0;a<6;a++)e.setRenderTarget(this,a),e.clear(t,i,r);e.setRenderTarget(s)}}const wo=256,Ed=3,bd=20,Nl=256,Il=16,Ad=3,wd=new z,Rd=new Ye;class pr{constructor(e){this._renderer=e,this._cubeSize=0,this._sourceTarget=null,this._cubeCamera=new oa(1,10,null),this._boxMesh=new ft(new ht(5,5,5),null),this._cubemapMaterial=null,this._equirectMaterial=null,this._blurMaterial=null,this._ggxMaterial=null,this._integrationMaterial=null}fromScene(e,t=0,i=.1,r=100,s={}){const{size:a=256,position:o=wd}=s,u=this._renderer;this._setSize(a);const l=this._allocateTarget(),c=this._getSourceTarget(!0);t>0&&(c.texture.mipmapsAutoUpdate=!1);const h=u.autoClear,f=u.autoClearColor,d=u.autoClearDepth,p=u.autoClearStencil,_=e.background;u.autoClear=!0,u.autoClearColor=!0,u.autoClearDepth=!0,u.autoClearStencil=!0,_===null&&(e.background=u.getClearColor(Rd));const m=new oa(i,r,c);return m.position.copy(o),m.update(u,e),u.autoClear=h,u.autoClearColor=f,u.autoClearDepth=d,u.autoClearStencil=p,e.background=_,t>0&&(c.texture.mipmapsAutoUpdate=!0,this._blur(l,t)),this._applyPMREM(l),l}fromEquirectangular(e,t=null){return this._fromTexture(e,t)}fromCubemap(e,t=null){return this._fromTexture(e,t)}compileCubemapShader(){this._cubemapMaterial===null&&(this._cubemapMaterial=Po(),this._compileMaterial(this._cubemapMaterial))}compileEquirectangularShader(){this._equirectMaterial===null&&(this._equirectMaterial=Co(),this._compileMaterial(this._equirectMaterial))}dispose(){this._sourceTarget!==null&&this._sourceTarget.dispose(),this._cubemapMaterial!==null&&this._cubemapMaterial.dispose(),this._equirectMaterial!==null&&this._equirectMaterial.dispose(),this._blurMaterial!==null&&this._blurMaterial.dispose(),this._ggxMaterial!==null&&this._ggxMaterial.dispose(),this._integrationMaterial!==null&&this._integrationMaterial.dispose(),this._boxMesh.geometry.dispose()}static lodToRoughness(e,t){return t>0?1-Math.sqrt(1-e/t):0}_setSize(e){this._cubeSize=Math.max(wo,il(e))}_fromTexture(e,t){e.mapping===301||e.mapping===302?this._setSize(e.image.length===0?wo:e.image[0].width||e.image[0].image.width):this._setSize(e.image.width/4);const i=t||this._allocateTarget();return this._textureToCubemap(e),this._applyPMREM(i),i}_allocateTarget(){const e=this._cubeSize,t=Ro(e,!1,!1),i=Math.log2(e)-Ed;for(let r=0;r<=i;r++)t.texture.mipmaps.push({width:e>>r,height:e>>r});return t.texture.name="PMREM",t.texture.isPMREMTexture=!0,t}_getSourceTarget(e=!1){const t=this._cubeSize,i=this._sourceTarget;return(i===null||i.width!==t||e&&i.depthBuffer===!1)&&(i!==null&&i.dispose(),this._sourceTarget=Ro(t,!0,e)),this._sourceTarget}_compileMaterial(e){this._boxMesh.material=e,this._renderer.compile(this._boxMesh,this._cubeCamera.children[0])}_renderCube(e,t,i){const r=this._boxMesh,s=this._cubeCamera;r.material=i,s.renderTarget=e,s.activeMipmapLevel=t;const a=e.width>>t;e.viewport.set(0,0,a,a),s.update(this._renderer,r),e.viewport.set(0,0,e.width,e.height)}_textureToCubemap(e){let t;e.mapping===301||e.mapping===302?(this._cubemapMaterial===null&&(this._cubemapMaterial=Po()),t=this._cubemapMaterial,t.uniforms.flipEnvMap.value=e.isRenderTargetTexture===!1?-1:1):(this._equirectMaterial===null&&(this._equirectMaterial=Co()),t=this._equirectMaterial),t.uniforms.envMap.value=e,this._renderCube(this._getSourceTarget(),0,t)}_applyPMREM(e){this._ggxMaterial===null&&(this._ggxMaterial=Cd(),this._integrationMaterial=Pd());const t=this._cubeSize,i=e.texture.mipmaps.length-1,r=this._ggxMaterial.uniforms;r.envMap.value=this._sourceTarget.texture;const s=this._integrationMaterial.uniforms;s.envMap.value=this._sourceTarget.texture,s.sourceLod.value=Math.log2(t/Il);for(let a=0;a<=i;a++){const o=pr.lodToRoughness(a,i);if(a>i-Ad)s.roughness.value=o,this._renderCube(e,a,this._integrationMaterial);else{const u=o>0?Math.log2(t)+.5*Math.log2(6/(Nl*Math.pow(o,4)))+.5:0;r.roughness.value=o,r.lodBias.value=u,this._renderCube(e,a,this._ggxMaterial)}}}_blur(e,t){this._blurMaterial===null&&(this._blurMaterial=Dd());const i=this._blurMaterial,r=i.uniforms,s=this._sourceTarget;r.sigma.value=Math.min(t,Math.PI)/Math.SQRT2,r.envMap.value=s.texture,this._renderCube(e,0,i),r.envMap.value=e.texture,this._renderCube(s,0,i)}}function Ro(n,e,t){return new ba(n,{minFilter:1008,generateMipmaps:e,type:1016,colorSpace:ns,depthBuffer:t})}function gr(n,e,t){return new It({name:n,uniforms:e,vertexShader:nt.cube_vert,fragmentShader:t,side:1,blending:0,depthTest:!1,depthWrite:!1})}function Cd(){return gr("PMREMGGXConvolution",{envMap:{value:null},roughness:{value:0},lodBias:{value:0}},`

		#define GGX_SAMPLES ${Nl}u

		varying vec3 vWorldDirection;

		uniform samplerCube envMap;
		uniform float roughness;
		uniform float lodBias;

		#include <common>

		// Van der Corput radical inverse
		float radicalInverse_VdC( uint bits ) {

			bits = ( bits << 16u ) | ( bits >> 16u );
			bits = ( ( bits & 0x55555555u ) << 1u ) | ( ( bits & 0xAAAAAAAAu ) >> 1u );
			bits = ( ( bits & 0x33333333u ) << 2u ) | ( ( bits & 0xCCCCCCCCu ) >> 2u );
			bits = ( ( bits & 0x0F0F0F0Fu ) << 4u ) | ( ( bits & 0xF0F0F0F0u ) >> 4u );
			bits = ( ( bits & 0x00FF00FFu ) << 8u ) | ( ( bits & 0xFF00FF00u ) >> 8u );
			return float( bits ) * 2.3283064365386963e-10; // / 0x100000000

		}

		// Hammersley sequence
		vec2 hammersley( uint i, uint N ) {

			return vec2( float( i ) / float( N ), radicalInverse_VdC( i ) );

		}

		void main() {

			vec3 N = normalize( vWorldDirection );

			// For very low roughness, just sample the environment directly
			if ( roughness < 0.001 ) {

				gl_FragColor = vec4( textureLod( envMap, N, 0.0 ).rgb, 1.0 );
				return;

			}

			float alpha = roughness * roughness;
			float alpha2 = alpha * alpha;

			// Tangent space basis for VNDF sampling
			vec3 up = abs( N.z ) < 0.999 ? vec3( 0.0, 0.0, 1.0 ) : vec3( 1.0, 0.0, 0.0 );
			vec3 tangent = normalize( cross( up, N ) );
			vec3 bitangent = cross( N, tangent );

			vec3 prefilteredColor = vec3( 0.0 );
			float totalWeight = 0.0;

			for ( uint i = 0u; i < GGX_SAMPLES; i ++ ) {

				vec2 Xi = hammersley( i, GGX_SAMPLES );

				// With V = N, sample the reflected direction directly.
				float invQ = 1.0 / ( 1.0 - Xi.x + alpha2 * Xi.x );
				float NdotL = ( 1.0 - Xi.x - alpha2 * Xi.x ) * invQ;

				if ( NdotL > 0.0 ) {

					float phi = 2.0 * PI * Xi.y;
					float sinTheta = 2.0 * alpha * sqrt( Xi.x * ( 1.0 - Xi.x ) ) * invQ;
					vec3 L = N * NdotL + ( tangent * cos( phi ) + bitangent * sin( phi ) ) * sinTheta;

					// Match the source mip to the sample's solid angle. The terms
					// independent of the sample are precomputed in lodBias.
					float d = alpha2 * invQ;
					float lod = max( log2( d ) + lodBias, 0.0 );

					// Weight by NdotL for the split-sum approximation
					prefilteredColor += textureLod( envMap, L, lod ).rgb * NdotL;
					totalWeight += NdotL;

				}

			}

			gl_FragColor = vec4( prefilteredColor / totalWeight, 1.0 );

		}
	`)}function Pd(){return gr("PMREMGGXIntegration",{envMap:{value:null},roughness:{value:0},sourceLod:{value:0},sourceSize:{value:Il}},`

		varying vec3 vWorldDirection;

		uniform samplerCube envMap;
		uniform float roughness;
		uniform float sourceLod;
		uniform int sourceSize;

		void main() {

			vec3 N = normalize( vWorldDirection );

			float alpha = roughness * roughness;
			float alpha2 = alpha * alpha;

			float texelSize = 2.0 / float( sourceSize );

			vec3 prefilteredColor = vec3( 0.0 );
			float totalWeight = 0.0;

			// Pair opposite texels: only the one in N's hemisphere contributes.
			for ( int face = 0; face < 3; face ++ ) {

				for ( int y = 0; y < sourceSize; y ++ ) {

					for ( int x = 0; x < sourceSize; x ++ ) {

						vec2 uv = ( vec2( x, y ) + 0.5 ) * texelSize - 1.0;
						vec3 texelDirection = face == 0 ? vec3( 1.0, uv ) : ( face == 1 ? vec3( uv.x, 1.0, uv.y ) : vec3( uv, 1.0 ) );

						float invDistance = inversesqrt( 1.0 + dot( uv, uv ) );
						float NdotL = dot( N, texelDirection );
						texelDirection *= NdotL < 0.0 ? - 1.0 : 1.0;
						NdotL = abs( NdotL ) * invDistance;

						// With V = N, NdotH squared is ( 1 + NdotL ) / 2. Common factors
						// in the GGX distribution and texel solid angle cancel when normalized.
						float d = 1.0 + alpha2 + ( alpha2 - 1.0 ) * NdotL;
						float weight = NdotL * invDistance * invDistance * invDistance / ( d * d );

						prefilteredColor += textureLod( envMap, texelDirection, sourceLod ).rgb * weight;
						totalWeight += weight;

					}

				}

			}

			gl_FragColor = vec4( prefilteredColor / totalWeight, 1.0 );

		}
	`)}function Dd(){return gr("PMREMSphericalGaussianBlur",{envMap:{value:null},sigma:{value:0}},`

		#define SAMPLES ${bd}
		#define GOLDEN_ANGLE 2.39996322973

		varying vec3 vWorldDirection;

		uniform samplerCube envMap;
		uniform float sigma;

		#include <common>

		void main() {

			vec3 outputDirection = normalize( vWorldDirection );

			vec3 up = abs( outputDirection.z ) < 0.999 ? vec3( 0.0, 0.0, 1.0 ) : vec3( 1.0, 0.0, 0.0 );
			vec3 tangent = normalize( cross( up, outputDirection ) );
			vec3 bitangent = cross( outputDirection, tangent );

			// Truncate the kernel at three standard deviations or at the antipode.
			float thetaMax = min( 3.0 * sigma, PI );
			float truncation = 1.0 - exp( - 0.5 * thetaMax * thetaMax / ( sigma * sigma ) );

			vec3 accumColor = vec3( 0.0 );
			float accumWeight = 0.0;

			for ( int i = 0; i < SAMPLES; i ++ ) {

				// Stratified inverse-CDF sampling of the Gaussian, placed on a golden-angle spiral.
				float stratum = ( float( i ) + 0.5 ) / float( SAMPLES );
				float theta = sigma * sqrt( - 2.0 * log( 1.0 - stratum * truncation ) );
				float phi = float( i ) * GOLDEN_ANGLE;

				vec3 offset = cos( phi ) * tangent + sin( phi ) * bitangent;
				vec3 sampleDirection = cos( theta ) * outputDirection + sin( theta ) * offset;

				// Correct the planar sample density to solid angle.
				float weight = sin( theta ) / theta;

				accumColor += weight * textureLod( envMap, sampleDirection, 0.0 ).rgb;
				accumWeight += weight;

			}

			gl_FragColor = vec4( accumColor / accumWeight, 1.0 );

		}
	`)}function Co(){return gr("PMREMEquirectangularToCubemap",{envMap:{value:null}},`

		varying vec3 vWorldDirection;

		uniform sampler2D envMap;

		#include <common>

		void main() {

			// Average four subpixel samples to preserve small, bright features.
			vec3 direction = normalize( vWorldDirection );
			vec3 dx = dFdx( direction ) * 0.25;
			vec3 dy = dFdy( direction ) * 0.25;

			vec3 color = textureLod( envMap, equirectUv( normalize( direction - dx - dy ) ), 0.0 ).rgb;
			color += textureLod( envMap, equirectUv( normalize( direction + dx - dy ) ), 0.0 ).rgb;
			color += textureLod( envMap, equirectUv( normalize( direction - dx + dy ) ), 0.0 ).rgb;
			color += textureLod( envMap, equirectUv( normalize( direction + dx + dy ) ), 0.0 ).rgb;
			gl_FragColor = vec4( color * 0.25, 1.0 );

		}
	`)}function Po(){return gr("PMREMCubemapToCubemap",{envMap:{value:null},flipEnvMap:{value:-1}},`

		varying vec3 vWorldDirection;

		uniform samplerCube envMap;
		uniform float flipEnvMap;

		void main() {

			gl_FragColor = vec4( textureCube( envMap, vec3( flipEnvMap * vWorldDirection.x, vWorldDirection.yz ) ).rgb, 1.0 );

		}
	`)}function Ld(n){let e=new WeakMap,t=new WeakMap,i=null;function r(f,d=!1){return f==null?null:d?a(f):s(f)}function s(f){if(f&&f.isTexture){const d=f.mapping;if(d===303||d===304)if(e.has(f)){const p=e.get(f).texture;return o(p,f.mapping)}else{const p=f.image;if(p&&p.height>0){const _=new ba(p.height);return _.fromEquirectangularTexture(n,f),e.set(f,_),f.addEventListener("dispose",l),o(_.texture,f.mapping)}else return null}}return f}function a(f){if(f&&f.isTexture&&f.isPMREMTexture!==!0){const d=f.mapping,p=d===303||d===304,_=d===301||d===302;if(p||_){let m=t.get(f);const g=m!==void 0?m.texture.pmremVersion:0;if(f.isRenderTargetTexture&&f.pmremVersion!==g)return i===null&&(i=new pr(n)),m=p?i.fromEquirectangular(f,m):i.fromCubemap(f,m),m.texture.pmremVersion=f.pmremVersion,t.set(f,m),m.texture;if(m!==void 0)return m.texture;{const x=f.image;return p&&x&&x.height>0||_&&x&&u(x)?(i===null&&(i=new pr(n)),m=p?i.fromEquirectangular(f):i.fromCubemap(f),m.texture.pmremVersion=f.pmremVersion,t.set(f,m),f.addEventListener("dispose",c),m.texture):null}}}return f}function o(f,d){return d===303?f.mapping=301:d===304&&(f.mapping=302),f}function u(f){let d=0;const p=6;for(let _=0;_<p;_++)f[_]!==void 0&&d++;return d===p}function l(f){const d=f.target;d.removeEventListener("dispose",l);const p=e.get(d);p!==void 0&&(e.delete(d),p.dispose())}function c(f){const d=f.target;d.removeEventListener("dispose",c);const p=t.get(d);p!==void 0&&(t.delete(d),p.dispose())}function h(){e=new WeakMap,t=new WeakMap,i!==null&&(i.dispose(),i=null)}return{get:r,dispose:h}}function Nd(n){const e={};function t(i){if(e[i]!==void 0)return e[i];const r=n.getExtension(i);return e[i]=r,r}return{has:function(i){return t(i)!==null},init:function(){t("EXT_color_buffer_float"),t("WEBGL_clip_cull_distance"),t("OES_texture_float_linear"),t("EXT_color_buffer_half_float"),t("WEBGL_multisampled_render_to_texture"),t("WEBGL_render_shared_exponent")},get:function(i){const r=t(i);return r===null&&jr("WebGLRenderer: "+i+" extension not supported."),r}}}function Id(n,e,t,i){const r={},s=new WeakMap,a=new FinalizationRegistry(p=>delete r[p]);function o(p){u(p.target)}function u(p){p.index!==null&&e.remove(p.index);for(const m in p.attributes)e.remove(p.attributes[m]);p.removeEventListener("dispose",o),delete r[p.id],a.unregister(p);const _=s.get(p);_&&(e.remove(_),s.delete(p)),i.releaseStatesOfGeometry(p),p.isInstancedBufferGeometry===!0&&delete p._maxInstanceCount,t.memory.geometries--}function l(p,_){return r[_.id]!==void 0||(_.addEventListener("dispose",o),r[_.id]=new WeakRef(_),a.register(_,_.id,_),t.memory.geometries++),_}function c(p){const _=p.attributes;for(const m in _)e.update(_[m],n.ARRAY_BUFFER)}function h(p){const _=p.index,m=p.attributes.position;let g=0;if(m===void 0)return;const x=_!==null?_.array.length:m.array.length/3-1,M=m.count>=65535?ll:ol,S=new M(Math.ceil(x/3)*6,1),E=S.array;if(_!==null){const v=_.array;g=_.version;for(let b=0,N=0;b<x;b+=3){const w=v[b+0],C=v[b+1],L=v[b+2];E[N++]=w,E[N++]=C,E[N++]=C,E[N++]=L,E[N++]=L,E[N++]=w}}else{g=m.version;for(let v=0,b=0;v<x;v+=3){const N=v+0,w=v+1,C=v+2;E[b++]=N,E[b++]=w,E[b++]=w,E[b++]=C,E[b++]=C,E[b++]=N}}S.version=g;const A=s.get(p);A&&e.remove(A),s.set(p,S)}function f(p){const _=s.get(p);if(_){const m=p.index;m!==null&&_.version<m.version&&h(p)}else h(p);return s.get(p)}function d(){for(const p in r){const _=r[p].deref();_!==void 0&&u(_)}}return{get:l,update:c,getWireframeAttribute:f,dispose:d}}function Ud(n,e,t){let i;function r(h){i=h}let s,a;function o(h){s=h.type,a=h.bytesPerElement}function u(h,f){n.drawElements(i,f,s,h*a),t.update(f,i,1)}function l(h,f,d){d!==0&&(n.drawElementsInstanced(i,f,s,h*a,d),t.update(f,i,d))}function c(h,f,d){if(d===0)return;e.get("WEBGL_multi_draw").multiDrawElementsWEBGL(i,f,0,s,h,0,d);let _=0;for(let m=0;m<d;m++)_+=f[m];t.update(_,i,1)}this.setMode=r,this.setIndex=o,this.render=u,this.renderInstances=l,this.renderMultiDraw=c}function Fd(n){const e={geometries:0,textures:0},t={frame:0,calls:0,triangles:0,points:0,lines:0};function i(s,a,o){switch(t.calls++,a){case n.TRIANGLES:t.triangles+=o*(s/3);break;case n.LINES:t.lines+=o*(s/2);break;case n.LINE_STRIP:t.lines+=o*(s-1);break;case n.LINE_LOOP:t.lines+=o*s;break;case n.POINTS:t.points+=o*s;break;default:pt("WebGLInfo: Unknown draw mode:",a);break}}function r(){t.calls=0,t.triangles=0,t.points=0,t.lines=0}return{memory:e,render:t,programs:null,autoReset:!0,reset:r,update:i}}function Od(n,e,t){const i=new WeakMap,r=new At;function s(a,o,u){const l=a.morphTargetInfluences,c=o.morphAttributes.position||o.morphAttributes.normal||o.morphAttributes.color,h=c!==void 0?c.length:0;let f=i.get(o);if(f===void 0||f.count!==h){let w=function(){b.dispose(),i.delete(o),o.removeEventListener("dispose",w)};var d=w;f!==void 0&&f.texture.dispose();const p=o.morphAttributes.position!==void 0,_=o.morphAttributes.normal!==void 0,m=o.morphAttributes.color!==void 0,g=o.morphAttributes.position||[],x=o.morphAttributes.normal||[],M=o.morphAttributes.color||[];let S=0;p===!0&&(S=1),_===!0&&(S=2),m===!0&&(S=3);let E=o.attributes.position.count*S,A=1;E>e.maxTextureSize&&(A=Math.ceil(E/e.maxTextureSize),E=e.maxTextureSize);const v=new Float32Array(E*A*4*h),b=new rl(v,E,A,h);b.type=1015,b.needsUpdate=!0;const N=S*4;for(let C=0;C<h;C++){const L=g[C],k=x[C],U=M[C],H=E*A*4*C;for(let Q=0;Q<L.count;Q++){const P=Q*N;p===!0&&(r.fromBufferAttribute(L,Q),v[H+P+0]=r.x,v[H+P+1]=r.y,v[H+P+2]=r.z,v[H+P+3]=0),_===!0&&(r.fromBufferAttribute(k,Q),v[H+P+4]=r.x,v[H+P+5]=r.y,v[H+P+6]=r.z,v[H+P+7]=0),m===!0&&(r.fromBufferAttribute(U,Q),v[H+P+8]=r.x,v[H+P+9]=r.y,v[H+P+10]=r.z,v[H+P+11]=U.itemSize===4?r.w:1)}}f={count:h,texture:b,size:new ue(E,A)},i.set(o,f),o.addEventListener("dispose",w)}if(a.isInstancedMesh===!0&&a.morphTexture!==null)u.getUniforms().setValue(n,"morphTexture",a.morphTexture,t);else{let p=0;for(let m=0;m<l.length;m++)p+=l[m];const _=o.morphTargetsRelative?1:1-p;u.getUniforms().setValue(n,"morphTargetBaseInfluence",_),u.getUniforms().setValue(n,"morphTargetInfluences",l)}u.getUniforms().setValue(n,"morphTargetsTexture",f.texture,t),u.getUniforms().setValue(n,"morphTargetsTextureSize",f.size)}return{update:s}}function Bd(n,e,t,i,r){let s=new WeakMap;function a(l){const c=r.render.frame,h=l.geometry,f=e.get(l,h);if(s.get(f)!==c&&(e.update(f),s.set(f,c)),l.isInstancedMesh&&(l.hasEventListener("dispose",u)===!1&&l.addEventListener("dispose",u),s.get(l)!==c&&(t.update(l.instanceMatrix,n.ARRAY_BUFFER),l.instanceColor!==null&&t.update(l.instanceColor,n.ARRAY_BUFFER),s.set(l,c))),l.isSkinnedMesh){const d=l.skeleton;s.get(d)!==c&&(d.update(),s.set(d,c))}return f}function o(){s=new WeakMap}function u(l){const c=l.target;c.removeEventListener("dispose",u),i.releaseStatesOfObject(c),t.remove(c.instanceMatrix),c.instanceColor!==null&&t.remove(c.instanceColor)}return{update:a,dispose:o}}const zd={1:"LINEAR_TONE_MAPPING",2:"REINHARD_TONE_MAPPING",3:"CINEON_TONE_MAPPING",4:"ACES_FILMIC_TONE_MAPPING",6:"AGX_TONE_MAPPING",7:"NEUTRAL_TONE_MAPPING",5:"CUSTOM_TONE_MAPPING"};function Gd(n,e,t,i,r,s){const a=new Vt(e,t,{type:n,depthBuffer:r,stencilBuffer:s,samples:i?4:0,storeMultisampledDepthBuffer:!1,storeMultisampledStencilBuffer:!1,resolveDepthBuffer:!1,resolveStencilBuffer:!1});let o=null,u=null,l=null;const c=new Dt;c.setAttribute("position",new Ct([-1,3,0,-1,-1,0,3,-1,0],3)),c.setAttribute("uv",new Ct([0,2,0,0,2,0],2));const h=new bl({uniforms:{tDiffuse:{value:null}},vertexShader:`
			precision highp float;

			uniform mat4 modelViewMatrix;
			uniform mat4 projectionMatrix;

			attribute vec3 position;
			attribute vec2 uv;

			varying vec2 vUv;

			void main() {
				vUv = uv;
				gl_Position = projectionMatrix * modelViewMatrix * vec4( position, 1.0 );
			}`,fragmentShader:`
			precision highp float;

			uniform sampler2D tDiffuse;

			varying vec2 vUv;

			#include <tonemapping_pars_fragment>
			#include <colorspace_pars_fragment>

			void main() {
				gl_FragColor = texture2D( tDiffuse, vUv );

				#ifdef LINEAR_TONE_MAPPING
					gl_FragColor.rgb = LinearToneMapping( gl_FragColor.rgb );
				#elif defined( REINHARD_TONE_MAPPING )
					gl_FragColor.rgb = ReinhardToneMapping( gl_FragColor.rgb );
				#elif defined( CINEON_TONE_MAPPING )
					gl_FragColor.rgb = CineonToneMapping( gl_FragColor.rgb );
				#elif defined( ACES_FILMIC_TONE_MAPPING )
					gl_FragColor.rgb = ACESFilmicToneMapping( gl_FragColor.rgb );
				#elif defined( AGX_TONE_MAPPING )
					gl_FragColor.rgb = AgXToneMapping( gl_FragColor.rgb );
				#elif defined( NEUTRAL_TONE_MAPPING )
					gl_FragColor.rgb = NeutralToneMapping( gl_FragColor.rgb );
				#elif defined( CUSTOM_TONE_MAPPING )
					gl_FragColor.rgb = CustomToneMapping( gl_FragColor.rgb );
				#endif

				#ifdef SRGB_TRANSFER
					gl_FragColor = sRGBTransferOETF( gl_FragColor );
				#endif
			}`,depthTest:!1,depthWrite:!1}),f=new ft(c,h),d=new Ea(-1,1,1,-1,0,1);let p=null,_=null,m=!1,g,x=null,M=[],S=!1;this.setSize=function(E,A){a.setSize(E,A),o!==null&&o.setSize(E,A),u!==null&&u.setSize(E,A);for(let v=0;v<M.length;v++){const b=M[v];b.setSize&&b.setSize(E,A)}},this.setEffects=function(E){M=E,S=M.length>0&&M[0].isRenderPass===!0;const A=a.width,v=a.height;M.length>0&&o===null&&(o=new Vt(A,v,{type:1016,depthBuffer:!1,stencilBuffer:!1}),u=new Vt(A,v,{type:1016,depthBuffer:!1,stencilBuffer:!1}));const b=r===!0&&M.some(N=>N.needsDepthTexture===!0);b!==(a.depthTexture!==null)&&(b===!0&&l===null&&(l=new ei(A,v),s===!0&&(l.format=1027,l.type=1020)),a.dispose(),a.depthTexture=b?l:null,a.resolveDepthBuffer=b,a.storeMultisampledDepthBuffer=b);for(let N=0;N<M.length;N++){const w=M[N];w.setSize&&w.setSize(A,v),b&&w.needsDepthTexture===!0&&w.setDepthTexture&&w.setDepthTexture(l)}},this.begin=function(E,A){if(m||E.toneMapping===0&&M.length===0)return!1;if(x=A,A!==null){const v=A.width,b=A.height;(a.width!==v||a.height!==b)&&this.setSize(v,b)}return S===!1&&E.setRenderTarget(a),g=E.toneMapping,E.toneMapping=0,!0},this.hasRenderPass=function(){return S},this.end=function(E,A){E.toneMapping=g,m=!0;let v=a,b=o;for(let N=0;N<M.length;N++){const w=M[N];w.enabled!==!1&&(w.render(E,b,v,A),w.needsSwap!==!1&&(v=b,b=b===o?u:o))}if(p!==E.outputColorSpace||_!==E.toneMapping){p=E.outputColorSpace,_=E.toneMapping,h.defines={},ut.getTransfer(p)===xt&&(h.defines.SRGB_TRANSFER="");const N=zd[_];N&&(h.defines[N]=""),h.needsUpdate=!0}h.uniforms.tDiffuse.value=v.texture,E.setRenderTarget(x),E.render(f,d),x=null,m=!1},this.isCompositing=function(){return m},this.dispose=function(){a.dispose(),o!==null&&o.dispose(),u!==null&&u.dispose(),c.dispose(),h.dispose()}}const Ul=new Ht,Fl=new ei(1,1),Ol=new dl(1),Bl=new rl,zl=new Sc,Gl=new hl,Do=[],Lo=[],No=new Float32Array(16),Io=new Float32Array(9),Uo=new Float32Array(4);function Oi(n,e,t){const i=n[0];if(i<=0||i>0)return n;const r=e*t;let s=Do[r];if(s===void 0&&(s=new Float32Array(r),Do[r]=s),e!==0){i.toArray(s,0);for(let a=1,o=0;a!==e;++a)o+=t,n[a].toArray(s,o)}return s}function Ut(n,e){if(n.length!==e.length)return!1;for(let t=0,i=n.length;t<i;t++)if(n[t]!==e[t])return!1;return!0}function Ft(n,e){for(let t=0,i=e.length;t<i;t++)n[t]=e[t]}function ds(n,e){let t=Lo[e];t===void 0&&(t=new Int32Array(e),Lo[e]=t);for(let i=0;i!==e;++i)t[i]=n.allocateTextureUnit();return t}function kd(n,e){const t=this.cache;t[0]!==e&&(n.uniform1f(this.addr,e),t[0]=e)}function Hd(n,e){const t=this.cache;if(e.x!==void 0)(t[0]!==e.x||t[1]!==e.y)&&(n.uniform2f(this.addr,e.x,e.y),t[0]=e.x,t[1]=e.y);else{if(Ut(t,e))return;n.uniform2fv(this.addr,e),Ft(t,e)}}function Vd(n,e){const t=this.cache;if(e.x!==void 0)(t[0]!==e.x||t[1]!==e.y||t[2]!==e.z)&&(n.uniform3f(this.addr,e.x,e.y,e.z),t[0]=e.x,t[1]=e.y,t[2]=e.z);else if(e.r!==void 0)(t[0]!==e.r||t[1]!==e.g||t[2]!==e.b)&&(n.uniform3f(this.addr,e.r,e.g,e.b),t[0]=e.r,t[1]=e.g,t[2]=e.b);else{if(Ut(t,e))return;n.uniform3fv(this.addr,e),Ft(t,e)}}function Wd(n,e){const t=this.cache;if(e.x!==void 0)(t[0]!==e.x||t[1]!==e.y||t[2]!==e.z||t[3]!==e.w)&&(n.uniform4f(this.addr,e.x,e.y,e.z,e.w),t[0]=e.x,t[1]=e.y,t[2]=e.z,t[3]=e.w);else{if(Ut(t,e))return;n.uniform4fv(this.addr,e),Ft(t,e)}}function Xd(n,e){const t=this.cache,i=e.elements;if(i===void 0){if(Ut(t,e))return;n.uniformMatrix2fv(this.addr,!1,e),Ft(t,e)}else{if(Ut(t,i))return;Uo.set(i),n.uniformMatrix2fv(this.addr,!1,Uo),Ft(t,i)}}function qd(n,e){const t=this.cache,i=e.elements;if(i===void 0){if(Ut(t,e))return;n.uniformMatrix3fv(this.addr,!1,e),Ft(t,e)}else{if(Ut(t,i))return;Io.set(i),n.uniformMatrix3fv(this.addr,!1,Io),Ft(t,i)}}function Yd(n,e){const t=this.cache,i=e.elements;if(i===void 0){if(Ut(t,e))return;n.uniformMatrix4fv(this.addr,!1,e),Ft(t,e)}else{if(Ut(t,i))return;No.set(i),n.uniformMatrix4fv(this.addr,!1,No),Ft(t,i)}}function Zd(n,e){const t=this.cache;t[0]!==e&&(n.uniform1i(this.addr,e),t[0]=e)}function Kd(n,e){const t=this.cache;if(e.x!==void 0)(t[0]!==e.x||t[1]!==e.y)&&(n.uniform2i(this.addr,e.x,e.y),t[0]=e.x,t[1]=e.y);else{if(Ut(t,e))return;n.uniform2iv(this.addr,e),Ft(t,e)}}function Jd(n,e){const t=this.cache;if(e.x!==void 0)(t[0]!==e.x||t[1]!==e.y||t[2]!==e.z)&&(n.uniform3i(this.addr,e.x,e.y,e.z),t[0]=e.x,t[1]=e.y,t[2]=e.z);else{if(Ut(t,e))return;n.uniform3iv(this.addr,e),Ft(t,e)}}function $d(n,e){const t=this.cache;if(e.x!==void 0)(t[0]!==e.x||t[1]!==e.y||t[2]!==e.z||t[3]!==e.w)&&(n.uniform4i(this.addr,e.x,e.y,e.z,e.w),t[0]=e.x,t[1]=e.y,t[2]=e.z,t[3]=e.w);else{if(Ut(t,e))return;n.uniform4iv(this.addr,e),Ft(t,e)}}function Qd(n,e){const t=this.cache;t[0]!==e&&(n.uniform1ui(this.addr,e),t[0]=e)}function jd(n,e){const t=this.cache;if(e.x!==void 0)(t[0]!==e.x||t[1]!==e.y)&&(n.uniform2ui(this.addr,e.x,e.y),t[0]=e.x,t[1]=e.y);else{if(Ut(t,e))return;n.uniform2uiv(this.addr,e),Ft(t,e)}}function ep(n,e){const t=this.cache;if(e.x!==void 0)(t[0]!==e.x||t[1]!==e.y||t[2]!==e.z)&&(n.uniform3ui(this.addr,e.x,e.y,e.z),t[0]=e.x,t[1]=e.y,t[2]=e.z);else{if(Ut(t,e))return;n.uniform3uiv(this.addr,e),Ft(t,e)}}function tp(n,e){const t=this.cache;if(e.x!==void 0)(t[0]!==e.x||t[1]!==e.y||t[2]!==e.z||t[3]!==e.w)&&(n.uniform4ui(this.addr,e.x,e.y,e.z,e.w),t[0]=e.x,t[1]=e.y,t[2]=e.z,t[3]=e.w);else{if(Ut(t,e))return;n.uniform4uiv(this.addr,e),Ft(t,e)}}function ps(n){return n.version===0&&(n.compareFunction=519,n.needsUpdate=!0),n}function np(n,e,t){const i=this.cache,r=t.allocateTextureUnit();i[0]!==r&&(n.uniform1i(this.addr,r),i[0]=r);let s;this.type===n.SAMPLER_2D_SHADOW?s=ps(Fl):s=Ul,t.setTexture2D(e||s,r)}function ip(n,e,t){const i=this.cache,r=t.allocateTextureUnit();i[0]!==r&&(n.uniform1i(this.addr,r),i[0]=r),t.setTexture3D(e||zl,r)}function rp(n,e,t){const i=this.cache,r=t.allocateTextureUnit();i[0]!==r&&(n.uniform1i(this.addr,r),i[0]=r);let s;this.type===n.SAMPLER_CUBE_SHADOW?s=ps(Ol):s=Gl,t.setTextureCube(e||s,r)}function sp(n,e,t){const i=this.cache,r=t.allocateTextureUnit();i[0]!==r&&(n.uniform1i(this.addr,r),i[0]=r),t.setTexture2DArray(e||Bl,r)}function ap(n){switch(n){case 5126:return kd;case 35664:return Hd;case 35665:return Vd;case 35666:return Wd;case 35674:return Xd;case 35675:return qd;case 35676:return Yd;case 5124:case 35670:return Zd;case 35667:case 35671:return Kd;case 35668:case 35672:return Jd;case 35669:case 35673:return $d;case 5125:return Qd;case 36294:return jd;case 36295:return ep;case 36296:return tp;case 35678:case 36198:case 36298:case 36306:case 35682:return np;case 35679:case 36299:case 36307:return ip;case 35680:case 36300:case 36308:case 36293:return rp;case 36289:case 36303:case 36311:case 36292:return sp}}function op(n,e){n.uniform1fv(this.addr,e)}function lp(n,e){const t=Oi(e,this.size,2);n.uniform2fv(this.addr,t)}function cp(n,e){const t=Oi(e,this.size,3);n.uniform3fv(this.addr,t)}function up(n,e){const t=Oi(e,this.size,4);n.uniform4fv(this.addr,t)}function fp(n,e){const t=Oi(e,this.size,4);n.uniformMatrix2fv(this.addr,!1,t)}function hp(n,e){const t=Oi(e,this.size,9);n.uniformMatrix3fv(this.addr,!1,t)}function dp(n,e){const t=Oi(e,this.size,16);n.uniformMatrix4fv(this.addr,!1,t)}function pp(n,e){n.uniform1iv(this.addr,e)}function mp(n,e){n.uniform2iv(this.addr,e)}function gp(n,e){n.uniform3iv(this.addr,e)}function _p(n,e){n.uniform4iv(this.addr,e)}function xp(n,e){n.uniform1uiv(this.addr,e)}function vp(n,e){n.uniform2uiv(this.addr,e)}function Sp(n,e){n.uniform3uiv(this.addr,e)}function Mp(n,e){n.uniform4uiv(this.addr,e)}function yp(n,e,t){const i=this.cache,r=e.length,s=ds(t,r);Ut(i,s)||(n.uniform1iv(this.addr,s),Ft(i,s));let a;this.type===n.SAMPLER_2D_SHADOW?a=ps(Fl):a=Ul;for(let o=0;o!==r;++o)t.setTexture2D(e[o]||a,s[o])}function Tp(n,e,t){const i=this.cache,r=e.length,s=ds(t,r);Ut(i,s)||(n.uniform1iv(this.addr,s),Ft(i,s));for(let a=0;a!==r;++a)t.setTexture3D(e[a]||zl,s[a])}function Ep(n,e,t){const i=this.cache,r=e.length,s=ds(t,r);Ut(i,s)||(n.uniform1iv(this.addr,s),Ft(i,s));let a;this.type===n.SAMPLER_CUBE_SHADOW?a=ps(Ol):a=Gl;for(let o=0;o!==r;++o)t.setTextureCube(e[o]||a,s[o])}function bp(n,e,t){const i=this.cache,r=e.length,s=ds(t,r);Ut(i,s)||(n.uniform1iv(this.addr,s),Ft(i,s));for(let a=0;a!==r;++a)t.setTexture2DArray(e[a]||Bl,s[a])}function Ap(n){switch(n){case 5126:return op;case 35664:return lp;case 35665:return cp;case 35666:return up;case 35674:return fp;case 35675:return hp;case 35676:return dp;case 5124:case 35670:return pp;case 35667:case 35671:return mp;case 35668:case 35672:return gp;case 35669:case 35673:return _p;case 5125:return xp;case 36294:return vp;case 36295:return Sp;case 36296:return Mp;case 35678:case 36198:case 36298:case 36306:case 35682:return yp;case 35679:case 36299:case 36307:return Tp;case 35680:case 36300:case 36308:case 36293:return Ep;case 36289:case 36303:case 36311:case 36292:return bp}}class wp{constructor(e,t,i){this.id=e,this.addr=i,this.cache=[],this.type=t.type,this.setValue=ap(t.type)}}class Rp{constructor(e,t,i){this.id=e,this.addr=i,this.cache=[],this.type=t.type,this.size=t.size,this.setValue=Ap(t.type)}}class Cp{constructor(e){this.id=e,this.seq=[],this.map={}}setValue(e,t,i){const r=this.seq;for(let s=0,a=r.length;s!==a;++s){const o=r[s];o.setValue(e,t[o.id],i)}}}const Xs=/(\w+)(\])?(\[|\.)?/g;function Fo(n,e){n.seq.push(e),n.map[e.id]=e}function Pp(n,e,t){const i=n.name,r=i.length;for(Xs.lastIndex=0;;){const s=Xs.exec(i),a=Xs.lastIndex;let o=s[1];const u=s[2]==="]",l=s[3];if(u&&(o=o|0),l===void 0||l==="["&&a+2===r){Fo(t,l===void 0?new wp(o,n,e):new Rp(o,n,e));break}else{let h=t.map[o];h===void 0&&(h=new Cp(o),Fo(t,h)),t=h}}}class es{constructor(e,t){this.seq=[],this.map={};const i=e.getProgramParameter(t,e.ACTIVE_UNIFORMS);for(let a=0;a<i;++a){const o=e.getActiveUniform(t,a),u=e.getUniformLocation(t,o.name);Pp(o,u,this)}const r=[],s=[];for(const a of this.seq)a.type===e.SAMPLER_2D_SHADOW||a.type===e.SAMPLER_CUBE_SHADOW||a.type===e.SAMPLER_2D_ARRAY_SHADOW?r.push(a):s.push(a);r.length>0&&(this.seq=r.concat(s))}setValue(e,t,i,r){const s=this.map[t];s!==void 0&&s.setValue(e,i,r)}setOptional(e,t,i){const r=t[i];r!==void 0&&this.setValue(e,i,r)}static upload(e,t,i,r){for(let s=0,a=t.length;s!==a;++s){const o=t[s],u=i[o.id];u.needsUpdate!==!1&&o.setValue(e,u.value,r)}}static seqWithValue(e,t){const i=[];for(let r=0,s=e.length;r!==s;++r){const a=e[r];a.id in t&&i.push(a)}return i}}function Oo(n,e,t){const i=n.createShader(e);return n.shaderSource(i,t),n.compileShader(i),i}const Dp=37297;let Lp=0;function Np(n,e){const t=n.split(`
`),i=[],r=Math.max(e-6,0),s=Math.min(e+6,t.length);for(let a=r;a<s;a++){const o=a+1;i.push(`${o===e?">":" "} ${o}: ${t[a]}`)}return i.join(`
`)}const Bo=new Ke;function Ip(n){ut._getMatrix(Bo,ut.workingColorSpace,n);const e=`mat3( ${Bo.elements.map(t=>t.toFixed(4))} )`;switch(ut.getTransfer(n)){case is:return[e,"LinearTransferOETF"];case xt:return[e,"sRGBTransferOETF"];default:return qe("WebGLProgram: Unsupported color space: ",n),[e,"LinearTransferOETF"]}}function zo(n,e,t){const i=n.getShaderParameter(e,n.COMPILE_STATUS),s=(n.getShaderInfoLog(e)||"").trim();if(i&&s==="")return"";const a=/ERROR: 0:(\d+)/.exec(s);if(a){const o=parseInt(a[1]);return t.toUpperCase()+`

`+s+`

`+Np(n.getShaderSource(e),o)}else return s}function Up(n,e){const t=Ip(e);return[`vec4 ${n}( vec4 value ) {`,`	return ${t[1]}( vec4( ${t[0]} * value.rgb, value.a ) );`,"}"].join(`
`)}const Fp={1:"Linear",2:"Reinhard",3:"Cineon",4:"ACESFilmic",6:"AgX",7:"Neutral",5:"Custom"};function Op(n,e){const t=Fp[e];return t===void 0?(qe("WebGLProgram: Unsupported toneMapping:",e),"vec3 "+n+"( vec3 color ) { return LinearToneMapping( color ); }"):"vec3 "+n+"( vec3 color ) { return "+t+"ToneMapping( color ); }"}const Zr=new z;function Bp(){ut.getLuminanceCoefficients(Zr);const n=Zr.x.toFixed(4),e=Zr.y.toFixed(4),t=Zr.z.toFixed(4);return["float luminance( const in vec3 rgb ) {",`	const vec3 weights = vec3( ${n}, ${e}, ${t} );`,"	return dot( weights, rgb );","}"].join(`
`)}function zp(n){return[n.extensionClipCullDistance?"#extension GL_ANGLE_clip_cull_distance : require":"",n.extensionMultiDraw?"#extension GL_ANGLE_multi_draw : require":""].filter(ji).join(`
`)}function Gp(n){const e=[];for(const t in n){const i=n[t];i!==!1&&e.push("#define "+t+" "+i)}return e.join(`
`)}function kp(n,e){const t={},i=n.getProgramParameter(e,n.ACTIVE_ATTRIBUTES);for(let r=0;r<i;r++){const s=n.getActiveAttrib(e,r),a=s.name;let o=1;s.type===n.FLOAT_MAT2&&(o=2),s.type===n.FLOAT_MAT3&&(o=3),s.type===n.FLOAT_MAT4&&(o=4),t[a]={type:s.type,location:n.getAttribLocation(e,a),locationSize:o}}return t}function ji(n){return n!==""}function Go(n,e){const t=e.numSpotLightShadows+e.numSpotLightMaps-e.numSpotLightShadowsWithMaps;return n.replace(/NUM_SUN_LIGHTS/g,e.numSunLights).replace(/NUM_DIR_LIGHTS/g,e.numDirLights).replace(/NUM_SPOT_LIGHTS/g,e.numSpotLights).replace(/NUM_SPOT_LIGHT_MAPS/g,e.numSpotLightMaps).replace(/NUM_SPOT_LIGHT_COORDS/g,t).replace(/NUM_RECT_AREA_LIGHTS/g,e.numRectAreaLights).replace(/NUM_POINT_LIGHTS/g,e.numPointLights).replace(/NUM_HEMI_LIGHTS/g,e.numHemiLights).replace(/NUM_SUN_LIGHT_SHADOWS/g,e.numSunLightShadows).replace(/NUM_DIR_LIGHT_SHADOWS/g,e.numDirLightShadows).replace(/NUM_SPOT_LIGHT_SHADOWS_WITH_MAPS/g,e.numSpotLightShadowsWithMaps).replace(/NUM_SPOT_LIGHT_SHADOWS/g,e.numSpotLightShadows).replace(/NUM_POINT_LIGHT_SHADOWS/g,e.numPointLightShadows).replace(/NUM_LIGHT_PROBE_GRIDS/g,e.numLightProbeGrids)}function ko(n,e){return n.replace(/NUM_CLIPPING_PLANES/g,e.numClippingPlanes).replace(/UNION_CLIPPING_PLANES/g,e.numClippingPlanes-e.numClipIntersection)}const Hp=/^[ \t]*#include +<([\w\d./]+)>/gm;function la(n){return n.replace(Hp,Vp)}function Vp(n,e){const t=nt[e];if(t===void 0)throw new Error("THREE.WebGLProgram: Can not resolve #include <"+e+">");return la(t)}const Wp=/#pragma unroll_loop_start\s+for\s*\(\s*int\s+i\s*=\s*(\d+)\s*;\s*i\s*<\s*(\d+)\s*;\s*i\s*\+\+\s*\)\s*{([\s\S]+?)}\s+#pragma unroll_loop_end/g;function Ho(n){return n.replace(Wp,Xp)}function Xp(n,e,t,i){let r="";for(let s=parseInt(e);s<parseInt(t);s++)r+=i.replace(/\[\s*i\s*\]/g,"[ "+s+" ]").replace(/UNROLLED_LOOP_INDEX/g,s);return r}function Vo(n){let e=`precision ${n.precision} float;
	precision ${n.precision} int;
	precision ${n.precision} sampler2D;
	precision ${n.precision} samplerCube;
	precision ${n.precision} sampler3D;
	precision ${n.precision} sampler2DArray;
	precision ${n.precision} sampler2DShadow;
	precision ${n.precision} samplerCubeShadow;
	precision ${n.precision} sampler2DArrayShadow;
	precision ${n.precision} isampler2D;
	precision ${n.precision} isampler3D;
	precision ${n.precision} isamplerCube;
	precision ${n.precision} isampler2DArray;
	precision ${n.precision} usampler2D;
	precision ${n.precision} usampler3D;
	precision ${n.precision} usamplerCube;
	precision ${n.precision} usampler2DArray;
	`;return n.precision==="highp"?e+=`
#define HIGH_PRECISION`:n.precision==="mediump"?e+=`
#define MEDIUM_PRECISION`:n.precision==="lowp"&&(e+=`
#define LOW_PRECISION`),e}const qp={1:"SHADOWMAP_TYPE_PCF",3:"SHADOWMAP_TYPE_VSM"};function Yp(n){return qp[n.shadowMapType]||"SHADOWMAP_TYPE_BASIC"}const Zp={302:"ENVMAP_MODE_REFRACTION"};function Kp(n){return n.envMap===!1?"ENVMAP_MODE_REFLECTION":Zp[n.envMapMode]||"ENVMAP_MODE_REFLECTION"}const Jp={0:"ENVMAP_BLENDING_MULTIPLY",1:"ENVMAP_BLENDING_MIX",2:"ENVMAP_BLENDING_ADD"};function $p(n){return n.envMap===!1?"ENVMAP_BLENDING_NONE":Jp[n.combine]||"ENVMAP_BLENDING_NONE"}function Qp(n,e,t,i){const r=n.getContext(),s=t.defines;let a=t.vertexShader,o=t.fragmentShader;const u=Yp(t),l=t.envMapPMREM===!0?"ENVMAP_TYPE_PMREM":"ENVMAP_TYPE_CUBE",c=Kp(t),h=$p(t),f=zp(t),d=Gp(s),p=r.createProgram();let _,m,g=t.glslVersion?"#version "+t.glslVersion+`
`:"";t.isRawShaderMaterial?(_=["#define SHADER_TYPE "+t.shaderType,"#define SHADER_NAME "+t.shaderName,d].filter(ji).join(`
`),_.length>0&&(_+=`
`),m=["#define SHADER_TYPE "+t.shaderType,"#define SHADER_NAME "+t.shaderName,d].filter(ji).join(`
`),m.length>0&&(m+=`
`)):(_=[Vo(t),"#define SHADER_TYPE "+t.shaderType,"#define SHADER_NAME "+t.shaderName,d,t.extensionClipCullDistance?"#define USE_CLIP_DISTANCE":"",t.batching?"#define USE_BATCHING":"",t.batchingColor?"#define USE_BATCHING_COLOR":"",t.instancing?"#define USE_INSTANCING":"",t.instancingColor?"#define USE_INSTANCING_COLOR":"",t.instancingMorph?"#define USE_INSTANCING_MORPH":"",t.useFog&&t.fog?"#define USE_FOG":"",t.useFog&&t.fogExp2?"#define FOG_EXP2":"",t.map?"#define USE_MAP":"",t.envMap?"#define USE_ENVMAP":"",t.envMap?"#define "+c:"",t.lightMap?"#define USE_LIGHTMAP":"",t.aoMap?"#define USE_AOMAP":"",t.bumpMap?"#define USE_BUMPMAP":"",t.normalMap?"#define USE_NORMALMAP":"",t.normalMapObjectSpace?"#define USE_NORMALMAP_OBJECTSPACE":"",t.normalMapTangentSpace?"#define USE_NORMALMAP_TANGENTSPACE":"",t.displacementMap?"#define USE_DISPLACEMENTMAP":"",t.emissiveMap?"#define USE_EMISSIVEMAP":"",t.anisotropy?"#define USE_ANISOTROPY":"",t.anisotropyMap?"#define USE_ANISOTROPYMAP":"",t.clearcoatMap?"#define USE_CLEARCOATMAP":"",t.clearcoatRoughnessMap?"#define USE_CLEARCOAT_ROUGHNESSMAP":"",t.clearcoatNormalMap?"#define USE_CLEARCOAT_NORMALMAP":"",t.diffuseRoughnessMap?"#define USE_DIFFUSE_ROUGHNESSMAP":"",t.iridescenceMap?"#define USE_IRIDESCENCEMAP":"",t.iridescenceThicknessMap?"#define USE_IRIDESCENCE_THICKNESSMAP":"",t.specularMap?"#define USE_SPECULARMAP":"",t.specularColorMap?"#define USE_SPECULAR_COLORMAP":"",t.specularIntensityMap?"#define USE_SPECULAR_INTENSITYMAP":"",t.roughnessMap?"#define USE_ROUGHNESSMAP":"",t.metalnessMap?"#define USE_METALNESSMAP":"",t.alphaMap?"#define USE_ALPHAMAP":"",t.alphaHash?"#define USE_ALPHAHASH":"",t.transmission?"#define USE_TRANSMISSION":"",t.transmissionMap?"#define USE_TRANSMISSIONMAP":"",t.thicknessMap?"#define USE_THICKNESSMAP":"",t.sheenColorMap?"#define USE_SHEEN_COLORMAP":"",t.sheenRoughnessMap?"#define USE_SHEEN_ROUGHNESSMAP":"",t.mapUv?"#define MAP_UV "+t.mapUv:"",t.alphaMapUv?"#define ALPHAMAP_UV "+t.alphaMapUv:"",t.lightMapUv?"#define LIGHTMAP_UV "+t.lightMapUv:"",t.aoMapUv?"#define AOMAP_UV "+t.aoMapUv:"",t.emissiveMapUv?"#define EMISSIVEMAP_UV "+t.emissiveMapUv:"",t.bumpMapUv?"#define BUMPMAP_UV "+t.bumpMapUv:"",t.normalMapUv?"#define NORMALMAP_UV "+t.normalMapUv:"",t.displacementMapUv?"#define DISPLACEMENTMAP_UV "+t.displacementMapUv:"",t.metalnessMapUv?"#define METALNESSMAP_UV "+t.metalnessMapUv:"",t.roughnessMapUv?"#define ROUGHNESSMAP_UV "+t.roughnessMapUv:"",t.anisotropyMapUv?"#define ANISOTROPYMAP_UV "+t.anisotropyMapUv:"",t.clearcoatMapUv?"#define CLEARCOATMAP_UV "+t.clearcoatMapUv:"",t.clearcoatNormalMapUv?"#define CLEARCOAT_NORMALMAP_UV "+t.clearcoatNormalMapUv:"",t.clearcoatRoughnessMapUv?"#define CLEARCOAT_ROUGHNESSMAP_UV "+t.clearcoatRoughnessMapUv:"",t.diffuseRoughnessMapUv?"#define DIFFUSE_ROUGHNESSMAP_UV "+t.diffuseRoughnessMapUv:"",t.iridescenceMapUv?"#define IRIDESCENCEMAP_UV "+t.iridescenceMapUv:"",t.iridescenceThicknessMapUv?"#define IRIDESCENCE_THICKNESSMAP_UV "+t.iridescenceThicknessMapUv:"",t.sheenColorMapUv?"#define SHEEN_COLORMAP_UV "+t.sheenColorMapUv:"",t.sheenRoughnessMapUv?"#define SHEEN_ROUGHNESSMAP_UV "+t.sheenRoughnessMapUv:"",t.specularMapUv?"#define SPECULARMAP_UV "+t.specularMapUv:"",t.specularColorMapUv?"#define SPECULAR_COLORMAP_UV "+t.specularColorMapUv:"",t.specularIntensityMapUv?"#define SPECULAR_INTENSITYMAP_UV "+t.specularIntensityMapUv:"",t.transmissionMapUv?"#define TRANSMISSIONMAP_UV "+t.transmissionMapUv:"",t.thicknessMapUv?"#define THICKNESSMAP_UV "+t.thicknessMapUv:"",t.vertexTangents&&t.flatShading===!1?"#define USE_TANGENT":"",t.vertexNormals?"#define HAS_NORMAL":"",t.vertexColors?"#define USE_COLOR":"",t.vertexAlphas?"#define USE_COLOR_ALPHA":"",t.vertexUv1s?"#define USE_UV1":"",t.vertexUv2s?"#define USE_UV2":"",t.vertexUv3s?"#define USE_UV3":"",t.pointsUvs?"#define USE_POINTS_UV":"",t.flatShading?"#define FLAT_SHADED":"",t.skinning?"#define USE_SKINNING":"",t.morphTargets?"#define USE_MORPHTARGETS":"",t.morphNormals&&t.flatShading===!1?"#define USE_MORPHNORMALS":"",t.morphColors?"#define USE_MORPHCOLORS":"",t.morphTargetsCount>0?"#define MORPHTARGETS_TEXTURE_STRIDE "+t.morphTextureStride:"",t.morphTargetsCount>0?"#define MORPHTARGETS_COUNT "+t.morphTargetsCount:"",t.doubleSided?"#define DOUBLE_SIDED":"",t.flipSided?"#define FLIP_SIDED":"",t.shadowMapEnabled?"#define USE_SHADOWMAP":"",t.shadowMapEnabled?"#define "+u:"",t.sizeAttenuation?"#define USE_SIZEATTENUATION":"",t.numLightProbes>0?"#define USE_LIGHT_PROBES":"",t.logarithmicDepthBuffer?"#define USE_LOGARITHMIC_DEPTH_BUFFER":"",t.reversedDepthBuffer?"#define USE_REVERSED_DEPTH_BUFFER":"","uniform mat4 modelMatrix;","uniform mat4 modelViewMatrix;","uniform mat4 projectionMatrix;","uniform mat4 viewMatrix;","uniform mat3 normalMatrix;","uniform vec3 cameraPosition;","uniform bool isOrthographic;","#ifdef USE_INSTANCING","	attribute mat4 instanceMatrix;","#endif","#ifdef USE_INSTANCING_COLOR","	attribute vec3 instanceColor;","#endif","#ifdef USE_INSTANCING_MORPH","	uniform sampler2D morphTexture;","#endif","attribute vec3 position;","attribute vec3 normal;","attribute vec2 uv;","#ifdef USE_UV1","	attribute vec2 uv1;","#endif","#ifdef USE_UV2","	attribute vec2 uv2;","#endif","#ifdef USE_UV3","	attribute vec2 uv3;","#endif","#ifdef USE_TANGENT","	attribute vec4 tangent;","#endif","#if defined( USE_COLOR_ALPHA )","	attribute vec4 color;","#elif defined( USE_COLOR )","	attribute vec3 color;","#endif","#ifdef USE_SKINNING","	attribute vec4 skinIndex;","	attribute vec4 skinWeight;","#endif",`
`].filter(ji).join(`
`),m=[Vo(t),"#define SHADER_TYPE "+t.shaderType,"#define SHADER_NAME "+t.shaderName,d,t.useFog&&t.fog?"#define USE_FOG":"",t.useFog&&t.fogExp2?"#define FOG_EXP2":"",t.alphaToCoverage?"#define ALPHA_TO_COVERAGE":"",t.map?"#define USE_MAP":"",t.matcap?"#define USE_MATCAP":"",t.envMap?"#define USE_ENVMAP":"",t.envMap?"#define "+l:"",t.envMap?"#define "+c:"",t.envMap?"#define "+h:"",t.envMapPMREM?"#define ENVMAP_MAX_LOD "+t.envMapMaxLod+".0":"",t.envMapPMREM?"#define ENVMAP_SIZE "+t.envMapSize+".0":"",t.lightMap?"#define USE_LIGHTMAP":"",t.aoMap?"#define USE_AOMAP":"",t.bumpMap?"#define USE_BUMPMAP":"",t.normalMap?"#define USE_NORMALMAP":"",t.normalMapObjectSpace?"#define USE_NORMALMAP_OBJECTSPACE":"",t.normalMapTangentSpace?"#define USE_NORMALMAP_TANGENTSPACE":"",t.packedNormalMap?"#define USE_PACKED_NORMALMAP":"",t.emissiveMap?"#define USE_EMISSIVEMAP":"",t.anisotropy?"#define USE_ANISOTROPY":"",t.anisotropyMap?"#define USE_ANISOTROPYMAP":"",t.clearcoat?"#define USE_CLEARCOAT":"",t.clearcoatMap?"#define USE_CLEARCOATMAP":"",t.clearcoatRoughnessMap?"#define USE_CLEARCOAT_ROUGHNESSMAP":"",t.clearcoatNormalMap?"#define USE_CLEARCOAT_NORMALMAP":"",t.diffuseRoughness?"#define USE_DIFFUSE_ROUGHNESS":"",t.diffuseRoughnessMap?"#define USE_DIFFUSE_ROUGHNESSMAP":"",t.dispersion?"#define USE_DISPERSION":"",t.retroreflection?"#define USE_RETROREFLECTION":"",t.iridescence?"#define USE_IRIDESCENCE":"",t.iridescenceMap?"#define USE_IRIDESCENCEMAP":"",t.iridescenceThicknessMap?"#define USE_IRIDESCENCE_THICKNESSMAP":"",t.specularMap?"#define USE_SPECULARMAP":"",t.specularColorMap?"#define USE_SPECULAR_COLORMAP":"",t.specularIntensityMap?"#define USE_SPECULAR_INTENSITYMAP":"",t.roughnessMap?"#define USE_ROUGHNESSMAP":"",t.metalnessMap?"#define USE_METALNESSMAP":"",t.alphaMap?"#define USE_ALPHAMAP":"",t.alphaTest?"#define USE_ALPHATEST":"",t.alphaHash?"#define USE_ALPHAHASH":"",t.sheen?"#define USE_SHEEN":"",t.sheenColorMap?"#define USE_SHEEN_COLORMAP":"",t.sheenRoughnessMap?"#define USE_SHEEN_ROUGHNESSMAP":"",t.transmission?"#define USE_TRANSMISSION":"",t.transmissionMap?"#define USE_TRANSMISSIONMAP":"",t.thicknessMap?"#define USE_THICKNESSMAP":"",t.vertexTangents&&t.flatShading===!1?"#define USE_TANGENT":"",t.vertexColors||t.instancingColor?"#define USE_COLOR":"",t.vertexAlphas||t.batchingColor?"#define USE_COLOR_ALPHA":"",t.vertexUv1s?"#define USE_UV1":"",t.vertexUv2s?"#define USE_UV2":"",t.vertexUv3s?"#define USE_UV3":"",t.pointsUvs?"#define USE_POINTS_UV":"",t.gradientMap?"#define USE_GRADIENTMAP":"",t.flatShading?"#define FLAT_SHADED":"",t.doubleSided?"#define DOUBLE_SIDED":"",t.flipSided?"#define FLIP_SIDED":"",t.shadowMapEnabled?"#define USE_SHADOWMAP":"",t.shadowMapEnabled?"#define "+u:"",t.premultipliedAlpha?"#define PREMULTIPLIED_ALPHA":"",t.numLightProbes>0?"#define USE_LIGHT_PROBES":"",t.decodeVideoTexture?"#define DECODE_VIDEO_TEXTURE":"",t.decodeVideoTextureEmissive?"#define DECODE_VIDEO_TEXTURE_EMISSIVE":"",t.logarithmicDepthBuffer?"#define USE_LOGARITHMIC_DEPTH_BUFFER":"",t.reversedDepthBuffer?"#define USE_REVERSED_DEPTH_BUFFER":"","uniform mat4 viewMatrix;","uniform vec3 cameraPosition;","uniform bool isOrthographic;",t.toneMapping!==0?"#define TONE_MAPPING":"",t.toneMapping!==0?nt.tonemapping_pars_fragment:"",t.toneMapping!==0?Op("toneMapping",t.toneMapping):"",t.dithering?"#define DITHERING":"",t.opaque?"#define OPAQUE":"",nt.colorspace_pars_fragment,Up("linearToOutputTexel",t.outputColorSpace),Bp(),t.useDepthPacking?"#define DEPTH_PACKING "+t.depthPacking:"",`
`].filter(ji).join(`
`)),a=la(a),a=Go(a,t),a=ko(a,t),o=la(o),o=Go(o,t),o=ko(o,t),a=Ho(a),o=Ho(o),t.isRawShaderMaterial!==!0&&(g=`#version 300 es
`,_=[f,"#define attribute in","#define varying out","#define texture2D texture"].join(`
`)+`
`+_,m=["#define varying in",t.glslVersion===ka?"":"layout(location = 0) out highp vec4 pc_fragColor;",t.glslVersion===ka?"":"#define gl_FragColor pc_fragColor","#define gl_FragDepthEXT gl_FragDepth","#define texture2D texture","#define textureCube texture","#define texture2DProj textureProj","#define texture2DLodEXT textureLod","#define texture2DProjLodEXT textureProjLod","#define textureCubeLodEXT textureLod","#define texture2DGradEXT textureGrad","#define texture2DProjGradEXT textureProjGrad","#define textureCubeGradEXT textureGrad"].join(`
`)+`
`+m);const x=g+_+a,M=g+m+o,S=Oo(r,r.VERTEX_SHADER,x),E=Oo(r,r.FRAGMENT_SHADER,M);r.attachShader(p,S),r.attachShader(p,E),t.index0AttributeName!==void 0?r.bindAttribLocation(p,0,t.index0AttributeName):t.hasPositionAttribute===!0&&r.bindAttribLocation(p,0,"position"),r.linkProgram(p);function A(w){if(n.debug.checkShaderErrors){const C=r.getProgramInfoLog(p)||"",L=r.getShaderInfoLog(S)||"",k=r.getShaderInfoLog(E)||"",U=C.trim(),H=L.trim(),Q=k.trim();let P=!0,Y=!0;if(r.getProgramParameter(p,r.LINK_STATUS)===!1)if(P=!1,typeof n.debug.onShaderError=="function")n.debug.onShaderError(r,p,S,E);else{const B=zo(r,S,"vertex"),X=zo(r,E,"fragment");pt("WebGLProgram: Shader Error "+r.getError()+" - VALIDATE_STATUS "+r.getProgramParameter(p,r.VALIDATE_STATUS)+`

Material Name: `+w.name+`
Material Type: `+w.type+`

Program Info Log: `+U+`
`+B+`
`+X)}else U!==""?qe("WebGLProgram: Program Info Log:",U):(H===""||Q==="")&&(Y=!1);Y&&(w.diagnostics={runnable:P,programLog:U,vertexShader:{log:H,prefix:_},fragmentShader:{log:Q,prefix:m}})}r.deleteShader(S),r.deleteShader(E),v=new es(r,p),b=kp(r,p)}let v;this.getUniforms=function(){return v===void 0&&A(this),v};let b;this.getAttributes=function(){return b===void 0&&A(this),b};let N=t.rendererExtensionParallelShaderCompile===!1;return this.isReady=function(){return N===!1&&(N=r.getProgramParameter(p,Dp)),N},this.destroy=function(){i.releaseStatesOfProgram(this),r.deleteProgram(p),this.program=void 0},this.type=t.shaderType,this.name=t.shaderName,this.id=Lp++,this.cacheKey=e,this.usedTimes=1,this.program=p,this.vertexShader=S,this.fragmentShader=E,this}let jp=0;class e0{constructor(){this.shaderCache=new Map,this.materialCache=new Map}update(e,t,i){const r=this._getShaderCacheForMaterial(e);return r.has(t)===!1&&(r.add(t),t.usedTimes++),r.has(i)===!1&&(r.add(i),i.usedTimes++),this}remove(e){const t=this.materialCache.get(e);for(const i of t)i.usedTimes--,i.usedTimes===0&&this.shaderCache.delete(i.code);return this.materialCache.delete(e),this}getVertexShaderStage(e){return this._getShaderStage(e.vertexShader)}getFragmentShaderStage(e){return this._getShaderStage(e.fragmentShader)}dispose(){this.shaderCache.clear(),this.materialCache.clear()}_getShaderCacheForMaterial(e){const t=this.materialCache;let i=t.get(e);return i===void 0&&(i=new Set,t.set(e,i)),i}_getShaderStage(e){const t=this.shaderCache;let i=t.get(e);return i===void 0&&(i=new t0(e),t.set(e,i)),i}}class t0{constructor(e){this.id=jp++,this.code=e,this.usedTimes=0}}function n0(n){return n===1030||n===37490||n===36285}function i0(n,e,t,i,r,s){const a=new sl,o=new e0,u=new Set,l=[],c=new Map,h=i.logarithmicDepthBuffer,f={MeshDepthMaterial:"depth",MeshDistanceMaterial:"distance",MeshNormalMaterial:"normal",MeshBasicMaterial:"basic",MeshLambertMaterial:"lambert",MeshPhongMaterial:"phong",MeshToonMaterial:"toon",MeshStandardMaterial:"physical",MeshPhysicalMaterial:"physical",MeshMatcapMaterial:"matcap",LineBasicMaterial:"basic",LineDashedMaterial:"dashed",PointsMaterial:"points",ShadowMaterial:"shadow",SpriteMaterial:"sprite"};function d(v){return u.add(v),v===0?"uv":`uv${v}`}function p(v,b,N,w,C,L){const k=w.fog,U=C.geometry,H=v.isMeshStandardMaterial||v.isMeshLambertMaterial||v.isMeshPhongMaterial?w.environment:null,Q=v.isMeshStandardMaterial||v.isMeshLambertMaterial&&!v.envMap||v.isMeshPhongMaterial&&!v.envMap,P=e.get(v.envMap||H,Q),Y=f[v.type];let B=i.precision;v.precision!==null&&(B=i.getMaxPrecision(v.precision),B!==v.precision&&qe("WebGLProgram.getParameters:",v.precision,"not supported, using",B,"instead."));const X=U.morphAttributes.position||U.morphAttributes.normal||U.morphAttributes.color,q=X!==void 0?X.length:0;let fe=0;U.morphAttributes.position!==void 0&&(fe=1),U.morphAttributes.normal!==void 0&&(fe=2),U.morphAttributes.color!==void 0&&(fe=3);let ae,J,le,we;if(Y){const pe=xn[Y];ae=pe.vertexShader,J=pe.fragmentShader}else{ae=v.vertexShader,J=v.fragmentShader;const pe=o.getVertexShaderStage(v),Xe=o.getFragmentShaderStage(v);o.update(v,pe,Xe),le=pe.id,we=Xe.id}const ye=n.getRenderTarget(),ce=n.state.buffers.depth.getReversed(),Ie=C.isInstancedMesh===!0,rt=C.isBatchedMesh===!0,Be=!!v.map,He=!!v.matcap,Qe=!!P,se=Qe&&P.isPMREMTexture===!0,de=!!v.aoMap,ge=!!v.lightMap,Re=!!v.bumpMap&&v.wireframe===!1,Me=!!v.normalMap,Ve=!!v.displacementMap,Ne=!!v.emissiveMap,je=!!v.metalnessMap,Je=!!v.roughnessMap,st=v.anisotropy>0,F=v.clearcoat>0,vt=v.diffuseRoughness>0,We=v.dispersion>0,ot=v.retroreflectivity>0,xe=v.iridescence>0,_t=v.sheen>0,De=v.transmission>0,ke=st&&!!v.anisotropyMap,R=F&&!!v.clearcoatMap,y=F&&!!v.clearcoatNormalMap,V=F&&!!v.clearcoatRoughnessMap,oe=vt&&!!v.diffuseRoughnessMap,re=xe&&!!v.iridescenceMap,he=xe&&!!v.iridescenceThicknessMap,me=_t&&!!v.sheenColorMap,j=_t&&!!v.sheenRoughnessMap,te=!!v.specularMap,_e=!!v.specularColorMap,I=!!v.specularIntensityMap,ie=De&&!!v.transmissionMap,ee=De&&!!v.thicknessMap,Se=!!v.gradientMap,D=!!v.alphaMap,G=v.alphaTest>0,ne=!!v.alphaHash,ve=!!v.extensions;let $=0;v.toneMapped&&(ye===null||ye.isXRRenderTarget===!0)&&($=n.toneMapping);const Te=se?P.isCompressedCubeTexture?P.image[0].mipmaps:P.mipmaps:null,Le={shaderID:Y,shaderType:v.type,shaderName:v.name,vertexShader:ae,fragmentShader:J,defines:v.defines,customVertexShaderID:le,customFragmentShaderID:we,isRawShaderMaterial:v.isRawShaderMaterial===!0,glslVersion:v.glslVersion,precision:B,batching:rt,batchingColor:rt&&C._colorsTexture!==null,instancing:Ie,instancingColor:Ie&&C.instanceColor!==null,instancingMorph:Ie&&C.morphTexture!==null,outputColorSpace:ye===null?n.outputColorSpace:ye.isXRRenderTarget===!0?ye.texture.colorSpace:ut.workingColorSpace,alphaToCoverage:!!v.alphaToCoverage,map:Be,matcap:He,envMap:Qe,envMapMode:Qe&&P.mapping,envMapPMREM:se,envMapMaxLod:se?Te.length-1:null,envMapSize:se?Te[0].width:null,aoMap:de,lightMap:ge,bumpMap:Re,normalMap:Me,displacementMap:Ve,emissiveMap:Ne,normalMapObjectSpace:Me&&v.normalMapType===1,normalMapTangentSpace:Me&&v.normalMapType===0,packedNormalMap:Me&&v.normalMapType===0&&n0(v.normalMap.format),metalnessMap:je,roughnessMap:Je,anisotropy:st,anisotropyMap:ke,clearcoat:F,clearcoatMap:R,clearcoatNormalMap:y,clearcoatRoughnessMap:V,diffuseRoughness:vt,diffuseRoughnessMap:oe,dispersion:We,retroreflection:ot,iridescence:xe,iridescenceMap:re,iridescenceThicknessMap:he,sheen:_t,sheenColorMap:me,sheenRoughnessMap:j,specularMap:te,specularColorMap:_e,specularIntensityMap:I,transmission:De,transmissionMap:ie,thicknessMap:ee,gradientMap:Se,opaque:v.transparent===!1&&v.blending===1&&v.alphaToCoverage===!1,alphaMap:D,alphaTest:G,alphaHash:ne,combine:v.combine,mapUv:Be&&d(v.map.channel),aoMapUv:de&&d(v.aoMap.channel),lightMapUv:ge&&d(v.lightMap.channel),bumpMapUv:Re&&d(v.bumpMap.channel),normalMapUv:Me&&d(v.normalMap.channel),displacementMapUv:Ve&&d(v.displacementMap.channel),emissiveMapUv:Ne&&d(v.emissiveMap.channel),metalnessMapUv:je&&d(v.metalnessMap.channel),roughnessMapUv:Je&&d(v.roughnessMap.channel),anisotropyMapUv:ke&&d(v.anisotropyMap.channel),clearcoatMapUv:R&&d(v.clearcoatMap.channel),clearcoatNormalMapUv:y&&d(v.clearcoatNormalMap.channel),clearcoatRoughnessMapUv:V&&d(v.clearcoatRoughnessMap.channel),diffuseRoughnessMapUv:oe&&d(v.diffuseRoughnessMap.channel),iridescenceMapUv:re&&d(v.iridescenceMap.channel),iridescenceThicknessMapUv:he&&d(v.iridescenceThicknessMap.channel),sheenColorMapUv:me&&d(v.sheenColorMap.channel),sheenRoughnessMapUv:j&&d(v.sheenRoughnessMap.channel),specularMapUv:te&&d(v.specularMap.channel),specularColorMapUv:_e&&d(v.specularColorMap.channel),specularIntensityMapUv:I&&d(v.specularIntensityMap.channel),transmissionMapUv:ie&&d(v.transmissionMap.channel),thicknessMapUv:ee&&d(v.thicknessMap.channel),alphaMapUv:D&&d(v.alphaMap.channel),vertexTangents:!!U.attributes.tangent&&(Me||st),vertexNormals:!!U.attributes.normal,vertexColors:v.vertexColors,vertexAlphas:v.vertexColors===!0&&!!U.attributes.color&&U.attributes.color.itemSize===4,pointsUvs:C.isPoints===!0&&!!U.attributes.uv&&(Be||D),fog:!!k,useFog:v.fog===!0,fogExp2:!!k&&k.isFogExp2,flatShading:v.wireframe===!1&&(v.flatShading===!0||U.attributes.normal===void 0&&Me===!1&&(v.isMeshLambertMaterial||v.isMeshPhongMaterial||v.isMeshStandardMaterial||v.isMeshPhysicalMaterial)),sizeAttenuation:v.sizeAttenuation===!0,logarithmicDepthBuffer:h,reversedDepthBuffer:ce,skinning:C.isSkinnedMesh===!0,hasPositionAttribute:U.attributes.position!==void 0,morphTargets:U.morphAttributes.position!==void 0,morphNormals:U.morphAttributes.normal!==void 0,morphColors:U.morphAttributes.color!==void 0,morphTargetsCount:q,morphTextureStride:fe,numSunLights:b.sun.length,numDirLights:b.directional.length,numPointLights:b.point.length,numSpotLights:b.spot.length,numSpotLightMaps:b.spotLightMap.length,numRectAreaLights:b.rectArea.length,numHemiLights:b.hemi.length,numSunLightShadows:b.sunShadowMap.length,numDirLightShadows:b.directionalShadowMap.length,numPointLightShadows:b.pointShadowMap.length,numSpotLightShadows:b.spotShadowMap.length,numSpotLightShadowsWithMaps:b.numSpotLightShadowsWithMaps,numLightProbes:b.numLightProbes,numLightProbeGrids:L.filter(pe=>pe.texture!==null).length,numClippingPlanes:s.numPlanes,numClipIntersection:s.numIntersection,dithering:v.dithering,shadowMapEnabled:n.shadowMap.enabled&&N.length>0,shadowMapType:n.shadowMap.type,toneMapping:$,decodeVideoTexture:Be&&v.map.isVideoTexture===!0&&ut.getTransfer(v.map.colorSpace)===xt,decodeVideoTextureEmissive:Ne&&v.emissiveMap.isVideoTexture===!0&&ut.getTransfer(v.emissiveMap.colorSpace)===xt,premultipliedAlpha:v.premultipliedAlpha,doubleSided:v.side===2,flipSided:v.side===1,useDepthPacking:v.depthPacking>=0,depthPacking:v.depthPacking||0,index0AttributeName:v.index0AttributeName,extensionClipCullDistance:ve&&v.extensions.clipCullDistance===!0&&t.has("WEBGL_clip_cull_distance"),extensionMultiDraw:(ve&&v.extensions.multiDraw===!0||rt)&&t.has("WEBGL_multi_draw"),rendererExtensionParallelShaderCompile:t.has("KHR_parallel_shader_compile"),customProgramCacheKey:v.customProgramCacheKey()};return Le.vertexUv1s=u.has(1),Le.vertexUv2s=u.has(2),Le.vertexUv3s=u.has(3),u.clear(),Le}function _(v){const b=[];if(v.shaderID?b.push(v.shaderID):(b.push(v.customVertexShaderID),b.push(v.customFragmentShaderID)),v.defines!==void 0)for(const N in v.defines)b.push(N),b.push(v.defines[N]);return v.isRawShaderMaterial===!1&&(m(b,v),g(b,v),b.push(n.outputColorSpace)),b.push(v.customProgramCacheKey),b.join()}function m(v,b){v.push(b.precision),v.push(b.outputColorSpace),v.push(b.envMapMode),v.push(b.envMapPMREM),v.push(b.envMapMaxLod),v.push(b.envMapSize),v.push(b.mapUv),v.push(b.alphaMapUv),v.push(b.lightMapUv),v.push(b.aoMapUv),v.push(b.bumpMapUv),v.push(b.normalMapUv),v.push(b.displacementMapUv),v.push(b.emissiveMapUv),v.push(b.metalnessMapUv),v.push(b.roughnessMapUv),v.push(b.anisotropyMapUv),v.push(b.clearcoatMapUv),v.push(b.clearcoatNormalMapUv),v.push(b.clearcoatRoughnessMapUv),v.push(b.diffuseRoughnessMapUv),v.push(b.iridescenceMapUv),v.push(b.iridescenceThicknessMapUv),v.push(b.sheenColorMapUv),v.push(b.sheenRoughnessMapUv),v.push(b.specularMapUv),v.push(b.specularColorMapUv),v.push(b.specularIntensityMapUv),v.push(b.transmissionMapUv),v.push(b.thicknessMapUv),v.push(b.combine),v.push(b.fogExp2),v.push(b.sizeAttenuation),v.push(b.morphTargetsCount),v.push(b.numSunLights),v.push(b.numDirLights),v.push(b.numPointLights),v.push(b.numSpotLights),v.push(b.numSpotLightMaps),v.push(b.numHemiLights),v.push(b.numRectAreaLights),v.push(b.numSunLightShadows),v.push(b.numDirLightShadows),v.push(b.numPointLightShadows),v.push(b.numSpotLightShadows),v.push(b.numSpotLightShadowsWithMaps),v.push(b.numLightProbes),v.push(b.numLightProbeGrids),v.push(b.shadowMapType),v.push(b.toneMapping),v.push(b.numClippingPlanes),v.push(b.numClipIntersection),v.push(b.depthPacking)}function g(v,b){a.disableAll(),b.instancing&&a.enable(0),b.instancingColor&&a.enable(1),b.instancingMorph&&a.enable(2),b.matcap&&a.enable(3),b.envMap&&a.enable(4),b.normalMapObjectSpace&&a.enable(5),b.normalMapTangentSpace&&a.enable(6),b.clearcoat&&a.enable(7),b.iridescence&&a.enable(8),b.alphaTest&&a.enable(9),b.vertexColors&&a.enable(10),b.vertexAlphas&&a.enable(11),b.vertexUv1s&&a.enable(12),b.vertexUv2s&&a.enable(13),b.vertexUv3s&&a.enable(14),b.vertexTangents&&a.enable(15),b.anisotropy&&a.enable(16),b.alphaHash&&a.enable(17),b.batching&&a.enable(18),b.dispersion&&a.enable(19),b.retroreflection&&a.enable(24),b.diffuseRoughness&&a.enable(25),b.batchingColor&&a.enable(20),b.gradientMap&&a.enable(21),b.packedNormalMap&&a.enable(22),b.vertexNormals&&a.enable(23),v.push(a.mask),a.disableAll(),b.fog&&a.enable(0),b.useFog&&a.enable(1),b.flatShading&&a.enable(2),b.logarithmicDepthBuffer&&a.enable(3),b.reversedDepthBuffer&&a.enable(4),b.skinning&&a.enable(5),b.morphTargets&&a.enable(6),b.morphNormals&&a.enable(7),b.morphColors&&a.enable(8),b.premultipliedAlpha&&a.enable(9),b.shadowMapEnabled&&a.enable(10),b.doubleSided&&a.enable(11),b.flipSided&&a.enable(12),b.useDepthPacking&&a.enable(13),b.dithering&&a.enable(14),b.transmission&&a.enable(15),b.sheen&&a.enable(16),b.opaque&&a.enable(17),b.pointsUvs&&a.enable(18),b.decodeVideoTexture&&a.enable(19),b.decodeVideoTextureEmissive&&a.enable(20),b.alphaToCoverage&&a.enable(21),b.numLightProbeGrids>0&&a.enable(22),b.hasPositionAttribute&&a.enable(23),v.push(a.mask)}function x(v){const b=f[v.type];let N;if(b){const w=xn[b];N=vn.clone(w.uniforms)}else N=v.uniforms;return N}function M(v,b){let N=c.get(b);return N!==void 0?++N.usedTimes:(N=new Qp(n,b,v,r),l.push(N),c.set(b,N)),N}function S(v){if(--v.usedTimes===0){const b=l.indexOf(v);l[b]=l[l.length-1],l.pop(),c.delete(v.cacheKey),v.destroy()}}function E(v){o.remove(v)}function A(){o.dispose()}return{getParameters:p,getProgramCacheKey:_,getUniforms:x,acquireProgram:M,releaseProgram:S,releaseShaderCache:E,programs:l,dispose:A}}function r0(){let n=new WeakMap;function e(a){return n.has(a)}function t(a){let o=n.get(a);return o===void 0&&(o={},n.set(a,o)),o}function i(a){n.delete(a)}function r(a,o,u){n.get(a)[o]=u}function s(){n=new WeakMap}return{has:e,get:t,remove:i,update:r,dispose:s}}function s0(n,e){return n.groupOrder!==e.groupOrder?n.groupOrder-e.groupOrder:n.renderOrder!==e.renderOrder?n.renderOrder-e.renderOrder:n.material.id!==e.material.id?n.material.id-e.material.id:n.materialVariant!==e.materialVariant?n.materialVariant-e.materialVariant:n.z!==e.z?n.z-e.z:n.id-e.id}function Wo(n,e){return n.groupOrder!==e.groupOrder?n.groupOrder-e.groupOrder:n.renderOrder!==e.renderOrder?n.renderOrder-e.renderOrder:n.z!==e.z?e.z-n.z:n.id-e.id}function Xo(){const n=[];let e=0;const t=[],i=[],r=[];function s(){e=0,t.length=0,i.length=0,r.length=0}function a(f){let d=0;return f.isInstancedMesh&&(d+=2),f.isSkinnedMesh&&(d+=1),d}function o(f,d,p,_,m,g){let x=n[e];return x===void 0?(x={id:f.id,object:f,geometry:d,material:p,materialVariant:a(f),groupOrder:_,renderOrder:f.renderOrder,z:m,group:g},n[e]=x):(x.id=f.id,x.object=f,x.geometry=d,x.material=p,x.materialVariant=a(f),x.groupOrder=_,x.renderOrder=f.renderOrder,x.z=m,x.group=g),e++,x}function u(f,d,p,_,m,g,x){x.reversedDepth===!0&&(m=-m);const M=o(f,d,p,_,m,g);p.transmission>0?i.push(M):p.transparent===!0?r.push(M):t.push(M)}function l(f,d,p,_,m,g){const x=o(f,d,p,_,m,g);p.transmission>0?i.unshift(x):p.transparent===!0?r.unshift(x):t.unshift(x)}function c(f,d){t.length>1&&t.sort(f||s0),i.length>1&&i.sort(d||Wo),r.length>1&&r.sort(d||Wo)}function h(){for(let f=e,d=n.length;f<d;f++){const p=n[f];if(p.id===null)break;p.id=null,p.object=null,p.geometry=null,p.material=null,p.group=null}}return{opaque:t,transmissive:i,transparent:r,init:s,push:u,unshift:l,finish:h,sort:c}}function a0(){let n=new WeakMap;function e(i,r){const s=n.get(i);let a;return s===void 0?(a=new Xo,n.set(i,[a])):r>=s.length?(a=new Xo,s.push(a)):a=s[r],a}function t(){n=new WeakMap}return{get:e,dispose:t}}function o0(){const n={};return{get:function(e){if(n[e.id]!==void 0)return n[e.id];let t;switch(e.type){case"SunLight":case"DirectionalLight":t={direction:new z,color:new Ye};break;case"SpotLight":t={position:new z,direction:new z,color:new Ye,distance:0,coneCos:0,penumbraCos:0,decay:0};break;case"PointLight":t={position:new z,color:new Ye,distance:0,decay:0};break;case"HemisphereLight":t={direction:new z,skyColor:new Ye,groundColor:new Ye};break;case"RectAreaLight":t={color:new Ye,position:new z,halfWidth:new z,halfHeight:new z};break}return n[e.id]=t,t}}}function l0(){const n={};return{get:function(e){if(n[e.id]!==void 0)return n[e.id];let t;switch(e.type){case"SunLight":case"DirectionalLight":t={shadowIntensity:1,shadowBias:0,shadowNormalBias:0,shadowRadius:1,shadowMapSize:new ue};break;case"SpotLight":t={shadowIntensity:1,shadowBias:0,shadowNormalBias:0,shadowRadius:1,shadowMapSize:new ue};break;case"PointLight":t={shadowIntensity:1,shadowBias:0,shadowNormalBias:0,shadowRadius:1,shadowMapSize:new ue,shadowCameraNear:1,shadowCameraFar:1e3};break}return n[e.id]=t,t}}}let c0=0;function u0(n,e){return(e.castShadow?2:0)-(n.castShadow?2:0)+(e.map?1:0)-(n.map?1:0)}function f0(n){const e=new o0,t=l0(),i={version:0,hash:{sunLength:-1,directionalLength:-1,pointLength:-1,spotLength:-1,rectAreaLength:-1,hemiLength:-1,numSunShadows:-1,numDirectionalShadows:-1,numPointShadows:-1,numSpotShadows:-1,numSpotMaps:-1,numLightProbes:-1},ambient:[0,0,0],probe:[],sun:[],sunShadow:[],sunShadowMap:[],sunShadowMatrix:[],sunShadowCascade:[],directional:[],directionalShadow:[],directionalShadowMap:[],directionalShadowMatrix:[],spot:[],spotLightMap:[],spotShadow:[],spotShadowMap:[],spotLightMatrix:[],rectArea:[],rectAreaLTC1:null,rectAreaLTC2:null,point:[],pointShadow:[],pointShadowMap:[],pointShadowMatrix:[],hemi:[],numSpotLightShadowsWithMaps:0,numLightProbes:0};for(let l=0;l<9;l++)i.probe.push(new z);const r=new z,s=new mt,a=new mt;function o(l){let c=0,h=0,f=0;for(let L=0;L<9;L++)i.probe[L].set(0,0,0);let d=0,p=0,_=0,m=0,g=0,x=0,M=0,S=0,E=0,A=0,v=0,b=0,N=0,w=0;l.sort(u0);for(let L=0,k=l.length;L<k;L++){const U=l[L],H=U.color,Q=U.intensity,P=U.distance;let Y=null;if(U.shadow&&U.shadow.map&&(U.shadow.map.texture.format===1030?Y=U.shadow.map.texture:Y=U.shadow.map.depthTexture||U.shadow.map.texture),U.isAmbientLight)c+=H.r*Q,h+=H.g*Q,f+=H.b*Q;else if(U.isLightProbe){for(let B=0;B<9;B++)i.probe[B].addScaledVector(U.sh.coefficients[B],Q);w++}else if(U.isSunLight){const B=e.get(U);if(B.color.copy(U.color).multiplyScalar(U.intensity),U.castShadow){const X=U.shadow,q=t.get(U);q.shadowIntensity=X.intensity,q.shadowBias=X.bias,q.shadowNormalBias=X.normalBias,q.shadowRadius=X.radius,q.shadowMapSize.copy(X.mapSize).multiply(X.getFrameExtents()),i.sunShadow[p]=q,i.sunShadowMap[p]=Y;const fe=X.getViewportCount();for(let ae=0;ae<fe;ae++)i.sunShadowMatrix[_+ae]=X.getMatrix(ae),i.sunShadowCascade[_+ae]=X._cascadeData[ae];_+=fe,p++}i.sun[d]=B,d++}else if(U.isDirectionalLight){const B=e.get(U);if(B.color.copy(U.color).multiplyScalar(U.intensity),U.castShadow){const X=U.shadow,q=t.get(U);q.shadowIntensity=X.intensity,q.shadowBias=X.bias,q.shadowNormalBias=X.normalBias,q.shadowRadius=X.radius,q.shadowMapSize=X.mapSize,i.directionalShadow[m]=q,i.directionalShadowMap[m]=Y,i.directionalShadowMatrix[m]=U.shadow.matrix,E++}i.directional[m]=B,m++}else if(U.isSpotLight){const B=e.get(U);B.position.setFromMatrixPosition(U.matrixWorld),B.color.copy(H).multiplyScalar(Q),B.distance=P,B.coneCos=Math.cos(U.angle),B.penumbraCos=Math.cos(U.angle*(1-U.penumbra)),B.decay=U.decay,i.spot[x]=B;const X=U.shadow;if(U.map&&(i.spotLightMap[b]=U.map,b++,X.updateMatrices(U),U.castShadow&&N++),i.spotLightMatrix[x]=X.matrix,U.castShadow){const q=t.get(U);q.shadowIntensity=X.intensity,q.shadowBias=X.bias,q.shadowNormalBias=X.normalBias,q.shadowRadius=X.radius,q.shadowMapSize=X.mapSize,i.spotShadow[x]=q,i.spotShadowMap[x]=Y,v++}x++}else if(U.isRectAreaLight){const B=e.get(U);B.color.copy(H).multiplyScalar(Q),B.halfWidth.set(U.width*.5,0,0),B.halfHeight.set(0,U.height*.5,0),i.rectArea[M]=B,M++}else if(U.isPointLight){const B=e.get(U);if(B.color.copy(U.color).multiplyScalar(U.intensity),B.distance=U.distance,B.decay=U.decay,U.castShadow){const X=U.shadow,q=t.get(U);q.shadowIntensity=X.intensity,q.shadowBias=X.bias,q.shadowNormalBias=X.normalBias,q.shadowRadius=X.radius,q.shadowMapSize=X.mapSize,q.shadowCameraNear=X.camera.near,q.shadowCameraFar=X.camera.far,i.pointShadow[g]=q,i.pointShadowMap[g]=Y,i.pointShadowMatrix[g]=U.shadow.matrix,A++}i.point[g]=B,g++}else if(U.isHemisphereLight){const B=e.get(U);B.skyColor.copy(U.color).multiplyScalar(Q),B.groundColor.copy(U.groundColor).multiplyScalar(Q),i.hemi[S]=B,S++}}M>0&&(n.has("OES_texture_float_linear")===!0?(i.rectAreaLTC1=Ce.LTC_FLOAT_1,i.rectAreaLTC2=Ce.LTC_FLOAT_2):(i.rectAreaLTC1=Ce.LTC_HALF_1,i.rectAreaLTC2=Ce.LTC_HALF_2)),i.ambient[0]=c,i.ambient[1]=h,i.ambient[2]=f;const C=i.hash;(C.sunLength!==d||C.directionalLength!==m||C.pointLength!==g||C.spotLength!==x||C.rectAreaLength!==M||C.hemiLength!==S||C.numSunShadows!==p||C.numDirectionalShadows!==E||C.numPointShadows!==A||C.numSpotShadows!==v||C.numSpotMaps!==b||C.numLightProbes!==w)&&(i.sun.length=d,i.directional.length=m,i.spot.length=x,i.rectArea.length=M,i.point.length=g,i.hemi.length=S,i.sunShadow.length=p,i.sunShadowMap.length=p,i.sunShadowMatrix.length=_,i.sunShadowCascade.length=_,i.directionalShadow.length=E,i.directionalShadowMap.length=E,i.directionalShadowMatrix.length=E,i.pointShadow.length=A,i.pointShadowMap.length=A,i.pointShadowMatrix.length=A,i.spotShadow.length=v,i.spotShadowMap.length=v,i.spotLightMatrix.length=v+b-N,i.spotLightMap.length=b,i.numSpotLightShadowsWithMaps=N,i.numLightProbes=w,C.sunLength=d,C.directionalLength=m,C.pointLength=g,C.spotLength=x,C.rectAreaLength=M,C.hemiLength=S,C.numSunShadows=p,C.numDirectionalShadows=E,C.numPointShadows=A,C.numSpotShadows=v,C.numSpotMaps=b,C.numLightProbes=w,i.version=c0++)}function u(l,c){let h=0,f=0,d=0,p=0,_=0,m=0;const g=c.matrixWorldInverse;for(let x=0,M=l.length;x<M;x++){const S=l[x];if(S.isSunLight){const E=i.sun[h];E.direction.setFromMatrixPosition(S.matrixWorld),E.direction.transformDirection(g),h++}else if(S.isDirectionalLight){const E=i.directional[f];E.direction.setFromMatrixPosition(S.matrixWorld),r.setFromMatrixPosition(S.target.matrixWorld),E.direction.sub(r),E.direction.transformDirection(g),f++}else if(S.isSpotLight){const E=i.spot[p];E.position.setFromMatrixPosition(S.matrixWorld),E.position.applyMatrix4(g),E.direction.setFromMatrixPosition(S.matrixWorld),r.setFromMatrixPosition(S.target.matrixWorld),E.direction.sub(r),E.direction.transformDirection(g),p++}else if(S.isRectAreaLight){const E=i.rectArea[_];E.position.setFromMatrixPosition(S.matrixWorld),E.position.applyMatrix4(g),a.identity(),s.copy(S.matrixWorld),s.premultiply(g),a.extractRotation(s),E.halfWidth.set(S.width*.5,0,0),E.halfHeight.set(0,S.height*.5,0),E.halfWidth.applyMatrix4(a),E.halfHeight.applyMatrix4(a),_++}else if(S.isPointLight){const E=i.point[d];E.position.setFromMatrixPosition(S.matrixWorld),E.position.applyMatrix4(g),d++}else if(S.isHemisphereLight){const E=i.hemi[m];E.direction.setFromMatrixPosition(S.matrixWorld),E.direction.transformDirection(g),m++}}}return{setup:o,setupView:u,state:i}}function qo(n){const e=new f0(n),t=[],i=[],r=[];function s(h){c.camera=h,t.length=0,i.length=0,r.length=0}function a(h){h.isLightProbeGrid?r.push(h):t.push(h)}function o(h){i.push(h)}function u(){e.setup(t),r.sort((h,f)=>h.priority-f.priority||h.id-f.id)}function l(h){e.setupView(t,h)}const c={lightsArray:t,shadowsArray:i,lightProbeGridArray:r,camera:null,lights:e,transmissionRenderTarget:{},textureUnits:0};return{init:s,state:c,setupLights:u,setupLightsView:l,pushLight:a,pushShadow:o}}function h0(n){let e=new WeakMap;function t(r,s=0){const a=e.get(r);let o;return a===void 0?(o=new qo(n),e.set(r,[o])):s>=a.length?(o=new qo(n),a.push(o)):o=a[s],o}function i(){e=new WeakMap}return{get:t,dispose:i}}const d0=`void main() {
	gl_Position = vec4( position, 1.0 );
}`,p0=`uniform sampler2D shadow_pass;
uniform vec2 resolution;
uniform float radius;
void main() {
	const float samples = float( VSM_SAMPLES );
	float mean = 0.0;
	float squared_mean = 0.0;
	float uvStride = samples <= 1.0 ? 0.0 : 2.0 / ( samples - 1.0 );
	float uvStart = samples <= 1.0 ? 0.0 : - 1.0;
	for ( float i = 0.0; i < samples; i ++ ) {
		float uvOffset = uvStart + i * uvStride;
		#ifdef HORIZONTAL_PASS
			vec2 distribution = texture2D( shadow_pass, ( gl_FragCoord.xy + vec2( uvOffset, 0.0 ) * radius ) / resolution ).rg;
			mean += distribution.x;
			squared_mean += distribution.y * distribution.y + distribution.x * distribution.x;
		#else
			float depth = texture2D( shadow_pass, ( gl_FragCoord.xy + vec2( 0.0, uvOffset ) * radius ) / resolution ).r;
			mean += depth;
			squared_mean += depth * depth;
		#endif
	}
	mean = mean / samples;
	squared_mean = squared_mean / samples;
	float std_dev = sqrt( max( 0.0, squared_mean - mean * mean ) );
	gl_FragColor = vec4( mean, std_dev, 0.0, 1.0 );
}`,m0=[new z(1,0,0),new z(-1,0,0),new z(0,1,0),new z(0,-1,0),new z(0,0,1),new z(0,0,-1)],g0=[new z(0,-1,0),new z(0,-1,0),new z(0,0,1),new z(0,0,-1),new z(0,-1,0),new z(0,-1,0)],Yo=new mt,Ki=new z,qs=new z;function _0(n,e,t){let i=new cr;const r=new ue,s=new ue,a=new At,o=new Al,u=new bu,l={},c=t.maxTextureSize,h={0:1,1:0,2:2},f=new It({defines:{VSM_SAMPLES:8},uniforms:{shadow_pass:{value:null},resolution:{value:new ue},radius:{value:4}},vertexShader:d0,fragmentShader:p0}),d=f.clone();d.defines.HORIZONTAL_PASS=1;const p=new Dt;p.setAttribute("position",new Mt(new Float32Array([-1,-1,.5,3,-1,.5,-1,3,.5]),3));const _=new ft(p,f),m=this;this.enabled=!1,this.autoUpdate=!0,this.needsUpdate=!1,this.type=1;let g=this.type;this.render=function(A,v,b){if(m.enabled===!1||m.autoUpdate===!1&&m.needsUpdate===!1||A.length===0)return;this.type===2&&(qe("WebGLShadowMap: PCFSoftShadowMap has been removed. Using PCFShadowMap instead."),this.type=1);const N=n.getRenderTarget(),w=n.getActiveCubeFace(),C=n.getActiveMipmapLevel(),L=n.state;L.setBlending(0),L.buffers.depth.getReversed()===!0?L.buffers.color.setClear(0,0,0,0):L.buffers.color.setClear(1,1,1,1),L.buffers.depth.setTest(!0),L.setScissorTest(!1);const k=g!==this.type;k&&v.traverse(function(U){U.material&&(Array.isArray(U.material)?U.material.forEach(H=>H.needsUpdate=!0):U.material.needsUpdate=!0)});for(let U=0,H=A.length;U<H;U++){const Q=A[U],P=Q.shadow;if(P===void 0){qe("WebGLShadowMap:",Q,"has no shadow.");continue}if(P.autoUpdate===!1&&P.needsUpdate===!1)continue;r.copy(P.mapSize);const Y=P.getFrameExtents();r.multiply(Y),s.copy(P.mapSize),(r.x>c||r.y>c)&&(r.x>c&&(s.x=Math.floor(c/Y.x),r.x=s.x*Y.x,P.mapSize.x=s.x),r.y>c&&(s.y=Math.floor(c/Y.y),r.y=s.y*Y.y,P.mapSize.y=s.y));const B=n.state.buffers.depth.getReversed();if(P.camera._reversedDepth=B,P.map===null||k===!0){if(P.map!==null&&(P.map.depthTexture!==null&&(P.map.depthTexture.dispose(),P.map.depthTexture=null),P.map.dispose()),this.type===3){if(Q.isPointLight){qe("WebGLShadowMap: VSM shadow maps are not supported for PointLights. Use PCF or BasicShadowMap instead.");continue}P.map=new Vt(r.x,r.y,{format:1030,type:1016,minFilter:1006,magFilter:1006,generateMipmaps:!1}),P.map.texture.name=Q.name+".shadowMap",P.map.depthTexture=new ei(r.x,r.y,1015),P.map.depthTexture.name=Q.name+".shadowMapDepth",P.map.depthTexture.format=1026,P.map.depthTexture.compareFunction=null,P.map.depthTexture.minFilter=1003,P.map.depthTexture.magFilter=1003}else Q.isPointLight?(P.map=new ba(r.x),P.map.depthTexture=new dl(r.x,1014)):(P.map=new Vt(r.x,r.y),P.map.depthTexture=new ei(r.x,r.y,1014)),P.map.depthTexture.name=Q.name+".shadowMap",P.map.depthTexture.format=1026,this.type===1?(P.map.depthTexture.compareFunction=B?518:515,P.map.depthTexture.minFilter=1006,P.map.depthTexture.magFilter=1006):(P.map.depthTexture.compareFunction=null,P.map.depthTexture.minFilter=1003,P.map.depthTexture.magFilter=1003);P.camera.updateProjectionMatrix()}P.map.isWebGLCubeRenderTarget!==!0&&(P.map.width!==r.x||P.map.height!==r.y)&&P.map.setSize(r.x,r.y);const X=P.map.isWebGLCubeRenderTarget?6:P.getViewportCount();Q.isPointLight!==!0&&P.updateMatrices(Q,b);const q=P.camera.layers.mask&4294967294?P.camera.layers:b.layers;for(let fe=0;fe<X;fe++){const ae=P.getCamera(fe);if(Q.isPointLight){const J=P.camera,le=P.matrix,we=Q.distance||J.far;we!==J.far&&(J.far=we,J.updateProjectionMatrix()),Ki.setFromMatrixPosition(Q.matrixWorld),J.position.copy(Ki),qs.copy(J.position),qs.add(m0[fe]),J.up.copy(g0[fe]),J.lookAt(qs),J.updateMatrixWorld(),le.makeTranslation(-Ki.x,-Ki.y,-Ki.z),Yo.multiplyMatrices(J.projectionMatrix,J.matrixWorldInverse),P._frustum.setFromProjectionMatrix(Yo,J.coordinateSystem,J.reversedDepth)}if(P.map.isWebGLCubeRenderTarget)n.setRenderTarget(P.map,fe),n.clear();else{fe===0&&(n.setRenderTarget(P.map),n.clear());const J=P.getViewport(fe);a.set(s.x*J.x,s.y*J.y,s.x*J.z,s.y*J.w),L.viewport(a)}i=P.getFrustum(fe),S(v,b,ae,Q,q,this.type)}P.isPointLightShadow!==!0&&this.type===3&&x(P,b),P.needsUpdate=!1}g=this.type,m.needsUpdate=!1,n.setRenderTarget(N,w,C)};function x(A,v){const b=e.update(_);f.defines.VSM_SAMPLES!==A.blurSamples&&(f.defines.VSM_SAMPLES=A.blurSamples,d.defines.VSM_SAMPLES=A.blurSamples,f.needsUpdate=!0,d.needsUpdate=!0),A.mapPass===null?A.mapPass=new Vt(r.x,r.y,{format:1030,type:1016}):(A.mapPass.width!==A.map.width||A.mapPass.height!==A.map.height)&&A.mapPass.setSize(A.map.width,A.map.height),f.uniforms.shadow_pass.value=A.map.depthTexture,f.uniforms.resolution.value.set(A.map.width,A.map.height),f.uniforms.radius.value=A.radius,n.setRenderTarget(A.mapPass),n.clear(),n.renderBufferDirect(v,null,b,f,_,null),d.uniforms.shadow_pass.value=A.mapPass.texture,d.uniforms.resolution.value.set(A.map.width,A.map.height),d.uniforms.radius.value=A.radius,n.setRenderTarget(A.map),n.clear(),n.renderBufferDirect(v,null,b,d,_,null)}function M(A,v,b,N){let w=null;const C=b.isPointLight===!0?A.customDistanceMaterial:A.customDepthMaterial;if(C!==void 0)w=C;else if(w=b.isPointLight===!0?u:o,n.localClippingEnabled&&v.clipShadows===!0&&Array.isArray(v.clippingPlanes)&&v.clippingPlanes.length!==0||v.displacementMap&&v.displacementScale!==0||v.alphaMap&&v.alphaTest>0||v.map&&v.alphaTest>0||v.alphaToCoverage===!0){const L=w.uuid,k=v.uuid;let U=l[L];U===void 0&&(U={},l[L]=U);let H=U[k];H===void 0&&(H=w.clone(),U[k]=H,v.addEventListener("dispose",E)),w=H}if(w.visible=v.visible,w.wireframe=v.wireframe,N===3?w.side=v.shadowSide!==null?v.shadowSide:v.side:w.side=v.shadowSide!==null?v.shadowSide:h[v.side],w.alphaMap=v.alphaMap,w.alphaTest=v.alphaToCoverage===!0?.5:v.alphaTest,w.map=v.map,w.clipShadows=v.clipShadows,w.clippingPlanes=v.clippingPlanes,w.clipIntersection=v.clipIntersection,w.displacementMap=v.displacementMap,w.displacementScale=v.displacementScale,w.displacementBias=v.displacementBias,w.wireframeLinewidth=v.wireframeLinewidth,w.linewidth=v.linewidth,b.isPointLight===!0&&w.isMeshDistanceMaterial===!0){const L=n.properties.get(w);L.light=b}return w}function S(A,v,b,N,w,C){if(A.visible===!1)return;if(A.layers.test(w)&&(A.isMesh||A.isLine||A.isPoints)&&(A.castShadow||A.receiveShadow&&C===3)&&(!A.frustumCulled||A.intersectsFrustum(i))){A.modelViewMatrix.multiplyMatrices(b.matrixWorldInverse,A.matrixWorld);const U=e.update(A),H=A.material;if(Array.isArray(H)){const Q=U.groups;for(let P=0,Y=Q.length;P<Y;P++){const B=Q[P],X=H[B.materialIndex];if(X&&X.visible){const q=M(A,X,N,C);A.onBeforeShadow(n,A,v,b,U,q,B),n.renderBufferDirect(b,null,U,q,A,B),A.onAfterShadow(n,A,v,b,U,q,B)}}}else if(H.visible){const Q=M(A,H,N,C);A.onBeforeShadow(n,A,v,b,U,Q,null),n.renderBufferDirect(b,null,U,Q,A,null),A.onAfterShadow(n,A,v,b,U,Q,null)}}const k=A.children;for(let U=0,H=k.length;U<H;U++)S(k[U],v,b,N,w,C)}function E(A){A.target.removeEventListener("dispose",E);for(const b in l){const N=l[b],w=A.target.uuid;w in N&&(N[w].dispose(),delete N[w])}}}function x0(n,e){function t(){let I=!1;const ie=new At;let ee=null;const Se=new At(0,0,0,0);return{setMask:function(D){ee!==D&&!I&&(n.colorMask(D,D,D,D),ee=D)},setLocked:function(D){I=D},setClear:function(D,G,ne,ve,$){$===!0&&(D*=ve,G*=ve,ne*=ve),ie.set(D,G,ne,ve),Se.equals(ie)===!1&&(n.clearColor(D,G,ne,ve),Se.copy(ie))},reset:function(){I=!1,ee=null,Se.set(-1,0,0,0)}}}function i(){let I=!1,ie=!1,ee=null,Se=null,D=null;return{setReversed:function(G){if(ie!==G){const ne=e.get("EXT_clip_control");G?ne.clipControlEXT(ne.LOWER_LEFT_EXT,ne.ZERO_TO_ONE_EXT):ne.clipControlEXT(ne.LOWER_LEFT_EXT,ne.NEGATIVE_ONE_TO_ONE_EXT),ie=G;const ve=D;D=null,this.setClear(ve)}},getReversed:function(){return ie},setTest:function(G){G?ce(n.DEPTH_TEST):Ie(n.DEPTH_TEST)},setMask:function(G){ee!==G&&!I&&(n.depthMask(G),ee=G)},setFunc:function(G){if(ie&&(G=jl[G]),Se!==G){switch(G){case 0:n.depthFunc(n.NEVER);break;case 1:n.depthFunc(n.ALWAYS);break;case 2:n.depthFunc(n.LESS);break;case 3:n.depthFunc(n.LEQUAL);break;case 4:n.depthFunc(n.EQUAL);break;case 5:n.depthFunc(n.GEQUAL);break;case 6:n.depthFunc(n.GREATER);break;case 7:n.depthFunc(n.NOTEQUAL);break;default:n.depthFunc(n.LEQUAL)}Se=G}},setLocked:function(G){I=G},setClear:function(G){D!==G&&(D=G,ie&&(G=1-G),n.clearDepth(G))},reset:function(){I=!1,ee=null,Se=null,D=null,ie=!1}}}function r(){let I=!1,ie=null,ee=null,Se=null,D=null,G=null,ne=null,ve=null,$=null;return{setTest:function(Te){I||(Te?ce(n.STENCIL_TEST):Ie(n.STENCIL_TEST))},setMask:function(Te){ie!==Te&&!I&&(n.stencilMask(Te),ie=Te)},setFunc:function(Te,Le,pe){(ee!==Te||Se!==Le||D!==pe)&&(n.stencilFunc(Te,Le,pe),ee=Te,Se=Le,D=pe)},setOp:function(Te,Le,pe){(G!==Te||ne!==Le||ve!==pe)&&(n.stencilOp(Te,Le,pe),G=Te,ne=Le,ve=pe)},setLocked:function(Te){I=Te},setClear:function(Te){$!==Te&&(n.clearStencil(Te),$=Te)},reset:function(){I=!1,ie=null,ee=null,Se=null,D=null,G=null,ne=null,ve=null,$=null}}}const s=new t,a=new i,o=new r;let u={};const l=new WeakMap;let c={},h={},f={},d=new WeakMap,p=[],_=null,m=!1,g=null,x=null,M=null,S=null,E=null,A=null,v=null,b=new Ye(0,0,0),N=0,w=!1,C=null,L=null,k=null,U=null,H=null;const Q=n.getParameter(n.MAX_COMBINED_TEXTURE_IMAGE_UNITS);let P=!1,Y=0;const B=n.getParameter(n.VERSION);B.indexOf("WebGL")!==-1?(Y=parseFloat(/^WebGL (\d)/.exec(B)[1]),P=Y>=1):B.indexOf("OpenGL ES")!==-1&&(Y=parseFloat(/^OpenGL ES (\d)/.exec(B)[1]),P=Y>=2);let X=null,q={};const fe=n.getParameter(n.SCISSOR_BOX),ae=n.getParameter(n.VIEWPORT),J=new At().fromArray(fe),le=new At().fromArray(ae);function we(I,ie,ee,Se){const D=new Uint8Array(4),G=n.createTexture();n.bindTexture(I,G),n.texParameteri(I,n.TEXTURE_MIN_FILTER,n.NEAREST),n.texParameteri(I,n.TEXTURE_MAG_FILTER,n.NEAREST);for(let ne=0;ne<ee;ne++)I===n.TEXTURE_3D||I===n.TEXTURE_2D_ARRAY?n.texImage3D(ie,0,n.RGBA,1,1,Se,0,n.RGBA,n.UNSIGNED_BYTE,D):n.texImage2D(ie+ne,0,n.RGBA,1,1,0,n.RGBA,n.UNSIGNED_BYTE,D);return G}const ye={};ye[n.TEXTURE_2D]=we(n.TEXTURE_2D,n.TEXTURE_2D,1),ye[n.TEXTURE_CUBE_MAP]=we(n.TEXTURE_CUBE_MAP,n.TEXTURE_CUBE_MAP_POSITIVE_X,6),ye[n.TEXTURE_2D_ARRAY]=we(n.TEXTURE_2D_ARRAY,n.TEXTURE_2D_ARRAY,1,1),ye[n.TEXTURE_3D]=we(n.TEXTURE_3D,n.TEXTURE_3D,1,1),s.setClear(0,0,0,1),a.setClear(1),o.setClear(0),ce(n.DEPTH_TEST),a.setFunc(3),Re(!1),Me(1),ce(n.CULL_FACE),de(0);function ce(I){c[I]!==!0&&(n.enable(I),c[I]=!0)}function Ie(I){c[I]!==!1&&(n.disable(I),c[I]=!1)}function rt(I,ie){return f[I]!==ie?(n.bindFramebuffer(I,ie),f[I]=ie,I===n.DRAW_FRAMEBUFFER&&(f[n.FRAMEBUFFER]=ie),I===n.FRAMEBUFFER&&(f[n.DRAW_FRAMEBUFFER]=ie),!0):!1}function Be(I,ie){let ee=p,Se=!1;if(I){ee=d.get(ie),ee===void 0&&(ee=[],d.set(ie,ee));const D=I.textures;if(ee.length!==D.length||ee[0]!==n.COLOR_ATTACHMENT0){for(let G=0,ne=D.length;G<ne;G++)ee[G]=n.COLOR_ATTACHMENT0+G;ee.length=D.length,Se=!0}}else ee[0]!==n.BACK&&(ee[0]=n.BACK,Se=!0);Se&&n.drawBuffers(ee)}function He(I){return _!==I?(n.useProgram(I),_=I,!0):!1}const Qe={100:n.FUNC_ADD,101:n.FUNC_SUBTRACT,102:n.FUNC_REVERSE_SUBTRACT};Qe[103]=n.MIN,Qe[104]=n.MAX;const se={200:n.ZERO,201:n.ONE,202:n.SRC_COLOR,204:n.SRC_ALPHA,210:n.SRC_ALPHA_SATURATE,208:n.DST_COLOR,206:n.DST_ALPHA,203:n.ONE_MINUS_SRC_COLOR,205:n.ONE_MINUS_SRC_ALPHA,209:n.ONE_MINUS_DST_COLOR,207:n.ONE_MINUS_DST_ALPHA,211:n.CONSTANT_COLOR,212:n.ONE_MINUS_CONSTANT_COLOR,213:n.CONSTANT_ALPHA,214:n.ONE_MINUS_CONSTANT_ALPHA};function de(I,ie,ee,Se,D,G,ne,ve,$,Te){if(I===0){m===!0&&(Ie(n.BLEND),m=!1);return}if(m===!1&&(ce(n.BLEND),m=!0),I!==5){if(I!==g||Te!==w){if((x!==100||E!==100)&&(n.blendEquation(n.FUNC_ADD),x=100,E=100),Te)switch(I){case 1:n.blendFuncSeparate(n.ONE,n.ONE_MINUS_SRC_ALPHA,n.ONE,n.ONE_MINUS_SRC_ALPHA);break;case 2:n.blendFunc(n.ONE,n.ONE);break;case 3:n.blendFuncSeparate(n.ZERO,n.ONE_MINUS_SRC_COLOR,n.ZERO,n.ONE);break;case 4:n.blendFuncSeparate(n.DST_COLOR,n.ONE_MINUS_SRC_ALPHA,n.ZERO,n.ONE);break;default:pt("WebGLState: Invalid blending: ",I);break}else switch(I){case 1:n.blendFuncSeparate(n.SRC_ALPHA,n.ONE_MINUS_SRC_ALPHA,n.ONE,n.ONE_MINUS_SRC_ALPHA);break;case 2:n.blendFuncSeparate(n.SRC_ALPHA,n.ONE,n.ONE,n.ONE);break;case 3:pt("WebGLState: SubtractiveBlending requires material.premultipliedAlpha = true");break;case 4:pt("WebGLState: MultiplyBlending requires material.premultipliedAlpha = true");break;default:pt("WebGLState: Invalid blending: ",I);break}M=null,S=null,A=null,v=null,b.set(0,0,0),N=0,g=I,w=Te}return}D=D||ie,G=G||ee,ne=ne||Se,(ie!==x||D!==E)&&(n.blendEquationSeparate(Qe[ie],Qe[D]),x=ie,E=D),(ee!==M||Se!==S||G!==A||ne!==v)&&(n.blendFuncSeparate(se[ee],se[Se],se[G],se[ne]),M=ee,S=Se,A=G,v=ne),(ve.equals(b)===!1||$!==N)&&(n.blendColor(ve.r,ve.g,ve.b,$),b.copy(ve),N=$),g=I,w=!1}function ge(I,ie){I.side===2?Ie(n.CULL_FACE):ce(n.CULL_FACE);let ee=I.side===1;ie&&(ee=!ee),Re(ee),I.blending===1&&I.transparent===!1?de(0):de(I.blending,I.blendEquation,I.blendSrc,I.blendDst,I.blendEquationAlpha,I.blendSrcAlpha,I.blendDstAlpha,I.blendColor,I.blendAlpha,I.premultipliedAlpha),a.setFunc(I.depthFunc),a.setTest(I.depthTest),a.setMask(I.depthWrite),s.setMask(I.colorWrite);const Se=I.stencilWrite;o.setTest(Se),Se&&(o.setMask(I.stencilWriteMask),o.setFunc(I.stencilFunc,I.stencilRef,I.stencilFuncMask),o.setOp(I.stencilFail,I.stencilZFail,I.stencilZPass)),Ne(I.polygonOffset,I.polygonOffsetFactor,I.polygonOffsetUnits),I.alphaToCoverage===!0?ce(n.SAMPLE_ALPHA_TO_COVERAGE):Ie(n.SAMPLE_ALPHA_TO_COVERAGE)}function Re(I){C!==I&&(I?n.frontFace(n.CW):n.frontFace(n.CCW),C=I)}function Me(I){I!==0?(ce(n.CULL_FACE),I!==L&&(I===1?n.cullFace(n.BACK):I===2?n.cullFace(n.FRONT):n.cullFace(n.FRONT_AND_BACK))):Ie(n.CULL_FACE),L=I}function Ve(I){I!==k&&(P&&n.lineWidth(I),k=I)}function Ne(I,ie,ee){I?(ce(n.POLYGON_OFFSET_FILL),(U!==ie||H!==ee)&&(U=ie,H=ee,a.getReversed()&&(ie=-ie,ee=-ee),n.polygonOffset(ie,ee))):Ie(n.POLYGON_OFFSET_FILL)}function je(I){I?ce(n.SCISSOR_TEST):Ie(n.SCISSOR_TEST)}function Je(I){I===void 0&&(I=n.TEXTURE0+Q-1),X!==I&&(n.activeTexture(I),X=I)}function st(I,ie,ee){ee===void 0&&(X===null?ee=n.TEXTURE0+Q-1:ee=X);let Se=q[ee];Se===void 0&&(Se={type:void 0,texture:void 0},q[ee]=Se),(Se.type!==I||Se.texture!==ie)&&(X!==ee&&(n.activeTexture(ee),X=ee),n.bindTexture(I,ie||ye[I]),Se.type=I,Se.texture=ie)}function F(){const I=q[X];I!==void 0&&I.type!==void 0&&(n.bindTexture(I.type,null),I.type=void 0,I.texture=void 0)}function vt(){try{n.compressedTexImage2D(...arguments)}catch(I){pt("WebGLState:",I)}}function We(){try{n.compressedTexImage3D(...arguments)}catch(I){pt("WebGLState:",I)}}function ot(){try{n.texSubImage2D(...arguments)}catch(I){pt("WebGLState:",I)}}function xe(){try{n.texSubImage3D(...arguments)}catch(I){pt("WebGLState:",I)}}function _t(){try{n.compressedTexSubImage2D(...arguments)}catch(I){pt("WebGLState:",I)}}function De(){try{n.compressedTexSubImage3D(...arguments)}catch(I){pt("WebGLState:",I)}}function ke(){try{n.texStorage2D(...arguments)}catch(I){pt("WebGLState:",I)}}function R(){try{n.texStorage3D(...arguments)}catch(I){pt("WebGLState:",I)}}function y(){try{n.texImage2D(...arguments)}catch(I){pt("WebGLState:",I)}}function V(){try{n.texImage3D(...arguments)}catch(I){pt("WebGLState:",I)}}function oe(I){return h[I]!==void 0?h[I]:n.getParameter(I)}function re(I,ie){h[I]!==ie&&(n.pixelStorei(I,ie),h[I]=ie)}function he(I){J.equals(I)===!1&&(n.scissor(I.x,I.y,I.z,I.w),J.copy(I))}function me(I){le.equals(I)===!1&&(n.viewport(I.x,I.y,I.z,I.w),le.copy(I))}function j(I,ie){let ee=l.get(ie);ee===void 0&&(ee=new WeakMap,l.set(ie,ee));let Se=ee.get(I);Se===void 0&&(Se=n.getUniformBlockIndex(ie,I.name),n.uniformBlockBinding(ie,Se,Se),ee.set(I,Se))}function te(I,ie,ee){const D=l.get(ie).get(I);u[D]!==ee&&(n.bindBufferBase(n.UNIFORM_BUFFER,D,ee),u[D]=ee)}function _e(){n.disable(n.BLEND),n.disable(n.CULL_FACE),n.disable(n.DEPTH_TEST),n.disable(n.POLYGON_OFFSET_FILL),n.disable(n.SCISSOR_TEST),n.disable(n.STENCIL_TEST),n.disable(n.SAMPLE_ALPHA_TO_COVERAGE),n.blendEquation(n.FUNC_ADD),n.blendFunc(n.ONE,n.ZERO),n.blendFuncSeparate(n.ONE,n.ZERO,n.ONE,n.ZERO),n.blendColor(0,0,0,0),n.colorMask(!0,!0,!0,!0),n.clearColor(0,0,0,0),n.depthMask(!0),n.depthFunc(n.LESS),a.setReversed(!1),n.clearDepth(1),n.stencilMask(4294967295),n.stencilFunc(n.ALWAYS,0,4294967295),n.stencilOp(n.KEEP,n.KEEP,n.KEEP),n.clearStencil(0),n.cullFace(n.BACK),n.frontFace(n.CCW),n.polygonOffset(0,0),n.activeTexture(n.TEXTURE0),n.bindFramebuffer(n.FRAMEBUFFER,null),n.bindFramebuffer(n.DRAW_FRAMEBUFFER,null),n.bindFramebuffer(n.READ_FRAMEBUFFER,null),n.useProgram(null),n.lineWidth(1),n.scissor(0,0,n.canvas.width,n.canvas.height),n.viewport(0,0,n.canvas.width,n.canvas.height),n.pixelStorei(n.PACK_ALIGNMENT,4),n.pixelStorei(n.UNPACK_ALIGNMENT,4),n.pixelStorei(n.UNPACK_FLIP_Y_WEBGL,!1),n.pixelStorei(n.UNPACK_PREMULTIPLY_ALPHA_WEBGL,!1),n.pixelStorei(n.UNPACK_COLORSPACE_CONVERSION_WEBGL,n.BROWSER_DEFAULT_WEBGL),n.pixelStorei(n.PACK_ROW_LENGTH,0),n.pixelStorei(n.PACK_SKIP_PIXELS,0),n.pixelStorei(n.PACK_SKIP_ROWS,0),n.pixelStorei(n.UNPACK_ROW_LENGTH,0),n.pixelStorei(n.UNPACK_IMAGE_HEIGHT,0),n.pixelStorei(n.UNPACK_SKIP_PIXELS,0),n.pixelStorei(n.UNPACK_SKIP_ROWS,0),n.pixelStorei(n.UNPACK_SKIP_IMAGES,0),c={},h={},X=null,q={},f={},u={},d=new WeakMap,p=[],_=null,m=!1,g=null,x=null,M=null,S=null,E=null,A=null,v=null,b=new Ye(0,0,0),N=0,w=!1,C=null,L=null,k=null,U=null,H=null,J.set(0,0,n.canvas.width,n.canvas.height),le.set(0,0,n.canvas.width,n.canvas.height),s.reset(),a.reset(),o.reset()}return{buffers:{color:s,depth:a,stencil:o},enable:ce,disable:Ie,bindFramebuffer:rt,drawBuffers:Be,useProgram:He,setBlending:de,setMaterial:ge,setFlipSided:Re,setCullFace:Me,setLineWidth:Ve,setPolygonOffset:Ne,setScissorTest:je,activeTexture:Je,bindTexture:st,unbindTexture:F,compressedTexImage2D:vt,compressedTexImage3D:We,texImage2D:y,texImage3D:V,pixelStorei:re,getParameter:oe,updateUBOMapping:j,uniformBlockBinding:te,texStorage2D:ke,texStorage3D:R,texSubImage2D:ot,texSubImage3D:xe,compressedTexSubImage2D:_t,compressedTexSubImage3D:De,scissor:he,viewport:me,reset:_e}}function v0(n,e,t,i,r,s,a){const o=e.has("WEBGL_multisampled_render_to_texture")?e.get("WEBGL_multisampled_render_to_texture"):null,u=typeof navigator>"u"?!1:/OculusBrowser/g.test(navigator.userAgent),l=new ue,c=new WeakMap,h=new Set;let f;const d=new WeakMap,p=new Set,_=new FinalizationRegistry(R=>p.delete(R));let m=!1;try{m=typeof OffscreenCanvas<"u"&&new OffscreenCanvas(1,1).getContext("2d")!==null}catch{}function g(R,y){return m?new OffscreenCanvas(R,y):or("canvas")}function x(R,y,V){let oe=1;const re=ke(R);if((re.width>V||re.height>V)&&(oe=V/Math.max(re.width,re.height)),oe<1)if(typeof HTMLImageElement<"u"&&R instanceof HTMLImageElement||typeof HTMLCanvasElement<"u"&&R instanceof HTMLCanvasElement||typeof ImageBitmap<"u"&&R instanceof ImageBitmap||typeof VideoFrame<"u"&&R instanceof VideoFrame){const he=Math.floor(oe*re.width),me=Math.floor(oe*re.height);f===void 0&&(f=g(he,me));const j=y?g(he,me):f;return j.width=he,j.height=me,j.getContext("2d").drawImage(R,0,0,he,me),qe("WebGLRenderer: Texture has been resized from ("+re.width+"x"+re.height+") to ("+he+"x"+me+")."),j}else return"data"in R&&qe("WebGLRenderer: Image in DataTexture is too big ("+re.width+"x"+re.height+")."),R;return R}function M(R){return R.generateMipmaps}function S(R){n.generateMipmap(R)}function E(R){return R.isWebGLCubeRenderTarget?n.TEXTURE_CUBE_MAP:R.isWebGL3DRenderTarget?n.TEXTURE_3D:R.isWebGLArrayRenderTarget||R.isCompressedArrayTexture?n.TEXTURE_2D_ARRAY:n.TEXTURE_2D}function A(R,y,V,oe,re,he=!1){if(R!==null){if(n[R]!==void 0)return n[R];qe("WebGLRenderer: Attempt to use non-existing WebGL internal format '"+R+"'")}let me;oe&&(me=e.get("EXT_texture_norm16"),me||qe("WebGLRenderer: Unable to use normalized textures without EXT_texture_norm16 extension"));let j=y;if(y===n.RED&&(V===n.FLOAT&&(j=n.R32F),V===n.HALF_FLOAT&&(j=n.R16F),V===n.UNSIGNED_BYTE&&(j=n.R8),V===n.UNSIGNED_SHORT&&me&&(j=me.R16_EXT),V===n.SHORT&&me&&(j=me.R16_SNORM_EXT)),y===n.RED_INTEGER&&(V===n.UNSIGNED_BYTE&&(j=n.R8UI),V===n.UNSIGNED_SHORT&&(j=n.R16UI),V===n.UNSIGNED_INT&&(j=n.R32UI),V===n.BYTE&&(j=n.R8I),V===n.SHORT&&(j=n.R16I),V===n.INT&&(j=n.R32I)),y===n.RG&&(V===n.FLOAT&&(j=n.RG32F),V===n.HALF_FLOAT&&(j=n.RG16F),V===n.UNSIGNED_BYTE&&(j=n.RG8),V===n.UNSIGNED_SHORT&&me&&(j=me.RG16_EXT),V===n.SHORT&&me&&(j=me.RG16_SNORM_EXT)),y===n.RG_INTEGER&&(V===n.UNSIGNED_BYTE&&(j=n.RG8UI),V===n.UNSIGNED_SHORT&&(j=n.RG16UI),V===n.UNSIGNED_INT&&(j=n.RG32UI),V===n.BYTE&&(j=n.RG8I),V===n.SHORT&&(j=n.RG16I),V===n.INT&&(j=n.RG32I)),y===n.RGB_INTEGER&&(V===n.UNSIGNED_BYTE&&(j=n.RGB8UI),V===n.UNSIGNED_SHORT&&(j=n.RGB16UI),V===n.UNSIGNED_INT&&(j=n.RGB32UI),V===n.BYTE&&(j=n.RGB8I),V===n.SHORT&&(j=n.RGB16I),V===n.INT&&(j=n.RGB32I)),y===n.RGBA_INTEGER&&(V===n.UNSIGNED_BYTE&&(j=n.RGBA8UI),V===n.UNSIGNED_SHORT&&(j=n.RGBA16UI),V===n.UNSIGNED_INT&&(j=n.RGBA32UI),V===n.BYTE&&(j=n.RGBA8I),V===n.SHORT&&(j=n.RGBA16I),V===n.INT&&(j=n.RGBA32I)),y===n.RGB&&(V===n.UNSIGNED_SHORT&&me&&(j=me.RGB16_EXT),V===n.SHORT&&me&&(j=me.RGB16_SNORM_EXT),V===n.UNSIGNED_INT_5_9_9_9_REV&&(j=n.RGB9_E5),V===n.UNSIGNED_INT_10F_11F_11F_REV&&(j=n.R11F_G11F_B10F)),y===n.RGBA){const te=he?is:ut.getTransfer(re);V===n.FLOAT&&(j=n.RGBA32F),V===n.HALF_FLOAT&&(j=n.RGBA16F),V===n.UNSIGNED_BYTE&&(j=te===xt?n.SRGB8_ALPHA8:n.RGBA8),V===n.UNSIGNED_SHORT&&me&&(j=me.RGBA16_EXT),V===n.SHORT&&me&&(j=me.RGBA16_SNORM_EXT),V===n.UNSIGNED_SHORT_4_4_4_4&&(j=n.RGBA4),V===n.UNSIGNED_SHORT_5_5_5_1&&(j=n.RGB5_A1)}return(j===n.R16F||j===n.R32F||j===n.RG16F||j===n.RG32F||j===n.RGBA16F||j===n.RGBA32F)&&e.get("EXT_color_buffer_float"),j}function v(R,y){let V;return R?y===null||y===1014||y===1020?V=n.DEPTH24_STENCIL8:y===1015?V=n.DEPTH32F_STENCIL8:y===1012&&(V=n.DEPTH24_STENCIL8,qe("DepthTexture: 16 bit depth attachment is not supported with stencil. Using 24-bit attachment.")):y===null||y===1014||y===1020?V=n.DEPTH_COMPONENT24:y===1015?V=n.DEPTH_COMPONENT32F:y===1012&&(V=n.DEPTH_COMPONENT16),V}function b(R,y){return M(R)===!0||R.isFramebufferTexture&&R.minFilter!==1003&&R.minFilter!==1006?Math.log2(Math.max(y.width,y.height))+1:R.mipmaps.length>0?R.mipmaps.length:R.isCompressedTexture&&Array.isArray(R.image)?y.mipmaps.length:1}function N(R){const y=new WeakRef(R);i.get(R).__ref=y,p.add(y),_.register(R,y,y)}function w(R){const y=i.get(R).__ref;y!==void 0&&(p.delete(y),_.unregister(y))}function C(R){k(R.target)}function L(R){U(R.target)}function k(R){R.removeEventListener("dispose",C),w(R),Q(R),R.isVideoTexture&&c.delete(R),R.isHTMLTexture&&h.delete(R)}function U(R){R.removeEventListener("dispose",L),w(R),Y(R)}function H(){for(const R of p){const y=R.deref();y!==void 0&&(y.isRenderTarget===!0?U(y):k(y))}p.clear(),h.clear()}function Q(R){const y=i.get(R);if(y.__webglInit===void 0)return;const V=R.source,oe=d.get(V);if(oe){const re=oe[y.__cacheKey];re.usedTimes--,re.usedTimes===0&&P(R),Object.keys(oe).length===0&&d.delete(V)}i.remove(R)}function P(R){const y=i.get(R);n.deleteTexture(y.__webglTexture);const V=R.source,oe=d.get(V);delete oe[y.__cacheKey],a.memory.textures--}function Y(R){const y=i.get(R);y.__depthDisposeCallback&&y.__depthDisposeCallback();const V=R.depthTexture;if(V&&V.renderTarget===R&&k(V),R.isWebGLCubeRenderTarget)for(let re=0;re<6;re++){if(Array.isArray(y.__webglFramebuffer[re]))for(let he=0;he<y.__webglFramebuffer[re].length;he++)n.deleteFramebuffer(y.__webglFramebuffer[re][he]);else n.deleteFramebuffer(y.__webglFramebuffer[re]);y.__webglDepthbuffer&&n.deleteRenderbuffer(y.__webglDepthbuffer[re])}else{if(Array.isArray(y.__webglFramebuffer))for(let re=0;re<y.__webglFramebuffer.length;re++)n.deleteFramebuffer(y.__webglFramebuffer[re]);else n.deleteFramebuffer(y.__webglFramebuffer);if(y.__webglDepthbuffer&&n.deleteRenderbuffer(y.__webglDepthbuffer),y.__webglMultisampledFramebuffer&&n.deleteFramebuffer(y.__webglMultisampledFramebuffer),y.__webglColorRenderbuffer)for(let re=0;re<y.__webglColorRenderbuffer.length;re++)y.__webglColorRenderbuffer[re]&&n.deleteRenderbuffer(y.__webglColorRenderbuffer[re]);y.__webglDepthRenderbuffer&&n.deleteRenderbuffer(y.__webglDepthRenderbuffer)}const oe=R.textures;for(let re=0,he=oe.length;re<he;re++){const me=i.get(oe[re]);me.__webglTexture&&(n.deleteTexture(me.__webglTexture),a.memory.textures--),i.remove(oe[re])}i.remove(R)}let B=0;function X(){B=0}function q(){return B}function fe(R){B=R}function ae(){const R=B;return R>=r.maxTextures&&qe("WebGLTextures: Trying to use "+(R+1)+" texture units while this GPU supports only "+r.maxTextures),B+=1,R}function J(R){const y=[];return y.push(R.wrapS),y.push(R.wrapT),y.push(R.wrapR||0),y.push(R.magFilter),y.push(R.minFilter),y.push(R.anisotropy),y.push(R.internalFormat),y.push(R.format),y.push(R.type),y.push(R.generateMipmaps),y.push(R.mipmapsAutoUpdate),y.push(R.premultiplyAlpha),y.push(R.flipY),y.push(R.unpackAlignment),y.push(R.colorSpace),y.join()}function le(R,y){const V=i.get(R);if(R.isVideoTexture&&_t(R),R.isRenderTargetTexture===!1&&R.isExternalTexture!==!0&&R.version>0&&V.__version!==R.version){const oe=R.image;if(oe===null)qe("WebGLRenderer: Texture marked for update but no image data found.");else if(oe.complete===!1)qe("WebGLRenderer: Texture marked for update but image is incomplete");else{ge(V,R,y);return}}else R.isExternalTexture&&(V.__webglTexture=R.sourceTexture?R.sourceTexture:null);t.bindTexture(n.TEXTURE_2D,V.__webglTexture,n.TEXTURE0+y)}function we(R,y){const V=i.get(R);if(R.isRenderTargetTexture===!1&&R.version>0&&V.__version!==R.version){ge(V,R,y);return}else R.isExternalTexture&&(V.__webglTexture=R.sourceTexture?R.sourceTexture:null);t.bindTexture(n.TEXTURE_2D_ARRAY,V.__webglTexture,n.TEXTURE0+y)}function ye(R,y){const V=i.get(R);if(R.isRenderTargetTexture===!1&&R.version>0&&V.__version!==R.version){ge(V,R,y);return}t.bindTexture(n.TEXTURE_3D,V.__webglTexture,n.TEXTURE0+y)}function ce(R,y){const V=i.get(R);if(R.version>0&&V.__version!==R.version){Re(V,R,y);return}t.bindTexture(n.TEXTURE_CUBE_MAP,V.__webglTexture,n.TEXTURE0+y)}const Ie={1e3:n.REPEAT,1001:n.CLAMP_TO_EDGE,1002:n.MIRRORED_REPEAT},rt={1003:n.NEAREST,1004:n.NEAREST_MIPMAP_NEAREST,1005:n.NEAREST_MIPMAP_LINEAR,1006:n.LINEAR,1007:n.LINEAR_MIPMAP_NEAREST,1008:n.LINEAR_MIPMAP_LINEAR},Be={512:n.NEVER,519:n.ALWAYS,513:n.LESS,515:n.LEQUAL,514:n.EQUAL,518:n.GEQUAL,516:n.GREATER,517:n.NOTEQUAL};function He(R,y){if(y.type===1015&&e.has("OES_texture_float_linear")===!1&&(y.magFilter===1006||y.magFilter===1007||y.magFilter===1005||y.magFilter===1008||y.minFilter===1006||y.minFilter===1007||y.minFilter===1005||y.minFilter===1008)&&qe("WebGLRenderer: Unable to use linear filtering with floating point textures. OES_texture_float_linear not supported on this device."),n.texParameteri(R,n.TEXTURE_WRAP_S,Ie[y.wrapS]),n.texParameteri(R,n.TEXTURE_WRAP_T,Ie[y.wrapT]),(R===n.TEXTURE_3D||R===n.TEXTURE_2D_ARRAY)&&n.texParameteri(R,n.TEXTURE_WRAP_R,Ie[y.wrapR]),n.texParameteri(R,n.TEXTURE_MAG_FILTER,rt[y.magFilter]),n.texParameteri(R,n.TEXTURE_MIN_FILTER,rt[y.minFilter]),y.compareFunction&&(n.texParameteri(R,n.TEXTURE_COMPARE_MODE,n.COMPARE_REF_TO_TEXTURE),n.texParameteri(R,n.TEXTURE_COMPARE_FUNC,Be[y.compareFunction])),e.has("EXT_texture_filter_anisotropic")===!0){if(y.magFilter===1003||y.minFilter!==1005&&y.minFilter!==1008||y.type===1015&&e.has("OES_texture_float_linear")===!1)return;if(y.anisotropy>1||i.get(y).__currentAnisotropy){const V=e.get("EXT_texture_filter_anisotropic");n.texParameterf(R,V.TEXTURE_MAX_ANISOTROPY_EXT,Math.min(y.anisotropy,r.getMaxAnisotropy())),i.get(y).__currentAnisotropy=y.anisotropy}}}function Qe(R,y){let V=!1;R.__webglInit===void 0&&(R.__webglInit=!0,y.addEventListener("dispose",C),N(y));const oe=y.source;let re=d.get(oe);re===void 0&&(re={},d.set(oe,re));const he=J(y);if(he!==R.__cacheKey){re[he]===void 0&&(re[he]={texture:n.createTexture(),usedTimes:0},a.memory.textures++,V=!0),re[he].usedTimes++;const me=re[R.__cacheKey];me!==void 0&&(re[R.__cacheKey].usedTimes--,me.usedTimes===0&&P(y)),R.__cacheKey=he,R.__webglTexture=re[he].texture}return V}function se(R,y,V){return Math.floor(Math.floor(R/V)/y)}function de(R,y,V,oe){const he=R.updateRanges;if(he.length===0)t.texSubImage2D(n.TEXTURE_2D,0,0,0,y.width,y.height,V,oe,y.data);else{he.sort((I,ie)=>I.start-ie.start);let me=0;for(let I=1;I<he.length;I++){const ie=he[me],ee=he[I],Se=ie.start+ie.count,D=se(ee.start,y.width,4),G=se(ie.start,y.width,4);ee.start<=Se+1&&D===G&&se(ee.start+ee.count-1,y.width,4)===D?ie.count=Math.max(ie.count,ee.start+ee.count-ie.start):(++me,he[me]=ee)}he.length=me+1;const j=t.getParameter(n.UNPACK_ROW_LENGTH),te=t.getParameter(n.UNPACK_SKIP_PIXELS),_e=t.getParameter(n.UNPACK_SKIP_ROWS);t.pixelStorei(n.UNPACK_ROW_LENGTH,y.width);for(let I=0,ie=he.length;I<ie;I++){const ee=he[I],Se=Math.floor(ee.start/4),D=Math.ceil(ee.count/4),G=Se%y.width,ne=Math.floor(Se/y.width),ve=D,$=1;t.pixelStorei(n.UNPACK_SKIP_PIXELS,G),t.pixelStorei(n.UNPACK_SKIP_ROWS,ne),t.texSubImage2D(n.TEXTURE_2D,0,G,ne,ve,$,V,oe,y.data)}R.clearUpdateRanges(),t.pixelStorei(n.UNPACK_ROW_LENGTH,j),t.pixelStorei(n.UNPACK_SKIP_PIXELS,te),t.pixelStorei(n.UNPACK_SKIP_ROWS,_e)}}function ge(R,y,V){let oe=n.TEXTURE_2D;(y.isDataArrayTexture||y.isCompressedArrayTexture)&&(oe=n.TEXTURE_2D_ARRAY),y.isData3DTexture&&(oe=n.TEXTURE_3D);const re=Qe(R,y),he=y.source;t.bindTexture(oe,R.__webglTexture,n.TEXTURE0+V);const me=i.get(he);if(he.version!==me.__version||re===!0){if(t.activeTexture(n.TEXTURE0+V),(typeof ImageBitmap<"u"&&y.image instanceof ImageBitmap)===!1){const $=ut.getPrimaries(ut.workingColorSpace),Te=y.colorSpace===kn?null:ut.getPrimaries(y.colorSpace),Le=y.colorSpace===kn||$===Te?n.NONE:n.BROWSER_DEFAULT_WEBGL;t.pixelStorei(n.UNPACK_FLIP_Y_WEBGL,y.flipY),t.pixelStorei(n.UNPACK_PREMULTIPLY_ALPHA_WEBGL,y.premultiplyAlpha),t.pixelStorei(n.UNPACK_COLORSPACE_CONVERSION_WEBGL,Le)}t.pixelStorei(n.UNPACK_ALIGNMENT,y.unpackAlignment);let te=x(y.image,!1,r.maxTextureSize);te=De(y,te);const _e=s.convert(y.format,y.colorSpace),I=s.convert(y.type);let ie=A(y.internalFormat,_e,I,y.normalized,y.colorSpace,y.isVideoTexture);He(oe,y);let ee;const Se=y.mipmaps,D=y.isVideoTexture!==!0,G=me.__version===void 0||re===!0,ne=he.dataReady,ve=b(y,te);if(y.isDepthTexture)ie=v(y.format===1027,y.type),G&&(D?t.texStorage2D(n.TEXTURE_2D,1,ie,te.width,te.height):t.texImage2D(n.TEXTURE_2D,0,ie,te.width,te.height,0,_e,I,null));else if(y.isDataTexture)if(Se.length>0){D&&G&&t.texStorage2D(n.TEXTURE_2D,ve,ie,Se[0].width,Se[0].height);for(let $=0,Te=Se.length;$<Te;$++)ee=Se[$],D?ne&&t.texSubImage2D(n.TEXTURE_2D,$,0,0,ee.width,ee.height,_e,I,ee.data):t.texImage2D(n.TEXTURE_2D,$,ie,ee.width,ee.height,0,_e,I,ee.data);y.generateMipmaps=!1}else D?(G&&t.texStorage2D(n.TEXTURE_2D,ve,ie,te.width,te.height),ne&&de(y,te,_e,I)):t.texImage2D(n.TEXTURE_2D,0,ie,te.width,te.height,0,_e,I,te.data);else if(y.isCompressedTexture)if(y.isCompressedArrayTexture){D&&G&&t.texStorage3D(n.TEXTURE_2D_ARRAY,ve,ie,Se[0].width,Se[0].height,te.depth);for(let $=0,Te=Se.length;$<Te;$++)if(ee=Se[$],y.format!==1023)if(_e!==null)if(D){if(ne)if(y.layerUpdates.size>0){const Le=Ao(ee.width,ee.height,y.format,y.type);for(const pe of y.layerUpdates){const Xe=ee.data.subarray(pe*Le/ee.data.BYTES_PER_ELEMENT,(pe+1)*Le/ee.data.BYTES_PER_ELEMENT);t.compressedTexSubImage3D(n.TEXTURE_2D_ARRAY,$,0,0,pe,ee.width,ee.height,1,_e,Xe)}}else t.compressedTexSubImage3D(n.TEXTURE_2D_ARRAY,$,0,0,0,ee.width,ee.height,te.depth,_e,ee.data)}else t.compressedTexImage3D(n.TEXTURE_2D_ARRAY,$,ie,ee.width,ee.height,te.depth,0,ee.data,0,0);else qe("WebGLRenderer: Attempt to load unsupported compressed texture format in .uploadTexture()");else D?ne&&t.texSubImage3D(n.TEXTURE_2D_ARRAY,$,0,0,0,ee.width,ee.height,te.depth,_e,I,ee.data):t.texImage3D(n.TEXTURE_2D_ARRAY,$,ie,ee.width,ee.height,te.depth,0,_e,I,ee.data);y.layerUpdates.size>0&&y.clearLayerUpdates()}else{D&&G&&t.texStorage2D(n.TEXTURE_2D,ve,ie,Se[0].width,Se[0].height);for(let $=0,Te=Se.length;$<Te;$++)ee=Se[$],y.format!==1023?_e!==null?D?ne&&t.compressedTexSubImage2D(n.TEXTURE_2D,$,0,0,ee.width,ee.height,_e,ee.data):t.compressedTexImage2D(n.TEXTURE_2D,$,ie,ee.width,ee.height,0,ee.data):qe("WebGLRenderer: Attempt to load unsupported compressed texture format in .uploadTexture()"):D?ne&&t.texSubImage2D(n.TEXTURE_2D,$,0,0,ee.width,ee.height,_e,I,ee.data):t.texImage2D(n.TEXTURE_2D,$,ie,ee.width,ee.height,0,_e,I,ee.data)}else if(y.isDataArrayTexture)if(D){if(G&&t.texStorage3D(n.TEXTURE_2D_ARRAY,ve,ie,te.width,te.height,te.depth),ne)if(y.layerUpdates.size>0){const $=Ao(te.width,te.height,y.format,y.type);for(const Te of y.layerUpdates){const Le=te.data.subarray(Te*$/te.data.BYTES_PER_ELEMENT,(Te+1)*$/te.data.BYTES_PER_ELEMENT);t.texSubImage3D(n.TEXTURE_2D_ARRAY,0,0,0,Te,te.width,te.height,1,_e,I,Le)}y.clearLayerUpdates()}else t.texSubImage3D(n.TEXTURE_2D_ARRAY,0,0,0,0,te.width,te.height,te.depth,_e,I,te.data)}else t.texImage3D(n.TEXTURE_2D_ARRAY,0,ie,te.width,te.height,te.depth,0,_e,I,te.data);else if(y.isData3DTexture)D?(G&&t.texStorage3D(n.TEXTURE_3D,ve,ie,te.width,te.height,te.depth),ne&&t.texSubImage3D(n.TEXTURE_3D,0,0,0,0,te.width,te.height,te.depth,_e,I,te.data)):t.texImage3D(n.TEXTURE_3D,0,ie,te.width,te.height,te.depth,0,_e,I,te.data);else if(y.isFramebufferTexture){if(G)if(D)t.texStorage2D(n.TEXTURE_2D,ve,ie,te.width,te.height);else{let $=te.width,Te=te.height;for(let Le=0;Le<ve;Le++)t.texImage2D(n.TEXTURE_2D,Le,ie,$,Te,0,_e,I,null),$>>=1,Te>>=1}}else if(y.isHTMLTexture){if("texElementImage2D"in n){const $=n.canvas;if($.hasAttribute("layoutsubtree")||$.setAttribute("layoutsubtree","true"),te.parentNode!==$){$.appendChild(te),h.add(y),$.onpaint=Te=>{const Le=Te.changedElements;for(const pe of h)Le.includes(pe.image)&&(pe.needsUpdate=!0)},$.requestPaint();return}if(n.texElementImage2D.length===3)n.texElementImage2D(n.TEXTURE_2D,n.RGBA8,te);else{const Le=n.RGBA,pe=n.RGBA,Xe=n.UNSIGNED_BYTE;n.texElementImage2D(n.TEXTURE_2D,0,Le,pe,Xe,te)}n.texParameteri(n.TEXTURE_2D,n.TEXTURE_MIN_FILTER,n.LINEAR),n.texParameteri(n.TEXTURE_2D,n.TEXTURE_WRAP_S,n.CLAMP_TO_EDGE),n.texParameteri(n.TEXTURE_2D,n.TEXTURE_WRAP_T,n.CLAMP_TO_EDGE)}}else if(Se.length>0){if(D&&G){const $=ke(Se[0]);t.texStorage2D(n.TEXTURE_2D,ve,ie,$.width,$.height)}for(let $=0,Te=Se.length;$<Te;$++)ee=Se[$],D?ne&&t.texSubImage2D(n.TEXTURE_2D,$,0,0,_e,I,ee):t.texImage2D(n.TEXTURE_2D,$,ie,_e,I,ee);y.generateMipmaps=!1}else if(D){if(G){const $=ke(te);t.texStorage2D(n.TEXTURE_2D,ve,ie,$.width,$.height)}ne&&t.texSubImage2D(n.TEXTURE_2D,0,0,0,_e,I,te)}else t.texImage2D(n.TEXTURE_2D,0,ie,_e,I,te);M(y)&&y.mipmapsAutoUpdate===!0&&S(oe),me.__version=he.version,y.onUpdate&&y.onUpdate(y)}R.__version=y.version}function Re(R,y,V){if(y.image.length!==6)return;const oe=Qe(R,y),re=y.source;t.bindTexture(n.TEXTURE_CUBE_MAP,R.__webglTexture,n.TEXTURE0+V);const he=i.get(re);if(re.version!==he.__version||oe===!0){t.activeTexture(n.TEXTURE0+V);const me=ut.getPrimaries(ut.workingColorSpace),j=y.colorSpace===kn?null:ut.getPrimaries(y.colorSpace),te=y.colorSpace===kn||me===j?n.NONE:n.BROWSER_DEFAULT_WEBGL;t.pixelStorei(n.UNPACK_FLIP_Y_WEBGL,y.flipY),t.pixelStorei(n.UNPACK_PREMULTIPLY_ALPHA_WEBGL,y.premultiplyAlpha),t.pixelStorei(n.UNPACK_ALIGNMENT,y.unpackAlignment),t.pixelStorei(n.UNPACK_COLORSPACE_CONVERSION_WEBGL,te);const _e=y.isCompressedTexture||y.image[0].isCompressedTexture,I=y.image[0]&&y.image[0].isDataTexture,ie=[];for(let pe=0;pe<6;pe++)!_e&&!I?ie[pe]=x(y.image[pe],!0,r.maxCubemapSize):ie[pe]=I?y.image[pe].image:y.image[pe],ie[pe]=De(y,ie[pe]);const ee=ie[0],Se=s.convert(y.format,y.colorSpace),D=s.convert(y.type);let G=A(y.internalFormat,Se,D,y.normalized,y.colorSpace);const ne=y.isVideoTexture!==!0,ve=he.__version===void 0||oe===!0,$=re.dataReady;let Te=b(y,ee);He(n.TEXTURE_CUBE_MAP,y);let Le;if(y.isDepthTexture){if(G=v(y.format===1027,y.type),ve)if(ne)t.texStorage2D(n.TEXTURE_CUBE_MAP,1,G,ee.width,ee.height);else for(let pe=0;pe<6;pe++)t.texImage2D(n.TEXTURE_CUBE_MAP_POSITIVE_X+pe,0,G,ee.width,ee.height,0,Se,D,null)}else if(_e){ne&&ve&&t.texStorage2D(n.TEXTURE_CUBE_MAP,Te,G,ee.width,ee.height);for(let pe=0;pe<6;pe++){Le=ie[pe].mipmaps;for(let Xe=0;Xe<Le.length;Xe++){const tt=Le[Xe];y.format!==1023?Se!==null?ne?$&&t.compressedTexSubImage2D(n.TEXTURE_CUBE_MAP_POSITIVE_X+pe,Xe,0,0,tt.width,tt.height,Se,tt.data):t.compressedTexImage2D(n.TEXTURE_CUBE_MAP_POSITIVE_X+pe,Xe,G,tt.width,tt.height,0,tt.data):qe("WebGLRenderer: Attempt to load unsupported compressed texture format in .setTextureCube()"):ne?$&&t.texSubImage2D(n.TEXTURE_CUBE_MAP_POSITIVE_X+pe,Xe,0,0,tt.width,tt.height,Se,D,tt.data):t.texImage2D(n.TEXTURE_CUBE_MAP_POSITIVE_X+pe,Xe,G,tt.width,tt.height,0,Se,D,tt.data)}}}else{if(Le=y.mipmaps,ne&&ve){Le.length>0&&Te++;const pe=ke(ie[0]);t.texStorage2D(n.TEXTURE_CUBE_MAP,Te,G,pe.width,pe.height)}for(let pe=0;pe<6;pe++)if(I){ne?$&&t.texSubImage2D(n.TEXTURE_CUBE_MAP_POSITIVE_X+pe,0,0,0,ie[pe].width,ie[pe].height,Se,D,ie[pe].data):t.texImage2D(n.TEXTURE_CUBE_MAP_POSITIVE_X+pe,0,G,ie[pe].width,ie[pe].height,0,Se,D,ie[pe].data);for(let Xe=0;Xe<Le.length;Xe++){const Et=Le[Xe].image[pe].image;ne?$&&t.texSubImage2D(n.TEXTURE_CUBE_MAP_POSITIVE_X+pe,Xe+1,0,0,Et.width,Et.height,Se,D,Et.data):t.texImage2D(n.TEXTURE_CUBE_MAP_POSITIVE_X+pe,Xe+1,G,Et.width,Et.height,0,Se,D,Et.data)}}else{ne?$&&t.texSubImage2D(n.TEXTURE_CUBE_MAP_POSITIVE_X+pe,0,0,0,Se,D,ie[pe]):t.texImage2D(n.TEXTURE_CUBE_MAP_POSITIVE_X+pe,0,G,Se,D,ie[pe]);for(let Xe=0;Xe<Le.length;Xe++){const tt=Le[Xe];ne?$&&t.texSubImage2D(n.TEXTURE_CUBE_MAP_POSITIVE_X+pe,Xe+1,0,0,Se,D,tt.image[pe]):t.texImage2D(n.TEXTURE_CUBE_MAP_POSITIVE_X+pe,Xe+1,G,Se,D,tt.image[pe])}}}M(y)&&y.mipmapsAutoUpdate===!0&&S(n.TEXTURE_CUBE_MAP),he.__version=re.version,y.onUpdate&&y.onUpdate(y)}R.__version=y.version}function Me(R,y,V,oe,re,he){const me=s.convert(V.format,V.colorSpace),j=s.convert(V.type),te=A(V.internalFormat,me,j,V.normalized,V.colorSpace),_e=i.get(y),I=i.get(V);if(I.__renderTarget=y,!_e.__hasExternalTextures){const ie=Math.max(1,y.width>>he),ee=Math.max(1,y.height>>he);re===n.TEXTURE_3D||re===n.TEXTURE_2D_ARRAY?t.texImage3D(re,he,te,ie,ee,y.depth,0,me,j,null):t.texImage2D(re,he,te,ie,ee,0,me,j,null)}t.bindFramebuffer(n.FRAMEBUFFER,R),xe(y)?o.framebufferTexture2DMultisampleEXT(n.FRAMEBUFFER,oe,re,I.__webglTexture,0,ot(y)):(re===n.TEXTURE_2D||re>=n.TEXTURE_CUBE_MAP_POSITIVE_X&&re<=n.TEXTURE_CUBE_MAP_NEGATIVE_Z)&&n.framebufferTexture2D(n.FRAMEBUFFER,oe,re,I.__webglTexture,he),t.bindFramebuffer(n.FRAMEBUFFER,null)}function Ve(R,y,V){if(n.bindRenderbuffer(n.RENDERBUFFER,R),y.depthBuffer){const oe=y.depthTexture,re=oe&&oe.isDepthTexture?oe.type:null,he=v(y.stencilBuffer,re),me=y.stencilBuffer?n.DEPTH_STENCIL_ATTACHMENT:n.DEPTH_ATTACHMENT;xe(y)?o.renderbufferStorageMultisampleEXT(n.RENDERBUFFER,ot(y),he,y.width,y.height):V?n.renderbufferStorageMultisample(n.RENDERBUFFER,ot(y),he,y.width,y.height):n.renderbufferStorage(n.RENDERBUFFER,he,y.width,y.height),n.framebufferRenderbuffer(n.FRAMEBUFFER,me,n.RENDERBUFFER,R)}else{const oe=y.textures;for(let re=0;re<oe.length;re++){const he=oe[re],me=s.convert(he.format,he.colorSpace),j=s.convert(he.type),te=A(he.internalFormat,me,j,he.normalized,he.colorSpace);xe(y)?o.renderbufferStorageMultisampleEXT(n.RENDERBUFFER,ot(y),te,y.width,y.height):V?n.renderbufferStorageMultisample(n.RENDERBUFFER,ot(y),te,y.width,y.height):n.renderbufferStorage(n.RENDERBUFFER,te,y.width,y.height)}}n.bindRenderbuffer(n.RENDERBUFFER,null)}function Ne(R,y,V){const oe=y.isWebGLCubeRenderTarget===!0;if(t.bindFramebuffer(n.FRAMEBUFFER,R),!(y.depthTexture&&y.depthTexture.isDepthTexture))throw new Error("THREE.WebGLTextures: renderTarget.depthTexture must be an instance of THREE.DepthTexture.");const re=i.get(y.depthTexture);re.__renderTarget=y;const he=oe?y.depthTexture.image[0]:y.depthTexture.image;(!re.__webglTexture||he.width!==y.width||he.height!==y.height)&&(he.width=y.width,he.height=y.height,y.depthTexture.needsUpdate=!0),oe?ce(y.depthTexture,0):le(y.depthTexture,0);const me=re.__webglTexture,j=ot(y),te=oe?n.TEXTURE_CUBE_MAP_POSITIVE_X+V:n.TEXTURE_2D,_e=y.depthTexture.format===1027?n.DEPTH_STENCIL_ATTACHMENT:n.DEPTH_ATTACHMENT;if(y.depthTexture.format===1026)xe(y)?o.framebufferTexture2DMultisampleEXT(n.FRAMEBUFFER,_e,te,me,0,j):n.framebufferTexture2D(n.FRAMEBUFFER,_e,te,me,0);else if(y.depthTexture.format===1027)xe(y)?o.framebufferTexture2DMultisampleEXT(n.FRAMEBUFFER,_e,te,me,0,j):n.framebufferTexture2D(n.FRAMEBUFFER,_e,te,me,0);else throw new Error("THREE.WebGLTextures: Unknown depthTexture format.")}function je(R){const y=i.get(R),V=R.isWebGLCubeRenderTarget===!0;if(y.__boundDepthTexture!==R.depthTexture){const oe=R.depthTexture;if(y.__depthDisposeCallback&&y.__depthDisposeCallback(),oe){const re=()=>{delete y.__boundDepthTexture,delete y.__depthDisposeCallback,oe.removeEventListener("dispose",re)};oe.addEventListener("dispose",re),y.__depthDisposeCallback=re}y.__boundDepthTexture=oe}if(R.depthTexture&&!y.__autoAllocateDepthBuffer)if(V)for(let oe=0;oe<6;oe++)Ne(y.__webglFramebuffer[oe],R,oe);else R.texture.mipmaps.length>0?Ne(y.__webglFramebuffer[0],R,0):Ne(y.__webglFramebuffer,R,0);else if(V){y.__webglDepthbuffer=[];for(let oe=0;oe<6;oe++)if(t.bindFramebuffer(n.FRAMEBUFFER,y.__webglFramebuffer[oe]),y.__webglDepthbuffer[oe]===void 0)y.__webglDepthbuffer[oe]=n.createRenderbuffer(),Ve(y.__webglDepthbuffer[oe],R,!1);else{const re=R.stencilBuffer?n.DEPTH_STENCIL_ATTACHMENT:n.DEPTH_ATTACHMENT,he=y.__webglDepthbuffer[oe];n.bindRenderbuffer(n.RENDERBUFFER,he),n.framebufferRenderbuffer(n.FRAMEBUFFER,re,n.RENDERBUFFER,he)}}else if(R.texture.mipmaps.length>0?t.bindFramebuffer(n.FRAMEBUFFER,y.__webglFramebuffer[0]):t.bindFramebuffer(n.FRAMEBUFFER,y.__webglFramebuffer),y.__webglDepthbuffer===void 0)y.__webglDepthbuffer=n.createRenderbuffer(),Ve(y.__webglDepthbuffer,R,!1);else{const re=R.stencilBuffer?n.DEPTH_STENCIL_ATTACHMENT:n.DEPTH_ATTACHMENT,he=y.__webglDepthbuffer;n.bindRenderbuffer(n.RENDERBUFFER,he),n.framebufferRenderbuffer(n.FRAMEBUFFER,re,n.RENDERBUFFER,he)}t.bindFramebuffer(n.FRAMEBUFFER,null)}function Je(R,y,V){const oe=i.get(R);y!==void 0&&Me(oe.__webglFramebuffer,R,R.texture,n.COLOR_ATTACHMENT0,n.TEXTURE_2D,0),V!==void 0&&je(R)}function st(R){const y=R.texture,V=i.get(R),oe=i.get(y);R.addEventListener("dispose",L),N(R);const re=R.textures,he=R.isWebGLCubeRenderTarget===!0,me=re.length>1;if(me||(oe.__webglTexture===void 0&&(oe.__webglTexture=n.createTexture()),oe.__version=y.version,a.memory.textures++),he){V.__webglFramebuffer=[];for(let j=0;j<6;j++)if(y.mipmaps.length>0){V.__webglFramebuffer[j]=[];for(let te=0;te<y.mipmaps.length;te++)V.__webglFramebuffer[j][te]=n.createFramebuffer()}else V.__webglFramebuffer[j]=n.createFramebuffer()}else{if(y.mipmaps.length>0){V.__webglFramebuffer=[];for(let j=0;j<y.mipmaps.length;j++)V.__webglFramebuffer[j]=n.createFramebuffer()}else V.__webglFramebuffer=n.createFramebuffer();if(me)for(let j=0,te=re.length;j<te;j++){const _e=i.get(re[j]);_e.__webglTexture===void 0&&(_e.__webglTexture=n.createTexture(),a.memory.textures++)}if(R.samples>0&&xe(R)===!1){V.__webglMultisampledFramebuffer=n.createFramebuffer(),V.__webglColorRenderbuffer=[],t.bindFramebuffer(n.FRAMEBUFFER,V.__webglMultisampledFramebuffer);for(let j=0;j<re.length;j++){const te=re[j];V.__webglColorRenderbuffer[j]=n.createRenderbuffer(),n.bindRenderbuffer(n.RENDERBUFFER,V.__webglColorRenderbuffer[j]);const _e=s.convert(te.format,te.colorSpace),I=s.convert(te.type),ie=A(te.internalFormat,_e,I,te.normalized,te.colorSpace,R.isXRRenderTarget===!0),ee=ot(R);n.renderbufferStorageMultisample(n.RENDERBUFFER,ee,ie,R.width,R.height),n.framebufferRenderbuffer(n.FRAMEBUFFER,n.COLOR_ATTACHMENT0+j,n.RENDERBUFFER,V.__webglColorRenderbuffer[j])}n.bindRenderbuffer(n.RENDERBUFFER,null),R.depthBuffer&&(V.__webglDepthRenderbuffer=n.createRenderbuffer(),Ve(V.__webglDepthRenderbuffer,R,!0)),t.bindFramebuffer(n.FRAMEBUFFER,null)}}if(he){t.bindTexture(n.TEXTURE_CUBE_MAP,oe.__webglTexture),He(n.TEXTURE_CUBE_MAP,y);for(let j=0;j<6;j++)if(y.mipmaps.length>0)for(let te=0;te<y.mipmaps.length;te++)Me(V.__webglFramebuffer[j][te],R,y,n.COLOR_ATTACHMENT0,n.TEXTURE_CUBE_MAP_POSITIVE_X+j,te);else Me(V.__webglFramebuffer[j],R,y,n.COLOR_ATTACHMENT0,n.TEXTURE_CUBE_MAP_POSITIVE_X+j,0);M(y)?S(n.TEXTURE_CUBE_MAP):y.mipmaps.length>0&&n.texParameteri(n.TEXTURE_CUBE_MAP,n.TEXTURE_MAX_LEVEL,y.mipmaps.length-1),t.unbindTexture()}else if(me){for(let j=0,te=re.length;j<te;j++){const _e=re[j],I=i.get(_e);let ie=n.TEXTURE_2D;(R.isWebGL3DRenderTarget||R.isWebGLArrayRenderTarget)&&(ie=R.isWebGL3DRenderTarget?n.TEXTURE_3D:n.TEXTURE_2D_ARRAY),t.bindTexture(ie,I.__webglTexture),He(ie,_e),Me(V.__webglFramebuffer,R,_e,n.COLOR_ATTACHMENT0+j,ie,0),M(_e)&&S(ie)}t.unbindTexture()}else{let j=n.TEXTURE_2D;if((R.isWebGL3DRenderTarget||R.isWebGLArrayRenderTarget)&&(j=R.isWebGL3DRenderTarget?n.TEXTURE_3D:n.TEXTURE_2D_ARRAY),t.bindTexture(j,oe.__webglTexture),He(j,y),y.mipmaps.length>0)for(let te=0;te<y.mipmaps.length;te++)Me(V.__webglFramebuffer[te],R,y,n.COLOR_ATTACHMENT0,j,te);else Me(V.__webglFramebuffer,R,y,n.COLOR_ATTACHMENT0,j,0);M(y)?S(j):y.mipmaps.length>0&&n.texParameteri(j,n.TEXTURE_MAX_LEVEL,y.mipmaps.length-1),t.unbindTexture()}R.depthBuffer&&je(R)}function F(R){const y=R.textures;for(let V=0,oe=y.length;V<oe;V++){const re=y[V];if(M(re)&&re.mipmapsAutoUpdate===!0){const he=E(R),me=i.get(re).__webglTexture;t.bindTexture(he,me),S(he),t.unbindTexture()}}}const vt=[];function We(R){if(R.samples>0){if(xe(R)===!1){const y=R.textures,V=R.width,oe=R.height;let re=n.COLOR_BUFFER_BIT;const he=R.stencilBuffer?n.DEPTH_STENCIL_ATTACHMENT:n.DEPTH_ATTACHMENT,me=i.get(R),j=y.length>1;if(j)for(let _e=0;_e<y.length;_e++)t.bindFramebuffer(n.FRAMEBUFFER,me.__webglMultisampledFramebuffer),n.framebufferRenderbuffer(n.FRAMEBUFFER,n.COLOR_ATTACHMENT0+_e,n.RENDERBUFFER,null),t.bindFramebuffer(n.FRAMEBUFFER,me.__webglFramebuffer),n.framebufferTexture2D(n.DRAW_FRAMEBUFFER,n.COLOR_ATTACHMENT0+_e,n.TEXTURE_2D,null,0);t.bindFramebuffer(n.READ_FRAMEBUFFER,me.__webglMultisampledFramebuffer),R.texture.mipmaps.length>0?t.bindFramebuffer(n.DRAW_FRAMEBUFFER,me.__webglFramebuffer[0]):t.bindFramebuffer(n.DRAW_FRAMEBUFFER,me.__webglFramebuffer);for(let _e=0;_e<y.length;_e++){if(R.resolveDepthBuffer&&(R.depthBuffer&&(re|=n.DEPTH_BUFFER_BIT),R.stencilBuffer&&R.resolveStencilBuffer&&(re|=n.STENCIL_BUFFER_BIT)),j){n.framebufferRenderbuffer(n.READ_FRAMEBUFFER,n.COLOR_ATTACHMENT0,n.RENDERBUFFER,me.__webglColorRenderbuffer[_e]);const I=i.get(y[_e]).__webglTexture;n.framebufferTexture2D(n.DRAW_FRAMEBUFFER,n.COLOR_ATTACHMENT0,n.TEXTURE_2D,I,0)}n.blitFramebuffer(0,0,V,oe,0,0,V,oe,re,n.NEAREST),u===!0&&(vt.length=0,vt.push(n.COLOR_ATTACHMENT0+_e),R.depthBuffer&&R.storeMultisampledDepthBuffer===!1&&vt.push(he),n.invalidateFramebuffer(n.READ_FRAMEBUFFER,vt))}if(t.bindFramebuffer(n.READ_FRAMEBUFFER,null),t.bindFramebuffer(n.DRAW_FRAMEBUFFER,null),j)for(let _e=0;_e<y.length;_e++){t.bindFramebuffer(n.FRAMEBUFFER,me.__webglMultisampledFramebuffer),n.framebufferRenderbuffer(n.FRAMEBUFFER,n.COLOR_ATTACHMENT0+_e,n.RENDERBUFFER,me.__webglColorRenderbuffer[_e]);const I=i.get(y[_e]).__webglTexture;t.bindFramebuffer(n.FRAMEBUFFER,me.__webglFramebuffer),n.framebufferTexture2D(n.DRAW_FRAMEBUFFER,n.COLOR_ATTACHMENT0+_e,n.TEXTURE_2D,I,0)}t.bindFramebuffer(n.DRAW_FRAMEBUFFER,me.__webglMultisampledFramebuffer)}else if(R.depthBuffer&&R.storeMultisampledDepthBuffer===!1&&u){const y=R.stencilBuffer?n.DEPTH_STENCIL_ATTACHMENT:n.DEPTH_ATTACHMENT;n.invalidateFramebuffer(n.DRAW_FRAMEBUFFER,[y])}}}function ot(R){return Math.min(r.maxSamples,R.samples)}function xe(R){const y=i.get(R);return R.samples>0&&e.has("WEBGL_multisampled_render_to_texture")===!0&&y.__useRenderToTexture!==!1}function _t(R){const y=a.render.frame;c.get(R)!==y&&(c.set(R,y),R.update())}function De(R,y){const V=R.colorSpace,oe=R.format,re=R.type;return R.isCompressedTexture===!0||R.isVideoTexture===!0||V!==ns&&V!==kn&&(ut.getTransfer(V)===xt?(oe!==1023||re!==1009)&&qe("WebGLTextures: sRGB encoded textures have to use RGBAFormat and UnsignedByteType."):pt("WebGLTextures: Unsupported texture color space:",V)),y}function ke(R){return typeof HTMLImageElement<"u"&&R instanceof HTMLImageElement?(l.width=R.naturalWidth||R.width,l.height=R.naturalHeight||R.height):typeof VideoFrame<"u"&&R instanceof VideoFrame?(l.width=R.displayWidth,l.height=R.displayHeight):(l.width=R.width,l.height=R.height),l}this.allocateTextureUnit=ae,this.resetTextureUnits=X,this.getTextureUnits=q,this.setTextureUnits=fe,this.setTexture2D=le,this.setTexture2DArray=we,this.setTexture3D=ye,this.setTextureCube=ce,this.rebindTextures=Je,this.setupRenderTarget=st,this.updateRenderTargetMipmap=F,this.updateMultisampleRenderTarget=We,this.setupDepthRenderbuffer=je,this.setupFrameBufferTexture=Me,this.useMultisampledRTT=xe,this.dispose=H}function S0(n,e){function t(i,r=kn){let s;const a=ut.getTransfer(r);if(i===1009)return n.UNSIGNED_BYTE;if(i===1017)return n.UNSIGNED_SHORT_4_4_4_4;if(i===1018)return n.UNSIGNED_SHORT_5_5_5_1;if(i===35902)return n.UNSIGNED_INT_5_9_9_9_REV;if(i===35899)return n.UNSIGNED_INT_10F_11F_11F_REV;if(i===1010)return n.BYTE;if(i===1011)return n.SHORT;if(i===1012)return n.UNSIGNED_SHORT;if(i===1013)return n.INT;if(i===1014)return n.UNSIGNED_INT;if(i===1015)return n.FLOAT;if(i===1016)return n.HALF_FLOAT;if(i===1021)return n.ALPHA;if(i===1022)return n.RGB;if(i===1023)return n.RGBA;if(i===1026)return n.DEPTH_COMPONENT;if(i===1027)return n.DEPTH_STENCIL;if(i===1028)return n.RED;if(i===1029)return n.RED_INTEGER;if(i===1030)return n.RG;if(i===1031)return n.RG_INTEGER;if(i===1033)return n.RGBA_INTEGER;if(i===33776||i===33777||i===33778||i===33779)if(a===xt)if(s=e.get("WEBGL_compressed_texture_s3tc_srgb"),s!==null){if(i===33776)return s.COMPRESSED_SRGB_S3TC_DXT1_EXT;if(i===33777)return s.COMPRESSED_SRGB_ALPHA_S3TC_DXT1_EXT;if(i===33778)return s.COMPRESSED_SRGB_ALPHA_S3TC_DXT3_EXT;if(i===33779)return s.COMPRESSED_SRGB_ALPHA_S3TC_DXT5_EXT}else return null;else if(s=e.get("WEBGL_compressed_texture_s3tc"),s!==null){if(i===33776)return s.COMPRESSED_RGB_S3TC_DXT1_EXT;if(i===33777)return s.COMPRESSED_RGBA_S3TC_DXT1_EXT;if(i===33778)return s.COMPRESSED_RGBA_S3TC_DXT3_EXT;if(i===33779)return s.COMPRESSED_RGBA_S3TC_DXT5_EXT}else return null;if(i===35840||i===35841||i===35842||i===35843)if(s=e.get("WEBGL_compressed_texture_pvrtc"),s!==null){if(i===35840)return s.COMPRESSED_RGB_PVRTC_4BPPV1_IMG;if(i===35841)return s.COMPRESSED_RGB_PVRTC_2BPPV1_IMG;if(i===35842)return s.COMPRESSED_RGBA_PVRTC_4BPPV1_IMG;if(i===35843)return s.COMPRESSED_RGBA_PVRTC_2BPPV1_IMG}else return null;if(i===36196||i===37492||i===37496||i===37488||i===37489||i===37490||i===37491)if(s=e.get("WEBGL_compressed_texture_etc"),s!==null){if(i===36196||i===37492)return a===xt?s.COMPRESSED_SRGB8_ETC2:s.COMPRESSED_RGB8_ETC2;if(i===37496)return a===xt?s.COMPRESSED_SRGB8_ALPHA8_ETC2_EAC:s.COMPRESSED_RGBA8_ETC2_EAC;if(i===37488)return s.COMPRESSED_R11_EAC;if(i===37489)return s.COMPRESSED_SIGNED_R11_EAC;if(i===37490)return s.COMPRESSED_RG11_EAC;if(i===37491)return s.COMPRESSED_SIGNED_RG11_EAC}else return null;if(i===37808||i===37809||i===37810||i===37811||i===37812||i===37813||i===37814||i===37815||i===37816||i===37817||i===37818||i===37819||i===37820||i===37821)if(s=e.get("WEBGL_compressed_texture_astc"),s!==null){if(i===37808)return a===xt?s.COMPRESSED_SRGB8_ALPHA8_ASTC_4x4_KHR:s.COMPRESSED_RGBA_ASTC_4x4_KHR;if(i===37809)return a===xt?s.COMPRESSED_SRGB8_ALPHA8_ASTC_5x4_KHR:s.COMPRESSED_RGBA_ASTC_5x4_KHR;if(i===37810)return a===xt?s.COMPRESSED_SRGB8_ALPHA8_ASTC_5x5_KHR:s.COMPRESSED_RGBA_ASTC_5x5_KHR;if(i===37811)return a===xt?s.COMPRESSED_SRGB8_ALPHA8_ASTC_6x5_KHR:s.COMPRESSED_RGBA_ASTC_6x5_KHR;if(i===37812)return a===xt?s.COMPRESSED_SRGB8_ALPHA8_ASTC_6x6_KHR:s.COMPRESSED_RGBA_ASTC_6x6_KHR;if(i===37813)return a===xt?s.COMPRESSED_SRGB8_ALPHA8_ASTC_8x5_KHR:s.COMPRESSED_RGBA_ASTC_8x5_KHR;if(i===37814)return a===xt?s.COMPRESSED_SRGB8_ALPHA8_ASTC_8x6_KHR:s.COMPRESSED_RGBA_ASTC_8x6_KHR;if(i===37815)return a===xt?s.COMPRESSED_SRGB8_ALPHA8_ASTC_8x8_KHR:s.COMPRESSED_RGBA_ASTC_8x8_KHR;if(i===37816)return a===xt?s.COMPRESSED_SRGB8_ALPHA8_ASTC_10x5_KHR:s.COMPRESSED_RGBA_ASTC_10x5_KHR;if(i===37817)return a===xt?s.COMPRESSED_SRGB8_ALPHA8_ASTC_10x6_KHR:s.COMPRESSED_RGBA_ASTC_10x6_KHR;if(i===37818)return a===xt?s.COMPRESSED_SRGB8_ALPHA8_ASTC_10x8_KHR:s.COMPRESSED_RGBA_ASTC_10x8_KHR;if(i===37819)return a===xt?s.COMPRESSED_SRGB8_ALPHA8_ASTC_10x10_KHR:s.COMPRESSED_RGBA_ASTC_10x10_KHR;if(i===37820)return a===xt?s.COMPRESSED_SRGB8_ALPHA8_ASTC_12x10_KHR:s.COMPRESSED_RGBA_ASTC_12x10_KHR;if(i===37821)return a===xt?s.COMPRESSED_SRGB8_ALPHA8_ASTC_12x12_KHR:s.COMPRESSED_RGBA_ASTC_12x12_KHR}else return null;if(i===36492||i===36494||i===36495)if(s=e.get("EXT_texture_compression_bptc"),s!==null){if(i===36492)return a===xt?s.COMPRESSED_SRGB_ALPHA_BPTC_UNORM_EXT:s.COMPRESSED_RGBA_BPTC_UNORM_EXT;if(i===36494)return s.COMPRESSED_RGB_BPTC_SIGNED_FLOAT_EXT;if(i===36495)return s.COMPRESSED_RGB_BPTC_UNSIGNED_FLOAT_EXT}else return null;if(i===36283||i===36284||i===36285||i===36286)if(s=e.get("EXT_texture_compression_rgtc"),s!==null){if(i===36283)return s.COMPRESSED_RED_RGTC1_EXT;if(i===36284)return s.COMPRESSED_SIGNED_RED_RGTC1_EXT;if(i===36285)return s.COMPRESSED_RED_GREEN_RGTC2_EXT;if(i===36286)return s.COMPRESSED_SIGNED_RED_GREEN_RGTC2_EXT}else return null;return i===1020?n.UNSIGNED_INT_24_8:n[i]!==void 0?n[i]:null}return{convert:t}}const M0=`
void main() {

	gl_Position = vec4( position, 1.0 );

}`,y0=`
uniform sampler2DArray depthColor;
uniform float depthWidth;
uniform float depthHeight;

void main() {

	vec2 coord = vec2( gl_FragCoord.x / depthWidth, gl_FragCoord.y / depthHeight );

	if ( coord.x >= 1.0 ) {

		gl_FragDepth = texture( depthColor, vec3( coord.x - 1.0, coord.y, 1 ) ).r;

	} else {

		gl_FragDepth = texture( depthColor, vec3( coord.x, coord.y, 0 ) ).r;

	}

}`;class T0{constructor(){this.texture=null,this.mesh=null,this.depthNear=0,this.depthFar=0}init(e,t){if(this.texture===null){const i=new pl(e.texture);(e.depthNear!==t.depthNear||e.depthFar!==t.depthFar)&&(this.depthNear=e.depthNear,this.depthFar=e.depthFar),this.texture=i}}getMesh(e){if(this.texture!==null&&this.mesh===null){const t=e.cameras[0].viewport,i=new It({vertexShader:M0,fragmentShader:y0,uniforms:{depthColor:{value:this.texture},depthWidth:{value:t.z},depthHeight:{value:t.w}}});this.mesh=new ft(new Wt(20,20),i)}return this.mesh}reset(){this.texture=null,this.mesh=null}getDepthTexture(){return this.texture}}class E0 extends ri{constructor(e,t){super();const i=this;let r=null,s=1,a=null,o="local-floor",u=1,l=null,c=null,h=null,f=null,d=null,p=null;const _=typeof XRWebGLBinding<"u",m=new T0,g={},x=t.getContextAttributes();let M=null,S=null;const E=[],A=[],v=new ue;let b=null,N=null;const w=new an;w.viewport=new At;const C=new an;C.viewport=new At;const L=[w,C],k=new Nu;let U=null,H=null;this.cameraAutoUpdate=!0,this.enabled=!1,this.isPresenting=!1,this.getController=function(J){let le=E[J];return le===void 0&&(le=new Ts,E[J]=le),le.getTargetRaySpace()},this.getControllerGrip=function(J){let le=E[J];return le===void 0&&(le=new Ts,E[J]=le),le.getGripSpace()},this.getHand=function(J){let le=E[J];return le===void 0&&(le=new Ts,E[J]=le),le.getHandSpace()};function Q(J){const le=A.indexOf(J.inputSource);if(le===-1)return;const we=E[le];we!==void 0&&(we.update(J.inputSource,J.frame,l||a),we.dispatchEvent({type:J.type,data:J.inputSource}))}function P(){r.removeEventListener("select",Q),r.removeEventListener("selectstart",Q),r.removeEventListener("selectend",Q),r.removeEventListener("squeeze",Q),r.removeEventListener("squeezestart",Q),r.removeEventListener("squeezeend",Q),r.removeEventListener("end",P),r.removeEventListener("inputsourceschange",Y);for(let J=0;J<E.length;J++){const le=A[J];le!==null&&(A[J]=null,E[J].disconnect(le))}U=null,H=null,m.reset();for(const J in g)delete g[J];if(e.setRenderTarget(M),d=null,f=null,h=null,r=null,S=null,ae.stop(),i.isPresenting=!1,e.setPixelRatio(b),e.setSize(v.width,v.height,!1),N!==null){const J=N.camera;J.fov=N.fov,J.zoom=N.zoom,J.updateProjectionMatrix(),N=null}i.dispatchEvent({type:"sessionend"})}this.setFramebufferScaleFactor=function(J){s=J,i.isPresenting===!0&&qe("WebXRManager: Cannot change framebuffer scale while presenting.")},this.setReferenceSpaceType=function(J){o=J,i.isPresenting===!0&&qe("WebXRManager: Cannot change reference space type while presenting.")},this.getReferenceSpace=function(){return l||a},this.setReferenceSpace=function(J){l=J},this.getBaseLayer=function(){return f!==null?f:d},this.getBinding=function(){return h===null&&_&&(h=new XRWebGLBinding(r,t)),h},this.getFrame=function(){return p},this.getSession=function(){return r},this.setSession=async function(J){if(r=J,r!==null){if(M=e.getRenderTarget(),r.addEventListener("select",Q),r.addEventListener("selectstart",Q),r.addEventListener("selectend",Q),r.addEventListener("squeeze",Q),r.addEventListener("squeezestart",Q),r.addEventListener("squeezeend",Q),r.addEventListener("end",P),r.addEventListener("inputsourceschange",Y),x.xrCompatible!==!0&&await t.makeXRCompatible(),b=e.getPixelRatio(),e.getSize(v),_&&"createProjectionLayer"in XRWebGLBinding.prototype){let we=null,ye=null,ce=null;x.depth&&(ce=x.stencil?t.DEPTH24_STENCIL8:t.DEPTH_COMPONENT24,we=x.stencil?1027:1026,ye=x.stencil?1020:1014);const Ie={colorFormat:t.RGBA8,depthFormat:ce,scaleFactor:s};h=this.getBinding(),f=h.createProjectionLayer(Ie),r.updateRenderState({layers:[f]}),e.setPixelRatio(1),e.setSize(f.textureWidth,f.textureHeight,!1),S=new Vt(f.textureWidth,f.textureHeight,{format:1023,type:1009,depthTexture:new ei(f.textureWidth,f.textureHeight,ye,void 0,void 0,void 0,void 0,void 0,void 0,we),stencilBuffer:x.stencil,colorSpace:e.outputColorSpace,samples:x.antialias?4:0,resolveDepthBuffer:f.ignoreDepthValues===!1,resolveStencilBuffer:f.ignoreDepthValues===!1,storeMultisampledDepthBuffer:f.ignoreDepthValues===!1,storeMultisampledStencilBuffer:f.ignoreDepthValues===!1})}else{const we={antialias:x.antialias,alpha:!0,depth:x.depth,stencil:x.stencil,framebufferScaleFactor:s};d=new XRWebGLLayer(r,t,we),r.updateRenderState({baseLayer:d}),e.setPixelRatio(1),e.setSize(d.framebufferWidth,d.framebufferHeight,!1),S=new Vt(d.framebufferWidth,d.framebufferHeight,{format:1023,type:1009,colorSpace:e.outputColorSpace,stencilBuffer:x.stencil,resolveDepthBuffer:d.ignoreDepthValues===!1,resolveStencilBuffer:d.ignoreDepthValues===!1,storeMultisampledDepthBuffer:d.ignoreDepthValues===!1,storeMultisampledStencilBuffer:d.ignoreDepthValues===!1})}S.isXRRenderTarget=!0,this.setFoveation(u),l=null,a=await r.requestReferenceSpace(o),ae.setContext(r),ae.start(),i.isPresenting=!0,i.dispatchEvent({type:"sessionstart"})}},this.getEnvironmentBlendMode=function(){if(r!==null)return r.environmentBlendMode},this.getDepthTexture=function(){return m.getDepthTexture()};function Y(J){for(let le=0;le<J.removed.length;le++){const we=J.removed[le],ye=A.indexOf(we);ye>=0&&(A[ye]=null,E[ye].disconnect(we))}for(let le=0;le<J.added.length;le++){const we=J.added[le];let ye=A.indexOf(we);if(ye===-1){for(let Ie=0;Ie<E.length;Ie++)if(Ie>=A.length){A.push(we),ye=Ie;break}else if(A[Ie]===null){A[Ie]=we,ye=Ie;break}if(ye===-1)break}const ce=E[ye];ce&&ce.connect(we)}}function B(J,le){le===null?J.matrixWorld.copy(J.matrix):J.matrixWorld.multiplyMatrices(le.matrixWorld,J.matrix),J.matrixWorldInverse.copy(J.matrixWorld).invert()}this.updateCamera=function(J){if(r===null)return;let le=J.near,we=J.far;m.texture!==null&&(m.depthNear>0&&(le=m.depthNear),m.depthFar>0&&(we=m.depthFar)),k.near=C.near=w.near=le,k.far=C.far=w.far=we,(U!==k.near||H!==k.far)&&(r.updateRenderState({depthNear:k.near,depthFar:k.far}),U=k.near,H=k.far),k.layers.mask=J.layers.mask|6,w.layers.mask=k.layers.mask&-5,C.layers.mask=k.layers.mask&-3;const ye=J.parent,ce=k.cameras;B(k,ye);for(let Ie=0;Ie<ce.length;Ie++)B(ce[Ie],ye);k.projectionMatrix.copy(w.projectionMatrix),k.projectionMatrixInverse.copy(w.projectionMatrixInverse),N===null&&J.isPerspectiveCamera&&(N={camera:J,fov:J.fov,zoom:J.zoom}),X(J,k,ye)};function X(J,le,we){we===null?J.matrix.copy(le.matrixWorld):(J.matrix.copy(we.matrixWorld),J.matrix.invert(),J.matrix.multiply(le.matrixWorld)),J.matrix.decompose(J.position,J.quaternion,J.scale),J.updateMatrixWorld(!0),J.projectionMatrix.copy(le.projectionMatrix),J.projectionMatrixInverse.copy(le.projectionMatrixInverse),J.isPerspectiveCamera&&(J.fov=lr*2*Math.atan(1/J.projectionMatrix.elements[5]),J.zoom=1)}this.getCamera=function(){return k},this.getFoveation=function(){if(!(f===null&&d===null))return u},this.setFoveation=function(J){u=J,f!==null&&(f.fixedFoveation=J),d!==null&&d.fixedFoveation!==void 0&&(d.fixedFoveation=J)},this.hasDepthSensing=function(){return m.texture!==null},this.getDepthSensingMesh=function(){return m.getMesh(k)},this.getCameraTexture=function(J){return g[J]};let q=null;function fe(J,le){if(c=le.getViewerPose(l||a),p=le,c!==null){const we=c.views;d!==null&&(e.setRenderTargetFramebuffer(S,d.framebuffer),e.setRenderTarget(S));let ye=!1;we.length!==k.cameras.length&&(k.cameras.length=0,ye=!0);for(let Be=0;Be<we.length;Be++){const He=we[Be];let Qe=null;if(d!==null)Qe=d.getViewport(He);else{const de=h.getViewSubImage(f,He);Qe=de.viewport,Be===0&&(e.setRenderTargetTextures(S,de.colorTexture,de.depthStencilTexture),e.setRenderTarget(S))}let se=L[Be];se===void 0&&(se=new an,se.layers.enable(Be),se.viewport=new At,L[Be]=se),se.matrix.fromArray(He.transform.matrix),se.matrix.decompose(se.position,se.quaternion,se.scale),se.projectionMatrix.fromArray(He.projectionMatrix),se.projectionMatrixInverse.copy(se.projectionMatrix).invert(),se.viewport.set(Qe.x,Qe.y,Qe.width,Qe.height),Be===0&&(k.matrix.copy(se.matrix),k.matrix.decompose(k.position,k.quaternion,k.scale)),ye===!0&&k.cameras.push(se)}const ce=r.enabledFeatures;if(ce&&ce.includes("depth-sensing")&&r.depthUsage=="gpu-optimized"&&_){h=i.getBinding();const Be=h.getDepthInformation(we[0]);Be&&Be.isValid&&Be.texture&&m.init(Be,r.renderState)}if(ce&&ce.includes("camera-access")&&_){e.state.unbindTexture(),h=i.getBinding();for(let Be=0;Be<we.length;Be++){const He=we[Be].camera;if(He){let Qe=g[He];Qe||(Qe=new pl,g[He]=Qe);const se=h.getCameraImage(He);Qe.sourceTexture=se}}}}for(let we=0;we<E.length;we++){const ye=A[we],ce=E[we];ye!==null&&ce!==void 0&&ce.update(ye,le,l||a)}q&&q(J,le),le.detectedPlanes&&i.dispatchEvent({type:"planesdetected",data:le}),p=null}const ae=new Dl;ae.setAnimationLoop(fe),this.setAnimationLoop=function(J){q=J},this.dispose=function(){}}}const b0=new mt,kl=new Ke;kl.set(-1,0,0,0,1,0,0,0,1);function A0(n,e){function t(m,g){m.matrixAutoUpdate===!0&&m.updateMatrix(),g.value.copy(m.matrix)}function i(m,g){g.color.getRGB(m.fogColor.value,El(n)),g.isFog?(m.fogNear.value=g.near,m.fogFar.value=g.far):g.isFogExp2&&(m.fogDensity.value=g.density)}function r(m,g,x,M,S){g.isNodeMaterial?g.uniformsNeedUpdate=!1:g.isMeshBasicMaterial?s(m,g):g.isMeshLambertMaterial?(s(m,g),g.envMap&&(m.envMapIntensity.value=g.envMapIntensity)):g.isMeshToonMaterial?(s(m,g),h(m,g)):g.isMeshPhongMaterial?(s(m,g),c(m,g),g.envMap&&(m.envMapIntensity.value=g.envMapIntensity)):g.isMeshStandardMaterial?(s(m,g),f(m,g),g.isMeshPhysicalMaterial&&d(m,g,S)):g.isMeshMatcapMaterial?(s(m,g),p(m,g)):g.isMeshDepthMaterial?s(m,g):g.isMeshDistanceMaterial?(s(m,g),_(m,g)):g.isMeshNormalMaterial?s(m,g):g.isLineBasicMaterial?(a(m,g),g.isLineDashedMaterial&&o(m,g)):g.isPointsMaterial?u(m,g,x,M):g.isSpriteMaterial?l(m,g):g.isShadowMaterial?(m.color.value.copy(g.color),m.opacity.value=g.opacity):g.isShaderMaterial&&(g.uniformsNeedUpdate=!1)}function s(m,g){m.opacity.value=g.opacity,g.color&&m.diffuse.value.copy(g.color),g.emissive&&m.emissive.value.copy(g.emissive).multiplyScalar(g.emissiveIntensity),g.map&&(m.map.value=g.map,t(g.map,m.mapTransform)),g.alphaMap&&(m.alphaMap.value=g.alphaMap,t(g.alphaMap,m.alphaMapTransform)),g.bumpMap&&(m.bumpMap.value=g.bumpMap,t(g.bumpMap,m.bumpMapTransform),m.bumpScale.value=g.bumpScale,g.side===1&&(m.bumpScale.value*=-1)),g.normalMap&&(m.normalMap.value=g.normalMap,t(g.normalMap,m.normalMapTransform),m.normalScale.value.copy(g.normalScale),g.side===1&&m.normalScale.value.negate()),g.displacementMap&&(m.displacementMap.value=g.displacementMap,t(g.displacementMap,m.displacementMapTransform),m.displacementScale.value=g.displacementScale,m.displacementBias.value=g.displacementBias),g.emissiveMap&&(m.emissiveMap.value=g.emissiveMap,t(g.emissiveMap,m.emissiveMapTransform)),g.specularMap&&(m.specularMap.value=g.specularMap,t(g.specularMap,m.specularMapTransform)),g.alphaTest>0&&(m.alphaTest.value=g.alphaTest);const x=e.get(g),M=x.envMap,S=x.envMapRotation;M&&(m.envMap.value=M,m.envMapRotation.value.setFromMatrix4(b0.makeRotationFromEuler(S)).transpose(),M.isCubeTexture&&M.isRenderTargetTexture===!1&&m.envMapRotation.value.premultiply(kl),m.reflectivity.value=g.reflectivity,m.ior.value=g.ior,m.refractionRatio.value=g.refractionRatio),g.lightMap&&(m.lightMap.value=g.lightMap,m.lightMapIntensity.value=g.lightMapIntensity,t(g.lightMap,m.lightMapTransform)),g.aoMap&&(m.aoMap.value=g.aoMap,m.aoMapIntensity.value=g.aoMapIntensity,t(g.aoMap,m.aoMapTransform))}function a(m,g){m.diffuse.value.copy(g.color),m.opacity.value=g.opacity,g.map&&(m.map.value=g.map,t(g.map,m.mapTransform))}function o(m,g){m.dashSize.value=g.dashSize,m.totalSize.value=g.dashSize+g.gapSize,m.scale.value=g.scale}function u(m,g,x,M){m.diffuse.value.copy(g.color),m.opacity.value=g.opacity,m.size.value=g.size*x,m.scale.value=M*.5,g.map&&(m.map.value=g.map,t(g.map,m.uvTransform)),g.alphaMap&&(m.alphaMap.value=g.alphaMap,t(g.alphaMap,m.alphaMapTransform)),g.alphaTest>0&&(m.alphaTest.value=g.alphaTest)}function l(m,g){m.diffuse.value.copy(g.color),m.opacity.value=g.opacity,m.rotation.value=g.rotation,g.map&&(m.map.value=g.map,t(g.map,m.mapTransform)),g.alphaMap&&(m.alphaMap.value=g.alphaMap,t(g.alphaMap,m.alphaMapTransform)),g.alphaTest>0&&(m.alphaTest.value=g.alphaTest)}function c(m,g){m.specular.value.copy(g.specular),m.shininess.value=Math.max(g.shininess,1e-4)}function h(m,g){g.gradientMap&&(m.gradientMap.value=g.gradientMap)}function f(m,g){m.metalness.value=g.metalness,g.metalnessMap&&(m.metalnessMap.value=g.metalnessMap,t(g.metalnessMap,m.metalnessMapTransform)),m.roughness.value=g.roughness,g.roughnessMap&&(m.roughnessMap.value=g.roughnessMap,t(g.roughnessMap,m.roughnessMapTransform)),g.envMap&&(m.envMapIntensity.value=g.envMapIntensity)}function d(m,g,x){m.ior.value=g.ior,g.diffuseRoughness>0&&(m.diffuseRoughness.value=g.diffuseRoughness,g.diffuseRoughnessMap&&(m.diffuseRoughnessMap.value=g.diffuseRoughnessMap,t(g.diffuseRoughnessMap,m.diffuseRoughnessMapTransform))),g.sheen>0&&(m.sheenColor.value.copy(g.sheenColor).multiplyScalar(g.sheen),m.sheenRoughness.value=g.sheenRoughness,g.sheenColorMap&&(m.sheenColorMap.value=g.sheenColorMap,t(g.sheenColorMap,m.sheenColorMapTransform)),g.sheenRoughnessMap&&(m.sheenRoughnessMap.value=g.sheenRoughnessMap,t(g.sheenRoughnessMap,m.sheenRoughnessMapTransform))),g.clearcoat>0&&(m.clearcoat.value=g.clearcoat,m.clearcoatRoughness.value=g.clearcoatRoughness,g.clearcoatMap&&(m.clearcoatMap.value=g.clearcoatMap,t(g.clearcoatMap,m.clearcoatMapTransform)),g.clearcoatRoughnessMap&&(m.clearcoatRoughnessMap.value=g.clearcoatRoughnessMap,t(g.clearcoatRoughnessMap,m.clearcoatRoughnessMapTransform)),g.clearcoatNormalMap&&(m.clearcoatNormalMap.value=g.clearcoatNormalMap,t(g.clearcoatNormalMap,m.clearcoatNormalMapTransform),m.clearcoatNormalScale.value.copy(g.clearcoatNormalScale),g.side===1&&m.clearcoatNormalScale.value.negate())),g.dispersion>0&&(m.dispersion.value=g.dispersion),g.retroreflectivity>0&&(m.retroreflectivity.value=g.retroreflectivity),g.iridescence>0&&(m.iridescence.value=g.iridescence,m.iridescenceIOR.value=g.iridescenceIOR,m.iridescenceThicknessMinimum.value=g.iridescenceThicknessMinimum,m.iridescenceThicknessMaximum.value=g.iridescenceThicknessMaximum,g.iridescenceMap&&(m.iridescenceMap.value=g.iridescenceMap,t(g.iridescenceMap,m.iridescenceMapTransform)),g.iridescenceThicknessMap&&(m.iridescenceThicknessMap.value=g.iridescenceThicknessMap,t(g.iridescenceThicknessMap,m.iridescenceThicknessMapTransform))),g.transmission>0&&(m.transmission.value=g.transmission,m.transmissionSamplerMap.value=x.texture,m.transmissionSamplerSize.value.set(x.width,x.height),g.transmissionMap&&(m.transmissionMap.value=g.transmissionMap,t(g.transmissionMap,m.transmissionMapTransform)),m.thickness.value=g.thickness,g.thicknessMap&&(m.thicknessMap.value=g.thicknessMap,t(g.thicknessMap,m.thicknessMapTransform)),m.attenuationDistance.value=g.attenuationDistance,m.attenuationColor.value.copy(g.attenuationColor)),g.anisotropy>0&&(m.anisotropyVector.value.set(g.anisotropy*Math.cos(g.anisotropyRotation),g.anisotropy*Math.sin(g.anisotropyRotation)),g.anisotropyMap&&(m.anisotropyMap.value=g.anisotropyMap,t(g.anisotropyMap,m.anisotropyMapTransform))),m.specularIntensity.value=g.specularIntensity,m.specularColor.value.copy(g.specularColor),g.specularColorMap&&(m.specularColorMap.value=g.specularColorMap,t(g.specularColorMap,m.specularColorMapTransform)),g.specularIntensityMap&&(m.specularIntensityMap.value=g.specularIntensityMap,t(g.specularIntensityMap,m.specularIntensityMapTransform))}function p(m,g){g.matcap&&(m.matcap.value=g.matcap)}function _(m,g){const x=e.get(g).light;m.referencePosition.value.setFromMatrixPosition(x.matrixWorld),m.nearDistance.value=x.shadow.camera.near,m.farDistance.value=x.shadow.camera.far}return{refreshFogUniforms:i,refreshMaterialUniforms:r}}function w0(n,e,t,i){let r={},s={};function a(x,M){const S=M.program;i.uniformBlockBinding(x,S,r[x.id])}function o(x,M){let S=r[x.id];S===void 0&&(p(x),S=u(x),r[x.id]=S,x.addEventListener("dispose",m));const E=M.program;i.updateUBOMapping(x,E);const A=e.render.frame;s[x.id]!==A&&(l(x),s[x.id]=A)}function u(x){const M=n.createBuffer(),S=x.__size,E=x.usage;return n.bindBuffer(n.UNIFORM_BUFFER,M),n.bufferData(n.UNIFORM_BUFFER,S,E),n.bindBuffer(n.UNIFORM_BUFFER,null),M}function l(x){const M=r[x.id],S=x.uniforms,E=x.__cache;n.bindBuffer(n.UNIFORM_BUFFER,M);for(let A=0,v=S.length;A<v;A++){const b=S[A];if(Array.isArray(b))for(let N=0,w=b.length;N<w;N++)c(b[N],A,N,E);else c(b,A,0,E)}n.bindBuffer(n.UNIFORM_BUFFER,null)}function c(x,M,S,E){if(f(x,M,S,E)===!0){const A=x.__offset,v=x.value;if(Array.isArray(v)){let b=0;for(let N=0;N<v.length;N++){const w=v[N],C=_(w,!0);h(w,x.__data,b),b+=C.storage/Float32Array.BYTES_PER_ELEMENT}}else h(v,x.__data,0);n.bufferSubData(n.UNIFORM_BUFFER,A,x.__data)}}function h(x,M,S){typeof x=="number"||typeof x=="boolean"?M[S]=x:x.isMatrix3?(M[S]=x.elements[0],M[S+1]=x.elements[1],M[S+2]=x.elements[2],M[S+3]=0,M[S+4]=x.elements[3],M[S+5]=x.elements[4],M[S+6]=x.elements[5],M[S+7]=0,M[S+8]=x.elements[6],M[S+9]=x.elements[7],M[S+10]=x.elements[8],M[S+11]=0):ArrayBuffer.isView(x)?M.set(x.subarray(0,M.length-S),S):x.toArray(M,S)}function f(x,M,S,E){const A=x.value,v=M+"_"+S;if(Array.isArray(A)){E[v]===void 0&&(E[v]=[]);const b=E[v];let N=!1;for(let w=0;w<A.length;w++)d(A[w],b,w)===!0&&(N=!0);return N}return d(A,E,v)}function d(x,M,S){if(M[S]===void 0)return typeof x=="number"||typeof x=="boolean"?M[S]=x:ArrayBuffer.isView(x)?M[S]=x.slice():M[S]=x.clone(),!0;{const E=M[S];if(typeof x=="number"||typeof x=="boolean"){if(E!==x)return M[S]=x,!0}else{if(ArrayBuffer.isView(x))return!0;if(E.equals(x)===!1)return E.copy(x),!0}}return!1}function p(x){const M=x.uniforms;let S=0;const E=16;for(let v=0,b=M.length;v<b;v++){const N=Array.isArray(M[v])?M[v]:[M[v]];for(let w=0,C=N.length;w<C;w++){const L=N[w],k=Array.isArray(L.value)?L.value:[L.value],U=Array.isArray(M[v])||Array.isArray(L.value);let H=S;for(let P=0,Y=k.length;P<Y;P++){const B=k[P],X=_(B,U),q=S%E,fe=q%X.boundary,ae=q+fe;S+=fe,ae!==0&&E-ae<X.storage&&(S+=E-ae),P===0&&(H=S),S+=X.storage}const Q=L.type==="int"?Int32Array:L.type==="uint"?Uint32Array:Float32Array;L.__data=new Q((S-H)/Float32Array.BYTES_PER_ELEMENT),L.__offset=H}}const A=S%E;return A>0&&(S+=E-A),x.__size=S,x.__cache={},this}function _(x,M){const S={boundary:0,storage:0};return typeof x=="number"||typeof x=="boolean"?(S.boundary=4,S.storage=4):x.isVector2?(S.boundary=8,S.storage=8):x.isVector3||x.isColor?(S.boundary=16,S.storage=12):x.isVector4?(S.boundary=16,S.storage=16):x.isMatrix3?(S.boundary=16,S.storage=48):x.isMatrix4?(S.boundary=16,S.storage=64):x.isTexture?qe("WebGLRenderer: Texture samplers can not be part of an uniforms group."):ArrayBuffer.isView(x)?(S.boundary=16,S.storage=x.byteLength):qe("WebGLRenderer: Unsupported uniform value type.",x),M===!0&&(S.boundary=16,S.storage=Math.ceil(S.storage/16)*16),S}function m(x){const M=x.target;M.removeEventListener("dispose",m),n.deleteBuffer(r[M.id]),delete r[M.id],delete s[M.id]}function g(){for(const x in r)n.deleteBuffer(r[x]);r={},s={}}return{bind:a,update:o,dispose:g}}const R0=new Uint16Array([12469,15057,12620,14925,13266,14620,13807,14376,14323,13990,14545,13625,14713,13328,14840,12882,14931,12528,14996,12233,15039,11829,15066,11525,15080,11295,15085,10976,15082,10705,15073,10495,13880,14564,13898,14542,13977,14430,14158,14124,14393,13732,14556,13410,14702,12996,14814,12596,14891,12291,14937,11834,14957,11489,14958,11194,14943,10803,14921,10506,14893,10278,14858,9960,14484,14039,14487,14025,14499,13941,14524,13740,14574,13468,14654,13106,14743,12678,14818,12344,14867,11893,14889,11509,14893,11180,14881,10751,14852,10428,14812,10128,14765,9754,14712,9466,14764,13480,14764,13475,14766,13440,14766,13347,14769,13070,14786,12713,14816,12387,14844,11957,14860,11549,14868,11215,14855,10751,14825,10403,14782,10044,14729,9651,14666,9352,14599,9029,14967,12835,14966,12831,14963,12804,14954,12723,14936,12564,14917,12347,14900,11958,14886,11569,14878,11247,14859,10765,14828,10401,14784,10011,14727,9600,14660,9289,14586,8893,14508,8533,15111,12234,15110,12234,15104,12216,15092,12156,15067,12010,15028,11776,14981,11500,14942,11205,14902,10752,14861,10393,14812,9991,14752,9570,14682,9252,14603,8808,14519,8445,14431,8145,15209,11449,15208,11451,15202,11451,15190,11438,15163,11384,15117,11274,15055,10979,14994,10648,14932,10343,14871,9936,14803,9532,14729,9218,14645,8742,14556,8381,14461,8020,14365,7603,15273,10603,15272,10607,15267,10619,15256,10631,15231,10614,15182,10535,15118,10389,15042,10167,14963,9787,14883,9447,14800,9115,14710,8665,14615,8318,14514,7911,14411,7507,14279,7198,15314,9675,15313,9683,15309,9712,15298,9759,15277,9797,15229,9773,15166,9668,15084,9487,14995,9274,14898,8910,14800,8539,14697,8234,14590,7790,14479,7409,14367,7067,14178,6621,15337,8619,15337,8631,15333,8677,15325,8769,15305,8871,15264,8940,15202,8909,15119,8775,15022,8565,14916,8328,14804,8009,14688,7614,14569,7287,14448,6888,14321,6483,14088,6171,15350,7402,15350,7419,15347,7480,15340,7613,15322,7804,15287,7973,15229,8057,15148,8012,15046,7846,14933,7611,14810,7357,14682,7069,14552,6656,14421,6316,14251,5948,14007,5528,15356,5942,15356,5977,15353,6119,15348,6294,15332,6551,15302,6824,15249,7044,15171,7122,15070,7050,14949,6861,14818,6611,14679,6349,14538,6067,14398,5651,14189,5311,13935,4958,15359,4123,15359,4153,15356,4296,15353,4646,15338,5160,15311,5508,15263,5829,15188,6042,15088,6094,14966,6001,14826,5796,14678,5543,14527,5287,14377,4985,14133,4586,13869,4257,15360,1563,15360,1642,15358,2076,15354,2636,15341,3350,15317,4019,15273,4429,15203,4732,15105,4911,14981,4932,14836,4818,14679,4621,14517,4386,14359,4156,14083,3795,13808,3437,15360,122,15360,137,15358,285,15355,636,15344,1274,15322,2177,15281,2765,15215,3223,15120,3451,14995,3569,14846,3567,14681,3466,14511,3305,14344,3121,14037,2800,13753,2467,15360,0,15360,1,15359,21,15355,89,15346,253,15325,479,15287,796,15225,1148,15133,1492,15008,1749,14856,1882,14685,1886,14506,1783,14324,1608,13996,1398,13702,1183]);let mn=null;function C0(){return mn===null&&(mn=new fs(R0,16,16,1030,1016),mn.name="DFG_LUT",mn.minFilter=1006,mn.magFilter=1006,mn.wrapS=1001,mn.wrapT=1001,mn.generateMipmaps=!1,mn.needsUpdate=!0),mn}class P0{constructor(e={}){const{canvas:t=$l(),context:i=null,depth:r=!0,stencil:s=!1,alpha:a=!1,antialias:o=!1,premultipliedAlpha:u=!0,preserveDrawingBuffer:l=!1,powerPreference:c="default",failIfMajorPerformanceCaveat:h=!1,reversedDepthBuffer:f=!1,outputBufferType:d=1009}=e;this.isWebGLRenderer=!0;let p;if(i!==null){if(typeof WebGLRenderingContext<"u"&&i instanceof WebGLRenderingContext)throw new Error("THREE.WebGLRenderer: WebGL 1 is not supported since r163.");p=i.getContextAttributes().alpha}else p=a;const _=d,m=new Set([1033,1031,1029]),g=new Set([1009,1014,1012,1020,1017,1018]),x=new Uint32Array(4),M=new Int32Array(4),S={textures:[],min:[],max:[],resolution:[]};let E=null,A=null;const v=[],b=[];let N=null;this.domElement=t,this.debug={checkShaderErrors:!0,diagnostics:{keywords:!1},onShaderError:null},this.autoClear=!0,this.autoClearColor=!0,this.autoClearDepth=!0,this.autoClearStencil=!0,this.sortObjects=!0,this.clippingPlanes=[],this.localClippingEnabled=!1,this.toneMapping=0,this.toneMappingExposure=1,this.transmissionResolutionScale=1;const w=this;let C=!1,L=null,k=null,U=null,H=null;this._outputColorSpace=jt;let Q=0,P=0,Y=null,B=-1,X=null;const q=new At,fe=new At;let ae=null;const J=new Ye(0);let le=0,we=t.width,ye=t.height,ce=1,Ie=null,rt=null;const Be=new At(0,0,we,ye),He=new At(0,0,we,ye);let Qe=!1;const se=new cr,de=new va;let ge=!1,Re=!1;const Me=new mt,Ve=new z,Ne=new At,je={background:null,fog:null,environment:null,overrideMaterial:null,isScene:!0};let Je=!1;function st(){return Y===null?ce:1}let F=i;function vt(T,O){return t.getContext(T,O)}let We,ot,xe,_t,De,ke,R,y,V,oe,re,he,me,j,te,_e,I,ie,ee,Se,D,G,ne;try{const T={alpha:!0,depth:r,stencil:s,antialias:o,premultipliedAlpha:u,preserveDrawingBuffer:l,powerPreference:c,failIfMajorPerformanceCaveat:h};if("setAttribute"in t&&t.setAttribute("data-engine",`three.js r${ha}`),t.addEventListener("webglcontextlost",Te,!1),t.addEventListener("webglcontextrestored",Le,!1),t.addEventListener("webglcontextcreationerror",pe,!1),F===null){const O="webgl2";if(F=vt(O,T),F===null)throw vt(O)?new Error("THREE.WebGLRenderer: Error creating WebGL context with your selected attributes."):new Error("THREE.WebGLRenderer: Error creating WebGL context.")}ve()}catch(T){throw t.removeEventListener("webglcontextlost",Te,!1),t.removeEventListener("webglcontextrestored",Le,!1),t.removeEventListener("webglcontextcreationerror",pe,!1),pt("WebGLRenderer: "+T.message),T}function ve(){We=new Nd(F),We.init(),D=new S0(F,We),ot=new yd(F,We,e,D),xe=new x0(F,We),ot.reversedDepthBuffer&&f&&xe.buffers.depth.setReversed(!0),k=F.createFramebuffer(),U=F.createFramebuffer(),H=F.createFramebuffer(),_t=new Fd(F),De=new r0,ke=new v0(F,We,xe,De,ot,D,_t),R=new Ld(w),y=new Ou(F),G=new Sd(F,y),V=new Id(F,y,_t,G),oe=new Bd(F,V,y,G,_t),ie=new Od(F,ot,ke),te=new Td(De),re=new i0(w,R,We,ot,G,te),he=new A0(w,De),me=new a0,j=new h0(We),I=new vd(w,R,xe,oe,p,u),_e=new _0(w,oe,ot),ne=new w0(F,_t,ot,xe),ee=new Md(F,We,_t),Se=new Ud(F,We,_t),_t.programs=re.programs,w.capabilities=ot,w.extensions=We,w.properties=De,w.renderLists=me,w.shadowMap=_e,w.state=xe,w.info=_t}_!==1009&&(N=new Gd(_,t.width,t.height,o,r,s));const $=new E0(w,F);this.xr=$,this.getContext=function(){return F},this.getContextAttributes=function(){return F.getContextAttributes()},this.forceContextLoss=function(){const T=We.get("WEBGL_lose_context");T&&T.loseContext()},this.forceContextRestore=function(){const T=We.get("WEBGL_lose_context");T&&T.restoreContext()},this.getPixelRatio=function(){return ce},this.setPixelRatio=function(T){T!==void 0&&(ce=T,this.setSize(we,ye,!1))},this.getSize=function(T){return T.set(we,ye)},this.setSize=function(T,O,K=!0){if($.isPresenting){qe("WebGLRenderer: Can't change size while VR device is presenting.");return}we=T,ye=O,t.width=Math.floor(T*ce),t.height=Math.floor(O*ce),K===!0&&(t.style.width=T+"px",t.style.height=O+"px"),N!==null&&N.setSize(t.width,t.height),this.setViewport(0,0,T,O)},this.getDrawingBufferSize=function(T){return T.set(we*ce,ye*ce).floor()},this.setDrawingBufferSize=function(T,O,K){we=T,ye=O,ce=K,t.width=Math.floor(T*K),t.height=Math.floor(O*K),this.setViewport(0,0,T,O)},this.setEffects=function(T){if(_===1009){pt("WebGLRenderer: setEffects() requires outputBufferType set to HalfFloatType or FloatType.");return}if(T){for(let O=0;O<T.length;O++)if(T[O].isOutputPass===!0){qe("WebGLRenderer: OutputPass is not needed in setEffects(). Tone mapping and color space conversion are applied automatically.");break}}N.setEffects(T||[])},this.getCurrentViewport=function(T){return T.copy(q)},this.getViewport=function(T){return T.copy(Be)},this.setViewport=function(T,O,K,W){T.isVector4?Be.set(T.x,T.y,T.z,T.w):Be.set(T,O,K,W),xe.viewport(q.copy(Be).multiplyScalar(st()).round())},this.getScissor=function(T){return T.copy(He)},this.setScissor=function(T,O,K,W){T.isVector4?He.set(T.x,T.y,T.z,T.w):He.set(T,O,K,W),xe.scissor(fe.copy(He).multiplyScalar(st()).round())},this.getScissorTest=function(){return Qe},this.setScissorTest=function(T){xe.setScissorTest(Qe=T)},this.setOpaqueSort=function(T){Ie=T},this.setTransparentSort=function(T){rt=T},this.getClearColor=function(T){return T.copy(I.getClearColor())},this.setClearColor=function(){I.setClearColor(...arguments)},this.getClearAlpha=function(){return I.getClearAlpha()},this.setClearAlpha=function(){I.setClearAlpha(...arguments)},this.clear=function(T=!0,O=!0,K=!0){let W=0;if(T){let Z=!1;if(Y!==null){const Ae=Y.texture.format;Z=m.has(Ae)}if(Z){const Ae=Y.texture.type,Ue=g.has(Ae),be=I.getClearColor(),Pe=I.getClearAlpha(),ze=be.r,$e=be.g,lt=be.b;Ue?(x[0]=ze,x[1]=$e,x[2]=lt,x[3]=Pe,F.clearBufferuiv(F.COLOR,0,x)):(M[0]=ze,M[1]=$e,M[2]=lt,M[3]=Pe,F.clearBufferiv(F.COLOR,0,M))}else W|=F.COLOR_BUFFER_BIT}O&&(W|=F.DEPTH_BUFFER_BIT,this.state.buffers.depth.setMask(!0)),K&&(W|=F.STENCIL_BUFFER_BIT,this.state.buffers.stencil.setMask(4294967295)),W!==0&&F.clear(W)},this.clearColor=function(){this.clear(!0,!1,!1)},this.clearDepth=function(){this.clear(!1,!0,!1)},this.clearStencil=function(){this.clear(!1,!1,!0)},this.setNodesHandler=function(T){T.setRenderer(this),L=T},this.dispose=function(){t.removeEventListener("webglcontextlost",Te,!1),t.removeEventListener("webglcontextrestored",Le,!1),t.removeEventListener("webglcontextcreationerror",pe,!1),I.dispose(),me.dispose(),j.dispose(),ke.dispose(),De.dispose(),R.dispose(),oe.dispose(),V.dispose(),G.dispose(),ne.dispose(),re.dispose(),$.dispose(),$.removeEventListener("sessionstart",Bi),$.removeEventListener("sessionend",_r),Vn.stop()};function Te(T){T.preventDefault(),rs("WebGLRenderer: Context Lost."),C=!0}function Le(){rs("WebGLRenderer: Context Restored."),C=!1;const T=_t.autoReset,O=_e.enabled,K=_e.autoUpdate,W=_e.needsUpdate,Z=_e.type;ve(),_t.autoReset=T,_e.enabled=O,_e.autoUpdate=K,_e.needsUpdate=W,_e.type=Z}function pe(T){pt("WebGLRenderer: A WebGL context could not be created. Reason: ",T.statusMessage)}function Xe(T){const O=T.target;O.removeEventListener("dispose",Xe),tt(O)}function tt(T){Et(T),De.remove(T)}function Et(T){const O=De.get(T).programs;O!==void 0&&(O.forEach(function(K){re.releaseProgram(K)}),T.isShaderMaterial&&re.releaseShaderCache(T))}this.renderBufferDirect=function(T,O,K,W,Z,Ae){O===null&&(O=je);const Ue=Z.isMesh&&Z.matrixWorld.determinantAffine()<0,be=Yl(T,O,K,W,Z);xe.setMaterial(W,Ue);let Pe=K.index,ze=1;if(W.wireframe===!0){if(Pe=V.getWireframeAttribute(K),Pe===void 0)return;ze=2}const $e=K.drawRange,lt=K.attributes.position;let Fe=$e.start*ze,ct=($e.start+$e.count)*ze;Ae!==null&&(Fe=Math.max(Fe,Ae.start*ze),ct=Math.min(ct,(Ae.start+Ae.count)*ze)),Pe!==null?(Fe=Math.max(Fe,0),ct=Math.min(ct,Pe.count)):lt!=null&&(Fe=Math.max(Fe,0),ct=Math.min(ct,lt.count));const Lt=ct-Fe;if(Lt<0||Lt===1/0)return;G.setup(Z,W,be,K,Pe);let yt,St=ee;if(Pe!==null&&(yt=y.get(Pe),St=Se,St.setIndex(yt)),Z.isMesh)W.wireframe===!0?(xe.setLineWidth(W.wireframeLinewidth*st()),St.setMode(F.LINES)):St.setMode(F.TRIANGLES);else if(Z.isLine){let Xt=W.linewidth;Xt===void 0&&(Xt=1),xe.setLineWidth(Xt*st()),Z.isLineSegments?St.setMode(F.LINES):Z.isLineLoop?St.setMode(F.LINE_LOOP):St.setMode(F.LINE_STRIP)}else Z.isPoints?St.setMode(F.POINTS):Z.isSprite&&St.setMode(F.TRIANGLES);if(Z.isBatchedMesh)if(We.get("WEBGL_multi_draw"))St.renderMultiDraw(Z._multiDrawStarts,Z._multiDrawCounts,Z._multiDrawCount);else{const Xt=Z._multiDrawStarts,Oe=Z._multiDrawCounts,Kt=Z._multiDrawCount,gt=Pe?y.get(Pe).bytesPerElement:1,Wn=De.get(W).currentProgram.getUniforms();for(let qt=0;qt<Kt;qt++)Wn.setValue(F,"_gl_DrawID",qt),St.render(Xt[qt]/gt,Oe[qt])}else if(Z.isInstancedMesh)St.renderInstances(Fe,Lt,Z.count);else if(K.isInstancedBufferGeometry){const Xt=K._maxInstanceCount!==void 0?K._maxInstanceCount:1/0,Oe=Math.min(K.instanceCount,Xt);St.renderInstances(Fe,Lt,Oe)}else St.render(Fe,Lt)};function rn(T,O,K,W){L!==null&&T.isNodeMaterial&&L.setObject(W,T),ge===!0&&te.setState(T,K,!1),T.transparent===!0&&T.side===2&&T.forceSinglePass===!1?(T.side=1,T.needsUpdate=!0,zi(T,O,W),T.side=0,T.needsUpdate=!0,zi(T,O,W),T.side=2):zi(T,O,W)}this.compile=function(T,O,K=null){K===null&&(K=T),L!==null&&L.renderStart(T,O,K),A=j.get(K),A.init(O),b.push(A),K.traverseVisible(function(Z){Z.isLight&&Z.layers.test(O.layers)&&(A.pushLight(Z),Z.castShadow&&A.pushShadow(Z))}),T!==K&&T.traverseVisible(function(Z){Z.isLight&&Z.layers.test(O.layers)&&(A.pushLight(Z),Z.castShadow&&A.pushShadow(Z))}),A.setupLights(),L!==null&&L.updateLights(A.state.lightsArray),Re=this.localClippingEnabled,ge=te.init(this.clippingPlanes,Re),ge===!0&&te.setGlobalState(this.clippingPlanes,O),L!==null&&_e.render(A.state.shadowsArray,K,O);const W=new Set;return T.traverse(function(Z){if(!(Z.isMesh||Z.isPoints||Z.isLine||Z.isSprite))return;const Ae=Z.material;if(Ae)if(Array.isArray(Ae))for(let Ue=0;Ue<Ae.length;Ue++){const be=Ae[Ue];rn(be,K,O,Z),W.add(be)}else rn(Ae,K,O,Z),W.add(Ae)}),A=b.pop(),L!==null&&L.renderEnd(),W},this.compileAsync=function(T,O,K=null){const W=this.compile(T,O,K);return new Promise(Z=>{function Ae(){if(W.forEach(function(Ue){const Pe=De.get(Ue).currentProgram;(Pe===void 0||Pe.isReady())&&W.delete(Ue)}),W.size===0){Z(T);return}setTimeout(Ae,10)}We.get("KHR_parallel_shader_compile")!==null?Ae():setTimeout(Ae,10)})};let Mn=null;function oi(T){Mn&&Mn(T)}function Bi(){Vn.stop()}function _r(){Vn.start()}const Vn=new Dl;Vn.setAnimationLoop(oi),typeof self<"u"&&Vn.setContext(self),this.setAnimationLoop=function(T){Mn=T,$.setAnimationLoop(T),T===null?Vn.stop():Vn.start()},$.addEventListener("sessionstart",Bi),$.addEventListener("sessionend",_r),this.render=function(T,O){if(O!==void 0&&O.isCamera!==!0){pt("WebGLRenderer.render: camera is not an instance of THREE.Camera.");return}if(C===!0)return;L!==null&&L.renderStart(T,O);const K=$.enabled===!0&&$.isPresenting===!0,W=N!==null&&(Y===null||K)&&N.begin(w,Y);if(T.matrixWorldAutoUpdate===!0&&T.updateMatrixWorld(),O.parent===null&&O.matrixWorldAutoUpdate===!0&&O.updateMatrixWorld(),$.enabled===!0&&$.isPresenting===!0&&(N===null||N.isCompositing()===!1)&&($.cameraAutoUpdate===!0&&$.updateCamera(O),O=$.getCamera()),T.isScene===!0&&T.onBeforeRender(w,T,O,Y),A=j.get(T,b.length),A.init(O),A.state.textureUnits=ke.getTextureUnits(),b.push(A),Me.multiplyMatrices(O.projectionMatrix,O.matrixWorldInverse),O.isArrayCamera?de.setFromArrayCamera(O):se.setFromProjectionMatrix(Me,2e3,O.reversedDepth),Re=this.localClippingEnabled,ge=te.init(this.clippingPlanes,Re),E=me.get(T,v.length),E.init(),v.push(E),this.info.render.frame++,$.enabled===!0&&$.isPresenting===!0){const Ue=w.xr.getDepthSensingMesh();Ue!==null&&_s(Ue,O,-1/0,w.sortObjects)}_s(T,O,0,w.sortObjects),E.finish(),L!==null&&L.updateLights(A.state.lightsArray),w.sortObjects===!0&&E.sort(Ie,rt),Je=$.enabled===!1||$.isPresenting===!1||$.hasDepthSensing()===!1,Je&&I.addToRenderList(E,T),this.info.autoReset===!0&&this.info.reset(),ge===!0&&te.beginShadows();const Z=A.state.shadowsArray;if(_e.render(Z,T,O),ge===!0&&te.endShadows(),(W&&N.hasRenderPass())===!1){const Ue=E.opaque,be=E.transmissive;if(A.setupLights(),O.isArrayCamera){const Pe=O.cameras;if(be.length>0)for(let ze=0,$e=Pe.length;ze<$e;ze++){const lt=Pe[ze];Ia(Ue,be,T,lt)}Je&&I.render(T);for(let ze=0,$e=Pe.length;ze<$e;ze++){const lt=Pe[ze];Na(E,T,lt,lt.viewport)}}else be.length>0&&Ia(Ue,be,T,O),Je&&I.render(T),Na(E,T,O)}Y!==null&&P===0&&(ke.updateMultisampleRenderTarget(Y),ke.updateRenderTargetMipmap(Y)),W&&N.end(w),T.isScene===!0&&T.onAfterRender(w,T,O),G.resetDefaultState(),B=-1,X=null,b.pop(),b.length>0?(A=b[b.length-1],ke.setTextureUnits(A.state.textureUnits),ge===!0&&te.setGlobalState(w.clippingPlanes,A.state.camera)):A=null,v.pop(),v.length>0?E=v[v.length-1]:E=null,L!==null&&L.renderEnd()};function _s(T,O,K,W){if(T.visible===!1)return;if(T.layers.test(O.layers)){if(T.isGroup)K=T.renderOrder;else if(T.isLOD)T.autoUpdate===!0&&T.update(O);else if(T.isLight)A.pushLight(T),T.castShadow&&A.pushShadow(T);else if(T.isSprite){const Ue=O.isArrayCamera?de:se;if(!T.frustumCulled||T.intersectsFrustum(Ue)){W&&Ne.setFromMatrixPosition(T.matrixWorld).applyMatrix4(Me);const be=oe.update(T),Pe=T.material;Pe.visible&&E.push(T,be,Pe,K,Ne.z,null,O)}}else if(T.isMesh||T.isLine||T.isPoints){const Ue=O.isArrayCamera?de:se;if(!T.frustumCulled||T.intersectsFrustum(Ue)){const be=oe.update(T),Pe=T.material;if(W&&(T.boundingSphere!==void 0?(T.boundingSphere===null&&T.computeBoundingSphere(),Ne.copy(T.boundingSphere.center)):(be.boundingSphere===null&&be.computeBoundingSphere(),Ne.copy(be.boundingSphere.center)),Ne.applyMatrix4(T.matrixWorld).applyMatrix4(Me)),Array.isArray(Pe)){const ze=be.groups;for(let $e=0,lt=ze.length;$e<lt;$e++){const Fe=ze[$e],ct=Pe[Fe.materialIndex];ct&&ct.visible&&E.push(T,be,ct,K,Ne.z,Fe,O)}}else Pe.visible&&E.push(T,be,Pe,K,Ne.z,null,O)}}}const Ae=T.children;for(let Ue=0,be=Ae.length;Ue<be;Ue++)_s(Ae[Ue],O,K,W)}function Na(T,O,K,W){const{opaque:Z,transmissive:Ae,transparent:Ue}=T;A.setupLightsView(K),ge===!0&&te.setGlobalState(w.clippingPlanes,K),W&&xe.viewport(q.copy(W)),Z.length>0&&xr(Z,O,K),Ae.length>0&&xr(Ae,O,K),Ue.length>0&&xr(Ue,O,K),xe.buffers.depth.setTest(!0),xe.buffers.depth.setMask(!0),xe.buffers.color.setMask(!0),xe.setPolygonOffset(!1)}function Ia(T,O,K,W){if((K.isScene===!0?K.overrideMaterial:null)!==null)return;if(A.state.transmissionRenderTarget[W.id]===void 0){const Fe=We.has("EXT_color_buffer_half_float")||We.has("EXT_color_buffer_float");A.state.transmissionRenderTarget[W.id]=new Vt(1,1,{generateMipmaps:!0,type:Fe?1016:1009,minFilter:1008,samples:Math.max(4,ot.samples),stencilBuffer:s,resolveDepthBuffer:!1,resolveStencilBuffer:!1,storeMultisampledDepthBuffer:!1,storeMultisampledStencilBuffer:!1,colorSpace:ut.workingColorSpace})}const Ae=A.state.transmissionRenderTarget[W.id],Ue=W.viewport||q;Ae.setSize(Ue.z*w.transmissionResolutionScale,Ue.w*w.transmissionResolutionScale);const be=w.getRenderTarget(),Pe=w.getActiveCubeFace(),ze=w.getActiveMipmapLevel();w.setRenderTarget(Ae),w.getClearColor(J),le=w.getClearAlpha(),le<1&&w.setClearColor(16777215,.5),w.clear(),Je&&I.render(K);const $e=w.toneMapping;w.toneMapping=0;const lt=W.viewport;if(W.viewport!==void 0&&(W.viewport=void 0),A.setupLightsView(W),ge===!0&&te.setGlobalState(w.clippingPlanes,W),xr(T,K,W),ke.updateMultisampleRenderTarget(Ae),ke.updateRenderTargetMipmap(Ae),We.has("WEBGL_multisampled_render_to_texture")===!1){let Fe=!1;for(let ct=0,Lt=O.length;ct<Lt;ct++){const yt=O[ct],{object:St,geometry:Xt,material:Oe,group:Kt}=yt;if(Oe.side===2&&St.layers.test(W.layers)){const gt=Oe.side;Oe.side=1,Oe.needsUpdate=!0,Ua(St,K,W,Xt,Oe,Kt),Oe.side=gt,Oe.needsUpdate=!0,Fe=!0}}Fe===!0&&(ke.updateMultisampleRenderTarget(Ae),ke.updateRenderTargetMipmap(Ae))}w.setRenderTarget(be,Pe,ze),w.setClearColor(J,le),lt!==void 0&&(W.viewport=lt),w.toneMapping=$e}function xr(T,O,K){const W=O.isScene===!0?O.overrideMaterial:null;for(let Z=0,Ae=T.length;Z<Ae;Z++){const Ue=T[Z],{object:be,geometry:Pe,group:ze}=Ue;let $e=Ue.material;$e.allowOverride===!0&&W!==null&&($e=W),be.layers.test(K.layers)&&Ua(be,O,K,Pe,$e,ze)}}function Ua(T,O,K,W,Z,Ae){L!==null&&Z.isNodeMaterial&&L.setObject(T,Z),T.onBeforeRender(w,O,K,W,Z,Ae),T.modelViewMatrix.multiplyMatrices(K.matrixWorldInverse,T.matrixWorld),T.normalMatrix.getNormalMatrix(T.modelViewMatrix),Z.onBeforeRender(w,O,K,W,T,Ae),Z.transparent===!0&&Z.side===2&&Z.forceSinglePass===!1?(Z.side=1,Z.needsUpdate=!0,w.renderBufferDirect(K,O,W,Z,T,Ae),Z.side=0,Z.needsUpdate=!0,w.renderBufferDirect(K,O,W,Z,T,Ae),Z.side=2):w.renderBufferDirect(K,O,W,Z,T,Ae),T.onAfterRender(w,O,K,W,Z,Ae)}function Fa(T){let O=0;for(const K of T)K.texture!==null&&O++;return O}function zi(T,O,K){O.isScene!==!0&&(O=je);const W=De.get(T),Z=A.state.lights,Ae=A.state.shadowsArray,Ue=Z.state.version,be=re.getParameters(T,Z.state,Ae,O,K,A.state.lightProbeGridArray),Pe=re.getProgramCacheKey(be);let ze=W.programs;W.environment=T.isMeshStandardMaterial||T.isMeshLambertMaterial||T.isMeshPhongMaterial?O.environment:null,W.fog=O.fog;const $e=T.isMeshStandardMaterial||T.isMeshLambertMaterial&&!T.envMap||T.isMeshPhongMaterial&&!T.envMap;W.envMap=R.get(T.envMap||W.environment,$e),W.envMapRotation=W.environment!==null&&T.envMap===null?O.environmentRotation:T.envMapRotation,ze===void 0&&(T.addEventListener("dispose",Xe),ze=new Map,W.programs=ze,W.programVariants=new Map);let lt=ze.get(Pe);if(lt!==void 0){if(W.currentProgram===lt&&W.lightsStateVersion===Ue)return Ba(T,be),lt}else be.uniforms=re.getUniforms(T),L!==null&&T.isNodeMaterial&&L.build(T,K,be),T.onBeforeCompile(be,w),lt=re.acquireProgram(be,Pe),ze.set(Pe,lt),W.uniforms=be.uniforms;const Fe=W.uniforms;return(!T.isShaderMaterial&&!T.isRawShaderMaterial||T.clipping===!0)&&(Fe.clippingPlanes=te.uniform),Ba(T,be),W.needsLights=Kl(T),W.lightsStateVersion=Ue,W.needsLights&&(Fe.ambientLightColor.value=Z.state.ambient,Fe.lightProbe.value=Z.state.probe,Fe.sunLights.value=Z.state.sun,Fe.sunLightShadows.value=Z.state.sunShadow,Fe.directionalLights.value=Z.state.directional,Fe.directionalLightShadows.value=Z.state.directionalShadow,Fe.spotLights.value=Z.state.spot,Fe.spotLightShadows.value=Z.state.spotShadow,Fe.rectAreaLights.value=Z.state.rectArea,Fe.ltc_1.value=Z.state.rectAreaLTC1,Fe.ltc_2.value=Z.state.rectAreaLTC2,Fe.pointLights.value=Z.state.point,Fe.pointLightShadows.value=Z.state.pointShadow,Fe.hemisphereLights.value=Z.state.hemi,Fe.sunShadowMatrix.value=Z.state.sunShadowMatrix,Fe.sunShadowCascade.value=Z.state.sunShadowCascade,Fe.directionalShadowMatrix.value=Z.state.directionalShadowMatrix,Fe.spotLightMatrix.value=Z.state.spotLightMatrix,Fe.spotLightMap.value=Z.state.spotLightMap,Fe.pointShadowMatrix.value=Z.state.pointShadowMatrix),W.numLightProbeGrids=Fa(A.state.lightProbeGridArray),W.currentProgram=lt,W.uniformsList=null,lt}function ql(T,O,K,W,Z){const Ae=De.get(T),Ue=Ae.currentProgram.id+","+W+","+Z;let be=Ae.programVariants.get(Ue);return be===void 0?(be=zi(T,O,K),Ae.programVariants.set(Ue,be)):(Ae.currentProgram=be,Ae.uniformsList=null,Ae.outputColorSpace=W,Ae.toneMapping=Z),be}function Oa(T){if(T.uniformsList===null){const O=T.currentProgram.getUniforms();T.uniformsList=es.seqWithValue(O.seq,T.uniforms)}return T.uniformsList}function Ba(T,O){const K=De.get(T);K.outputColorSpace=O.outputColorSpace,K.batching=O.batching,K.batchingColor=O.batchingColor,K.instancing=O.instancing,K.instancingColor=O.instancingColor,K.instancingMorph=O.instancingMorph,K.skinning=O.skinning,K.morphTargets=O.morphTargets,K.morphNormals=O.morphNormals,K.morphColors=O.morphColors,K.morphTargetsCount=O.morphTargetsCount,K.numClippingPlanes=O.numClippingPlanes,K.numIntersection=O.numClipIntersection,K.vertexAlphas=O.vertexAlphas,K.vertexTangents=O.vertexTangents,K.toneMapping=O.toneMapping}function Yl(T,O,K,W,Z){O.isScene!==!0&&(O=je),ke.resetTextureUnits();const Ae=O.fog,Ue=W.isMeshStandardMaterial||W.isMeshLambertMaterial||W.isMeshPhongMaterial?O.environment:null,be=Y===null?w.outputColorSpace:Y.isXRRenderTarget===!0?Y.texture.colorSpace:ut.workingColorSpace,Pe=W.isMeshStandardMaterial||W.isMeshLambertMaterial&&!W.envMap||W.isMeshPhongMaterial&&!W.envMap,ze=R.get(W.envMap||Ue,Pe),$e=W.vertexColors===!0&&!!K.attributes.color&&K.attributes.color.itemSize===4,lt=!!K.attributes.tangent&&(!!W.normalMap||W.anisotropy>0),Fe=!!K.morphAttributes.position,ct=!!K.morphAttributes.normal,Lt=!!K.morphAttributes.color;let yt=0;W.toneMapped&&(Y===null||Y.isXRRenderTarget===!0)&&(yt=w.toneMapping);const St=K.morphAttributes.position||K.morphAttributes.normal||K.morphAttributes.color,Xt=St!==void 0?St.length:0,Oe=De.get(W),Kt=A.state.lights;if(ge===!0&&(Re===!0||T!==X)){const bt=T===X&&W.id===B;te.setState(W,T,bt)}let gt=!1,Wn=!1;W.version===Oe.__version?Oe.needsLights&&Oe.lightsStateVersion!==Kt.state.version||Z.isBatchedMesh&&Oe.batching===!1||!Z.isBatchedMesh&&Oe.batching===!0||Z.isBatchedMesh&&Oe.batchingColor===!0&&Z._colorsTexture===null||Z.isBatchedMesh&&Oe.batchingColor===!1&&Z._colorsTexture!==null||Z.isInstancedMesh&&Oe.instancing===!1||!Z.isInstancedMesh&&Oe.instancing===!0||Z.isSkinnedMesh&&Oe.skinning===!1||!Z.isSkinnedMesh&&Oe.skinning===!0||Z.isInstancedMesh&&Oe.instancingColor===!0&&Z.instanceColor===null||Z.isInstancedMesh&&Oe.instancingColor===!1&&Z.instanceColor!==null||Z.isInstancedMesh&&Oe.instancingMorph===!0&&Z.morphTexture===null||Z.isInstancedMesh&&Oe.instancingMorph===!1&&Z.morphTexture!==null||Oe.envMap!==ze||W.fog===!0&&Oe.fog!==Ae||Oe.numClippingPlanes!==void 0&&(Oe.numClippingPlanes!==te.numPlanes||Oe.numIntersection!==te.numIntersection)||Oe.vertexAlphas!==$e||Oe.vertexTangents!==lt||Oe.morphTargets!==Fe||Oe.morphNormals!==ct||Oe.morphColors!==Lt||Oe.morphTargetsCount!==Xt||Oe.numLightProbeGrids!==Fa(A.state.lightProbeGridArray)?gt=!0:(Oe.outputColorSpace!==be||Oe.toneMapping!==yt)&&(Wn=!0):(gt=!0,Oe.__version=W.version);let qt=Oe.currentProgram;(gt===!0||Wn===!0)&&(qt=Wn===!0?ql(W,O,Z,be,yt):zi(W,O,Z),L&&W.isNodeMaterial&&L.onUpdateProgram(W,qt,Oe));let vr=!1,In=!1,Xn=!1;const dt=qt.getUniforms(),Gt=Oe.uniforms;if(xe.useProgram(qt.program)&&(vr=!0,In=!0,Xn=!0),W.id!==B&&(B=W.id,In=!0),vr||X!==T){xe.buffers.depth.getReversed()&&T.reversedDepth!==!0&&(T._reversedDepth=!0,T.updateProjectionMatrix()),dt.setValue(F,"projectionMatrix",T.projectionMatrix),dt.setValue(F,"viewMatrix",T.matrixWorldInverse);const Ot=dt.map.cameraPosition;Ot!==void 0&&Ot.setValue(F,Ve.setFromMatrixPosition(T.matrixWorld)),ot.logarithmicDepthBuffer&&dt.setValue(F,"logDepthBufFC",2/(Math.log(T.far+1)/Math.LN2)),(W.isMeshPhongMaterial||W.isMeshToonMaterial||W.isMeshLambertMaterial||W.isMeshBasicMaterial||W.isMeshStandardMaterial||W.isShaderMaterial)&&dt.setValue(F,"isOrthographic",T.isOrthographicCamera===!0),X!==T&&(X=T,In=!0,Xn=!0)}if(Oe.needsLights&&(Kt.state.sunShadowMap.length>0&&dt.setValue(F,"sunShadowMap",Kt.state.sunShadowMap,ke),Kt.state.directionalShadowMap.length>0&&dt.setValue(F,"directionalShadowMap",Kt.state.directionalShadowMap,ke),Kt.state.spotShadowMap.length>0&&dt.setValue(F,"spotShadowMap",Kt.state.spotShadowMap,ke),Kt.state.pointShadowMap.length>0&&dt.setValue(F,"pointShadowMap",Kt.state.pointShadowMap,ke)),Z.isSkinnedMesh){dt.setOptional(F,Z,"bindMatrix"),dt.setOptional(F,Z,"bindMatrixInverse");const bt=Z.skeleton;bt&&(bt.boneTexture===null&&bt.computeBoneTexture(),dt.setValue(F,"boneTexture",bt.boneTexture,ke))}Z.isBatchedMesh&&(dt.setOptional(F,Z,"batchingTexture"),dt.setValue(F,"batchingTexture",Z._matricesTexture,ke),dt.setOptional(F,Z,"batchingIdTexture"),dt.setValue(F,"batchingIdTexture",Z._indirectTexture,ke),dt.setOptional(F,Z,"batchingColorTexture"),Z._colorsTexture!==null&&dt.setValue(F,"batchingColorTexture",Z._colorsTexture,ke));const ln=K.morphAttributes;if((ln.position!==void 0||ln.normal!==void 0||ln.color!==void 0)&&ie.update(Z,K,qt),(In||Oe.receiveShadow!==Z.receiveShadow)&&(Oe.receiveShadow=Z.receiveShadow,dt.setValue(F,"receiveShadow",Z.receiveShadow)),(W.isMeshStandardMaterial||W.isMeshLambertMaterial||W.isMeshPhongMaterial)&&W.envMap===null&&O.environment!==null&&(Gt.envMapIntensity.value=O.environmentIntensity),Gt.dfgLUT!==void 0&&(Gt.dfgLUT.value=C0()),In){if(dt.setValue(F,"toneMappingExposure",w.toneMappingExposure),Oe.needsLights&&Zl(Gt,Xn),Ae&&W.fog===!0&&he.refreshFogUniforms(Gt,Ae),he.refreshMaterialUniforms(Gt,W,ce,ye,A.state.transmissionRenderTarget[T.id]),Oe.needsLights&&Oe.numLightProbeGrids>0){const bt=S;let Ot=0;for(const yn of A.state.lightProbeGridArray)yn.texture!==null&&(bt.textures[Ot]=yn.texture,bt.min[Ot]=yn.boundingBox.min,bt.max[Ot]=yn.boundingBox.max,bt.resolution[Ot]=yn.resolution,Ot++);for(const yn in bt)bt[yn].length=Ot;Gt.probesSH.value=bt.textures,Gt.probesMin.value=bt.min,Gt.probesMax.value=bt.max,Gt.probesResolution.value=bt.resolution}es.upload(F,Oa(Oe),Gt,ke)}if(W.isShaderMaterial&&W.uniformsNeedUpdate===!0&&(es.upload(F,Oa(Oe),Gt,ke),W.uniformsNeedUpdate=!1),W.isSpriteMaterial&&dt.setValue(F,"center",Z.center),dt.setValue(F,"modelViewMatrix",Z.modelViewMatrix),dt.setValue(F,"normalMatrix",Z.normalMatrix),dt.setValue(F,"modelMatrix",Z.matrixWorld),W.uniformsGroups!==void 0){const bt=W.uniformsGroups;for(let Ot=0,yn=bt.length;Ot<yn;Ot++){const Ga=bt[Ot];ne.update(Ga,qt),ne.bind(Ga,qt)}}return qt}function Zl(T,O){T.ambientLightColor.needsUpdate=O,T.lightProbe.needsUpdate=O,T.sunLights.needsUpdate=O,T.sunLightShadows.needsUpdate=O,T.directionalLights.needsUpdate=O,T.directionalLightShadows.needsUpdate=O,T.pointLights.needsUpdate=O,T.pointLightShadows.needsUpdate=O,T.spotLights.needsUpdate=O,T.spotLightShadows.needsUpdate=O,T.rectAreaLights.needsUpdate=O,T.hemisphereLights.needsUpdate=O}function Kl(T){return T.isMeshLambertMaterial||T.isMeshToonMaterial||T.isMeshPhongMaterial||T.isMeshStandardMaterial||T.isShadowMaterial||T.isShaderMaterial&&T.lights===!0}this.getActiveCubeFace=function(){return Q},this.getActiveMipmapLevel=function(){return P},this.getRenderTarget=function(){return Y},this.setRenderTargetTextures=function(T,O,K){const W=De.get(T);W.__autoAllocateDepthBuffer=T.resolveDepthBuffer===!1,W.__autoAllocateDepthBuffer===!1&&(W.__useRenderToTexture=!1),De.get(T.texture).__webglTexture=O,De.get(T.depthTexture).__webglTexture=W.__autoAllocateDepthBuffer?void 0:K,W.__hasExternalTextures=!0},this.setRenderTargetFramebuffer=function(T,O){const K=De.get(T);K.__webglFramebuffer=O,K.__useDefaultFramebuffer=O===void 0},this.setRenderTarget=function(T,O=0,K=0){Y=T,Q=O,P=K;let W=null,Z=!1,Ae=!1;if(T){const be=De.get(T);if(be.__useDefaultFramebuffer!==void 0){xe.bindFramebuffer(F.FRAMEBUFFER,be.__webglFramebuffer),q.copy(T.viewport),fe.copy(T.scissor),ae=T.scissorTest,xe.viewport(q),xe.scissor(fe),xe.setScissorTest(ae),B=-1;return}else if(be.__webglFramebuffer===void 0)ke.setupRenderTarget(T);else if(be.__hasExternalTextures)ke.rebindTextures(T,De.get(T.texture).__webglTexture,De.get(T.depthTexture).__webglTexture);else if(T.depthBuffer){const $e=T.depthTexture;if(be.__boundDepthTexture!==$e){if($e!==null&&De.has($e)&&(T.width!==$e.image.width||T.height!==$e.image.height))throw new Error("THREE.WebGLRenderer: Attached DepthTexture is initialized to the incorrect size.");ke.setupDepthRenderbuffer(T)}}const Pe=T.texture;(Pe.isData3DTexture||Pe.isDataArrayTexture||Pe.isCompressedArrayTexture)&&(Ae=!0);const ze=De.get(T).__webglFramebuffer;T.isWebGLCubeRenderTarget?(Array.isArray(ze[O])?W=ze[O][K]:W=ze[O],Z=!0):T.samples>0&&ke.useMultisampledRTT(T)===!1?W=De.get(T).__webglMultisampledFramebuffer:Array.isArray(ze)?W=ze[K]:W=ze,q.copy(T.viewport),fe.copy(T.scissor),ae=T.scissorTest}else q.copy(Be).multiplyScalar(ce).floor(),fe.copy(He).multiplyScalar(ce).floor(),ae=Qe;if(K!==0&&(W=k),xe.bindFramebuffer(F.FRAMEBUFFER,W)&&xe.drawBuffers(T,W),xe.viewport(q),xe.scissor(fe),xe.setScissorTest(ae),Z){const be=De.get(T.texture);F.framebufferTexture2D(F.FRAMEBUFFER,F.COLOR_ATTACHMENT0,F.TEXTURE_CUBE_MAP_POSITIVE_X+O,be.__webglTexture,K)}else if(Ae){const be=O;for(let Pe=0;Pe<T.textures.length;Pe++){const ze=De.get(T.textures[Pe]);F.framebufferTextureLayer(F.FRAMEBUFFER,F.COLOR_ATTACHMENT0+Pe,ze.__webglTexture,K,be)}}else if(T!==null&&K!==0){const be=De.get(T.texture);F.framebufferTexture2D(F.FRAMEBUFFER,F.COLOR_ATTACHMENT0,F.TEXTURE_2D,be.__webglTexture,K)}B=-1};function za(T){const O=De.get(T);return(O.__readFormat!==T.format||O.__readType!==T.type)&&(O.__readFormat=T.format,O.__readType=T.type,O.__formatReadable=ot.textureFormatReadable(T.format),O.__typeReadable=ot.textureTypeReadable(T.type)),O}this.readRenderTargetPixels=function(T,O,K,W,Z,Ae,Ue,be=0){if(!(T&&T.isWebGLRenderTarget)){pt("WebGLRenderer.readRenderTargetPixels: renderTarget is not THREE.WebGLRenderTarget.");return}let Pe=De.get(T).__webglFramebuffer;if(T.isWebGLCubeRenderTarget&&Ue!==void 0&&(Pe=Pe[Ue],Array.isArray(Pe)&&(Pe=Pe[0])),Pe){xe.bindFramebuffer(F.FRAMEBUFFER,Pe);try{const ze=T.textures[be],$e=ze.format,lt=ze.type;T.textures.length>1&&F.readBuffer(F.COLOR_ATTACHMENT0+be);const Fe=za(ze);if(Fe.__formatReadable===!1){pt("WebGLRenderer.readRenderTargetPixels: renderTarget is not in RGBA or implementation defined format.");return}if(Fe.__typeReadable===!1){pt("WebGLRenderer.readRenderTargetPixels: renderTarget is not in UnsignedByteType or implementation defined type.");return}O>=0&&O<=T.width-W&&K>=0&&K<=T.height-Z&&F.readPixels(O,K,W,Z,D.convert($e),D.convert(lt),Ae)}finally{const ze=Y!==null?De.get(Y).__webglFramebuffer:null;xe.bindFramebuffer(F.FRAMEBUFFER,ze)}}},this.readRenderTargetPixelsAsync=async function(T,O,K,W,Z,Ae,Ue,be=0){if(!(T&&T.isWebGLRenderTarget))throw new Error("THREE.WebGLRenderer.readRenderTargetPixels: renderTarget is not THREE.WebGLRenderTarget.");let Pe=De.get(T).__webglFramebuffer;if(T.isWebGLCubeRenderTarget&&Ue!==void 0&&(Pe=Pe[Ue],Array.isArray(Pe)&&(Pe=Pe[0])),Pe)if(O>=0&&O<=T.width-W&&K>=0&&K<=T.height-Z){xe.bindFramebuffer(F.FRAMEBUFFER,Pe);const ze=T.textures[be],$e=ze.format,lt=ze.type;T.textures.length>1&&F.readBuffer(F.COLOR_ATTACHMENT0+be);const Fe=za(ze);if(Fe.__formatReadable===!1)throw new Error("THREE.WebGLRenderer.readRenderTargetPixelsAsync: renderTarget is not in RGBA or implementation defined format.");if(Fe.__typeReadable===!1)throw new Error("THREE.WebGLRenderer.readRenderTargetPixelsAsync: renderTarget is not in UnsignedByteType or implementation defined type.");const ct=F.createBuffer();F.bindBuffer(F.PIXEL_PACK_BUFFER,ct),F.bufferData(F.PIXEL_PACK_BUFFER,Ae.byteLength,F.STREAM_READ),F.readPixels(O,K,W,Z,D.convert($e),D.convert(lt),0),F.bindBuffer(F.PIXEL_PACK_BUFFER,null);const Lt=Y!==null?De.get(Y).__webglFramebuffer:null;xe.bindFramebuffer(F.FRAMEBUFFER,Lt);const yt=F.fenceSync(F.SYNC_GPU_COMMANDS_COMPLETE,0);return F.flush(),await Ql(F,yt,4),F.bindBuffer(F.PIXEL_PACK_BUFFER,ct),F.getBufferSubData(F.PIXEL_PACK_BUFFER,0,Ae),F.bindBuffer(F.PIXEL_PACK_BUFFER,null),F.deleteBuffer(ct),F.deleteSync(yt),Ae}else throw new Error("THREE.WebGLRenderer.readRenderTargetPixelsAsync: requested read bounds are out of range.")},this.copyFramebufferToTexture=function(T,O=null,K=0){const W=Math.pow(2,-K),Z=Math.floor(T.image.width*W),Ae=Math.floor(T.image.height*W),Ue=O!==null?O.x:0,be=O!==null?O.y:0;ke.setTexture2D(T,0),F.copyTexSubImage2D(F.TEXTURE_2D,K,0,0,Ue,be,Z,Ae),xe.unbindTexture()},this.copyTextureToTexture=function(T,O,K=null,W=null,Z=0,Ae=0){let Ue,be,Pe,ze,$e,lt,Fe,ct,Lt;const yt=T.isCompressedTexture?T.mipmaps[Ae]:T.image;if(K!==null)Ue=K.max.x-K.min.x,be=K.max.y-K.min.y,Pe=K.isBox3?K.max.z-K.min.z:1,ze=K.min.x,$e=K.min.y,lt=K.isBox3?K.min.z:0;else{const dt=Math.pow(2,-Z);Ue=Math.floor(yt.width*dt),be=Math.floor(yt.height*dt),T.isDataArrayTexture?Pe=yt.depth:T.isData3DTexture?Pe=Math.floor(yt.depth*dt):Pe=1,ze=0,$e=0,lt=0}W!==null?(Fe=W.x,ct=W.y,Lt=W.z):(Fe=0,ct=0,Lt=0);const St=D.convert(O.format),Xt=D.convert(O.type);let Oe;O.isData3DTexture?(ke.setTexture3D(O,0),Oe=F.TEXTURE_3D):O.isDataArrayTexture||O.isCompressedArrayTexture?(ke.setTexture2DArray(O,0),Oe=F.TEXTURE_2D_ARRAY):(ke.setTexture2D(O,0),Oe=F.TEXTURE_2D),xe.activeTexture(F.TEXTURE0),xe.pixelStorei(F.UNPACK_FLIP_Y_WEBGL,O.flipY),xe.pixelStorei(F.UNPACK_PREMULTIPLY_ALPHA_WEBGL,O.premultiplyAlpha),xe.pixelStorei(F.UNPACK_ALIGNMENT,O.unpackAlignment);const Kt=xe.getParameter(F.UNPACK_ROW_LENGTH),gt=xe.getParameter(F.UNPACK_IMAGE_HEIGHT),Wn=xe.getParameter(F.UNPACK_SKIP_PIXELS),qt=xe.getParameter(F.UNPACK_SKIP_ROWS),vr=xe.getParameter(F.UNPACK_SKIP_IMAGES);xe.pixelStorei(F.UNPACK_ROW_LENGTH,yt.width),xe.pixelStorei(F.UNPACK_IMAGE_HEIGHT,yt.height),xe.pixelStorei(F.UNPACK_SKIP_PIXELS,ze),xe.pixelStorei(F.UNPACK_SKIP_ROWS,$e),xe.pixelStorei(F.UNPACK_SKIP_IMAGES,lt);const In=T.isDataArrayTexture||T.isData3DTexture,Xn=O.isDataArrayTexture||O.isData3DTexture;if(T.isDepthTexture){const dt=De.get(T),Gt=De.get(O),ln=De.get(dt.__renderTarget),bt=De.get(Gt.__renderTarget);xe.bindFramebuffer(F.READ_FRAMEBUFFER,ln.__webglFramebuffer),xe.bindFramebuffer(F.DRAW_FRAMEBUFFER,bt.__webglFramebuffer);for(let Ot=0;Ot<Pe;Ot++)In&&(F.framebufferTextureLayer(F.READ_FRAMEBUFFER,F.COLOR_ATTACHMENT0,De.get(T).__webglTexture,Z,lt+Ot),F.framebufferTextureLayer(F.DRAW_FRAMEBUFFER,F.COLOR_ATTACHMENT0,De.get(O).__webglTexture,Ae,Lt+Ot)),F.blitFramebuffer(ze,$e,ze+Ue,$e+be,Fe,ct,Fe+Ue,ct+be,F.DEPTH_BUFFER_BIT,F.NEAREST);xe.bindFramebuffer(F.READ_FRAMEBUFFER,null),xe.bindFramebuffer(F.DRAW_FRAMEBUFFER,null)}else if(Z!==0||T.isRenderTargetTexture||De.has(T)){const dt=De.get(T),Gt=De.get(O);xe.bindFramebuffer(F.READ_FRAMEBUFFER,U),xe.bindFramebuffer(F.DRAW_FRAMEBUFFER,H);for(let ln=0;ln<Pe;ln++)In?F.framebufferTextureLayer(F.READ_FRAMEBUFFER,F.COLOR_ATTACHMENT0,dt.__webglTexture,Z,lt+ln):F.framebufferTexture2D(F.READ_FRAMEBUFFER,F.COLOR_ATTACHMENT0,F.TEXTURE_2D,dt.__webglTexture,Z),Xn?F.framebufferTextureLayer(F.DRAW_FRAMEBUFFER,F.COLOR_ATTACHMENT0,Gt.__webglTexture,Ae,Lt+ln):F.framebufferTexture2D(F.DRAW_FRAMEBUFFER,F.COLOR_ATTACHMENT0,F.TEXTURE_2D,Gt.__webglTexture,Ae),Z!==0?F.blitFramebuffer(ze,$e,ze+Ue,$e+be,Fe,ct,Fe+Ue,ct+be,F.COLOR_BUFFER_BIT,F.NEAREST):Xn?F.copyTexSubImage3D(Oe,Ae,Fe,ct,Lt+ln,ze,$e,Ue,be):F.copyTexSubImage2D(Oe,Ae,Fe,ct,ze,$e,Ue,be);xe.bindFramebuffer(F.READ_FRAMEBUFFER,null),xe.bindFramebuffer(F.DRAW_FRAMEBUFFER,null)}else Xn?T.isDataTexture||T.isData3DTexture?F.texSubImage3D(Oe,Ae,Fe,ct,Lt,Ue,be,Pe,St,Xt,yt.data):O.isCompressedArrayTexture?F.compressedTexSubImage3D(Oe,Ae,Fe,ct,Lt,Ue,be,Pe,St,yt.data):F.texSubImage3D(Oe,Ae,Fe,ct,Lt,Ue,be,Pe,St,Xt,yt):T.isDataTexture?F.texSubImage2D(F.TEXTURE_2D,Ae,Fe,ct,Ue,be,St,Xt,yt.data):T.isCompressedTexture?F.compressedTexSubImage2D(F.TEXTURE_2D,Ae,Fe,ct,yt.width,yt.height,St,yt.data):F.texSubImage2D(F.TEXTURE_2D,Ae,Fe,ct,Ue,be,St,Xt,yt);xe.pixelStorei(F.UNPACK_ROW_LENGTH,Kt),xe.pixelStorei(F.UNPACK_IMAGE_HEIGHT,gt),xe.pixelStorei(F.UNPACK_SKIP_PIXELS,Wn),xe.pixelStorei(F.UNPACK_SKIP_ROWS,qt),xe.pixelStorei(F.UNPACK_SKIP_IMAGES,vr),Ae===0&&O.generateMipmaps===!0&&O.mipmapsAutoUpdate===!0&&F.generateMipmap(Oe),xe.unbindTexture()},this.initRenderTarget=function(T){De.get(T).__webglFramebuffer===void 0&&ke.setupRenderTarget(T)},this.initTexture=function(T){T.isCubeTexture?ke.setTextureCube(T,0):T.isData3DTexture?ke.setTexture3D(T,0):T.isDataArrayTexture||T.isCompressedArrayTexture?ke.setTexture2DArray(T,0):ke.setTexture2D(T,0),xe.unbindTexture()},this.resetState=function(){Q=0,P=0,Y=null,xe.reset(),G.reset()},typeof __THREE_DEVTOOLS__<"u"&&__THREE_DEVTOOLS__.dispatchEvent(new CustomEvent("observe",{detail:this}))}get coordinateSystem(){return 2e3}get outputColorSpace(){return this._outputColorSpace}set outputColorSpace(e){this._outputColorSpace=e;const t=this.getContext();t.drawingBufferColorSpace=ut._getDrawingBufferColorSpace(e),t.unpackColorSpace=ut._getUnpackColorSpace()}}const jn={name:"CopyShader",uniforms:{tDiffuse:{value:null},opacity:{value:1}},vertexShader:`

		varying vec2 vUv;

		void main() {

			vUv = uv;
			gl_Position = projectionMatrix * modelViewMatrix * vec4( position, 1.0 );

		}`,fragmentShader:`

		uniform float opacity;

		uniform sampler2D tDiffuse;

		varying vec2 vUv;

		void main() {

			vec4 texel = texture2D( tDiffuse, vUv );
			gl_FragColor = opacity * texel;


		}`};class ai{constructor(){this.isPass=!0,this.enabled=!0,this.needsSwap=!0,this.clear=!1,this.renderToScreen=!1}setSize(){}render(){console.error("THREE.Pass: .render() must be implemented in derived pass.")}dispose(){}}const D0=new Ea(-1,1,1,-1,0,1);class L0 extends Dt{constructor(){super(),this.setAttribute("position",new Ct([-1,3,0,-1,-1,0,3,-1,0],3)),this.setAttribute("uv",new Ct([0,2,0,0,2,0],2))}}const N0=new L0;class ms{constructor(e){this._mesh=new ft(N0,e)}dispose(){this._mesh.geometry.dispose()}render(e){e.render(this._mesh,D0)}get material(){return this._mesh.material}set material(e){this._mesh.material=e}}class I0 extends ai{constructor(e,t="tDiffuse"){super(),this.textureID=t,this.uniforms=null,this.material=null,e instanceof It?(this.uniforms=e.uniforms,this.material=e):e&&(this.uniforms=vn.clone(e.uniforms),this.material=new It({name:e.name!==void 0?e.name:"unspecified",defines:Object.assign({},e.defines),uniforms:this.uniforms,vertexShader:e.vertexShader,fragmentShader:e.fragmentShader})),this._fsQuad=new ms(this.material)}render(e,t,i){this.uniforms[this.textureID]&&(this.uniforms[this.textureID].value=i.texture),this._fsQuad.material=this.material,this.renderToScreen?(e.setRenderTarget(null),this._fsQuad.render(e)):(e.setRenderTarget(t),this.clear&&e.clear(e.autoClearColor,e.autoClearDepth,e.autoClearStencil),this._fsQuad.render(e))}dispose(){this.material.dispose(),this._fsQuad.dispose()}}class Zo extends ai{constructor(e,t){super(),this.scene=e,this.camera=t,this.clear=!0,this.needsSwap=!1,this.inverse=!1}render(e,t,i){const r=e.getContext(),s=e.state;s.buffers.color.setMask(!1),s.buffers.depth.setMask(!1),s.buffers.color.setLocked(!0),s.buffers.depth.setLocked(!0);let a,o;this.inverse?(a=0,o=1):(a=1,o=0),s.buffers.stencil.setTest(!0),s.buffers.stencil.setOp(r.REPLACE,r.REPLACE,r.REPLACE),s.buffers.stencil.setFunc(r.ALWAYS,a,4294967295),s.buffers.stencil.setClear(o),s.buffers.stencil.setLocked(!0),e.setRenderTarget(i),this.clear&&e.clear(),e.render(this.scene,this.camera),e.setRenderTarget(t),this.clear&&e.clear(),e.render(this.scene,this.camera),s.buffers.color.setLocked(!1),s.buffers.depth.setLocked(!1),s.buffers.color.setMask(!0),s.buffers.depth.setMask(!0),s.buffers.stencil.setLocked(!1),s.buffers.stencil.setFunc(r.EQUAL,1,4294967295),s.buffers.stencil.setOp(r.KEEP,r.KEEP,r.KEEP),s.buffers.stencil.setLocked(!0)}}class U0 extends ai{constructor(){super(),this.needsSwap=!1}render(e){e.state.buffers.stencil.setLocked(!1),e.state.buffers.stencil.setTest(!1)}}class F0{constructor(e,t){if(this.renderer=e,this._pixelRatio=e.getPixelRatio(),t===void 0){const i=e.getSize(new ue);this._width=i.width,this._height=i.height,t=new Vt(this._width*this._pixelRatio,this._height*this._pixelRatio,{type:1016}),t.texture.name="EffectComposer.rt1"}else this._width=t.width,this._height=t.height;this.renderTarget1=t,this.renderTarget2=t.clone(),this.renderTarget2.texture.name="EffectComposer.rt2",this.writeBuffer=this.renderTarget1,this.readBuffer=this.renderTarget2,this.renderToScreen=!0,this.passes=[],this.copyPass=new I0(jn),this.copyPass.material.blending=0,this.timer=new Iu}swapBuffers(){const e=this.readBuffer;this.readBuffer=this.writeBuffer,this.writeBuffer=e}addPass(e){this.passes.push(e),e.setSize(this._width*this._pixelRatio,this._height*this._pixelRatio)}insertPass(e,t){this.passes.splice(t,0,e),e.setSize(this._width*this._pixelRatio,this._height*this._pixelRatio)}removePass(e){const t=this.passes.indexOf(e);t!==-1&&this.passes.splice(t,1)}isLastEnabledPass(e){for(let t=e+1;t<this.passes.length;t++)if(this.passes[t].enabled)return!1;return!0}render(e){this.timer.update(),e===void 0&&(e=this.timer.getDelta());const t=this.renderer.getRenderTarget();let i=!1;for(let r=0,s=this.passes.length;r<s;r++){const a=this.passes[r];if(a.enabled!==!1){if(a.renderToScreen=this.renderToScreen&&this.isLastEnabledPass(r),a.render(this.renderer,this.writeBuffer,this.readBuffer,e,i),a.needsSwap){if(i){const o=this.renderer.getContext(),u=this.renderer.state.buffers.stencil;u.setFunc(o.NOTEQUAL,1,4294967295),this.copyPass.render(this.renderer,this.writeBuffer,this.readBuffer,e),u.setFunc(o.EQUAL,1,4294967295)}this.swapBuffers()}Zo!==void 0&&(a instanceof Zo?i=!0:a instanceof U0&&(i=!1))}}this.renderer.setRenderTarget(t)}reset(e){if(e===void 0){const t=this.renderer.getSize(new ue);this._pixelRatio=this.renderer.getPixelRatio(),this._width=t.width,this._height=t.height,e=this.renderTarget1.clone(),e.setSize(this._width*this._pixelRatio,this._height*this._pixelRatio)}this.renderTarget1.dispose(),this.renderTarget2.dispose(),this.renderTarget1=e,this.renderTarget2=e.clone(),this.writeBuffer=this.renderTarget1,this.readBuffer=this.renderTarget2}setSize(e,t){this._width=e,this._height=t;const i=this._width*this._pixelRatio,r=this._height*this._pixelRatio;this.renderTarget1.setSize(i,r),this.renderTarget2.setSize(i,r);for(let s=0;s<this.passes.length;s++)this.passes[s].setSize(i,r)}setPixelRatio(e){this._pixelRatio=e,this.setSize(this._width,this._height)}dispose(){this.renderTarget1.dispose(),this.renderTarget2.dispose(),this.copyPass.dispose()}}const Kr={defines:{PERSPECTIVE_CAMERA:1,SAMPLES:16,NORMAL_VECTOR_TYPE:1,SCREEN_SPACE_RADIUS:0,SCREEN_SPACE_RADIUS_SCALE:100,SCENE_CLIP_BOX:0},uniforms:{tNormal:{value:null},tDepth:{value:null},tNoise:{value:null},resolution:{value:new ue},cameraNear:{value:null},cameraFar:{value:null},cameraProjectionMatrix:{value:new mt},cameraProjectionMatrixInverse:{value:new mt},cameraWorldMatrix:{value:new mt},radius:{value:.25},distanceExponent:{value:1},thickness:{value:1},distanceFallOff:{value:1},scale:{value:1},sceneBoxMin:{value:new z(-1,-1,-1)},sceneBoxMax:{value:new z(1,1,1)}},vertexShader:`

		varying vec2 vUv;

		void main() {
			vUv = uv;
			gl_Position = projectionMatrix * modelViewMatrix * vec4( position, 1.0 );
		}`,fragmentShader:`
		varying vec2 vUv;
		uniform highp sampler2D tNormal;
		uniform highp sampler2D tDepth;
		uniform sampler2D tNoise;
		uniform vec2 resolution;
		uniform float cameraNear;
		uniform float cameraFar;
		uniform mat4 cameraProjectionMatrix;
		uniform mat4 cameraProjectionMatrixInverse;
		uniform mat4 cameraWorldMatrix;
		uniform float radius;
		uniform float distanceExponent;
		uniform float thickness;
		uniform float distanceFallOff;
		uniform float scale;
		#if SCENE_CLIP_BOX == 1
			uniform vec3 sceneBoxMin;
			uniform vec3 sceneBoxMax;
		#endif

		#include <common>
		#include <packing>

		#ifndef FRAGMENT_OUTPUT
		#define FRAGMENT_OUTPUT vec4(vec3(ao), 1.)
		#endif

		vec3 getViewPosition( const in vec2 screenPosition, const in float depth ) {
			#ifdef USE_REVERSED_DEPTH_BUFFER
				vec4 clipSpacePosition = vec4( vec2( screenPosition ) * 2.0 - 1.0, depth, 1.0 );
			#else
				vec4 clipSpacePosition = vec4( vec3( screenPosition, depth ) * 2.0 - 1.0, 1.0 );
			#endif
			vec4 viewSpacePosition = cameraProjectionMatrixInverse * clipSpacePosition;
			return viewSpacePosition.xyz / viewSpacePosition.w;
		}

		float getDepth(const vec2 uv) {
			return textureLod(tDepth, uv.xy, 0.0).r;
		}

		float fetchDepth(const ivec2 uv) {
			return texelFetch(tDepth, uv.xy, 0).r;
		}

		float getViewZ(const in float depth) {
			#if PERSPECTIVE_CAMERA == 1
				return perspectiveDepthToViewZ(depth, cameraNear, cameraFar);
			#else
				return orthographicDepthToViewZ(depth, cameraNear, cameraFar);
			#endif
		}

		vec3 computeNormalFromDepth(const vec2 uv) {
			vec2 size = vec2(textureSize(tDepth, 0));
			ivec2 p = ivec2(uv * size);
			float c0 = fetchDepth(p);
			float l2 = fetchDepth(p - ivec2(2, 0));
			float l1 = fetchDepth(p - ivec2(1, 0));
			float r1 = fetchDepth(p + ivec2(1, 0));
			float r2 = fetchDepth(p + ivec2(2, 0));
			float b2 = fetchDepth(p - ivec2(0, 2));
			float b1 = fetchDepth(p - ivec2(0, 1));
			float t1 = fetchDepth(p + ivec2(0, 1));
			float t2 = fetchDepth(p + ivec2(0, 2));
			float dl = abs((2.0 * l1 - l2) - c0);
			float dr = abs((2.0 * r1 - r2) - c0);
			float db = abs((2.0 * b1 - b2) - c0);
			float dt = abs((2.0 * t1 - t2) - c0);
			vec3 ce = getViewPosition(uv, c0).xyz;
			vec3 dpdx = (dl < dr) ? ce - getViewPosition((uv - vec2(1.0 / size.x, 0.0)), l1).xyz : -ce + getViewPosition((uv + vec2(1.0 / size.x, 0.0)), r1).xyz;
			vec3 dpdy = (db < dt) ? ce - getViewPosition((uv - vec2(0.0, 1.0 / size.y)), b1).xyz : -ce + getViewPosition((uv + vec2(0.0, 1.0 / size.y)), t1).xyz;
			return normalize(cross(dpdx, dpdy));
		}

		vec3 getViewNormal(const vec2 uv) {
			#if NORMAL_VECTOR_TYPE == 2
				return normalize(textureLod(tNormal, uv, 0.).rgb);
			#elif NORMAL_VECTOR_TYPE == 1
				return unpackRGBToNormal(textureLod(tNormal, uv, 0.).rgb);
			#else
				return computeNormalFromDepth(uv);
			#endif
		}

		vec3 getSceneUvAndDepth(vec3 sampleViewPos) {
			vec4 sampleClipPos = cameraProjectionMatrix * vec4(sampleViewPos, 1.);
			vec2 sampleUv = sampleClipPos.xy / sampleClipPos.w * 0.5 + 0.5;
			float sampleSceneDepth = getDepth(sampleUv);
			return vec3(sampleUv, sampleSceneDepth);
		}

		void main() {
			float depth = getDepth(vUv.xy);

			#ifdef USE_REVERSED_DEPTH_BUFFER
				if (depth <= 0.0) {
					discard;
					return;
				}
			#else
				if (depth >= 1.0) {
					discard;
					return;
				}
			#endif
			
			vec3 viewPos = getViewPosition(vUv, depth);
			vec3 viewNormal = getViewNormal(vUv);

			float radiusToUse = radius;
			float distanceFalloffToUse = thickness;
			#if SCREEN_SPACE_RADIUS == 1
				float radiusScale = getViewPosition(vec2(0.5 + float(SCREEN_SPACE_RADIUS_SCALE) / resolution.x, 0.0), depth).x;
				radiusToUse *= radiusScale;
				distanceFalloffToUse *= radiusScale;
			#endif

			#if SCENE_CLIP_BOX == 1
				vec3 worldPos = (cameraWorldMatrix * vec4(viewPos, 1.0)).xyz;
				float boxDistance = length(max(vec3(0.0), max(sceneBoxMin - worldPos, worldPos - sceneBoxMax)));
				if (boxDistance > radiusToUse) {
					discard;
					return;
				}
			#endif

			vec2 noiseResolution = vec2(textureSize(tNoise, 0));
			vec2 noiseUv = vUv * resolution / noiseResolution;
			vec4 noiseTexel = textureLod(tNoise, noiseUv, 0.0);
			vec3 randomVec = noiseTexel.xyz * 2.0 - 1.0;
			vec3 tangent = normalize(vec3(randomVec.xy, 0.));
			vec3 bitangent = vec3(-tangent.y, tangent.x, 0.);
			mat3 kernelMatrix = mat3(tangent, bitangent, vec3(0., 0., 1.));

			const int DIRECTIONS = SAMPLES < 30 ? 3 : 5;
			const int STEPS = (SAMPLES + DIRECTIONS - 1) / DIRECTIONS;
			float ao = 0.0;
			for (int i = 0; i < DIRECTIONS; ++i) {

				float angle = float(i) / float(DIRECTIONS) * PI;
				vec4 sampleDir = vec4(cos(angle), sin(angle), 0., 0.5 + 0.5 * noiseTexel.w);
				sampleDir.xyz = normalize(kernelMatrix * sampleDir.xyz);

				#if PERSPECTIVE_CAMERA == 1
					vec3 viewDir = normalize(-viewPos.xyz);
				#else
					vec3 viewDir = vec3(0., 0., 1.);
				#endif
				vec3 sliceBitangent = normalize(cross(sampleDir.xyz, viewDir));
				vec3 sliceTangent = cross(sliceBitangent, viewDir);
				vec3 normalInSlice = normalize(viewNormal - sliceBitangent * dot(viewNormal, sliceBitangent));

				vec3 tangentToNormalInSlice = cross(normalInSlice, sliceBitangent);
				vec2 cosHorizons = vec2(dot(viewDir, tangentToNormalInSlice), dot(viewDir, -tangentToNormalInSlice));

				for (int j = 0; j < STEPS; ++j) {
					vec3 sampleViewOffset = sampleDir.xyz * radiusToUse * sampleDir.w * pow(float(j + 1) / float(STEPS), distanceExponent);

					vec3 sampleSceneUvDepth = getSceneUvAndDepth(viewPos + sampleViewOffset);
					vec3 sampleSceneViewPos = getViewPosition(sampleSceneUvDepth.xy, sampleSceneUvDepth.z);
					vec3 viewDelta = sampleSceneViewPos - viewPos;
					if (abs(viewDelta.z) < thickness) {
						float sampleCosHorizon = dot(viewDir, normalize(viewDelta));
						cosHorizons.x += max(0., (sampleCosHorizon - cosHorizons.x) * mix(1., 2. / float(j + 2), distanceFallOff));
					}

					sampleSceneUvDepth = getSceneUvAndDepth(viewPos - sampleViewOffset);
					sampleSceneViewPos = getViewPosition(sampleSceneUvDepth.xy, sampleSceneUvDepth.z);
					viewDelta = sampleSceneViewPos - viewPos;
					if (abs(viewDelta.z) < thickness) {
						float sampleCosHorizon = dot(viewDir, normalize(viewDelta));
						cosHorizons.y += max(0., (sampleCosHorizon - cosHorizons.y) * mix(1., 2. / float(j + 2), distanceFallOff));
					}
				}

				vec2 sinHorizons = sqrt(1. - cosHorizons * cosHorizons);
				float nx = dot(normalInSlice, sliceTangent);
				float ny = dot(normalInSlice, viewDir);
				float nxb = 1. / 2. * (acos(cosHorizons.y) - acos(cosHorizons.x) + sinHorizons.x * cosHorizons.x - sinHorizons.y * cosHorizons.y);
				float nyb = 1. / 2. * (2. - cosHorizons.x * cosHorizons.x - cosHorizons.y * cosHorizons.y);
				float occlusion = nx * nxb + ny * nyb;
				ao += occlusion;
			}

			ao = clamp(ao / float(DIRECTIONS), 0., 1.);
		#if SCENE_CLIP_BOX == 1
			ao = mix(ao, 1., smoothstep(0., radiusToUse, boxDistance));
		#endif
			ao = pow(ao, scale);

			gl_FragColor = FRAGMENT_OUTPUT;
		}`},Jr={defines:{PERSPECTIVE_CAMERA:1},uniforms:{tDepth:{value:null},cameraNear:{value:null},cameraFar:{value:null}},vertexShader:`
		varying vec2 vUv;

		void main() {
			vUv = uv;
			gl_Position = projectionMatrix * modelViewMatrix * vec4( position, 1.0 );
		}`,fragmentShader:`
		uniform sampler2D tDepth;
		uniform float cameraNear;
		uniform float cameraFar;
		varying vec2 vUv;

		#include <packing>

		float getLinearDepth( const in vec2 screenPosition ) {
			#if PERSPECTIVE_CAMERA == 1
				float fragCoordZ = texture2D( tDepth, screenPosition ).x;
				float viewZ = perspectiveDepthToViewZ( fragCoordZ, cameraNear, cameraFar );
				return viewZToOrthographicDepth( viewZ, cameraNear, cameraFar );
			#else
				return texture2D( tDepth, screenPosition ).x;
			#endif
		}

		void main() {
			float depth = getLinearDepth( vUv );
			gl_FragColor = vec4( vec3( 1.0 - depth ), 1.0 );

		}`},Ys={uniforms:{tDiffuse:{value:null},intensity:{value:1}},vertexShader:`
		varying vec2 vUv;

		void main() {
			vUv = uv;
			gl_Position = projectionMatrix * modelViewMatrix * vec4( position, 1.0 );
		}`,fragmentShader:`
		uniform float intensity;
		uniform sampler2D tDiffuse;
		varying vec2 vUv;

		void main() {
			vec4 texel = texture2D( tDiffuse, vUv );
			gl_FragColor = vec4(mix(vec3(1.), texel.rgb, intensity), texel.a);
		}`};function O0(n=5){const e=Math.floor(n)%2===0?Math.floor(n)+1:Math.floor(n),t=B0(e),i=t.length,r=new Uint8Array(i*4);for(let a=0;a<i;++a){const o=t[a],u=2*Math.PI*o/i,l=new z(Math.cos(u),Math.sin(u),0).normalize();r[a*4]=(l.x*.5+.5)*255,r[a*4+1]=(l.y*.5+.5)*255,r[a*4+2]=127,r[a*4+3]=255}const s=new fs(r,e,e);return s.wrapS=1e3,s.wrapT=1e3,s.needsUpdate=!0,s}function B0(n){const e=Math.floor(n)%2===0?Math.floor(n)+1:Math.floor(n),t=e*e,i=Array(t).fill(0);let r=Math.floor(e/2),s=e-1;for(let a=1;a<=t;){if(r===-1&&s===e?(s=e-2,r=0):(s===e&&(s=0),r<0&&(r=e-1)),i[r*e+s]!==0){s-=2,r++;continue}else i[r*e+s]=a++;s++,r--}return i}const $r={defines:{SAMPLES:16,SAMPLE_VECTORS:Hl(16,2,1),NORMAL_VECTOR_TYPE:1},uniforms:{tDiffuse:{value:null},tNormal:{value:null},tDepth:{value:null},tNoise:{value:null},resolution:{value:new ue},cameraProjectionMatrixInverse:{value:new mt},lumaPhi:{value:5},depthPhi:{value:5},normalPhi:{value:5},radius:{value:4},index:{value:0}},vertexShader:`

		varying vec2 vUv;

		void main() {
			vUv = uv;
			gl_Position = projectionMatrix * modelViewMatrix * vec4( position, 1.0 );
		}`,fragmentShader:`

		varying vec2 vUv;

		uniform sampler2D tDiffuse;
		uniform sampler2D tNormal;
		uniform sampler2D tDepth;
		uniform sampler2D tNoise;
		uniform vec2 resolution;
		uniform mat4 cameraProjectionMatrixInverse;
		uniform float lumaPhi;
		uniform float depthPhi;
		uniform float normalPhi;
		uniform float radius;
		uniform int index;

		#include <common>
		#include <packing>

		#ifndef SAMPLE_LUMINANCE
		#define SAMPLE_LUMINANCE dot(vec3(0.2125, 0.7154, 0.0721), a)
		#endif

		#ifndef FRAGMENT_OUTPUT
		#define FRAGMENT_OUTPUT vec4(denoised, 1.)
		#endif

		float getLuminance(const in vec3 a) {
			return SAMPLE_LUMINANCE;
		}

		const vec3 poissonDisk[SAMPLES] = SAMPLE_VECTORS;

		vec3 getViewPosition( const in vec2 screenPosition, const in float depth ) {
			#ifdef USE_REVERSED_DEPTH_BUFFER
				vec4 clipSpacePosition = vec4( vec2( screenPosition ) * 2.0 - 1.0, depth, 1.0 );
			#else
				vec4 clipSpacePosition = vec4( vec3( screenPosition, depth ) * 2.0 - 1.0, 1.0 );
			#endif
			vec4 viewSpacePosition = cameraProjectionMatrixInverse * clipSpacePosition;
			return viewSpacePosition.xyz / viewSpacePosition.w;
		}

		float getDepth(const vec2 uv) {
			return textureLod(tDepth, uv.xy, 0.0).r;
		}

		float fetchDepth(const ivec2 uv) {
			return texelFetch(tDepth, uv.xy, 0).r;
		}

		vec3 computeNormalFromDepth(const vec2 uv) {
			vec2 size = vec2(textureSize(tDepth, 0));
			ivec2 p = ivec2(uv * size);
			float c0 = fetchDepth(p);
			float l2 = fetchDepth(p - ivec2(2, 0));
			float l1 = fetchDepth(p - ivec2(1, 0));
			float r1 = fetchDepth(p + ivec2(1, 0));
			float r2 = fetchDepth(p + ivec2(2, 0));
			float b2 = fetchDepth(p - ivec2(0, 2));
			float b1 = fetchDepth(p - ivec2(0, 1));
			float t1 = fetchDepth(p + ivec2(0, 1));
			float t2 = fetchDepth(p + ivec2(0, 2));
			float dl = abs((2.0 * l1 - l2) - c0);
			float dr = abs((2.0 * r1 - r2) - c0);
			float db = abs((2.0 * b1 - b2) - c0);
			float dt = abs((2.0 * t1 - t2) - c0);
			vec3 ce = getViewPosition(uv, c0).xyz;
			vec3 dpdx = (dl < dr) ?  ce - getViewPosition((uv - vec2(1.0 / size.x, 0.0)), l1).xyz
									: -ce + getViewPosition((uv + vec2(1.0 / size.x, 0.0)), r1).xyz;
			vec3 dpdy = (db < dt) ?  ce - getViewPosition((uv - vec2(0.0, 1.0 / size.y)), b1).xyz
									: -ce + getViewPosition((uv + vec2(0.0, 1.0 / size.y)), t1).xyz;
			return normalize(cross(dpdx, dpdy));
		}

		vec3 getViewNormal(const vec2 uv) {
		#if NORMAL_VECTOR_TYPE == 2
			return normalize(textureLod(tNormal, uv, 0.).rgb);
		#elif NORMAL_VECTOR_TYPE == 1
			return unpackRGBToNormal(textureLod(tNormal, uv, 0.).rgb);
		#else
			return computeNormalFromDepth(uv);
		#endif
		}

		void denoiseSample(in vec3 center, in vec3 viewNormal, in vec3 viewPos, in vec2 sampleUv, inout vec3 denoised, inout float totalWeight) {
			vec4 sampleTexel = textureLod(tDiffuse, sampleUv, 0.0);
			float sampleDepth = getDepth(sampleUv);
			vec3 sampleNormal = getViewNormal(sampleUv);
			vec3 neighborColor = sampleTexel.rgb;
			vec3 viewPosSample = getViewPosition(sampleUv, sampleDepth);

			float normalDiff = dot(viewNormal, sampleNormal);
			float normalSimilarity = pow(max(normalDiff, 0.), normalPhi);
			float lumaDiff = abs(getLuminance(neighborColor) - getLuminance(center));
			float lumaSimilarity = max(1.0 - lumaDiff / lumaPhi, 0.0);
			float depthDiff = abs(dot(viewPos - viewPosSample, viewNormal));
			float depthSimilarity = max(1. - depthDiff / depthPhi, 0.);
			float w = lumaSimilarity * depthSimilarity * normalSimilarity;

			denoised += w * neighborColor;
			totalWeight += w;
		}

		void main() {
			float depth = getDepth(vUv.xy);
			vec3 viewNormal = getViewNormal(vUv);
			if (depth == 1. || dot(viewNormal, viewNormal) == 0.) {
				discard;
				return;
			}
			vec4 texel = textureLod(tDiffuse, vUv, 0.0);
			vec3 center = texel.rgb;
			vec3 viewPos = getViewPosition(vUv, depth);

			vec2 noiseResolution = vec2(textureSize(tNoise, 0));
			vec2 noiseUv = vUv * resolution / noiseResolution;
			vec4 noiseTexel = textureLod(tNoise, noiseUv, 0.0);
      		vec2 noiseVec = vec2(sin(noiseTexel[index % 4] * 2. * PI), cos(noiseTexel[index % 4] * 2. * PI));
    		mat2 rotationMatrix = mat2(noiseVec.x, -noiseVec.y, noiseVec.x, noiseVec.y);

			float totalWeight = 1.0;
			vec3 denoised = texel.rgb;
			for (int i = 0; i < SAMPLES; i++) {
				vec3 sampleDir = poissonDisk[i];
				vec2 offset = rotationMatrix * (sampleDir.xy * (1. + sampleDir.z * (radius - 1.)) / resolution);
				vec2 sampleUv = vUv + offset;
				denoiseSample(center, viewNormal, viewPos, sampleUv, denoised, totalWeight);
			}

			if (totalWeight > 0.) {
				denoised /= totalWeight;
			}
			gl_FragColor = FRAGMENT_OUTPUT;
		}`};function Hl(n,e,t){const i=z0(n,e,t);let r="vec3[SAMPLES](";for(let s=0;s<n;s++){const a=i[s];r+=`vec3(${a.x}, ${a.y}, ${a.z})${s<n-1?",":")"}`}return r}function z0(n,e,t){const i=[];for(let r=0;r<n;r++){const s=2*Math.PI*e*r/n,a=Math.pow(r/(n-1),t);i.push(new z(Math.cos(s),Math.sin(s),a))}return i}class G0{constructor(e=Math){this.grad3=[[1,1,0],[-1,1,0],[1,-1,0],[-1,-1,0],[1,0,1],[-1,0,1],[1,0,-1],[-1,0,-1],[0,1,1],[0,-1,1],[0,1,-1],[0,-1,-1]],this.grad4=[[0,1,1,1],[0,1,1,-1],[0,1,-1,1],[0,1,-1,-1],[0,-1,1,1],[0,-1,1,-1],[0,-1,-1,1],[0,-1,-1,-1],[1,0,1,1],[1,0,1,-1],[1,0,-1,1],[1,0,-1,-1],[-1,0,1,1],[-1,0,1,-1],[-1,0,-1,1],[-1,0,-1,-1],[1,1,0,1],[1,1,0,-1],[1,-1,0,1],[1,-1,0,-1],[-1,1,0,1],[-1,1,0,-1],[-1,-1,0,1],[-1,-1,0,-1],[1,1,1,0],[1,1,-1,0],[1,-1,1,0],[1,-1,-1,0],[-1,1,1,0],[-1,1,-1,0],[-1,-1,1,0],[-1,-1,-1,0]],this.p=[];for(let t=0;t<256;t++)this.p[t]=Math.floor(e.random()*256);this.perm=[];for(let t=0;t<512;t++)this.perm[t]=this.p[t&255];this.simplex=[[0,1,2,3],[0,1,3,2],[0,0,0,0],[0,2,3,1],[0,0,0,0],[0,0,0,0],[0,0,0,0],[1,2,3,0],[0,2,1,3],[0,0,0,0],[0,3,1,2],[0,3,2,1],[0,0,0,0],[0,0,0,0],[0,0,0,0],[1,3,2,0],[0,0,0,0],[0,0,0,0],[0,0,0,0],[0,0,0,0],[0,0,0,0],[0,0,0,0],[0,0,0,0],[0,0,0,0],[1,2,0,3],[0,0,0,0],[1,3,0,2],[0,0,0,0],[0,0,0,0],[0,0,0,0],[2,3,0,1],[2,3,1,0],[1,0,2,3],[1,0,3,2],[0,0,0,0],[0,0,0,0],[0,0,0,0],[2,0,3,1],[0,0,0,0],[2,1,3,0],[0,0,0,0],[0,0,0,0],[0,0,0,0],[0,0,0,0],[0,0,0,0],[0,0,0,0],[0,0,0,0],[0,0,0,0],[2,0,1,3],[0,0,0,0],[0,0,0,0],[0,0,0,0],[3,0,1,2],[3,0,2,1],[0,0,0,0],[3,1,2,0],[2,1,0,3],[0,0,0,0],[0,0,0,0],[0,0,0,0],[3,1,0,2],[0,0,0,0],[3,2,0,1],[3,2,1,0]]}noise(e,t){let i,r,s;const a=.5*(Math.sqrt(3)-1),o=(e+t)*a,u=Math.floor(e+o),l=Math.floor(t+o),c=(3-Math.sqrt(3))/6,h=(u+l)*c,f=u-h,d=l-h,p=e-f,_=t-d;let m,g;p>_?(m=1,g=0):(m=0,g=1);const x=p-m+c,M=_-g+c,S=p-1+2*c,E=_-1+2*c,A=u&255,v=l&255,b=this.perm[A+this.perm[v]]%12,N=this.perm[A+m+this.perm[v+g]]%12,w=this.perm[A+1+this.perm[v+1]]%12;let C=.5-p*p-_*_;C<0?i=0:(C*=C,i=C*C*this._dot(this.grad3[b],p,_));let L=.5-x*x-M*M;L<0?r=0:(L*=L,r=L*L*this._dot(this.grad3[N],x,M));let k=.5-S*S-E*E;return k<0?s=0:(k*=k,s=k*k*this._dot(this.grad3[w],S,E)),70*(i+r+s)}noise3d(e,t,i){let r,s,a,o;const l=(e+t+i)*.3333333333333333,c=Math.floor(e+l),h=Math.floor(t+l),f=Math.floor(i+l),d=1/6,p=(c+h+f)*d,_=c-p,m=h-p,g=f-p,x=e-_,M=t-m,S=i-g;let E,A,v,b,N,w;x>=M?M>=S?(E=1,A=0,v=0,b=1,N=1,w=0):x>=S?(E=1,A=0,v=0,b=1,N=0,w=1):(E=0,A=0,v=1,b=1,N=0,w=1):M<S?(E=0,A=0,v=1,b=0,N=1,w=1):x<S?(E=0,A=1,v=0,b=0,N=1,w=1):(E=0,A=1,v=0,b=1,N=1,w=0);const C=x-E+d,L=M-A+d,k=S-v+d,U=x-b+2*d,H=M-N+2*d,Q=S-w+2*d,P=x-1+3*d,Y=M-1+3*d,B=S-1+3*d,X=c&255,q=h&255,fe=f&255,ae=this.perm[X+this.perm[q+this.perm[fe]]]%12,J=this.perm[X+E+this.perm[q+A+this.perm[fe+v]]]%12,le=this.perm[X+b+this.perm[q+N+this.perm[fe+w]]]%12,we=this.perm[X+1+this.perm[q+1+this.perm[fe+1]]]%12;let ye=.6-x*x-M*M-S*S;ye<0?r=0:(ye*=ye,r=ye*ye*this._dot3(this.grad3[ae],x,M,S));let ce=.6-C*C-L*L-k*k;ce<0?s=0:(ce*=ce,s=ce*ce*this._dot3(this.grad3[J],C,L,k));let Ie=.6-U*U-H*H-Q*Q;Ie<0?a=0:(Ie*=Ie,a=Ie*Ie*this._dot3(this.grad3[le],U,H,Q));let rt=.6-P*P-Y*Y-B*B;return rt<0?o=0:(rt*=rt,o=rt*rt*this._dot3(this.grad3[we],P,Y,B)),32*(r+s+a+o)}noise4d(e,t,i,r){const s=this.grad4,a=this.simplex,o=this.perm,u=(Math.sqrt(5)-1)/4,l=(5-Math.sqrt(5))/20;let c,h,f,d,p;const _=(e+t+i+r)*u,m=Math.floor(e+_),g=Math.floor(t+_),x=Math.floor(i+_),M=Math.floor(r+_),S=(m+g+x+M)*l,E=m-S,A=g-S,v=x-S,b=M-S,N=e-E,w=t-A,C=i-v,L=r-b,k=N>w?32:0,U=N>C?16:0,H=w>C?8:0,Q=N>L?4:0,P=w>L?2:0,Y=C>L?1:0,B=k+U+H+Q+P+Y,X=a[B][0]>=3?1:0,q=a[B][1]>=3?1:0,fe=a[B][2]>=3?1:0,ae=a[B][3]>=3?1:0,J=a[B][0]>=2?1:0,le=a[B][1]>=2?1:0,we=a[B][2]>=2?1:0,ye=a[B][3]>=2?1:0,ce=a[B][0]>=1?1:0,Ie=a[B][1]>=1?1:0,rt=a[B][2]>=1?1:0,Be=a[B][3]>=1?1:0,He=N-X+l,Qe=w-q+l,se=C-fe+l,de=L-ae+l,ge=N-J+2*l,Re=w-le+2*l,Me=C-we+2*l,Ve=L-ye+2*l,Ne=N-ce+3*l,je=w-Ie+3*l,Je=C-rt+3*l,st=L-Be+3*l,F=N-1+4*l,vt=w-1+4*l,We=C-1+4*l,ot=L-1+4*l,xe=m&255,_t=g&255,De=x&255,ke=M&255,R=o[xe+o[_t+o[De+o[ke]]]]%32,y=o[xe+X+o[_t+q+o[De+fe+o[ke+ae]]]]%32,V=o[xe+J+o[_t+le+o[De+we+o[ke+ye]]]]%32,oe=o[xe+ce+o[_t+Ie+o[De+rt+o[ke+Be]]]]%32,re=o[xe+1+o[_t+1+o[De+1+o[ke+1]]]]%32;let he=.6-N*N-w*w-C*C-L*L;he<0?c=0:(he*=he,c=he*he*this._dot4(s[R],N,w,C,L));let me=.6-He*He-Qe*Qe-se*se-de*de;me<0?h=0:(me*=me,h=me*me*this._dot4(s[y],He,Qe,se,de));let j=.6-ge*ge-Re*Re-Me*Me-Ve*Ve;j<0?f=0:(j*=j,f=j*j*this._dot4(s[V],ge,Re,Me,Ve));let te=.6-Ne*Ne-je*je-Je*Je-st*st;te<0?d=0:(te*=te,d=te*te*this._dot4(s[oe],Ne,je,Je,st));let _e=.6-F*F-vt*vt-We*We-ot*ot;return _e<0?p=0:(_e*=_e,p=_e*_e*this._dot4(s[re],F,vt,We,ot)),27*(c+h+f+d+p)}_dot(e,t,i){return e[0]*t+e[1]*i}_dot3(e,t,i,r){return e[0]*t+e[1]*i+e[2]*r}_dot4(e,t,i,r,s){return e[0]*t+e[1]*i+e[2]*r+e[3]*s}}class gn extends ai{constructor(e,t,i=512,r=512,s,a,o){super(),this.width=i,this.height=r,this.clear=!0,this.camera=t,this.scene=e,this.output=0,this._renderGBuffer=!0,this._visibilityCache=[],this.blendIntensity=1,this.pdRings=2,this.pdRadiusExponent=2,this.pdSamples=16,this.gtaoNoiseTexture=O0(),this.pdNoiseTexture=this._generateNoise(),this.gtaoRenderTarget=new Vt(this.width,this.height,{type:1016,depthBuffer:!1}),this.pdRenderTarget=this.gtaoRenderTarget.clone(),this.gtaoMaterial=new It({defines:Object.assign({},Kr.defines),uniforms:vn.clone(Kr.uniforms),vertexShader:Kr.vertexShader,fragmentShader:Kr.fragmentShader,blending:0,depthTest:!1,depthWrite:!1}),this.gtaoMaterial.defines.PERSPECTIVE_CAMERA=this.camera.isPerspectiveCamera?1:0,this.gtaoMaterial.uniforms.tNoise.value=this.gtaoNoiseTexture,this.gtaoMaterial.uniforms.resolution.value.set(this.width,this.height),this.gtaoMaterial.uniforms.cameraNear.value=this.camera.near,this.gtaoMaterial.uniforms.cameraFar.value=this.camera.far,this.normalMaterial=new Tu,this.normalMaterial.blending=0,this.pdMaterial=new It({defines:Object.assign({},$r.defines),uniforms:vn.clone($r.uniforms),vertexShader:$r.vertexShader,fragmentShader:$r.fragmentShader,depthTest:!1,depthWrite:!1}),this.pdMaterial.uniforms.tDiffuse.value=this.gtaoRenderTarget.texture,this.pdMaterial.uniforms.tNoise.value=this.pdNoiseTexture,this.pdMaterial.uniforms.resolution.value.set(this.width,this.height),this.pdMaterial.uniforms.lumaPhi.value=10,this.pdMaterial.uniforms.depthPhi.value=2,this.pdMaterial.uniforms.normalPhi.value=3,this.pdMaterial.uniforms.radius.value=8,this.depthRenderMaterial=new It({defines:Object.assign({},Jr.defines),uniforms:vn.clone(Jr.uniforms),vertexShader:Jr.vertexShader,fragmentShader:Jr.fragmentShader,blending:0}),this.depthRenderMaterial.uniforms.cameraNear.value=this.camera.near,this.depthRenderMaterial.uniforms.cameraFar.value=this.camera.far,this.copyMaterial=new It({uniforms:vn.clone(jn.uniforms),vertexShader:jn.vertexShader,fragmentShader:jn.fragmentShader,transparent:!0,depthTest:!1,depthWrite:!1,blendSrc:208,blendDst:200,blendEquation:100,blendSrcAlpha:206,blendDstAlpha:200,blendEquationAlpha:100}),this.blendMaterial=new It({uniforms:vn.clone(Ys.uniforms),vertexShader:Ys.vertexShader,fragmentShader:Ys.fragmentShader,transparent:!0,depthTest:!1,depthWrite:!1,blending:5,blendSrc:208,blendDst:200,blendEquation:100,blendSrcAlpha:206,blendDstAlpha:200,blendEquationAlpha:100}),this._fsQuad=new ms(null),this._originalClearColor=new Ye,this.setGBuffer(s?s.depthTexture:void 0,s?s.normalTexture:void 0),a!==void 0&&this.updateGtaoMaterial(a),o!==void 0&&this.updatePdMaterial(o)}setSize(e,t){this.width=e,this.height=t,this.gtaoRenderTarget.setSize(e,t),this.normalRenderTarget&&this.normalRenderTarget.setSize(e,t),this.pdRenderTarget.setSize(e,t),this.gtaoMaterial.uniforms.resolution.value.set(e,t),this.gtaoMaterial.uniforms.cameraProjectionMatrix.value.copy(this.camera.projectionMatrix),this.gtaoMaterial.uniforms.cameraProjectionMatrixInverse.value.copy(this.camera.projectionMatrixInverse),this.pdMaterial.uniforms.resolution.value.set(e,t),this.pdMaterial.uniforms.cameraProjectionMatrixInverse.value.copy(this.camera.projectionMatrixInverse)}dispose(){this.gtaoNoiseTexture.dispose(),this.pdNoiseTexture.dispose(),this.normalRenderTarget&&this.normalRenderTarget.dispose(),this.gtaoRenderTarget.dispose(),this.pdRenderTarget.dispose(),this.normalMaterial.dispose(),this.pdMaterial.dispose(),this.copyMaterial.dispose(),this.depthRenderMaterial.dispose(),this._fsQuad.dispose()}get gtaoMap(){return this.pdRenderTarget.texture}setGBuffer(e,t){if(e!==void 0)this.depthTexture=e,this.normalTexture=t,this._renderGBuffer=!1;else{if(this.normalRenderTarget===void 0){const r=new ei;r.format=1027,r.type=1020,this.normalRenderTarget=new Vt(this.width,this.height,{minFilter:1003,magFilter:1003,type:1016,depthTexture:r})}this.depthTexture=this.normalRenderTarget.depthTexture,this.normalTexture=this.normalRenderTarget.texture,this._renderGBuffer=!0}const i=this.normalTexture?1:0;this.gtaoMaterial.defines.NORMAL_VECTOR_TYPE=i,this.gtaoMaterial.needsUpdate=!0,this.gtaoMaterial.uniforms.tNormal.value=this.normalTexture,this.gtaoMaterial.uniforms.tDepth.value=this.depthTexture,this.pdMaterial.defines.NORMAL_VECTOR_TYPE=i,this.pdMaterial.needsUpdate=!0,this.pdMaterial.uniforms.tNormal.value=this.normalTexture,this.pdMaterial.uniforms.tDepth.value=this.depthTexture,this.depthRenderMaterial.uniforms.tDepth.value=this.depthTexture}setSceneClipBox(e){e?(this.gtaoMaterial.needsUpdate=this.gtaoMaterial.defines.SCENE_CLIP_BOX!==1,this.gtaoMaterial.defines.SCENE_CLIP_BOX=1,this.gtaoMaterial.uniforms.sceneBoxMin.value.copy(e.min),this.gtaoMaterial.uniforms.sceneBoxMax.value.copy(e.max)):(this.gtaoMaterial.needsUpdate=this.gtaoMaterial.defines.SCENE_CLIP_BOX===0,this.gtaoMaterial.defines.SCENE_CLIP_BOX=0)}updateGtaoMaterial(e){e.radius!==void 0&&(this.gtaoMaterial.uniforms.radius.value=e.radius),e.distanceExponent!==void 0&&(this.gtaoMaterial.uniforms.distanceExponent.value=e.distanceExponent),e.thickness!==void 0&&(this.gtaoMaterial.uniforms.thickness.value=e.thickness),e.distanceFallOff!==void 0&&(this.gtaoMaterial.uniforms.distanceFallOff.value=e.distanceFallOff,this.gtaoMaterial.needsUpdate=!0),e.scale!==void 0&&(this.gtaoMaterial.uniforms.scale.value=e.scale),e.samples!==void 0&&e.samples!==this.gtaoMaterial.defines.SAMPLES&&(this.gtaoMaterial.defines.SAMPLES=e.samples,this.gtaoMaterial.needsUpdate=!0),e.screenSpaceRadius!==void 0&&(e.screenSpaceRadius?1:0)!==this.gtaoMaterial.defines.SCREEN_SPACE_RADIUS&&(this.gtaoMaterial.defines.SCREEN_SPACE_RADIUS=e.screenSpaceRadius?1:0,this.gtaoMaterial.needsUpdate=!0)}updatePdMaterial(e){let t=!1;e.lumaPhi!==void 0&&(this.pdMaterial.uniforms.lumaPhi.value=e.lumaPhi),e.depthPhi!==void 0&&(this.pdMaterial.uniforms.depthPhi.value=e.depthPhi),e.normalPhi!==void 0&&(this.pdMaterial.uniforms.normalPhi.value=e.normalPhi),e.radius!==void 0&&e.radius!==this.radius&&(this.pdMaterial.uniforms.radius.value=e.radius),e.radiusExponent!==void 0&&e.radiusExponent!==this.pdRadiusExponent&&(this.pdRadiusExponent=e.radiusExponent,t=!0),e.rings!==void 0&&e.rings!==this.pdRings&&(this.pdRings=e.rings,t=!0),e.samples!==void 0&&e.samples!==this.pdSamples&&(this.pdSamples=e.samples,t=!0),t&&(this.pdMaterial.defines.SAMPLES=this.pdSamples,this.pdMaterial.defines.SAMPLE_VECTORS=Hl(this.pdSamples,this.pdRings,this.pdRadiusExponent),this.pdMaterial.needsUpdate=!0)}render(e,t,i){switch(this._renderGBuffer&&(this._overrideVisibility(),this._renderOverride(e,this.normalMaterial,this.normalRenderTarget,7829503,1),this._restoreVisibility()),this.gtaoMaterial.uniforms.cameraNear.value=this.camera.near,this.gtaoMaterial.uniforms.cameraFar.value=this.camera.far,this.gtaoMaterial.uniforms.cameraProjectionMatrix.value.copy(this.camera.projectionMatrix),this.gtaoMaterial.uniforms.cameraProjectionMatrixInverse.value.copy(this.camera.projectionMatrixInverse),this.gtaoMaterial.uniforms.cameraWorldMatrix.value.copy(this.camera.matrixWorld),this._renderPass(e,this.gtaoMaterial,this.gtaoRenderTarget,16777215,1),this.pdMaterial.uniforms.cameraProjectionMatrixInverse.value.copy(this.camera.projectionMatrixInverse),this._renderPass(e,this.pdMaterial,this.pdRenderTarget,16777215,1),this.output){case gn.OUTPUT.Off:break;case gn.OUTPUT.Diffuse:this.copyMaterial.uniforms.tDiffuse.value=i.texture,this.copyMaterial.blending=0,this._renderPass(e,this.copyMaterial,this.renderToScreen?null:t);break;case gn.OUTPUT.AO:this.copyMaterial.uniforms.tDiffuse.value=this.gtaoRenderTarget.texture,this.copyMaterial.blending=0,this._renderPass(e,this.copyMaterial,this.renderToScreen?null:t);break;case gn.OUTPUT.Denoise:this.copyMaterial.uniforms.tDiffuse.value=this.pdRenderTarget.texture,this.copyMaterial.blending=0,this._renderPass(e,this.copyMaterial,this.renderToScreen?null:t);break;case gn.OUTPUT.Depth:this.depthRenderMaterial.uniforms.cameraNear.value=this.camera.near,this.depthRenderMaterial.uniforms.cameraFar.value=this.camera.far,this._renderPass(e,this.depthRenderMaterial,this.renderToScreen?null:t);break;case gn.OUTPUT.Normal:this.copyMaterial.uniforms.tDiffuse.value=this.normalTexture||null,this.copyMaterial.blending=0,this._renderPass(e,this.copyMaterial,this.renderToScreen?null:t);break;case gn.OUTPUT.Default:this.copyMaterial.uniforms.tDiffuse.value=i.texture,this.copyMaterial.blending=0,this._renderPass(e,this.copyMaterial,this.renderToScreen?null:t),this.blendMaterial.uniforms.intensity.value=this.blendIntensity,this.blendMaterial.uniforms.tDiffuse.value=this.pdRenderTarget.texture,this._renderPass(e,this.blendMaterial,this.renderToScreen?null:t);break;default:console.warn("THREE.GTAOPass: Unknown output type.")}}_renderPass(e,t,i,r,s){e.getClearColor(this._originalClearColor);const a=e.getClearAlpha(),o=e.autoClear;e.setRenderTarget(i),e.autoClear=!1,r!=null&&(e.setClearColor(r),e.setClearAlpha(s||0),e.clear()),this._fsQuad.material=t,this._fsQuad.render(e),e.autoClear=o,e.setClearColor(this._originalClearColor),e.setClearAlpha(a)}_renderOverride(e,t,i,r,s){e.getClearColor(this._originalClearColor);const a=e.getClearAlpha(),o=e.autoClear;e.setRenderTarget(i),e.autoClear=!1,r=t.clearColor||r,s=t.clearAlpha||s,r!=null&&(e.setClearColor(r),e.setClearAlpha(s||0),e.clear()),this.scene.overrideMaterial=t,e.render(this.scene,this.camera),this.scene.overrideMaterial=null,e.autoClear=o,e.setClearColor(this._originalClearColor),e.setClearAlpha(a)}_overrideVisibility(){const e=this.scene,t=this._visibilityCache;e.traverse(function(i){(i.isPoints||i.isLine||i.isLine2)&&i.visible&&(i.visible=!1,t.push(i))})}_restoreVisibility(){const e=this._visibilityCache;for(let t=0;t<e.length;t++)e[t].visible=!0;e.length=0}_generateNoise(e=64){const t=new G0,i=e*e*4,r=new Uint8Array(i);for(let a=0;a<e;a++)for(let o=0;o<e;o++){const u=a,l=o;r[(a*e+o)*4]=(t.noise(u,l)*.5+.5)*255,r[(a*e+o)*4+1]=(t.noise(u+e,l)*.5+.5)*255,r[(a*e+o)*4+2]=(t.noise(u,l+e)*.5+.5)*255,r[(a*e+o)*4+3]=(t.noise(u+e,l+e)*.5+.5)*255}const s=new fs(r,e,e,1023,1009);return s.wrapS=1e3,s.wrapT=1e3,s.needsUpdate=!0,s}}gn.OUTPUT={Off:-1,Default:0,Diffuse:1,Depth:2,Normal:3,AO:4,Denoise:5};const Qr={name:"OutputShader",uniforms:{tDiffuse:{value:null},toneMappingExposure:{value:1}},vertexShader:`
		precision highp float;

		uniform mat4 modelViewMatrix;
		uniform mat4 projectionMatrix;

		attribute vec3 position;
		attribute vec2 uv;

		varying vec2 vUv;

		void main() {

			vUv = uv;
			gl_Position = projectionMatrix * modelViewMatrix * vec4( position, 1.0 );

		}`,fragmentShader:`

		precision highp float;

		uniform sampler2D tDiffuse;

		#include <tonemapping_pars_fragment>
		#include <colorspace_pars_fragment>

		varying vec2 vUv;

		void main() {

			gl_FragColor = texture2D( tDiffuse, vUv );

			// tone mapping

			#ifdef LINEAR_TONE_MAPPING

				gl_FragColor.rgb = LinearToneMapping( gl_FragColor.rgb );

			#elif defined( REINHARD_TONE_MAPPING )

				gl_FragColor.rgb = ReinhardToneMapping( gl_FragColor.rgb );

			#elif defined( CINEON_TONE_MAPPING )

				gl_FragColor.rgb = CineonToneMapping( gl_FragColor.rgb );

			#elif defined( ACES_FILMIC_TONE_MAPPING )

				gl_FragColor.rgb = ACESFilmicToneMapping( gl_FragColor.rgb );

			#elif defined( AGX_TONE_MAPPING )

				gl_FragColor.rgb = AgXToneMapping( gl_FragColor.rgb );

			#elif defined( NEUTRAL_TONE_MAPPING )

				gl_FragColor.rgb = NeutralToneMapping( gl_FragColor.rgb );

			#elif defined( CUSTOM_TONE_MAPPING )

				gl_FragColor.rgb = CustomToneMapping( gl_FragColor.rgb );

			#endif

			// color space

			#ifdef SRGB_TRANSFER

				gl_FragColor = sRGBTransferOETF( gl_FragColor );

			#endif

		}`};class k0 extends ai{constructor(){super(),this.isOutputPass=!0,this.uniforms=vn.clone(Qr.uniforms),this.material=new bl({name:Qr.name,uniforms:this.uniforms,vertexShader:Qr.vertexShader,fragmentShader:Qr.fragmentShader}),this._fsQuad=new ms(this.material),this._outputColorSpace=null,this._toneMapping=null}render(e,t,i){this.uniforms.tDiffuse.value=i.texture,this.uniforms.toneMappingExposure.value=e.toneMappingExposure,(this._outputColorSpace!==e.outputColorSpace||this._toneMapping!==e.toneMapping)&&(this._outputColorSpace=e.outputColorSpace,this._toneMapping=e.toneMapping,this.material.defines={},ut.getTransfer(this._outputColorSpace)===xt&&(this.material.defines.SRGB_TRANSFER=""),this._toneMapping===1?this.material.defines.LINEAR_TONE_MAPPING="":this._toneMapping===2?this.material.defines.REINHARD_TONE_MAPPING="":this._toneMapping===3?this.material.defines.CINEON_TONE_MAPPING="":this._toneMapping===4?this.material.defines.ACES_FILMIC_TONE_MAPPING="":this._toneMapping===6?this.material.defines.AGX_TONE_MAPPING="":this._toneMapping===7?this.material.defines.NEUTRAL_TONE_MAPPING="":this._toneMapping===5&&(this.material.defines.CUSTOM_TONE_MAPPING=""),this.material.needsUpdate=!0),this.renderToScreen===!0?(e.setRenderTarget(null),this._fsQuad.render(e)):(e.setRenderTarget(t),this.clear&&e.clear(e.autoClearColor,e.autoClearDepth,e.autoClearStencil),this._fsQuad.render(e))}dispose(){this.material.dispose(),this._fsQuad.dispose()}}class H0 extends ai{constructor(e,t,i=null,r=null,s=null){super(),this.scene=e,this.camera=t,this.overrideMaterial=i,this.clearColor=r,this.clearAlpha=s,this.clear=!0,this.clearDepth=!1,this.needsSwap=!1,this.isRenderPass=!0,this._oldClearColor=new Ye}render(e,t,i){const r=e.autoClear;e.autoClear=!1;let s,a;this.overrideMaterial!==null&&(a=this.scene.overrideMaterial,this.scene.overrideMaterial=this.overrideMaterial),this.clearColor!==null&&(e.getClearColor(this._oldClearColor),e.setClearColor(this.clearColor,e.getClearAlpha())),this.clearAlpha!==null&&(s=e.getClearAlpha(),e.setClearAlpha(this.clearAlpha)),this.clearDepth==!0&&e.clearDepth(),e.setRenderTarget(this.renderToScreen?null:i),this.clear===!0&&e.clear(e.autoClearColor,e.autoClearDepth,e.autoClearStencil),e.render(this.scene,this.camera),this.clearColor!==null&&e.setClearColor(this._oldClearColor),this.clearAlpha!==null&&e.setClearAlpha(s),this.overrideMaterial!==null&&(this.scene.overrideMaterial=a),e.autoClear=r}}const V0={uniforms:{tDiffuse:{value:null},luminosityThreshold:{value:1},smoothWidth:{value:1},defaultColor:{value:new Ye(0)},defaultOpacity:{value:0}},vertexShader:`

		varying vec2 vUv;

		void main() {

			vUv = uv;

			gl_Position = projectionMatrix * modelViewMatrix * vec4( position, 1.0 );

		}`,fragmentShader:`

		uniform sampler2D tDiffuse;
		uniform vec3 defaultColor;
		uniform float defaultOpacity;
		uniform float luminosityThreshold;
		uniform float smoothWidth;

		varying vec2 vUv;

		void main() {

			vec4 texel = texture2D( tDiffuse, vUv );

			float v = luminance( texel.xyz );

			vec4 outputColor = vec4( defaultColor.rgb, defaultOpacity );

			float alpha = smoothstep( luminosityThreshold, luminosityThreshold + smoothWidth, v );

			gl_FragColor = mix( outputColor, texel, alpha );

		}`};class Ii extends ai{constructor(e,t=1,i,r){super(),this.strength=t,this.radius=i,this.threshold=r,this.resolution=e!==void 0?new ue(e.x,e.y):new ue(256,256),this.clearColor=new Ye(0,0,0),this.needsSwap=!1,this.renderTargetsHorizontal=[],this.renderTargetsVertical=[],this.nMips=5;let s=Math.round(this.resolution.x/2),a=Math.round(this.resolution.y/2);this.renderTargetBright=new Vt(s,a,{type:1016,depthBuffer:!1}),this.renderTargetBright.texture.name="UnrealBloomPass.bright",this.renderTargetBright.texture.generateMipmaps=!1;for(let c=0;c<this.nMips;c++){const h=new Vt(s,a,{type:1016,depthBuffer:!1});h.texture.name="UnrealBloomPass.h"+c,h.texture.generateMipmaps=!1,this.renderTargetsHorizontal.push(h);const f=new Vt(s,a,{type:1016,depthBuffer:!1});f.texture.name="UnrealBloomPass.v"+c,f.texture.generateMipmaps=!1,this.renderTargetsVertical.push(f),s=Math.round(s/2),a=Math.round(a/2)}const o=V0;this.highPassUniforms=vn.clone(o.uniforms),this.highPassUniforms.luminosityThreshold.value=r,this.highPassUniforms.smoothWidth.value=.01,this.materialHighPassFilter=new It({uniforms:this.highPassUniforms,vertexShader:o.vertexShader,fragmentShader:o.fragmentShader}),this.separableBlurMaterials=[];const u=[6,10,14,18,22];s=Math.round(this.resolution.x/2),a=Math.round(this.resolution.y/2);for(let c=0;c<this.nMips;c++)this.separableBlurMaterials.push(this._getSeparableBlurMaterial(u[c])),this.separableBlurMaterials[c].uniforms.invSize.value=new ue(1/s,1/a),s=Math.round(s/2),a=Math.round(a/2);this.compositeMaterial=this._getCompositeMaterial(this.nMips),this.compositeMaterial.uniforms.blurTexture1.value=this.renderTargetsVertical[0].texture,this.compositeMaterial.uniforms.blurTexture2.value=this.renderTargetsVertical[1].texture,this.compositeMaterial.uniforms.blurTexture3.value=this.renderTargetsVertical[2].texture,this.compositeMaterial.uniforms.blurTexture4.value=this.renderTargetsVertical[3].texture,this.compositeMaterial.uniforms.blurTexture5.value=this.renderTargetsVertical[4].texture,this.compositeMaterial.uniforms.bloomStrength.value=t,this.compositeMaterial.uniforms.bloomRadius.value=.1;const l=[1,.8,.6,.4,.2];this.compositeMaterial.uniforms.bloomFactors.value=l,this.bloomTintColors=[new z(1,1,1),new z(1,1,1),new z(1,1,1),new z(1,1,1),new z(1,1,1)],this.compositeMaterial.uniforms.bloomTintColors.value=this.bloomTintColors,this.copyUniforms=vn.clone(jn.uniforms),this.blendMaterial=new It({uniforms:this.copyUniforms,vertexShader:jn.vertexShader,fragmentShader:jn.fragmentShader,premultipliedAlpha:!0,blending:2,depthTest:!1,depthWrite:!1,transparent:!0}),this._oldClearColor=new Ye,this._oldClearAlpha=1,this._basic=new xa,this._fsQuad=new ms(null)}dispose(){for(let e=0;e<this.renderTargetsHorizontal.length;e++)this.renderTargetsHorizontal[e].dispose();for(let e=0;e<this.renderTargetsVertical.length;e++)this.renderTargetsVertical[e].dispose();this.renderTargetBright.dispose();for(let e=0;e<this.separableBlurMaterials.length;e++)this.separableBlurMaterials[e].dispose();this.compositeMaterial.dispose(),this.blendMaterial.dispose(),this._basic.dispose(),this._fsQuad.dispose()}setSize(e,t){let i=Math.round(e/2),r=Math.round(t/2);this.renderTargetBright.setSize(i,r);for(let s=0;s<this.nMips;s++)this.renderTargetsHorizontal[s].setSize(i,r),this.renderTargetsVertical[s].setSize(i,r),this.separableBlurMaterials[s].uniforms.invSize.value=new ue(1/i,1/r),i=Math.round(i/2),r=Math.round(r/2)}render(e,t,i,r,s){e.getClearColor(this._oldClearColor),this._oldClearAlpha=e.getClearAlpha();const a=e.autoClear;e.autoClear=!1,e.setClearColor(this.clearColor,0),s&&e.state.buffers.stencil.setTest(!1),this.renderToScreen&&(this._fsQuad.material=this._basic,this._basic.map=i.texture,e.setRenderTarget(null),e.clear(),this._fsQuad.render(e)),this.highPassUniforms.tDiffuse.value=i.texture,this.highPassUniforms.luminosityThreshold.value=this.threshold,this._fsQuad.material=this.materialHighPassFilter,e.setRenderTarget(this.renderTargetBright),e.clear(),this._fsQuad.render(e);let o=this.renderTargetBright;for(let u=0;u<this.nMips;u++)this._fsQuad.material=this.separableBlurMaterials[u],this.separableBlurMaterials[u].uniforms.colorTexture.value=o.texture,this.separableBlurMaterials[u].uniforms.direction.value=Ii.BlurDirectionX,e.setRenderTarget(this.renderTargetsHorizontal[u]),e.clear(),this._fsQuad.render(e),this.separableBlurMaterials[u].uniforms.colorTexture.value=this.renderTargetsHorizontal[u].texture,this.separableBlurMaterials[u].uniforms.direction.value=Ii.BlurDirectionY,e.setRenderTarget(this.renderTargetsVertical[u]),e.clear(),this._fsQuad.render(e),o=this.renderTargetsVertical[u];this._fsQuad.material=this.compositeMaterial,this.compositeMaterial.uniforms.bloomStrength.value=this.strength,this.compositeMaterial.uniforms.bloomRadius.value=this.radius,this.compositeMaterial.uniforms.bloomTintColors.value=this.bloomTintColors,e.setRenderTarget(this.renderTargetsHorizontal[0]),e.clear(),this._fsQuad.render(e),this._fsQuad.material=this.blendMaterial,this.copyUniforms.tDiffuse.value=this.renderTargetsHorizontal[0].texture,s&&e.state.buffers.stencil.setTest(!0),this.renderToScreen?(e.setRenderTarget(null),this._fsQuad.render(e)):(e.setRenderTarget(i),this._fsQuad.render(e)),e.setClearColor(this._oldClearColor,this._oldClearAlpha),e.autoClear=a}_getSeparableBlurMaterial(e){const t=[],i=e/3;for(let a=0;a<e;a++)t.push(.39894*Math.exp(-.5*a*a/(i*i))/i);const r=[],s=[];for(let a=1;a<e;a+=2){const o=t[a],u=a+1<e?t[a+1]:0,l=o+u;r.push((a*o+(a+1)*u)/l),s.push(l)}return new It({defines:{KERNEL_PAIRS:r.length},uniforms:{colorTexture:{value:null},invSize:{value:new ue(.5,.5)},direction:{value:new ue(.5,.5)},centerWeight:{value:t[0]},gaussianOffsets:{value:r},gaussianWeights:{value:s}},vertexShader:`

				varying vec2 vUv;

				void main() {

					vUv = uv;
					gl_Position = projectionMatrix * modelViewMatrix * vec4( position, 1.0 );

				}`,fragmentShader:`

				#include <common>

				varying vec2 vUv;

				uniform sampler2D colorTexture;
				uniform vec2 invSize;
				uniform vec2 direction;
				uniform float centerWeight;
				uniform float gaussianOffsets[KERNEL_PAIRS];
				uniform float gaussianWeights[KERNEL_PAIRS];

				void main() {

					vec3 diffuseSum = texture2D( colorTexture, vUv ).rgb * centerWeight;

					for ( int i = 0; i < KERNEL_PAIRS; i ++ ) {

						vec2 uvOffset = direction * invSize * gaussianOffsets[ i ];
						vec3 sample1 = texture2D( colorTexture, vUv + uvOffset ).rgb;
						vec3 sample2 = texture2D( colorTexture, vUv - uvOffset ).rgb;
						diffuseSum += ( sample1 + sample2 ) * gaussianWeights[ i ];

					}

					gl_FragColor = vec4( diffuseSum, 1.0 );

				}`})}_getCompositeMaterial(e){return new It({defines:{NUM_MIPS:e},uniforms:{blurTexture1:{value:null},blurTexture2:{value:null},blurTexture3:{value:null},blurTexture4:{value:null},blurTexture5:{value:null},bloomStrength:{value:1},bloomFactors:{value:null},bloomTintColors:{value:null},bloomRadius:{value:0}},vertexShader:`

				varying vec2 vUv;

				void main() {

					vUv = uv;
					gl_Position = projectionMatrix * modelViewMatrix * vec4( position, 1.0 );

				}`,fragmentShader:`

				varying vec2 vUv;

				uniform sampler2D blurTexture1;
				uniform sampler2D blurTexture2;
				uniform sampler2D blurTexture3;
				uniform sampler2D blurTexture4;
				uniform sampler2D blurTexture5;
				uniform float bloomStrength;
				uniform float bloomRadius;
				uniform float bloomFactors[NUM_MIPS];
				uniform vec3 bloomTintColors[NUM_MIPS];

				float lerpBloomFactor( const in float factor ) {

					float mirrorFactor = 1.2 - factor;
					return mix( factor, mirrorFactor, bloomRadius );

				}

				void main() {

					// 3.0 for backwards compatibility with previous alpha-based intensity
					vec3 bloom = 3.0 * bloomStrength * (
						lerpBloomFactor( bloomFactors[ 0 ] ) * bloomTintColors[ 0 ] * texture2D( blurTexture1, vUv ).rgb +
						lerpBloomFactor( bloomFactors[ 1 ] ) * bloomTintColors[ 1 ] * texture2D( blurTexture2, vUv ).rgb +
						lerpBloomFactor( bloomFactors[ 2 ] ) * bloomTintColors[ 2 ] * texture2D( blurTexture3, vUv ).rgb +
						lerpBloomFactor( bloomFactors[ 3 ] ) * bloomTintColors[ 3 ] * texture2D( blurTexture4, vUv ).rgb +
						lerpBloomFactor( bloomFactors[ 4 ] ) * bloomTintColors[ 4 ] * texture2D( blurTexture5, vUv ).rgb
					);

					float bloomAlpha = max( bloom.r, max( bloom.g, bloom.b ) );
					gl_FragColor = vec4( bloom, bloomAlpha );

				}`})}}Ii.BlurDirectionX=new ue(1,0);Ii.BlurDirectionY=new ue(0,1);function ni(n,e=!1){const t=n[0].index!==null,i=new Set(Object.keys(n[0].attributes)),r=new Set(Object.keys(n[0].morphAttributes)),s={},a={},o=n[0].morphTargetsRelative,u=new Dt;u.morphTargetsRelative=o;let l=0;for(let c=0;c<n.length;++c){const h=n[c];let f=0,d=0;if(t!==(h.index!==null))return console.error("THREE.BufferGeometryUtils: .mergeGeometries() failed with geometry at index "+c+". All geometries must have compatible attributes; make sure index attribute exists among all geometries, or in none of them."),null;for(const p in h.attributes){if(!i.has(p))return console.error("THREE.BufferGeometryUtils: .mergeGeometries() failed with geometry at index "+c+'. All geometries must have compatible attributes; make sure "'+p+'" attribute exists among all geometries, or in none of them.'),null;s[p]===void 0&&(s[p]=[]),s[p].push(h.attributes[p]),f++}if(f!==i.size)return console.error("THREE.BufferGeometryUtils: .mergeGeometries() failed with geometry at index "+c+". Make sure all geometries have the same number of attributes."),null;if(o!==h.morphTargetsRelative)return console.error("THREE.BufferGeometryUtils: .mergeGeometries() failed with geometry at index "+c+". .morphTargetsRelative must be consistent throughout all geometries."),null;for(const p in h.morphAttributes){if(!r.has(p))return console.error("THREE.BufferGeometryUtils: .mergeGeometries() failed with geometry at index "+c+".  .morphAttributes must be consistent throughout all geometries."),null;if(h.morphAttributes[p].length!==n[0].morphAttributes[p].length)return console.error("THREE.BufferGeometryUtils: .mergeGeometries() failed with geometry at index "+c+'. All geometries must have the same number of morph targets for the "'+p+'" morph attribute.'),null;a[p]===void 0&&(a[p]=[]),a[p].push(h.morphAttributes[p]),d++}if(d!==r.size)return console.error("THREE.BufferGeometryUtils: .mergeGeometries() failed with geometry at index "+c+". Make sure all geometries have the same number of morph attributes."),null;if(e){let p;if(t)p=h.index.count;else if(h.attributes.position!==void 0)p=h.attributes.position.count;else return console.error("THREE.BufferGeometryUtils: .mergeGeometries() failed with geometry at index "+c+". The geometry must have either an index or a position attribute"),null;u.addGroup(l,p,c),l+=p}}if(t){let c=0;const h=[];for(let f=0;f<n.length;++f){const d=n[f].index;for(let p=0;p<d.count;++p)h.push(d.getX(p)+c);c+=n[f].attributes.position.count}u.setIndex(h)}for(const c in s){const h=Ko(s[c]);if(!h)return console.error("THREE.BufferGeometryUtils: .mergeGeometries() failed while trying to merge the "+c+" attribute."),null;u.setAttribute(c,h)}for(const c in a){const h=a[c][0].length;if(h!==0){u.morphAttributes=u.morphAttributes||{},u.morphAttributes[c]=[];for(let f=0;f<h;++f){const d=[];for(let _=0;_<a[c].length;++_)d.push(a[c][_][f]);const p=Ko(d);if(!p)return console.error("THREE.BufferGeometryUtils: .mergeGeometries() failed while trying to merge the "+c+" morphAttribute."),null;u.morphAttributes[c].push(p)}}}return u}function Ko(n){let e,t,i,r=-1,s=0;for(let l=0;l<n.length;++l){const c=n[l];if(e===void 0&&(e=c.array.constructor),e!==c.array.constructor)return console.error("THREE.BufferGeometryUtils: .mergeAttributes() failed. BufferAttribute.array must be of consistent array types across matching attributes."),null;if(t===void 0&&(t=c.itemSize),t!==c.itemSize)return console.error("THREE.BufferGeometryUtils: .mergeAttributes() failed. BufferAttribute.itemSize must be consistent across matching attributes."),null;if(i===void 0&&(i=c.normalized),i!==c.normalized)return console.error("THREE.BufferGeometryUtils: .mergeAttributes() failed. BufferAttribute.normalized must be consistent across matching attributes."),null;if(r===-1&&(r=c.gpuType),r!==c.gpuType)return console.error("THREE.BufferGeometryUtils: .mergeAttributes() failed. BufferAttribute.gpuType must be consistent across matching attributes."),null;s+=c.count*t}const a=new e(s),o=new Mt(a,t,i);let u=0;for(let l=0;l<n.length;++l){const c=n[l];if(c.isInterleavedBufferAttribute){const h=u/t;for(let f=0,d=c.count;f<d;f++)for(let p=0;p<t;p++){const _=c.getComponent(f,p);o.setComponent(f+h,p,_)}}else a.set(c.array,u);u+=c.count*t}return r!==void 0&&(o.gpuType=r),o}const Jn=.3,W0={corridorWall:["beige","wall",1.35],gymSide:["gymGreen","gymWhite",1.95],classWall:["classLow","wall",1.35]};class X0{constructor(e){this.m=e,this.root=new $n,this.parts=new Map,this.colliders=[],this.frames=[],this.panes={paneDark:[],paneLit:[]}}add(e,t,i){t.index&&(t=t.toNonIndexed()),i&&t.applyMatrix4(i);const r=t.attributes.position.count;t.attributes.color||t.setAttribute("color",new Mt(new Float32Array(r*3).fill(1),3));const s=this.m[e].userData.tile;s&&q0(t,s),this.parts.has(e)||this.parts.set(e,[]),this.parts.get(e).push(t)}box(e,t,i,r,s,a,o){const u=W0[e];if(u){r<u[2]&&this.box(u[0],t,i,r,Math.min(s,u[2]),a,o),s>u[2]&&this.box(u[1],t,i,Math.max(r,u[2]),s,a,o);return}const l=new ht(i-t,s-r,o-a);l.translate((t+i)/2,(r+s)/2,(a+o)/2),this.add(e,l)}cylinder(e,t,i,r,s,a,o=a,u=12){const l=new Dn(o,a,r-i,u);l.translate(t,(i+r)/2,s),this.add(e,l)}solid(e,t,i,r){this.colliders.push([e,t,i,r])}panel(e,t,i,r,s,a,o=!1,u=.68){const l=Math.min(1.4,(i-t)/3,(s-r)/3),c=[t,t+l,i-l,i],h=[r,r+l,s-l,s],f=[],d=[],p=[],_=[],m=(x,M)=>{const S=x===0||x===3||M===0||M===3?u:1;f.push(c[x],a,h[M]),d.push(S,S,S),p.push(0,o?-1:1,0),_.push(x/3,M/3)};for(let x=0;x<3;x++)for(let M=0;M<3;M++)(o?[[x,M],[x+1,M],[x+1,M+1],[x,M],[x+1,M+1],[x,M+1]]:[[x,M],[x+1,M+1],[x+1,M],[x,M],[x,M+1],[x+1,M+1]]).forEach(([E,A])=>m(E,A));const g=new Dt;for(const[x,M,S]of[["position",f,3],["normal",p,3],["uv",_,2],["color",d,3]])g.setAttribute(x,new Mt(new Float32Array(M),S));this.add(e,g)}wall(e,t,i,r,{base:s=0,h:a,neg:o,pos:u,openings:l=[],plinth:c=0}){var d;const h=(p,_,m,g)=>{if(!(_-p<.01||g-m<.01)){for(const[x,M]of[[o,-1],[u,1]]){const S=t+(M<0?-Jn/2:0),E=t+(M<0?0:Jn/2);e==="x"?this.box(x,p,_,m,g,S,E):this.box(x,S,E,m,g,p,_)}if(m<1.5){const[x,M]=[t-Jn/2,t+Jn/2];e==="x"?this.solid(p,_,x,M):this.solid(x,M,p,_)}}};let f=i;for(const p of[...l].sort((_,m)=>_.a-m.a))h(f,p.a,s,s+a),h(p.a,p.b,s,p.y0),h(p.a,p.b,p.y1,s+a),f=p.b,p.fill==="window"&&this.window(e,t+(p.out??1)*Jn/2,(p.a+p.b)/2,(p.y0+p.y1)/2,p.b-p.a,p.y1-p.y0,p.out??1,"glass");if(h(f,r,s,s+a),c){const p=t+(c>0?Jn/2:-Jn/2-.06),_=p+.06;let m=i;const g=l.filter(x=>x.y0<.1).sort((x,M)=>x.a-M.a);for(const x of[...g.map(M=>M.a),r])e==="x"?this.box("plinth",m,x,0,.55,p,_):this.box("plinth",p,_,0,.55,m,x),m=((d=g.find(M=>M.a===x))==null?void 0:d.b)??r}}window(e,t,i,r,s,a,o,u){const l=e==="x"?o>0?0:Math.PI:o>0?Math.PI/2:-Math.PI/2,c=e==="x"?[i,r,t]:[t,r,i];this.frames.push([c,l,s,a]),u==="glass"?(this.glass??(this.glass=[])).push([c,l,s,a]):this.panes[u].push([c,l,s,a])}hipRoof(e,t,i,r,s,a,o=.7,u=!0){e-=o,t+=o,i-=o,r+=o;const l=t-e>r-i,c=Math.min(t-e,r-i)/2,h=(i+r)/2,f=(e+t)/2,d=l?[e+c,s+a,h]:[f,s+a,i+c],p=l?[t-c,s+a,h]:[f,s+a,r-c],_=[e,s,i],m=[t,s,i],g=[t,s,r],x=[e,s,r],M=l?[[_,d,p],[_,p,m],[m,p,g],[g,p,d],[g,d,x],[x,d,_]]:[[_,d,m],[m,d,p],[m,p,g],[g,p,x],[x,p,d],[x,d,_]];this.faces("roof",M),u&&this.box("trim",e,t,s-.16,s,i,r)}faces(e,t){const i=new Dt,r=new Float32Array(t.flat(2));i.setAttribute("position",new Mt(r,3)),i.setAttribute("uv",new Mt(new Float32Array(r.length/3*2),2)),i.computeVertexNormals(),this.add(e,i)}picture(e,t,i,r,s,a,o,u){const l=new ft(new Wt(a,o),e);return l.rotation.y=t==="x"?u>0?0:Math.PI:u>0?Math.PI/2:-Math.PI/2,l.position.set(...t==="x"?[r,s,i]:[i,s,r]),l.receiveShadow=!0,this.root.add(l),l}instances(e,t,i,{cast:r=!0,receive:s=!0}={}){const a=new os(e,t,i.length),o=new Rt;return i.forEach(([u,l=0,c=1,h=c,f=c],d)=>{o.position.set(...u),o.rotation.set(0,l,0),o.scale.set(c,h,f),o.updateMatrix(),a.setMatrixAt(d,o.matrix)}),a.castShadow=r,a.receiveShadow=s,this.root.add(a),a}finish(){for(const[a,o]of this.parts){const u=new ft(ni(o),this.m[a]);u.name=a,u.castShadow=u.receiveShadow=!0,["asphalt","grass","marble","paint","earth","tarmac"].includes(a)&&(u.castShadow=!1),this.root.add(u)}const e=[],t=(a,o,u,l,c=.08,h=0)=>{const f=new ht(u,l,c);f.translate(a,o,h),e.push(f)};t(-.47,0,.06,1),t(.47,0,.06,1),t(0,-.47,1,.06),t(0,.47,1,.06),t(-.13,0,.045,1),t(.24,0,.045,1),t(.05,.2,.4,.04),t(0,.6,1.24,.07,.2,.06),t(0,.54,1.12,.06,.12,.04),t(0,-.54,1.2,.07,.18,.05),t(-.55,0,.07,1.1,.07,.02),t(.55,0,.07,1.1,.07,.02);const i=this.m.trim.clone();i.vertexColors=!1;const r=([a,o,u,l])=>[a,o,u,l,1];this.instances(ni(e),i,this.frames.map(r),{cast:!1});const s=new Wt(.96,.96);for(const a of["paneDark","paneLit"])this.instances(s,this.m[a],this.panes[a].map(r),{cast:!1}).position.setY(0);return this.instances(s,this.m.glass,this.glass.map(r),{cast:!1,receive:!1}),this.root.traverse(a=>{a.updateMatrix(),a.matrixAutoUpdate=!1}),this.root}}function q0(n,e){const{position:t,normal:i}=n.attributes,r=new Float32Array(t.count*2);for(let s=0;s<t.count;s++){const a=Math.abs(i.getX(s)),o=Math.abs(i.getY(s)),u=Math.abs(i.getZ(s)),[l,c,h]=[t.getX(s),t.getY(s),t.getZ(s)],[f,d]=o>.98?[l,h]:a>u?[h,c]:[l,c];r[s*2]=f/e,r[s*2+1]=d/e}n.setAttribute("uv",new Mt(r,2))}const Y0={x0:0,x1:75,z0:0,z1:11.5,h:13.2},et={x0:-1.6,x1:44,z0:-39.5,z1:-25,h:7.5},Ze={x0:-1.6,x1:44,z0:-25,z1:-18.5,h:3.4},it={x0:-1.6,x1:18.5,z0:-18.5,z1:-7,h:4.4},Qt={x0:18.5,x1:24.5,z0:-18.5,z1:0,h:3.4},kt={x0:24.5,x1:28.5,z0:-18.5,z1:-12,h:3.6},Ge={x0:0,x1:75,z0:0,z1:3.5},rr=[{x0:18.2,x1:24.4},{x0:63.2,x1:69.2}],Hn=[{x0:27,x1:35.98,door:28.45,style:"class",name:"5-A"},{x0:35.98,x1:44.95,door:37.45,style:"class",name:"5-B"},{x0:44.95,x1:53.92,door:46.4,style:"pc",name:"INFORMATIKA"}],ca=[19.9,23.1],Z0={x0:-50,x1:-20.5,z0:-38.4,z1:-24,h:3.8},hn=21,ls={x:55.5,z:-15,r:7},Qn=[[-55,-46],[104,-46],[104,70],[-18,70],[-55,4]],ua=[51.5,60.5];function Aa(n,e){let t=1/0;return Qn.forEach(([i,r],s)=>{const[a,o]=Qn[(s+1)%Qn.length],u=((a-i)*(e-r)-(o-r)*(n-i))/Math.hypot(a-i,o-r);t=Math.min(t,u)}),t}const zt=1.65,Ji={sky:[92,40,-78],gate:[55.5,7,-45],drive:[49.2,3,-31],yard:[45.6,1.9,-19.5],door:[33,zt,-15.4],porch:[26.6,zt,-15.4],foyer:[21.6,zt,-15.2],galleryEnd:[21.5,zt,-2],crossing:[21.7,zt,1.75],corridor:[27.6,zt,1.75],classDoor:[28.45,zt,3.5],classIn:[28.6,zt,4.55],classroom:[34.9,zt,4.6],strip:[21.5,zt,-21.4],hallTurn:[39,zt,-21.6],hallDoor:[39,zt,-25],hallAisle:[39.6,zt,-26.3],hall:[33.6,1.9,-26.4],gymTurn:[1.2,zt,-21.7],gymDoor:[1.2,zt,-25],gymIn:[1.2,zt,-26.6],gym:[-.6,2,-28.6],canteenTurn:[15,zt,-21.2],canteenDoor:[15,zt,-18.5],canteen:[16.4,1.8,-16.4]},K0=[["sky","gate"],["gate","drive"],["drive","yard"],["yard","door"],["door","porch"],["porch","foyer"],["foyer","galleryEnd"],["galleryEnd","crossing"],["crossing","corridor"],["corridor","classDoor"],["classDoor","classIn"],["classIn","classroom"],["foyer","strip"],["strip","hallTurn"],["hallTurn","hallDoor"],["hallDoor","hallAisle"],["hallAisle","hall"],["strip","canteenTurn"],["canteenTurn","canteenDoor"],["canteenDoor","canteen"],["canteenTurn","gymTurn"],["gymTurn","gymDoor"],["gymDoor","gymIn"],["gymIn","gym"]],Zs={yard:{node:"gate",stop:[57.8,2,-44.4],look:[51.2,4,-20]},foyer:{node:"foyer",stop:[21.9,1.75,-17.6],look:[21.3,1.45,-2]},corridor:{node:"corridor",stop:[25.3,1.75,2.1],look:[60,1.35,1.5]},gym:{node:"gym",look:[15,1.75,-34.2]},hall:{node:"hall",look:[23.2,2.35,-32.8]},canteen:{node:"canteen",look:[1,1,-10]},classroom:{node:"classroom",look:[27.5,1.2,8.2]}},J0=[["gym",-1.6,21,-39.5,-25],["hall",21,44,-39.5,-25],["canteen",-1.6,18.5,-18.5,-7],["foyer",-1.6,44,-25,-18.5],["foyer",18.5,28.5,-18.5,0],["corridor",0,75,0,3.5],["corridor",18.2,24.4,3.5,11.5],["classroom",27,53.92,3.5,11.5]],Ai=(n,e)=>{var t;return((t=J0.find(([,i,r,s,a])=>n>i&&n<r&&e>s&&e<a))==null?void 0:t[0])??null},wa={value:.3},Vl=new wl,Ks=new Map;let Wl=n=>n;const $0=n=>{Wl=n};function en(n,{srgb:e=!0,repeat:t=!0}={}){if(Ks.has(n))return Ks.get(n);const i=new Rl(Vl).load(Wl(n));return e&&(i.colorSpace=jt),t&&(i.wrapS=i.wrapT=1e3),i.anisotropy=8,Ks.set(n,i),i}const Q0=()=>new Promise(n=>{Vl.onLoad=n,setTimeout(n,15e3)});function Ri(n,e="ground"){return n.onBeforeCompile=t=>{t.vertexShader=t.vertexShader.replace("#include <common>",`#include <common>
varying vec3 vSpot;`).replace("#include <begin_vertex>",`#include <begin_vertex>
vSpot = (modelMatrix * vec4(position, 1.0)).xyz;`),t.fragmentShader=t.fragmentShader.replace("#include <common>",`#include <common>
            varying vec3 vSpot;
            float spotHash(vec2 p) { return fract(sin(dot(p, vec2(127.1, 311.7))) * 43758.5453); }
            float spotNoise(vec2 p) { vec2 i = floor(p), f = fract(p); f = f * f * (3.0 - 2.0 * f); return mix(mix(spotHash(i), spotHash(i + vec2(1, 0)), f.x), mix(spotHash(i + vec2(0, 1)), spotHash(i + vec2(1, 1)), f.x), f.y); }`).replace("#include <map_fragment>",e==="stain"?`#include <map_fragment>
                vec2 along = vec2(vSpot.x + vSpot.z, vSpot.y);
                diffuseColor.rgb *= 0.96 + 0.07 * spotNoise(along * 0.35) - 0.06 * spotNoise(vec2(along.x * 3.0, along.y * 0.25));
                diffuseColor.rgb *= mix(vec3(0.74, 0.7, 0.64), vec3(1.0), smoothstep(0.1, 1.3, vSpot.y + spotNoise(along * 1.4) * 0.8));`:`
                vec4 fine = texture2D(map, vMapUv), broad = texture2D(map, vMapUv.yx * 0.31 + 0.37);
                float drift = spotNoise(vSpot.xz * 0.11);
                diffuseColor *= mix(fine, broad, smoothstep(0.3, 0.75, drift) * 0.6);
                diffuseColor.rgb *= 0.8 + 0.24 * spotNoise(vSpot.xz * 0.045) + 0.16 * spotNoise(vSpot.xz * 0.5);`)},n.customProgramCacheKey=()=>`natural-${e}`,n}let Js=81;const Ee=()=>(Js=Js*16807%2147483647,(Js-1)/2147483646);function ii(n,e,t,i=!1){const r=document.createElement("canvas");r.width=n,r.height=e,t(r.getContext("2d"),n,e);const s=new kc(r);return s.colorSpace=jt,s.anisotropy=8,i&&(s.wrapS=s.wrapT=1e3),s}const j0={marble:(n,e,t)=>{n.fillStyle="#eeebe4",n.fillRect(0,0,e,t);for(let i=0;i<16;i++){n.strokeStyle=`rgba(150,140,128,${.1+Ee()*.25})`,n.lineWidth=.6+Ee()*1.6,n.beginPath();let r=Ee()*e,s=Ee()*t;n.moveTo(r,s);for(let a=0;a<6;a++)r+=(Ee()-.3)*60,s+=(Ee()-.5)*50,n.lineTo(r,s);n.stroke()}n.strokeStyle="#a9a49b",n.lineWidth=2,n.strokeRect(0,0,e,t)},brick:(n,e,t)=>{n.fillStyle="#d9dcc4",n.fillRect(0,0,e,t);for(let i=0;i<8;i++)for(let r=-1;r<4;r++)n.fillStyle=["#e6e8d6","#dfe2cd","#e9ebda"][Math.floor(Ee()*3)],n.fillRect((r+i%2/2)*e/4+1,i*t/8+1,e/4-2,t/8-2)},wallpaper:(n,e,t)=>{n.fillStyle="#e2d8c6",n.fillRect(0,0,e,t);for(let i=0;i<240;i++)n.fillStyle=Ee()>.5?"rgba(190,176,152,.35)":"rgba(246,240,226,.5)",n.beginPath(),n.ellipse(Ee()*e,Ee()*t,5+Ee()*12,3+Ee()*6,Ee()*3,0,7),n.fill()}};function em(){const n={},e=(t,i,{tile:r=0,indoor:s=!1,wall:a=!1,age:o=null}={})=>{const{pattern:u,image:l,flat:c,...h}=i;l&&(h.map=en(l)),l&&!c&&(h.normalMap=en(`${l}-n`,{srgb:!1})),u&&(h.map=ii(256,256,j0[u],!0));const f=new Tt({roughness:.85,metalness:0,vertexColors:!0,...h});f.name=t,f.userData.tile=r,s&&gs(f,a),o&&Ri(f,o),n[t]=f};e("asphalt",{image:"asphalt",roughness:.95},{tile:5,age:"ground"}),e("grass",{image:"grass",color:"#dfe2d2",roughness:1},{tile:3.4,age:"ground"}),e("facade",{image:"plaster",color:"#a5d9e6",roughness:.9},{tile:4,age:"stain"}),e("roof",{image:"profile",color:"#a32a36",roughness:.5,metalness:.2,side:2},{tile:1.5,age:"ground"}),n.roof.normalScale.setScalar(2.5),e("earth",{image:"earth",roughness:1},{tile:6,age:"ground"}),e("paving",{image:"pavement",roughness:.92},{tile:2.4,age:"ground"}),e("tarmac",{image:"asphalt",color:"#a9a9ad",roughness:.95},{tile:6,age:"ground"});for(const[t,i,r]of[["plinth","#8a4c38",.9],["trim","#f2f6f5",.7],["cornice","#c9d2d2",.5],["curb","#e9e8e2",.9],["paint","#f7f5ec",.8],["stone","#a9a59d",.8],["metal","#33454f",.45],["pipe","#7c2a31",.5],["bench","#8d5637",.7],["clay","#bd6a4f",.95],["turfA","#3f9250",1],["turfB","#5bad66",1],["blueCourt","#3a7fa6",.9],["court","#2f7a74",.9],["white","#ffffff",.6]])e(t,{color:i,roughness:r});e("canopy",{color:"#5b4632",roughness:.25,transparent:!0,opacity:.72,side:2}),e("pvcPaint",{color:"#f4f7f7",roughness:.35}),e("marble",{pattern:"marble",roughness:.16},{tile:1.2,indoor:!0}),e("redFloor",{color:"#97432c",roughness:.32},{indoor:!0}),e("parquet",{image:"parquet",roughness:.4},{tile:1.8,indoor:!0}),e("gymWall",{pattern:"brick"},{tile:1.6,indoor:!0,wall:!0}),e("wallpaper",{pattern:"wallpaper"},{tile:2.4,indoor:!0,wall:!0});for(const[t,i,r,s]of[["wall","#efebe0",.9,!0],["gold","#c08a2e",.35,!0],["beige","#e4c79a",.9,!0],["ceiling","#f1efe8",.9],["black","#15191d",.18],["wood","#5a2a1b",.4],["desk","#cfa36c",.55],["cream","#eadfbd",.35],["steel","#a7adb0",.35],["seat","#262f3a",.8],["curtain","#7fae6e",.95],["board","#1f5b46",.7],["leaf","#3f8a45",.8],["pot","#f0f0ea",.6],["iron","#2b2623",.5],["mat","#b0304a",.9],["plastic","#fafcfb",.5],["red","#d5303c",.6],["purple","#7a4fa8",.6],["blue","#2d8fd0",.6],["green","#3aa05a",.6],["yellow","#f0bd35",.6]])e(t,{color:i,roughness:r},{indoor:!0,wall:s});for(const[t,i,r,s,a]of[["oak","oak",1.1,.4,"#ffffff"],["cherry","oak",1.1,.4,"#b88d70"],["barWood","oak",.9,.5,"#f0d3a2"],["laminate","laminate",1.5,.3,"#ffffff"],["redWood","laminate",1.6,.22,"#ffb489"]])e(t,{image:i,flat:!0,color:a,roughness:s},{tile:r,indoor:!0});for(const[t,i,r,s]of[["cream2","#f3dfc0",.85,!0],["tan","#dcb98d",.85],["tileGrey","#cbc7bb",.16],["stageTop","#bdb5a0",.35],["ceilingWarm","#f1e4c9",.9],["classLow","#ead9b9",.85,!0],["lino","#b58d62",.2],["skirt","#4a2a1c",.5],["gilt","#c49a3c",.35],["brassy","#c7a24f",.3],["granite","#8d8982",.45],["graniteDark","#3b3a3a",.4],["blush","#ecd3cb",.95],["cocoa","#6d4a3a",.95],["leafGreen","#5fbf3f",.5],["gymWhite","#eef0ea",.9,!0],["gymGreen","#d3dcb4",.85,!0],["gymLime","#eeefc6",.9,!0],["boardGreen","#6fb63a",.45],["magenta","#a02a72",.8],["pipeWhite","#e8e9e4",.5],["tambour","#f2e2a8",.85,!0],["foyerBlue","#d3e6e6",.85,!0]])e(t,{color:i,roughness:r},{indoor:!0,wall:s});return e("netting",{color:"#f4f4f0",transparent:!0,opacity:.45,side:2},{indoor:!0}),n.brass=new Tt({color:"#c8a24c",roughness:.25,metalness:.8}),n.pvc=new Tt({color:"#f7f9f9",roughness:.35,emissive:"#ffffff",emissiveIntensity:.12}),n.doorGlass=new Tt({color:"#cfe4ea",roughness:.03,metalness:.1,transparent:!0,opacity:.22,depthWrite:!1,side:2}),n.blush.side=n.cocoa.side=2,n.curtain.side=2,n.leaf.side=2,n.glass=new Tt({color:"#cfe8f0",roughness:.04,metalness:.1,transparent:!0,opacity:.16,depthWrite:!1}),n.paneDark=new Tt({color:"#33505f",roughness:.08,metalness:.55}),n.paneLit=new Tt({color:"#4a6470",roughness:.12,metalness:.3,emissive:"#ffc777",emissiveIntensity:0}),n.lamp=new Tt({color:"#ffffff",emissive:"#fff1d2",emissiveIntensity:1}),n.streetLamp=new Tt({color:"#f5f3e8",emissive:"#ffd894",emissiveIntensity:0}),n.led=new Tt({color:"#dfeef2",emissive:"#6fd2ff",emissiveIntensity:0}),n.letters=new Tt({color:"#c79a45",roughness:.35,metalness:.6,emissive:"#ffb84d",emissiveIntensity:0}),n}function gs(n,e=!1){return n.onBeforeCompile=t=>{t.uniforms.uGlow=wa,t.vertexShader=t.vertexShader.replace("#include <common>",`#include <common>
varying float vWorldY;`).replace("#include <begin_vertex>",`#include <begin_vertex>
vWorldY = (modelMatrix * vec4(position, 1.0)).y;`),t.fragmentShader=t.fragmentShader.replace("#include <common>",`#include <common>
uniform float uGlow;
varying float vWorldY;`).replace("#include <emissivemap_fragment>",`#include <emissivemap_fragment>
                ${e?"diffuseColor.rgb *= 0.74 + 0.26 * smoothstep(0.0, 1.1, vWorldY);":""}
                totalEmissiveRadiance += diffuseColor.rgb * uGlow;`).replace("#include <aomap_fragment>",`#include <aomap_fragment>
reflectedLight.indirectDiffuse *= 0.3;
reflectedLight.indirectSpecular *= 0.45;`)},n.customProgramCacheKey=()=>e?"lamp-wall":"lamp",n}function $s(n){return gs(new Tt({map:en(n,{repeat:!1}),roughness:.6}))}function Pt(n,e,t,i={}){const{indoor:r=!1,basic:s=!1,...a}=i,o=ii(n,e,t);if(s)return new xa({map:o,...a});const u=new Tt({map:o,roughness:.7,...a});return r?gs(u):u}const Ra={value:0},tm=`
    vec3 toEye = IS_ORTHO ? normalize(vec3(viewMatrix[0][2], viewMatrix[1][2], viewMatrix[2][2])) : normalize(cameraPosition - iPlace.xyz - vec3(0.0, uSize.x * 0.5 * iPlace.w, 0.0));
    float rise = asin(clamp(toEye.y, -1.0, 1.0));
    vec3 side = normalize(cross(vec3(0.0, 1.0, 0.0), toEye + vec3(1e-4, 0.0, 0.0))), above = cross(toEye, side);
    vec2 corner = position.xy;
    vec3 cardPoint = iPlace.xyz + vec3(0.0, uSize.x * 0.5 * iPlace.w, 0.0) + (side * corner.x + above * corner.y) * uSize.y * iPlace.w;
    cardPoint.x += sin(uWind * 1.3 + iPlace.x) * 0.012 * max(corner.y, 0.0) * uSize.y * iPlace.w;
    float turnAt = fract((atan(toEye.x, toEye.z) - iLook.x) / 6.28318530718 + 2.0) * 8.0, first = floor(turnAt), row = step(mix(0.3, 0.6, iLook.y), rise);
    vec2 cell = vec2(corner.x + 0.5, (corner.y + 0.5) * 0.5 + (1.0 - row) * 0.5);
    vCell = vec4((first + cell.x) / 8.0, cell.y, (mod(first + 1.0, 8.0) + cell.x) / 8.0, cell.y);
    vMix = smoothstep(0.3, 0.7, turnAt - first); vShade = iLook.z;`,nm=`attribute vec4 iPlace; attribute vec3 iLook; uniform vec2 uSize; uniform float uWind; varying vec4 vCell; varying float vMix; varying float vShade;
`,im=`
    vec4 one = texture2D(map, vCell.xy), two = texture2D(map, vCell.zw);
    float cover = mix(one.a, two.a, vMix);
    diffuseColor = vec4(mix(one.rgb * one.a, two.rgb * two.a, vMix) / max(cover, 1e-3) * uTone * vShade, cover);`;function sr(n,e,t,{height:i,card:r,tone:s=[1,1,1],shadow:a=!0,indoor:o=!1}){const u=en(e,{srgb:!0,repeat:!1}),l={uSize:{value:[i,r]},uWind:Ra,uTone:{value:s},uGlow:wa},c=p=>_=>{Object.assign(_.uniforms,l),_.vertexShader=_.vertexShader.replace("#include <common>",`#include <common>
#define IS_ORTHO ${p?"true":"isOrthographic"}
${nm}`).replace("#include <uv_vertex>",tm).replace("#include <beginnormal_vertex>","vec3 objectNormal = normalize(toEye * 0.55 + side * corner.x * 1.8 + above * corner.y * 1.5 + vec3(0.0, 0.45, 0.0));").replace("#include <begin_vertex>","vec3 transformed = cardPoint;"),_.fragmentShader=_.fragmentShader.replace("#include <common>",`#include <common>
uniform vec3 uTone; varying vec4 vCell; varying float vMix; varying float vShade;`).replace("#include <map_fragment>",im),o&&(_.fragmentShader=_.fragmentShader.replace("#include <common>",`#include <common>
uniform float uGlow;`).replace("#include <emissivemap_fragment>",`#include <emissivemap_fragment>
totalEmissiveRadiance += diffuseColor.rgb * uGlow;`))},h=new Eu({map:u,alphaTest:.42,alphaToCoverage:!0});h.shadowSide=2,h.onBeforeCompile=c(!1),h.customProgramCacheKey=()=>o?"card-indoor":"card";const f=new Al({map:u,alphaTest:.5,depthPacking:3201});f.onBeforeCompile=c(!0),f.customProgramCacheKey=()=>"card-depth";const d=new Map;t.forEach(p=>{const _=`${Math.floor(p.x/150)}|${Math.floor(p.z/150)}`;d.set(_,[...d.get(_)??[],p])});for(const p of d.values()){const _=new Lu;_.setAttribute("position",new Mt(new Float32Array([-.5,-.5,0,.5,-.5,0,.5,.5,0,-.5,.5,0]),3)),_.setAttribute("normal",new Mt(new Float32Array(12).fill(.5),3)),_.setAttribute("uv",new Mt(new Float32Array(8),2)),_.setIndex([0,1,2,0,2,3]),_.setAttribute("iPlace",new as(new Float32Array(p.flatMap(x=>[x.x,x.y??0,x.z,x.s])),4)),_.setAttribute("iLook",new as(new Float32Array(p.flatMap(x=>[Ee()*6.283,Ee(),.82+Ee()*.36])),3));const m=p.reduce((x,M)=>[Math.min(x[0],M.x),Math.max(x[1],M.x),Math.min(x[2],M.z),Math.max(x[3],M.z)],[1e9,-1e9,1e9,-1e9]),g=new ft(_,h);_.computeBoundingSphere(),_.boundingSphere.center.set((m[0]+m[1])/2,i/2,(m[2]+m[3])/2),_.boundingSphere.radius=Math.hypot(m[1]-m[0],m[3]-m[2])/2+r*2,g.customDepthMaterial=f,g.castShadow=a,g.receiveShadow=!1,g.userData.card=!0,n.add(g)}}const rm=(n,e,t)=>{let i=!1;for(let r=0,s=n.length-1;r<n.length;s=r++){const[a,o]=n[r],[u,l]=n[s];o>t!=l>t&&e<(u-a)*(t-o)/(l-o)+a&&(i=!i)}return i};function sm(n,e,t){const i=[],r=[],s=[];for(let f=0;f<9;f++){const d=f*2.4,p=.05+f%3*.07,_=Math.cos(d)*p,m=Math.sin(d)*p,g=.1+f%4*.035,x=.012,M=.05;i.push(_-Math.sin(d)*x,0,m+Math.cos(d)*x,_+Math.sin(d)*x,0,m-Math.cos(d)*x,_+Math.cos(d)*M,g,m+Math.sin(d)*M),r.push(.42,.5,.3,.42,.5,.3,1,1,.85),s.push(0,1,0,0,1,0,0,1,0)}const a=new Dt;for(const[f,d]of[["position",i],["color",r],["normal",s]])a.setAttribute(f,new Mt(new Float32Array(d),3));const o=new Tt({color:"#6b8a3c",roughness:1,vertexColors:!0,side:2});o.onBeforeCompile=f=>{f.uniforms.uWind=Ra,f.vertexShader=f.vertexShader.replace("#include <common>",`#include <common>
uniform float uWind;`).replace("#include <begin_vertex>",`#include <begin_vertex>
                vec3 root = instanceMatrix[3].xyz; float far = smoothstep(46.0, 26.0, distance(root, cameraPosition));
                transformed *= far; transformed.x += sin(uWind * 1.8 + root.x * 0.8 + root.z) * 0.025 * step(0.05, position.y) * far;`)};const u=[],l=e.map(f=>[f,Math.min(...f.map(d=>d[0])),Math.max(...f.map(d=>d[0])),Math.min(...f.map(d=>d[1])),Math.max(...f.map(d=>d[1]))]);for(let f=0;f<t*6&&u.length<t;f++){const[d,p,_,m,g]=l[Math.floor(Ee()*3)],x=p+Ee()*(_-p),M=m+Ee()*(g-m);rm(d,x,M)&&u.push([x,M])}const c=new os(a,o,u.length),h=new Rt;u.forEach(([f,d],p)=>{h.position.set(f,.12,d),h.rotation.y=Ee()*6,h.scale.setScalar(.8+Ee()*.9),h.updateMatrix(),c.setMatrixAt(p,h.matrix)}),c.receiveShadow=!0,c.frustumCulled=!1,c.userData.card=!0,n.add(c)}class am{constructor(e,t){this.root=e,this.materials=t,this.bins=new Map,this.key=""}at(e,t,i,r){return this.x=e,this.z=t,this.c=Math.cos(i),this.s=Math.sin(i),this.key=r,this}quad(e,t,i="#ffffff",r=2,s=!1){const a=`${e}|${this.key}`;this.bins.has(a)||this.bins.set(a,{position:[],uv:[],color:[]});const o=this.bins.get(a),[u,l,,c]=t,h=Math.hypot(l[0]-u[0],l[1]-u[1],l[2]-u[2])/r,f=Math.hypot(c[0]-u[0],c[1]-u[1],c[2]-u[2])/r,d=s?[[0,0],[0,h],[f,h],[f,0]]:[[0,0],[h,0],[h,f],[0,f]],p=new Ye(i),_=Ee();for(const m of[0,1,2,0,2,3]){const g=t[m];o.position.push(this.x+g[0]*this.c+g[2]*this.s,g[1],this.z-g[0]*this.s+g[2]*this.c),o.uv.push(d[m][0]+_,d[m][1]),o.color.push(p.r,p.g,p.b)}}walls(e,t,i,r,s,a,o,u,l){this.quad(e,[[t,r,o],[i,r,o],[i,s,o],[t,s,o]],u,l),this.quad(e,[[i,r,a],[t,r,a],[t,s,a],[i,s,a]],u,l),this.quad(e,[[i,r,o],[i,r,a],[i,s,a],[i,s,o]],u,l),this.quad(e,[[t,r,a],[t,r,o],[t,s,o],[t,s,a]],u,l)}box(e,t,i,r,s,a,o,u,l){this.walls(e,t,i,r,s,a,o,u,l),this.quad(e,[[t,s,o],[i,s,o],[i,s,a],[t,s,a]],u,l)}build(){for(const[e,t]of this.bins){const i=new Dt;i.setAttribute("position",new Mt(new Float32Array(t.position),3)),i.setAttribute("uv",new Mt(new Float32Array(t.uv),2)),i.setAttribute("color",new Mt(new Float32Array(t.color),3)),i.computeVertexNormals();const[r,s]=e.split("|"),a=new ft(i,this.materials[r]);a.receiveShadow=s.endsWith("near"),a.castShadow=s.endsWith("near")&&r!=="glass"&&r!=="lit",this.root.add(a)}}}const om=["#cfc4ae","#bfb298","#d6cebd","#b0a088","#c2bbae","#bfa686","#b0b4ae","#ccb698","#9c8169"],Jo=["#8b8a83","#77776f","#99968c","#69695f","#857c6d","#7c6a58"],lm=["#7d3a33","#8c4538","#5f6f76","#54705f","#8d9292","#6d4437","#486173","#9a9d9b"],$o=["#2f6f8f","#3d6b4a","#7a4a2f","#4a5a66","#8a3a33","#2c5d7c"],_n=n=>n[Math.floor(Ee()*n.length)];function cm(n,e,t,i,r,s,a,o,u,l,c=.55){const h=(i+r)/2,f=(r-i)/2,d=a*c/f;n.quad(o,[[e-c,s-d,r+c],[t+c,s-d,r+c],[t+c,s+a,h],[e-c,s+a,h]],u,2.2),n.quad(o,[[t+c,s-d,i-c],[e-c,s-d,i-c],[e-c,s+a,h],[t+c,s+a,h]],u,2.2),n.quad("wall",[[t,s,r],[t,s,i],[t,s+a,h],[t,s+a,h]],l,3),n.quad("wall",[[e,s,i],[e,s,r],[e,s+a,h],[e,s+a,h]],l,3)}function Qo(n,e,t,i,r=1.65,s=1.15,a=1.25){const o=i>0?1:-1,u=(l,c,h,f)=>n.quad(l,[[e-o*(s/2+h),r-a/2-f,t+i*c],[e+o*(s/2+h),r-a/2-f,t+i*c],[e+o*(s/2+h),r+a/2+f,t+i*c],[e-o*(s/2+h),r+a/2+f,t+i*c]],"#ffffff",1);u("frame",.03,.09,.09),u(Ee()<.4?"lit":"glass",.05,0,0),n.quad("frame",[[e-.03*o,r-a/2,t+i*.07],[e+.03*o,r-a/2,t+i*.07],[e+.03*o,r+a/2,t+i*.07],[e-.03*o,r+a/2,t+i*.07]],"#ffffff",1)}function um(n){const e=a=>new Tt({vertexColors:!0,roughness:.92,side:2,...a}),t={wall:Ri(e({map:en("plaster"),normalMap:en("plaster-n",{srgb:!1})}),"stain"),slate:Ri(e({map:en("slate"),normalMap:en("slate-n",{srgb:!1})}),"ground"),tin:Ri(e({map:en("metal"),normalMap:en("metal-n",{srgb:!1}),roughness:.55,metalness:.2}),"ground"),lot:Ri(e({map:en("pavement")}),"ground"),frame:e({}),gate:e({map:en("profile"),roughness:.5,metalness:.3}),glass:new Tt({color:"#27343b",roughness:.1,metalness:.4}),lit:new Tt({color:"#34434b",roughness:.15,metalness:.2,emissive:"#ffbd6b",emissiveIntensity:0})},i=new am(n.root,t),r=[],s=(a,o)=>(a+49.5)*Math.sin(1.05)-(o-34)*Math.cos(1.05);for(let a=-420;a<470;a+=17)for(let o=-420;o<440;o+=15.5){const u=a+Math.floor(o/62)%2*6,l=o,c=Math.hypot(u-25,l);if(Aa(u,l)>-14.5||Math.abs(l+57.5)<16.5||Math.abs(u-116)<15||Math.abs(s(u,l))<14||c>430||l<-84&&l>-122&&u>-105&&u<80)continue;const f=c<175,d=c<235,p=`${Math.floor(u/200)}_${Math.floor(l/200)}_${f?"near":"far"}`,_=(Math.abs(s(u,l))<40?1.05:0)+(Ee()<.4?Math.PI/2:0)+(Ee()-.5)*.06,m=_n(om);i.at(u,l,_,p);const g=10+Ee()*4.5,x=6.2+Ee()*2.4,M=Ee()<.13?5.6:2.9+Ee()*.5,S=-8,E=-7.2,A=Ee()<.45,v=A?"tin":"slate",b=_n(A?lm:Jo);i.walls("wall",S,S+g,0,M,E,E+x,m,3),cm(i,S,S+g,E,E+x,M,1.5+Ee()*.7,v,b,m);const N=5+Ee()*3,w=S+.1;if(i.walls("wall",w,w+4.6,0,2.6,E+x,E+x+N,m,3),i.quad(Ee()<.5?"slate":v,[[w-.4,2.55,E+x+N+.4],[w+5.1,3.5,E+x+N+.4],[w+5.1,3.5,E+x-.3],[w-.4,2.55,E+x-.3]],_n(Jo),2.2),d){i.quad("lot",[[-8.2,.03,7.4],[8.2,.03,7.4],[8.2,.03,-7.4],[-8.2,.03,-7.4]],_n(["#cfc5b4","#b9ae9b","#d9d2c4"]),2.4);for(let U=0;U<3;U++)Qo(i,S+1.6+U*(g-2.6)/2.4,E+x,1),Qo(i,S+1.6+U*(g-2.6)/2.4,E,-1);const L=_n(["#d8cdb9","#c3ae92","#e2dccf","#b98f70"]),k=2+Ee()*.4;i.box("wall",-8.3,8.3,0,k,7.2,7.45,L,3),i.box("wall",8.1,8.35,0,k,-7.4,7.4,L,3),i.box("wall",-8.35,-8.1,0,k,0,7.4,L,3),i.quad("gate",[[1.6,.05,7.5],[4.8,.05,7.5],[4.8,k+.25,7.5],[1.6,k+.25,7.5]],_n($o),1.4),i.quad("gate",[[8.4,.05,1.4],[8.4,.05,-1.8],[8.4,k+.25,-1.8],[8.4,k+.25,1.4]],_n($o),1.4)}const C=Ee()<.75?1+(Ee()<.45):0;for(let L=0;L<C;L++){const k=3.5+Ee()*4,U=1+Ee()*5-L*5;r.push({x:u+k*i.c+U*i.s,z:l-k*i.s+U*i.c,s:.95+Ee()*.8})}}return i.build(),fm(n),n.houseLight=t.lit,r}function fm(n){const e=r=>(s,a,o)=>{s.fillStyle=r?"#000":"#c9c3b6",s.fillRect(0,0,a,o);const u=a/18,l=o/9;for(let c=0;c<9;c++)for(let h=0;h<18;h++){const f=h*u,d=c*l,p=h%6===2||h%6===3;if(r||(s.fillStyle=`rgba(${Ee()<.5?"90,80,66":"255,250,238"},${Ee()*.13})`,s.fillRect(f,d,u,l),s.strokeStyle="rgba(70,64,56,.55)",s.lineWidth=2,s.strokeRect(f,d,u,l)),r&&Ee()>.4)continue;const _=_n(r?["#ffc877","#ffe0a6","#ffd48e","#cfe0ff"]:["#4a5c66","#3b4b55","#5d707a","#39464e"]);if(p){if(r||(s.fillStyle=_n(["#e9e6de","#d7cfc0","#b9c6cb","#e4dccb"]),s.fillRect(f+3,d+l*.18,u-6,l*.8),s.fillStyle="rgba(0,0,0,.22)",s.fillRect(f+3,d+l*.12,u-6,l*.07)),s.fillStyle=_,s.fillRect(f+7,d+l*.24,u-14,l*.34),!r){s.fillStyle="#e9e6de";for(let m=1;m<4;m++)s.fillRect(f+7+m*(u-14)/4,d+l*.24,2,l*.34)}}else r||(s.fillStyle="#efece4",s.fillRect(f+u*.2,d+l*.22,u*.6,l*.52)),s.fillStyle=_,s.fillRect(f+u*.25,d+l*.26,u*.5,l*.44),r||(s.fillStyle="#efece4",s.fillRect(f+u*.52,d+l*.26,2.5,l*.44),Ee()<.28&&(s.fillStyle="#e4e4e0",s.fillRect(f+u*.22,d+l*.8,u*.32,l*.13)))}if(!r)for(let c=0;c<26;c++){const h=Ee()*a,f=s.createLinearGradient(0,0,0,o*(.3+Ee()*.7));f.addColorStop(0,"rgba(60,52,42,.2)"),f.addColorStop(1,"rgba(60,52,42,0)"),s.fillStyle=f,s.fillRect(h,0,4+Ee()*16,o)}};n.neighbourGlass=new Tt({map:ii(2048,1024,e(!1)),emissiveMap:ii(2048,1024,e(!0)),emissive:"#ffffff",emissiveIntensity:0,roughness:.85});const t=Ri(new Tt({map:en("plaster"),color:"#bfb8aa",roughness:.95}),"stain"),i=new Tt({color:"#7d7a74",roughness:1});for(const[r,s,a]of[[-78,-98,.05],[-14,-108,-.04],[48,-98,0],[178,66,1.45],[-148,-52,1.52],[-60,-180,.02],[30,-186,0]]){const o=(u,l,c,h,f)=>{const d=new ft(u,l);d.position.set(r+c*Math.cos(a)+f*Math.sin(a),h,s-c*Math.sin(a)+f*Math.cos(a)),d.rotation.y=a,n.root.add(d)};o(new ht(52,27,12),[t,t,i,i,n.neighbourGlass,n.neighbourGlass],0,13.5,0),o(new ht(52.6,.9,12.6),t,0,27.3,0);for(const u of[-17,0,17])o(new ht(4,2.6,5),t,u,29,0),o(new ht(3.4,.25,2.2),i,u,2.8,7)}}const hm={8:[[[0,1.1],[1.1,0],[5.7,0],[6.8,1.1],[6.8,4.1],[6,5],[6.7,5.8],[6.7,8.9],[5.6,10],[1.2,10],[.1,8.9],[.1,5.8],[.9,5],[0,4.1]],[[1.9,2],[1.9,3.8],[2.3,4.2],[4.5,4.2],[4.9,3.8],[4.9,2],[4.6,1.7],[2.2,1.7]],[[2,6.1],[2,7.9],[2.3,8.2],[4.5,8.2],[4.8,7.9],[4.8,6.1],[4.5,5.8],[2.3,5.8]]],1:[[[0,6.9],[2.6,8],[2.6,0],[4.6,0],[4.6,10],[2.7,10],[0,8.7]]],M:[[[0,0],[1.8,0],[1.8,6.5],[3.8,3.1],[4.5,3.1],[6.5,6.5],[6.5,0],[8.3,0],[8.3,10],[6.5,10],[4.2,6],[1.8,10],[0,10]]],Y:[[[0,10],[2.1,10],[4,6.2],[5.9,10],[8,10],[5,4.4],[5,0],[3,0],[3,4.4]]],S:[[[0,1.2],[1.2,0],[5.7,0],[6.9,1.2],[6.9,4.6],[5.8,5.8],[2.2,5.8],[1.9,6.1],[1.9,7.9],[2.2,8.2],[4.7,8.2],[5,7.9],[5,7.4],[6.8,7.4],[6.8,8.8],[5.6,10],[1.2,10],[0,8.8],[0,5.2],[1.2,4],[4.7,4],[5,3.7],[5,2.1],[4.7,1.8],[2.2,1.8],[1.9,2.1],[1.9,2.7],[0,2.7]]],C:[[[0,1.4],[1.4,0],[5.8,0],[7.1,1.4],[7.1,3],[5.2,3],[5.2,2.3],[4.7,1.8],[2.4,1.8],[1.9,2.3],[1.9,7.7],[2.4,8.2],[4.7,8.2],[5.2,7.7],[5.2,7.1],[7.1,7.1],[7.1,8.6],[5.8,10],[1.4,10],[0,8.6]]],H:[[[0,0],[1.9,0],[1.9,4.1],[5.2,4.1],[5.2,0],[7.1,0],[7.1,10],[5.2,10],[5.2,6],[1.9,6],[1.9,10],[0,10]]],O:[[[0,1.5],[1.5,0],[5.8,0],[7.3,1.5],[7.3,8.5],[5.8,10],[1.5,10],[0,8.5]],[[1.9,2.4],[1.9,7.6],[2.5,8.2],[4.8,8.2],[5.4,7.6],[5.4,2.4],[4.8,1.8],[2.5,1.8]]],L:[[[0,0],[6,0],[6,1.8],[1.9,1.8],[1.9,10],[0,10]]]};function jo(n,e){n.moveTo(...e[0]);for(const t of e.slice(1))n.lineTo(...t);return n.closePath(),n}function dm(n,e,t){n.name="81 MY SCHOOL";const i=[];let r=0,s=0;for(const a of n.name){if(a===" "){r+=11;continue}a==="M"&&(s=r);const o=a==="8"||a==="1",u=o?5.2:3.5,[l,...c]=hm[a],h=jo(new ur,l);h.holes=c.map(p=>jo(new ra,p));const f=new Li(h,{depth:1.15,bevelEnabled:!1}),d=e(f,o?"blue":"trim",r,12,0,n);d.scale.setScalar(u),i.push(d),r+=Math.max(...l.map(p=>p[0]))*u+3.2}r-=3.2;for(const a of i)a.position.x-=r/2;t(s/2,29,-2.5,r-s+12,42,4,"roofEdge",n),t(0,8,1,r+18,8,23,"roofEdge",n),t(0,3.5,1,r+29,7,33,"foundation",n)}const ts={round:{height:4.801,card:6.612,tone:[.95,1.12,.72]},broad:{height:3.655,card:6.822,tone:[.98,1.1,.8]},fir:{height:19.157,card:19.779,tone:[1.35,1.6,1.4]},bush:{height:.87,card:3.132,tone:[1.15,1.35,.85]}};function pm(n){return mm(n),xm(n),vm(n),Sm(n),Mm(n),Tm(n),bm(n),Am(n,um(n)),sm(n.root,Xl,matchMedia("(pointer: coarse)").matches?5e3:16e3),{...wm(n),...Rm(n),...Cm(n),glows:n.glows,neighbourGlass:n.neighbourGlass,houseLight:n.houseLight}}function Qs(n,e,t,i,r=1.5){const s=new ur;t.forEach((o,u)=>{const l=t[(u+t.length-1)%t.length],c=t[(u+1)%t.length],h=f=>{const d=Math.hypot(f[0]-o[0],f[1]-o[1]),p=Math.min(r/d,.45);return[o[0]+(f[0]-o[0])*p,-(o[1]+(f[1]-o[1])*p)]};u?s.lineTo(...h(l)):s.moveTo(...h(l)),s.quadraticCurveTo(o[0],-o[1],...h(c))});const a=new Li(s,{depth:.12,bevelEnabled:!1,curveSegments:5});a.rotateX(-Math.PI/2),a.translate(0,i-.12,0),n.add(e,a)}const Xl=[[[26,-6.6],[36,-7.4],[47,-7.6],[47,-.4],[25,-.4],[25,-6]],[[62.5,-45],[103,-45],[103,-1],[79,-1],[71,-8],[64.6,-18],[62.5,-30]],[[45.2,-45],[50,-45],[48.4,-38],[45.2,-24]],[[-1,12.4],[103,12.4],[103,38],[74,36],[28,32],[19.5,22],[-8,23]],[[-19,-36],[-3,-37],[-3,-9],[-9,-5],[-15,-12],[-19,-20]],[[-54,-20],[-28,-21],[-20,-8],[-26,8],[-40,18],[-54,2]],[[-20,24],[-9.5,24.5],[-9.5,52],[17,53],[27,63],[102,66],[102,69],[-17,69]]];function mm(n){const e=new Dn(900,900,.2,64);e.translate(20,-.16,0),n.add("earth",e),Qs(n,"asphalt",Qn,0,3),Xl.forEach(i=>{Qs(n,"curb",_m(i,.22),.09,2),Qs(n,"grass",i,.13,2)});const t=(i,r,s,a,o=10)=>{const u=(l,c,h,f=a,d=0)=>{const p=new ht(f,.1,c);p.translate(0,h,d),p.rotateY(s),p.translate(i,0,r),n.add(l,p)};u("paving",o+5,-.06),u("tarmac",o,-.02);for(let l=-a/2;l<a/2;l+=9){const c=new ht(4,.02,.16);c.translate(l,.04,0),c.rotateY(s),c.translate(i,0,r),n.add("paint",c)}};t(20,-57.5,0,560),t(-49.5,34,-1.05,380,7),t(116,20,Math.PI/2,480,8);for(let i=-61.5;i<-53;i+=1.3)n.box("paint",53,59,.03,.05,i,i+.65);for(let i=0;i<9;i++){const r=new ht(.16,.02,1.7);r.rotateY(.05),r.translate(56-i*.12,.02,-44+i*2.7),n.add("paint",r)}Qn.forEach(([i,r],s)=>{const[a,o]=Qn[(s+1)%Qn.length],u=Math.hypot(a-i,o-r),l=-Math.atan2(o-r,a-i),c=(h,f)=>{const d=(p,_,m,g)=>{const x=new ht(f-h,m,g);x.translate((h+f)/2,_,0),x.rotateY(l),x.translate(i,0,r),n.add(p,x)};d("stone",.2,.4,.3),d("metal",1.75,.07,.07),d("metal",.65,.07,.07);for(let p=h;p<=f;p+=.55){const _=new ht(.045,1.5,.045);_.translate(p,1.15,0),_.rotateY(l),_.translate(i,0,r),n.add("metal",_)}};if(s)return c(0,u);c(0,ua[0]-i),c(ua[1]-i,u),gm(n)})}function gm(n){const[e,t]=ua,i=-46,r=(e+t)/2,s=(t-e)/2;for(const f of[e,t])for(const d of[-1.5,1.5])n.box("metal",f-.09,f+.09,0,4.3,i+d-.09,i+d+.09);const a=f=>4.25+1.25*Math.sin(f*Math.PI),o=[];for(let f=0;f<14;f++){const[d,p,_,m]=[e-.5+(t-e+1)*f/14,e-.5+(t-e+1)*(f+1)/14,a(f/14),a((f+1)/14)];o.push([[d,_,i-1.9],[d,_,i+1.9],[p,m,i+1.9]],[[d,_,i-1.9],[p,m,i+1.9],[p,m,i-1.9]]);for(const g of[-1.5,0,1.5]){const x=new ht(Math.hypot(p-d,m-_)+.04,.06,.06);x.rotateZ(Math.atan2(m-_,p-d)),x.translate((d+p)/2,(_+m)/2-.06,i+g),n.add("metal",x)}}n.faces("canopy",o),n.box("white",e-.2,t+.2,4,4.95,i-1.72,i-1.6);const u=f=>Pt(1536,160,(d,p,_)=>{d.fillStyle="#f6f8fa",d.fillRect(0,0,p,_),d.textAlign="center",d.font="900 138px Arial",d.fillStyle="#0c1f63",d.fillText("81-MAKTAB",p/2+5,132),d.fillStyle="#1f3fae",d.fillText("81-MAKTAB",p/2,127)},{});n.picture(u(),"x",i-1.73,r,4.475,t-e+.4,.95,-1),n.picture(u(),"x",i-1.59,r,4.475,t-e+.4,.95,1);const l=Pt(1024,720,(f,d,p)=>{f.clearRect(0,0,d,p),f.strokeStyle="#15171b",f.lineCap="round";const _=x=>150-118*Math.sin(x/d*Math.PI/2);f.lineWidth=11;for(let x=6;x<=d;x+=46)f.beginPath(),f.moveTo(x,p),f.lineTo(x,_(x)),f.stroke();f.lineWidth=17,f.beginPath();for(let x=0;x<=d;x+=16)f.lineTo(x,_(x));f.stroke();for(const x of[218,588,p-9])f.beginPath(),f.moveTo(0,x),f.lineTo(d,x),f.stroke();for(const x of[9,d-9])f.beginPath(),f.moveTo(x,_(x)),f.lineTo(x,p),f.stroke();f.lineWidth=9;const m=(x,M,S,E)=>{f.beginPath();for(let A=0;A<9.4;A+=.3){const v=S*(1-A/10.5);f.lineTo(x+E*Math.cos(A)*v,M+Math.sin(A)*v)}f.stroke()};for(let x=52;x<d;x+=104)m(x-24,650,40,1),m(x+30,650,40,-1),m(x,180,30,1);const g=(x,M,S)=>{f.fillStyle=S,f.beginPath(),f.moveTo(0,x+130),f.lineTo(d,x-70),f.lineTo(d,x-70+M),f.lineTo(0,x+130+M),f.fill()};g(300,46,"#2238b8"),g(346,9,"#d02a3a"),g(355,58,"#f3f1f7"),g(413,9,"#d02a3a"),g(422,46,"#1d7a35")},{transparent:!0,alphaTest:.4,side:2,roughness:.55});for(const[f,d]of[[e+.12,1],[t-.12,-1]]){const p=new ft(new Wt(s-.15,3),l),_=1.32;p.scale.x=d,p.position.set(f+d*Math.cos(_)*s/2,1.55,i+Math.sin(_)*s/2),p.rotation.y=-d*_,p.castShadow=!0,n.root.add(p),n.solid(Math.min(f,f+d*1.1),Math.max(f,f+d*1.1),i,i+s)}const[c,h]=[t+1.6,i+.6];n.box("facade",c,c+4.6,0,3.1,h,h+3.6),n.box("plinth",c-.05,c+4.65,0,.5,h-.05,h+3.65),n.hipRoof(c,c+4.6,h,h+3.6,3.2,1.25,.55),n.solid(c,c+4.6,h,h+3.6),n.window("z",c-.01,h+1.1,1.75,1.2,1.35,-1,"paneLit"),n.window("x",h-.01,c+2.3,1.75,1.6,1.4,-1,"paneLit"),n.box("pvcPaint",c-.05,c,.05,2.15,h+2.2,h+3.1);for(const f of[c,c+4.4])n.box("trim",f-.03,f+.23,.5,3.1,h-.08,h)}const _m=(n,e)=>{const t=n.reduce((r,s)=>r+s[0],0)/n.length,i=n.reduce((r,s)=>r+s[1],0)/n.length;return n.map(([r,s])=>{const a=Math.hypot(r-t,s-i);return[r+(r-t)/a*e,s+(s-i)/a*e]})};function xm(n){const e=Y0,t=l=>1.6+l*2.99,i=(l,c)=>({a:t(l)-.85,b:t(l)+.85,y0:.95,y1:2.65,fill:"window",out:c}),r=l=>l<6||l>8&&l<21,s=l=>Hn.some(c=>t(l)>c.x0&&t(l)<c.x1),a=[...Array(25).keys()];n.wall("x",e.z0,e.x0,e.x1,{h:e.h,neg:"facade",pos:"corridorWall",plinth:-1,openings:[{a:ca[0],b:ca[1],y0:0,y1:2.7},...a.filter(r).map(l=>i(l,-1))]}),n.wall("x",e.z1,e.x0,e.x1,{h:e.h,neg:"classWall",pos:"facade",plinth:1,openings:a.filter(s).map(l=>i(l,1))}),n.wall("z",e.x0,e.z0,e.z1,{h:e.h,neg:"facade",pos:"corridorWall",plinth:-1}),n.wall("z",e.x1,e.z0,e.z1,{h:e.h,neg:"corridorWall",pos:"facade",plinth:1});for(let l=0;l<4;l++)for(let c=0;c<25;c++){const h=1.6+c*2.99,f=1.8+l*3.3,d=()=>Ee()<.62?"paneLit":"paneDark";!(h>63.5&&h<74&&l<4)&&!(l===0&&c<21)&&n.window("x",-.16,h,f,1.7,1.75,-1,d()),l===0&&s(c)||n.window("x",e.z1+.16,h,f,1.7,1.75,1,d())}for(let l=1;l<4;l++)for(const[c,h]of[[-.16,-1],[e.x1+.16,1]])n.window("z",c,5.75,1.8+l*3.3,1.7,1.75,h,"paneLit");for(const l of[.2,17.6,36.8,62.6,74.8])for(const c of[-.24,e.z1+.24])n.cylinder("pipe",l,.2,e.h,c,.07,.07,6);n.hipRoof(e.x0,e.x1,e.z0,e.z1,e.h+.1,3.1,.8);for(const l of[18,37,56])n.box("cornice",l-.6,l+.6,e.h+1.2,e.h+3.6,7.2,8.4);const o=Math.atan2(3.1,6.55),u=new Tt({color:"#16243c",roughness:.18,metalness:.5});for(let l=0;l<6;l++)for(let c=0;c<2;c++){const h=new ft(new ht(1.75,.06,1.9),u);h.rotation.x=o;const f=1.6+c*2.1;h.position.set(8+l*1.95,e.h+.25+f*Math.sin(o),e.z1+.8-f*Math.cos(o)),h.castShadow=!0,n.root.add(h)}fa(n,e.x0-.8,e.x1+.8,e.z0-.8,e.z1+.8,e.h-.12)}function fa(n,e,t,i,r,s){const a=[[e,t,i,i],[e,t,r,r],[e,e,i,r],[t,t,i,r]].map(([o,u,l,c])=>{const h=new ht(u-o+.08,.09,c-l+.08);return h.translate((o+u)/2,s,(l+c)/2),h});n.root.add(new ft(ni(a),n.m.led))}function vm(n){const e=et;n.box("cornice",e.x0-.5,e.x1+.55,e.h-.1,e.h+.75,e.z0-.5,e.z1+.35),n.hipRoof(e.x0,e.x1,e.z0,e.z1,e.h+.75,1.9,.35,!1),fa(n,e.x0-.5,e.x1+.55,e.z0-.5,e.z1+.35,e.h-.16);const t=Ze,i=t.h+.12,r=t.h+1.35,[s,a,o,u]=[t.x0-.4,t.x1+.4,t.z0+.1,t.z1+.7];n.faces("roof",[[s,r,o],[s,i,u],[a,i,u],[s,r,o],[a,i,u],[a,r,o]].reduce((d,p,_)=>(_%3===0&&d.push([]),d.at(-1).push(p),d),[])),n.faces("facade",[[[a-.25,i,u-.5],[a-.25,i,o],[a-.25,r,o]],[[s+.25,i,u-.5],[s+.25,r,o],[s+.25,i,o]]]),n.box("trim",s,a,t.h,t.h+.12,t.z0,u);const l=it;n.hipRoof(l.x0,l.x1,l.z0+.6,l.z1,l.h+.1,1.9,.5);const c=Qt;n.hipRoof(c.x0,c.x1,c.z0+1,c.z1+1.8,c.h+.12,1.5,.55);const h=kt;n.hipRoof(h.x0-3,h.x1,h.z0-.3,h.z1,h.h+.1,1.7,.8),fa(n,h.x0-3.8,h.x1+.8,h.z0-1.1,h.z1+.8,h.h-.1),n.box("stone",h.x1+.15,h.x1+1.6,0,.05,-17.6,-13.2);for(const[d,p]of[[-17.12,-16.82],[-13.98,-13.68]])n.box("trim",h.x1+.1,h.x1+.26,.55,3.1,d,p);n.box("trim",h.x1+.1,h.x1+.4,2.85,3.15,-17.5,-13.3);const f=h.x1+.15;n.box("trim",f,f+.34,3.12,3.22,-17.7,-13.1),n.box("trim",f,f+.16,3.22,3.3,-17.3,-13.5);for(const[d,p]of[[-17.18,-16.8],[-14,-13.62]])n.box("trim",f,f+.26,0,.62,d,p),n.box("trim",f,f+.26,2.7,2.86,d,p);n.box("metal",f,f+.03,1.75,2.3,-12.95,-12.5),n.box("stone",f,f+.05,2,2.6,-18.3,-17.8),n.box("trim",f,f+.22,2.95,3.05,-12.7,-12.6);for(const d of[-12.75,-18.05])n.box("metal",f+.35,f+.62,.1,.72,d-.13,d+.13),n.solid(f+.3,f+.7,d-.2,d+.2)}function Sm(n){const e=Z0;n.box("facade",e.x0,e.x1,0,e.h,e.z0,e.z1),n.box("plinth",e.x0-.06,e.x1+.06,0,.55,e.z0-.06,e.z1+.06),n.solid(e.x0,e.x1,e.z0,e.z1),n.hipRoof(e.x0,e.x1,e.z0,e.z1,e.h+.1,2.5);for(let t=e.x0+2.3;t<e.x1-1;t+=2.9)n.window("x",e.z0,t,2,1.6,1.6,-1,"paneLit"),Math.abs(t+36)>1.5&&n.window("x",e.z1,t,2,1.6,1.6,1,"paneLit");n.box("wood",-36.2,-34.4,0,2.4,e.z1,e.z1+.1)}function Mm(n){const e=Pt(1024,1024,(c,h)=>{c.translate(h/2,h/2),c.fillStyle="#0f8a62",c.beginPath(),c.arc(0,0,500,0,7),c.fill(),c.fillStyle="#b9e4ec",c.beginPath(),c.arc(0,0,430,0,7),c.fill(),c.strokeStyle="#2773b8",c.lineWidth=13,c.beginPath(),c.arc(0,-40,160,0,7),c.stroke();for(const d of[60,118])c.beginPath(),c.ellipse(0,-40,d,160,0,0,7),c.stroke();for(const d of[-120,-40,40]){const p=Math.sqrt(25600-(d+40)**2);c.beginPath(),c.moveTo(-p,d),c.lineTo(p,d),c.stroke()}c.fillStyle="#e8cf2e";for(const d of[-1,1])c.beginPath(),c.moveTo(0,175),c.quadraticCurveTo(d*150,175,d*285,20),c.lineTo(d*245,0),c.quadraticCurveTo(d*150,110,d*20,120),c.closePath(),c.fill();c.fillStyle="#2168ad",c.beginPath(),c.moveTo(0,-370),c.lineTo(190,-285),c.lineTo(0,-200),c.lineTo(-190,-285),c.closePath(),c.fill(),c.fillRect(-85,-262,170,80),c.fillRect(165,-285,11,120),c.fillStyle="#fff",c.font="900 96px Arial",c.textAlign="center",c.fillText("81",0,-248),c.fillStyle="#2168ad",c.font="900 118px Arial";const f="ECO SCHOOL";[...f].forEach((d,p)=>{c.save(),c.rotate(.98-p*(1.96/(f.length-1))),c.fillText(d,0,385),c.restore()})},{transparent:!0});n.picture(e,"x",-.19,68.8,7.4,8.6,8.6,-1),n.box("trim",70.6,72,0,2.5,-.22,-.12);const t=c=>(h,f,d)=>{h.clearRect(0,0,f,d),h.fillStyle=c,h.textAlign="center",h.font="900 128px Georgia, serif",h.fillText("YANGI O‘ZBEKISTON",f*.43,130,f*.8),h.fillText("MAKTAB OSTONASIDAN BOSHLANADI.",f/2,290,f*.97),h.font="900 74px Georgia, serif",h.fillText("SH.M.MIRZIYOYEV",f*.79,410)},i=Pt(2048,440,t("#5d5a4c"),{transparent:!0}),r=ii(2048,440,t("#ffffff"));n.m.letters.map=n.m.letters.emissiveMap=r,n.m.letters.transparent=!0,n.m.letters.alphaTest=.3,n.picture(i,"z",et.x1+.19,-32.25,4.7,12.6,2.71,1).position.y-=.05,n.picture(n.m.letters,"z",et.x1+.27,-32.25,4.7,12.6,2.71,1);const s=new Rt,a={blue:"#227eaf",trim:"#f9fbf7",roofEdge:"#35596d",foundation:"#879ba6"},o={},u=c=>o[c]??(o[c]=new Tt({color:a[c],roughness:.6})),l=(c,h,f,d,p,_)=>{const m=new ft(c,u(h));return m.position.set(f,d,p),m.castShadow=!0,_.add(m),m};dm(s,l,(c,h,f,d,p,_,m,g)=>{const x=l(new ht(1,1,1),m,c,h,f,g);return x.scale.set(d,p,_),x}),s.scale.setScalar(.034),s.position.set(80,.1,-39),s.rotation.y=Math.PI-.35,n.root.add(s)}const ym=()=>ii(64,64,n=>{const e=n.createRadialGradient(32,32,0,32,32,32);e.addColorStop(0,"rgba(255,255,255,1)"),e.addColorStop(.2,"rgba(255,255,255,.5)"),e.addColorStop(.45,"rgba(255,255,255,.17)"),e.addColorStop(.72,"rgba(255,255,255,.035)"),e.addColorStop(1,"rgba(255,255,255,0)"),n.fillStyle=e,n.fillRect(0,0,64,64)});function Tm(n){const{x:e,z:t,r:i}=ls;n.cylinder("curb",e,0,.22,t,i,i,48),n.cylinder("paving",e,.05,.24,t,i-.3,i-.3,48),n.cylinder("stone",e,.2,.75,t,2.7,2.7,32),n.cylinder("trim",e,.75,.82,t,2.85,2.85,32),n.cylinder("stone",e,.7,1.35,t,.35,.5,12),n.solid(e-2.6,e+2.6,t-2.6,t+2.6);const r=(c,h,f)=>{const d=(p,_,m,g,x,M,S)=>{const E=new ht(_,m,g);E.translate(x,M,S),E.rotateY(f),E.translate(c,0,h),n.add(p,E)};for(let p=0;p<4;p++)d("bench",1.9,.05,.11,0,.62,-.2+p*.14);for(let p=0;p<4;p++)d("bench",1.9,.11,.05,0,.75+p*.14,-.27-p*.03);for(const p of[-.8,.8])d("metal",.06,.62,.5,p,.31,0),d("metal",.06,.6,.06,p,.9,-.33)};r(38,-8.6,Math.PI),r(44,-8.9,Math.PI),r(63,-10,-2.2),r(33,-8,Math.PI),r(62.6,-20.5,-1.2),n.glows=[];const s=ym(),a=ii(128,128,c=>{c.fillStyle="#000",c.fillRect(0,0,128,128);const h=c.createRadialGradient(64,64,0,64,64,64);[[0,1],[.15,.72],[.35,.36],[.6,.12],[.8,.03],[1,0]].forEach(([f,d])=>h.addColorStop(f,`rgba(255,255,255,${d})`)),c.fillStyle=h,c.fillRect(0,0,128,128)}),o=(c,h)=>{n.cylinder("metal",c,0,4.4,h,.09,.05,8);const f=new ft(new hs(.24,12,8),n.m.streetLamp);f.position.set(c,4.55,h),n.root.add(f),u(c,4.55,h,"#ffcf87",2.6,.5);const d=new ft(new Wt(17,17),new Em(a,"#ffb765"));d.rotation.x=-Math.PI/2,d.position.set(c,.2,h),n.root.add(d),n.glows.push([d.material,.55])},u=(c,h,f,d,p,_=.75)=>{const m=new Uc(new cl({map:s,color:d,transparent:!0,opacity:0,blending:2,depthWrite:!1}));m.position.set(c,h,f),m.scale.setScalar(p),n.root.add(m),n.glows.push([m.material,_])};for(const[c,h]of[[62.2,-39],[48.4,-26.5],[64.2,-20.5],[47,-8.6],[60,-5.6],[30.5,-8.3],[31,-19.6],[80,-1.8],[-8,-3],[-12,15],[24,20],[22,30],[76,33],[-24,-21],[90,-26]])o(c,h);u(29.6,3.2,-15.4,"#ffe0a8",7,.5);const l=[];for(let c=26;c<46;c+=1.35)l.push([c,-6.4+Math.sin(c)*.35]);for(let c=-9.5;c<-1;c+=1.3)l.push([26.2,c]);for(let c=0;c<46;c++){const[h,f]=[62.8+c%23*1.7,c<23?-44.3:-2.2-Ee()];(f<-40||h>80)&&l.push([h,f])}for(let c=-43;c<-24;c+=1.7)l.push([45.4,c]);sr(n.root,"bush",l.map(([c,h])=>({x:c,z:h,y:.05,s:.38+Ee()*.3})),ts.bush)}class Em extends Tt{constructor(e,t){super({color:"#000000",emissive:t,emissiveMap:e,roughness:1,envMapIntensity:0,transparent:!0,opacity:0,blending:2,depthWrite:!1})}}function bm(n){const e=(p,_,m,g,x,M,S,E,A,v)=>{const b=new ht(M-x,v-A,E-S);b.translate((x+M)/2,(A+v)/2,(S+E)/2),b.rotateY(g),b.translate(_,0,m),n.add(p,b)},t=(p,_,m,g,x,M,S)=>e("paint",p,_,m,Math.min(g,M)-.06,Math.max(g,M)+.06,Math.min(x,S)-.06,Math.max(x,S)+.06,.12,.2),i=(p,_,m,g,x)=>{t(p,_,m,-g,-x,g,-x),t(p,_,m,-g,x,g,x),t(p,_,m,-g,-x,-g,x),t(p,_,m,g,-x,g,x)},r=(p,_,m,g,x)=>{for(const M of[-1.5,1.5])e("white",p,_,m,g-.05,g+.05,M-.05,M+.05,.1,2.1);e("white",p,_,m,g-.05,g+.05,-1.5,1.5,2.05,2.15);for(const M of[-1.5,1.5])e("white",p,_,m,g+Math.min(0,x),g+Math.max(0,x),M-.03,M+.03,.14,.2)},[s,a,o]=[4,38,.02];e("stone",s,a,o,-13,13,-13.5,13.5,0,.1);for(let p=0;p<10;p++)e(p%2?"turfA":"turfB",s,a,o,-12,12,-12.5+p*2.5,-10+p*2.5,.05,.14);i(s,a,o,11.4,12),t(s,a,o,-11.4,0,11.4,0);const[u,l,c]=[51,49.5,-.115];e("clay",u,l,c,-23,23,-12.5,12.5,0,.1),e("court",u,l,c,-20.5,20.5,-10,10,.05,.14),i(u,l,c,19.7,9.3),t(u,l,c,0,-9.3,0,9.3);for(const p of[-1,1])t(u,l,c,p*19.7,-4,p*14.5,-4),t(u,l,c,p*19.7,4,p*14.5,4),t(u,l,c,p*14.5,-4,p*14.5,4),r(u,l,c,p*19.7,p);el(n,u,l,2.4);const h=Pt(256,256,(p,_)=>{p.clearRect(0,0,_,_),p.strokeStyle="rgba(60,110,90,.9)",p.lineWidth=3;for(let m=-_;m<_*2;m+=22)p.beginPath(),p.moveTo(m,0),p.lineTo(m+_,_),p.moveTo(m,_),p.lineTo(m+_,0),p.stroke()},{transparent:!0,side:2,opacity:.55,depthWrite:!1});h.map.wrapS=h.map.wrapT=1e3,h.map.repeat.set(22,2);for(const[p,_,m,g]of[[0,-11.2,43,0],[0,11.2,43,0],[-21.5,0,22.4,Math.PI/2],[21.5,0,22.4,Math.PI/2]]){const x=new ft(new Wt(m,3.4),h);x.position.set(u+p*Math.cos(c)+_*Math.sin(c),1.8,l-p*Math.sin(c)+_*Math.cos(c)),x.rotation.y=c+g,n.root.add(x)}const[f,d]=[87.5,53.5];e("stone",f,d,c,-12,12,-9.5,9.5,0,.1),e("blueCourt",f,d,c,-11,11,-8.5,8.5,.05,.14),i(f,d,c,10.6,8),t(f,d,c,0,-8,0,8),el(n,f,d,1.8);for(const p of[-1,1])t(f,d,c,p*10.6,-2.4,p*5,-2.4),t(f,d,c,p*10.6,2.4,p*5,2.4),t(f,d,c,p*5,-2.4,p*5,2.4),e("metal",f,d,c,p*11.1-.08,p*11.1+.08,-.08,.08,0,3.4),e("white",f,d,c,p*10.3-.04,p*10.3+.04,-.9,.9,2.85,3.9),e("metal",f,d,c,Math.min(p*10.3,p*11.1),Math.max(p*10.3,p*11.1),-.05,.05,3.2,3.3)}function el(n,e,t,i){for(let r=0;r<40;r++){const s=r/40*Math.PI*2,a=new ht(i*.17,.08,.12);a.rotateY(-s-Math.PI/2),a.translate(e+Math.cos(s)*i,.16,t+Math.sin(s)*i),n.add("paint",a)}}function Am(n,e){const t=[...e],i=[[50.3,-12.6,1.12],[59.6,-19.4,1.28],[60.6,-11.4,.95],[73,-40,1.05],[71,-32,1.2],[29.5,-4.4,.42],[37,-3.4,.5],[101,-30,1.1],[99,-12,.9],[-50,-14,1.1]].map(([l,c,h])=>({x:l,z:c,s:h*.72,y:-3.4*h})),r=(l,c,h=1.35+Ee()*.8)=>t.push({x:l,z:c,s:h}),s=(l,c)=>!(l>-24&&l<78&&c>-41&&c<13)&&!(l>-11&&l<30&&c>22&&c<53)&&!(l>25&&l<101&&c>33&&c<66)&&!(l>-52&&l<-18&&c>-41&&c<-21),a=[];for(let l=0;l<520&&a.length<125;l++){const c=-54+Ee()*157,h=-44+Ee()*112;Aa(c,h)<2.5||!s(c,h)||c>48&&c<63&&h<-8||h>-44&&h<-40&&c<45||Math.hypot(c-80,h+42)<13||a.every(f=>Math.hypot(f[0]-c,f[1]-h)>4)&&(a.push([c,h]),r(c,h))}for(let l=24;l<76;l+=4.8)r(l+Ee()*2,16+Ee()*8);for(const[l,c]of[[-13,-30],[-9,-22],[-14,-15],[-10,-10]])r(l,c);for(const[l,c]of[[42,-3.6],[31.5,-2.9]])r(l,c,.8);for(let l=-330;l<360;l+=7.5)for(const c of[-49.4,-66.2])!(l>44&&l<68)&&Math.abs(l-116)>9&&Ee()<.86&&r(l+Ee()*2,c,1.5+Ee()*.7);for(let l=-330;l<330;l+=9)for(const c of[109.5,122.5])Math.abs(l+57.5)>13&&Ee()<.7&&r(c,l+Ee()*3,1.3+Ee()*.6);for(let l=0;l<900;l++){const c=Ee()*6.3,h=330+Ee()*260;t.push({x:25+Math.cos(c)*h,z:Math.sin(c)*h,s:1.6+Ee()*1.4})}const[o,u]=[t.filter((l,c)=>c%5<3),t.filter((l,c)=>c%5>=3)];sr(n.root,"tree-round",o,ts.round),sr(n.root,"tree-broad",u,ts.broad),sr(n.root,"tree-fir",i,ts.fir)}function wm(n){const{x:e,z:t}=ls,i=new ft(new Dn(2.45,2.45,.05,32),new Tt({color:"#4aa7c4",roughness:.05,metalness:.25,emissive:"#2ab5ff",emissiveIntensity:0}));i.position.set(e,.79,t),n.root.add(i);const r=1500,s=new Float32Array(r*4);for(let l=0;l<r*4;l++)s[l]=Ee();const a=new Dt;a.setAttribute("position",new Mt(new Float32Array(r*3),3)),a.setAttribute("seed",new Mt(s,4));const o=new It({uniforms:{uTime:{value:0},uNight:{value:0},uScale:{value:500}},transparent:!0,depthWrite:!1,blending:2,vertexShader:`attribute vec4 seed; uniform float uTime, uNight, uScale; varying vec3 vC; varying float vA;
            vec3 hue(float h){ return clamp(abs(fract(h+vec3(0.,.667,.333))*6.-3.)-1.,0.,1.); }
            void main(){ float jet=floor(seed.x*13.); float t=fract(uTime*.55+seed.y); float a=jet/12.*6.2832; vec3 p; float life;
              if(jet<12.){ float h=2.3; p=vec3(cos(a)*mix(2.1,.35,t),h*4.*t*(1.-t),sin(a)*mix(2.1,.35,t)); life=1.; }
              else { float r=seed.z*.75*t; p=vec3(cos(seed.w*6.28)*r,.55+4.6*4.*t*(1.-t)*.55,sin(seed.w*6.28)*r); life=1.-t*.4; }
              p+=(seed.zwz-.5)*.09; vec4 m=modelViewMatrix*vec4(p,1.); gl_Position=projectionMatrix*m; gl_PointSize=clamp(uScale*.07*(.5+seed.w)/-m.z,1.,14.);
              vC=mix(vec3(.82,.94,1.),hue(jet/13.+uTime*.06)*1.5+.12,uNight); vA=life*mix(.42,.7,uNight); }`,fragmentShader:"varying vec3 vC; varying float vA; void main(){ float d=length(gl_PointCoord-.5); gl_FragColor=vec4(vC,vA*(1.-smoothstep(.12,.5,d))); }"}),u=new Gc(a,o);return u.position.set(e,.8,t),u.frustumCulled=!1,n.root.add(u),{water:o,pool:i.material}}function Rm(n){n.cylinder("steel",64.5,0,11,-26,.09,.05,10);const e=Pt(600,300,(r,s,a)=>{r.fillStyle="#1eb4d8",r.fillRect(0,0,s,a*.32),r.fillStyle="#d9263b",r.fillRect(0,a*.32,s,a*.36),r.fillStyle="#fff",r.fillRect(0,a*.34,s,a*.32),r.fillStyle="#25a54a",r.fillRect(0,a*.68,s,a*.32),r.fillStyle="#fff",r.beginPath(),r.arc(80,48,32,0,7),r.fill(),r.fillStyle="#1eb4d8",r.beginPath(),r.arc(92,48,32,0,7),r.fill(),r.fillStyle="#fff",[[2,3],[1,4],[0,5]].forEach(([o,u],l)=>{for(let c=0;c<u;c++){const h=130+(o+c)*22,f=26+l*22;r.beginPath();for(let d=0;d<10;d++){const p=d*Math.PI/5-Math.PI/2,_=d%2?3:7;r.lineTo(h+Math.cos(p)*_,f+Math.sin(p)*_)}r.fill()}})},{side:2}),t=new ft(new Wt(4,2,20,6),e);t.position.set(66.6,9.8,-26),n.root.add(t);const i=t.geometry.attributes.position.array.slice();return{wave(r){const s=t.geometry.attributes.position;for(let a=0;a<s.count;a++){const o=(i[a*3]+2)/4;s.setZ(a,Math.sin(o*7-r*4.2)*.26*o),s.setY(a,i[a*3+1]-o*o*.18)}s.needsUpdate=!0}}}function Cm(n){const e=(l,c,h,f,d=0)=>(l=l.index?l.toNonIndexed():l,l.translate(h,f,d),l.setAttribute("color",new Mt(new Float32Array(l.attributes.position.count*3).fill(c),3)),l),t=new ht(2.5,.56,1.6),i=t.attributes.position;for(let l=0;l<i.count;l++)i.getY(l)>0&&(i.setX(l,i.getX(l)*.68),i.setZ(l,i.getZ(l)*.84));t.computeVertexNormals();const r=ni([e(new ht(4.3,.5,1.76),1,0,.62),e(new ht(4.1,.2,1.66),.9,0,.93),e(t,.06,-.15,1.28),e(new ht(1.62,.05,1.34),1,-.15,1.57),...[-1.35,1.35].flatMap(l=>[-.82,.82].map(c=>{const h=new Dn(.32,.32,.2,14);return h.rotateX(Math.PI/2),e(h,.03,l,.32,c)}))]),s=new os(r,new Tt({color:"#ffffff",roughness:.3,metalness:.3,vertexColors:!0}),10),a=new os(ni([-.6,.6].map(l=>{const c=new ht(.1,.18,.34);return c.translate(2.1,.68,l),c})),n.m.streetLamp,10),o=Array.from({length:10},(l,c)=>({s:c%2?1:-1,x:-230+c*52,v:8+c*7%5}));o.forEach((l,c)=>s.setColorAt(c,new Ye(["#f3f3f0","#f3f3f0","#2c3440","#9fa8ad","#b63a35"][c%5]))),s.frustumCulled=a.frustumCulled=!1,n.root.add(s,a);const u=new Rt;return{drive(l){o.forEach((c,h)=>{c.x+=c.s*c.v*l,c.x>270&&(c.x=-240),c.x<-240&&(c.x=270),u.position.set(c.x,0,-57.5+c.s*2.4),u.rotation.y=c.s>0?0:Math.PI,u.updateMatrix(),s.setMatrixAt(h,u.matrix),a.setMatrixAt(h,u.matrix)}),s.instanceMatrix.needsUpdate=a.instanceMatrix.needsUpdate=!0}}}function Pm(n){const e={},t=(c,h)=>e[c]??(e[c]=h()),i=()=>t("walnut",()=>gs(new Tt({map:en("walnut"),roughness:.35}))),r=()=>t("leaf",()=>Pt(512,1024,(c,h,f)=>{const d=c.createLinearGradient(0,0,h,0);d.addColorStop(0,"#3f1d15"),d.addColorStop(.5,"#56281c"),d.addColorStop(1,"#3f1d15"),c.fillStyle=d,c.fillRect(0,0,h,f);for(let _=0;_<240;_++)c.fillStyle=`rgba(${Ee()<.5?"20,6,3":"130,72,48"},${Ee()*.13})`,c.fillRect(Ee()*h,Ee()*f,1+Ee()*2,90+Ee()*320);const p=(_,m,g,x,M)=>{const S=E=>{c.beginPath(),c.moveTo(_+E,m+x-E),c.lineTo(_+E,m+(M?70:0)+E),M?c.quadraticCurveTo(_+g/2,m-46+E,_+g-E,m+70+E):c.lineTo(_+g-E,m+E),c.lineTo(_+g-E,m+x-E),c.closePath()};S(0),c.fillStyle="rgba(12,3,1,.55)",c.fill(),S(12),c.fillStyle="#4d2318",c.fill(),c.strokeStyle="rgba(178,112,82,.55)",c.lineWidth=4,c.stroke(),S(34),c.strokeStyle="rgba(15,4,2,.6)",c.lineWidth=7,c.stroke()};p(66,90,380,500,!0),p(66,650,380,300,!1),c.strokeStyle="rgba(10,2,1,.7)",c.lineWidth=8,c.strokeRect(4,4,h-8,f-8)},{indoor:!0,roughness:.3})),s=(c,h,f,d,p,_,m,g)=>{const x=new $n;x.position.set(h,f,d),x.rotation.y=p;const M=new ft(new ht(_,m,.05),i());M.position.set(g*_/2,m/2,0),M.castShadow=!0,x.add(M);for(const S of[1,-1]){const E=new ft(new Wt(_,m),r());E.position.set(g*_/2,m/2,S*.027),S<0&&(E.rotation.y=Math.PI),x.add(E)}for(const S of[1,-1]){const E=new ft(new ht(.13,.025,.05),n.m.brass);E.position.set(g*(_-.12),1.02,S*.06),x.add(E)}c.add(x)},a=(c,h,f)=>c==="x"?[f,h]:[h,f],o=(c,h)=>c==="x"?h>0?0:Math.PI:h>0?Math.PI/2:-Math.PI/2;function u(c,h,f,d,p,_){const m=(g,x,M,S,E=.05)=>{const A=Math.min(h,h+_*E),v=Math.max(h,h+_*E);c==="x"?n.box("wood",g,x,M,S,A,v):n.box("wood",A,v,M,S,g,x)};m(f-.1,f,.04,p+.1),m(d,d+.1,.04,p+.1),m(f-.14,d+.14,p,p+.13,.07)}function l(c,h,f,d,p,_){n.picture(t(`plate-${_}`,()=>Pt(256,80,(m,g,x)=>{m.fillStyle="#e9c93c",m.fillRect(0,0,g,x),m.strokeStyle="#6b5310",m.lineWidth=5,m.strokeRect(4,4,g-8,x-8),m.fillStyle="#2b2208",m.font="700 34px Arial",m.textAlign="center",m.fillText(_,g/2,52,g-26)},{indoor:!0})),c,h+p*.075,f,d,.4,.125,p)}return{shutDoor(c,h,f,d,{width:p=.95,height:_=2.15,leaves:m=1,text:g}={}){u(c,h,f-p*m/2,f+p*m/2,_,d);for(let x=0;x<m;x++)n.picture(r(),c,h+d*.035,f+(x-(m-1)/2)*p,_/2+.04,p,_,d);for(let x=0;x<m;x++){const M=f+(m>1?x?.09:-.09:p*.38),S=Math.min(h+d*.05,h+d*.1),E=Math.max(h+d*.05,h+d*.1);c==="x"?n.box("brassy",M-.05,M+.05,1,1.03,S,E):n.box("brassy",S,E,1,1.03,M-.05,M+.05)}g&&l(c,h,f,1.72,d,g)},openDoor(c,h,f,d,p,{height:_=2.2,text:m,swing:g=d-f>1.3?2.95:1.75}={}){for(const A of[-1,1])u(c,h+A*.15,f,d,_,A);const x=d-f>1.3,M=x?(d-f)/2:d-f,S=o(c,p),E=c==="x"?p>0:p<0;for(const A of x?[0,1]:[0]){const v=A?d:f,[b,N]=a(c,h+p*.17,v),w=E?A===0:A===1;s(n.root,b,.04,N,S+(w?-g:g),M-.02,_-.03,w?1:-1)}m&&l(c,h-p*.15,f-.42,1.72,-p,m)},glassLeaf(c,h,f,d,p,_=1){const m=new $n;m.position.set(c,.04,h),m.rotation.y=f;const g=(M,S,E,A)=>{const v=new ft(new ht(M,S,.06),n.m.pvc);v.position.set(_*E,A,0),v.castShadow=!0,m.add(v)};g(.1,p,.05,p/2),g(.1,p,d-.05,p/2),g(d,.1,d/2,p-.05),g(d,.16,d/2,.08),g(d,.09,d/2,p*.42);const x=new ft(new Wt(d-.16,p-.2),n.m.doorGlass);x.position.set(_*d/2,p/2,0),m.add(x);for(const M of[1,-1]){const S=new ft(new ht(.03,.34,.05),n.m.brass);S.position.set(_*(d-.14),1.05,M*.06),m.add(S)}n.root.add(m)},plate:l,poster(c,h,f,d,p,_,m,g){const x=Math.min(h,h+m*.035),M=Math.max(h,h+m*.035),S=g==="photo"?"gilt":"wood";c==="x"?n.box(S,f-p/2-.05,f+p/2+.05,d-_/2-.05,d+_/2+.05,x,M):n.box(S,x,M,d-_/2-.05,d+_/2+.05,f-p/2-.05,f+p/2+.05),n.picture(t(`poster-${g}`,()=>Pt(512,384,Dm[g],{indoor:!0})),c,h+m*.042,f,d,p,_,m)},ring(c,h,f,d,p){const _=new mr(d,.012,5,18);p==="z"&&_.rotateY(Math.PI/2),_.translate(c,h,f),n.add("iron",_)}}}const tl=(n,e,t,i,r,s=13,a="rgba(60,60,70,.55)")=>{n.fillStyle=a;for(let o=0;o<r;o++)n.fillRect(e,t+o*s,i*(.75+Ee()*.25),4)},Dm={board(n,e,t){n.fillStyle="#e0b93f",n.fillRect(0,0,e,t),n.strokeStyle="#fff3c4",n.lineWidth=5;for(let i=-t;i<e;i+=26)n.globalAlpha=.25,n.beginPath(),n.moveTo(i,0),n.lineTo(i+t,t),n.stroke();n.globalAlpha=1;for(let i=0;i<3;i++)n.fillStyle="#fbfbf7",n.fillRect(28+i*158,84,140,268),tl(n,40+i*158,106,112,17);n.fillStyle="#7a2320",n.font="700 40px Georgia",n.textAlign="center",n.fillText("MAKTAB HAYOTI",e/2,58)},sheet(n,e,t){n.fillStyle="#f7f8f8",n.fillRect(0,0,e,t),n.fillStyle="#2e6da8",n.fillRect(0,0,e,62),n.fillStyle="#fff",n.font="700 34px Arial",n.textAlign="center",n.fillText("DARS JADVALI",e/2,44),n.strokeStyle="#9fb0bf",n.lineWidth=3;for(let i=0;i<=6;i++)n.beginPath(),n.moveTo(20+i*79,80),n.lineTo(20+i*79,t-18),n.stroke();for(let i=0;i<=8;i++)n.beginPath(),n.moveTo(20,80+i*35.6),n.lineTo(e-18,80+i*35.6),n.stroke()},photo(n,e,t){const i=n.createLinearGradient(0,0,0,t);i.addColorStop(0,"#6fb0dd"),i.addColorStop(.55,"#dcebe9"),i.addColorStop(.56,"#6f8f56"),i.addColorStop(1,"#3f6638"),n.fillStyle=i,n.fillRect(0,0,e,t),n.fillStyle="#8fa3b4",n.beginPath(),n.moveTo(0,t*.56);for(let r=0;r<=e;r+=32)n.lineTo(r,t*(.34+.2*Ee()));n.lineTo(e,t*.56),n.fill(),n.fillStyle="#e8eef2";for(let r=0;r<40;r++)n.beginPath(),n.arc(Ee()*e,t*(.7+Ee()*.28),3+Ee()*4,0,7),n.fill()},award(n,e,t){n.fillStyle="#f4efe0",n.fillRect(0,0,e,t),n.strokeStyle="#c69b34",n.lineWidth=14,n.strokeRect(20,20,e-40,t-40),n.fillStyle="#8a2b2b",n.font="700 56px Georgia",n.textAlign="center",n.fillText("DIPLOM",e/2,118),tl(n,110,160,290,7,20),n.fillStyle="#c69b34",n.beginPath(),n.arc(e/2,326,26,0,7),n.fill()}};function Lm(n,e){const t=et.x0+.15,i=hn-.15,r=et.z0+.15,s=et.z1-.15,a=10,o=(r+s)/2,u=i-t,l=s-r,c=Pt(2048,Math.round(2048*l/u),(_,m,g)=>{const x=m/u,M=L=>(L-t)*x,S=L=>(L-r)*x;_.fillStyle="#cf8f35",_.fillRect(0,0,m,g);for(let L=0;L<g;L+=.09*x)_.fillStyle=`rgba(${Ee()<.5?"70,38,8":"255,214,140"},${.05+Ee()*.1})`,_.fillRect(0,L,m,.09*x-1);const[E,A,v,b]=[t+2.1,i-1.1,r+.85,s-1.75];_.fillStyle="#4b9cc9",_.fillRect(M(E),S(v),(A-E)*x,(b-v)*x);for(let L=0;L<900;L++)_.fillStyle=`rgba(255,255,255,${Ee()*.05})`,_.fillRect(M(E)+Ee()*(A-E)*x,S(v)+Ee()*(b-v)*x,20+Ee()*120,1.5);const N=(L,k)=>{_.strokeStyle=L,_.lineWidth=k*x};N("#f3efe2",.07),_.strokeRect(M(E),S(v),(A-E)*x,(b-v)*x);const w=(v+b)/2,C=(E+A)/2;N("#eef1ee",.045),_.beginPath(),_.moveTo(M(C),S(v)),_.lineTo(M(C),S(b)),_.stroke(),_.beginPath(),_.arc(M(C),S(w),1.8*x,0,7),_.stroke(),N("#93293a",.055);for(const[L,k]of[[E,1],[A,-1]]){_.beginPath(),_.arc(M(L+k*1.2),S(w),5.1*x,k>0?-1.42:Math.PI-1.42,k>0?1.42:Math.PI+1.42),_.stroke(),_.strokeRect(Math.min(M(L),M(L+k*4.6)),S(w-1.8),4.6*x,3.6*x),_.beginPath(),_.arc(M(L+k*4.6),S(w),1.8*x,0,7),_.stroke();for(const U of[2,2.9,3.7])for(const H of[-1.8,1.8])_.beginPath(),_.moveTo(M(L+k*U),S(w+H)),_.lineTo(M(L+k*U),S(w+H*1.14)),_.stroke()}N("#e0933c",.045),_.strokeRect(M(C-8),S(w-4.2),16*x,8.4*x);for(const L of[-3,3])_.beginPath(),_.moveTo(M(C+L),S(w-4.2)),_.lineTo(M(C+L),S(w+4.2)),_.stroke();N("#ecc542",.045),_.beginPath(),_.moveTo(M(E),S(w)),_.lineTo(M(A),S(w)),_.stroke()},{indoor:!0,roughness:.12}),h=new ft(new Wt(u,l),c);h.rotation.x=-Math.PI/2,h.position.set((t+i)/2,.045,o),h.receiveShadow=!0,n.root.add(h);for(const _ of[3.4,9.1,14.8])n.box("gymWhite",_-.2,_+.2,6.35,7.1,r,s),n.box("gymWhite",_-.2,_+.2,6.05,6.35,r,r+.7),n.box("gymWhite",_-.2,_+.2,6.05,6.35,s-.7,s);for(const _ of[1,4.5,8,11.5,15,18.5])for(let m=0;m<17;m++)n.box("plastic",_-.85+m*.1,_-.775+m*.1,.62,1.16,r+.04,r+.14);n.box("pipeWhite",t,i,.5,.54,r+.05,r+.09);const f=new Dn(.17,.17,12.5,14);f.rotateZ(Math.PI/2),f.translate(6.4,.25,r+.36),n.add("mat",f),n.box("wood",.4,12.6,.04,.1,r+.2,r+.55),n.solid(0,12.8,r,r+.6);const d=Pt(2048,190,(_,m,g)=>{_.clearRect(0,0,m,g),_.strokeStyle="rgba(232,232,226,.95)",_.lineWidth=2;for(let x=0;x<=m;x+=19)_.beginPath(),_.moveTo(x,0),_.lineTo(x,g),_.stroke();for(let x=0;x<=g;x+=19)_.beginPath(),_.moveTo(0,x),_.lineTo(m,x),_.stroke();_.fillStyle="#f7f6f0",_.fillRect(0,0,m,15),_.fillRect(0,g-6,m,6)},{indoor:!0,transparent:!0,side:2});n.picture(d,"z",a,(r+1+s-1.3)/2,1.96,s-1.3-r-1,1,1);for(const _ of[r+.95,s-1.25])n.cylinder("steel",a,.04,2.6,_,.055,.05),n.cylinder("iron",a,2.6,7.1,_,.008,.008,4),n.solid(a-.12,a+.12,_-.12,_+.12);for(const[_,m]of[[t,1],[i,-1]]){const g=(A,v)=>[Math.min(_+m*A,_+m*v),Math.max(_+m*A,_+m*v)];n.box("boardGreen",...g(.8,.85),2.95,4,o-.9,o+.9);const[x,M]=g(.85,.862);for(const[A,v,b,N]of[[2.95,3,-.9,.9],[3.95,4,-.9,.9],[2.95,4,-.9,-.85],[2.95,4,.85,.9],[3.15,3.19,-.3,.3],[3.56,3.6,-.3,.3],[3.15,3.6,-.3,-.26],[3.15,3.6,.26,.3]])n.box("plastic",x,M,A,v,o+b,o+N);for(const A of[-.55,.55])n.box("steel",...g(0,.8),3.05,3.1,o+A-.03,o+A+.03),n.box("steel",...g(0,.8),3.8,3.85,o+A-.03,o+A+.03);const S=new mr(.23,.018,8,24);S.rotateX(Math.PI/2),S.translate(_+m*1.14,3.05,o),n.add("red",S);const E=new Dn(.23,.14,.42,12,1,!0);E.translate(_+m*1.14,2.83,o),n.add("netting",E)}const p=(_,m)=>{for(let g=.25;g<2.75;g+=.19)n.box("barWood",_-.12,_-.07,g,g+.045,m-.48,m+.48);for(const g of[-.5,0,.5])n.box("barWood",_-.12,_,.04,2.8,m+g-.03,m+g+.03)};p(i,o+3.6),p(i,o+2.55),n.box("wood",i-.85,i-.1,.04,.95,o-4.3,o-2.2);for(let _=0;_<4;_++)n.box("magenta",i-.95,i-.08,.96+_*.13,1.08+_*.13,o-4.4+_*.03,o-2.1-_*.04);n.solid(i-1,i,o-4.5,o-2),n.solid(i-.2,i,o+2,o+4.2),n.cylinder("steel",i-1.6,2,7.1,r+1.2,.02,.02,6),n.picture(Nm(),"x",s-.04,14.6,2.85,7.6,2.75,-1);for(const _ of[6,9.6,13.2,16.8]){n.box("barWood",_-1.55,_+1.55,.36,.41,s-.42,s-.14);for(const m of[-1.3,0,1.3])n.box("barWood",_+m-.04,_+m+.04,.04,.36,s-.4,s-.16)}n.solid(4.3,18.5,s-.5,s),e(n,[[6.2,7.06,o-3.5],[6.2,7.06,o+3.5],[12,7.06,o-3.5],[12,7.06,o+3.5],[17.8,7.06,o-3.5],[17.8,7.06,o+3.5]],.24)}function Nm(){return Pt(1792,648,(n,e,t)=>{const i=n.createLinearGradient(0,0,e,t);i.addColorStop(0,"#4a2f86"),i.addColorStop(.5,"#2e2a6b"),i.addColorStop(1,"#5a2f8a"),n.fillStyle=i,n.fillRect(0,0,e,t),n.lineWidth=46;for(const[o,u,l,c]of[[90,40,260,"#d96aa6"],[90,40,170,"#7d58b8"],[e-60,70,300,"#d96aa6"],[e-60,70,200,"#8a64c0"],[e-260,t,240,"#6a4aa8"]])n.strokeStyle=c,n.globalAlpha=.75,n.beginPath(),n.arc(o,u,l,0,7),n.stroke();n.globalAlpha=1,n.fillStyle="#31a9d6",n.beginPath(),n.moveTo(20,250),n.quadraticCurveTo(240,170,560,200),n.lineTo(560,262),n.quadraticCurveTo(240,240,20,318),n.fill(),n.fillStyle="#f4f4f2",n.beginPath(),n.moveTo(20,318),n.quadraticCurveTo(240,240,560,262),n.lineTo(560,312),n.quadraticCurveTo(240,300,20,382),n.fill(),n.fillStyle="#39a552",n.beginPath(),n.moveTo(20,382),n.quadraticCurveTo(240,300,560,312),n.lineTo(560,366),n.quadraticCurveTo(240,362,20,446),n.fill();const r=(o,u,l,c)=>{n.save(),n.translate(o,u),n.scale(l,1),n.strokeStyle=c,n.lineCap="round";for(const[h,f]of[[78,[[0,0],[30,130]]],[40,[[0,-10],[-95,40],[-40,85]]],[40,[[10,-10],[110,30],[175,-20]]],[52,[[30,130],[170,90],[300,20]]],[52,[[30,130],[-10,250],[-30,380]]]])n.lineWidth=h,n.beginPath(),f.forEach(([d,p],_)=>_?n.lineTo(d,p):n.moveTo(d,p)),n.stroke();n.fillStyle="#c23a3a",n.beginPath(),n.arc(-8,-78,44,0,7),n.fill(),n.restore()};r(1390,330,.9,"#eceaf0"),r(330,330,-.75,"#f3f1f4"),n.fillStyle="#fff",n.beginPath(),n.arc(e/2,118,92,0,7),n.fill(),n.strokeStyle="#2e2a6b",n.lineWidth=9,n.beginPath(),n.arc(e/2,118,76,0,7),n.stroke(),n.fillStyle="#2f9ccc",n.beginPath(),n.arc(e/2,118,42,0,7),n.fill(),n.fillStyle="#2e2a6b",n.font="800 30px Arial",n.textAlign="center",n.fillText("WT",e/2,129),n.fillStyle="#fff",n.font="700 40px Arial";const s=["WELCOME TO","TAEKWONDO","MATONAT CUP","CHAMPIONSHIPS","IN TASHKENT"];n.textAlign="right",s.forEach((o,u)=>n.fillText(o,e/2-112,58+u*44)),n.textAlign="left",s.forEach((o,u)=>n.fillText(o,e/2+112,58+u*44));const a=["#c0392b","#2d6ea8","#3b3f46","#c99a2c","#2f8f56"];for(let o=0;o<5;o++)for(let u=0;u<6;u++)n.fillStyle="#fbfbfd",n.beginPath(),n.roundRect(e/2-330+u*112,286+o*68,100,56,7),n.fill(),n.fillStyle=a[(u*2+o)%5],(u+o)%2?(n.beginPath(),n.arc(e/2-280+u*112,314+o*68,16,0,7),n.fill()):n.fillRect(e/2-312+u*112,306+o*68,64,15)},{indoor:!0,roughness:.7})}function Im(n,e,t,i){const r=hn+.15,s=et.x1-.15,a=et.z0+.15,o=et.z1-.15,u=(a+o)/2,l=.88,c=P=>24.6+1.75*Math.cos((P-u)/(o-a)*Math.PI),h=a+1.5,f=o-.02,d=new ur;d.moveTo(r,-h);for(let P=0;P<=28;P++){const Y=h+(f-h)*P/28;d.lineTo(c(Y),-Y)}d.lineTo(r,-f),d.closePath();const p=new Li(d,{depth:l-.06,bevelEnabled:!1});p.rotateX(-Math.PI/2),p.translate(0,.02,0),n.add("stageTop",p);const _=[],m=[];let g=0;for(let P=0;P<28;P++){const Y=h+(f-h)*P/28,B=h+(f-h)*(P+1)/28,X=c(Y)+.02,q=c(B)+.02,fe=Math.hypot(q-X,B-Y);for(const[ae,J,le,we]of[[X,.05,Y,g],[q,l,B,g+fe],[q,.05,B,g+fe],[X,.05,Y,g],[X,l,Y,g],[q,l,B,g+fe]])_.push(ae,J,le),m.push(J/1.1,we/1.1);g+=fe,P%5===4&&n.box("black",q-.01,q+.018,.05,l,B-.02,B+.02)}const x=new Dt;x.setAttribute("position",new Mt(new Float32Array(_),3)),x.setAttribute("uv",new Mt(new Float32Array(m),2)),x.computeVertexNormals(),n.add("oak",x);for(let P=0;P<28;P++){const Y=h+(f-h)*P/28,B=Y+(f-h)/28,X=(c(Y)+c(B))/2;n.box("plastic",X-.05,X+.045,l-.03,l+.012,Y,B)}n.solid(r,25.6,et.z0,et.z1),n.solid(25.6,26.4,u-4,u+4);for(let P=0;P<5;P++)n.box("oak",23.9-P*.32+.3,24.2-P*.32+.3,.04,.2+P*.17,a,h);const M=Pt(1280,720,(P,Y,B)=>{const X=P.createLinearGradient(0,0,0,B);X.addColorStop(0,"#0d4f9e"),X.addColorStop(.62,"#4fa9de"),X.addColorStop(1,"#bfe6f3"),P.fillStyle=X,P.fillRect(0,0,Y,B),P.fillStyle="rgba(255,255,255,.16)";for(let q=0;q<9;q++)P.beginPath(),P.arc(160+q*130,170+q%3*34,60+q%4*16,0,7),P.fill();P.fillStyle="#dceff4",P.fillRect(130,420,1020,210),P.fillStyle="#a52c38",P.beginPath(),P.moveTo(100,420),P.lineTo(190,372),P.lineTo(1090,372),P.lineTo(1180,420),P.fill(),P.fillStyle="#4c7891";for(let q=0;q<4;q++)for(let fe=0;fe<20;fe++)P.fillRect(156+fe*49,434+q*49,27,31);P.fillStyle="#4b8f4d",P.fillRect(0,630,Y,90),P.fillStyle="#fff",P.textAlign="center",P.font="800 118px Outfit, Arial",P.fillText("81-MAKTAB",Y/2,180),P.font="600 62px Outfit, Arial",P.fillText("Xush kelibsiz!",Y/2,282)},{basic:!0,toneMapped:!1});n.box("black",r,r+.1,1.72,5.18,u-3.12,u+3.12),n.picture(M,"z",r+.11,u,3.45,5.98,3.3,1);for(const P of[a+2.4,o-1])n.box("black",r+.5,r+1.15,l,l+1.15,P-.3,P+.3);n.box("oak",23.1,23.7,l,l+1.15,o-3.1,o-2.4),n.box("plastic",23.05,23.75,l+1.15,l+1.2,o-3.16,o-2.34),n.box("wood",27.2,28.1,.74,.81,a+1.5,a+4.1);for(const P of[27.3,28])for(const Y of[a+1.65,a+3.95])n.box("wood",P-.05,P+.05,.04,.74,Y-.05,Y+.05);n.solid(27.1,28.2,a+1.4,a+4.2);const S=(P,Y,B,X)=>{const q=new ur;return q.moveTo(-P/2,-Y/2),q.lineTo(P/2,-Y/2),q.lineTo(P/2,Y/2-X),q.quadraticCurveTo(P/2,Y/2,P/2-X,Y/2),q.lineTo(-P/2+X,Y/2),q.quadraticCurveTo(-P/2,Y/2,-P/2,Y/2-X),new Li(q,{depth:B,bevelEnabled:!0,bevelSize:.015,bevelThickness:.02,bevelSegments:2,curveSegments:5})},E=S(.45,.6,.06,.13);E.rotateX(-.12),E.rotateY(Math.PI/2),E.translate(.2,.83,0);const A=S(.44,.4,.07,.08);A.rotateX(-Math.PI/2),A.rotateY(Math.PI/2),A.translate(0,.42,0);const v=t([[.44,.05,.05,.02,.66,.26],[.07,.62,.045,.06,.33,.26],[.36,.04,.045,.04,.02,.26]]),b=[],N=a+.95,w=o-3;[[29.7,33.55,.14],[33.55,37.4,.28],[37.4,41.25,.42]].forEach(([P,Y,B])=>{n.box("tileGrey",P,Y,.04,B,N-.15,w+.15),n.box("plastic",P-.04,P,.04,B+.004,N-.15,w+.15),n.box("plastic",P-.04,Y,.04,B+.004,w+.15,w+.19);for(let X=0;X<4;X++)for(let q=N+.28;q<w-.1;q+=.54)b.push([[P+.55+X*.93,B,q]])});const C=ni([E,A]);n.instances(C,n.plain("seat"),b),n.instances(v,n.plain("black"),b,{cast:!1}),n.solid(29.6,41.4,N-.2,w+.25);for(const[P,Y,B]of[[a,a+.28,[27.6,31.35,35.05,38.75,42.4]],[o-.28,o,[27.6,31.35,35.05,41.6]]])for(const X of B)n.box("cream2",X-.24,X+.24,.04,6.35,P,Y),n.box("ceiling",X-.3,X+.3,6,6.12,P-(P>u?.05:0),Y+(P<u?.05:0));n.box("ceiling",26.6,s,1.92,2,a,a+.05);for(const[P,Y]of[[26.6,36.9],[41.1,s]])n.box("ceiling",P,Y,1.92,2,o-.05,o);for(const P of[29.5,33.2,36.9,40.6])for(let Y=0;Y<15;Y++)n.box("plastic",P-.75+Y*.1,P-.675+Y*.1,.35,.95,a+.06,a+.15);const L=6.7,k=6.34,U=(P,Y,B,X)=>n.box("ceiling",P,Y,k,L,B,X),H=[];U(r,s,a,a+1.25),U(r,s,o-1.25,o);const Q=[[r,24.4],[30.2,31.4],[37.1,38.3],[s-.9,s]];Q.forEach(([P,Y])=>U(P,Y,a+1.25,o-1.25));for(let P=0;P<3;P++){const Y=Q[P][1],B=Q[P+1][0],X=a+1.25,q=o-1.25;for(const[fe,ae,J]of[[.55,"tan",.17],[1.05,"ceiling",.09]])n.box(ae,Y,B,L-J,L,X,X+fe),n.box(ae,Y,B,L-J,L,q-fe,q),n.box(ae,Y,Y+fe,L-J,L,X+fe,q-fe),n.box(ae,B-fe,B,L-J,L,X+fe,q-fe);for(let fe=Y+.6;fe<B;fe+=1.75)H.push([fe,k-.02,a+.62],[fe,k-.02,o-.62])}for(const[P,Y]of Q.slice(1,3))for(let B=a+2.2;B<o-1.6;B+=1.7)H.push([(P+Y)/2,k-.02,B]);for(let P=a+2.2;P<o-1.6;P+=1.7)H.push([23.6,k-.02,P]);i(n,H,.13),n.picture(Um(),"z",s-.02,u,3.75,o-a-.1,5.1,-1)}function Um(){return Pt(2048,740,(n,e,t)=>{n.fillStyle="#f6d9c6",n.fillRect(0,0,e,t);const i="#ef5a2a",r="#1d1a20",s="#f2b56b",a="#3f7fa8",o=(c,h)=>{const f=(p,_)=>[(p[0]+_[0])/2,(p[1]+_[1])/2],d=h.length;n.fillStyle=c,n.beginPath(),n.moveTo(...f(h[d-1],h[0])),h.forEach((p,_)=>n.quadraticCurveTo(...p,...f(p,h[(_+1)%d]))),n.closePath(),n.fill()};o("#f7b9a3",[[0,240],[260,40],[520,330],[860,180],[1180,40],[1400,330],[2048,120],[2048,500],[2048,520],[2048,560],[1500,640],[1200,380],[900,500],[560,640],[260,420],[0,600]]),o(i,[[1180,0],[1130,170],[1390,190],[1330,330],[1290,440],[1500,470],[1610,330],[1730,180],[1900,330],[2048,220],[2048,100],[2048,60],[2048,0]]),o(r,[[1270,0],[1250,110],[1450,130],[1420,250],[1440,350],[1560,330],[1600,230],[1670,90],[1880,210],[2048,90],[2048,60],[2048,30],[2048,0]]),o(i,[[330,60],[470,0],[560,150],[480,260],[430,350],[560,400],[520,520],[410,640],[300,480],[350,380],[400,270],[250,200],[330,60]]),o(r,[[380,110],[460,90],[480,180],[430,250],[380,330],[490,420],[440,520],[400,560],[350,470],[390,390],[440,280],[320,220],[380,110]]);const u=(c,h,f,d,p,_,m)=>{for(let g=0;g<m;g++){const x=p+(_-p)*g/m,M=(_-p)/m;n.beginPath(),n.arc(c,h,f,x,x+M*.94),n.arc(c,h,f-d,x+M*.94,x,!0),n.closePath(),n.fillStyle="#fbf6ec",n.fill(),n.strokeStyle=r,n.lineWidth=3,n.stroke(),[2,6].includes(g%7)||(n.beginPath(),n.arc(c,h,f,x+M*.68,x+M*1.26),n.arc(c,h,f-d*.6,x+M*1.26,x+M*.68,!0),n.closePath(),n.fillStyle=r,n.fill())}};u(250,610,235,92,Math.PI*1.02,Math.PI*1.98,17),u(980,560,300,100,Math.PI*1.06,Math.PI*1.94,21),u(1640,800,330,105,Math.PI*1.08,Math.PI*1.9,21),n.fillStyle=s;for(const[c,h,f]of[[250,610,120],[980,560,180],[1640,800,205]])n.beginPath(),n.arc(c,h,f,Math.PI,0),n.fill();n.strokeStyle=i,n.lineWidth=9;for(const[c,h,f]of[[250,610,92],[980,560,146],[980,560,112],[1640,800,168]])n.beginPath(),n.arc(c,h,f,Math.PI,0),n.stroke();const l=(c,h,f,d)=>{n.save(),n.translate(c,h),n.rotate(-.5),n.fillStyle=d;for(let p=0;p<8;p++)n.rotate(Math.PI/4),n.beginPath(),n.ellipse(0,-f,f*.32,f*.72,0,0,7),n.fill();n.fillStyle="#fbf6ec",n.beginPath(),n.arc(0,0,f*.42,0,7),n.fill(),n.restore()};for(const[c,h,f,d]of[[1350,80,40,a],[1490,170,34,"#fbf6ec"],[1730,110,42,a],[1880,150,34,s],[1990,60,34,"#fbf6ec"]])l(c,h,f,d);o(i,[[1040,330],[1090,250],[1190,290],[1190,370],[1230,470],[1200,560],[1130,660],[1050,690],[930,680],[900,640],[930,560],[1e3,500],[990,400],[1040,330]]),n.fillStyle=r,n.beginPath(),n.arc(1100,268,46,0,7),n.fill(),n.save(),n.translate(1080,300),n.rotate(-2.6),n.fillStyle=s,n.beginPath(),n.moveTo(0,-7),n.lineTo(230,-26),n.quadraticCurveTo(300,-40,330,-78),n.lineTo(330,78),n.quadraticCurveTo(300,40,230,26),n.lineTo(0,7),n.fill(),n.restore(),n.save(),n.translate(690,690),n.rotate(.22),n.fillStyle=r,n.fillRect(-15,-430,30,430),n.beginPath(),n.moveTo(-34,-540),n.lineTo(34,-540),n.lineTo(22,-430),n.lineTo(-22,-430),n.fill(),n.fillStyle=i;for(let c=0;c<3;c++)for(const h of[-1,1])n.beginPath(),n.arc(h*46,-522+c*36,11,0,7),n.fill();n.strokeStyle="#d9c7a4",n.lineWidth=2;for(let c=-2;c<3;c++)n.beginPath(),n.moveTo(c*5,-530),n.lineTo(c*5,0),n.stroke();n.restore(),n.fillStyle=r,n.fillRect(760,480,150,230);for(const[c,h]of[[540,34],[640,56]])n.fillStyle="#4b4650",n.beginPath(),n.arc(835,c,h,0,7),n.fill(),n.fillStyle=s,n.beginPath(),n.arc(835,c,h*.4,0,7),n.fill();n.save(),n.translate(1890,480),n.rotate(.28),n.fillStyle="#c9ccd2",n.beginPath(),n.roundRect(-58,-120,116,200,56),n.fill(),n.strokeStyle=r,n.lineWidth=9,n.stroke();for(let c=-84;c<60;c+=28)n.beginPath(),n.moveTo(-54,c),n.lineTo(54,c),n.stroke();n.fillStyle=r,n.fillRect(-9,80,18,190),n.restore(),n.fillStyle=r;for(const[c,h,f]of[[90,130,1],[180,210,.8],[620,110,1],[760,220,.8],[900,90,1.1],[1080,130,.8],[600,330,.7],[1500,560,.8],[1230,600,.9],[70,330,.8]])n.save(),n.translate(c,h),n.scale(f,f),n.beginPath(),n.ellipse(0,40,17,12,-.4,0,7),n.ellipse(56,30,17,12,-.4,0,7),n.fill(),n.fillRect(12,-34,6,74),n.fillRect(68,-44,6,74),n.beginPath(),n.moveTo(12,-34),n.lineTo(74,-46),n.lineTo(74,-28),n.lineTo(12,-16),n.fill(),n.restore()},{indoor:!0,roughness:.85})}function Fm(n,e,t){Bm(n,e,t),rr.forEach((i,r)=>Gm(n,e,t,i,r===0)),Hn.forEach(i=>Hm(n,e,t,i))}function Om(n){const t=[...rr.map(i=>({a:i.x0+.35,b:i.x1-.35,y0:0,y1:2.85})),...Hn.map(i=>({a:i.door-.48,b:i.door+.48,y0:0,y1:2.2})),...Hn.flatMap(i=>[4.4,6.7].map(r=>({a:i.x0+r-.75,b:i.x0+r+.75,y0:2.35,y1:2.9})))];n.wall("x",Ge.z1,Ge.x0,Ge.x1,{h:3.3,neg:"corridorWall",pos:"classWall",openings:t});for(const i of Hn)for(const r of[4.4,6.7]){const[s,a,o]=[i.x0+r-.75,i.x0+r+.75,Ge.z1];for(const[l,c,h,f]of[[s,a,2.35,2.4],[s,a,2.85,2.9],[s,s+.05,2.35,2.9],[a-.05,a,2.35,2.9],[s+.73,s+.77,2.35,2.9]])n.box("plastic",l,c,h,f,o-.04,o+.04);const u=new ft(new Wt(1.5,.55),n.m.doorGlass);u.position.set((s+a)/2,2.625,o),n.root.add(u)}for(const i of rr)for(const[r,s,a]of[[i.x0,"classWall","corridorWall"],[i.x1,"corridorWall","classWall"]])n.wall("z",r,Ge.z1,11.5,{h:6.6,neg:s,pos:a});for(const i of[...new Set(Hn.flatMap(r=>[r.x0,r.x1]))])n.wall("z",i,Ge.z1,11.5,{h:3.3,neg:"classWall",pos:"classWall"});n.panel("laminate",Ge.x0,Ge.x1,Ge.z0,Ge.z1,.045),n.panel("ceilingWarm",Ge.x0,Ge.x1,Ge.z0,Ge.z1,3.2,!0,.86);for(const i of rr)n.panel("tileGrey",i.x0,i.x1,Ge.z1,11.5,.05),n.box("ceiling",i.x0,i.x1,3.2,3.32,Ge.z1,5.1),n.panel("ceiling",i.x0,i.x1,5,11.5,6.5,!0,.8),n.box("wall",i.x0,i.x1,3.3,6.6,3.6,3.7);for(const i of Hn)n.panel(i.style==="pc"?"lino":"redWood",i.x0,i.x1,Ge.z1,11.5,.05),n.panel("ceiling",i.x0,i.x1,Ge.z1,11.5,3.2,!0,.84)}function Bm(n,e,{spots:t,drape:i}){for(const l of[Ge.z0+.62,Ge.z1-.62])n.box("ceiling",Ge.x0+.2,Ge.x1-.2,3.13,3.2,l-.05,l+.05);const r=[];for(let l=3;l<74;l+=5.98)n.box("ceilingWarm",l-.16,l+.16,3,3.2,Ge.z0+.15,Ge.z1-.15),r.push([l+2,3.17,(Ge.z0+Ge.z1)/2],[l+4,3.17,(Ge.z0+Ge.z1)/2]);t(n,r,.2);const s=[...rr.map(l=>[l.x0+.35,l.x1-.35]),...Hn.map(l=>[l.door-.55,l.door+.55])].sort((l,c)=>l[0]-c[0]);let a=Ge.x0+.15;for(const[l,c]of[...s,[Ge.x1-.15,0]])n.box("skirt",a,l,.04,.16,Ge.z1-.18,Ge.z1-.15),a=c;n.box("skirt",Ge.x0+.15,19.9,.04,.16,Ge.z0+.15,Ge.z0+.18),n.box("skirt",23.1,Ge.x1-.15,.04,.16,Ge.z0+.15,Ge.z0+.18);for(let l=0;l<=20;l++){if(l>5&&l<9)continue;const c=1.6+l*2.99;for(const h of[-1,1])i(n,c+h*.98,Ge.z0+.24,.75,2.85,.5,!1,0,"blush");for(let h=0;h<11;h++)n.box("plastic",c-.55+h*.1,c-.475+h*.1,.22,.76,Ge.z0+.17,Ge.z0+.25)}[[1.5,"3-A"],[7.9,"3-B"],[10.3,"4-A"],[16.6,"4-B"],[25.7,"SHIFOKOR"],[55,"6-A"],[61.6,"6-B"],[70.8,"USTOZLAR XONASI"],[34.7,"5-A"],[43.7,"5-B"],[52.6,"INFORMATIKA"]].forEach(([l,c])=>e.shutDoor("x",Ge.z1-.15,l,-1,{text:c})),[[4.7,"photo"],[13.4,"sheet"],[31.6,"photo"],[40.5,"award"],[49.5,"photo"],[58.3,"board"],[72.9,"photo"]].forEach(([l,c])=>e.poster("x",Ge.z1-.15,l,1.82,c==="board"?1.7:.95,c==="board"?1.1:.72,-1,c)),e.poster("x",Ge.z0+.15,17.9,1.85,2,1.25,1,"board"),e.poster("x",Ge.z0+.15,25.2,1.85,2,1.25,1,"board"),e.poster("x",Ge.z0+.15,26.95,1.9,.8,.95,1,"sheet");for(let l=0;l<20;l++)(l<5||l>9)&&e.poster("x",Ge.z0+.15,3.095+l*2.99,1.85,.62,.8,1,["award","sheet","photo"][l%3]);e.poster("x",Ge.z0+.15,66,1.85,2.4,1.25,1,"board"),e.poster("x",Ge.z0+.15,70,1.85,2.4,1.25,1,"board");const u=Pt(256,128,(l,c,h)=>{l.clearRect(0,0,c,h);for(const[f,d]of[[0,"#d43b3b"],[12,"#fff"],[22,"#3a7fc4"]])l.fillStyle=d,l.beginPath(),l.moveTo(6+f*1.7,h/2),l.lineTo(96,8+f),l.lineTo(96,38+f*.4),l.lineTo(c-8-f,38+f*.4),l.lineTo(c-8-f,h-38-f*.4),l.lineTo(96,h-38-f*.4),l.lineTo(96,h-8-f),l.fill()},{indoor:!0,transparent:!0});for(const l of[28.9+.95,38.9+.2,57])n.picture(u,"x",Ge.z1-.16,l,1.55,.42,.21,-1);e.shutDoor("z",Ge.x1-.15,(Ge.z0+Ge.z1)/2,-1,{leaves:2,width:.85}),e.shutDoor("z",Ge.x0+.15,(Ge.z0+Ge.z1)/2,1,{leaves:2,width:.85})}const zm=[["YOU ARE A LEADER","#c4272f"],["YOU ARE CREATIVE","#ececec"],["YOU CAN DO IT","#6a3d9a"],["YOU ARE BETTER","#c4272f"],["YOU ARE BRAVE","#2d7fc0"],["YOU ARE A MAKER","#d8266a"],["YOU ARE SMART","#2f8f56"]];function Gm(n,e,{spots:t},{x0:i,x1:r},s){const a=[i+.16,i+2.65],o=[r-2.65,r-.16],u=5.4,l=.3,c=.15,h=11,f=h*c,d=u+h*l;for(let m=0;m<h;m++){const g=u+m*l,x=.05+m*c;n.box("granite",a[0],a[1],.05,x+c,g,g+l+.02),n.box("graniteDark",a[0],a[1],x+c-.025,x+c+.004,g-.02,g+.05);const[M,S]=zm[m%7];n.picture(km(M,S),"x",g-.006,(a[0]+a[1])/2,x+c/2-.012,2.3,c-.035,-1);const E=d-(m+1)*l,A=f+.05+m*c;n.box("granite",o[0],o[1],A-.16,A+c,E,E+l+.02)}n.box("granite",i+.15,r-.15,f-.12,f+.05,d,11.35),n.solid(a[0]-.2,a[1],u,11.5),n.solid(a[1],r,10.7,11.5);const p=(m,g,x,M)=>{const S=new ht(.07,.07,h*Math.hypot(l,c));S.rotateX(M*-Math.atan2(c,l)),S.translate(m,x,g),n.add("iron",S)};p(a[1]+.05,u+h*l/2,.05+f/2+1,1),p(o[0]-.05,u+h*l/2,f+.05+f/2+1,-1);for(let m=0;m<h;m++){const g=u+(m+.5)*l,x=.05+(m+1)*c,M=f+.05+(h-m)*c;n.box("iron",a[1]+.035,a[1]+.065,x,x+.92,g-.012,g+.012),n.box("iron",o[0]-.065,o[0]-.035,M,M+.92,g-.012,g+.012),e.ring(a[1]+.05,x+.32,g+.15,.1,"z"),e.ring(a[1]+.05,x+.6,g+.15,.075,"z")}n.box("iron",a[1]+.01,a[1]+.09,.05,1.25,u-.08,u),e.shutDoor("x",11.35,(o[0]+o[1])/2,-1,{leaves:2,width:.8,height:1.98});for(const[m,g]of[[i+1.4,3.55],[r-1.4,3.55]])n.window("x",11.34,m,g,1.6,1.6,-1,"paneLit");if(t(n,[[i+1.5,3.17,4.2],[r-1.5,3.17,4.2],[(i+r)/2,6.45,7],[(i+r)/2,6.45,9.6]],.18),!s)return;n.picture(Pt(1024,640,(m,g,x)=>{m.clearRect(0,0,g,x),m.strokeStyle="#3c4d2a",m.lineWidth=5,m.beginPath(),m.moveTo(20,150),m.bezierCurveTo(300,70,520,420,g-10,500),m.stroke(),m.fillStyle="#3f9a45";for(let M=0;M<28;M++){const S=M/28,E=20+S*(g-40),A=150+Math.sin(S*3)*40+S*340+(M%2?26:-22);m.save(),m.translate(E,A),m.rotate(M%2?.7:-.7),m.beginPath(),m.moveTo(0,-20),m.quadraticCurveTo(20,0,0,22),m.quadraticCurveTo(-20,0,0,-20),m.fill(),m.restore()}m.font="900 176px Outfit, Arial";for(const[M,S,E,A]of[["10",40,262,"#7d63a8"],["9",300,330,"#cf5a35"],["8",520,452,"#2f97d6"],["7",780,588,"#c62642"]])m.fillStyle=A,m.fillText(M,S,E)},{indoor:!0,transparent:!0}),"z",i+.165,7.6,2.5,6.2,3.9,1);const _=new ft(new Wt(2.4,h*Math.hypot(l,c)),Pt(512,768,(m,g,x)=>{m.fillStyle="#efe6d2",m.fillRect(0,0,g,x),m.fillStyle="#4b9ed0",m.beginPath(),m.ellipse(g/2,210,215,120,0,0,7),m.fill(),m.fillStyle="#5da250",m.beginPath(),m.ellipse(g/2,280,220,78,0,0,7),m.fill(),m.fillStyle="#e7a33b",m.fillRect(170,150,170,120),m.fillStyle="#b8432f",m.beginPath(),m.moveTo(140,158),m.lineTo(255,70),m.lineTo(370,158),m.fill(),m.fillStyle="#c0332f",m.save(),m.translate(g/2,520),m.rotate(-.14),m.fillRect(-170,-70,340,170),m.fillStyle="#fbf6e8",m.fillRect(-150,-56,300,140),m.fillStyle="#c0332f",m.fillRect(-4,-56,8,140),m.restore()},{indoor:!0,side:2}));_.position.set((o[0]+o[1])/2,f+.05+f/2-.3,u+h*l/2),_.rotation.set(Math.PI/2+Math.atan2(c,l),0,Math.PI),n.root.add(_)}const js={},km=(n,e)=>js[n]??(js[n]=Pt(1024,52,(t,i,r)=>{t.fillStyle=e,t.fillRect(0,0,i,r),t.fillStyle=e==="#ececec"?"#26436a":"#fff",t.font="800 38px Arial",t.textAlign="center",t.fillText(n,i/2,40)},{indoor:!0}));function Hm(n,e,{shape:t,spots:i,drape:r,plants:s},{x0:a,x1:o,door:u,style:l,name:c}){const h=Ge.z1+.15,f=11.35,d=a+.15,p=o-.15,_=7.4,m=l==="pc";e.openDoor("x",Ge.z1,u-.48,u+.48,1,{text:c}),n.box("steel",d,d+.04,.92,2.2,_-1.86,_+1.86),n.picture(Pt(1024,340,(S,E,A)=>{S.fillStyle="#1e4d40",S.fillRect(0,0,E,A);for(let v=0;v<40;v++)S.fillStyle="rgba(255,255,255,.018)",S.fillRect(Math.random()*E,Math.random()*A,260,26);S.fillStyle="#c3c8c8";for(const v of[E*.25,E*.75])S.fillRect(v-4,0,8,A);S.fillStyle="rgba(255,255,255,.92)",S.font="italic 50px Georgia",m||(S.fillText("Xush kelibsiz!",370,110),S.font="40px Georgia",S.fillText("a² + b² = c²",380,220),S.strokeStyle="rgba(255,255,255,.85)",S.lineWidth=4,S.strokeRect(60,80,130,130))},{indoor:!0,roughness:.55}),"z",d+.045,_,1.56,3.62,1.2,1),n.box("steel",d,d+.12,.86,.92,_-1.86,_+1.86),e.poster("z",d,_,2.62,.5,.36,1,"photo"),m?(n.box("plastic",d+.1,d+.14,1.1,2.6,h+.25,h+1.75),n.box("black",d+.08,d+.17,2.6,2.68,h+.2,h+1.8)):(n.box("black",d,d+.07,1.25,2.2,f-1.85,f-.2),n.picture(Pt(640,360,(S,E,A)=>{const v=S.createLinearGradient(0,0,E,A);v.addColorStop(0,"#2b6cb8"),v.addColorStop(1,"#7cc4e8"),S.fillStyle=v,S.fillRect(0,0,E,A),S.fillStyle="#fff",S.font="800 66px Arial",S.textAlign="center",S.fillText(c+" sinf",E/2,150),S.font="600 40px Arial",S.fillText("Bugungi mavzu",E/2,220)},{basic:!0,toneMapped:!1}),"z",d+.075,f-1.02,1.72,1.56,.88,1));const g=n.plain("steel"),x=n.plain("oak");if(m){const S=t([[.5,.03,.72,0,.74,0],[.42,.02,.62,.02,.6,0]]),E=t([-.32,.32].flatMap(C=>[[.05,.62,.035,.1,.38,C],[.5,.045,.045,0,.03,C],[.42,.04,.035,0,.7,C]])),A=t([[.38,.025,.4,0,.45,0],[.025,.24,.4,.2,.78,0]]),v=t([-.18,.18].flatMap(C=>[[.035,.46,.03,.02,.24,C],[.44,.035,.035,.02,.03,C],[.03,.48,.03,.2,.68,C]])),b=[],N=[];for(const C of[5.3,6.65,8])for(let L=0;L<5;L++){const k=a+2.7+L*1.2;b.push([[k,.05,C]]),N.push([[k+.52,.05,C]]),n.solid(k-.25,k+.72,C-.36,C+.36)}n.instances(S,x,b),n.instances(E,g,b,{cast:!1}),n.instances(A,x,N),n.instances(v,g,N,{cast:!1});const w=[];for(let C=0;C<5;C++)w.push([[a+2.4+C*1.3,.05,f-.42]]);n.instances(t([[1.1,.04,.62,0,.75,0],[.04,.74,.6,-.52,.37,0],[.04,.74,.6,.52,.37,0],[1,.4,.03,0,.5,.25]]),n.plain("cherry"),w),n.instances(t([[.52,.32,.03,0,1.12,.06],[.05,.16,.04,0,.88,.08],[.22,.02,.16,0,.79,.08],[.42,.02,.14,0,.785,-.17]]),n.plain("black"),w),n.instances(A,x,w.map(([C])=>[[C[0],.05,f-1.05],Math.PI/2])),n.instances(v,g,w.map(([C])=>[[C[0],.05,f-1.05],Math.PI/2]),{cast:!1}),n.solid(a+1.8,a+8.3,f-1.3,f);for(const C of[_-2.35,_+2.35]){n.box("cherry",d,d+.36,.04,2.05,C-.36,C-.32),n.box("cherry",d,d+.36,.04,2.05,C+.32,C+.36);for(let L=.1;L<2.1;L+=.48)n.box("cherry",d,d+.36,L,L+.03,C-.34,C+.34);n.box("cherry",d,d+.02,.04,2.05,C-.34,C+.34)}}else{const S=t([[.52,.035,1.24,0,.75,0],[.02,.32,1.1,-.2,.52,0]]),E=t([-.54,.54].flatMap(w=>[[.07,.68,.04,-.02,.38,w],[.5,.05,.05,0,.03,w],[.42,.04,.04,0,.71,w]])),A=t([[.4,.025,.4,0,.45,0],[.025,.26,.4,.2,.76,0]]),v=t([-.18,.18].flatMap(w=>[[.035,.44,.03,.02,.24,w],[.42,.035,.035,.02,.03,w],[.03,.46,.03,.2,.66,w]])),b=[],N=[];for(const w of[5.75,7.75,9.75])for(let C=0;C<4;C++){const L=a+3+C*1.42;b.push([[L,.05,w]]);for(const k of[-.3,.3])N.push([[L+.55,.05,w+k]]);n.solid(L-.3,L+.8,w-.64,w+.64)}n.instances(S,x,b),n.instances(E,g,b,{cast:!1}),n.instances(A,x,N),n.instances(v,g,N,{cast:!1});for(let w=0;w<4;w++){const C=h+2.3+w*.95;n.box("plastic",p-.42,p,.05,1.95,C,C+.9),n.box("steel",p-.425,p-.418,.1,1.9,C+.445,C+.455),w%2&&(n.box("leafGreen",p-.33,p-.11,1.95,2.15,C+.3,C+.52),s.push({x:p-.22,y:2.1,z:C+.41,s:.3}))}n.solid(p-.5,p,h+2.2,h+6.2)}n.box("oak",a+1.35,a+2,.76,.8,f-2,f-.7),n.box("oak",a+1.4,a+1.43,.05,.76,f-1.95,f-.75);for(const S of[f-1.97,f-.76])n.box("oak",a+1.4,a+1.95,.05,.76,S,S+.03);m||n.solid(a+1.3,a+2.05,f-2.05,f-.6);for(let S=0;S<3;S++){const E=a+1.505+S*2.99;for(let A=0;A<13;A++)n.box("plastic",E-.62+A*.1,E-.545+A*.1,.2,.78,f-.12,f-.04);if(m)for(const A of[-1,1])r(n,E+A*1.02,f-.16,.12,2.95,.5,!1,0,"cocoa");else for(let A=2.68;A>2;A-=.13)n.box("plastic",E-.9,E+.9,A-.062,A,f-.05,f-.035)}const M=[];for(const S of[2,4.5,7])for(const E of[5.4,7.5,9.6])M.push([a+S,3.17,E]);i(n,M,.17)}const Rn=(n,e,t,i,r)=>n.map(s=>({a:s-e/2,b:s+e/2,y0:t,y1:i,fill:"window",out:r})),ea=(n,e,t=2.25)=>({a:n,b:e,y0:0,y1:t}),Ci=n=>ni(n.map(([e,t,i,r,s,a])=>{const o=new ht(e,t,i);return o.translate(r,s,a),o}));function Vm(n){const e=Pm(n),t=[];n.plain=i=>{const r=n.m[i].clone();return r.vertexColors=!1,r.onBeforeCompile=n.m[i].onBeforeCompile,r.customProgramCacheKey=n.m[i].customProgramCacheKey,r},Wm(n),Om(n),qm(n,e,t),Lm(n,ar),Im(n,e,Ci,ar),Ym(n),Fm(n,e,{shape:Ci,spots:ar,drape:Km,plants:t}),sr(n.root,"plant",t,{height:1.902,card:1.98,tone:[1.5,1.6,1.3],shadow:!1,indoor:!0})}function Wm(n){n.wall("x",et.z0,et.x0,hn,{h:et.h,neg:"facade",pos:"gymSide",plinth:-1,openings:Rn([1,4.5,8,11.5,15,18.5],2,2.75,5.15,-1)}),n.wall("x",et.z0,hn,et.x1,{h:et.h,neg:"facade",pos:"cream2",plinth:-1,openings:Rn([29.5,33.2,36.9,40.6],1.9,2.35,5.5,-1)}),n.wall("z",et.x0,et.z0,et.z1,{h:et.h,neg:"facade",pos:"gymLime",plinth:-1}),n.wall("z",et.x1,et.z0,et.z1,{h:et.h,neg:"cream2",pos:"facade",plinth:1}),n.wall("z",hn,et.z0,et.z1,{h:et.h,neg:"gymLime",pos:"cream2"}),n.wall("x",et.z1,et.x0,hn,{h:Ze.h,neg:"gymWall",pos:"wall",openings:[ea(.3,2.1)]}),n.wall("x",et.z1,hn,et.x1,{h:Ze.h,neg:"cream2",pos:"wall",openings:[ea(38.1,39.9)]}),n.wall("x",et.z1,et.x0,hn,{base:Ze.h,h:et.h-Ze.h,neg:"gymWall",pos:"facade",openings:Rn([2.5,7,11.5,16],1.5,5.35,6.15,1)}),n.wall("x",et.z1,hn,et.x1,{base:Ze.h,h:et.h-Ze.h,neg:"cream2",pos:"facade",openings:Rn([29.5,33.2,36.9,40.6],1.6,5.3,6.2,1)}),n.wall("z",Ze.x0,Ze.z0,Ze.z1,{h:Ze.h,neg:"facade",pos:"wall",plinth:-1}),n.wall("z",Ze.x1,Ze.z0,Ze.z1,{h:Ze.h,neg:"wall",pos:"facade",plinth:1,openings:Rn([-21.7],1.8,1,2.7,1)}),n.wall("x",Ze.z1,Ze.x0,it.x1,{h:Ze.h,neg:"wall",pos:"wallpaper",openings:[ea(14.1,15.9)]}),n.wall("x",Ze.z1,Ze.x0,it.x1,{base:Ze.h,h:it.h-Ze.h,neg:"facade",pos:"wallpaper"}),n.wall("x",Ze.z1,it.x1,kt.x1,{h:Ze.h,neg:"wall",pos:"wall",openings:[{a:19.5,b:23.6,y0:0,y1:2.9}]}),n.wall("x",Ze.z1,kt.x1,Ze.x1,{h:Ze.h,neg:"wall",pos:"facade",plinth:1,openings:Rn([31.5,35,38.5,42],1.7,1,2.7,1)}),n.wall("z",it.x0,it.z0,it.z1,{h:it.h,neg:"facade",pos:"wallpaper",plinth:-1}),n.wall("x",it.z1,it.x0,it.x1,{h:it.h,neg:"wallpaper",pos:"facade",plinth:1,openings:Rn([1,4.8,8.6,12.4,16.2],1.9,.7,3,1)}),n.wall("z",it.x1,it.z0,it.z1,{h:it.h,neg:"wallpaper",pos:"gold"}),n.wall("z",it.x1,it.z1,Qt.z1,{h:Qt.h,neg:"facade",pos:"gold",plinth:-1}),n.wall("z",Qt.x1,kt.z1,Qt.z1,{h:Qt.h,neg:"wall",pos:"facade",plinth:1,openings:Rn([-10.4,-8.2,-6,-3.8,-1.6],1.8,.9,2.7,1)}),n.wall("z",Qt.x1,kt.z0,kt.z1,{h:Qt.h,neg:"wall",pos:"tambour",openings:[{a:-17,b:-13.8,y0:0,y1:2.75}]}),n.wall("z",kt.x1,kt.z0,kt.z1,{h:kt.h,neg:"tambour",pos:"facade",plinth:1,openings:[{a:-16.8,b:-14,y0:0,y1:2.7}]}),n.wall("x",kt.z1,kt.x0,kt.x1,{h:kt.h,neg:"tambour",pos:"facade",plinth:1,openings:Rn([26.6],1.7,1,2.7,1)});const[e,t]=ca;n.box("foyerBlue",Qt.x0+.15,e,0,Qt.h,-.2,-.15),n.box("foyerBlue",t,Qt.x1-.15,0,Qt.h,-.2,-.15),n.box("foyerBlue",e,t,2.7,Qt.h,-.2,-.15);for(const[i,r]of[[e,e+.03],[t-.03,t]])n.box("cream2",i,r,.04,2.7,-.2,.2);n.box("cream2",e,t,2.67,2.7,-.2,.2);for(const[i,r]of[[e-.05,e+.01],[t-.01,t+.05]])n.box("graniteDark",i,r,.04,2.75,-.23,-.19);n.box("graniteDark",e-.05,t+.05,2.69,2.75,-.23,-.19),n.box("black",e,t,.046,.056,-.75,.25);for(const[i,r,s]of[["tileGrey",{...et,x0:hn},6.7],["marble",Ze,3.3],["marble",it,4.2],["marble",Qt,3.3],["marble",kt,3.4]])n.panel(i,r.x0,r.x1,r.z0,r.z1,.04),n.panel("ceiling",r.x0,r.x1,r.z0,r.z1,s,!0,.78);n.panel("ceiling",et.x0,hn,et.z0,et.z1,7.1,!0,.8)}const ar=(n,e,t=.16)=>n.instances(new Dn(t,t,.05,16),n.m.lamp,e.map(i=>[i]),{cast:!1,receive:!1});function Xm(n,e,t="black",i=.3){return n.box(t,e.x0+.15,e.x1-.15,.04,.05,e.z0+.15,e.z0+.65),n.box(t,e.x0+.15,e.x1-.15,.04,.05,e.z1-.65,e.z1-.15),i}function qm(n,e,t){n.picture($s("board"),"z",it.x1+.17,-9.4,1.75,6.9,2.55,1),n.box("black",it.x1+.15,it.x1+.2,.04,.45,it.z0+.2,-.2),n.box("black",it.x1+.15,it.x1+1.05,.04,.052,it.z0+.2,-.2),n.picture($s("mural"),"z",Ze.x0+.17,-21.75,1.78,5.9,2.95,1),n.picture($s("eco"),"x",kt.z0+.17,26.5,1.75,3.4,2.75,1),Xm(n,Ze);const i=Pt(1024,330,(s,a,o)=>{const u=s.createLinearGradient(0,0,0,o);u.addColorStop(0,"#8cc4e6"),u.addColorStop(.55,"#e8f1ee"),u.addColorStop(.62,"#e9b978"),u.addColorStop(1,"#d6904a"),s.fillStyle=u,s.fillRect(0,0,a,o),s.fillStyle="rgba(255,255,255,.75)";for(const[l,c]of[[120,60],[420,40],[760,75]])for(let h=0;h<6;h++)s.beginPath(),s.arc(l+h*22,c+h%2*9,20,0,7),s.fill();s.fillStyle="#c98343",s.fillRect(640,175,330,110);for(let l=0;l<9;l++)s.fillRect(640+l*38,160,22,20);s.fillStyle="#b36c37",s.beginPath(),s.moveTo(560,290),s.lineTo(575,60),s.lineTo(620,60),s.lineTo(636,290),s.fill(),s.fillStyle="#2c6fb5";for(const l of[90,140,190])s.fillRect(566,l,64,10);s.beginPath(),s.arc(597,60,24,Math.PI,0),s.fill(),s.fillStyle="#2f8fc4";for(const l of[730,850])s.beginPath(),s.arc(l,178,38,Math.PI,0),s.fill();s.fillStyle="#5f9c4a";for(let l=0;l<16;l++)s.beginPath(),s.arc(30+l*33,285+l%3*8,26,Math.PI,0),s.fill()},{indoor:!0});n.picture(i,"x",Ze.z0+.17,7,1.8,8.6,2.75,1),n.box("blue",3.4,6.2,.42,.47,Ze.z0+.25,Ze.z0+.6);for(const s of[3.6,6])n.box("blue",s-.04,s+.04,.04,.42,Ze.z0+.28,Ze.z0+.34),n.box("blue",s-.04,s+.04,.04,.42,Ze.z0+.52,Ze.z0+.58);n.solid(3.3,6.3,Ze.z0,Ze.z0+.65),e.openDoor("x",Ze.z0,.3,2.1,-1,{text:"SPORT ZAL"}),e.openDoor("x",Ze.z0,38.1,39.9,-1,{text:"FAOLLAR ZALI"}),e.openDoor("x",Ze.z1,14.1,15.9,1,{text:"OSHXONA"}),e.shutDoor("x",Ze.z1-.15,1.2,-1,{text:"XO‘JALIK"}),e.shutDoor("x",Ze.z0+.15,30,1,{leaves:2,width:.8});for(const s of[13.2,17,27.4,33.2,36,42])e.poster("x",Ze.z0+.15,s,1.85,1.5,.95,1,s%2>1?"award":"board");for(const s of[5,8,11])e.poster("x",Ze.z1-.15,s,1.85,1.5,.95,-1,"board");Zm(n,e);for(const[s,a]of[[19.05,2],[19.05,1.3],[23.7,2.1],[23.7,1.55]])e.poster("x",-.2,s,a,.55,.4,-1,"award");["red","green","purple","blue","yellow"].forEach((s,a)=>{for(let o=-14+a*.5;o<-1.2;o+=.85)n.box(s,20.3+a*.38,20.42+a*.38,.045,.055,o,o+.5);n.cylinder(s,20.36+a*.38,.045,.056,-14.6+a*.5,.24,.24,20)});for(let s=.4;s<43;s+=1.3)(s<19||s>24)&&n.box("purple",s,s+.75,.045,.055,-21.8,-21.65);for(const s of[30,34,38,42])n.box("blue",s-1,s+1,.42,.47,-19.3,-18.9),n.box("steel",s-.9,s-.85,.04,.42,-19.2,-19),n.box("steel",s+.85,s+.9,.04,.42,-19.2,-19);["pot","pot","blue","pot","yellow"].forEach((s,a)=>{for(let o=a;o<10;o+=5){const u=-11.3+o*1.14;n.cylinder(s,24,.04,.42,u,.15,.2,14),t.push({x:24,y:.34,z:u,s:.52+Ee()*.2})}});for(const s of[19.1,23.8])n.cylinder("pot",s,.04,.42,-.62,.16,.21,14),t.push({x:s,y:.34,z:-.62,s:.72});n.solid(23.65,24.4,-11.7,-.6);const r=[];for(let s=-16;s<0;s+=2.7)r.push([20.3,3.27,s],[23,3.27,s]);for(let s=1;s<44;s+=3.6)r.push([s,3.27,-21.7]);r.push([26.5,3.37,-15.4]);for(const s of[1.5,4,8])r.push([23,3.17,s]);ar(n,r)}function Ym(n){const e=Ci([[1.35,.05,.85,0,.75,0]]),t=Ci([[.05,.75,.05,-.6,.37,-.35],[.05,.75,.05,.6,.37,-.35],[.05,.75,.05,-.6,.37,.35],[.05,.75,.05,.6,.37,.35]]),i=Ci([[.4,.05,.4,0,.45,0],[.4,.09,.03,0,.88,.2],[.4,.05,.03,0,.72,.2]]),r=Ci([[-.17,-.17],[.17,-.17],[-.17,.17],[.17,.17]].map(([u,l])=>[.03,l>0?.92:.45,.03,u,l>0?.46:.22,l])),s=[],a=[];for(const u of[2.2,5.6,9,12.4])for(const l of[-15.6,-12.4,-9.4]){s.push([[u,.04,l]]);for(const[c,h,f]of[[-.33,.62,0],[.33,.62,0],[-.33,-.62,Math.PI],[.33,-.62,Math.PI]])a.push([[u+c,.04,l+h],f+(Ee()-.5)*.25]);n.solid(u-.7,u+.7,l-.9,l+.9)}n.instances(e,n.plain("cream"),s),n.instances(t,n.plain("steel"),s,{cast:!1}),n.instances(i,n.plain("cream"),a),n.instances(r,n.plain("steel"),a,{cast:!1});for(const u of[-15.8,-13,-10.2]){n.box("black",it.x0+.15,it.x0+.18,1.05,2.45,u-.9,u+.9);for(const[l,c,h,f]of[[.98,1.05,-1,1],[2.45,2.52,-1,1],[1.05,2.45,-1,-.9],[1.05,2.45,.9,1],[1.7,1.76,-.9,.9]])n.box("plastic",it.x0+.15,it.x0+.24,l,c,u+h,u+f)}n.box("black",it.x0+.15,it.x0+1.1,.045,.052,it.z0+.15,it.z1-.15);for(const u of[1,4.8,8.6,12.4,16.2])for(const l of[-1,1]){const c=new Wt(.75,3,14,1),h=c.attributes.position;for(let f=0;f<h.count;f++)h.setZ(f,Math.sin(h.getX(f)*26)*.04);c.computeVertexNormals(),c.rotateY(Math.PI),c.translate(u+l*.85,1.75,it.z1-.3),n.add("plastic",c)}for(const u of[-.5,4.5,9.5,14.5])n.box("ceiling",u,u+.5,3.95,4.2,it.z0+.15,it.z1-.15);n.box("ceiling",it.x0,it.x1,3.95,4.2,-13,-12.5);const o=[];for(let u=.5;u<18;u+=1.9)o.push([u,4.17,-17.6],[u,4.17,-13.5],[u,4.17,-12],[u,4.17,-7.9]);ar(n,o,.13);for(const u of[7,12]){for(let l=0;l<3;l++){const c=new mr(.62-l*.18,.035,6,24);c.rotateX(Math.PI/2),c.translate(u,3.5-l*.16,-14.7),n.root.add(new ft(c,n.m.lamp))}n.cylinder("steel",u,3.4,4.2,-14.7,.02)}}function Zm(n,e){const t=kt.x1,i=Qt.x1;e.glassLeaf(t,-14.78,-Math.PI/2,.76,2.62),e.glassLeaf(t+.08,-16.76,.3,.98,2.62),e.glassLeaf(t+.08,-14.8,-.22,.98,2.62),n.solid(t-.1,t+.1,-14.78,-14),n.box("steel",t-.4,t+.4,.045,.055,-16.7,-14.1),e.glassLeaf(i,-17,-Math.PI/2,.62,2.7),e.glassLeaf(i,-13.8,Math.PI/2,.62,2.7),e.glassLeaf(i+.06,-16.36,.12,.95,2.66),e.glassLeaf(i+.06,-14.44,-.12,.95,2.66),n.solid(i-.1,i+.1,-17,-16.4),n.solid(i-.1,i+.1,-14.4,-13.8),n.picture(Pt(256,96,(r,s,a)=>{r.fillStyle="#0d7a43",r.fillRect(0,0,s,a),r.fillStyle="#fff",r.font="800 62px Arial",r.textAlign="center",r.fillText("EXIT",s/2,70)},{basic:!0,toneMapped:!1}),"z",i-.18,-15.4,2.95,.5,.19,-1),n.box("black",25.2,27.9,.045,.06,-16.6,-14.2);for(const[r,s]of[["plastic",-13.35],["green",-12.5]])n.cylinder(r,24.05,.35,2.25,s,.24,.02,14),n.cylinder("brassy",24.05,2.25,2.35,s,.03,.01,8),n.cylinder("iron",24.05,.04,.35,s,.14,.1,10);n.box("red",23.5,24,.04,.5,-18.2,-17.7),n.box("green",19,19.6,.04,.5,-18.2,-17.6)}function Km(n,e,t,i,r,s,a,o=0,u="curtain"){const l=new Wt(s,r-i,Math.max(8,Math.round(s*14)),6),c=l.attributes.position;for(let h=0;h<c.count;h++){const f=(c.getY(h)+(r-i)/2)/(r-i),d=c.getX(h);c.setZ(h,Math.sin(d*22)*.045),o&&c.setX(h,d*(.35+.65*Math.min(1,Math.abs(f-.32)*1.7))+o*(1-f)*.4)}l.computeVertexNormals(),a&&l.rotateY(Math.PI/2),l.translate(e,(i+r)/2,t),n.add(u,l)}const ta=document.querySelector("[data-tour]");ta&&Jm(ta).catch(n=>{console.error(n),ta.dataset.state="failed"});const $i={day:{sun:"#fff1d8",sunPower:4.2,fill:.75,skyFill:"#cfe2f7",groundFill:"#8d8468",fog:"#b4c4d6",density:.0018,glow:.47,night:0,dir:[38,71,-52],exposure:.92,env:.75,gain:1.7,sunAt:.595},dusk:{sun:"#ffa45e",sunPower:2.6,fill:.55,skyFill:"#c9b4d6",groundFill:"#5b4a4c",fog:"#b58f7f",density:.0024,glow:.46,night:.6,dir:[-90,20,-30],exposure:1.15,env:.75,gain:1.5,sunAt:.601},night:{sun:"#a9c2ff",sunPower:1.15,fill:.95,skyFill:"#8fabdf",groundFill:"#3a3c4c",fog:"#1f3050",density:.0024,glow:.46,night:1,dir:[40,60,-40],exposure:1.05,env:.9,gain:.8,sunAt:.6}};async function Jm(n){const e=n.querySelector("canvas"),t=matchMedia("(prefers-reduced-motion: reduce)").matches,i=matchMedia("(pointer: coarse)").matches,r=new P0({canvas:e,antialias:!0,powerPreference:"high-performance"});r.toneMapping=4,r.shadowMap.enabled=!0,r.shadowMap.type=1,r.shadowMap.autoUpdate=!1;let s=Math.min(devicePixelRatio||1,i?1.5:1.75);r.setPixelRatio(s);const a=new eo,o=new an(58,1,.08,1500);o.rotation.order="YXZ",a.fog=new _a("#cfe2ea",.002);const u=$m();a.add(u),await new Promise(D=>setTimeout(D,30)),$0(D=>`${n.dataset.photos}/${D}.webp?v=${n.dataset.version}`);const l=Q0(),c=new X0(em()),h=pm(c);Vm(c),a.add(c.finish());const{m:f,colliders:d}=c,p=new Ru,_=new Du;_.castShadow=!0,_.shadow.mapSize.setScalar(i?2048:4096),Object.assign(_.shadow.camera,{left:-72,right:72,top:62,bottom:-62,near:5,far:230}),_.shadow.normalBias=.06,_.shadow.bias=-4e-4,_.target.position.set(34,0,2);const m=new Ws("#fff0d8",0,26,1.4),g=new Ws("#4fc3ff",0,24,1.6),x=new Ws("#ffd9a0",0,20,1.6);g.position.set(ls.x,2.4,ls.z),x.position.set(31,3,-15.4),a.add(p,_,_.target,m,g,x);const M=new pr(r),S={},E={},A=["sun","skyFill","groundFill","fog"];let v=null,b="day",N=null,w=1;const C={},L=D=>C[D]??(C[D]=new Rl().loadAsync(`${n.dataset.photos}/sky-${D}.webp?v=${n.dataset.version}`).then(G=>(G.colorSpace=jt,G.wrapS=1e3,G.generateMipmaps=!1,G.minFilter=1006,G))),k=D=>$i[D].sunAt-(Math.atan2($i[D].dir[2],$i[D].dir[0])/(Math.PI*2)+.5),U=(D,G,ne)=>{const ve={};for(const $ in D)ve[$]=A.includes($)?D[$].clone().lerp(G[$],ne):$==="dir"?D.dir.clone().lerp(G.dir,ne):dn.lerp(D[$],G[$],ne);return ve},H=Object.fromEntries(Object.entries($i).map(([D,G])=>[D,Object.fromEntries(Object.entries(G).map(([ne,ve])=>[ne,A.includes(ne)?new Ye(ve):ne==="dir"?new z(...ve):ve]))]));function Q(D){Object.assign(E,D),u.material.uniforms.uGain.value=D.gain,u.material.uniforms.uHaze.value.copy(D.fog),a.fog.color.copy(D.fog),a.fog.density=D.density,_.color.copy(D.sun),_.intensity=D.sunPower,_.position.copy(D.dir).normalize().multiplyScalar(115).add(_.target.position),p.color.copy(D.skyFill),p.groundColor.copy(D.groundFill),p.intensity=D.fill,r.toneMappingExposure=D.exposure,a.environmentIntensity=D.env,wa.value=D.glow,f.paneLit.emissiveIntensity=D.night*1.15,f.streetLamp.emissiveIntensity=D.night*3,f.led.emissiveIntensity=D.night*2.4,f.letters.emissiveIntensity=D.night*1.7,h.neighbourGlass.emissiveIntensity=D.night*.9,h.houseLight.emissiveIntensity=D.night*1.2,h.water.uniforms.uNight.value=D.night,h.pool.emissiveIntensity=D.night*.8,h.glows.forEach(([G,ne])=>{G.opacity=D.night*ne,G.visible=D.night>.02}),x.intensity=D.night*45,g.intensity=D.night*60}async function P(D,G=!1){b=D,n.querySelectorAll("[data-time]").forEach($=>$.setAttribute("aria-pressed",String($.dataset.time===D))),n.dataset.time=D;const ne=await L(D),ve=u.material.uniforms;b===D&&(ve.uFrom.value=N?await L(N):ne,ve.uTurn.value.set(k(N??D),k(D)),ve.uTo.value=ne,v=G||!N?null:{...E},w=v?0:1,ve.uMix.value=w,N=D,v||Y())}function Y(){if(Q(H[N]),!S[N]){const D=new eo;D.add(u),S[N]=M.fromScene(D,.02,.1,1500).texture,a.add(u)}a.environment=S[N],r.shadowMap.needsUpdate=!0}let B=null,X=null,q=null,fe=!0;i||(B=new F0(r,new Vt(1,1,{type:1016,samples:4})),X=new Ii(new ue(256,256),.35,.55,.95),q=new gn(a,o,256,256),q.updateGtaoMaterial({radius:.75,distanceExponent:1.2,thickness:1.2,scale:1,samples:16}),q.updatePdMaterial({radius:9,rings:2,samples:16,normalPhi:4}),B.addPass(new H0(a,o)),B.addPass(q),B.addPass(X),B.addPass(new k0));const ae={yaw:.72,pitch:.33,distance:108,tYaw:.72,tPitch:.33,tDistance:108,idle:0},J=new z(36,7,-6);let le="orbit",we=null,ye=0,ce=0,Ie="sky";const rt=new Set,Be={x:0,y:0},He=new ue,Qe=()=>dn.clamp(1.45/o.aspect,1,1.75),se=(D=new z)=>D.set(Math.sin(ae.yaw)*Math.cos(ae.pitch),Math.sin(ae.pitch),-Math.cos(ae.yaw)*Math.cos(ae.pitch)).multiplyScalar(ae.distance*Qe()).add(J),de=(D,G)=>{const ne=G.x-D.x,ve=G.y-D.y,$=G.z-D.z;return[Math.atan2(-ne,-$),Math.atan2(ve,Math.hypot(ne,$))]};function ge(D){return Object.entries(Ji).filter(([G])=>G!=="sky").map(([G,ne])=>[G,Math.hypot(D.x-ne[0],D.z-ne[2])+(Ai(D.x,D.z)!==Ai(ne[0],ne[2])?40:0)]).sort((G,ne)=>G[1]-ne[1])[0][0]}function Re(D,G){const ne=[[D]],ve=new Set([D]);for(;ne.length;){const $=ne.shift(),Te=$.at(-1);if(Te===G)return $;for(const[Le,pe]of K0)for(const Xe of Le===Te?[pe]:pe===Te?[Le]:[])ve.has(Xe)||(ve.add(Xe),ne.push([...$,Xe]))}return[D,G]}function Me(D){if(oe(D),D==="sky"){if(le==="orbit")return;const pe=!Ai(o.position.x,o.position.z),Xe=pe?[]:Re(ge(o.position),"gate");return ae.yaw=ae.tYaw=.72,ae.pitch=ae.tPitch=.33,ae.distance=ae.tDistance=108,Ve([...Xe.map(tt=>new z(...Ji[tt])),se()],J,"orbit")}const{node:G,stop:ne,look:ve}=Zs[D],$=new z(...ne??Ji[G]),Le=(le==="orbit"?Re("sky",G).slice(1):Re(ge(o.position),G)).map(pe=>new z(...Ji[pe]));ne?Le.push($):Le[Le.length-1]=$,Le.length>1&&Le[0].distanceTo(o.position)<1.2&&Le.shift(),Ve(Le,new z(...ve),"walk")}function Ve(D,G,ne){const ve=o.position.clone(),$=[ve];D.forEach(Et=>{Et.distanceTo($.at(-1))>.25&&$.push(Et)}),He.set(0,0);const Te=()=>{o.position.copy($.at(-1)),[ye,ce]=de(o.position,G),le=ne,we=null,ne==="orbit"&&(ae.idle=3)};if(t||$.length<2)return Te();const Le=new ml($,!1,"centripetal");Le.arcLengthDivisions=600;const pe=Le.getLength(),Xe=240,tt=[0];for(let Et=1;Et<=Xe;Et++){const rn=Le.getPointAt((Et-.5)/Xe),Mn=Ai(rn.x,rn.z)&&rn.y<6?5.6:dn.clamp(9+rn.y*.75,9,34);tt.push(tt[Et-1]+pe/Xe/Mn)}we={curve:Le,times:tt,steps:Xe,length:pe,total:tt[Xe]+1.2,time:0,look:G,land:Te,yaw0:ye,pitch0:ce},le="fly"}const Ne=(D,G,ne)=>D+Math.atan2(Math.sin(G-D),Math.cos(G-D))*ne;function je(D){const G=we;G.time+=D;const ne=Math.min(G.time/G.total,1),ve=ne*ne*(3-2*ne)*.55+ne*.45,$=ve*G.times[G.steps];let Te=1;for(;Te<G.steps&&G.times[Te]<$;)Te++;const Le=dn.clamp((Te-1+($-G.times[Te-1])/(G.times[Te]-G.times[Te-1]))/G.steps,0,1);G.curve.getPointAt(Le,o.position);const pe=G.curve.getPointAt(Math.min(1,Le+(o.position.y>8?16:3.6)/G.length)),Xe=dn.smoothstep(Le,1-Math.min(.5,9/G.length),1);let[tt,Et]=pe.distanceTo(o.position)>.4?de(o.position,pe):[ye,ce];const[rn,Mn]=de(o.position,G.look);tt=Ne(tt,rn,Xe),Et=dn.lerp(Et*.8,Mn,Xe);const oi=1-Math.exp(-D*(Xe>.6?7:4));if(ye=Ne(ye,tt,oi),ce+=(Et-ce)*oi,ne>=1){const[Bi,_r]=[ye,ce];G.land(),ye=Ne(Bi,ye,0),ye=Bi,ce=_r}}const Je=(D,G)=>Aa(D,G)<.8||d.some(([ne,ve,$,Te])=>D>ne-.3&&D<ve+.3&&G>$-.3&&G<Te+.3);function st(D){const G=(...Mn)=>Mn.some(oi=>rt.has(oi));let ne=G("KeyD")-G("KeyA")+Be.x,ve=G("KeyW","ArrowUp")-G("KeyS","ArrowDown")-Be.y;ye+=(G("ArrowLeft","KeyQ")-G("ArrowRight","KeyE"))*1.7*D;const $=Math.hypot(ne,ve);$>1&&(ne/=$,ve/=$);const Te=G("ShiftLeft","ShiftRight")?8:Ai(o.position.x,o.position.z)?3.4:5,Le=1-Math.exp(-D*9);He.x+=(ne*Te-He.x)*Le,He.y+=(ve*Te-He.y)*Le;const pe=(He.x*Math.cos(ye)-He.y*Math.sin(ye))*D,Xe=(-He.x*Math.sin(ye)-He.y*Math.cos(ye))*D,tt=o.position,Et=Je(tt.x,tt.z);(Et||!Je(tt.x+pe,tt.z))&&(tt.x+=pe),(Et||!Je(tt.x,tt.z+Xe))&&(tt.z+=Xe);const rn=He.length();F+=rn*D*1.9,tt.y+=(1.7+(t?0:Math.sin(F*Math.PI)*.022*Math.min(1,rn/3))-tt.y)*(1-Math.exp(-D*6))}let F=0;function vt(D){ae.idle-=D,ae.idle<0&&!t&&(ae.tYaw+=D*.045);const G=1-Math.exp(-D*6);ae.yaw+=(ae.tYaw-ae.yaw)*G,ae.pitch+=(ae.tPitch-ae.pitch)*G,ae.distance+=(ae.tDistance-ae.distance)*G,se(o.position),[ye,ce]=de(o.position,J)}const We=new Map;let ot=0;e.addEventListener("pointerdown",D=>{e.setPointerCapture(D.pointerId),We.set(D.pointerId,[D.clientX,D.clientY]),n.dataset.touched=""}),e.addEventListener("pointermove",D=>{const G=We.get(D.pointerId);if(!G)return;const ne=D.clientX-G[0],ve=D.clientY-G[1];if(We.set(D.pointerId,[D.clientX,D.clientY]),We.size===2&&le==="orbit"){const[Te,Le]=[...We.values()],pe=Math.hypot(Te[0]-Le[0],Te[1]-Le[1]);ot&&(ae.tDistance=dn.clamp(ae.tDistance*ot/pe,45,170)),ot=pe;return}const $=2.6/Math.min(innerWidth,1100);le==="orbit"?(ae.tYaw+=ne*$,ae.tPitch=dn.clamp(ae.tPitch+ve*$*.6,.12,1.35),ae.idle=5):le==="walk"&&(ye+=ne*$,ce=dn.clamp(ce+ve*$,-1.2,1.2))});const xe=D=>{We.delete(D.pointerId),ot=0};e.addEventListener("pointerup",xe),e.addEventListener("pointercancel",xe),e.addEventListener("wheel",D=>{D.preventDefault(),le==="orbit"&&(ae.tDistance=dn.clamp(ae.tDistance*Math.exp(D.deltaY*9e-4),45,170),ae.idle=5)},{passive:!1});const _t=["KeyW","KeyA","KeyS","KeyD","KeyQ","KeyE","ArrowUp","ArrowDown","ArrowLeft","ArrowRight","ShiftLeft","ShiftRight"];addEventListener("keydown",D=>{if(!(D.ctrlKey||D.metaKey||D.altKey)){if(D.code==="Escape")return Me("sky");_t.includes(D.code)&&(D.code.startsWith("Arrow")&&D.preventDefault(),rt.add(D.code),n.dataset.touched="",le==="orbit"&&(D.code==="ArrowLeft"&&(ae.tYaw-=.12),D.code==="ArrowRight"&&(ae.tYaw+=.12),(D.code==="ArrowUp"||D.code==="KeyW")&&(ae.tDistance=Math.max(45,ae.tDistance*.94)),(D.code==="ArrowDown"||D.code==="KeyS")&&(ae.tDistance=Math.min(170,ae.tDistance*1.06)),ae.idle=5))}}),addEventListener("keyup",D=>rt.delete(D.code)),addEventListener("blur",()=>rt.clear());const De=n.querySelector("[data-stick]"),ke=De.firstElementChild,R=D=>{const G=De.getBoundingClientRect(),ne=G.width/2-22;let ve=D.clientX-G.left-G.width/2,$=D.clientY-G.top-G.height/2;const Te=Math.hypot(ve,$);Te>ne&&(ve*=ne/Te,$*=ne/Te),ke.style.transform=`translate(${ve}px, ${$}px)`,Be.x=ve/ne,Be.y=$/ne};De.addEventListener("pointerdown",D=>{De.setPointerCapture(D.pointerId),n.dataset.touched="",R(D)}),De.addEventListener("pointermove",D=>{De.hasPointerCapture(D.pointerId)&&R(D)});const y=()=>{Be.x=Be.y=0,ke.style.transform=""};De.addEventListener("pointerup",y),De.addEventListener("pointercancel",y),n.querySelectorAll("[data-place]").forEach(D=>D.addEventListener("click",()=>{Me(D.dataset.place),D.blur()})),n.querySelectorAll("[data-time]").forEach(D=>D.addEventListener("click",()=>{P(D.dataset.time),D.blur()}));const V=n.querySelector("[data-full]");document.fullscreenEnabled?V.addEventListener("click",()=>document.fullscreenElement?document.exitFullscreen():n.requestFullscreen()):V.hidden=!0;function oe(D){D===Ie&&n.dataset.place===D||(Ie=D,n.dataset.place=D,n.querySelectorAll("[data-place]").forEach(G=>{const ne=G.dataset.place===D;G.setAttribute("aria-pressed",String(ne)),ne&&G.scrollIntoView({block:"nearest",inline:"center",behavior:t?"auto":"smooth"})}))}function re(){const{clientWidth:D,clientHeight:G}=n;!D||!G||(r.setPixelRatio(s),r.setSize(D,G,!1),o.aspect=D/G,o.fov=D<G?72:58,o.updateProjectionMatrix(),B==null||B.setPixelRatio(s),B==null||B.setSize(D,G),h.water.uniforms.uScale.value=G*s)}new ResizeObserver(re).observe(n),re();let he=0,me=0,j=0,te=0;function _e(D){if(te=0,document.hidden){he=0;return}const G=he?(D-he)/1e3:.016,ne=Math.min(G,.05);if(he=D,me+=ne,w<1){w=Math.min(1,w+ne/1.6);const $=w*w*(3-2*w);u.material.uniforms.uMix.value=$,Q(U(v,H[N],$)),w===1&&Y()}le==="orbit"?vt(ne):le==="fly"?je(ne):le==="walk"&&st(ne),o.rotation.set(ce,ye,0),u.position.copy(o.position);const ve=Ai(o.position.x,o.position.z);le==="walk"&&oe(ve??"yard"),ve&&m.position.set(o.position.x,ve==="gym"||ve==="hall"?5.6:2.9,o.position.z),m.intensity+=((ve&&o.position.y<6?ve==="gym"||ve==="hall"?34:9:0)-m.intensity)*(1-Math.exp(-ne*5)),h.water.uniforms.uTime.value=me,t||(h.wave(me),h.drive(ne)),E.night>.1&&g.color.setHSL(me*.06%1,.8,.6),Ra.value=t?0:me,q&&(q.enabled=fe&&!!ve),B&&(q.enabled||E.night>.3)?(X.enabled=E.night>.3,X.strength=.42*E.night,B.render(ne)):r.render(a,o),j=G>.034&&G<.4?j+G:Math.max(0,j-G*.7),j>2.2&&(j=0,q!=null&&q.enabled?fe=!1:s>.8?(s=Math.max(.75,s*.8),re()):B=null),I()}const I=()=>{te||(te=requestAnimationFrame(_e))};document.addEventListener("visibilitychange",()=>{document.hidden||(he=0,I())}),e.addEventListener("webglcontextlost",D=>{D.preventDefault(),n.dataset.state="failed"});const[ie,ee]=location.hash.slice(1).split("-"),Se=new Date().getHours();if(await P($i[ee]?ee:Se>=20||Se<6?"night":Se>=17?"dusk":"day",!0),vt(0),Zs[ie]){const{node:D,stop:G,look:ne}=Zs[ie];o.position.set(...G??Ji[D]),[ye,ce]=de(o.position,new z(...ne)),le="walk",oe(ie)}else oe("sky");o.rotation.set(ce,ye,0),await l,await r.compileAsync(a,o),r.info.autoReset=!0,n.dataset.state="ready",new URLSearchParams(location.search).has("stats")&&(n.view=(D,G,ne,ve,$,Te)=>{we=null,le="still",o.position.set(D,G,ne),[ye,ce]=de(o.position,new z(ve,$,Te))},n.stats=()=>({...r.info.render,ratio:s,mode:le,position:o.position.toArray().map(D=>+D.toFixed(2)),yaw:ye,slow:j})),I()}function $m(){return new ft(new hs(1300,32,20),new It({side:1,depthWrite:!1,fog:!1,uniforms:{uFrom:{value:null},uTo:{value:null},uMix:{value:1},uTurn:{value:new ue},uGain:{value:1},uHaze:{value:new Ye}},vertexShader:"varying vec3 vDir; void main(){ vDir=position; gl_Position=projectionMatrix*modelViewMatrix*vec4(position,1.); }",fragmentShader:`varying vec3 vDir; uniform sampler2D uFrom, uTo; uniform float uMix, uGain; uniform vec2 uTurn; uniform vec3 uHaze;
            vec3 look(sampler2D sky, vec3 d, float turn){ return texture2D(sky, vec2(atan(d.z,d.x)/6.2831853+.5+turn, 1.-(.5-asin(d.y)/3.14159265)/.53)).rgb; }
            void main(){ vec3 d=normalize(vDir); d.y=max(d.y,-.06); vec3 c=mix(look(uFrom,d,uTurn.x),look(uTo,d,uTurn.y),uMix)*uGain;
              gl_FragColor=vec4(mix(uHaze,c,smoothstep(-.015,.06,d.y)),1.);
              #include <tonemapping_fragment>
              #include <colorspace_fragment>
            }`}))}
