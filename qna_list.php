<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8"/>
<meta http-equiv="X-UA-Compatible" content="IE=edge"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Q&A 목록</title>
<link rel="stylesheet" type="text/css" href="./css/board.css">
<style id="applicationStylesheet" type="text/css">
      
#centered-container {
    display: flex;
    justify-content: center;
    align-items: center;
    /* flex-wrap: wrap; */ /* 필요에 따라 사용 여부 결정 */
}

/* 내부 요소에 margin: auto; 설정 */
#board_box, .n_1963, .n_1965, .n_1966, #Text_db {
    margin: auto;
}

#board_list li {
    display: flex;
    justify-content: space-between;
    padding: 5px 0;
}

#board_list .col1,
#board_list .col2,
#board_list .col3,
#board_list .col4 {
    flex: 1;
    padding: 5px;
    text-align: center;
}

#board_list .col2 {
    flex: 3;
}
    #board_box {
        position: absolute; /* 다른 위치로 이동시키기 위해 절대 위치 설정 */
        top: 570px; /* 원하는 위치의 상단 여백 (픽셀) */
        left: 765px; /* 원하는 위치의 왼쪽 여백 (픽셀) */
    }
   
   .mediaViewInfo {
      --web-view-name: Q&A 목록 – 1;
      --web-view-id: QA___1;
      --web-scale-on-resize: true;
      --web-enable-deep-linking: true;
   }
   :root {
      --web-view-ids: QA___1;
   }
   * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      border: none;
   }
    #Text_dc ul li {
        list-style: none; /* 목록 기호 숨기기 */
    }
   
   #QA___1 {
      left: 50%;
     transform: translateX(-50%);
      position: absolute;
      width: 1920px;
      height: 2500px;
      overflow: hidden;
      --web-view-name: QA___1;
      --web-view-id: n_;
      --web-scale-on-resize: true;
      --web-enable-deep-linking: true;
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
   #Text_bs {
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
   #QA {
      left: 930px;
      top: 212px;
      position: absolute;
      overflow: visible;
      width: 62px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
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
      height: 0.699px;
      left: 0.5px;
      top: 200px;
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
      top: 1475px;
   }
   #Text_bx {
      left: 330px;
      top: 1496px;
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
      top: 1606px;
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
      top: 1621px;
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
      top: 1631px;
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
      top: 1475.5px;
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
      top: 1475.5px;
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
      top: 1475.5px;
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
      top: 1475.5px;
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
      top: 1475.5px;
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
      top: 1475.5px;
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
      top: 1475.5px;
      transform: matrix(1,0,0,1,0,0);
   }
   #Text_b {
      left: 467px;
      top: 1496px;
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
   #Text_ca {
      left: 599px;
      top: 1496px;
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
      top: 1496px;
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
   #Text_cb {
      left: 1080.5px;
      top: 1496px;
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
   #Text_cc {
      left: 1248.5px;
      top: 1496px;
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
   #Text_cd {
      left: 1377px;
      top: 1496px;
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
      top: 1496px;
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
   #Text_cf {
      left:620px;
      top: 498px;
      position: absolute;
      overflow: visible;
      width: 44px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: bold;
      font-size: 25px;
      color: rgba(0,0,0,1);
   }
   #n_68 {
      fill: transparent;
      stroke: rgba(96,96,96,0.349);
      stroke-width: 0.699999988079071px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_68 {
      filter: drop-shadow(0px 3px 6px rgba(155, 155, 155, 1));
      overflow: visible;
      position: absolute;
      width: 800px;
      height: 18.699px;
      left: 615px;
      top: 541px;
      transform: matrix(1,0,0,1,0,0);
   }
   
   #n_1963 {
      fill: rgba(255,255,255,1);
      stroke: rgba(112,112,112,1);
      stroke-width: 1px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   
   }
   #n_1963 {
      position: relative;
      overflow: visible;
      width: 194px;
      height: 340px;
      left: 530px;
      top: 499px; 
   }
   #QA_ci {
      left: 590.25px;
      top: 518px;
      position: absolute;
      overflow: visible;
      width: 65px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: bold;
      font-size: 30px;
      color: rgba(0,102,255,1);
      
   }
   #FAQ___ {
      left: 558.75px;
      top: 581.951px;
      position: absolute;
      overflow: visible;
      width: 128px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 20px;
      color: rgba(0,0,0,1);
   }
   #n_360 {
      position: absolute;
      width: 36.5px;
      height: 18px;
      left: 562.25px;
      top: 624.55px;
      overflow: visible;
   }
   #Text_cl {
      left: 10.5px;
      top: 0px;
      position: absolute;
      overflow: visible;
      width: 27px;
      white-space: nowrap;
      line-height: 20px;
      margin-top: -2.5px;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 15px;
      color: rgba(0,0,0,1);
   }
   #n_21 {
      fill: rgba(0,0,0,1);
      stroke: rgba(0,0,0,1);
      stroke-width: 1px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_21 {
      position: absolute;
      overflow: visible;
      width: 6px;
      height: 6px;
      left: 0px;
      top: 6px;
   }
   #n_361 {
      position: absolute;
      width: 49.5px;
      height: 18px;
      left: 562.25px;
      top: 646.875px;
      overflow: visible;
   }
   #Text_cq {
      left: 10.5px;
      top: 0px;
      position: absolute;
      overflow: visible;
      width: 40px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 15px;
      color: rgba(0,0,0,1);
   }
   #n_21_cp {
      fill: rgba(0,0,0,1);
      stroke: rgba(0,0,0,1);
      stroke-width: 1px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_21_cp {
      position: absolute;
      overflow: visible;
      width: 6px;
      height: 6px;
      left: 0px;
      top: 6px;
   }
   #Text_cq {
      left: 10.5px;
      top: 0px;
      position: absolute;
      overflow: visible;
      width: 40px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 15px;
      color: rgba(0,0,0,1);
   }
   #n_362 {
      position: absolute;
      width: 106.5px;
      height: 18px;
      left: 562.25px;
      top: 669.199px;
      overflow: visible;
   }
   #Text_cs {
      left: 10.5px;
      top: 0px;
      position: absolute;
      overflow: visible;
      width: 97px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 15px;
      color: rgba(0,0,0,1);
   }
   #n_21_ct {
      fill: rgba(0,0,0,1);
      stroke: rgba(0,0,0,1);
      stroke-width: 1px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_21_ct {
      position: absolute;
      overflow: visible;
      width: 6px;
      height: 6px;
      left: 0px;
      top: 6px;
   }
   #n_363 {
      position: absolute;
      width: 67.5px;
      height: 18px;
      left: 562.25px;
      top: 691.524px;
      overflow: visible;
   }
   #Text_cv {
      left: 10.5px;
      top: 0px;
      position: absolute;
      overflow: visible;
      width: 58px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 15px;
      color: rgba(0,0,0,1);
   }
   #n_21_cw {
      fill: rgba(0,0,0,1);
      stroke: rgba(0,0,0,1);
      stroke-width: 1px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_21_cw {
      position: absolute;
      overflow: visible;
      width: 6px;
      height: 6px;
      left: 0px;
      top: 6px;
   }
   #n_364 {
      position: absolute;
      width: 36.5px;
      height: 18px;
      left: 562.25px;
      top: 713.849px;
      overflow: visible;
   }
   #Text_cy {
      left: 10.5px;
      top: 0px;
      position: absolute;
      overflow: visible;
      width: 27px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 15px;
      color: rgba(0,0,0,1);
   }
   #n_21_cz {
      fill: rgba(0,0,0,1);
      stroke: rgba(0,0,0,1);
      stroke-width: 1px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_21_cz {
      position: absolute;
      overflow: visible;
      width: 6px;
      height: 6px;
      left: 0px;
      top: 6px;
   }
   #n__c {
      left: 562.25px;
      top: 760px;
      position: absolute;
      overflow: visible;
      width: 114px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 15px;
      color: rgba(0,0,0,1);
   }
   #n__ {
      left: 562.25px;
      top: 789px;
      position: absolute;
      overflow: visible;
      width: 86px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 15px;
      color: rgba(0,0,0,1);
   }
   #Text_c {
      left: 685.25px;
      top: 760px;
      position: absolute;
      overflow: visible;
      width: 11px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 15px;
      color: rgba(0,0,0,1);
   }
   #Text_da {
      left: 685.25px;
      top: 789px;
      position: absolute;
      overflow: visible;
      width: 11px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: normal;
      font-size: 15px;
      color: rgba(0,0,0,1);
   }
   #n_69 {
      fill: transparent;
      stroke: rgba(120,117,117,1);
      stroke-width: 0.699999988079071px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_69 {
      overflow: visible;
      position: absolute;
      width: 133px;
      height: 0.699px;
      left: 562.25px;
      top: 811px;
      transform: matrix(1,0,0,1,0,0);
   }
   #n_182 {
      fill: rgba(0,0,0,0);
      stroke: rgba(120,117,117,1);
      stroke-width: 0.699999988079071px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_182 {
      overflow: visible;
      position: absolute;
      width: 133px;
      height: 0.699px;
      left: 562.25px;
      top: 782.324px;
      transform: matrix(1,0,0,1,0,0);
   }
   #n_1965 {
      fill: rgba(255,255,255,1);
      stroke: rgba(112,112,112,1);
      stroke-width: 1px;
      stroke-linejoin: miter;
      stroke-linecap: butt;
      stroke-miterlimit: 4;
      shape-rendering: auto;
   }
   .n_1965 {
      position: absolute;
      overflow: visible;
      width: 645px;
      height: 39px;
      left: 470px;
      top: 393px;
   }
   #n_1966 {
      fill: rgba(0,102,255,1);
   }
   .n_1966 {
      position: absolute;
      overflow: visible;
      width: 143px;
      height: 39px;
      left: 1130px;
      top: 393px;
   }
   #Text_db {
      left:1400px;
      top: 397.5px;
      position: absolute;
      overflow: visible;
      width: 44px;
      white-space: nowrap;
      text-align: left;
      font-family: Pretendard;
      font-style: normal;
      font-weight: bold;
      font-size: 25px;
      color: rgba(255,255,255,1);
   }
   #QA_c {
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
   #Text_dc {
      left: 1276.5px;
      top: 513px;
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
<div id="center">
<div id="QA___1">
 <header>
    <?php include "header.php";?>
 </header>

   <div id="Pure_Tiket" onclick="location.href='main2.php'" style="cursor: pointer">
      <span>Pure Ticket</span>
   </div>
   <svg class="n_7" viewBox="0 0 1920 0.699999988079071">
      <path id="n_7" d="M 0 0 L 1920 0">
      </path>
   </svg>
   <svg class="n_336">
      <rect id="n_336" rx="0" ry="0" x="0" y="0" width="1920" height="69">
      </rect>
   </svg>
   <div id="Text_bx">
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
   <div id="Text_b">
      <span>이용약관</span>
   </div>
   <div id="Text_ca">
      <span>개인정보처리방침</span>
   </div>
   <div id="n_">
      <span>위치기반서비스 이용약관</span>
   </div>
   <div id="Text_cb">
      <span>티켓판매안내</span>
   </div>
   <div id="Text_cc">
      <span>공지사항</span>
   </div>
   <div id="Text_cd">
      <span>고객센터</span>
   </div>
   <div id="Language">
      <span>Language</span>
   </div>
   <div id="Text_cf">
      <span>목록</span>
   </div>
