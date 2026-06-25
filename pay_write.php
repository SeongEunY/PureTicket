<?php
   /////////////////////////////////////////////////////
//////////// 쿠키 값에 사용자 id,name 저장. //////////////
/////////////////////////////////////////////////////
if (isset($_COOKIE["userid"]) && isset($_COOKIE["username"])) {
    $userid = $_COOKIE["userid"];
    $username = $_COOKIE["username"];
    // 사용자 ID와 사용자 이름이 쿠키에서 읽어진 것입니다.
} else {
    // 쿠키에 사용자 ID 및 사용자 이름이 없을 때의 처리
	$userid="";
	$username="";
}
?> 
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8"/>
<meta http-equiv="X-UA-Compatible" content="IE=edge"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>배송선택 / 주문자확인 – 2</title>
<style id="applicationStylesheet" type="text/css">
   .mediaViewInfo {
      --web-view-name: 배송선택 / 주문자확인 – 2;
      --web-view-id: n____2;
      --web-scale-on-resize: true;
      --web-enable-deep-linking: true;
   }
   :root {
      --web-view-ids: n____2;
   }
   * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      border: none;
   }
   
   #n_023_10_3_1400 {
		left: 1212px;
		top: 310px;
		position: absolute;
		overflow: visible;
		width: 166px;
		white-space: nowrap;
		text-align: left;
		font-family: Pretendard;
		font-style: normal;
		font-weight: normal;
		font-size: 19px;
		color: rgba(0,0,0,1);
	}
	
	
   #n____2 {
      position: absolute;
      width: 1920px;
      height: 1085px;
      background-color: rgba(255,255,255,1);
      overflow: hidden;
      --web-view-name: 배송선택 / 주문자확인 – 2;
      --web-view-id: n____2;
      --web-scale-on-resize: true;
      --web-enable-deep-linking: true;
   }
   #n_332 {
      fill: rgba(255,255,255,1);
      stroke: rgba(112,112,112,1);
      stroke-width: 1px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_332 {
      position: absolute;
      overflow: visible;
      width: 73.588px;
      height: 28.727px;
      left: 648.999px;
      top: 371px;
   }
   #n_331 {
      fill: rgba(255,255,255,1);
      stroke: rgba(112,112,112,1);
      stroke-width: 1px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_331 {
      position: absolute;
      overflow: visible;
      width: 338.5px;
      height: 53.9px;
      left: 0.5px;
      top: 238.596px;
   }
   #n_300 {
      fill: rgba(244,249,253,1);
   }
   .n_300 {
      position: absolute;
      overflow: visible;
      width: 428px;
      height: 978px;
      left: 1012px;
      top: 3px;
   }
   #n_301 {
      fill: rgba(123,198,249,1);
   }
   .n_301 {
      position: absolute;
      overflow: visible;
      width: 428px;
      height: 122px;
      left: 1012px;
      top: 0px;
   }
   #n_023__THE_NEW_SIX_TNX_1st_FAN {
      left: 1184px;
      top: 37px;
      position: absolute;
      overflow: visible;
      width: 233px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: bold;
      font-size: 25px;
      color: rgba(255,255,255,1);
   }
   #n_ {
      position: absolute;
      width: 144px;
      height: 181px;
      left: 1030px;
      top: 37px;
      overflow: visible;
   }
   #n_0231003_20231003______100 {
      left: 1184px;
      top: 126px;
      position: absolute;
      overflow: visible;
      width: 176px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 20px;
      color: rgba(0,0,0,1);
   }
   #My_ {
      left: 1030px;
      top: 257px;
      position: absolute;
      overflow: visible;
      width: 129px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: bold;
      font-size: 25px;
      color: rgba(0,0,0,1);
   }
   #n_11 {
      fill: transparent;
      stroke: rgba(112,112,112,1);
      stroke-width: 3px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_11 {
      overflow: visible;
      position: absolute;
      width: 415px;
      height: 3px;
      left: 1025px;
      top: 299px;
      transform: matrix(1,0,0,1,0,0);
   }
   #n_302 {
      position: absolute;
      width: 65px;
      height: 28px;
      left: 1367px;
      top: 657.49px;
      overflow: visible;
   }
   #n_303 {
      fill: rgba(255,255,255,1);
      stroke: rgba(112,112,112,1);
      stroke-width: 1px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_303 {
      position: absolute;
      overflow: visible;
      width: 65px;
      height: 28px;
      left: 0px;
      top: 0px;
   }
   #Text {
      left: 6.5px;
      top: 6px;
      position: absolute;
      overflow: visible;
      width: 53px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 15px;
      color: rgba(0,0,0,1);
   }
   #n_304 {
      fill: rgba(0,102,255,1);
   }
   .n_304 {
      position: absolute;
      overflow: visible;
      width: 409px;
      height: 71px;
      left: 1028px;
      top: 780px;
   }
   #Text_b {
      left: 1189.25px;
      top: 800.5px;
      position: absolute;
      overflow: visible;
      width: 87px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: bold;
      font-size: 25px;
      color: rgba(255,255,255,1);
   }
   #Text_ca {
      left: 1385px;
      top: 793px;
      position: absolute;
      overflow: visible;
      width: 24px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: bold;
      font-size: 35px;
      color: rgba(255,255,255,1);
   }
   #n_305 {
      fill: rgba(242,242,242,0.82);
   }
   .n_305 {
      position: absolute;
      overflow: visible;
      width: 178px;
      height: 57px;
      left: 1026px;
      top: 303px;
   }
   #n_161 {
      fill: rgba(242,242,242,0.82);
   }
   .n_161 {
      overflow: visible;
      position: absolute;
      width: 178px;
      height: 57px;
      left: 1026px;
      top: 362px;
      transform: matrix(1,0,0,1,0,0);
   }
   #Text_cb {
      left: 1043px;
      top: 377px;
      position: absolute;
      overflow: visible;
      width: 70px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 20px;
      color: rgba(0,0,0,1);
   }
   #n_162 {
      fill: rgba(242,242,242,0.82);
   }
   .n_162 {
      overflow: visible;
      position: absolute;
      width: 178px;
      height: 57px;
      left: 1026px;
      top: 416.559px;
      transform: matrix(1,0,0,1,0,0);
   }
   #n_163 {
      fill: rgba(242,242,242,0.82);
   }
   .n_163 {
      overflow: visible;
      position: absolute;
      width: 178px;
      height: 57px;
      left: 1026px;
      top: 529.163px;
      transform: matrix(1,0,0,1,0,0);
   }
   #n_164 {
      fill: rgba(242,242,242,0.82);
   }
   .n_164 {
      overflow: visible;
      position: absolute;
      width: 178px;
      height: 57px;
      left: 1026px;
      top: 473.814px;
      transform: matrix(1,0,0,1,0,0);
   }
   #Text_cc {
      left: 1043px;
      top: 432px;
      position: absolute;
      overflow: visible;
      width: 70px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 20px;
      color: rgba(0,0,0,1);
   }
   #n_165 {
      fill: rgba(242,242,242,0.82);
   }
   .n_165 {
      overflow: visible;
      position: absolute;
      width: 178px;
      height: 57px;
      left: 1026px;
      top: 585.464px;
      transform: matrix(1,0,0,1,0,0);
   }
   #n_166 {
      fill: rgba(242,242,242,0.82);
   }
   .n_166 {
      overflow: visible;
      position: absolute;
      width: 178px;
      height: 57px;
      left: 1026px;
      top: 640px;
      transform: matrix(1,0,0,1,0,0);
   }
   #Text_cf {
      left: 1043px;
      top: 602px;
      position: absolute;
      overflow: visible;
      width: 70px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 20px;
      color: rgba(0,0,0,1);
   }
   #Text_cg {
      left: 1043px;
      top: 661px;
      position: absolute;
      overflow: visible;
      width: 87px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 20px;
      color: rgba(0,0,0,1);
   }
   #n_167 {
      fill: rgba(110,110,110,1);
   }
   .n_167 {
      overflow: visible;
      position: absolute;
      width: 179px;
      height: 56.5px;
      left: 1025px;
      top: 699.5px;
      transform: matrix(1,0,0,1,0,0);
   }
   #n_168 {
      fill: rgba(143,146,151,1);
   }
   .n_168 {
      overflow: visible;
      position: absolute;
      width: 288.502px;
      height: 57px;
      left: 1151.498px;
      top: 699.5px;
      transform: matrix(1,0,0,1,0,0);
   }
   #n_023_10_3_1400 {
      left: 1212px;
      top: 310px;
      position: absolute;
      overflow: visible;
      width: 164px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 19px;
      color: rgba(0,0,0,1);
   }
   #n_-C_11-12 {
      left: 1214px;
      top: 377px;
      position: absolute;
      overflow: visible;
      width: 209px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 19px;
      color: rgba(0,0,0,1);
   }
   #n_7000 {
      left: 1218px;
      top: 432px;
      position: absolute;
      overflow: visible;
      width: 76px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 19px;
      color: rgba(0,0,0,1);
   }
   #n_000 {
      left: 1218px;
      top: 491px;
      position: absolute;
      overflow: visible;
      width: 67px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 19px;
      color: rgba(0,0,0,1);
   }
   #n___ {
      left: 1218px;
      top: 549px;
      position: absolute;
      overflow: visible;
      width: 109px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 19px;
      color: rgba(0,0,0,1);
   }
   #n_023_10_2_1700 {
      left: 1212px;
      top: 605px;
      position: absolute;
      overflow: visible;
      width: 213px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 19px;
      color: rgba(0,102,255,1);
   }
   #n_030 {
      left: 1214px;
      top: 661px;
      position: absolute;
      overflow: visible;
      width: 149px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 19px;
      color: rgba(0,102,255,1);
   }
   #n__cq {
      left: 1043px;
      top: 716px;
      position: absolute;
      overflow: visible;
      width: 97px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 21px;
      color: rgba(255,255,255,1);
   }
   #n_9000 {
      left: 1299px;
      top: 711px;
      position: absolute;
      overflow: visible;
      width: 110px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: bold;
      font-size: 25px;
      color: rgba(255,217,64,1);
   }
   #n_301_cs {
      position: absolute;
      width: 414.5px;
      height: 1px;
      left: 1025px;
      top: 699.5px;
      overflow: visible;
   }
   #n_5 {
      fill: transparent;
      stroke: rgba(112,112,112,1);
      stroke-width: 1px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_5 {
      overflow: visible;
      position: absolute;
      width: 414.5px;
      height: 1px;
      left: 0px;
      top: 0px;
      transform: matrix(1,0,0,1,0,0);
   }
   #Text_cu {
      left: 1043px;
      top: 319px;
      position: absolute;
      overflow: visible;
      width: 36px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 20px;
      color: rgba(0,0,0,1);
   }
   #Text_cv {
      left: 1043px;
      top: 493px;
      position: absolute;
      overflow: visible;
      width: 53px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 20px;
      color: rgba(0,0,0,1);
   }
   #Text_cw {
      left: 1043px;
      top: 550px;
      position: absolute;
      overflow: visible;
      width: 53px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 20px;
      color: rgba(0,0,0,1);
   }
   #Text_cx {
      left: 26.5px;
      top: 134.596px;
      position: absolute;
      overflow: visible;
      width: 157px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: bold;
      font-size: 30px;
      color: rgba(0,0,0,1);
   }
   #n_3 {
      fill: transparent;
      stroke: rgba(112,112,112,1);
      stroke-width: 3px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_3 {
      overflow: visible;
      position: absolute;
      width: 340px;
      height: 3.295px;
      left: 0px;
      top: 180.096px;
      transform: matrix(1,0,0,1,0,0);
   }
   #n_137 {
      fill: rgba(234,234,234,1);
      stroke: rgba(112,112,112,1);
      stroke-width: 1px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_137 {
      position: absolute;
      overflow: visible;
      width: 338.5px;
      height: 53.9px;
      left: 0.5px;
      top: 185.596px;
   }
   #Text_c {
      left: 64.5px;
      top: 201.004px;
      position: absolute;
      overflow: visible;
      width: 70px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 20px;
      color: rgba(0,0,0,1);
   }
   #n_3200 {
      left: 64.5px;
      top: 253.742px;
      position: absolute;
      overflow: visible;
      width: 123px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 20px;
      color: rgba(0,0,0,1);
   }
   #n_________ {
      left: 21.5px;
      top: 301.341px;
      position: absolute;
      overflow: visible;
      width: 273px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 15px;
      color: rgba(0,0,0,1);
   }
   #Text_da {
      left: 26.5px;
      top: 487.391px;
      position: absolute;
      overflow: visible;
      width: 131px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: bold;
      font-size: 30px;
      color: rgba(0,0,0,1);
   }
   #n_6 {
      fill: transparent;
      stroke: rgba(112,112,112,1);
      stroke-width: 3px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_6 {
      overflow: visible;
      position: absolute;
      width: 338.5px;
      height: 3px;
      left: 0.5px;
      top: 534.891px;
      transform: matrix(1,0,0,1,0,0);
   }
   #n_500 {
      left: 64.5px;
      top: 564.391px;
      position: absolute;
      overflow: visible;
      width: 140px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 20px;
      color: rgba(0,0,0,1);
   }
   #n_1000 {
      left: 64.5px;
      top: 617.891px;
      position: absolute;
      overflow: visible;
      width: 239px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 20px;
      color: rgba(0,0,0,1);
   }
   #Text_db {
      left: 64.5px;
      top: 671.391px;
      position: absolute;
      overflow: visible;
      width: 70px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 20px;
      color: rgba(0,0,0,1);
   }
   #n_7 {
      fill: transparent;
      stroke: rgba(112,112,112,1);
      stroke-width: 1px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_7 {
      overflow: visible;
      position: absolute;
      width: 338.5px;
      height: 1px;
      left: 0.5px;
      top: 726px;
      transform: matrix(1,0,0,1,0,0);
   }
   #n__c {
      left: 253px;
      top: 505.391px;
      position: absolute;
      overflow: visible;
      width: 87px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 20px;
      color: rgba(0,0,0,1);
   }
   #n_323 {
      position: absolute;
      width: 50px;
      height: 50px;
      left: 21.5px;
      top: 200.891px;
      overflow: visible;
   }
   #n_14 {
      fill: rgba(255,255,255,1);
      stroke: rgba(112,112,112,1);
      stroke-width: 1px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_14 {
      position: absolute;
      overflow: visible;
      width: 23px;
      height: 23px;
      left: 0px;
      top: 0px;
   }
   #n_335 {
      position: absolute;
      width: 23px;
      height: 23px;
      left: 21.5px;
      top: 253.891px;
      overflow: visible;
   }
   #n_14_dd {
      fill: rgba(255,255,255,1);
      stroke: rgba(112,112,112,1);
      stroke-width: 1px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_14_dd {
      position: absolute;
      overflow: visible;
      width: 23px;
      height: 23px;
      left: 0px;
      top: 0px;
   }
   #n_336 {
      position: absolute;
      width: 23px;
      height: 23px;
      left: 21.5px;
      top: 565.441px;
      overflow: visible;
   }
   #n_14_df {
      fill: rgba(255,255,255,1);
      stroke: rgba(112,112,112,1);
      stroke-width: 1px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_14_df {
      position: absolute;
      overflow: visible;
      width: 23px;
      height: 23px;
      left: 0px;
      top: 0px;
   }
   #n_337 {
      position: absolute;
      width: 23px;
      height: 23px;
      left: 21.5px;
      top: 618.441px;
      overflow: visible;
   }
   #n_14_dh {
      fill: rgba(255,255,255,1);
      stroke: rgba(112,112,112,1);
      stroke-width: 1px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_14_dh {
      position: absolute;
      overflow: visible;
      width: 23px;
      height: 23px;
      left: 0px;
      top: 0px;
   }
   #n_338 {
      position: absolute;
      width: 23px;
      height: 23px;
      left: 21.5px;
      top: 672.441px;
      overflow: visible;
   }
   #n_14_dj {
      fill: rgba(255,255,255,1);
      stroke: rgba(112,112,112,1);
      stroke-width: 1px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_14_dj {
      position: absolute;
      overflow: visible;
      width: 23px;
      height: 23px;
      left: 0px;
      top: 0px;
   }
   #n_4 {
      fill: transparent;
      stroke: rgba(112,112,112,1);
      stroke-width: 3px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_4 {
      overflow: visible;
      position: absolute;
      width: 553.391px;
      height: 3px;
      left: 459.609px;
      top: 182.855px;
      transform: matrix(1,0,0,1,0,0);
   }
   #n__dl {
      left: 459.609px;
      top: 138.742px;
      position: absolute;
      overflow: visible;
      width: 138px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: bold;
      font-size: 30px;
      color: rgba(0,0,0,1);
   }
   #n_268 {
      position: absolute;
      width: 553.891px;
      height: 53.455px;
      left: 459.109px;
      top: 188.992px;
      overflow: visible;
   }
   #n_148 {
      fill: rgba(242,242,242,0.82);
   }
   .n_148 {
      position: absolute;
      overflow: visible;
      width: 178px;
      height: 52.955px;
      left: 0px;
      top: 0px;
   }
   #n_5_do {
      fill: transparent;
      stroke: rgba(112,112,112,1);
      stroke-width: 1px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_5_do {
      overflow: visible;
      position: absolute;
      width: 553.391px;
      height: 1px;
      left: 0.5px;
      top: 53.455px;
      transform: matrix(1,0,0,1,0,0);
   }
   #n_272 {
      position: absolute;
      width: 556.076px;
      height: 1px;
      left: 456.924px;
      top: 485.841px;
      overflow: visible;
   }
   #n_5_dq {
      fill: transparent;
      stroke: rgba(112,112,112,1);
      stroke-width: 1px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_5_dq {
      overflow: visible;
      position: absolute;
      width: 556.076px;
      height: 1px;
      left: 0px;
      top: 0px;
      transform: matrix(1,0,0,1,0,0);
   }
   #Text_dr {
      left: 525.359px;
      top: 203.719px;
      position: absolute;
      overflow: visible;
      width: 36px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 20px;
      color: rgba(0,0,0,1);
   }
   #Text_ds {
      left: 656.61px;
      top: 203.719px;
      position: absolute;
      overflow: visible;
      width: 53px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 20px;
      color: rgba(0,0,0,1);
   }
   #n_149 {
      fill: rgba(255,255,255,1);
      stroke: rgba(112,112,112,1);
      stroke-width: 1px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_149 {
      position: absolute;
      overflow: visible;
      width: 125.424px;
      height: 31.605px;
      left: 645.898px;
      top: 254px;
   }
   #n_____________ {
      left: 457.424px;
      top: 311.142px;
      position: absolute;
      overflow: visible;
      width: 400px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 15px;
      color: rgba(0,102,255,1);
   }
   #n_150 {
      fill: rgba(255,255,255,1);
      stroke: rgba(112,112,112,1);
      stroke-width: 1px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_150 {
      position: absolute;
      overflow: visible;
      width: 73.588px;
      height: 28.727px;
      left: 649px;
      top: 371px;
   }
   #SMS_____ {
      left: 457.197px;
      top: 467.841px;
      position: absolute;
      overflow: visible;
      width: 287px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 15px;
      color: rgba(143,146,151,1);
   }
   #n_267 {
      position: absolute;
      width: 44px;
      height: 44px;
      left: 376px;
      top: 158.391px;
      overflow: visible;
   }
   #n_5_dy {
      fill: rgba(123,198,249,1);
   }
   .n_5_dy {
      position: absolute;
      overflow: visible;
      width: 44px;
      height: 44px;
      left: 0px;
      top: 0px;
   }
   #Text_dz {
      left: 16.5px;
      top: 9px;
      position: absolute;
      overflow: visible;
      width: 14px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: bold;
      font-size: 20px;
      color: rgba(255,255,255,1);
   }
   #n_339 {
      position: absolute;
      width: 553.891px;
      height: 53.455px;
      left: 459.109px;
      top: 243.346px;
      overflow: visible;
   }
   #n_148_d {
      fill: rgba(242,242,242,0.82);
   }
   .n_148_d {
      position: absolute;
      overflow: visible;
      width: 178px;
      height: 52.955px;
      left: 0px;
      top: 0px;
   }
   #n_5_d {
      fill: transparent;
      stroke: rgba(112,112,112,1);
      stroke-width: 1px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_5_d {
      overflow: visible;
      position: absolute;
      width: 553.391px;
      height: 1px;
      left: 0.5px;
      top: 53.455px;
      transform: matrix(1,0,0,1,0,0);
   }
   #Text_d {
      left: 508.359px;
      top: 257.242px;
      position: absolute;
      overflow: visible;
      width: 70px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 20px;
      color: rgba(0,0,0,1);
   }
   #n_870201_YYMMDD_ {
      left: 781.076px;
      top: 256.742px;
      position: absolute;
      overflow: visible;
      width: 204px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 20px;
      color: rgba(0,0,0,1);
   }
   #n_12345 {
      left: 656.566px;
      top: 258px;
      position: absolute;
      overflow: visible;
      width: 69px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 20px;
      color: rgba(0,0,0,1);
   }
   #n_10 {
      left: 669.999px;
      top: 373px;
      position: absolute;
      overflow: visible;
      width: 33px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 20px;
      color: rgba(0,0,0,1);
   }
   #n_340 {
      position: absolute;
      width: 555.076px;
      height: 53.455px;
      left: 457.424px;
      top: 358.769px;
      overflow: visible;
   }
   #n_148_ea {
      fill: rgba(242,242,242,0.82);
   }
   .n_148_ea {
      position: absolute;
      overflow: visible;
      width: 178px;
      height: 52.955px;
      left: 0px;
      top: 0px;
   }
   #n_5_ea {
      fill: transparent;
      stroke: rgba(112,112,112,1);
      stroke-width: 1px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_5_ea {
      overflow: visible;
      position: absolute;
      width: 554.576px;
      height: 1px;
      left: 0.5px;
      top: 53.455px;
      transform: matrix(1,0,0,1,0,0);
   }
   #Text_ea {
      left: 516.859px;
      top: 373.042px;
      position: absolute;
      overflow: visible;
      width: 53px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 20px;
      color: rgba(0,0,0,1);
   }
   #n_333 {
      fill: rgba(255,255,255,1);
      stroke: rgba(112,112,112,1);
      stroke-width: 1px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_333 {
      position: absolute;
      overflow: visible;
      width: 73.588px;
      height: 28.727px;
      left: 764.999px;
      top: 371px;
   }
   #n_334 {
      fill: rgba(255,255,255,1);
      stroke: rgba(112,112,112,1);
      stroke-width: 1px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_334 {
      position: absolute;
      overflow: visible;
      width: 73.588px;
      height: 28.727px;
      left: 880px;
      top: 371px;
   }
   #n__ed {
      left: 738.066px;
      top: 371px;
      position: absolute;
      overflow: visible;
      width: 12px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 25px;
      color: rgba(0,0,0,1);
   }
   #n__ee {
      left: 853.74px;
      top: 371px;
      position: absolute;
      overflow: visible;
      width: 12px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 25px;
      color: rgba(0,0,0,1);
   }
   #n_341 {
      position: absolute;
      width: 555.576px;
      height: 53.455px;
      left: 457.424px;
      top: 412.769px;
      overflow: visible;
   }
   #n_148_eg {
      fill: rgba(242,242,242,0.82);
   }
   .n_148_eg {
      position: absolute;
      overflow: visible;
      width: 178px;
      height: 52.955px;
      left: 0px;
      top: 0px;
   }
   #n_5_eh {
      fill: transparent;
      stroke: rgba(112,112,112,1);
      stroke-width: 1px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_5_eh {
      overflow: visible;
      position: absolute;
      width: 555.076px;
      height: 1px;
      left: 0.5px;
      top: 53.455px;
      transform: matrix(1,0,0,1,0,0);
   }
   #Text_ei {
      left: 516.859px;
      top: 426.941px;
      position: absolute;
      overflow: visible;
      width: 53px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 20px;
      color: rgba(0,0,0,1);
   }
   #n_335_ej {
      fill: rgba(255,255,255,1);
      stroke: rgba(112,112,112,1);
      stroke-width: 1px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_335_ej {
      position: absolute;
      overflow: visible;
      width: 297.248px;
      height: 31.605px;
      left: 648.935px;
      top: 423.139px;
   }
   #n_342 {
      position: absolute;
      width: 415px;
      height: 1px;
      left: 1025px;
      top: 756.862px;
      overflow: visible;
   }
   #n_5_el {
      fill: transparent;
      stroke: rgba(112,112,112,1);
      stroke-width: 3px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_5_el {
      overflow: visible;
      position: absolute;
      width: 415px;
      height: 3px;
      left: 0px;
      top: 0px;
      transform: matrix(1,0,0,1,0,0);
   }
   #n_322 {
      position: absolute;
      width: 1012px;
      height: 89px;
      left: 0px;
      top: 0px;
      overflow: visible;
   }
   #n_306 {
      fill: rgba(242,242,242,0.82);
      stroke: rgba(112,112,112,1);
      stroke-width: 1px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_306 {
      position: absolute;
      overflow: visible;
      width: 1012px;
      height: 89px;
      left: 0px;
      top: 0px;
   }
   #n_303_eo {
      position: absolute;
      width: 213px;
      height: 48px;
      left: 50px;
      top: 22px;
      overflow: visible;
   }
   #n__ {
      left: 60px;
      top: 6px;
      position: absolute;
      overflow: visible;
      width: 119px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: bold;
      font-size: 30px;
      color: rgba(101,103,104,1);
   }
   #n_1 {
      left: 0px;
      top: 0px;
      position: absolute;
      overflow: visible;
      width: 46px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: bold;
      font-size: 40px;
      color: rgba(101,103,104,1);
   }
   #Text_er {
      left: 193px;
      top: 3px;
      position: absolute;
      overflow: visible;
      width: 21px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: bold;
      font-size: 30px;
      color: rgba(0,102,255,1);
   }
   #n_304_es {
      position: absolute;
      width: 265px;
      height: 48px;
      left: 393px;
      top: 22px;
      overflow: visible;
   }
   #Text_et {
      left: 66px;
      top: 6px;
      position: absolute;
      overflow: visible;
      width: 168px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: bold;
      font-size: 30px;
      color: rgba(101,103,104,1);
   }
   #n_2 {
      left: 0px;
      top: 0px;
      position: absolute;
      overflow: visible;
      width: 52px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: bold;
      font-size: 40px;
      color: rgba(101,103,104,1);
   }
   #Text_ev {
      left: 245px;
      top: 3px;
      position: absolute;
      overflow: visible;
      width: 21px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: bold;
      font-size: 30px;
      color: rgba(0,102,255,1);
   }
   #n_305_ew {
      position: absolute;
      width: 182px;
      height: 48px;
      left: 780px;
      top: 22px;
      overflow: visible;
   }
   #Text_ex {
      left: 67px;
      top: 6px;
      position: absolute;
      overflow: visible;
      width: 116px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: bold;
      font-size: 30px;
      color: rgba(0,102,255,1);
   }
   #n_3_ey {
      left: 0px;
      top: 0px;
      position: absolute;
      overflow: visible;
      width: 53px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: bold;
      font-size: 40px;
      color: rgba(0,102,255,1);
   }
   #n_326 {
      position: absolute;
      width: 24px;
      height: 24px;
      left: 21px;
      top: 201px;
      overflow: visible;
   }
   #n_14_e {
      fill: rgba(255,255,255,1);
      stroke: rgba(112,112,112,1);
      stroke-width: 1px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_14_e {
      position: absolute;
      overflow: visible;
      width: 24px;
      height: 24px;
      left: 0px;
      top: 0px;
   }
   #n_13 {
      fill: rgba(110,110,110,1);
      stroke: rgba(112,112,112,1);
      stroke-width: 1px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_13 {
      position: absolute;
      overflow: visible;
      width: 20px;
      height: 20px;
      left: 2px;
      top: 2px;
   }
   #n_355 {
      position: absolute;
      width: 24px;
      height: 24px;
      left: 21px;
      top: 672px;
      overflow: visible;
   }
   #n_14_fa {
      fill: rgba(255,255,255,1);
      stroke: rgba(112,112,112,1);
      stroke-width: 1px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_14_fa {
      position: absolute;
      overflow: visible;
      width: 24px;
      height: 24px;
      left: 0px;
      top: 0px;
   }
   #n_13_e {
      fill: rgba(110,110,110,1);
      stroke: rgba(112,112,112,1);
      stroke-width: 1px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_13_e {
      position: absolute;
      overflow: visible;
      width: 20px;
      height: 20px;
      left: 2px;
      top: 2px;
   }
   #n_234 {
      left: 779px;
      top: 373px;
      position: absolute;
      overflow: visible;
      width: 46px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 20px;
      color: rgba(0,0,0,1);
   }
   #n_678 {
      left: 894.999px;
      top: 373px;
      position: absolute;
      overflow: visible;
      width: 47px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 20px;
      color: rgba(0,0,0,1);
   }
   #n_23456789bbcom {
      left: 660.999px;
      top: 427px;
      position: absolute;
      overflow: visible;
      width: 188px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 20px;
      color: rgba(0,0,0,1);
   }
   #n_295 {
      position: absolute;
      width: 412px;
      height: 1px;
      left: 1027.5px;
      top: 361px;
      overflow: visible;
   }
   #n_5_e {
      fill: transparent;
      stroke: rgba(112,112,112,1);
      stroke-width: 1px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_5_e {
      overflow: visible;
      position: absolute;
      width: 412px;
      height: 1px;
      left: 0px;
      top: 0px;
      transform: matrix(1,0,0,1,0,0);
   }
   #n_299 {
      position: absolute;
      width: 412px;
      height: 1px;
      left: 1027.5px;
      top: 586.138px;
      overflow: visible;
   }
   #n_5_fb {
      fill: transparent;
      stroke: rgba(112,112,112,1);
      stroke-width: 1px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_5_fb {
      overflow: visible;
      position: absolute;
      width: 412px;
      height: 1px;
      left: 0px;
      top: 0px;
      transform: matrix(1,0,0,1,0,0);
   }
   #n_298 {
      position: absolute;
      width: 412px;
      height: 1px;
      left: 1027.5px;
      top: 530.95px;
      overflow: visible;
   }
   #n_5_fd {
      fill: transparent;
      stroke: rgba(112,112,112,1);
      stroke-width: 1px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_5_fd {
      overflow: visible;
      position: absolute;
      width: 412px;
      height: 1px;
      left: 0px;
      top: 0px;
      transform: matrix(1,0,0,1,0,0);
   }
   #n_297 {
      position: absolute;
      width: 412px;
      height: 1px;
      left: 1027.5px;
      top: 473.362px;
      overflow: visible;
   }
   #n_5_ff {
      fill: transparent;
      stroke: rgba(112,112,112,1);
      stroke-width: 1px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_5_ff {
      overflow: visible;
      position: absolute;
      width: 412px;
      height: 1px;
      left: 0px;
      top: 0px;
      transform: matrix(1,0,0,1,0,0);
   }
   #n_296 {
      position: absolute;
      width: 412px;
      height: 1px;
      left: 1027.5px;
      top: 415.775px;
      overflow: visible;
   }
   #n_5_fh {
      fill: transparent;
      stroke: rgba(112,112,112,1);
      stroke-width: 1px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_5_fh {
      overflow: visible;
      position: absolute;
      width: 412px;
      height: 1px;
      left: 0px;
      top: 0px;
      transform: matrix(1,0,0,1,0,0);
   }
   #n_300_fi {
      position: absolute;
      width: 412px;
      height: 1px;
      left: 1027.5px;
      top: 643.245px;
      overflow: visible;
   }
   #n_5_fj {
      fill: transparent;
      stroke: rgba(112,112,112,1);
      stroke-width: 1px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_5_fj {
      overflow: visible;
      position: absolute;
      width: 412px;
      height: 1px;
      left: 0px;
      top: 0px;
      transform: matrix(1,0,0,1,0,0);
   }
   
   #n_327 { 
      position: absolute;
      left: 22px;
      top: 190px;
      overflow: visible;
      line-height: 2.5;
      font-size: 20px;
   }
   input[type="radio"] { 
    width: 20px;
    height: 20px;
   }
    #nn_327
    { 
      position: absolute;
      left: 22px;
      top: 540px;
      overflow: visible;
      line-height: 3;
      font-size: 20px;
   }
   input[type="radio"] { 
    width: 20px;
    height: 20px;
   }
