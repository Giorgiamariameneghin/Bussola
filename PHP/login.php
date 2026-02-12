<?php
require_once "config.php";

$email = trim($_POST["email"] ?? "");
$pass  = $_POST["password"] ?? "";

if ($email === "" || $pass === "") {
  header("Location: ../login.html?error=campi");
  exit;
}

$stmt = $conn->prepare("SELECT password_hash FROM studenti WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->bind_result($hash);
$stmt->fetch();

if (!$hash) {
  
  header("Location: ../login.html?error=credenziali");
  exit;
}

if (!password_verify($pass, $hash)) {
  
  header("Location: ../login.html?error=credenziali");
  exit;
}

header("Location: ../Loading/loading.html?to=../HOMEPAGE/home.php");

exit;
