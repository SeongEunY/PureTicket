<?php
	// 사용자 ID와 사용자 이름 쿠키 삭제
	setcookie("userid", "", time() - 3600, "/");
	setcookie("username", "", time() - 3600, "/");

  
  echo("
       <script>
          location.href = 'main2.php';
         </script>
       ");
?>
