<?php
    $id   = $_POST["id"];
    $pass = $_POST["pass"];

   $con = mysqli_connect("localhost", "root", "", "pureticket");
   $sql = "select * from member where member_id='$id'";
   $result = mysqli_query($con, $sql);

   $num_match = mysqli_num_rows($result);

   if(!$num_match) 
   {
     echo("
           <script>
             window.alert('등록되지 않은 아이디입니다!')
             history.go(-1)
           </script>
         ");
    }
    else {
    $row = mysqli_fetch_array($result);
    $db_pass = $row["member_pass"];
    mysqli_close($con);

    if ($pass != $db_pass) {
        echo("
            <script>
                window.alert('비밀번호가 틀립니다!')
                history.go(-1)
            </script>
        ");
        exit;
    } else {
        // 사용자 ID와 사용자 이름을 쿠키에 저장
        setcookie("userid", $row["member_id"], time() + 3600, "/");
        setcookie("username", $row["member_name"], time() + 3600, "/");
        echo("
            <script>
                location.href = 'main2.php';
            </script>
        ");
    }
}


?>
