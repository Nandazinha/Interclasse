<?php

session_start();
include("../includes/conexao.php");

if (isset($_POST['login'])) {

    $usuario = $_POST['usuario'];
    $senha = hash("sha256", $_POST['senha']);

    $sql = "SELECT * FROM usuarios
WHERE usuario='$usuario' AND senha='$senha'";

    $result = $conn->query($sql);

    if ($result->num_rows > 0) {

        $_SESSION['usuario'] = $usuario;

        header("Location: ../admin/dashboard.php");
    } else {

        echo "Login inválido";
    }
}

?>

<form method="POST">

    <input name="usuario" placeholder="Usuário">

    <input type="password" name="senha" placeholder="Senha">

    <button name="login">Entrar</button>

</form>