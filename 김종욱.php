<header>
    	<?php include "header.php";?>
    </header>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8"/>
<meta http-equiv="X-UA-Compatible" content="IE=edge"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>공연정보</title>
<style id="applicationStylesheet" type="text/css">
	.fixed-element {
		position: fixed;
		top: 0; /* 위쪽 여백 조절 */
		left: 0; /* 왼쪽 여백 조절 */
		padding: 10px; /* 내용과 테두리 사이 여백 조절 */
		z-index: 100; /* 다른 요소 위에 표시하려면 z-index 속성 사용 */
		width: 100%; /* 요소의 너비 조절 */
	}
   
	.mediaViewInfo {
		--web-view-name: 공연정보-김종욱 찾기;
		--web-view-id: n__;
		--web-scale-on-resize: true;
		--web-enable-deep-linking: true;
	}
	:root {
		--web-view-ids: n__;
	}
	* {
		margin: 0;
		padding: 0;
		box-sizing: border-box;
		border: none;
	}
	#n__ {
		position: absolute;
		width: 1920px;
		height: 12443px;
		background-color: rgba(255,255,255,1);
		overflow: hidden;
		--web-view-name: 공연정보-김종욱 찾기;
		--web-view-id: n__;
		--web-scale-on-resize: true;
		--web-enable-deep-linking: true;
	}
	#n_118 {
		fill: rgba(123,198,249,0.702);
	}
	.n_118 {
		position: absolute;
		overflow: visible;
		width: 1929px;
		height: 80px;
		left: -4px;
		top: 216px;
	}
	#n_1 {
		opacity: 0.2;
		fill: rgba(255,255,255,1);
		stroke: rgba(0,0,0,1);
		stroke-width: 3px;
		stroke-linejoin: miter;
		stroke-linecap: butt;
		stroke-miterlimit: 4;
		shape-rendering: auto;
	}
	.n_1 {
		position: absolute;
		overflow: visible;
		width: 821px;
		height: 73px;
		left: 553px;
		top: 85px;
	}
	#Text {
		left: 1528px;
		top: 12px;
		position: absolute;
		overflow: visible;
		width: 70px;
		white-space: nowrap;
		text-align: left;
		font-family: Pretendard;
		font-style: normal;
		font-weight: bold;
		font-size: 20px;
		color: rgba(0,0,0,1);
	}
	#Text_bn {
		left: 1656px;
		top: 12px;
		position: absolute;
		overflow: visible;
		width: 87px;
		white-space: nowrap;
		text-align: left;
		font-family: Pretendard;
		font-style: normal;
		font-weight: bold;
		font-size: 20px;
		color: rgba(0,0,0,1);
	}
	#QA {
		left: 1811px;
		top: 12px;
		position: absolute;
		overflow: visible;
		width: 43px;
		white-space: nowrap;
		text-align: left;
		font-family: Pretendard;
		font-style: normal;
		font-weight: bold;
		font-size: 20px;
		color: rgba(0,0,0,1);
	}
	#Text_bp {
		left: 111px;
		top: 238px;
		position: absolute;
		overflow: visible;
		width: 79px;
		white-space: nowrap;
		text-align: left;
		font-family: Pretendard;
		font-style: normal;
		font-weight: bold;
		font-size: 30px;
		color: rgba(0,0,0,1);
	}
	#Text_bq {
		left: 304px;
		top: 238px;
		position: absolute;
		overflow: visible;
		width: 79px;
		white-space: nowrap;
		text-align: left;
		font-family: Pretendard;
		font-style: normal;
		font-weight: bold;
		font-size: 30px;
		color: rgba(0,0,0,1);
	}
	#Text_br {
		left: 498px;
		top: 238px;
		position: absolute;
		overflow: visible;
		width: 53px;
		white-space: nowrap;
		text-align: left;
		font-family: Pretendard;
		font-style: normal;
		font-weight: bold;
		font-size: 30px;
		color: rgba(0,0,0,1);
	}
	#Text_bs {
		left: 657px;
		top: 238px;
		position: absolute;
		overflow: visible;
		width: 53px;
		white-space: nowrap;
		text-align: left;
		font-family: Pretendard;
		font-style: normal;
		font-weight: bold;
		font-size: 30px;
		color: rgba(0,0,0,1);
	}
	#Text_bt {
		left: 815px;
		top: 238px;
		position: absolute;
		overflow: visible;
		width: 53px;
		white-space: nowrap;
		text-align: left;
		font-family: Pretendard;
		font-style: normal;
		font-weight: bold;
		font-size: 30px;
		color: rgba(0,0,0,1);
	}
	#Text_bu {
		left: 974px;
		top: 238px;
		position: absolute;
		overflow: visible;
		width: 79px;
		white-space: nowrap;
		text-align: left;
		font-family: Pretendard;
		font-style: normal;
		font-weight: bold;
		font-size: 30px;
		color: rgba(0,0,0,1);
	}
	#Text_bv {
		left: 1352px;
		top: 238px;
		position: absolute;
		overflow: visible;
		width: 157px;
		white-space: nowrap;
		text-align: left;
		font-family: Pretendard;
		font-style: normal;
		font-weight: bold;
		font-size: 30px;
		color: rgba(255,255,255,1);
	}
	#Text_bw {
		left: 1650px;
		top: 238px;
		position: absolute;
		overflow: visible;
		width: 79px;
		white-space: nowrap;
		text-align: left;
		font-family: Pretendard;
		font-style: normal;
		font-weight: bold;
		font-size: 30px;
		color: rgba(255,255,255,1);
	}
	#Search {
		fill: rgba(83,86,88,1);
	}
	.Search {
		overflow: visible;
		position: absolute;
		width: 47.191px;
		height: 47.191px;
		left: 1299.716px;
		top: 97.904px;
		transform: matrix(1,0,0,1,0,0);
	}
	#Pure_Tiket {
		left: 106px;
		top: 64px;
		position: absolute;
		overflow: visible;
		width: 335px;
		white-space: nowrap;
		text-align: left;
		font-family: The Jamsil 5;
		font-style: normal;
		font-weight: bold;
		font-size: 70px;
		color: rgba(123,198,249,1);
	}
	#n____ {
		left: 292px;
		top: 396px;
		position: absolute;
		overflow: visible;
		width: 257px;
		white-space: nowrap;
		text-align: left;
		font-family: Pretendard;
		font-style: normal;
		font-weight: bold;
		font-size: 28px;
		color: rgba(0,0,0,1);
	}
	#n________________________20221 {
		left: 665px;
		top: 504px;
		position: absolute;
		overflow: visible;
		width: 482px;
		height: 564px;
		text-align: left;
		font-family: Pretendard;
		font-style: normal;
		font-weight: lighter;
		font-size: 23px;
		color: rgba(0,0,0,1);
	}
	#n_5 {
		position: absolute;
		width: 79px;
		height: 35px;
		left: 538px;
		top: 931px;
		overflow: visible;
	}
	#MY___302 {
		left: 323px;
		top: 936px;
		position: absolute;
		overflow: visible;
		width: 116px;
		white-space: nowrap;
		text-align: left;
		font-family: Pretendard;
		font-style: normal;
		font-weight: normal;
		font-size: 20px;
		color: rgba(0,0,0,1);
	}
	#n_211 {
		position: absolute;
		width: 23.212px;
		height: 21.076px;
		left: 290px;
		top: 937.462px;
		overflow: visible;
	}
	#n_127 {
		fill: rgba(0,152,255,1);
		stroke: rgba(0,152,255,1);
		stroke-width: 1px;
		stroke-linejoin: miter;
		stroke-linecap: butt;
		stroke-miterlimit: 4;
		shape-rendering: auto;
	}
	.n_127 {
		overflow: visible;
		position: absolute;
		width: 24.254px;
		height: 22.161px;
		left: 0px;
		top: 0px;
		transform: matrix(1,0,0,1,0,0);
	}
	#n_1_b {
		fill: transparent;
		stroke: rgba(0,0,0,1);
		stroke-width: 1px;
		stroke-linejoin: miter;
		stroke-linecap: butt;
		stroke-miterlimit: 4;
		shape-rendering: auto;
	}
	.n_1_b {
		overflow: visible;
		position: absolute;
		width: 895.01px;
		height: 9px;
		left: 292.5px;
		top: 1063.5px;
		transform: matrix(1,0,0,1,0,0);
	}
	#n_ {
		left: 290px;
		top: 1035.98px;
		position: absolute;
		overflow: visible;
		width: 86px;
		white-space: nowrap;
		text-align: left;
		font-family: Pretendard;
		font-style: normal;
		font-weight: bold;
		font-size: 23px;
		color: rgba(0,0,0,1);
	}
	#n_119 {
		fill: rgba(0,0,0,1);
		stroke: rgba(0,0,0,1);
		stroke-width: 1px;
		stroke-linejoin: miter;
		stroke-linecap: butt;
		stroke-miterlimit: 4;
		shape-rendering: auto;
	}
	.n_119 {
		position: absolute;
		overflow: visible;
		width: 85px;
		height: 8px;
		left: 290px;
		top: 1063.98px;
	}
	#n_219 {
		position: absolute;
		width: 396px;
		height: 650px;
		left: 1260px;
		top: 403px;
		overflow: visible;
	}
	#n_217 {
		position: absolute;
		width: 396px;
		height: 555px;
		left: 0px;
		top: 0px;
		overflow: visible;
	}
	#n_123 {
		fill: rgba(255,255,255,1);
		stroke: rgba(112,112,112,1);
		stroke-width: 1px;
		stroke-linejoin: miter;
		stroke-linecap: butt;
		stroke-miterlimit: 4;
		shape-rendering: auto;
	}
	.n_123 {
		position: absolute;
		overflow: visible;
		width: 368px;
		height: 555px;
		left: 0px;
		top: 0px;
	}
	#n_214 {
		position: absolute;
		width: 304px;
		height: 30px;
		left: 32px;
		top: 94px;
		overflow: visible;
	}
	#n_125 {
		fill: rgba(242,242,242,0.812);
	}
	.n_125 {
		position: absolute;
		overflow: visible;
		width: 304px;
		height: 30px;
		left: 0px;
		top: 0px;
	}
	#n_216 {
		position: absolute;
		width: 285px;
		height: 25px;
		left: 10px;
		top: 5px;
		overflow: visible;
	}
	#Text_cf {
		left: 0px;
		top: 0px;
		position: absolute;
		overflow: visible;
		width: 286px;
		height: 25px;
		text-align: center;
		font-family: Pretendard;
		font-style: normal;
		font-weight: normal;
		font-size: 15px;
		color: rgba(0,0,0,1);
		letter-spacing: 3px;
	}
	#n_213 {
		position: absolute;
		width: 156px;
		height: 24px;
		left: 105px;
		top: 62px;
		overflow: visible;
	}
	#Text_ch {
		left: 41px;
		top: 1px;
		position: absolute;
		overflow: hidden;
		width: 75px;
		height: 22px;
		text-align: left;
		font-family: Pretendard;
		font-style: normal;
		font-weight: normal;
		font-size: 20px;
		color: rgba(0,0,0,1);
	}
	#Text_ci {
		left: 0px;
		top: 0px;
		position: absolute;
		overflow: visible;
		width: 14px;
		white-space: nowrap;
		text-align: left;
		font-family: Pretendard;
		font-style: normal;
		font-weight: bold;
		font-size: 20px;
		color: rgba(143,146,151,1);
	}
	#Text_cj {
		left: 143px;
		top: 0px;
		position: absolute;
		overflow: visible;
		width: 14px;
		white-space: nowrap;
		text-align: left;
		font-family: Pretendard;
		font-style: normal;
		font-weight: bold;
		font-size: 20px;
		color: rgba(143,146,151,1);
	}
	#n_2 {
		fill: transparent;
		stroke: rgba(112,112,112,1);
		stroke-width: 1px;
		stroke-linejoin: miter;
		stroke-linecap: butt;
		stroke-miterlimit: 4;
		shape-rendering: auto;
	}
	.n_2 {
		overflow: visible;
		position: absolute;
		width: 368px;
		height: 1px;
		left: 0px;
		top: 367px;
		transform: matrix(1,0,0,1,0,0);
	}
	#Text_cl {
		left: 32px;
		top: 18px;
		position: absolute;
		overflow: visible;
		width: 55px;
		white-space: nowrap;
		text-align: center;
		font-family: Pretendard;
		font-style: normal;
		font-weight: normal;
		font-size: 21px;
		color: rgba(0,0,0,1);
	}
	#n_215 {
		position: absolute;
		width: 138px;
		height: 149px;
		left: 17px;
		top: 381px;
		overflow: visible;
	}
	#Text_cn {
		left: 0px;
		top: 0px;
		position: absolute;
		overflow: visible;
		width: 37px;
		white-space: nowrap;
		text-align: left;
		font-family: Pretendard;
		font-style: normal;
		font-weight: normal;
		font-size: 21px;
		color: rgba(0,0,0,1);
	}
	#n___1300 {
		left: 42px;
		top: 28px;
		position: absolute;
		overflow: visible;
		width: 93px;
		white-space: nowrap;
		text-align: left;
		font-family: Pretendard;
		font-style: normal;
		font-weight: normal;
		font-size: 21px;
		color: rgba(0,102,255,1);
	}
	#n___1510 {
		left: 42px;
		top: 60px;
		position: absolute;
		overflow: visible;
		width: 92px;
		white-space: nowrap;
		text-align: left;
		font-family: Pretendard;
		font-style: normal;
		font-weight: normal;
		font-size: 21px;
		color: rgba(0,102,255,1);
	}
	#n___1730 {
		left: 42px;
		top: 92px;
		position: absolute;
		overflow: visible;
		width: 95px;
		white-space: nowrap;
		text-align: left;
		font-family: Pretendard;
		font-style: normal;
		font-weight: normal;
		font-size: 21px;
		color: rgba(0,102,255,1);
	}
	#n___1940 {
		left: 42px;
		top: 124px;
		position: absolute;
		overflow: visible;
		width: 97px;
		white-space: nowrap;
		text-align: left;
		font-family: Pretendard;
		font-style: normal;
		font-weight: normal;
		font-size: 21px;
		color: rgba(0,102,255,1);
	}
	#n_128 {
		fill: rgba(255,255,255,1);
	}
	.n_128 {
		position: absolute;
		overflow: visible;
		width: 51px;
		height: 41px;
		left: 115px;
		top: 143px;
	}
	#n__ct {
		left: 386px;
		top: 201px;
		position: absolute;
		overflow: visible;
		width: 11px;
		white-space: nowrap;
		text-align: left;
		font-family: Pretendard;
		font-style: normal;
		font-weight: bold;
		font-size: 16px;
		color: rgba(255,255,255,1);
	}
	#n_218 {
		position: absolute;
		width: 368px;
		height: 69px;
		left: 0px;
		top: 581px;
		overflow: visible;
	}
	#n_129 {
		fill: rgba(123,198,249,1);
	}
	.n_129 {
		position: absolute;
		overflow: visible;
		width: 368px;
		height: 69px;
		left: 0px;
		top: 0px;
	}
	#Text_cw {
		left: 137px;
		top: 20px;
		position: absolute;
		overflow: visible;
		width: 96px;
		white-space: nowrap;
		text-align: left;
		font-family: Pretendard;
		font-style: normal;
		font-weight: bold;
		font-size: 25px;
		color: rgba(255,255,255,1);
		letter-spacing: 1.09px;
	}
	#Text_cx {
		left: 292px;
		top: 355px;
		position: absolute;
		overflow: visible;
		width: 48px;
		white-space: nowrap;
		text-align: left;
		font-family: Pretendard;
		font-style: normal;
		font-weight: lighter;
		font-size: 18px;
		color: rgba(0,0,0,1);
	}
	#n__cy {
		position: absolute;
		width: 325px;
		height: 436px;
		left: 292px;
		top: 495px;
		overflow: visible;
	}
	#n__cz {
		position: absolute;
		width: 750px;
		height: 328px;
		left: 286px;
		top: 1893px;
		overflow: visible;
	}
	#n_023051512132456 {
		position: absolute;
		width: 750px;
		height: 653px;
		left: 286px;
		top: 2235px;
		overflow: visible;
	}
	#Text_c {
		left: 286px;
		top: 2923.98px;
		position: absolute;
		overflow: visible;
		width: 105px;
		white-space: nowrap;
		text-align: left;
		font-family: Pretendard;
		font-style: normal;
		font-weight: bold;
		font-size: 30px;
		color: rgba(0,0,0,1);
	}
	#n_023091202381458 {
		position: absolute;
		width: 750px;
		height: 365px;
		left: 286px;
		top: 2996px;
		overflow: visible;
	}
	#n_023051512133309 {
		position: absolute;
		width: 750px;
		height: 1035px;
		left: 286px;
		top: 3375px;
		overflow: visible;
	}
	#n_2015381-14 {
		position: absolute;
		width: 750px;
		height: 7909px;
		left: 286px;
		top: 4518px;
		overflow: visible;
	}
	#n___ {
		left: 286px;
		top: 4445.98px;
		position: absolute;
		overflow: visible;
		width: 266px;
		white-space: nowrap;
		text-align: left;
		font-family: Pretendard;
		font-style: normal;
		font-weight: bold;
		font-size: 30px;
		color: rgba(0,0,0,1);
	}
	#n_262 {
		position: absolute;
		width: 18.125px;
		height: 15.941px;
		left: 292px;
		top: 450px;
		overflow: visible;
	}
	#n_142 {
		fill: rgba(255,217,64,1);
		stroke: rgba(255,217,64,1);
		stroke-width: 1px;
		stroke-linejoin: miter;
		stroke-linecap: butt;
		stroke-miterlimit: 4;
		shape-rendering: auto;
	}
	.n_142 {
		overflow: visible;
		position: absolute;
		width: 19.154px;
		height: 16.94px;
		left: 0px;
		top: 0px;
		transform: matrix(1,0,0,1,0,0);
	}
	#n_263 {
		position: absolute;
		width: 18.125px;
		height: 15.941px;
		left: 315.5px;
		top: 450px;
		overflow: visible;
	}
	#n_142_c {
		fill: rgba(255,217,64,1);
		stroke: rgba(255,217,64,1);
		stroke-width: 1px;
		stroke-linejoin: miter;
		stroke-linecap: butt;
		stroke-miterlimit: 4;
		shape-rendering: auto;
	}
	.n_142_c {
		overflow: visible;
		position: absolute;
		width: 19.154px;
		height: 16.94px;
		left: 0px;
		top: 0px;
		transform: matrix(1,0,0,1,0,0);
	}
	#n_264 {
		position: absolute;
		width: 18.125px;
		height: 15.941px;
		left: 339px;
		top: 450px;
		overflow: visible;
	}
	#n_142_db {
		fill: rgba(255,217,64,1);
		stroke: rgba(255,217,64,1);
		stroke-width: 1px;
		stroke-linejoin: miter;
		stroke-linecap: butt;
		stroke-miterlimit: 4;
		shape-rendering: auto;
	}
	.n_142_db {
		overflow: visible;
		position: absolute;
		width: 19.154px;
		height: 16.94px;
		left: 0px;
		top: 0px;
		transform: matrix(1,0,0,1,0,0);
	}
	#n_265 {
		position: absolute;
		width: 18.125px;
		height: 15.941px;
		left: 362.5px;
		top: 450px;
		overflow: visible;
	}
	#n_142_dd {
		fill: rgba(255,217,64,1);
		stroke: rgba(255,217,64,1);
		stroke-width: 1px;
		stroke-linejoin: miter;
		stroke-linecap: butt;
		stroke-miterlimit: 4;
		shape-rendering: auto;
	}
	.n_142_dd {
		overflow: visible;
		position: absolute;
		width: 19.154px;
		height: 16.94px;
		left: 0px;
		top: 0px;
		transform: matrix(1,0,0,1,0,0);
	}
	#n_266 {
		position: absolute;
		width: 18.125px;
		height: 15.941px;
		left: 386px;
		top: 450px;
		overflow: visible;
	}
	#n_142_df {
		fill: rgba(255,217,64,1);
		stroke: rgba(255,217,64,1);
		stroke-width: 1px;
		stroke-linejoin: miter;
		stroke-linecap: butt;
		stroke-miterlimit: 4;
		shape-rendering: auto;
	}
	.n_142_df {
		overflow: visible;
		position: absolute;
		width: 19.154px;
		height: 16.94px;
		left: 0px;
		top: 0px;
		transform: matrix(1,0,0,1,0,0);
	}
	#n_7 {
		left: 414px;
		top: 450px;
		position: absolute;
		overflow: visible;
		width: 23px;
		white-space: nowrap;
		text-align: left;
		font-family: Pretendard;
		font-style: normal;
		font-weight: lighter;
		font-size: 16px;
		color: rgba(0,0,0,1);
	}

	.n_18 {
		position: absolute;
		overflow: visible;
		width: 38px;
		height: 37px;
		left: 1555px;
		top: 697px;
	}
	#n__dk {
		left: 600px;
		top: 857px;
		position: absolute;
		overflow: visible;
		width: 11px;
		white-space: nowrap;
		text-align: left;
		font-family: Pretendard;
		font-style: normal;
		font-weight: bold;
		font-size: 16px;
		color: rgba(255,255,255,1);
	}
	#n__dk {
		left: 600px;
		top: 857px;
		position: absolute;
		overflow: visible;
		width: 11px;
		white-space: nowrap;
		text-align: left;
		font-family: Pretendard;
		font-style: normal;
		font-weight: bold;
		font-size: 16px;
		color: rgba(255,255,255,1);
	}
	#n_0 {
		left: 1564px;
		top: 706px;
		position: absolute;
		overflow: visible;
		width: 21px;
		white-space: nowrap;
		text-align: left;
		font-family: Pretendard;
		font-style: normal;
		font-weight: bold;
		font-size: 16px;
		color: rgba(255,255,255,1);
	}
	#n__1__ {
		left: 286px;
		top: 1198px;
		position: absolute;
		overflow: visible;
		width: 303px;
		white-space: nowrap;
		text-align: left;
		font-family: Pretendard;
		font-style: normal;
		font-weight: normal;
		font-size: 25px;
		color: rgba(0,0,0,1);
	}
	#n__dn {
		left: 286px;
		top: 1137px;
		position: absolute;
		overflow: visible;
		width: 163px;
		white-space: nowrap;
		text-align: left;
		font-family: Pretendard;
		font-style: normal;
		font-weight: bold;
		font-size: 30px;
		color: rgba(0,0,0,1);
	}
	#n__2_5_8 {
		left: 286px;
		top: 1257px;
		position: absolute;
		overflow: visible;
		width: 198px;
		white-space: nowrap;
		text-align: left;
		font-family: Pretendard;
		font-style: normal;
		font-weight: normal;
		font-size: 25px;
		color: rgba(0,0,0,1);
	}
	#n__1_3_10_5_30_7_40 {
		left: 286px;
		top: 1287px;
		position: absolute;
		overflow: visible;
		width: 413px;
		white-space: nowrap;
		text-align: left;
		font-family: Pretendard;
		font-style: normal;
		font-weight: normal;
		font-size: 25px;
		color: rgba(0,0,0,1);
	}
	#n_0_11__2 {
		left: 287px;
		top: 1406px;
		position: absolute;
		overflow: visible;
		width: 165px;
		white-space: nowrap;
		text-align: left;
		font-family: Pretendard;
		font-style: normal;
		font-weight: normal;
		font-size: 25px;
		color: rgba(0,0,0,1);
	}
	#n_0_24__2_4_10_8 {
		left: 287px;
		top: 1466px;
		position: absolute;
		overflow: visible;
		width: 327px;
		white-space: nowrap;
		text-align: left;
		font-family: Pretendard;
		font-style: normal;
		font-weight: normal;
		font-size: 25px;
		color: rgba(0,0,0,1);
	}
	#n_0_17__2 {
		left: 287px;
		top: 1436px;
		position: absolute;
		overflow: visible;
		width: 168px;
		white-space: nowrap;
		text-align: left;
		font-family: Pretendard;
		font-style: normal;
		font-weight: normal;
		font-size: 25px;
		color: rgba(0,0,0,1);
	}
	#n_0_27__5_8 {
		left: 287px;
		top: 1496px;
		position: absolute;
		overflow: visible;
		width: 221px;
		white-space: nowrap;
		text-align: left;
		font-family: Pretendard;
		font-style: normal;
		font-weight: normal;
		font-size: 25px;
		color: rgba(0,0,0,1);
	}
	#n__28_29_30__1_3_10_5_30_7_40 {
		left: 287px;
		top: 1346px;
		position: absolute;
		overflow: visible;
		width: 605px;
		white-space: nowrap;
		text-align: left;
		font-family: Pretendard;
		font-style: normal;
		font-weight: normal;
		font-size: 25px;
		color: rgba(0,0,0,1);
	}
	#n_0_1_2_3__1_3_10_5_30_7_40 {
		left: 287px;
		top: 1376px;
		position: absolute;
		overflow: visible;
		width: 567px;
		white-space: nowrap;
		text-align: left;
		font-family: Pretendard;
		font-style: normal;
		font-weight: normal;
		font-size: 25px;
		color: rgba(0,0,0,1);
	}
	#Text_dw {
		left: 286px;
		top: 1581px;
		position: absolute;
		overflow: visible;
		width: 105px;
		white-space: nowrap;
		text-align: left;
		font-family: Pretendard;
		font-style: normal;
		font-weight: bold;
		font-size: 30px;
		color: rgba(0,0,0,1);
	}
	#n_1544-1555__ {
		left: 287px;
		top: 1741px;
		position: absolute;
		overflow: visible;
		width: 534px;
		white-space: nowrap;
		text-align: left;
		font-family: Pretendard;
		font-style: normal;
		font-weight: normal;
		font-size: 25px;
		color: rgba(0,0,0,1);
	}
	#n____dy {
		left: 287px;
		top: 1801px;
		position: absolute;
		overflow: visible;
		width: 307px;
		white-space: nowrap;
		text-align: left;
		font-family: Pretendard;
		font-style: normal;
		font-weight: normal;
		font-size: 25px;
		color: rgba(0,0,0,1);
	}
	#n___dz {
		left: 287px;
		top: 1681px;
		position: absolute;
		overflow: visible;
		width: 236px;
		white-space: nowrap;
		text-align: left;
		font-family: Pretendard;
		font-style: normal;
		font-weight: normal;
		font-size: 25px;
		color: rgba(0,0,0,1);
	}
	#n_____________ {
		left: 287px;
		top: 1651px;
		position: absolute;
		overflow: visible;
		width: 742px;
		white-space: nowrap;
		text-align: left;
		font-family: Pretendard;
		font-style: normal;
		font-weight: normal;
		font-size: 25px;
		color: rgba(0,0,0,1);
	}
	#n___________ {
		left: 287px;
		top: 1711px;
		position: absolute;
		overflow: visible;
		width: 690px;
		white-space: nowrap;
		text-align: left;
		font-family: Pretendard;
		font-style: normal;
		font-weight: normal;
		font-size: 25px;
		color: rgba(0,0,0,1);
	}
	#n______________d {
		left: 287px;
		top: 1771px;
		position: absolute;
		overflow: visible;
		width: 720px;
		white-space: nowrap;
		text-align: left;
		font-family: Pretendard;
		font-style: normal;
		font-weight: normal;
		font-size: 25px;
		color: rgba(0,0,0,1);
	}
	#n______________ {
		left: 287px;
		top: 1831px;
		position: absolute;
		overflow: visible;
		width: 856px;
		white-space: nowrap;
		text-align: left;
		font-family: Pretendard;
		font-style: normal;
		font-weight: normal;
		font-size: 25px;
		color: rgba(0,0,0,1);
	}
	   #QA {
      left: 1811px;
      top: 37px;
      position: absolute;
      overflow: visible;
      width: 43px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: bold;
      font-size: 20px;
      color: rgba(0,0,0,1);
   }
   #Text {
      left: 1425px;
      top: 37px;
      position: absolute;
      overflow: visible;
      width: 53px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: bold;
      font-size: 20px;
      color: rgba(0,0,0,1);
   }
   #Text_bn {
      left: 1528px;
      top: 37px;
      position: absolute;
      overflow: visible;
      width: 70px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: bold;
      font-size: 20px;
      color: rgba(0,0,0,1);
   }
   #Text_bo {
      left: 1656px;
      top: 37px;
      position: absolute;
      overflow: visible;
      width: 87px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: bold;
      font-size: 20px;
      color: rgba(0,0,0,1);
   }
