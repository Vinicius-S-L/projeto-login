<?php
session_start();

// Configuração da conexão com o banco (ajustado para o seu banco real)
$host = 'localhost';
$usuario = 'root';      // padrão XAMPP
$senha = '';            // padrão XAMPP (sem senha)
$banco = 'bate-ponto';  // Nome exato do seu banco

// Conecta ao banco
$conn = new mysqli($host, $usuario, $senha, $banco);

// Verifica conexão
if ($conn->connect_error) {
    die("Falha na conexão com o banco: " . $conn->connect_error);
}

// Charset para suportar acentos (importante para 'joão', '@joão1234' etc.)
$conn->set_charset("utf8mb4");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username_input = trim($_POST['username']);
    $password_input = trim($_POST['password']);

    // Consulta segura: assumindo que o login é feito com o campo "nome" (como no seu exemplo 'joão')
    // Se preferir logar com CPF, veja a alternativa abaixo
    $sql = "SELECT nome, senha, CPF, idade, sexo FROM registro WHERE nome = ?";

    $stmt = $conn->prepare($sql);

    if ($stmt === false) {
        die("Erro no prepare: " . $conn->error . "<br>Query usada: " . $sql);
    }

    $stmt->bind_param("s", $username_input);  // "s" = string (nome é varchar)
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Verifica senha (em texto plano, como no seu banco)
        if ($user['senha'] === $password_input) {
            // Login OK
            $_SESSION['loggedin'] = true;
            $_SESSION['user'] = [
                'nome'     => $user['nome'],
                'cpf'      => $user['CPF'],  // Será número inteiro (sem pontos)
                'idade'    => $user['idade'],
                'sexo'     => $user['sexo']
            ];
            $_SESSION['user_id'] = $user['nome'];  // Ou use CPF se preferir

            unset($_SESSION['login_error']);
            header("Location: ../web/index-web.php");
            exit;
        }
    }

    // Login falhou
    $_SESSION['login_error'] = "Nome de usuário ou senha incorretos.";
    header("Location: index-login.html");
    exit;
} else {
    header("Location: index-login.html");
    exit;
}

$conn->close();
