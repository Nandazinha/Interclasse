<?php
/**
 * Configuração de Banco de Dados - Interclasse ETEC 2026
 * Use com Laragon/MySQL
 */

// Configurações do Banco de Dados
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '260908');
define('DB_NAME', 'interclasse_etec');
define('DB_PORT', 3306);

// Criar conexão
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);

// Verificar conexão
if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}

// Definir charset UTF-8
$conn->set_charset("utf8mb4");

// Função para executar queries com segurança
function executarQuery($sql) {
    global $conn;
    $result = $conn->query($sql);
    if (!$result) {
        die("Erro na query: " . $conn->error);
    }
    return $result;
}

// Função para preparar e executar queries com parâmetros
function prepararQuery($sql, $tipos, $params) {
    global $conn;
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        die("Erro ao preparar query: " . $conn->error);
    }
    $stmt->bind_param($tipos, ...$params);
    $stmt->execute();
    return $stmt;
}

// Função para obter um resultado
function obterUm($sql) {
    $result = executarQuery($sql);
    return $result->fetch_assoc();
}

// Função para obter todos os resultados
function obterTodos($sql) {
    $result = executarQuery($sql);
    $dados = [];
    while ($row = $result->fetch_assoc()) {
        $dados[] = $row;
    }
    return $dados;
}

// Iniciar sessão
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
