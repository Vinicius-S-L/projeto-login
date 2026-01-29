<?php
// Conexão (mesma do login.php)
$host = 'localhost';
$usuario = 'root';
$senha = '';
$banco = 'bate-ponto';

$conn = new mysqli($host, $usuario, $senha, $banco);
if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = trim($_POST['nome']);
    $idade = (int) $_POST['idade'];
    $sexo = strtoupper(trim($_POST['sexo']));
    $cpf = trim($_POST['cpf']);  // Tratado como string (melhor!)
    $senha = trim($_POST['senha']);

    // Validações básicas
    if (strlen($cpf) !== 11 || !ctype_digit($cpf)) {
        die("CPF deve ter exatamente 11 dígitos numéricos.");
    }
    if (!in_array($sexo, ['M', 'F'])) {
        die("Sexo deve ser M ou F.");
    }
    if (strlen($senha) < 6) {
        die("Senha deve ter no mínimo 6 caracteres.");
    }

    // INSERT seguro
    $sql = "INSERT INTO registro (nome, idade, sexo, CPF, senha) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        die("Erro no prepare: " . $conn->error);
    }

    // Bind: s=string, i=integer

    $stmt->bind_param("sisss", $nome, $idade, $sexo, $cpf, $senha);

    if ($stmt->execute()) {
        // Sucesso → redireciona para login com mensagem (você pode exibir no login)
        session_start();
        $_SESSION['registro_sucesso'] = "Funcionário registrado com sucesso! Faça login.";
        header("Location: index-login.php");
        exit;
    } else {
        // Erro (ex.: CPF duplicado se você adicionar UNIQUE)
        echo "Erro ao registrar: " . $stmt->error;
    }

    $stmt->close();
} else {
    header("Location: registra.html");
    exit;
}

$conn->close();
