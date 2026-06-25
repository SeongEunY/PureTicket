<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8"/>
<meta http-equiv="X-UA-Compatible" content="IE=edge"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>마이페이지</title>
<style id="applicationStylesheet" type="text/css">
 .custom-table {
        position: absolute;
        overflow: visible;
        width: 859px;
        height: 40px;
        left: 530px;
        top: 880px;
        z-index: 1; /* 다른 요소 위에 표시 */
    }

    .pagination {
        position: absolute; /* 고정 위치 사용 */
        top: 1150px;
        left: 50%;
        z-index: 2; /* .custom-table보다 위에 표시 */
    }
   .pagination a {
        display: inline-block;
        text-decoration: none;
        color: #000;
        margin: 0 4px;
        border-radius: 5px;
        font-weight: normal;
    }

    .pagination a.active {
        color: #007BFF;
        font-weight: bold;
    }

   .mediaViewInfo {
      --web-view-name: 마이페이지 – 1;
      --web-view-id: n__1;
      --web-scale-on-resize: true;
      --web-enable-deep-linking: true;
   }
   :root {
      --web-view-ids: n__1;
   }
   * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      border: none;
     position: relative;
     
   }
   #n__1 {
      left: 50%;
     transform: translateX(-50%);
      position: absolute;
      width: 1920px;
      height: 2000px;
      overflow: hidden;
      --web-view-name: n__1;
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
   #Text_bu {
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
   #Text_bv {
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
   #Text_bw {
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
   #Text_bx {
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
   #Text_by {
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
   #Text_bz {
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
   #Text_b {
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
   #Text_ca {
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
   #Text_cb {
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
   #Pure_Ticket {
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
      top: 1342px;
   }
   #Text_cc {
      left: 330px;
      top: 1363px;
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
      top: 1342.5px;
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
      top: 1342.5px;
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
      top: 1342.5px;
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
      top: 1342px;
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
      top: 1342.5px;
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
      top: 1342px;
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
      top: 1342px;
      transform: matrix(1,0,0,1,0,0);
   }
   #Text_ce {
      left: 467px;
      top: 1363px;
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
   #Text_cf {
      left: 599px;
      top: 1363px;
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
   #n_ {
      left: 805px;
      top: 1362.5px;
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
   #Text_ch {
      left: 1080.5px;
      top: 1362.5px;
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
   #Text_ci {
      left: 1248.5px;
      top: 1362.5px;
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
   #Text_cj {
      left: 1377px;
      top: 1363px;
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
      top: 1363px;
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
   #Text_cl {
      left: 874px;
      top: 345px;
      position: absolute;
      overflow: visible;
      width: 174px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 40px;
      color: rgba(0,0,0,1);
   }
   #n_1971 {
      fill: transparent;
      stroke: rgba(158,157,157,1);
      stroke-width: 1px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_1971 {
      position: absolute;
      overflow: visible;
      width: 491px;
      height: 329px;
      left: 715px;
      top: 436px;
   }
   #n_366 {
      position: absolute;
      width: 380px;
      height: 24px;
      left: 770px;
      top: 702px;
      overflow: visible;
   }
      #n__gn {
      left: 0px;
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
      text-decoration: underline;
   }
   #n__co {
      left: 0px;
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
      text-decoration: underline;
   }
   #n__cp {
      left: 153px;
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
      text-decoration: underline;
   }
   #n__cq {
      left: 306px;
      top: 0px;
      position: absolute;
      overflow: visible;
      width: 75px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 20px;
      color: rgba(0,0,0,1);
      text-decoration: underline;
   }
   #n__ {
      left: 904px;
      top: 595px;
      position: absolute;
      overflow: visible;
      width: 113px;
      white-space: nowrap;
      text-align: center;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 26px;
      color: rgba(0,0,0,1);
   }
   #user {
      position: absolute;
      width: 109px;
      height: 109px;
      left: 906px;
      top: 473px;
      overflow: visible;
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
   #n_____222__34__123-4567-8910__ {
      left: 343px;
      top: 1473px;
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
      top: 1488px;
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
      top: 1498px;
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
   #Text_cx {
      left: 531px;
      top: 834px;
      position: absolute;
      overflow: visible;
      width: 105px;
      white-space: nowrap;
      text-align: center;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 30px;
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
      position: absolute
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
<script id="applicationScript">


function showReservationDetails(resv_num) {
    // 각 예매의 상세 정보 페이지로 이동
    window.location.href = "http://localhost/Details.php?resv_num=" + resv_num;
}


