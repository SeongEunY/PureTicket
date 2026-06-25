<style>
    #top {
        text-align: right; /* 텍스트를 오른쪽으로 정렬 */
      font-family: Pretendard;
      font-style: normal;
      font-weight: bold;
      font-size:20px;
    }

    #top_menu li {
        display: inline; /* 목록 항목을 인라인으로 표시하여 일렬로 출력 */
        margin-right: 10px; /* 항목 간의 간격을 조절 */
   }
   
   a {
      text-decoration: none; /* 밑줄 제거 */
      color: black; /* 방문한 후에도 글자색을 검은색으로 유지 */
   }
   
   a:visited {
      color: black; /* 방문한 후에도 글자색을 검은색으로 유지 */
      text-decoration: none;
   }
    
  .gray-text {
    color: gray;
  }
  
  .blue-text {
    color: blue;
  }
  .thin-font {
    font-weight: 300; /* 300은 일반적으로 얇은 글꼴을 나타냅니다. */
  }
</style>

<?php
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
        <div id="top">
            <h3>
            <a href="main2.php"></a>
            </h3>
            <ul id="top_menu">  
<?php
    if(!$userid) {
?>                
                <li><a href="login_form.php"  style="cursor: pointer">로그인</a></li>
                <li><a href="member_insert_form.php">회원가입</a> </li>
                <li><a href="qna_list.php">Q&A</a> </li>
              
<?php
    } else {
       $logged = '<span class="blue-text">' . $username . '</span>' . '<span class="gray-text thin-font">님 환영합니다.</span>';

?>
                <li><?=$logged?> </li>
                <li><a href="logout.php">로그아웃</a> </li>
                <li><a href="qna_list.php">Q&A</a> </li>
                <li><a href="member_modify_form.php">회원정보수정</a> </li>
                <li><a href="mypage.php">마이페이지</a> </li>

<?php
    }
?>
            </ul>
        </div> 