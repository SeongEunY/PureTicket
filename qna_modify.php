<?php
    //$num = $_GET["num"];
    $qna_num = $_GET["qna_num"];
    $page = $_GET["page"];

    $qna_title = $_POST["qna_title"];
    $qna_content = $_POST["qna_content"];
          
    $con = mysqli_connect("localhost", "root", "", "pureticket");
    $sql = "update qna set qna_title='$qna_title', qna_content='$qna_content' ";
    $sql .= "where qna_num=$qna_num";
    mysqli_query($con, $sql);

    mysqli_close($con);     

    echo "
	      <script>
	          location.href = 'qna_list.php?page=$page';
	      </script>
	  ";
?>

   
