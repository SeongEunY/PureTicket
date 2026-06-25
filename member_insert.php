<?php
$id   = $_POST["id"];
$pass = $_POST["pass"];
$name = $_POST["name"];
$email1  = $_POST["email1"];
$email2  = $_POST["email2"];
$tel1  = $_POST["tel1"];
$tel2  = $_POST["tel2"];
$tel3  = $_POST["tel3"];
$birth = $_POST["birth"];

$email = $email1 . "@" . $email2;
$tel = $tel1 . "-" . $tel2 . "-" . $tel3;
$regist_day = date("Y-m-d (H:i)");  // 현재의 '년-월-일-시-분'을 저장

$event_agree = isset($_POST["event_agree"]) ? "Y" : "N";

if ($id == "" or $pass == "" or $name == "") {
    echo "
         <script>
           alert('잘못된 값입니다. 다시 처리하세요.');
           location.href = 'main2.php';
         </script>
     ";
} else {
    // id 형식 검사 (6~20자 영문, 숫자)
    if (!preg_match("/^[a-zA-Z0-9]{6,20}$/", $id)) {
        echo "
            <script>
                alert('아이디는 6~20자 영문 또는 숫자로만 구성되어야 합니다.');
                history.go(-1);
            </script>
        ";
        exit;
    }

    // pass 형식 검사 (8~12자 영문, 숫자, 특수문자)
    if (!preg_match("/^[a-zA-Z0-9!@#$%^&*()_+]{8,12}$/", $pass)) {
        echo "
            <script>
                alert('비밀번호는 8~12자 영문, 숫자, 특수문자로만 구성되어야 합니다.');
                history.go(-1);
            </script>
        ";
        exit;
    }

    $con = mysqli_connect("localhost", "root", "", "pureticket");
    $sql = "SELECT * FROM member WHERE member_id = '$id'";
    $result = mysqli_query($con, $sql);
    $num_record = mysqli_num_rows($result);

    if (!$num_record) {
        $sql = "insert into member(member_id, member_name, member_pass, member_email, sub_date, member_phone, member_birth,event_agree) ";
        $sql .= "values('$id', '$name', '$pass', '$email', '$regist_day', '$tel', '$birth','$event_agree')";
        mysqli_query($con, $sql);
    } else {
        echo("
            <script>
                alert('아이디가 존재합니다. 다른 아이디 사용하세요!');
                history.go(-1);
            </script>
        ");
        exit;
    }

    mysqli_close($con);
    echo "<script> location.href = 'main2.php'; </script>";
}
?>