</style>
</head>
<body>
<?php
/////////////////////////////////////////////////////
// 쿠키 이름 "selectedDate"로 선택한 날짜 쿠키 값을 읽어옵니다.//
/////////////////////////////////////////////////////
if (isset($_COOKIE["selectedDate"])) {
    $selectedDate = $_COOKIE["selectedDate"];
    // 선택한 날짜를 DateTime 객체로 변환합니다.
    $date = new DateTime($selectedDate);
    $dayOfWeek = $date->format('N'); // 1(월요일)부터 7(일요일)까지
    $daysOfWeekArray = ['월', '화', '수', '목', '금', '토', '일'];
    $dayOfWeekText = $daysOfWeekArray[$dayOfWeek - 1];
   
    $date->sub(new DateInterval('P1D'));
    $previousDayOfWeek = $date->format('N'); // 1(월요일)부터 7(일요일)까지
    $previousDayOfWeekText = $daysOfWeekArray[$previousDayOfWeek - 1];
}

if (isset($_COOKIE["selectedSeat"])) {
	$selectedSeat = $_COOKIE["selectedSeat"];
}

/////////////////////////////////////////////////////
/////// 예매자 정보 빈 칸에 자동으로 입력되어 있음.//////////////
/////////////////////////////////////////////////////
$con = mysqli_connect("localhost", "root", "", "pureticket");
$sql    = "SELECT * FROM member WHERE member_id = '$userid'";
$result = mysqli_query($con, $sql);
$row    = mysqli_fetch_array($result);

