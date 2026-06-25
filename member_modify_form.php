<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8"/>
<meta http-equiv="X-UA-Compatible" content="IE=edge"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>회원정보수정</title>
<style id="applicationStylesheet" type="text/css">
   .mediaViewInfo {
      --web-view-name: 회원정보수정;
      --web-view-id: Artboard;
      --web-scale-on-resize: true;
      --web-enable-deep-linking: true;
   }
   :root {
      --web-view-ids: Artboard;
   }
   * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      border: none;
   }
   #Artboard {
      left: 50%;
     transform: translateX(-50%);
      position: absolute;
      width: 1920px;
      height: 2500px;
      overflow: hidden;
      --web-view-name: Artboard;
      --web-view-id: n_;
      --web-scale-on-resize: true;
      --web-enable-deep-linking: true;
   }
   #Text {
      left: 1425px;
      top: 12px;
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
   #Text_bm {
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
   #Pure_Tiket {
      left: 106px;
      top: 80px;
      position: absolute;
      overflow: visible;
      width: 361px;
      white-space: nowrap;
      text-align: left;
      font-family: The Jamsil 5;
      font-style: normal;
      font-weight: bold;
      font-size: 70px;
      color: rgba(123,198,249,1);
   }
   #n_127 {
      fill: rgba(255,255,255,1);
      stroke: rgba(112,112,112,1);
      stroke-width: 1px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_127 {
      position: absolute;
      overflow: visible;
      width: 26px;
      height: 28px;
      left: 546px;
      top: 1153px;
   }
   #n_130 {
      fill: rgba(255,255,255,1);
      stroke: rgba(112,112,112,1);
      stroke-width: 1px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_130 {
      position: absolute;
      overflow: visible;
      width: 26px;
      height: 28px;
      left: 546px;
      top: 1211px;
   }
   #n_ {
      left: 879px;
      top: 212px;
      position: absolute;
      overflow: visible;
      width: 164px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 30px;
      color: rgba(0,0,0,1);
   }
   #n_376 {
      position: absolute;
      width: 828.742px;
      height: 32.5px;
      left: 546px;
      top: 776px;
      overflow: visible;
   }
   #Text_bt {
      left: 0.5px;
      top: 0px;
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
   #n_5 {
      fill: transparent;
      stroke: rgba(112,112,112,1);
      stroke-width: 0.699999988079071px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_5 {
      overflow: visible;
      position: absolute;
      width: 828.742px;
      height: 0.7px;
      left: 0px;
      top: 32.5px;
      transform: matrix(1,0,0,1,0,0);
   }
   #n_373 {
      position: absolute;
      width: 828.742px;
      height: 32.5px;
      left: 546px;
      top: 481px;
      overflow: visible;
   }
   #Text_bw {
      left: 0.5px;
      top: 0px;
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
   #n_1 {
      fill: transparent;
      stroke: rgba(112,112,112,1);
      stroke-width: 0.699999988079071px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_1 {
      overflow: visible;
      position: absolute;
      width: 828.742px;
      height: 0.7px;
      left: 0px;
      top: 32.5px;
      transform: matrix(1,0,0,1,0,0);
   }
   #n_20___ {
      left: 198.5px;
      top: 0px;
      position: absolute;
      overflow: visible;
      width: 155px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: lighter;
      font-size: 20px;
      color: rgba(112,112,112,1);
   }
   #n_374 {
      position: absolute;
      width: 828.742px;
      height: 32.5px;
      left: 546px;
      top: 565px;
      overflow: visible;
   }
   #Text_b {
      left: 0.5px;
      top: 0px;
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
   #n_2 {
      fill: transparent;
      stroke: rgba(112,112,112,1);
      stroke-width: 0.699999988079071px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_2 {
      overflow: visible;
      position: absolute;
      width: 828.742px;
      height: 0.7px;
      left: 0px;
      top: 32.5px;
      transform: matrix(1,0,0,1,0,0);
   }
   #n_12___ {
      left: 198.5px;
      top: 0px;
      position: absolute;
      overflow: visible;
      width: 226px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: lighter;
      font-size: 20px;
      color: rgba(112,112,112,1);
   }
   #n_375 {
      position: absolute;
      width: 828.742px;
      height: 32.5px;
      left: 546px;
      top: 649px;
      overflow: visible;
   }
   #n__b {
      left: 0.5px;
      top: 0px;
      position: absolute;
      overflow: visible;
      width: 110px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 20px;
      color: rgba(0,0,0,1);
   }
   #n_3 {
      fill: transparent;
      stroke: rgba(112,112,112,1);
      stroke-width: 0.699999988079071px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_3 {
      overflow: visible;
      position: absolute;
      width: 828.742px;
      height: 0.7px;
      left: 0px;
      top: 32.5px;
      transform: matrix(1,0,0,1,0,0);
   }
   #n_12____b {
      left: 198.5px;
      top: 0px;
      position: absolute;
      overflow: visible;
      width: 226px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: lighter;
      font-size: 20px;
      color: rgba(112,112,112,1);
   }
   #n_377 {
      position: absolute;
      width: 828.742px;
      height: 32.5px;
      left: 546px;
      top: 851px;
      overflow: visible;
   }
   #Text_ca {
      left: 0.5px;
      top: 0px;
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
   #n_6 {
      fill: transparent;
      stroke: rgba(112,112,112,1);
      stroke-width: 0.699999988079071px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_6 {
      overflow: visible;
      position: absolute;
      width: 828.742px;
      height: 0.7px;
      left: 0px;
      top: 32.5px;
      transform: matrix(1,0,0,1,0,0);
   }
   #Text_cb {
      left: 390.5px;
      top: 0px;
      position: absolute;
      overflow: visible;
      width: 19px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: lighter;
      font-size: 20px;
      color: rgba(112,112,112,1);
   }
   #n_379 {
      position: absolute;
      width: 828.742px;
      height: 32.5px;
      left: 546px;
      top: 1001px;
      overflow: visible;
   }
   #Text_cp {
      left: 0.5px;
      top: 0px;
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
   #n_130_cd {
      fill: transparent;
      stroke: rgba(112,112,112,1);
      stroke-width: 0.699999988079071px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_130_cd {
      overflow: visible;
      position: absolute;
      width: 828.742px;
      height: 0.7px;
      left: 0px;
      top: 32.5px;
      transform: matrix(1,0,0,1,0,0);
   }
   #n_000-01-01 {
      left: 198.5px;
      top: 0px;
      position: absolute;
      overflow: visible;
      width: 105px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: lighter;
      font-size: 20px;
      color: rgba(112,112,112,1);
   }
   #n_381 {
      position: absolute;
      width: 828.742px;
      height: 32.5px;
      left: 546px;
      top: 926px;
      overflow: visible;
   }
   #n_4 {
      fill: transparent;
      stroke: rgba(112,112,112,1);
      stroke-width: 0.699999988079071px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_4 {
      overflow: visible;
      position: absolute;
      width: 828.742px;
      height: 0.7px;
      left: 0px;
      top: 32.5px;
      transform: matrix(1,0,0,1,0,0);
   }
   #n_380 {
      position: absolute;
      width: 330px;
      height: 24px;
      left: 0.5px;
      top: 0px;
      overflow: visible;
   }
   #Text_ci {
      left: 0px;
      top: 0px;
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
   #n_10_1234_5678 {
      left: 198px;
      top: 0px;
      position: absolute;
      overflow: visible;
      width: 133px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: lighter;
      font-size: 20px;
      color: rgba(112,112,112,1);
   }
   #SMS_______ {
      left:550px;
      top: 1100px;
      position: absolute;
      overflow: visible;
      width: 447px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 20px;
      color: rgba(0,0,0,1);
   }
   #n_4_ {
      left:550px;
      top: 1213px;
      position: absolute;
      overflow: visible;
      width: 137px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 20px;
      color: rgba(0,0,0,1);
   }
   #n_14________ {
      left: 546px;
      top: 1271px;
      position: absolute;
      overflow: visible;
      width: 657px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 20px;
      color: rgba(0,0,0,1);
   }
   #n_131 {
      fill: rgba(123,198,249,0.502);
      stroke: rgba(255,255,255,1);
      stroke-width: 1px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_131 {
      position: absolute;
      overflow: visible;
      width: 829px;
      height: 64px;
      left: 546px;
      top: 1364px;
   }
   #Text_co {
      left:620px;
      top: 1200px;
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
   #Text_cc {
      left:1000px;
      top: 1200px;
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
   #n_7 {
      fill: transparent;
      stroke: rgba(112,112,112,1);
      stroke-width: 0.699999988079071px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_7 {
      overflow: visible;
      position: absolute;
      width: 1920px;
      height: 0.7px;
      left: 0.5px;
      top: 297.5px;
      transform: matrix(1,0,0,1,0,0);
   }
   #n_336 {
      fill: rgba(255,255,255,1);
      stroke: rgba(143,146,151,1);
      stroke-width: 1px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_336 {
      position: absolute;
      overflow: visible;
      width: 1920px;
      height: 69px;
      left: 0px;
      top: 1570px;
   }
   #Text_cr {
      left: 330px;
      top: 1591px;
      position: absolute;
      overflow: visible;
      width: 81px;
      white-space: nowrap;
      line-height: 32px;
      margin-top: -4.5px;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: lighter;
      font-size: 23px;
      color: rgba(0,0,0,1);
   }
   #n_____222__34__123-4567-8910__ {
      left: 343px;
      top: 1701px;
      position: absolute;
      overflow: visible;
      width: 378px;
      height: 184px;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 18px;
      color: rgba(0,0,0,1);
   }
   #n___1234-1234_1234-1234__02-12 {
      left: 809px;
      top: 1716px;
      position: absolute;
      overflow: visible;
      width: 379px;
      height: 184px;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 18px;
      color: rgba(0,0,0,1);
   }
   #n____1234-1234_1234-1234__02-1 {
      left: 1224px;
      top: 1726px;
      position: absolute;
      overflow: visible;
      width: 385px;
      height: 174px;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 18px;
      color: rgba(0,0,0,1);
   }
   #n_12 {
      fill: transparent;
      stroke: rgba(143,146,151,1);
      stroke-width: 1px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_12 {
      overflow: visible;
      position: absolute;
      width: 1px;
      height: 69px;
      left: 438.5px;
      top: 1570.5px;
      transform: matrix(1,0,0,1,0,0);
   }
   #n_13 {
      fill: transparent;
      stroke: rgba(143,146,151,1);
      stroke-width: 1px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_13 {
      overflow: visible;
      position: absolute;
      width: 1px;
      height: 69px;
      left: 575.5px;
      top: 1570.5px;
      transform: matrix(1,0,0,1,0,0);
   }
   #n_14 {
      fill: transparent;
      stroke: rgba(143,146,151,1);
      stroke-width: 1px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_14 {
      overflow: visible;
      position: absolute;
      width: 1px;
      height: 69px;
      left: 781.5px;
      top: 1570.5px;
      transform: matrix(1,0,0,1,0,0);
   }
   #n_15 {
      fill: transparent;
      stroke: rgba(143,146,151,1);
      stroke-width: 1px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_15 {
      overflow: visible;
      position: absolute;
      width: 1px;
      height: 69px;
      left: 1052px;
      top: 1570px;
      transform: matrix(1,0,0,1,0,0);
   }
   #n_16 {
      fill: transparent;
      stroke: rgba(143,146,151,1);
      stroke-width: 1px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_16 {
      overflow: visible;
      position: absolute;
      width: 1px;
      height: 69px;
      left: 1224px;
      top: 1570.5px;
      transform: matrix(1,0,0,1,0,0);
   }
   #n_17 {
      fill: transparent;
      stroke: rgba(143,146,151,1);
      stroke-width: 1px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_17 {
      overflow: visible;
      position: absolute;
      width: 1px;
      height: 69px;
      left: 1348.5px;
      top: 1570px;
      transform: matrix(1,0,0,1,0,0);
   }
   #n_18 {
      fill: transparent;
      stroke: rgba(143,146,151,1);
      stroke-width: 1px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_18 {
      overflow: visible;
      position: absolute;
      width: 1px;
      height: 69px;
      left: 1485.5px;
      top: 1570px;
      transform: matrix(1,0,0,1,0,0);
   }
   #Text_c {
      left: 467px;
      top: 1591px;
      position: absolute;
      overflow: visible;
      width: 81px;
      white-space: nowrap;
      line-height: 32px;
      margin-top: -4.5px;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: lighter;
      font-size: 23px;
      color: rgba(0,0,0,1);
   }
   #Text_da {
      left: 599px;
      top: 1591px;
      position: absolute;
      overflow: visible;
      width: 160px;
      white-space: nowrap;
      line-height: 32px;
      margin-top: -4.5px;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: lighter;
      font-size: 23px;
      color: rgba(0,0,0,1);
   }
   #n__c {
      left: 805px;
      top: 1590.5px;
      position: absolute;
      overflow: visible;
      width: 225px;
      white-space: nowrap;
      line-height: 32px;
      margin-top: -4.5px;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: lighter;
      font-size: 23px;
      color: rgba(0,0,0,1);
   }
   #Text_db {
      left: 1080.5px;
      top: 1590.5px;
      position: absolute;
      overflow: visible;
      width: 120px;
      white-space: nowrap;
      line-height: 32px;
      margin-top: -4.5px;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: lighter;
      font-size: 23px;
      color: rgba(0,0,0,1);
   }
   #Text_dc {
      left: 1248.5px;
      top: 1590.5px;
      position: absolute;
      overflow: visible;
      width: 81px;
      white-space: nowrap;
      line-height: 32px;
      margin-top: -4.5px;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: lighter;
      font-size: 23px;
      color: rgba(0,0,0,1);
   }
   #Text_dd {
      left: 1377px;
      top: 1591px;
      position: absolute;
      overflow: visible;
      width: 81px;
      white-space: nowrap;
      line-height: 32px;
      margin-top: -4.5px;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: lighter;
      font-size: 23px;
      color: rgba(0,0,0,1);
   }
   #Language {
      left: 1509px;
      top: 1591px;
      position: absolute;
      overflow: visible;
      width: 101px;
      white-space: nowrap;
      line-height: 32px;
      margin-top: -4.5px;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: lighter;
      font-size: 23px;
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
</style>
<script id="applicationScript">
var Application = {};
window.application = new Application();
   function check_input()
   {
      if (!document.member_form.id.value) {
          alert("아이디를 입력하세요!");    
          document.member_form.id.focus();
          return;
      }

      if (!document.member_form.pass.value) {
          alert("비밀번호를 입력하세요!");    
          document.member_form.pass.focus();
          return;
      }

      if (!document.member_form.pass_confirm.value) {
          alert("비밀번호 확인을 입력하세요!");    
          document.member_form.pass_confirm.focus();
          return;
      }
     
     if (!document.member_form.name.value) {
          alert("이름을 입력하세요!");    
          document.member_form.name.focus();
          return;
      }

     if (!document.member_form.email1.value) {
          alert("이메일 주소를 입력하세요!");    
          document.member_form.email1.focus();
          return;
      }


     if (!document.member_form.email2.value) {
          alert("이메일 주소를 입력하세요!");    
          document.member_form.email2.focus();
          return;
      }
     
     if (!document.member_form.tel1.value) {
          alert("전화번호를 입력하세요.");    
          document.member_form.tel1.focus();
          return;
      }

     if (!document.member_form.tel2.value) {
        alert("전화번호를 입력하세요!");
        document.member_form.tel2.focus();
        return;
     }
     
     if (!document.member_form.tel3.value) {
        alert("전화번호를 입력하세요!");
        document.member_form.tel3.focus();
        return;
     }

     if (!document.member_form.birth.value) {
        alert("생년월일을 입력하세요!");
        document.member_form.birth.focus();
        return;
     }

     
     if (document.member_form.pass.value != 
          document.member_form.pass_confirm.value) {
          alert("비밀번호가 일치하지 않습니다.\n다시 입력해 주세요!");
          document.member_form.pass.focus();
          document.member_form.pass.select();
          return;
      }

      document.member_form.submit();
   }

   function check_id() 
   {
        window.open("member_check_id.php?id=" + document.member_form.id.value,
        "IDcheck","left=700,top=300,width=350,height=200,scrollbars=no,resizable=yes");
   }