</script>
</head>
<body>
   <svg class="n_118">
      <rect id="n_118" rx="0" ry="0" x="0" y="0" width="1929" height="80">
      </rect>
   </svg>
<div id="center">
<div id="n__1">
<header>
      <?php include "header.php";?>
</header>

   <svg class="n_1">
      <rect id="n_1" rx="36.5" ry="36.5" x="0" y="0" width="821" height="73">
      </rect>
   </svg>
   <div id="Text_bv">
      <span>콘서트</span>
   </div>
   <div id="Text_bw">
      <span>뮤지컬</span>
   </div>
   <div id="Text_bx">
      <span>연극</span>
   </div>
   <div id="Text_by">
      <span>전시</span>
   </div>
   <div id="Text_bz">
      <span>행사</span>
   </div>
   <div id="Text_b">
      <span>스포츠</span>
   </div>
   <div id="Text_ca">
      <span>티켓오픈소식</span>
   </div>
   <div id="Text_cb">
      <span>이벤트</span>
   </div>
   <svg class="Search" viewBox="4 4 47.192 47.191">
      <path id="Search" d="M 50.52634811401367 47.31424331665039 L 40.41247177124023 37.20036697387695 C 43.21007537841797 33.70323181152344 44.88226318359375 29.26750373840332 44.88226318359375 24.44112777709961 C 44.88226318359375 13.15194702148438 35.73088836669922 3.999999523162842 24.44113540649414 3.999999523162842 C 13.15194797515869 3.999999523162842 4 13.15194702148438 4 24.44112777709961 C 4 35.73030853271484 13.15194797515869 44.88225555419922 24.44113540649414 44.88225555419922 C 29.26750755310059 44.88225555419922 33.70323944091797 43.2094841003418 37.20037460327148 40.41189193725586 L 47.31425094604492 50.52577590942383 C 47.75770568847656 50.96923446655273 48.33914184570312 51.19124603271484 48.92001342773438 51.19124603271484 C 49.5014533996582 51.19124603271484 50.08289337158203 50.96923446655273 50.52634811401367 50.52577590942383 C 51.41326522827148 49.6394157409668 51.41326522827148 48.20059967041016 50.52634811401367 47.31424331665039 Z M 24.44113540649414 40.33978271484375 C 15.66053295135498 40.33978271484375 8.542474746704102 33.22172927856445 8.542474746704102 24.44112777709961 C 8.542474746704102 15.6605281829834 15.66053295135498 8.542474746704102 24.44113540649414 8.542474746704102 C 33.22229766845703 8.542474746704102 40.33978652954102 15.6605281829834 40.33978652954102 24.44112777709961 C 40.33978652954102 33.22172927856445 33.22229766845703 40.33978271484375 24.44113540649414 40.33978271484375 Z">
      </path>
   </svg>
   <div id="Pure_Ticket" onclick="location.href='main2.php'" style="cursor: pointer">
      <span>Pure Ticket</span>
   </div>
   <svg class="n_336">
      <rect id="n_336" rx="0" ry="0" x="0" y="0" width="1920" height="69">
      </rect>
   </svg>
   <div id="Text_cc">
      <span>회사소개</span>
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
   <div id="Text_ce">
      <span>이용약관</span>
   </div>
   <div id="Text_cf">
      <span>개인정보처리방침</span>
   </div>
   <div id="n_">
      <span>위치기반서비스 이용약관</span>
   </div>
   <div id="Text_ch">
      <span>티켓판매안내</span>
   </div>
   <div id="Text_ci">
      <span>공지사항</span>
   </div>
   <div id="Text_cj">
      <span>고객센터</span>
   </div>
   <div id="Language">
      <span>Language</span>
   </div>
   <div id="Text_cl">
      <span>마이페이지</span>
   </div>
   <svg class="n_1971">
      <rect id="n_1971" rx="20" ry="20" x="0" y="0" width="491" height="329">
     <div id="n__">
    <span>회원</span><br/>
   <span style="font-style:normal;font-weight:bold;font-size:30px;color:rgba(0,102,255,1); left: -20px;"><?=$userid?></span>
   <span style="font-size:30px;"> 님</span>
</div>



   <img src="./img/user.png" id="user" >
      </rect>
        <div id="n_366">
      <div id="n__gn">
        <ul>
            <li><a href="member_modify_form.php">회원정보수정</a></li>
        </ul>
         
            <style>
    /* 목록 요소(<li>)의 스타일 수정 */
    #n__gn ul li {
        list-style: none; /* 목록 기호 숨기기 */
    }
