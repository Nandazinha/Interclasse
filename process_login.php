<?php
// process_login.php - Processamento de login

session_start();

// Simulacao de banco de dados (em producao, usar banco de dados real)
$usuarios = array(
    'organizacao' => array(
        'user1' => 'senha123',
        'admin' => 'admin123'
    ),
    'aluno' => array(
        'aluno1' => 'senha123',
        'aluno2' => 'senha456'
    )
);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $tipo_login = isset($_POST['tipo_login']) ? $_POST['tipo_login'] : 'aluno';

    // Validacao basica
    if (empty($username) || empty($password)) {
        $_SESSION['erro'] = 'Usuario e senha sao obrigatorios';
        header('Location: login.html');
        exit;
    }

    // Verificacao de credenciais (simulada)
    if (isset($usuarios[$tipo_login][$username]) && $usuarios[$tipo_login][$username] === $password) {
        $_SESSION['usuario'] = $username;
        $_SESSION['tipo'] = $tipo_login;
        $_SESSION['logado'] = true;

        // Redirecionar para dashboard
        if ($tipo_login === 'organizacao') {
            header('Location: admin_dashboard.php');
        } else {
            header('Location: dashboard.php');
        }
        exit;
    } else {
        $_SESSION['erro'] = 'Usuario ou senha incorretos';
        header('Location: login.html');
        exit;
    }
} else {
    header('Location: login.html');
    exit;
}
?>