$name = $row["member_name"];
$pass = $row["member_pass"];
$birth = $row["member_birth"];

$email = explode("@", $row["member_email"]);
$email1 = $email[0];
$email2 = $email[1];

$tel = explode("-", $row["member_phone"]);
$tel1 = $tel[0];
$tel2 = $tel[1];
$tel3 = $tel[2];

mysqli_close($con);
?>
<!--예매자 생년월일 확인-->
<script>
function check_birth() {
    var userBirth = document.birth_form.birth.value;
    var dbBirth = '<?=$birth?>';
	
	var formattedUserBirth = dbBirth.substr(2, 2) + dbBirth.substr(5, 2) + dbBirth.substr(8, 2);

    if (formattedUserBirth !== userBirth) {
        alert("생년월일이 일치하지 않습니다.\n다시 입력해 주세요!");
        document.birth_form.birth.focus();
        document.birth_form.birth.select();
        return false; // 폼 제출을 막음
    }
	
    document.birth_form.submit();
	return true;
}
</script>
<div id="n____2">

   <svg class="n_331">
      <rect id="n_331" rx="0" ry="0" x="0" y="0" width="338.5" height="53.9">
      </rect>
   </svg>
   <svg class="n_300">
      <rect id="n_300" rx="0" ry="0" x="0" y="0" width="428" height="978">
      </rect>
   </svg>
   <svg class="n_301">
      <rect id="n_301" rx="0" ry="0" x="0" y="0" width="428" height="122">
      </rect>
   </svg>
   <div id="n_023__THE_NEW_SIX_TNX_1st_FAN">
      <span>2023  THE NEW SIX<br/>(TNX) 1st FAN</span>
   </div>
   <img id="n_" src="n__bq.png" srcset="n__bq.png 1x, n_@2x.png 2x">
      
   <div id="n_0231003_20231003______100">
      <span>2023.11.24~<br/>2023.11.26<br/>블루스퀘어 마스터카...<br/>전체관람가<br/>관람시간 : 100분</span>
   </div>
   <div id="My_">
      <span>My 예매정보</span>
   </div>
   <svg class="n_11" viewBox="0 0 415 3">
      <path id="n_11" d="M 0 0 L 415 0">
      </path>
   </svg>
   <div id="n_302">
      <svg class="n_303">
         <rect id="n_303" rx="10" ry="10" x="0" y="0" width="65" height="28">
         </rect>
      </svg>
      <div id="Text">
         <span>상세보기</span>
      </div>
   </div>
   <svg class="n_304" onclick="check_birth()" style="cursor: pointer">
      <rect id="n_304" rx="30" ry="30" x="0" y="0" width="409" height="71">
      </rect>
   </svg>
   <div id="Text_b" onclick="check_birth()" style="cursor: pointer">
      <span>결제하기</span>
   </div>
   <div id="Text_ca" onclick="check_birth()" style="cursor: pointer">
   >
   </div>
   <svg class="n_305">
      <rect id="n_305" rx="0" ry="0" x="0" y="0" width="178" height="57">
      </rect>
   </svg>
   <svg class="n_161" viewBox="0 0 178 57">
      <path id="n_161" d="M 0 0 L 178 0 L 178 57 L 0 57 L 0 0 Z">
      </path>
   </svg>
   <div id="Text_cb">
      <span>선택좌석</span>
   </div>
   <svg class="n_162" viewBox="0 0 178 57">
      <path id="n_162" d="M 0 0 L 178 0 L 178 57 L 0 57 L 0 0 Z">
      </path>
   </svg>
   <svg class="n_163" viewBox="0 0 178 57">
      <path id="n_163" d="M 0 0 L 178 0 L 178 57 L 0 57 L 0 0 Z">
      </path>
   </svg>
   <svg class="n_164" viewBox="0 0 178 57">
      <path id="n_164" d="M 0 0 L 178 0 L 178 57 L 0 57 L 0 0 Z">
      </path>
   </svg>
   <div id="Text_cc">
      <span>티켓금액</span>
   </div>
   <svg class="n_165" viewBox="0 0 178 57">
      <path id="n_165" d="M 0 0 L 178 0 L 178 57 L 0 57 L 0 0 Z">
      </path>
   </svg>
   <svg class="n_166" viewBox="0 0 178 57">
      <path id="n_166" d="M 0 0 L 178 0 L 178 57 L 0 57 L 0 0 Z">
      </path>
   </svg>
   <div id="Text_cf">
      <span>취소기한</span>
   </div>
   <div id="Text_cg">
      <span>취소수수료</span>
   </div>
   <svg class="n_167" viewBox="0 0 179 56.5">
      <path id="n_167" d="M 0 0 L 179 0 L 179 56.5 L 0 56.5 L 0 0 Z">
      </path>
   </svg>
   <svg class="n_168" viewBox="0 0 288.502 57">
      <path id="n_168" d="M 0 0 L 288.501953125 0 L 288.501953125 57 L 0 57 L 0 0 Z">
      </path>
   </svg>
  <div id="n_023_10_3_1400">
   <span><?=$selectedDate?> (<?=$dayOfWeekText?>) <br/>14:00</span>
   </div>
   <div id="n_-C_11-12">
      <span><?=$selectedSeat?></span>
   </div>
   <div id="n_7000">
      <span>77,000원</span>
   </div>
   <div id="n_000">
      <span>2,000원</span>
   </div>
   <div id="n___">
      <span>0원 | 현장수령</span>
   </div>
   <div id="n_023_10_2_1700">
         <span><?=$date->format('Y년 m월 d일')?> (<?=$previousDayOfWeekText?>)</span>
   </div>
   <div id="n_030">
      <span>티켓금액의 0~30%</span>
   </div>
   <div id="n__cq">
      <span>총 결제금액</span>
   </div>
   <div id="n_9000">
      <span>79,000원</span>
   </div>
   <div id="n_301_cs">
      <svg class="n_5" viewBox="0 0 414.5 1">
         <path id="n_5" d="M 0 0 L 414.5 0">
         </path>
      </svg>
   </div>
   <div id="Text_cu">
      <span>일시</span>
   </div>
   <div id="Text_cv">
      <span>수수료</span>
   </div>
   <div id="Text_cw">
      <span>배송료</span>
   </div>
   <div id="Text_cx">
      <span>티켓수령방법</span>
   </div>
   <svg class="n_3" viewBox="0 0 338 0.295">
      <path id="n_3" d="M 0 0 L 338 0.29541015625">
      </path>
   </svg>
   <svg class="n_137">
      <rect id="n_137" rx="0" ry="0" x="0" y="0" width="338.5" height="53.9">
      </rect>
   </svg>
   <div id="n_________">
      <span>티켓현장수령은 예매시 부여되는</span><span style="color:rgba(0,102,255,1);"> "예약번호"로 <br/>관람일 당일 티켓을 수령하여 입장합니다.</span>
   </div>
   <div id="Text_da">
      <span>티켓서비스</span>
   </div>
   <svg class="n_6" viewBox="0 0 338.5 3">
      <path id="n_6" d="M 0 0 L 338.5 0">
      </path>
   </svg>

   <svg class="n_7" viewBox="0 0 338.5 1">
      <path id="n_7" d="M 0 0 L 338.5 0">
      </path>
   </svg>
   <div id="n__c">
      <span>미리보기 </span><span style="color:rgba(0,102,255,1);">></span>
   </div>
   <form id="n_327">
 <input type="radio" name="language" value="Receipt" id="Receipt" checked>
        <label for="Receipt">현장수령</label><br>
