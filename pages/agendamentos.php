<?php
session_start();
include('../includes/db_connect.php');

if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}

// Parâmetros de busca e filtro
$filtro_status = $_GET['status'] ?? '';
$busca = $_GET['busca'] ?? '';

// Paginação
$limite = 10;
$pagina_atual = isset($_GET['pagina']) && $_GET['pagina'] > 0 ? (int)$_GET['pagina'] : 1;
$offset = ($pagina_atual - 1) * $limite;

// Query base
$query_base = "FROM agendamentos WHERE 1";

if (!empty($filtro_status) && $filtro_status !== 'Todos') {
  $query_base .= " AND status='$filtro_status'";
}

if (!empty($busca)) {
  $busca_escapada = $conn->real_escape_string($busca);
  $query_base .= " AND (nome LIKE '%$busca_escapada%' OR data_agendamento LIKE '%$busca_escapada%')";
}

// Contagem total
$total_query = $conn->query("SELECT COUNT(*) AS total $query_base");
$total_registros = $total_query->fetch_assoc()['total'];
$total_paginas = ceil($total_registros / $limite);

// Dados paginados
$result = $conn->query("SELECT * $query_base ORDER BY data_agendamento DESC, hora ASC LIMIT $limite OFFSET $offset");

// Excluir agendamento
if (isset($_GET['excluir'])) {
  $id = $_GET['excluir'];
  $conn->query("DELETE FROM agendamentos WHERE id=$id");
  header("Location: agendamentos.php");
  exit;
}

// Parâmetros da URL
$params = [];
if ($filtro_status) $params['status'] = $filtro_status;
if ($busca) $params['busca'] = $busca;
$querystring_base = http_build_query($params);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Agendamentos</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="dashboard.php">Painel</a>
    <a href="../logout.php" class="btn btn-outline-light btn-sm">Sair</a>
  </div>
</nav>

<div class="container mt-4">
  <h3 class="mb-4">Gerenciar Agendamentos</h3>

  <!-- Filtros -->
  <form method="GET" class="row g-3 mb-4">
    <div class="col-md-4">
      <input type="text" name="busca" value="<?= htmlspecialchars($busca) ?>" class="form-control" placeholder="Buscar por nome ou data (AAAA-MM-DD)">
    </div>
    <div class="col-md-3">
      <select name="status" class="form-select">
        <option <?= $filtro_status == '' || $filtro_status == 'Todos' ? 'selected' : '' ?>>Todos</option>
        <option <?= $filtro_status == 'Agendado' ? 'selected' : '' ?>>Agendado</option>
        <option <?= $filtro_status == 'Confirmado' ? 'selected' : '' ?>>Confirmado</option>
        <option <?= $filtro_status == 'Cancelado' ? 'selected' : '' ?>>Cancelado</option>
      </select>
    </div>
    <div class="col-md-2">
      <button type="submit" class="btn btn-primary w-100">Filtrar</button>
    </div>
    <div class="col-md-2">
      <a href="agendamentos.php" class="btn btn-secondary w-100">Limpar</a>
    </div>
    <div class="col-md-1">
      <a href="exportar_agendamentos.php?<?= $querystring_base ?>" class="btn btn-success w-100" title="Exportar para Excel">📊</a>
    </div>
  </form>

  <!-- Tabela -->
  <div class="table-responsive shadow-sm">
    <table class="table table-striped align-middle text-center">
      <thead class="table-dark">
        <tr>
          <th>#</th>
          <th>Nome</th>
          <th>E-mail</th>
          <th>Telefone</th>
          <th>Data</th>
          <th>Hora</th>
          <th>Status</th>
          <th>Observações</th>
          <th>Ações</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($result->num_rows > 0): ?>
          <?php while($row = $result->fetch_assoc()): 
            $cor = match($row['status']) {
              'Confirmado' => 'success',
              'Cancelado'  => 'danger',
              default       => 'warning'
            };
          ?>
            <tr>
              <td><?= $row['id'] ?></td>
              <td><?= htmlspecialchars($row['nome']) ?></td>
              <td><?= htmlspecialchars($row['email']) ?></td>
              <td><?= htmlspecialchars($row['telefone']) ?></td>
              <td><?= date('d/m/Y', strtotime($row['data_agendamento'])) ?></td>
              <td><?= substr($row['hora'], 0, 5) ?></td>
              <td><span class="badge bg-<?= $cor ?>"><?= $row['status'] ?></span></td>
              <td><?= nl2br(htmlspecialchars($row['observacoes'])) ?></td>
              <td>
                <a href="editar_agendamento.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-primary">Editar</a>
                <a href="?excluir=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Excluir este agendamento?')">Excluir</a>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr>
            <td colspan="9" class="text-muted py-3">Nenhum agendamento encontrado.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <!-- Paginação -->
  <?php if ($total_paginas > 1): ?>
    <nav aria-label="Navegação de páginas" class="mt-4">
      <ul class="pagination justify-content-center">
        <?php
        $anterior = max(1, $pagina_atual - 1);
        $proxima = min($total_paginas, $pagina_atual + 1);
        ?>

        <li class="page-item <?= $pagina_atual == 1 ? 'disabled' : '' ?>">
          <a class="page-link" href="?<?= $querystring_base ?>&pagina=<?= $anterior ?>">Anterior</a>
        </li>

        <?php for ($i = 1; $i <= $total_paginas; $i++): ?>
          <li class="page-item <?= $pagina_atual == $i ? 'active' : '' ?>">
            <a class="page-link" href="?<?= $querystring_base ?>&pagina=<?= $i ?>"><?= $i ?></a>
          </li>
        <?php endfor; ?>

        <li class="page-item <?= $pagina_atual == $total_paginas ? 'disabled' : '' ?>">
          <a class="page-link" href="?<?= $querystring_base ?>&pagina=<?= $proxima ?>">Próximo</a>
        </li>
      </ul>
    </nav>
  <?php endif; ?>

  <div class="mt-4">
    <a href="dashboard.php" class="btn btn-secondary">← Voltar</a>
  </div>
</div>

</body>
</html>
