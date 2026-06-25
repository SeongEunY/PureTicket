<meta charset="utf-8">
<?php
if (isset($_COOKIE["userid"])) {
    $userid = $_COOKIE["userid"];
    $username = $_COOKIE["username"];

    $qna_title = $_POST["qna_title"];
    $qna_content = $_POST["qna_content"];

    $qna_title = htmlspecialchars($qna_title, ENT_QUOTES);
    $qna_content = htmlspecialchars($qna_content, ENT_QUOTES);

    $qna_post_date = date("Y-m-d (H:i)");  // 현재의 '년-월-일-시-분'을 저장
    
    $con = mysqli_connect("localhost", "root", "", "pureticket");

    if (!$con) {
        die("Connection failed: " . mysqli_connect_error());
    }

    $sql = "insert into qna (member_id, qna_title, qna_content, qna_post_date) ";
    $sql .= "values('$userid', '$qna_title', '$qna_content', '$qna_post_date')";
    mysqli_query($con, $sql);  // $sql에 저장된 명령 실행

    mysqli_close($con);                // DB 연결 끊기

    echo "
        <script>
        location.href = 'qna_list.php';
        </script>
    ";
} else {
    echo("
        <script>
        alert('게시판 글쓰기는 로그인 후 이용해 주세요!');
        history.go(-1);
        </script>
    ");
    exit;
}
?>