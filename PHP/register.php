<?php
session_start();
require_once "config.php";

$nome    = trim($_POST["nome"] ?? "");
$cognome = trim($_POST["cognome"] ?? "");
$email   = trim($_POST["email"] ?? "");
$pass    = $_POST["password"] ?? "";
$confirm = $_POST["confirm_password"] ?? "";

if ($nome === "" || $cognome === "" || $email === "" || $pass === "" || $confirm === "") {
  header("Location: ../index.html?error=campi");
  exit;
}

if ($pass !== $confirm) {
  header("Location: ../index.html?error=password");
  exit;
}

$stmt = $conn->prepare("SELECT email FROM studenti WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
  header("Location: ../index.html?error=email");
  exit;
}
$stmt->close();

$hash = password_hash($pass, PASSWORD_DEFAULT);
$stmt = $conn->prepare("INSERT INTO studenti (email, nome, cognome, password_hash) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $email, $nome, $cognome, $hash);

if ($stmt->execute()) {
  $_SESSION["email"] = $email;
  header("Location: ../Loading/loading.html?to=../QUIZ/quiz.html");
  exit;
} else {
  header("Location: ../index.html?error=server");
  exit;
}
