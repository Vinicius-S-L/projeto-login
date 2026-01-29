<?php
session_start();

// Verifica se o usuário está logado
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    // Se não estiver logado, redireciona para a página de login
    header("Location: index-login.html");
    exit;
}

// Obtém as informações do usuário da sessão
$user_info = $_SESSION['user'];
$user_id = $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bater Ponto</title>
    <link rel="stylesheet" href="style-web.css">
</head>

<body>
    <div class="container-principal">
        <div class="sidebar">
            <div class="perfil">
                <h2>Informações do Funcionário</h2>
                <div class="info">
                    <p><strong>Nome:</strong> <span id="nome-usuario"><?php echo htmlspecialchars($user_info['nome']); ?></span></p>
                    <p><strong>ID:</strong> <span id="id-usuario"><?php echo htmlspecialchars($user_id); ?></span></p>
                    <p><strong>CPF:</strong> <span id="cpf-usuario"><?php echo htmlspecialchars($user_info['cpf']); ?></span></p>
                </div>
            </div>
            <div class="horarios">
                <h3>Horários de Hoje:</h3>
                <p><strong>Entrada:</strong> <span id="entrada-horario">--:--</span></p>
                <p><strong>Saída:</strong> <span id="saida-horario">--:--</span></p>
            </div>
            <button id="botaoSair">Sair e Salvar Ponto</button>

            <div class="historico">
                <h3>Histórico de Pontos</h3>
                <ul id="lista-historico">
                    <li>Nenhum ponto registrado.</li>
                </ul>
            </div>
        </div>

        <div class="conteudo-ponto">
            <h1>Sistema de Ponto</h1>
            <p id="mensagem"></p>
            <button id="botaoPonto">Bater Ponto</button>
            <div id="registros">
                <h2>Seu Último Ponto:</h2>
                <p id="ultimoPonto"></p>
            </div>
        </div>
    </div>
    <script src="script-web.js"></script>
</body>

</html>