</style>
</head>
<body>
<div id="n__">
	<svg class="n_118">
		<rect id="n_118" rx="0" ry="0" x="0" y="0" width="1929" height="80">
		</rect>
	</svg>
	<svg class="n_1">
		<rect id="n_1" rx="36.5" ry="36.5" x="0" y="0" width="821" height="73">
		</rect>
	</svg>
	<div id="Text_bp">
		<span>콘서트</span>
	</div>
	<div id="Text_bq">
		<span>뮤지컬</span>
	</div>
	<div id="Text_br">
		<span>연극</span>
	</div>
	<div id="Text_bs">
		<span>전시</span>
	</div>
	<div id="Text_bt">
		<span>행사</span>
	</div>
	<div id="Text_bu">
		<span>스포츠</span>
	</div>
	<div id="Text_bv">
		<span>티켓오픈소식</span>
	</div>
	<div id="Text_bw">
		<span>이벤트</span>
	</div>
	<svg class="Search" viewBox="4 4 47.192 47.191">
		<path id="Search" d="M 50.52634811401367 47.31424331665039 L 40.41247177124023 37.20036697387695 C 43.21007537841797 33.70323181152344 44.88226318359375 29.26750373840332 44.88226318359375 24.44112777709961 C 44.88226318359375 13.15194702148438 35.73088836669922 3.999999523162842 24.44113540649414 3.999999523162842 C 13.15194797515869 3.999999523162842 4 13.15194702148438 4 24.44112777709961 C 4 35.73030853271484 13.15194797515869 44.88225555419922 24.44113540649414 44.88225555419922 C 29.26750755310059 44.88225555419922 33.70323944091797 43.2094841003418 37.20037460327148 40.41189193725586 L 47.31425094604492 50.52577590942383 C 47.75770568847656 50.96923446655273 48.33914184570312 51.19124603271484 48.92001342773438 51.19124603271484 C 49.5014533996582 51.19124603271484 50.08289337158203 50.96923446655273 50.52634811401367 50.52577590942383 C 51.41326522827148 49.6394157409668 51.41326522827148 48.20059967041016 50.52634811401367 47.31424331665039 Z M 24.44113540649414 40.33978271484375 C 15.66053295135498 40.33978271484375 8.542474746704102 33.22172927856445 8.542474746704102 24.44112777709961 C 8.542474746704102 15.6605281829834 15.66053295135498 8.542474746704102 24.44113540649414 8.542474746704102 C 33.22229766845703 8.542474746704102 40.33978652954102 15.6605281829834 40.33978652954102 24.44112777709961 C 40.33978652954102 33.22172927856445 33.22229766845703 40.33978271484375 24.44113540649414 40.33978271484375 Z">
		</path>
	</svg>
	<div id="Pure_Tiket" onclick="location.href='main2.php'" style="cursor: pointer">
		<span>Pure Ticket</span>
	</div>
	<div id="n____">
		<span>뮤지컬   <김종욱 찾기></span>
	</div>
	<div id="n________________________20221">
		<span>장소             브릭스씨어터  ▶<br/><br/><br/>공연기간      2022.11.18 ~ 오픈런<br/><br/><br/>공연시간      100분<br/><br/><br/>관람연령      만 7세이상<br/><br/><br/>가격            </span><span style="font-style:normal;font-weight:normal;">전체가격보기  </span><span>▶<br/><br/>                  전석  </span><span style="font-style:normal;font-weight:bold;">50,000원 </span><br/><span style="font-style:normal;font-weight:normal;"> <br/>                   </span><span></span><span style="font-size:25px;"></span><br/>
	</div>
	<img id="n_5" src="./img/n_5.png">
		
	<div id="MY___302">
		<span>MY 티켓  </span><span style="font-style:normal;font-weight:lighter;">302</span>
	</div>
	<div id="n_211">
		<svg class="n_127" viewBox="600.027 199.704 23.212 21.076">
			<path id="n_127" d="M 611.6649169921875 220.7805480957031 L 611.633056640625 220.7791595458984 C 611.5259399414062 220.7861175537109 611.4189453125 220.7541351318359 611.3370361328125 220.6804809570312 L 602.5848999023438 212.9901580810547 C 600.6102905273438 211.2558898925781 599.6945190429688 208.5975036621094 600.1364135742188 205.8807220458984 C 600.558837890625 203.2862548828125 602.1638793945312 201.1670532226562 604.4303588867188 200.2137451171875 C 606.9164428710938 199.1673126220703 609.697265625 199.7634887695312 611.633056640625 201.7242889404297 C 613.5687255859375 199.7634887695312 616.3494262695312 199.1673126220703 618.8369140625 200.2137451171875 L 618.8369140625 200.2137451171875 C 621.10205078125 201.1670532226562 622.7070922851562 203.2862548828125 623.1295166015625 205.8807220458984 C 623.5714111328125 208.5975036621094 622.6571044921875 211.2558898925781 620.6823120117188 212.9901580810547 L 611.930419921875 220.6804809570312 C 611.8552856445312 220.7458038330078 611.7607421875 220.7805480957031 611.6649169921875 220.7805480957031 Z M 606.958251953125 200.4972229003906 C 606.2202758789062 200.4972229003906 605.4712524414062 200.6472930908203 604.74169921875 200.9544372558594 C 602.7322998046875 201.8007202148438 601.3078002929688 203.6892547607422 600.9298706054688 206.0099639892578 C 600.532470703125 208.4515686035156 601.3495483398438 210.8362121582031 603.1144409179688 212.3870391845703 L 611.5218505859375 219.7744445800781 C 611.5926513671875 219.7536010742188 611.6732788085938 219.7536010742188 611.7440795898438 219.7744445800781 L 620.1514892578125 212.3870391845703 C 621.9163818359375 210.8362121582031 622.7334594726562 208.4515686035156 622.3360595703125 206.0099639892578 C 621.9594116210938 203.6892547607422 620.53369140625 201.8007202148438 618.5242919921875 200.9544372558594 L 618.5242919921875 200.9544372558594 C 616.1951904296875 199.9747314453125 613.670166015625 200.5958557128906 611.9358520507812 202.5789184570312 C 611.7830200195312 202.7526092529297 611.4827880859375 202.7526092529297 611.3299560546875 202.5789184570312 C 610.13916015625 201.2170715332031 608.5758056640625 200.4972229003906 606.958251953125 200.4972229003906 Z">
			</path>
		</svg>
	</div>
	<svg class="n_1_b" viewBox="0 0 895 8">
		<path id="n_1_b" d="M 0 8 L 895 0">
		</path>
	</svg>
	<div id="n_">
		<span>공연 정보</span>
	</div>
	<svg class="n_119">
		<rect id="n_119" rx="0" ry="0" x="0" y="0" width="85" height="8">
		</rect>
	</svg>
	<!--스크롤 시 위치 고정 -->
	<div class="fixed-element">
	<div id="n_219">
		<div id="n_217">
			<svg class="n_123">
				<rect id="n_123" rx="30" ry="30" x="0" y="0" width="368" height="555">
				</rect>
			</svg>
			<div id="n_214">
				<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://npmcdn.com/flatpickr/dist/l10n/ko.js"></script>
    <style>
        /* 인풋 필드 숨김 */
        #datePicker {
            display: none;
        }
   
        }
    </style>
