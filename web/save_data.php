<?php
session_start();

// Verifica se a requisição é um POST e se o usuário está logado
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    // Pega os dados JSON da requisição
    $json_data = file_get_contents('php://input');
    $data = json_decode($json_data, true);

    if (isset($data['entrada']) && isset($data['saida'])) {
        // Dados do banco de dados (ajuste conforme sua configuração)
        $db_host = 'localhost';
        $db_name = 'bate-ponto'; // Substitua pelo nome do seu banco
        $db_user = 'root'; // Substitua pelo seu usuário
        $db_pass = ''; // Substitua pela sua senha

        try {
            $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8", $db_user, $db_pass);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Prepara a query SQL
            $sql = "INSERT INTO pontos (user_id, data, entrada, saida) VALUES (:user_id, :data, :entrada, :saida)";
            $stmt = $pdo->prepare($sql);

            // Obtém os dados do usuário e a data atual
            $user_id = $_SESSION['user_id'];
            $today = date("Y-m-d");

            // Executa a query
            $stmt->bindParam(':user_id', $user_id);
            $stmt->bindParam(':data', $today);
            $stmt->bindParam(':entrada', $data['entrada']);
            $stmt->bindParam(':saida', $data['saida']);
            $stmt->execute();

            echo json_encode(['success' => true]);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Erro no banco de dados: ' . $e->getMessage()]);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Dados de entrada e saída ausentes.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Acesso negado.']);
}