</script>
</head>
<body>
<div id="center">
<div id="Artboard">
<header>
    <?php include "header.php";?>
</header>
<?php    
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
   <div id="Pure_Tiket" onclick="location.href='main2.php'" style="cursor: pointer">
      <span>Pure Ticket</span>
   </div>
   <form  name="member_form" method="post" action="member_modify.php?id=<?=$userid?>">
   <div id="n_">
      <span>회원정보수정</span>
   </div>
   <div id="n_376">
      <div id="Text_bt">
         <span>이름</span>
         &nbsp;<input type="text" name="name" value="<?=$name?>" style="height: 25px; width: 250px; font-size: 18px;">
      </div>
      <svg class="n_5" viewBox="0 0 828.742 0.699999988079071">
         <path id="n_5" d="M 0 0 L 828.74169921875 0">
         </path>
      </svg>
   </div>
   <div id="n_373">
      <div id="Text_bw">
         <span>아이디</span>
         &nbsp;<input type="text" name="id" value="<?=$userid?>" style="height: 25px; width: 250px; font-size: 18px;">
      </div>
                  <div class="clear"></div>
      <svg class="n_1" viewBox="0 0 828.742 0.699999988079071">
         <path id="n_1" d="M 0 0 L 828.74169921875 0">
         </path>
      </svg>
      <div id="n_20___">
      </div>
   </div>
   <div id="n_374">
      <div id="Text_b">
         <span>비밀번호</span>
         &nbsp;<input type="password" name="pass" value="<?=$pass?>" style="height: 25px; width: 250px; font-size: 18px;">
      </div>
      <svg class="n_2" viewBox="0 0 828.742 0.699999988079071">
         <path id="n_2" d="M 0 0 L 828.74169921875 0">
         </path>
      </svg>
      <div id="n_12___">

      </div>
   </div>
   <div id="n_375">
      <div id="n__b">
         <span>비밀번호 확인</span>
         &nbsp;<input type="password" name="pass_confirm" value="<?=$pass?>" style="height: 25px; width: 250px; font-size: 18px;">
      </div>
      <svg class="n_3" viewBox="0 0 828.742 0.699999988079071">
         <path id="n_3" d="M 0 0 L 828.74169921875 0">
         </path>
      </svg>
      <div id="n_12____b">
      </div>
   </div>
   <div id="n_377">
      <div id="Text_ca">
      <div class="form email">
         <span>이메일</span>
         &nbsp;<input type="text" name="email1" value="<?=$email1?>" style="height: 25px; width: 150px; font-size: 18px;">@
         <input type="text" name="email2" value="<?=$email2?>" style="height: 25px; width: 150px; font-size: 18px;">
      </div>
      </div>
      <svg class="n_6" viewBox="0 0 828.742 0.699999988079071">
         <path id="n_6" d="M 0 0 L 828.74169921875 0">
         </path>
      </svg>
      <div id="Text_cb">
      </div>
   </div>
   <div id="n_379">
      <div id="Text_cp">
         <span>생년월일</span>
         &nbsp;<input type="date" name="birth" value="<?=$birth?>" style="height: 25px; width: 250px; font-size: 18px;">
      </div>
      <svg class="n_130_cd" viewBox="0 0 828.742 0.699999988079071">
         <path id="n_130_cd" d="M 0 0 L 828.74169921875 0">
         </path>
      </svg>
      <div id="n_000-01-01">
         
      </div>
   </div>
   <div id="n_381">
      <svg class="n_4" viewBox="0 0 828.742 0.699999988079071">
         <path id="n_4" d="M 0 0 L 828.74169921875 0">
         </path>
      </svg>
      <div id="n_380">
         <div id="Text_ci">
         <div class="form tel">
            <span>전화번호</span>
                  &nbsp;<input type="text" name="tel1" value="<?=$tel1?>"  style="height: 25px; width: 130px; font-size: 18px;">-
                  &nbsp;<input type="text" name="tel2" value="<?=$tel2?>"  style="height: 25px; width: 130px; font-size: 18px;">-
                  &nbsp;<input type="text" name="tel3" value="<?=$tel3?>"  style="height: 25px; width: 130px; font-size: 18px;">       
         </div>
         </div>
         <div id="n_10_1234_5678">
         </div>
      </div>
   </div>
      <style>
    /* 체크 박스의 크기 조정 */
    input[type="checkbox"] {
        transform: scale(1.5); /* 크기 조정 여부에 따라 값 조절 */
    }
