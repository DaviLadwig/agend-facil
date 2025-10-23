<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Bem-vindo - Sistema de Agendamento</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>

    body {
    font-family: -apple-system, BlinkMacSystemFont, sans-serif;
    background: #134ad9;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    overflow-y: hidden;
}


.mb-4{
  color: white;
  font-size: 5rem;
  font-weight: 700;
}

.mt-5{
  color: white;
  display: flex;
  align-items: center;
  flex-direction: column;
}

.btn{
  width: 300px;
  height: 40px;
  font-size: 1.2rem;
  font-weight: 700;
}
.texto-fnd{
  display: flex;
  flex-direction: column;
  
}

.fundo{
  padding-bottom: 100px;
  width: 100%;
}

  </style>

</head>


<body class= "text-center">

    <header>
      <nav class="navegacao">
        <img src="assets/images/Agend (1).png" alt="" width="440px">
      </nav>
    </header>

    <div class="fundo">
      <div class="container mt-5">
          <divc class="texto-fnd">
            <h1 class="mb-4">Bem-vindo ao Sistema de Agendamento</h1>
            <p class="lead">Agende seu horário de forma simples e rápida.</p>
          </divc>
      
          <a href="pages/login.php" class="btn btn-warning mt-3">Entrar como Administrador</a>
          <a href="pages/novo_agendamento.php" class="btn btn-success mt-3">Fazer Agendamento</a>
        </div>

    
    </div>
  
</body>
</html>
