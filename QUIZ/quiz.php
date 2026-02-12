<?php
session_start();
require_once "../PHP/config.php";

$email = $_SESSION["email"] ?? "";

$anno = trim($_POST["anno_scolastico"] ?? "");
$residenza = trim($_POST["residenza"] ?? "");
$erasmus = $_POST["erasmus"] ?? "";
$ripetente = $_POST["ripetente_terzo"] ?? "";
$ha_azienda = $_POST["ha_azienda"] ?? "";

$azienda_nome = trim($_POST["azienda_nome"] ?? "");
$azienda_sede = trim($_POST["azienda_sede"] ?? "");
$mattina_da = trim($_POST["mattina_da"] ?? "");
$mattina_a = trim($_POST["mattina_a"] ?? "");
$pomeriggio_da = trim($_POST["pomeriggio_da"] ?? "");
$pomeriggio_a = trim($_POST["pomeriggio_a"] ?? "");

$azienda_contatto_nome = trim($_POST["azienda_contatto_nome"] ?? "");
$azienda_contatto_cognome = trim($_POST["azienda_contatto_cognome"] ?? "");
$azienda_contatto_email = trim($_POST["azienda_contatto_email"] ?? "");
$azienda_contatto_telefono = trim($_POST["azienda_contatto_telefono"] ?? "");

$preferenza = $_POST["preferenza"] ?? "";

// campi base obbligatori
if ($email === "" || $anno === "" || $residenza === "" || $erasmus === "" || $ripetente === "" || $ha_azienda === "") {
  header("Location: quiz.html?error=campi");
  exit;
}

$stmt = $conn->prepare("
  INSERT INTO quiz_studente 
  (email, anno_scolastico, residenza, erasmus, ripetente_terzo, ha_azienda,
   azienda_nome, azienda_sede, mattina_da, mattina_a, pomeriggio_da, pomeriggio_a,
   azienda_contatto_nome, azienda_contatto_cognome, azienda_contatto_email, azienda_contatto_telefono,
   preferenza)
  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
");

$stmt->bind_param(
  "sssssssssssssssss",
  $email, $anno, $residenza, $erasmus, $ripetente, $ha_azienda,
  $azienda_nome, $azienda_sede, $mattina_da, $mattina_a, $pomeriggio_da, $pomeriggio_a,
  $azienda_contatto_nome, $azienda_contatto_cognome, $azienda_contatto_email, $azienda_contatto_telefono,
  $preferenza
);

if ($stmt->execute()) {
  header("Location: ../Loading/loading.html?to=../HOMEPAGE/home.php");
  exit;
} else {
  header("Location: quiz.html?error=server");
  exit;
}
