<?php
session_start();
include("includes/conexao.php");
include("includes/header.php");
?>

<div class="hero">

    <h1>INTERCLASSE</h1>
    <p>Sistema de Jogos da ETEC</p>

</div>

<div class="container">

    <h2>Área Administrativa</h2>

    <?php if (!isset($_SESSION['usuario'])) { ?>

        <form method="POST">

            <input type="text" name="usuario" placeholder="Usuário">

            <input type="password" name="senha" placeholder="Senha">

            <button name="login">Entrar</button>

        </form>

        <?php

        if (isset($_POST['login'])) {

            $usuario = $_POST['usuario'];
            $senha = hash("sha256", $_POST['senha']);

            $sql = "SELECT * FROM usuarios 
WHERE usuario='$usuario' AND senha='$senha'";

            $result = $conn->query($sql);

            if ($result->num_rows > 0) {

                $_SESSION['usuario'] = $usuario;

                header("Location: admin/dashboard.php");
            } else {

                echo "<p>Login inválido</p>";
            }
        }

        ?>

    <?php } else { ?>

        <div class="card">

            <p>Você está logado como administrador.</p>

            <a href="admin/dashboard.php">
                <button>Painel Administrativo</button>
            </a>

            <a href="auth/logout.php">
                <button>Sair</button>
            </a>

        </div>

    <?php } ?>

</div>

<?php include("includes/footer.php"); ?>