</style>
   <div id="SMS_______">
   <input type="checkbox" name="event_agree" value="ag" id="event_agree_checkbox">
   <span>SMS, 이메일로 상품 및 이벤트 정보를 받겠습니다. (선택)</span>
   </div>


   <div id="Text_co">
   <img id="reset_button" style="cursor:pointer left: 600px; top: 910px; width: 318px; height: 60px;" src="./img/취소버튼1.png"
      onclick="location.href='main2.php'" style="position: absolute; ">
   </div>
   <div id="Text_cc">
   <img style="cursor:pointer left: 600px; top: 910px; width: 318px; height: 58px;" src="./img/수정버튼.png" 
      onclick="check_input()" style="position: absolute;">
   </div>
   
   <svg class="n_7" viewBox="0 0 1920 0.699999988079071">
      <path id="n_7" d="M 0 0 L 1920 0">
      </path>
   </svg>
   <svg class="n_336">
      <rect id="n_336" rx="0" ry="0" x="0" y="0" width="1920" height="69">
      </rect>
   </svg>
</form>
   <div id="Text_cr">
      <span>회사소개</span>
   </div>
   <div id="n_____222__34__123-4567-8910__">
      <span><br/>(주)퓨어티켓<br/>서울특별시 강남구 테헤란로 222, 도원빌딩 3층,4층<br/>사업자등록번호 123-4567-8910 사업자정보확인<br/>통신판매업신고 1111-11111<br/>호스팅서비스제공자 (주)퓨어티켓｜대표이사 고끝낙</span><br/>
   </div>
   <div id="n___1234-1234_1234-1234__02-12">
      <span><br/>고객센터<br/>투어 1234-1234｜티켓 1234-1234<br/>팩스 02-123-1234｜이메일 ICT@puretiket.com<br/>티켓 1:1문의</span><br/>
   </div>
   <div id="n____1234-1234_1234-1234__02-1">
      <span>전자금융거래 분쟁처리 담당<br/>투어 1234-1234｜티켓 1234-1234<br/>팩스 02-123-1234｜이메일 ICT@puretiket.com<br/>개인정보보호책임자  ICT@puretiket.com</span><br/>
   </div>
   <svg class="n_12" viewBox="0 0 1 69">
      <path id="n_12" d="M 0 0 L 0 69">
      </path>
   </svg>
   <svg class="n_13" viewBox="0 0 1 69">
      <path id="n_13" d="M 0 0 L 0 69">
      </path>
   </svg>
   <svg class="n_14" viewBox="0 0 1 69">
      <path id="n_14" d="M 0 0 L 0 69">
      </path>
   </svg>
   <svg class="n_15" viewBox="0 0 1 69">
      <path id="n_15" d="M 0 0 L 0 69">
      </path>
   </svg>
   <svg class="n_16" viewBox="0 0 1 69">
      <path id="n_16" d="M 0 0 L 0 69">
      </path>
   </svg>
   <svg class="n_17" viewBox="0 0 1 69">
      <path id="n_17" d="M 0 0 L 0 69">
      </path>
   </svg>
   <svg class="n_18" viewBox="0 0 1 69">
      <path id="n_18" d="M 0 0 L 0 69">
      </path>
   </svg>
   <div id="Text_c">
      <span>이용약관</span>
   </div>
   <div id="Text_da">
      <span>개인정보처리방침</span>
   </div>
   <div id="n__c">
      <span>위치기반서비스 이용약관</span>
   </div>
   <div id="Text_db">
      <span>티켓판매안내</span>
   </div>
   <div id="Text_dc">
      <span>공지사항</span>
   </div>
   <div id="Text_dd">
      <span>고객센터</span>
   </div>
   <div id="Language">
      <span>Language</span>
   </div>
</div>
</div>
</body>
</html>