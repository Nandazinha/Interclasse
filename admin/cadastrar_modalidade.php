<?php

include("../includes/conexao.php");

if (isset($_POST['cadastrar'])) {

    $nome = $_POST['nome'];

    $sql = "INSERT INTO modalidades(nome)
VALUES('$nome')";

    $conn->query($sql);
}

?>

<form method="POST">

    <input name="nome" placeholder="Modalidade">

    <button name="cadastrar">Cadastrar</button>

</form>