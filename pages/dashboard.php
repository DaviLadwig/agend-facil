<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Dashboard - Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-dark">
  <div class="container-fluid">
    <span class="navbar-brand">Painel Administrativo</span>
    <a href="../logout.php" class="btn btn-outline-light btn-sm">Sair</a>
  </div>
</nav>

<div class="container mt-4">
  <h3>Bem-vindo, <?php echo $_SESSION['admin']; ?>!</h3>
  <p class="mt-3">Gerencie seus agendamentos abaixo.</p>

  <a href="agendamentos.php" class="btn btn-success mt-3">Ver Agendamentos</a>
</div>

</body>
</html>
