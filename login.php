<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

if (estaLogado()) {
    redirecionar('index.php');
}

$erro = '';
$sucesso = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = sanitizar($_POST['usuario'] ?? '');
    $senha = $_POST['senha'] ?? '';

    if (empty($usuario) || empty($senha)) {
        $erro = 'Usuário e senha são obrigatórios';
    } else {
        $result = $conn->query("SELECT * FROM usuarios WHERE usuario = '$usuario'");
        $user = $result->fetch_assoc();

        if ($user && verificarSenha($senha, $user['senha'])) {
            $_SESSION['usuario_id'] = $user['id'];
            redirecionar('index.php');
        } else {
            $erro = 'Usuário ou senha inválidos';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Interclasse ETEC 2026</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="dark-theme">
    <div style="min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 2rem;">
        <div style="background-color: var(--bg-secondary); border: 1px solid var(--border); border-radius: 8px; padding: 2rem; max-width: 400px; width: 100%;">
            <h1 style="margin-bottom: 2rem; text-align: center;">
                <span style="color: var(--text-primary);">INTER</span><span style="color: var(--primary);">CLASSE</span>
            </h1>

            <?php if ($erro): ?>
                <div style="background-color: rgba(255, 68, 68, 0.1); border: 1px solid var(--primary); color: var(--primary); padding: 1rem; border-radius: 4px; margin-bottom: 1rem;">
                    <?php echo $erro; ?>
                </div>
            <?php endif; ?>

            <?php if ($sucesso): ?>
                <div style="background-color: rgba(68, 255, 68, 0.1); border: 1px solid #44ff44; color: #44ff44; padding: 1rem; border-radius: 4px; margin-bottom: 1rem;">
                    <?php echo $sucesso; ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label>Usuário / RM</label>
                    <input type="text" name="usuario" required>
                </div>

                <div class="form-group">
                    <label>Senha</label>
                    <input type="password" name="senha" required>
                </div>

                <button type="submit" class="btn-primary" style="width: 100%; padding: 1rem;">ENTRAR</button>
            </form>

            <div style="text-align: center; margin-top: 1rem; color: var(--text-secondary); font-size: 0.9rem;">
                Cadastro? Fale com a Coordenação
            </div>

            <div style="text-align: center; margin-top: 1rem;">
                <a href="index.php" style="color: var(--primary); text-decoration: none;">Voltar para Home</a>
            </div>
        </div>
    </div>
</body>
</html>
