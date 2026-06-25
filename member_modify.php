<?php
$id   = $_POST["id"];
$pass = $_POST["pass"];
$name = $_POST["name"];

$email1  = $_POST["email1"];
$email2  = $_POST["email2"];
$email = $email1."@".$email2;

$tel1  = $_POST["tel1"];
$tel2  = $_POST["tel2"];
$tel3  = $_POST["tel3"];
$birth = $_POST["birth"];
$tel = $tel1."-".$tel2."-".$tel3;

$event_agree = isset($_POST["event_agree"]) ? "Y" : "N";

// 입력값 유효성 검사
if ($id == "" || $pass == "" || $name == "") {
    echo "
        <script>
            alert('잘못된 값입니다. 다시 처리하세요.');
            location.href = 'main2.php';
        </script>
    ";
} else {
    // 아이디 형식 검사 (6~20자 영문, 숫자)
    if (!preg_match("/^[a-zA-Z0-9]{6,20}$/", $id)) {
        echo "
            <script>
                alert('아이디는 6~20자 영문 또는 숫자로만 구성되어야 합니다.');
                history.go(-1);
            </script>
        ";
        exit;
    }

    // 비밀번호 형식 검사 (8~20자 영문, 숫자, 특수문자)
    if (!preg_match("/^[a-zA-Z0-9!@#$%^&*()_+]{8,20}$/", $pass)) {
        echo "
            <script>
                alert('비밀번호는 8~20자 영문, 숫자, 특수문자로만 구성되어야 합니다.');
                history.go(-1);
            </script>
        ";
        exit;
    }
   
    $con = mysqli_connect("localhost", "root", "", "pureticket");
    $sql = "UPDATE member SET member_pass='$pass', member_name='$name', member_email='$email', member_phone='$tel', member_birth='$birth', event_agree='$event_agree' ";
    $sql .= "WHERE member_id='$id'";
    mysqli_query($con, $sql);

    mysqli_close($con);     

    echo "
         <script>
             location.href = 'main2.php';
         </script>
     ";
}
?>