<input type="radio" name="language" value="dlivery" id="dlivery" disabled>
        <label for="dlivery">배송 (3,200)원</label><br>
</form>
 <form id="nn_327">
<input type="radio" name="language" value="Packaging" id="Packaging" disabled>
        <label for="Packaging">기본포장 (500원)</label><br>
<input type="radio" name="language" value="Special-Ivory" id="Special-Ivory" disabled>
        <label for="Special-Ivory">스페셜포장-아이보리(1000원)</label><br>
<input type="radio" name="language" value="None" id="None" checked>
        <label for="None">선택안함</label><br>
</form>
   <svg class="n_4" viewBox="0 0 553.391 3">
      <path id="n_4" d="M 0 0 L 553.390625 0">
      </path>
   </svg>
   <div id="n__dl">
      <span>예매자 확인</span>
   </div>
   <div id="n_268">
      <svg class="n_148">
         <rect id="n_148" rx="0" ry="0" x="0" y="0" width="178" height="52.955">
         </rect>
      </svg>
      <svg class="n_5_do" viewBox="0 0 553.391 1">
         <path id="n_5_do" d="M 0 0 L 553.390625 0">
         </path>
      </svg>
   </div>
   <div id="n_272">
      <svg class="n_5_dq" viewBox="0 0 556.076 1">
         <path id="n_5_dq" d="M 0 0 L 556.076171875 0">
         </path>
      </svg>
   </div>
   <div id="Text_dr">
      <span>이름</span>
   </div>
   <div id="Text_ds">
      <span><?=$username?></span>
   </div>
   <svg class="n_149">
      <rect id="n_149" rx="10" ry="10" x="0" y="0" width="125.424" height="31.605">
      </rect>
   </svg>
   <div id="n_____________">
      <span>생년월일을 정확히 입력해주세요. 가입 시 입력하신 정보와 다를 경우,<br/>본인확인이 되지 않아 예매가 불가합니다.</span>
   </div>
   <svg class="n_150">
      <rect id="n_150" rx="10" ry="10" x="0" y="0" width="73.588" height="28.727">
      </rect>
   </svg>
   <div id="SMS_____">
      <span>SMS 문자와 이메일로 예매 정보를 보내드립니다.</span>
   </div>
   <div id="n_267">
      <svg class="n_5_dy">
         <ellipse id="n_5_dy" rx="22" ry="22" cx="22" cy="22">
         </ellipse>
      </svg>
      <div id="Text_dz">
         <span>></span>
      </div>
   </div>
   <div id="n_339">
      <svg class="n_148_d">
         <rect id="n_148_d" rx="0" ry="0" x="0" y="0" width="178" height="52.955">
         </rect>
      </svg>
      <svg class="n_5_d" viewBox="0 0 553.391 1">
         <path id="n_5_d" d="M 0 0 L 553.390625 0">
         </path>
      </svg>
   </div>
   <div id="Text_d">
      <span>생년월일</span>
   </div>
   <div id="n_870201_YYMMDD_">
      <span>예) 870201 (YYMMDD) </span>
   </div>
