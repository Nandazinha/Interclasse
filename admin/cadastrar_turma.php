<?php
include("../includes/conexao.php");

if (isset($_POST['cadastrar'])) {

    $nome = $_POST['nome'];

    $sql = "INSERT INTO turmas(nome) VALUES('$nome')";
    $conn->query($sql);

    echo "Turma cadastrada!";
}
?>

<form method="POST">

    <input name="nome" placeholder="Nome da turma">

    <button name="cadastrar">Cadastrar</button>

</form>