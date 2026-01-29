<?php session_start(); ?>
<!doctype html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login</title>
  <link rel="stylesheet" href="estilos/login.css" />
</head>

<body>
  <!-- Exibe a mensagem se ela existir -->
  <?php
  if (isset($_SESSION['mensagem_sucesso'])) {
    echo '<p style="color: green;">' . $_SESSION['mensagem_sucesso'] . '</p>';
    unset($_SESSION['mensagem_sucesso']); // Limpa a mensagem após exibir
  }
  ?>
  <div class="login-container">
    <h2>Acesso à sua conta</h2>
    <form action="login.php" method="POST">
      <div class="input-group">
        <label for="username">ID do Usuário:</label>
        <input type="text" id="username" name="username" required />
      </div>
      <div class="input-group">
        <label for="password">Senha:</label>
        <input type="password" id="password" name="password" required />
      </div>
      <button type="submit">Entrar</button>
    </form>
    <a href="registra.html"><button id="registrar" type="button">Registrar contar</button></a>
  </div>
</body>

</html>