<style>
   .small-input {
  height: 25px;
  width: 100px; /* 원하는 가로 크기로 조정하세요 */
}
.small-input {
  width: 100px; /* 가로 크기 설정 */
  font-size: 18px; /* 원하는 텍스트 크기로 조정하세요 */
}
</style>
	
<form name="birth_form" action="pay.php" method="POST" onsubmit="return check_birth();">
   <div id="n_12345">
     <span><input type="text" name="birth" class="small-input"></span>
   </div>
     <input type="submit" style="display: none;">
  </form>
  
<div id="n_10">
<span><input type="text" name="tel1" size="14" class="hi" value="<?=tel1?>"></span>

   </div>

   <div id="n_340">
      <svg class="n_148_ea">
         <rect id="n_148_ea" rx="0" ry="0" x="0" y="0" width="178" height="52.955">
         </rect>
      </svg>
      <svg class="n_5_ea" viewBox="0 0 554.576 1">
         <path id="n_5_ea" d="M 0 0 L 554.576171875 0">
         </path>
      </svg>
   </div>
   <div id="Text_ea">
      <span>연락처</span>
   </div>
     <svg class="n_332">
<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100">
  <rect id="n_332" rx="10" ry="10" x="0" y="0" width="73.588" height="28.727"></rect>
  
  <!-- 아래에 input 요소를 추가합니다. -->
  <foreignObject x="13" y="3" width="50" height="20">
    <span xmlns="http://www.w3.org/1999/xhtml">
      <input type="text" name="tel1" size="14" class="hi" value="<?=$tel1?>">
    </span>
  </foreignObject>