<svg class="n_68" viewBox="0 0 865.242 0.699999988079071">
   <path id="n_68" d="M 0 0 L 1028 0"></path>
</svg>
<div id="centered-container">
   <div id="board_box">
   <ul id="board_list">
            <li>
               <span class="col1">번호</span>
               <span class="col2">제목</span>
               <span class="col3">작성자</span>
               <span class="col4">등록일</span>
            </li>
<?php

   if (isset($_GET["page"]))
      $page = $_GET["page"];
   else
      $page = 1;

   $con = mysqli_connect("localhost", "root", "", "pureticket");
   $sql = "select * from qna order by qna_num desc";
   $result = mysqli_query($con, $sql);
   $total_record = mysqli_num_rows($result); // 전체 글 수

   $scale = 10;

   // 전체 페이지 수($total_page) 계산 
   if ($total_record % $scale == 0)     
      $total_page = floor($total_record/$scale);      
   else
      $total_page = floor($total_record/$scale) + 1; 
 
   // 표시할 페이지($page)에 따라 $start 계산  
   $start = ($page - 1) * $scale;      

   $number = $total_record - $start;

   for ($i=$start; $i<$start+$scale && $i < $total_record; $i++)
   {
      mysqli_data_seek($result, $i);
      // 가져올 레코드로 위치(포인터) 이동
      $row = mysqli_fetch_array($result);
      // 하나의 레코드 가져오기
     $qna_num  = $row["qna_num"]; //번호
     $qna_title     = $row["qna_title"]; //제목
     //$id = $row["id"]; //작성자
     $qna_content   = $row["qna_content"];
      $qna_post_date  = $row["qna_post_date"]; //등록일
      $member_id = $row["member_id"];
?>
<style>
ul {
    margin-left: -150px; /* 원하는 만큼 왼쪽으로 이동시킵니다. */
}      
</style>     
         <li>
               <span class="col1"><?=$number?></span>
               <span class="col2"><a href="qna_view.php?qna_num=<?=$qna_num?>&page=<?=$page?>"><?=$qna_title?></a></span>
               <span class="col3"><?=$member_id?></span>
               <span class="col4"><?=$qna_post_date?></span>
            </li>
<?php
         $number--;
   }
   mysqli_close($con);

