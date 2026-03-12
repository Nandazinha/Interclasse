<?php
require_once 'config.php';
require_once 'functions.php';
$usuario = obterUsuarioLogado();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Interclasse ETEC 2026</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="dark-theme">
    <!-- Navbar -->
    <nav class="navbar">
        <div class="container">
            <div class="navbar-brand">
                <a href="index.php" class="logo">
                    <span class="inter">INTER</span><span class="classe">CLASSE</span>
                </a>
            </div>
            
            <ul class="navbar-menu">
                <li><a href="index.php">Sobre</a></li>
                <li><a href="pages/modalidades.php">Modalidades</a></li>
                <li><a href="pages/confrontos.php">Confrontos</a></li>
                <li><a href="pages/calendario.php">Calendário</a></li>
                <li><a href="pages/times.php">Times</a></li>
                <li><a href="pages/jogadores.php">Jogadores</a></li>
                <li><a href="pages/campeoes.php">Chaves</a></li>
            </ul>

            <div class="navbar-auth">
                <?php if ($usuario): ?>
                    <span class="user-name"><?php echo sanitizar($usuario['nome']); ?></span>
                    <a href="logout.php" class="btn-logout">Sair</a>
                <?php else: ?>
                    <a href="login.php" class="btn-login">Login</a>
                <?php endif; ?>
            </div>

            <button class="menu-toggle" id="menuToggle">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </nav>

    <script>
        document.getElementById('menuToggle')?.addEventListener('click', function() {
            document.querySelector('.navbar-menu').classList.toggle('active');
        });
    </script>
</body>
</html>
