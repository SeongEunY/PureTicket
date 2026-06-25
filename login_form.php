<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8"/>
<meta http-equiv="X-UA-Compatible" content="IE=edge"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>로그인</title>
<style id="applicationStylesheet" type="text/css">
   .mediaViewInfo {
      --web-view-name: 로그인;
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
      height: 2000px;
      overflow: hidden;
      --web-view-name: 로그인;
      --web-view-id: n_;
      --web-scale-on-resize: true;
      --web-enable-deep-linking: true;
   }
   .n_118 {
      width: 100%; /* 가로 폭을 페이지에 꽉 차게 조정 */
      height: 80px;
      position: absolute;
      top: 216px;
      left: 0;
    }

    #n_118 {
      fill: rgba(123, 198, 249, 0.702);
      width: 100%; /* SVG 요소의 가로 폭도 100%로 조절 */
      height: 80px;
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
      text-decoration: none;
   }
   #Text_bn {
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
      text-decoration: none;
   }
   #Text_bo {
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
      text-decoration: none;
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
      text-decoration: none;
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
      text-decoration: none;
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
      text-decoration: none;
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
      text-decoration: none;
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
      text-decoration: none;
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
      text-decoration: none;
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
      text-decoration: none;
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
      text-decoration: none;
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
      width: 634px;
      height: 92px;
      left: 587px;
      top: 528px;
   }
   #n_124 {
      fill: rgba(255,255,255,1);
      stroke: rgba(110,110,110,1);
      stroke-width: 1px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_124 {
      position: absolute;
      overflow: visible;
      width: 634px;
      height: 92px;
      left: 587px;
      top: 637px;
   }
   #login_btn {
      left: 1240px;
      top: 500px;
      position: absolute;
      overflow: visible;
      white-space: nowrap;
   }
   #Text_b {
      left: 631px;
      top: 564px;
      position: absolute;
      overflow: visible;
      width: 53px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 20px;
      color: rgba(110,110,110,1);
   }
   #Text_ca {
      left: 631px;
      top: 673px;
      position: absolute;
      overflow: visible;
      width: 70px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 20px;
      color: rgba(112,112,112,1);
   }
   #n_ {
      left: 636px;
      top: 765px;
      position: absolute;
      overflow: visible;
      width: 92px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 20px;
      color: rgba(112,112,112,1);
   }
   #n__b {
      left: 812px;
      top: 765px;
      position: absolute;
      overflow: visible;
      width: 92px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 20px;
      color: rgba(112,112,112,1);
   }
   #n_1_b {
      fill: transparent;
      stroke: rgba(110,110,110,1);
      stroke-width: 0.699999988079071px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_1_b {
      overflow: visible;
      position: absolute;
      width: 1003px;
      height: 0.7px;
      left: 458.5px;
      top: 993.5px;
      transform: matrix(1,0,0,1,0,0);
   }
   #n__ca {
      left: 684px;
      top: 1014px;
      position: absolute;
      overflow: visible;
      width: 83px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 18px;
      color: rgba(112,112,112,1);
   }
   #Text_cb {
      left: 1157px;
      top: 1014px;
      position: absolute;
      overflow: visible;
      width: 63px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 18px;
      color: rgba(112,112,112,1);
   }
   #n__cb {
      left: 911px;
      top: 1014px;
      position: absolute;
      overflow: visible;
      width: 99px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 18px;
      color: rgba(112,112,112,1);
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
      top: 1316px;
   }
   #Text_cc {
      left: 330px;
      top: 1337px;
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
      top: 1447px;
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
      top: 1462px;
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
      top: 1472px;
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
      top: 1316.5px;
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
      top: 1316.5px;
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
      top: 1316.5px;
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
      top: 1316px;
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
      top: 1316.5px;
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
      top: 1316px;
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
      top: 1316px;
      transform: matrix(1,0,0,1,0,0);
   }
   #Text_cm {
      left: 467px;
      top: 1337px;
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
   #Text_cn {
      left: 599px;
      top: 1337px;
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
   #n__co {
      left: 805px;
      top: 1336.5px;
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
   #Text_cp {
      left: 1080.5px;
      top: 1336.5px;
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
   #Text_cq {
      left: 1248.5px;
      top: 1336.5px;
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
   #Text_cr {
      left: 1377px;
      top: 1337px;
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
      top: 1337px;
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
   a {
      text-decoration: none;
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
   .center {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    width: 100%;
    height: 100%;
   }
      #Text_b input {
      height: 25px;
      width: 100px;
      font-size: 18px;
   }

   #Text_ca input {
      height: 25px;
      width: 100px;
      font-size: 18px;
   }

<?
   function check_input()
{
    if (!document.login_form.id.value)
    {
        alert("아이디를 입력하세요");    
        document.login_form.id.focus();
        return;
    }

    if (!document.login_form.pass.value)
    {
        alert("비밀번호를 입력하세요");    
        document.login_form.pass.focus();
        return;
    }
    document.login_form.submit();
}?>



</style>
<script id="applicationScript"></script>
<script type="text/javascript" src="./js/login.js"></script>

</head>

<body>
   <svg class="n_118">
      <rect id="n_118" rx="0" ry="0" x="0" y="0" width="1929" height="80">
      </rect>
   </svg>
<div id="center">
<div id="Artboard">
<header>
    <?php include "header.php";?>
</header>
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
   <svg class="n_123">
      <rect id="n_123" rx="46" ry="46" x="0" y="0" width="634" height="92">
      </rect>
   </svg>
   <svg class="n_124">
      <rect id="n_124" rx="46" ry="46" x="0" y="0" width="634" height="92">
      </rect>
   </svg>
   <div id="login_form">
   <form  name="login_form" method="post" action="login.php">      
         <div id="login_btn">
            <a href="#"><img src="./img/로그인버튼.png" onclick="check_input()"></a>
         </div>
<div id="Text_b">
    <input type="text" name="id" placeholder="아이디" style="width: 300px;">
</div>

<div id="Text_ca">
    <input type="password" id="pass" name="pass" placeholder="비밀번호" style="width: 300px;">
</div>

   </form>
   <div id="n_"> <!--체크박스-->
      <input style="zoom:1.5;" type="checkbox" name="autolog">
      <span>자동 로그인</span>
   </div>
   <div id="n__b">
      <input style="zoom:1.5;" type="checkbox" name="idsave">
      <span>아이디 저장</span>
   </div>
   <svg class="n_1_b" viewBox="0 0 1003 0.699999988079071">
      <path id="n_1_b" d="M 0 0 L 1003 0">
      </path>
   </svg>
   <div id="n__ca">
      <span>아이디 찾기</span>
   </div>
   <div id="Text_cb">
      <span>회원가입</span>
   </div>
   <div id="n__cb">
      <span>비밀번호 찾기</span>
   </div>
   <svg class="n_336">
      <rect id="n_336" rx="0" ry="0" x="0" y="0" width="1920" height="69">
      </rect>
   </svg>
   <div id="Text_cc">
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
   <div id="Text_cm">
      <span>이용약관</span>
   </div>
   <div id="Text_cn">
      <span>개인정보처리방침</span>
   </div>
   <div id="n__co">
      <span>위치기반서비스 이용약관</span>
   </div>
   <div id="Text_cp">
      <span>티켓판매안내</span>
   </div>
   <div id="Text_cq">
      <span>공지사항</span>
   </div>
   <div id="Text_cr">
      <span>고객센터</span>
   </div>
   <div id="Language">
      <span>Language</span>
   </div>
</div>
</div>
</body>
</html>