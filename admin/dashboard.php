<?php

session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: ../index.php");
    exit();
}

include("../includes/conexao.php");

/* CONTADORES */

$turmas = $conn->query("SELECT COUNT(*) as total FROM turmas")->fetch_assoc()['total'];
$jogadores = $conn->query("SELECT COUNT(*) as total FROM jogadores")->fetch_assoc()['total'];
$jogos = $conn->query("SELECT COUNT(*) as total FROM jogos")->fetch_assoc()['total'];
$modalidades = $conn->query("SELECT COUNT(*) as total FROM modalidades")->fetch_assoc()['total'];

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">
    <title>Painel Administrativo</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

    <div class="admin-container">

        <h1 class="admin-title">Painel da Organização</h1>

        <div class="admin-info">
            <p>Bem-vinda, <?php echo $_SESSION['usuario']; ?> 👋</p>
        </div>


        <!-- ESTATÍSTICAS -->

        <div class="dashboard">

            <div class="dashboard-card">
                <h3>Turmas</h3>
                <p><?php echo $turmas; ?></p>
            </div>

            <div class="dashboard-card">
                <h3>Jogadores</h3>
                <p><?php echo $jogadores; ?></p>
            </div>

            <div class="dashboard-card">
                <h3>Jogos</h3>
                <p><?php echo $jogos; ?></p>
            </div>

            <div class="dashboard-card">
                <h3>Modalidades</h3>
                <p><?php echo $modalidades; ?></p>
            </div>

        </div>


        <!-- GERENCIAMENTO -->

        <h2 style="margin-top:40px;">Gerenciamento</h2>

        <div class="admin-grid">

            <div class="admin-card">
                <h3>Cadastrar Turma</h3>
                <a class="admin-btn" href="cadastrar_turma.php">Abrir</a>
            </div>

            <div class="admin-card">
                <h3>Cadastrar Modalidade</h3>
                <a class="admin-btn" href="cadastrar_modalidade.php">Abrir</a>
            </div>

            <div class="admin-card">
                <h3>Cadastrar Jogador</h3>
                <a class="admin-btn" href="cadastrar_jogador.php">Abrir</a>
            </div>

            <div class="admin-card">
                <h3>Cadastrar Jogo</h3>
                <a class="admin-btn" href="cadastrar_jogo.php">Abrir</a>
            </div>

            <div class="admin-card">
                <h3>Registrar Placar</h3>
                <a class="admin-btn" href="registrar_placar.php">Abrir</a>
            </div>

            <div class="admin-card">
                <h3>Lista de Jogos</h3>
                <a class="admin-btn" href="listar_jogos.php">Abrir</a>
            </div>

            <div class="admin-card">
                <h3>Sair</h3>
                <a class="admin-btn" href="../auth/logout.php">Logout</a>
            </div>

        </div>

    </div>

</body>

</html>