</style>

      </div>
      <div id="n__cp">
         <span>비밀번호 변경</span>
      </div>
      <div id="n__cq">
         <span>회원 탈퇴</span>
      </div>
   </div>
   </svg>
   <div id="Text_cx">
      <span>예매내역</span>
   </div>


   
<style type="text/css">
  .tg  {border-collapse:collapse;border-spacing:0;}
  .tg td{border-color:#c4c4c4;border-style:solid;border-width:1px;font-family:Arial, sans-serif;font-size:14px;
    overflow:hidden;padding:10px 5px;word-break:normal;}
  .tg th{border-color:#c4c4c4;border-style:solid;border-width:1px;font-family:Arial, sans-serif;font-size:14px;
    font-weight:normal;overflow:hidden;padding:10px 5px;word-break:normal;}
  .tg .tg-nw0b{background-color:#e1f2fe;border-color:#c4c4c4;font-weight:bold;text-align:center;vertical-align:top}
  .tg .tg-c3ow{border-color:#c4c4c4;text-align:center;vertical-align:top}
  .tg .tg-0pky{border-color:#c4c4c4;text-align:center;vertical-align:top}
  .tg {border:1}
</style>

<?php
$con = mysqli_connect("localhost", "root", "", "pureticket");
if (!$con) {
    die("데이터베이스 연결에 실패했습니다: " . mysqli_connect_error());
}

// 페이지 당 레코드 수 정의
$recordsPerPage = 5;

// URL 매개변수에서 현재 페이지 번호 가져오기
$page = isset($_GET['page']) ? $_GET['page'] : 1;

// 현재 페이지의 시작 레코드 계산
$startFrom = ($page - 1) * $recordsPerPage;

// 예약 데이터 가져오기
$sql = "SELECT * FROM resv WHERE member_id='$userid' ORDER BY resv_num DESC LIMIT $startFrom, $recordsPerPage";
$result = mysqli_query($con, $sql);

if (!$result) {
    die("데이터베이스 쿼리 오류: " . mysqli_error($con));
}
?>

<table class="tg custom-table">
    <thead>
        <tr>
            <th class="tg-nw0b">예매일</th>
            <th class="tg-nw0b">예약번호</th>
            <th class="tg-nw0b">공연명</th>
            <th class="tg-nw0b">공연날짜</th>
            <th class="tg-nw0b">매수</th>
            <th class="tg-nw0b">취소가능일</th>
            <th class="tg-nw0b">현재상태</th>
        </tr>
    </thead>
    <tbody>
        <?php
        while ($row = mysqli_fetch_assoc($result)) {
            $resv_num = $row["resv_num"];
            $resv_date = $row["resv_date"];
         
          $formatted_date = date("Y-m-d", strtotime($resv_date));

            $show_date = $row["show_date"];
            $resv_count = $row["resv_count"];
            $resv_state = $row["resv_state"];
         $db_show_num = $row["show_num"];

            // 날짜 처리 추가
            $modified_date = date("Y-m-d", strtotime($show_date . " -1 day"));
         
         
         $sql2 = "SELECT * FROM shows where show_num='$db_show_num'";
         $result2 = mysqli_query($con, $sql2);
         $row2 = mysqli_fetch_assoc($result2);
         $show_name=$row2["show_name"];
      
      
        ?>
            <tr>
                <td class="tg-c3ow"><?=$formatted_date?></td>
                <td class="tg-c3ow"><?=$resv_num?></td>
                <td class="tg-c3ow"><?=$show_name?></td>
                <td class="tg-c3ow"><?=$show_date?></td>
                <td class="tg-c3ow"><?=$resv_count?></td>
                <td class="tg-c3ow"><?=$modified_date?></td>
                <td class="tg-0pky centered-cell">
    <span style="display: flex;">
        &nbsp;&nbsp; 예매 &nbsp; 
        <img src="./img/상세버튼.png" 
             style="cursor: pointer; width:45px; height: 20px; margin-left: 5px;" 
             onclick="showReservationDetails(<?=$resv_num?>)">
    </span>
</td>

            </tr>
        <?php
        }
        ?>
    </tbody>
</table>
<?php
// 전체 페이지 수 계산
$totalPages = ceil(mysqli_num_rows(mysqli_query($con, "SELECT * FROM resv WHERE member_id='$userid'")) / $recordsPerPage);
?>
<div class='pagination'>
    <?php
    for ($i = 1; $i <= $totalPages; $i++) {
        $activeClass = ($i == $page) ? 'active' : '';
        echo "<a href='?page=$i' class='$activeClass'>$i</a> ";
    }
    ?>
</div>
<?php
mysqli_close($con);
?>
</div>
</div>
</body>
</html>