?>
          </ul>
   <style>

  #page_num {
    margin-left: -200px; /* 원하는 만큼의 여백을 주세요 */
  }

  </style>


<ul id="page_num">     
<?php
   if ($total_page>=2 && $page >= 2)   
   {
      $new_page = $page-1;
      echo "<li><a href='qna_list.php?page=$new_page'>◀ 이전</a> </li>";
   }      
   else 
      echo "<li>&nbsp;</li>";

      // 게시판 목록 하단에 페이지 링크 번호 출력
      for ($i=1; $i<=$total_page; $i++)
      {
      if ($page == $i)     // 현재 페이지 번호 링크 안함
      {
         echo "<li><b> $i </b></li>";
      }
      else
      {
         echo "<li><a href='qna_list.php?page=$i'> $i </a><li>";
      }
      }
      if ($total_page>=2 && $page != $total_page)      
      {
      $new_page = $page+1;   
      echo "<li> <a href='qna_list.php?page=$new_page'>다음 ▶</a> </li>";
   }
   else 
      echo "<li>&nbsp;</li>";
?>
         </ul> <!-- page -->          
         <ul class="buttons">
         <li>
   <?php 
    if($userid) {
   ?>
      <button onclick="location.href='qna_form.php'">글쓰기</button>
      <?php
   } else {
?>
      <a href="javascript:alert('로그인 후 이용해 주세요!')"><button onclick="location.href='Login2.php'">글쓰기</button></a>
<?php
   }
