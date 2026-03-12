<?php
// config.php - Arquivo de configuracao central do projeto

// ============================================
// CONFIGURACOES DE BANCO DE DADOS
// ============================================

// Descomente e configure quando usar banco de dados real
/*
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', 'sua_senha');
define('DB_NAME', 'interclasse_etec_2026');
define('DB_PORT', 3306);
*/

// ============================================
// CONFIGURACOES DE SESSAO
// ============================================

define('SESSION_NAME', 'INTERCLASSE_SESSION');
define('SESSION_TIMEOUT', 3600); // 1 hora em segundos
define('SESSION_COOKIE_SECURE', false); // true em producao com HTTPS
define('SESSION_COOKIE_HTTPONLY', true);
define('SESSION_COOKIE_SAMESITE', 'Lax');

// ============================================
// CONFIGURACOES DE SEGURANCA
// ============================================

define('SITE_URL', 'http://localhost/interclasse/');
define('SITE_NAME', 'INTERCLASSE ETEC 2026');
define('SITE_DESCRIPTION', 'Sistema de gestao do Interclasse da ETEC 2026');

// Chave para criptografia (gerar uma chave segura)
define('ENCRYPTION_KEY', 'sua_chave_secreta_aqui_32_caracteres');

// ============================================
// CONFIGURACOES DE EMAIL
// ============================================

define('MAIL_HOST', 'smtp.gmail.com');
define('MAIL_PORT', 587);
define('MAIL_USER', 'seu_email@gmail.com');
define('MAIL_PASS', 'sua_senha_app');
define('MAIL_FROM', 'noreply@interclasse.etec.br');
define('MAIL_FROM_NAME', 'INTERCLASSE ETEC 2026');

// ============================================
// CONFIGURACOES DE TIMEZONE
// ============================================

define('TIMEZONE', 'America/Sao_Paulo');
date_default_timezone_set(TIMEZONE);

// ============================================
// CONFIGURACOES DE DEBUG
// ============================================

define('DEBUG_MODE', true); // false em producao
define('LOG_ERRORS', true);
define('LOG_FILE', __DIR__ . '/logs/error.log');

// ============================================
// FUNCOES UTEIS
// ============================================

/**
 * Conectar ao banco de dados
 * Descomente quando usar banco de dados real
 */
/*
function conectarBD() {
    try {
        $conn = new mysqli(
            DB_HOST,
            DB_USER,
            DB_PASS,
            DB_NAME,
            DB_PORT
        );

        if ($conn->connect_error) {
            throw new Exception('Erro na conexao: ' . $conn->connect_error);
        }

        $conn->set_charset('utf8mb4');
        return $conn;
    } catch (Exception $e) {
        if (DEBUG_MODE) {
            die('Erro: ' . $e->getMessage());
        } else {
            die('Erro ao conectar ao banco de dados');
        }
    }
}
*/

/**
 * Registrar erros em log
 */
function registrarLog($mensagem, $tipo = 'INFO')
{
    if (!LOG_ERRORS) return;

    $data = date('Y-m-d H:i:s');
    $log = "[{$data}] [{$tipo}] {$mensagem}\n";

    // Criar diretorio de logs se nao existir
    if (!is_dir(__DIR__ . '/logs')) {
        mkdir(__DIR__ . '/logs', 0755, true);
    }

    file_put_contents(LOG_FILE, $log, FILE_APPEND);
}

/**
 * Sanitizar entrada do usuario
 */
function sanitizar($dados)
{
    if (is_array($dados)) {
        return array_map('sanitizar', $dados);
    }
    return htmlspecialchars(trim($dados), ENT_QUOTES, 'UTF-8');
}

/**
 * Validar email
 */
function validarEmail($email)
{
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * Redirecionar com seguranca
 */
function redirecionar($url)
{
    if (headers_sent()) {
        echo '<script>window.location.href="' . htmlspecialchars($url) . '";</script>';
    } else {
        header('Location: ' . $url);
    }
    exit;
}

/**
 * Gerar token CSRF
 */
function gerarTokenCSRF()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Validar token CSRF
 */
function validarTokenCSRF($token)
{
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Criptografar senha
 */
function criptografarSenha($senha)
{
    return password_hash($senha, PASSWORD_BCRYPT, ['cost' => 12]);
}

/**
 * Verificar senha
 */
function verificarSenha($senha, $hash)
{
    return password_verify($senha, $hash);
}

/**
 * Obter IP do usuario
 */
function obterIPUsuario()
{
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        $ip = $_SERVER['REMOTE_ADDR'];
    }
    return filter_var($ip, FILTER_VALIDATE_IP) ? $ip : 'DESCONHECIDO';
}

/**
 * Formatar data
 */
function formatarData($data, $formato = 'd/m/Y H:i:s')
{
    return date($formato, strtotime($data));
}

/**
 * Iniciar sessao segura
 */
function iniciarSessao()
{
    if (session_status() === PHP_SESSION_NONE) {
        session_name(SESSION_NAME);
        session_set_cookie_params([
            'lifetime' => SESSION_TIMEOUT,
            'path' => '/',
            'domain' => '',
            'secure' => SESSION_COOKIE_SECURE,
            'httponly' => SESSION_COOKIE_HTTPONLY,
            'samesite' => SESSION_COOKIE_SAMESITE
        ]);
        session_start();

        // Validar timeout de sessao
        if (isset($_SESSION['ultimo_acesso'])) {
            if (time() - $_SESSION['ultimo_acesso'] > SESSION_TIMEOUT) {
                session_destroy();
                redirecionar(SITE_URL . 'login.html');
            }
        }
        $_SESSION['ultimo_acesso'] = time();
    }
}

// ============================================
// DADOS DE TESTE (REMOVER EM PRODUCAO)
// ============================================

// Array com usuarios de teste
$USUARIOS_TESTE = array(
    'organizacao' => array(
        'user1' => 'senha123',
        'admin' => 'admin123'
    ),
    'aluno' => array(
        'aluno1' => 'senha123',
        'aluno2' => 'senha456'
    )
);

// ============================================
// INICIALIZACOES
// ============================================

// Iniciar sessao automaticamente
iniciarSessao();

// Registrar acesso
registrarLog('Acesso a pagina: ' . $_SERVER['REQUEST_URI']);