</svg>

   </svg>
   <svg class="n_333">
      <rect id="n_333" rx="10" ry="10" x="0" y="0" width="73.588" height="28.727">
      </rect>
   </svg>
   <svg class="n_334">
      <rect id="n_334" rx="10" ry="10" x="0" y="0" width="73.588" height="28.727">
      </rect>
   </svg>
   <div id="n__ed">
      <span>-</span>
   </div>
   <div id="n__ee">
      <span>-</span>
   </div>
   <div id="n_341">
      <svg class="n_148_eg">
         <rect id="n_148_eg" rx="0" ry="0" x="0" y="0" width="178" height="52.955">
         </rect>
      </svg>
      <svg class="n_5_eh" viewBox="0 0 555.076 1">
         <path id="n_5_eh" d="M 0 0 L 555.076171875 0">
         </path>
      </svg>
   </div>
   <div id="Text_ei">
      <span>이메일</span>
   </div>
   <svg class="n_335_ej">
      <rect id="n_335_ej" rx="10" ry="10" x="0" y="0" width="297.248" height="31.605">
      </rect>
   </svg>
   <div id="n_342">
      <svg class="n_5_el" viewBox="0 0 415 3">
         <path id="n_5_el" d="M 0 0 L 415 0">
         </path>
      </svg>
   </div>
   
    <div id="n_322">
      <svg class="n_306">
         <rect id="n_306" rx="0" ry="0" x="0" y="0" width="1012" height="89">
         </rect>
      </svg>
     
      <div id="n_303_eo">
         <div id="n__">
            <span>좌석  선택</span>
         </div>
         <div id="n_1">
            <span>01</span>
         </div>
         <div id="Text_er">
            <span>></span>
         </div>
      </div>
     
      <div id="n_304_es">
         <div id="Text_et">
            <span>가격/할인선택</span>
         </div>
         <div id="n_2">
            <span>02</span>
         </div>
         <div id="Text_ev">
            <span>></span>
         </div>
      </div>
      <div id="n_305_ew">
         <div id="Text_ex">
            <span>배송/결제</span>
         </div>
         <div id="n_3_ey">
            <span>03</span>
         </div>
      </div>
   </div>

        <style>
