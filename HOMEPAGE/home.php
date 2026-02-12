<?php
session_start();
require_once "../PHP/config.php";

$email = $_SESSION["email"] ?? "";

if ($email === "") {
  header("Location: ../login.html");
  exit;
}

// dati studente
$stmt = $conn->prepare("SELECT nome, cognome, email FROM studenti WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$studente = $result->fetch_assoc();

$nomeCompleto = $studente ? $studente["nome"] . " " . $studente["cognome"] : "Studente";
$emailStudente = $studente ? $studente["email"] : $email;

// dati quiz (opzionale)
$stmt = $conn->prepare("SELECT residenza, anno_scolastico FROM quiz_studente WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$quiz = $result->fetch_assoc();

$anno = $quiz["anno_scolastico"] ?? "—";
$residenza = $quiz["residenza"] ?? "—";
?>
<!doctype html>
<html lang="it">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Home Studente</title>
    <link rel="stylesheet" href="home.css">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
  </head>
  <body>
    <div class="layout has-sidebar fixed-sidebar fixed-header">
      <aside id="sidebar" class="sidebar">
        <a id="btn-collapse" class="sidebar-collapser"><i class="ri-arrow-left-s-line"></i></a>

        <div class="sidebar-layout">
          <div class="sidebar-header">
            <div class="pro-sidebar-logo">
              <div>B</div>
              <h5>BuSsoLa</h5>
            </div>
          </div>

          <div class="sidebar-content">
            <nav class="menu open-current-submenu">
              <ul>
                <li class="menu-header"><span> GENERALE </span></li>

                <li class="menu-item active">
                  <a href="#profilo">
                    <span class="menu-icon"><i class="ri-user-3-fill"></i></span>
                    <span class="menu-title">Profilo</span>
                  </a>
                </li>

                <li class="menu-item">
                  <a href="#andamento">
                    <span class="menu-icon"><i class="ri-line-chart-fill"></i></span>
                    <span class="menu-title">Andamento</span>
                  </a>
                </li>

                <li class="menu-header" style="padding-top: 20px"><span> ALTRO </span></li>

                <li class="menu-item">
                  <a href="../login.html">
                    <span class="menu-icon"><i class="ri-logout-box-r-line"></i></span>
                    <span class="menu-title">Logout</span>
                  </a>
                </li>
              </ul>
            </nav>
          </div>

          <div class="sidebar-footer">
            <div class="footer-box">
              <div style="padding: 0 10px">
                <span style="display: block; margin-bottom: 10px">
                  PCTO Management - Bussola
                </span>
                <div>
                  <a href="#">Area Studente</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </aside>

      <div id="overlay" class="overlay"></div>

      <div class="layout">
        <main class="content">
          <div class="header">
            <a id="btn-toggle" href="#" class="sidebar-toggler break-point-sm">
              <i class="ri-menu-line ri-xl"></i>
            </a>
            <div>
              <h1>Benvenuto/a, <?php echo htmlspecialchars($nomeCompleto); ?></h1>
              <p>Qui puoi vedere il tuo profilo e l’andamento PCTO.</p>
            </div>
          </div>

          <section id="profilo" class="card">
            <h2>Profilo</h2>
            <p><strong>Nome:</strong> <?php echo htmlspecialchars($nomeCompleto); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($emailStudente); ?></p>
            <p><strong>Anno scolastico:</strong> <?php echo htmlspecialchars($anno); ?></p>
            <p><strong>Residenza:</strong> <?php echo htmlspecialchars($residenza); ?></p>
          </section>

          <section id="andamento" class="card">
            <h2>Andamento PCTO</h2>
            <div class="stats">
              <div class="stat-box">
                <span class="stat-label">Ore completate</span>
                <span class="stat-value">80</span>
              </div>
              <div class="stat-box">
                <span class="stat-label">Ore totali</span>
                <span class="stat-value">120</span>
              </div>
              <div class="stat-box">
                <span class="stat-label">Percentuale</span>
                <span class="stat-value">66%</span>
              </div>
            </div>
          </section>
        </main>
      </div>
    </div>

    <script src="home.js"></script>
  </body>
</html>
