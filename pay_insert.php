<?php
   if (isset($_COOKIE["userid"]) && isset($_COOKIE["username"])) {
      $userid = $_COOKIE["userid"];
      $username = $_COOKIE["username"];
      }
   
   if (isset($_COOKIE["selectedDate"])) {
      $selectedDate = $_COOKIE["selectedDate"];
   }


   if (isset($_COOKIE["selectedSeat"])) {
      $selectedSeat = $_COOKIE["selectedSeat"];
   }
   
   $selectedPay = $_COOKIE["selectedpay"]; // "selectedpay" 쿠키의 값을 읽어옴
   
   $regist_date = date("Y-m-d (H:i)");
   $regist_time = date("Y-m-d H:i:S");



   /*
   $sql = "SELECT * FROM member WHERE member_id = '$userid'";
   $result = mysqli_query($con, $sql);
   $row_member = mysqli_fetch_assoc($result);
   $userid = $row_member["member_id"];
   */

   //*
   // 다른 테이블에서 필요한 데이터 가져오기 (예: shows)
   $con = mysqli_connect("localhost", "root", "", "pureticket");
   $sql_shows = "SELECT * FROM shows WHERE show_date='$selectedDate 오전 12:00:00'"; // 조건을 정확하게 설정해야 합니다.
   $result_shows = mysqli_query($con, $sql_shows);
   $row_shows = mysqli_fetch_assoc($result_shows);
   $db_show_num = $row_shows["show_num"];
 /* */


  if ($userid!=null){ //resv 테이블 insert
   $sql = "insert into resv(show_date, member_id, resv_date, resv_seat, resv_count, show_num)";
   $sql .= "values('$selectedDate', '$userid', '$regist_date', '$selectedSeat', 1, '$db_show_num')";
   mysqli_query($con, $sql);  // $sql 에 저장된 명령 실행
}


if ($userid != null) { // ticket 테이블 insert
   // resv 테이블에서 가장 최근에 추가된 행의 resv_num 가져오기
   $resv_num_query = "SELECT resv_num FROM resv ORDER BY resv_num DESC LIMIT 1"; // 등록일자_컬럼은 실제로 사용하는 컬럼으로 변경해야 합니다.
   $result_resv_num = mysqli_query($con, $resv_num_query);
   $row_resv_num = mysqli_fetch_assoc($result_resv_num);

   // 가져온 resv_num을 사용하여 ticket_num 생성
   $resv_num = $row_resv_num['resv_num'];
   $ticket_num = "T" . $resv_num;

   $sql = "INSERT INTO ticket (ticket_num, ticket_price, ticket_count, member_id, show_num, resv_num)";
   $sql .= "VALUES ('$ticket_num', 79000, 1, '$userid', '$db_show_num', '$resv_num')";

   mysqli_query($con, $sql);  // $sql에 저장된 명령 실행
}

if ($userid!=null){ //resv_seat 테이블 insert
   $sql = "insert into resv_seat(resv_num,  seat_no, save_time) ";
   $sql .= "values('$resv_num', '$selectedSeat', '$regist_time')";

   mysqli_query($con, $sql);  // $sql 에 저장된 명령 실행
}
  
   if ($userid!=null){ //pay 테이블 insert
      $sql = "insert into pay(pay_price, pay_method, pay_date,member_id,resv_num)";
      $sql .= "values(79000,'$selectedPay','$regist_time','$userid','$resv_num')";

      mysqli_query($con, $sql);  // $sql 에 저장된 명령 실행
   }
   
    mysqli_close($con);    
    
   echo
   "<script>
    location.href='Payfinish.php';
    </script>"

?>