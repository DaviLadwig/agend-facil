<?php include('../includes/db_connect.php'); ?>

<?php
if (isset($_POST['salvar'])) {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $telefone = $_POST['telefone'];
    $data = $_POST['data_agendamento'];
    $hora = $_POST['hora'];
    $obs = $_POST['observacoes'];

    $sql = "INSERT INTO agendamentos (nome, email, telefone, data_agendamento, hora, observacoes) 
            VALUES ('$nome', '$email', '$telefone', '$data', '$hora', '$obs')";

    if ($conn->query($sql) === TRUE) {
        $msg = "Agendamento realizado com sucesso!";
    } else {
        $erro = "Erro ao agendar: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Novo Agendamento</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <h2 class="text-center mb-4">Agendar Horário</h2>

  <?php if(isset($msg)) echo "<div class='alert alert-success'>$msg</div>"; ?>
  <?php if(isset($erro)) echo "<div class='alert alert-danger'>$erro</div>"; ?>

  <form method="POST" class="card p-4 shadow-sm">
    <div class="mb-3">
      <label class="form-label">Nome</label>
      <input type="text" name="nome" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">E-mail</label>
      <input type="email" name="email" class="form-control">
    </div>

    <div class="mb-3">
      <label class="form-label">Telefone</label>
      <input type="text" name="telefone" class="form-control">
    </div>

    <div class="row mb-3">
      <div class="col">
        <label class="form-label">Data</label>
        <input type="date" name="data_agendamento" class="form-control" required>
      </div>
      <div class="col">
        <label class="form-label">Hora</label>
        <input type="time" name="hora" class="form-control" required>
      </div>
    </div>

    <div class="mb-3">
      <label class="form-label">Observações</label>
      <textarea name="observacoes" class="form-control" rows="3"></textarea>
    </div>

    <button type="submit" name="salvar" class="btn btn-primary w-100">Confirmar Agendamento</button>
  </form>

  <div class="text-center mt-3">
    <a href="../index.php" class="text-decoration-none">Voltar</a>
  </div>
</div>

</body>
</html>