</head>
<script>
    function openPopup() {
            // 팝업 창의 URL 설정
            var popupURL = "http://localhost/captcha.php"; // 원하는 URL로 변경

            // 팝업 창의 너비와 높이 설정
            var popupWidth = 500;
            var popupHeight = 400;

            // 팝업 창을 가운데 위치시키기 위한 화면 중앙 좌표 계산
            var left = (window.innerWidth - popupWidth) / 4;
            var top = (window.innerHeight - popupHeight) / 4;

            // 팝업 창 열기
            window.open(popupURL, "Popup", "width=" + popupWidth + ", height=" + popupHeight + ", left=" + left + ", top=" + top);
    }
</script>
<body>



        <!-- 달력을 포함한 컨테이너 -->
        <div style="position: absolute; top: -40px; left: 0px;">
            <input type="text" id="datePicker" data-default-date="today">
        </div>
    </svg>

    <script>
        // DatePicker 라이브러리 초기화
        flatpickr("#datePicker", {
            enableTime: false, // 시간 선택 비활성화
            dateFormat: "Y-m-d", // 날짜 형식 지정
            inline: true, // 달력을 인라인 모드로 표시
            locale: "ko",
            minDate: "2022-11-18", // 선택 가능한 최소 날짜
            maxDate: "", // 선택 가능한 최대 날짜
        });
    </script>
			</div>
			<svg class="n_2" viewBox="0 0 368 1">
				<path id="n_2" d="M 0 0 L 368 0">
				</path>
			</svg>
			<div id="Text_cl">
				<span>관람일</span>
			</div>
			<!-- 이부분 회차 줄이기로 해서 수정해야 함. (수정은 아직 안함) -->
			<div id="n_215">
				<div id="Text_cn">
					<span>회차</span>
				</div>
				<div id="n___1300">
					<span>1회  13:00</span>
				</div>
				<div id="n___1510">
					<span>2회  15:10</span>
				</div>
				<div id="n___1730">
					<span>3회  17:30</span>
				</div>
				<div id="n___1940">
					<span>4회  19:40</span>
				</div>
			</div>
			<!-- 몇몇 이상한게 있어서 지움 -->
		</div>
		<div id="n_218" class="popup-button" onclick="openPopup()" style="cursor: pointer">
			<svg class="n_129">
				<rect id="n_129" rx="30" ry="30" x="0" y="0" width="368" height="69">
				</rect>
			</svg>
			<div id="Text_cw">
				<span>예매하기</span>
			</div>
		</div>
	</div>
	</div> <!--스크롤 시 위치 고정-->
	<div id="Text_cx">
		<span>뮤지컬</span>
	</div>
		<!-- 이미지 파일 이름 변경됨 -->
	<img id="n__cy" src="./img/김종욱포스터.png" >
		
	<img id="n__cz" src="./img/n__cz.png" >
		
	<img id="n_023051512132456" src="./img/n_023051512132456.png" >
		
	<div id="Text_c">
		<span>할인정보</span>
	</div>
	<img id="n_023091202381458" src="./img/n_023091202381458.png" >
		
	<img id="n_023051512133309" src="./img/n_023051512133309.png" >
		
	<img id="n_2015381-14" src="./img/n_2015381-14.png" >
		
	<div id="n___">
		<span>공연상세 / 캐스팅 일정</span>
	</div>
	<div id="n_262">
		<svg class="n_142" viewBox="2915.714 266.82 18.125 15.941">
			<path id="n_142" d="M 2933.808349609375 272.8740844726562 C 2933.737060546875 272.6940307617188 2933.556640625 272.5761413574219 2933.34814453125 272.5733337402344 L 2927.554931640625 272.5044555664062 L 2925.2490234375 267.1103820800781 C 2925.173095703125 266.931396484375 2924.995849609375 266.8200073242188 2924.786865234375 266.8200073242188 C 2924.57763671875 266.8200073242188 2924.400390625 266.931396484375 2924.32470703125 267.1102294921875 L 2922.02197265625 272.5044555664062 L 2916.20458984375 272.5733337402344 C 2915.996337890625 272.5761413574219 2915.815673828125 272.6940307617188 2915.744384765625 272.8740844726562 C 2915.67333984375 273.0531005859375 2915.72900390625 273.2491455078125 2915.885498046875 273.37353515625 L 2920.29833984375 276.8973693847656 L 2918.958251953125 282.1994018554688 C 2918.924072265625 282.3362426757812 2918.95849609375 282.4769592285156 2919.052490234375 282.5855102539062 C 2919.1474609375 282.6951599121094 2919.293701171875 282.7606811523438 2919.443359375 282.7606811523438 C 2919.5322265625 282.7606811523438 2919.620849609375 282.7373046875 2919.69921875 282.6935729980469 L 2924.78662109375 279.8746948242188 L 2929.855224609375 282.6921691894531 C 2929.93408203125 282.736083984375 2930.02294921875 282.75927734375 2930.112060546875 282.75927734375 C 2930.261474609375 282.75927734375 2930.40771484375 282.6939086914062 2930.50244140625 282.58447265625 C 2930.59619140625 282.4764404296875 2930.63037109375 282.3360595703125 2930.59619140625 282.1990356445312 L 2929.258056640625 276.8973693847656 L 2933.667236328125 273.3737182617188 C 2933.823974609375 273.2491455078125 2933.87939453125 273.0531005859375 2933.808349609375 272.8740844726562 Z M 2924.787353515625 279.0053100585938 L 2919.914794921875 281.7050476074219 L 2921.19775390625 276.629638671875 L 2917.0380859375 273.3079833984375 L 2922.577392578125 273.2426452636719 L 2924.787109375 268.0657043457031 L 2927 273.2423095703125 L 2932.51513671875 273.3079833984375 L 2928.35888671875 276.6298217773438 L 2929.63916015625 281.7020568847656 L 2924.787353515625 279.0053100585938 Z">
			</path>
		</svg>
	</div>
	<div id="n_263">
		<svg class="n_142_c" viewBox="2915.714 266.82 18.125 15.941">
			<path id="n_142_c" d="M 2933.808349609375 272.8740844726562 C 2933.737060546875 272.6940307617188 2933.556640625 272.5761413574219 2933.34814453125 272.5733337402344 L 2927.554931640625 272.5044555664062 L 2925.2490234375 267.1103820800781 C 2925.173095703125 266.931396484375 2924.995849609375 266.8200073242188 2924.786865234375 266.8200073242188 C 2924.57763671875 266.8200073242188 2924.400390625 266.931396484375 2924.32470703125 267.1102294921875 L 2922.02197265625 272.5044555664062 L 2916.20458984375 272.5733337402344 C 2915.996337890625 272.5761413574219 2915.815673828125 272.6940307617188 2915.744384765625 272.8740844726562 C 2915.67333984375 273.0531005859375 2915.72900390625 273.2491455078125 2915.885498046875 273.37353515625 L 2920.29833984375 276.8973693847656 L 2918.958251953125 282.1994018554688 C 2918.924072265625 282.3362426757812 2918.95849609375 282.4769592285156 2919.052490234375 282.5855102539062 C 2919.1474609375 282.6951599121094 2919.293701171875 282.7606811523438 2919.443359375 282.7606811523438 C 2919.5322265625 282.7606811523438 2919.620849609375 282.7373046875 2919.69921875 282.6935729980469 L 2924.78662109375 279.8746948242188 L 2929.855224609375 282.6921691894531 C 2929.93408203125 282.736083984375 2930.02294921875 282.75927734375 2930.112060546875 282.75927734375 C 2930.261474609375 282.75927734375 2930.40771484375 282.6939086914062 2930.50244140625 282.58447265625 C 2930.59619140625 282.4764404296875 2930.63037109375 282.3360595703125 2930.59619140625 282.1990356445312 L 2929.258056640625 276.8973693847656 L 2933.667236328125 273.3737182617188 C 2933.823974609375 273.2491455078125 2933.87939453125 273.0531005859375 2933.808349609375 272.8740844726562 Z M 2924.787353515625 279.0053100585938 L 2919.914794921875 281.7050476074219 L 2921.19775390625 276.629638671875 L 2917.0380859375 273.3079833984375 L 2922.577392578125 273.2426452636719 L 2924.787109375 268.0657043457031 L 2927 273.2423095703125 L 2932.51513671875 273.3079833984375 L 2928.35888671875 276.6298217773438 L 2929.63916015625 281.7020568847656 L 2924.787353515625 279.0053100585938 Z">
			</path>
		</svg>
	</div>
	<div id="n_264">
		<svg class="n_142_db" viewBox="2915.714 266.82 18.125 15.941">
			<path id="n_142_db" d="M 2933.808349609375 272.8740844726562 C 2933.737060546875 272.6940307617188 2933.556640625 272.5761413574219 2933.34814453125 272.5733337402344 L 2927.554931640625 272.5044555664062 L 2925.2490234375 267.1103820800781 C 2925.173095703125 266.931396484375 2924.995849609375 266.8200073242188 2924.786865234375 266.8200073242188 C 2924.57763671875 266.8200073242188 2924.400390625 266.931396484375 2924.32470703125 267.1102294921875 L 2922.02197265625 272.5044555664062 L 2916.20458984375 272.5733337402344 C 2915.996337890625 272.5761413574219 2915.815673828125 272.6940307617188 2915.744384765625 272.8740844726562 C 2915.67333984375 273.0531005859375 2915.72900390625 273.2491455078125 2915.885498046875 273.37353515625 L 2920.29833984375 276.8973693847656 L 2918.958251953125 282.1994018554688 C 2918.924072265625 282.3362426757812 2918.95849609375 282.4769592285156 2919.052490234375 282.5855102539062 C 2919.1474609375 282.6951599121094 2919.293701171875 282.7606811523438 2919.443359375 282.7606811523438 C 2919.5322265625 282.7606811523438 2919.620849609375 282.7373046875 2919.69921875 282.6935729980469 L 2924.78662109375 279.8746948242188 L 2929.855224609375 282.6921691894531 C 2929.93408203125 282.736083984375 2930.02294921875 282.75927734375 2930.112060546875 282.75927734375 C 2930.261474609375 282.75927734375 2930.40771484375 282.6939086914062 2930.50244140625 282.58447265625 C 2930.59619140625 282.4764404296875 2930.63037109375 282.3360595703125 2930.59619140625 282.1990356445312 L 2929.258056640625 276.8973693847656 L 2933.667236328125 273.3737182617188 C 2933.823974609375 273.2491455078125 2933.87939453125 273.0531005859375 2933.808349609375 272.8740844726562 Z M 2924.787353515625 279.0053100585938 L 2919.914794921875 281.7050476074219 L 2921.19775390625 276.629638671875 L 2917.0380859375 273.3079833984375 L 2922.577392578125 273.2426452636719 L 2924.787109375 268.0657043457031 L 2927 273.2423095703125 L 2932.51513671875 273.3079833984375 L 2928.35888671875 276.6298217773438 L 2929.63916015625 281.7020568847656 L 2924.787353515625 279.0053100585938 Z">
			</path>
		</svg>
	</div>
	<div id="n_265">
		<svg class="n_142_dd" viewBox="2915.714 266.82 18.125 15.941">
			<path id="n_142_dd" d="M 2933.808349609375 272.8740844726562 C 2933.737060546875 272.6940307617188 2933.556640625 272.5761413574219 2933.34814453125 272.5733337402344 L 2927.554931640625 272.5044555664062 L 2925.2490234375 267.1103820800781 C 2925.173095703125 266.931396484375 2924.995849609375 266.8200073242188 2924.786865234375 266.8200073242188 C 2924.57763671875 266.8200073242188 2924.400390625 266.931396484375 2924.32470703125 267.1102294921875 L 2922.02197265625 272.5044555664062 L 2916.20458984375 272.5733337402344 C 2915.996337890625 272.5761413574219 2915.815673828125 272.6940307617188 2915.744384765625 272.8740844726562 C 2915.67333984375 273.0531005859375 2915.72900390625 273.2491455078125 2915.885498046875 273.37353515625 L 2920.29833984375 276.8973693847656 L 2918.958251953125 282.1994018554688 C 2918.924072265625 282.3362426757812 2918.95849609375 282.4769592285156 2919.052490234375 282.5855102539062 C 2919.1474609375 282.6951599121094 2919.293701171875 282.7606811523438 2919.443359375 282.7606811523438 C 2919.5322265625 282.7606811523438 2919.620849609375 282.7373046875 2919.69921875 282.6935729980469 L 2924.78662109375 279.8746948242188 L 2929.855224609375 282.6921691894531 C 2929.93408203125 282.736083984375 2930.02294921875 282.75927734375 2930.112060546875 282.75927734375 C 2930.261474609375 282.75927734375 2930.40771484375 282.6939086914062 2930.50244140625 282.58447265625 C 2930.59619140625 282.4764404296875 2930.63037109375 282.3360595703125 2930.59619140625 282.1990356445312 L 2929.258056640625 276.8973693847656 L 2933.667236328125 273.3737182617188 C 2933.823974609375 273.2491455078125 2933.87939453125 273.0531005859375 2933.808349609375 272.8740844726562 Z M 2924.787353515625 279.0053100585938 L 2919.914794921875 281.7050476074219 L 2921.19775390625 276.629638671875 L 2917.0380859375 273.3079833984375 L 2922.577392578125 273.2426452636719 L 2924.787109375 268.0657043457031 L 2927 273.2423095703125 L 2932.51513671875 273.3079833984375 L 2928.35888671875 276.6298217773438 L 2929.63916015625 281.7020568847656 L 2924.787353515625 279.0053100585938 Z">
			</path>
		</svg>
	</div>
	<div id="n_266">
		<svg class="n_142_df" viewBox="2915.714 266.82 18.125 15.941">
			<path id="n_142_df" d="M 2933.808349609375 272.8740844726562 C 2933.737060546875 272.6940307617188 2933.556640625 272.5761413574219 2933.34814453125 272.5733337402344 L 2927.554931640625 272.5044555664062 L 2925.2490234375 267.1103820800781 C 2925.173095703125 266.931396484375 2924.995849609375 266.8200073242188 2924.786865234375 266.8200073242188 C 2924.57763671875 266.8200073242188 2924.400390625 266.931396484375 2924.32470703125 267.1102294921875 L 2922.02197265625 272.5044555664062 L 2916.20458984375 272.5733337402344 C 2915.996337890625 272.5761413574219 2915.815673828125 272.6940307617188 2915.744384765625 272.8740844726562 C 2915.67333984375 273.0531005859375 2915.72900390625 273.2491455078125 2915.885498046875 273.37353515625 L 2920.29833984375 276.8973693847656 L 2918.958251953125 282.1994018554688 C 2918.924072265625 282.3362426757812 2918.95849609375 282.4769592285156 2919.052490234375 282.5855102539062 C 2919.1474609375 282.6951599121094 2919.293701171875 282.7606811523438 2919.443359375 282.7606811523438 C 2919.5322265625 282.7606811523438 2919.620849609375 282.7373046875 2919.69921875 282.6935729980469 L 2924.78662109375 279.8746948242188 L 2929.855224609375 282.6921691894531 C 2929.93408203125 282.736083984375 2930.02294921875 282.75927734375 2930.112060546875 282.75927734375 C 2930.261474609375 282.75927734375 2930.40771484375 282.6939086914062 2930.50244140625 282.58447265625 C 2930.59619140625 282.4764404296875 2930.63037109375 282.3360595703125 2930.59619140625 282.1990356445312 L 2929.258056640625 276.8973693847656 L 2933.667236328125 273.3737182617188 C 2933.823974609375 273.2491455078125 2933.87939453125 273.0531005859375 2933.808349609375 272.8740844726562 Z M 2924.787353515625 279.0053100585938 L 2919.914794921875 281.7050476074219 L 2921.19775390625 276.629638671875 L 2917.0380859375 273.3079833984375 L 2922.577392578125 273.2426452636719 L 2924.787109375 268.0657043457031 L 2927 273.2423095703125 L 2932.51513671875 273.3079833984375 L 2928.35888671875 276.6298217773438 L 2929.63916015625 281.7020568847656 L 2924.787353515625 279.0053100585938 Z">
			</path>
		</svg>
	</div>
	<div id="n_7">
		<span>9.7</span>
	</div>
	
	<div id="n__1__">
		<span>예매가능시간: 관람 1분 전 까지</span>
	</div>
	<div id="n__dn">
		<span>공연시간 정보</span>
	</div>
	<div id="n__2_5_8">
		<span>평일 : 2시, 5시, 8시</span>
	</div>
	<div id="n__1_3_10_5_30_7_40">
		<span>주말 : 1시, 3시 10분, 5시 30분, 7시 40분</span>
	</div>
	<div id="n_0_11__2">
		<span>*10월 11일 : 2시</span>
	</div>
	<div id="n_0_24__2_4_10_8">
		<span>*10월 24일 : 2시, 4시 10분, 8시</span>
	</div>
	<div id="n_0_17__2">
		<span>*10월 17일 : 2시</span>
	</div>
	<div id="n_0_27__5_8">
		<span>*10월 27일 : 5시, 8시</span>
	</div>
	<div id="n__28_29_30__1_3_10_5_30_7_40">
		<span>*9월 28일, 29일, 30일 : 1시, 3시 10분, 5시 30분, 7시 40분</span>
	</div>
	<div id="n_0_1_2_3__1_3_10_5_30_7_40">
		<span>*10월 1일, 2일, 3일 : 1시, 3시 10분, 5시 30분, 7시 40분</span>
	</div>
	<div id="Text_dw">
		<span>공지사항</span>
	</div>
	<div id="n_1544-1555__">
		<span>인터파크 고객센터(1544-1555)로 문의 부탁드립니다.</span>
	</div>
	<div id="n____dy">
		<span>반드시 증빙자료 지참 바랍니다.</span>
	</div>
	<div id="n___dz">
		<span>입장해 주시기 바랍니다.</span>
	</div>
	<div id="n_____________">
		<span>- 공연 시작 이후에는 입장 및 재 입장이 불가합니다. 반드시 공연 시작 전까지</span>
	</div>
	<div id="n___________">
		<span>- 공연 당일에는 취소, 변경, 환불이 불가합니다. 취소, 변경, 환불 문의는</span>
	</div>
	<div id="n______________d">
		<span>- 관람 당일 할인 증빙자료 미 지참시 정가 기준의 차액을 지불해야 하오니, </span>
	</div>
	<div id="n______________">
		<span>- 관람 등급 미만 관람객은 티켓 소지 및 보호자 동반 여부와 관계없이 입장이 불가합니다.</span>
	</div>
</div>
</body>
</html>