.hi {
  width: 50px;
  }
.hi {
  width: 50px;
  height: 25px;
  font-size: 18px;
}
</style>
   <div id="n_234">
      <span><input type="text" name="tel2" size="14" value="<?=$tel2?>" width: 50px height: 22px; class="hi"></span>
   </div>
   <div id="n_678">
      <span><input type="text" name="tel3" size="14" value="<?=$tel3?>"  width: 50px height: 22px; class="hi"></span>
   </div>
           <style>
.bye {
  width: 120px;
  }
.bye {
  width: 120px;
  height: 22px;
  font-size: 18px;
}
</style>
   <div id="n_23456789bbcom">
      <span><input type="text" name="email1" class="bye" value="<?=$email1?>">@<input type="text" name="email2" class="bye" value="<?=$email2?>"></span>
   </div>
   <div id="n_295">
      <svg class="n_5_e" viewBox="0 0 412 1">
         <path id="n_5_e" d="M 0 0 L 412 0">
         </path>
      </svg>
   </div>
   <div id="n_299">
      <svg class="n_5_fb" viewBox="0 0 412 1">
         <path id="n_5_fb" d="M 0 0 L 412 0">
         </path>
      </svg>
   </div>
   <div id="n_298">
      <svg class="n_5_fd" viewBox="0 0 412 1">
         <path id="n_5_fd" d="M 0 0 L 412 0">
         </path>
      </svg>
   </div>
   <div id="n_297">
      <svg class="n_5_ff" viewBox="0 0 412 1">
         <path id="n_5_ff" d="M 0 0 L 412 0">
         </path>
      </svg>
   </div>
   <div id="n_296">
      <svg class="n_5_fh" viewBox="0 0 412 1">
         <path id="n_5_fh" d="M 0 0 L 412 0">
         </path>
      </svg>
   </div>
   <div id="n_300_fi">
      <svg class="n_5_fj" viewBox="0 0 412 1">
         <path id="n_5_fj" d="M 0 0 L 412 0">
         </path>
      </svg>
   </div>
</div>
</body>
</html>