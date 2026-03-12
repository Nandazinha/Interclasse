<?php
/**
 * Funções Auxiliares - Interclasse ETEC 2026
 */

// Função para sanitizar entrada
function sanitizar($input) {
    if ($input === null || $input === '') {
        return '';
    }
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

// Função para validar email
function validarEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Função para fazer hash de senha
function hashSenha($senha) {
    return password_hash($senha, PASSWORD_BCRYPT);
}

// Função para verificar senha
function verificarSenha($senha, $hash) {
    return password_verify($senha, $hash);
}

// Função para redirecionar
function redirecionar($url) {
    header("Location: " . $url);
    exit();
}

// Função para obter usuário logado
function obterUsuarioLogado() {
    if (isset($_SESSION['usuario_id'])) {
        global $conn;
        $id = $_SESSION['usuario_id'];
        $result = $conn->query("SELECT * FROM usuarios WHERE id = $id");
        return $result->fetch_assoc();
    }
    return null;
}

// Função para verificar se está logado
function estaLogado() {
    return isset($_SESSION['usuario_id']);
}

// Função para fazer logout
function fazerLogout() {
    session_destroy();
    redirecionar('index.php');
}

// Função para obter todas as modalidades
function obterModalidades() {
    global $conn;
    $result = $conn->query("SELECT * FROM modalidades ORDER BY nome");
    $modalidades = [];
    while ($row = $result->fetch_assoc()) {
        $modalidades[] = $row;
    }
    return $modalidades;
}

// Função para obter todos os times
function obterTimes() {
    global $conn;
    $result = $conn->query("SELECT * FROM times ORDER BY nome");
    $times = [];
    while ($row = $result->fetch_assoc()) {
        $times[] = $row;
    }
    return $times;
}

// Função para obter todos os jogadores
function obterJogadores($time_id = null) {
    global $conn;
    $sql = "SELECT * FROM jogadores";
    if ($time_id) {
        $sql .= " WHERE time_id = $time_id";
    }
    $sql .= " ORDER BY nome";
    $result = $conn->query($sql);
    $jogadores = [];
    while ($row = $result->fetch_assoc()) {
        $jogadores[] = $row;
    }
    return $jogadores;
}

// Função para obter todas as partidas
function obterPartidas() {
    global $conn;
    $result = $conn->query("SELECT * FROM partidas ORDER BY data_hora DESC");
    $partidas = [];
    while ($row = $result->fetch_assoc()) {
        $partidas[] = $row;
    }
    return $partidas;
}

// Função para obter próximas partidas
function obterProximasPartidas($limite = 3) {
    global $conn;
    $agora = date('Y-m-d H:i:s');
    $result = $conn->query("SELECT p.*, t1.nome as time1, t2.nome as time2, m.nome as modalidade FROM partidas p LEFT JOIN times t1 ON p.time1_id = t1.id LEFT JOIN times t2 ON p.time2_id = t2.id LEFT JOIN modalidades m ON p.modalidade_id = m.id WHERE p.data_hora >= '$agora' ORDER BY p.data_hora ASC LIMIT $limite");
    $partidas = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $partidas[] = $row;
        }
    }
    return $partidas;
}

// Função para obter campeões
function obterCampeoes() {
    global $conn;
    $result = $conn->query("SELECT * FROM campeoes ORDER BY posicao ASC");
    $campeoes = [];
    while ($row = $result->fetch_assoc()) {
        $campeoes[] = $row;
    }
    return $campeoes;
}

// Função para formatar data
function formatarData($data) {
    $timestamp = strtotime($data);
    return strftime('%d/%m/%Y', $timestamp);
}

// Função para formatar hora
function formatarHora($hora) {
    $timestamp = strtotime($hora);
    return strftime('%H:%M', $timestamp);
}

// Função para formatar data e hora
function formatarDataHora($dataHora) {
    $timestamp = strtotime($dataHora);
    return strftime('%d/%m/%Y %H:%M', $timestamp);
}

// Função para obter dia da semana
function obterDiaSemana($data) {
    $dias = ['Domingo', 'Segunda', 'Terça', 'Quarta', 'Quinta', 'Sexta', 'Sábado'];
    $timestamp = strtotime($data);
    return $dias[date('w', $timestamp)];
}

// Função para gerar token CSRF
function gerarTokenCSRF() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Função para verificar token CSRF
function verificarTokenCSRF($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Função para enviar JSON
function enviarJSON($dados, $statusCode = 200) {
    header('Content-Type: application/json');
    http_response_code($statusCode);
    echo json_encode($dados);
    exit();
}
?>
