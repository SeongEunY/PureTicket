<!DOCTYPE html>
<head>
<meta charset="utf-8">
<style>
h3 {
   padding-left: 5px;
   border-left: solid 5px #edbf07;
}
#close {
   margin:20px 0 0 80px;
   cursor:pointer;
}
</style>
</head>
<body>
<h3>아이디 중복체크</h3>
<p>
<?php
$id = $_GET["id"];

   if(!$id) 
   {
      echo("<li>아이디를 입력해 주세요!</li>");
   }
   else
   {
      $con = mysqli_connect("localhost", "root", "", "pureticket");

 
      $sql = "select * from member where member_id='$id'";
      $result = mysqli_query($con, $sql);

      $num_record = mysqli_num_rows($result);

     if ($num_record) {
    echo "<li>".$id." 아이디는 중복됩니다. 다른 아이디를 사용해 주세요!</li>";
} elseif (!preg_match("/^[a-zA-Z0-9]{6,20}$/", $id)) {
    echo "<li>아이디는 6~20자 영문 또는 숫자로만 구성되어야 합니다.</li>";
} else {
    echo "<li>".$id." 아이디는 사용 가능합니다.</li>";
}

      mysqli_close($con);
   }
?>
</p>
<div id="close">
   <img src="./img/close.png" onclick="javascript:self.close()">
</div>
</body>
</html>
