<?php
session_start();
$host = "localhost";
$db = "community";
$user = "root";
$password = "12341234";
$conn = mysqli_connect($host,$user,$password,$db);

// 세션에 값 저장
$id = $_SESSION["id"];


$sql = "SELECT * FROM userMember WHERE userId='$id'";
$result = mysqli_query($conn,$sql);

echo "<h2>메인 페이지</h2>";
echo $_SESSION['id'];
echo "님 환영합니다.<br>";
echo '<form action="mypage.php" method="POST">';
echo '<button type="submit">마이페이지</button>';
echo '</form>';

?>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>메인 페이지</title>
<style>
  /* index.html / join.html 과 같은 모던 다크 톤
     PHP가 출력하는 요소(h2, 텍스트, form, button)를 감싸는 태그 없이
     body 자체를 카드로 꾸미는 방식 */
  :root {
    --bg: #0b0b0f;
    --line: #26262f;
    --text: #ededf2;
    --muted: #8a8a99;
    --accent: #7c6cff;
    --accent-2: #4fd1c5;
  }

  * { box-sizing: border-box; }

  html {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 24px;
    background: var(--bg);
    overflow-x: hidden;
  }

  /* 은은한 그리드 배경 */
  html::before {
    content: "";
    position: fixed;
    inset: 0;
    background-image:
      linear-gradient(var(--line) 1px, transparent 1px),
      linear-gradient(90deg, var(--line) 1px, transparent 1px);
    background-size: 48px 48px;
    mask-image: radial-gradient(ellipse at center, #000 20%, transparent 70%);
    -webkit-mask-image: radial-gradient(ellipse at center, #000 20%, transparent 70%);
    opacity: .5;
  }
  /* 보라·민트 글로우 */
  html::after {
    content: "";
    position: fixed;
    width: 520px;
    height: 520px;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -60%);
    background: radial-gradient(circle, rgba(124,108,255,.22), rgba(79,209,197,.08) 45%, transparent 70%);
    filter: blur(40px);
  }

  /* body = 카드 */
  body {
    position: relative;
    z-index: 1;
    width: 100%;
    max-width: 400px;
    margin: 0;
    padding: 40px 32px 32px;
    font-family: "Pretendard", -apple-system, BlinkMacSystemFont, "Apple SD Gothic Neo", "Malgun Gothic", sans-serif;
    font-size: 15px;
    color: var(--muted);
    -webkit-font-smoothing: antialiased;
    background: rgba(18, 18, 24, .78);
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border: 1px solid var(--line);
    border-radius: 20px;
    box-shadow: 0 30px 60px -20px rgba(0,0,0,.6);
    animation: rise .5s cubic-bezier(.2, .8, .2, 1);
  }
  @keyframes rise {
    from { transform: translateY(12px); opacity: 0; }
    to   { transform: translateY(0);    opacity: 1; }
  }

  /* 로고 */
  body::before {
    content: "";
    display: block;
    width: 40px;
    height: 40px;
    border-radius: 12px;
    background: linear-gradient(135deg, var(--accent), var(--accent-2));
    margin-bottom: 24px;
    box-shadow: 0 8px 24px -6px rgba(124,108,255,.6);
  }

  h2 {
    margin: 0 0 8px;
    font-size: 24px;
    font-weight: 700;
    letter-spacing: -0.6px;
    color: var(--text);
  }

  form { margin: 30px 0 0; }

  button {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    height: 48px;
    font-size: 15px;
    font-weight: 600;
    font-family: inherit;
    color: #0b0b0f;
    background: var(--text);
    border: none;
    border-radius: 10px;
    cursor: pointer;
    transition: transform .12s, background .15s, box-shadow .2s;
  }
  button:hover {
    background: #fff;
    box-shadow: 0 8px 24px -8px rgba(255,255,255,.35);
  }
  button:active { transform: scale(.985); }

  @media (max-width: 480px) {
    body { padding: 32px 22px 26px; border-radius: 16px; }
  }
</style>