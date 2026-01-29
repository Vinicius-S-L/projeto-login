<?php
session_start();

header('Content-Type: application/json');

// Verifica se o usuário está logado
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    echo json_encode(['error' => 'Acesso negado.']);
    exit;
}

// Dados do banco de dados (ajuste conforme sua configuração)
$db_host = 'localhost';
$db_name = 'bate-ponto'; // Substitua pelo nome do seu banco
$db_user = 'root'; // Substitua pelo seu usuário
$db_pass = ''; // Substitua pela sua senha

try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Obtém o user_id da sessão
    $user_id = $_SESSION['user_id'];

    // Prepara e executa a query para buscar os 3 últimos pontos do usuário
    $sql = "SELECT data, entrada, saida FROM pontos WHERE user_id = :user_id ORDER BY data DESC, id DESC LIMIT 3";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':user_id', $user_id);
    $stmt->execute();

    // Pega os resultados
    $historico = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Retorna os dados em JSON
    echo json_encode($historico);
} catch (PDOException $e) {
    echo json_encode(['error' => 'Erro no banco de dados: ' . $e->getMessage()]);
}
