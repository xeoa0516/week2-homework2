<?php
// docker exec -it homework5 mysql -uroot -p12341234
// userMember (userId, userPass, userName, userEmailFirst, userEmailLast)
session_start();
$host = "localhost";
$db = "community";
$user = "root";
$password = "12341234";
$conn = mysqli_connect($host,$user,$password,$db);

// 사용자 입력 값 선언
$id = $_POST["id"];
$pw = $_POST["pw"];
$userName = $_POST["userName"];
$userEmailFirst = $_POST["userEmailFirst"];
$userEmailLast = $_POST["userEmailLast"];

// 세션에 값 저장
$_SESSION['id'] = $id;
$_SESSION['pw'] = $pw;

$sql = "SELECT * FROM userMember WHERE userId='$id'";
$result = mysqli_query($conn,$sql);

$row = mysqli_fetch_array($result);
if($row["UserId"] == $id) :
    echo "<script>alert('이미 존재하는 아이디입니다!');</script>";
    echo "<script>history.go(-1);</script>";
    elseif ($row["UserId"] == NULL) :
        $sql_insert = "INSERT INTO community.userMember (UserId, userPass, userName, userEmailFirst, userEmailLast) VALUES ('$id', '$pw', '$userName', '$userEmailFirst', '$userEmailLast')";
        $result_insert = mysqli_query($conn,$sql_insert);
        header("Location: main.php");
endif;

?>