?>
            </li>
         </ul>
      </div><!-- board_box -->
     </div> <!--center_container-->



   <img class="n_1963">
      <rect id="n_1963" rx="0" ry="0" x="0" y="0" width="194" height="340">
      </rect>
</img>
<style>
#QA_ci, #FAQ___, #n_360, #n_361, #n_362, #n_363, #n_364, #n__c, #n__ {
    margin-left: -130px; /* 원하는 만큼 왼쪽으로 이동시킵니다. */
}

.n_69 ,.n_182 {
    margin-left: -130px; /* 특정한 경우에는 음수값으로 조절하여 좌표를 조정할 수 있습니다. */
}
</style>
<div id="QA_ci">
      <span>Q&A </span>
   </div>
   <div id="FAQ___">
      <span>FAQ </span><span style="font-size:15px;color:rgba(158,157,157,1);">자주 묻는 질문</span>
   </div>
   <div id="n_360">
      <div id="Text_cl">
         <span>회원</span>
      </div>
      <svg class="n_21">
         <ellipse id="n_21" rx="3" ry="3" cx="3" cy="3">
         </ellipse>
      </svg>
   </div>
   <div id="n_361">
      <div id="Text_cq">
         <span>로그인</span>
      </div>
      <svg class="n_21_cp">
         <ellipse id="n_21_cp" rx="3" ry="3" cx="3" cy="3">
         </ellipse>
      </svg>
   </div>
   <div id="n_362">
      <div id="Text_cs">
         <span>아이디/패스워드</span>
      </div>
      <svg class="n_21_ct">
         <ellipse id="n_21_ct" rx="3" ry="3" cx="3" cy="3">
         </ellipse>
      </svg>
   </div>
   <div id="n_363">
      <div id="Text_cv">
         <span>취소/환불</span>
      </div>
      <svg class="n_21_cw">
         <ellipse id="n_21_cw" rx="3" ry="3" cx="3" cy="3">
         </ellipse>
      </svg>
   </div>
   <div id="n_364">
      <div id="Text_cy">
         <span>기타</span>
      </div>
      <svg class="n_21_cz">
         <ellipse id="n_21_cz" rx="3" ry="3" cx="3" cy="3">
         </ellipse>
      </svg>
   </div>
   <div id="n__c">
      <span>티켓 예매확인/취소  ></span>
   </div>
   <div id="n__">
      <span>나의 상담 내역  ></span>
   </div>
   <svg class="n_69" viewBox="0 0 133 0.699999988079071">
      <path id="n_69" d="M 0 0 L 133 0">
      </path>
   </svg>
   <svg class="n_182" viewBox="0 0 133 0.699999988079071">
      <path id="n_182" d="M 0 0 L 133 0">
      </path>
   </svg>
<svg class="n_1965">
    <rect id="n_1965" rx="19.5" ry="19.5" x="230" y="0" width="620" height="39"></rect>
</svg>


  <svg class="n_1966" width="143" height="39">
    <rect id="n_1966" rx="19.5" ry="19.5" x="220" y="0" width="143" height="39">
    </rect>
</svg>
   <div id="Text_db">
      <span>검색</span>
   </div>
</div>
</div>
</body>
</html>