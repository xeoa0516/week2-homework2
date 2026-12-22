<?php
session_start();
$host = "localhost";
$db = "community";
$user = "root";
$password = "12341234";
$conn = mysqli_connect($host,$user,$password,$db);

// 값 받기
$id = $_POST["id"];
$pw = $_POST["pw"];
// 세션에 값 저장
$_SESSION['id'] = $id;
$_SESSION['pw'] = $pw;

$sql = "SELECT * FROM userMember where userId='$id'";
$result = mysqli_query($conn,$sql);

while($row = mysqli_fetch_array($result)) :
    if($row["userPass"] == $pw) :
        header("Location: main.php");
        else :
            echo "로그인에 실패하였습니다!<br>";
            echo "5초 후에 index.html로 이동됩니다.";
            // 5초 후 index.html로 이동
            echo  "<script>setTimeout(() => { window.location.href = 'index.html';}, 5000);</script>";
    endif;
endwhile;
?>