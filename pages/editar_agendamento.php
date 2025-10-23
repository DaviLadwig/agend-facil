<?php
session_start();
include('../includes/db_connect.php');

if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}

$id = $_GET['id'] ?? null;
if (!$id) {
  header("Location: agendamentos.php");
  exit;
}

// Atualizar agendamento
if (isset($_POST['atualizar'])) {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $telefone = $_POST['telefone'];
    $data = $_POST['data_agendamento'];
    $hora = $_POST['hora'];
    $obs = $_POST['observacoes'];
    $status = $_POST['status'];

    $sql = "UPDATE agendamentos 
            SET nome='$nome', email='$email', telefone='$telefone', 
                data_agendamento='$data', hora='$hora', observacoes='$obs', status='$status'
            WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        $msg = "Agendamento atualizado com sucesso!";
    } else {
        $erro = "Erro ao atualizar: " . $conn->error;
    }
}

$result = $conn->query("SELECT * FROM agendamentos WHERE id=$id");
$agendamento = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Editar Agendamento</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <h3 class="mb-4 text-center">Editar Agendamento</h3>

  <?php if(isset($msg)) echo "<div class='alert alert-success'>$msg</div>"; ?>
  <?php if(isset($erro)) echo "<div class='alert alert-danger'>$erro</div>"; ?>

  <form method="POST" class="card p-4 shadow-sm">
    <div class="mb-3">
      <label class="form-label">Nome</label>
      <input type="text" name="nome" value="<?= $agendamento['nome'] ?>" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">E-mail</label>
      <input type="email" name="email" value="<?= $agendamento['email'] ?>" class="form-control">
    </div>

    <div class="mb-3">
      <label class="form-label">Telefone</label>
      <input type="text" name="telefone" value="<?= $agendamento['telefone'] ?>" class="form-control">
    </div>

    <div class="row mb-3">
      <div class="col">
        <label class="form-label">Data</label>
        <input type="date" name="data_agendamento" value="<?= $agendamento['data_agendamento'] ?>" class="form-control" required>
      </div>
      <div class="col">
        <label class="form-label">Hora</label>
        <input type="time" name="hora" value="<?= $agendamento['hora'] ?>" class="form-control" required>
      </div>
    </div>

    <div class="mb-3">
      <label class="form-label">Observações</label>
      <textarea name="observacoes" class="form-control" rows="3"><?= $agendamento['observacoes'] ?></textarea>
    </div>

    <div class="mb-3">
      <label class="form-label">Status</label>
      <select name="status" class="form-select">
        <option <?= $agendamento['status'] == 'Agendado' ? 'selected' : '' ?>>Agendado</option>
        <option <?= $agendamento['status'] == 'Confirmado' ? 'selected' : '' ?>>Confirmado</option>
        <option <?= $agendamento['status'] == 'Cancelado' ? 'selected' : '' ?>>Cancelado</option>
      </select>
    </div>

    <button type="submit" name="atualizar" class="btn btn-success w-100">Salvar Alterações</button>
  </form>

  <div class="text-center mt-3">
    <a href="agendamentos.php" class="text-decoration-none">← Voltar</a>
  </div>
</div>

</body>
</html>
