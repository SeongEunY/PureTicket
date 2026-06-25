<!DOCTYPE html>
<html>
<head>
<style>

</style>
</head>
<body>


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
   
if ( !$userid )
    {
        echo("
                    <script>
                    alert('로그인 후 이용해 주세요!');
               self.close();
                    history.go(-1)
                    </script>
        ");
                exit;
    }


 # https://developers.naver.com/docs/utils/captcha/reference/  참고
   
   define('NV_CLIENT_ID', 'NV_CLIENT_ID');
   define('NV_CLIENT_SECRET', 'NV_CLIENT_SECRET');

   $nkey = request_nkey();
   $ncaptcha = request_ncaptcha($nkey);

   // 캡차 키 발급 요청 
   function request_nkey(){
      $url = 'https://openapi.naver.com/v1/captcha/nkey?code=0';

      // 요청 
      $response = request_curl($url); // ex) Array ( [rst] => success [data] => {"key":"v2klm4SGVHG5tiQ9"} )
      
      if( $response['rst'] != 'success'){ return false; } // 메시지 echo $response['msg'];

        $data = json_decode($response['data'], true);
        if (isset($data['errorCode']) && $data['errorCode'] > 0) {
            return false;
        }   
      

      return $data['key'];
   }

   // 캡차 이미지 요청 
   function request_ncaptcha($key = false){
      if($key == false){ return false; }
      $url = 'https://openapi.naver.com/v1/captcha/ncaptcha.bin?key='.$key;

      // 요청 
      $response = request_curl($url); // 성공시 이미지 데이터
      
      if( $response['rst'] != 'success'){ return false; } // 메시지 echo $response['msg'];

        $data = json_decode($response['data'], true);
        if (isset($data['result']) && $data['result'] === false) {
            return false;
        }
        
        return $response['data'];
   }   

   // 사용자 입력값 검증 요청 
   function request_nvalid($key = false, $value = false){
      if($key == false || $value == ''){ return false; }
      $url = 'https://openapi.naver.com/v1/captcha/nkey?code=1&key='.$key."&value=".$value;


      // 요청 
      $response = request_curl($url); // 성공시 이미지 데이터
      if( $response['rst'] != 'success'){ return false; } // 메시지 echo $response['msg'];

      $data = json_decode($response['data'],true); // ex) Array ( [result] => [errorMessage] => Invalid key. [errorCode] => CT001 )
      if( $data['result'] === false){
         return false;
      }

      return true;      
   }

   // 공통 CURL 처리 
   function request_curl($url){

      // 공통헤더
      $headers = array(
         'X-Naver-Client-Id: '.NV_CLIENT_ID,
         'X-Naver-Client-Secret: '.NV_CLIENT_SECRET
      );

      $ch = curl_init(); 
      curl_setopt($ch, CURLOPT_URL, $url); 
      curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1); 
      curl_setopt($ch, CURLOPT_POST, 0); 
      if( count($headers) > 0){ 
         curl_setopt($ch, CURLOPT_HTTPHEADER, $headers); 
      }
      $data = curl_exec($ch); 

      $response = array();

      // 통신 실패 처리
      if (curl_error($ch)){ 
         $response = array('rst'=>'fail','msg'=>'CURL Error('.curl_errno( $ch ).') '.curl_error($ch));
      } 

      // 통신에 대한 성공이며, 실제 데이터에 대한 성공은 별도 처리 필요
      else{
         $response = array('rst'=>'success','data'=>$data);
      }
      curl_close($ch);       

      return $response;
   }
?>

<?php 
if (!empty($_POST['key']) && !empty($_POST['value'])) {
    $nvalid = request_nvalid($_POST['key'], $_POST['value']);
    $resultMsg = '';

    if ($nvalid !== true) {
        $resultMsg = '인증 실패';
    } else {
        // 인증 성공 시 현재 창 닫고 새로운 팝업 열기
        echo '<script type="text/javascript">';
        echo 'window.close();'; // 현재 창 닫기
        echo 'var popup = window.open("http://localhost/S_choice1.php", "MyPopup", "width=1200,height=800, left=" + (screen.width - 1200) / 2 + ", top=" + (screen.height - 800) / 2);';
        echo '</script>';
        exit;  // 리디렉션 이후에 스크립트 실행을 중지합니다.
    }

?>

 <h3><?php echo $resultMsg ?></h3>
   <p><a href="">다시 인증하기</a></p>
<?php
   } else {      
?>
    <div style="display: flex; flex-direction: column; align-items: center; text-align: center; font-family: 'Pretendard';">
    <h1>문자를 입력해주세요.</h1>
    <form method="post" onsubmit="return validateInput()">
        <input type="hidden" name="key" value="<?php echo $nkey ?>" autocomplete="off">
        <p><img src="<?php echo "data:image/jpeg;base64,".base64_encode($ncaptcha)?>" style="width:600px; height:auto;"></p>
        <p><input type="text" name="value" id="captchaInput" placeholder="이미지 문자를 입력해주세요." style="width: 300px; height: 40px; border-radius: 5px; font-size: 16px;" oninput="validateInput()">
            &nbsp; &nbsp;
            <button type="button" onclick="refreshCaptcha()" style="height: 45px; width: 120px; background-color: #5498ff; border: none; border-radius: 5px; color: white; font-size: 17px; font-weight: bold;">새로고침</button></p>
        <input type="submit" value="입력" style="width: 120px; height: 45px; background-color: #5498ff; border: none; border-radius: 5px; color: white; font-size: 17px; font-weight: bold;">
    </form>
</div>

    <script>
        // JavaScript를 사용하여 새로고침 버튼 및 입력 필드의 기능 추가
        function refreshCaptcha() {
            window.location.reload(); // 페이지 다시 불러오기
        }

        function validateInput() {
            // 정규 표현식을 사용하여 영어와 숫자만 허용
            var inputField = document.getElementById('captchaInput');
            inputField.value = inputField.value.replace(/[^a-zA-Z0-9]/g, '');
            return true; // 폼 제출을 계속하려면 true 반환
        }
    </script>
<?php } ?>

</body>
</html>