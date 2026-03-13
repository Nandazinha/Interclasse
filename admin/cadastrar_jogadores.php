<?php
include("../includes/conexao.php");
include("../css/style.css");

if (isset($_POST['cadastrar'])) {

    $nome = $_POST['nome'];
    $numero = $_POST['numero'];
    $posicao = $_POST['posicao'];
    $turma = $_POST['turma'];

    $sql = "INSERT INTO jogadores(nome,numero,posicao,turma_id)
VALUES('$nome','$numero','$posicao','$turma')";

    $conn->query($sql);
}
?>

<form method="POST">

    <input name="nome" placeholder="Nome">

    <input name="numero" placeholder="Número">

    <input name="posicao" placeholder="Posição">

    <select name="turma">

        <?php

        $sql = "SELECT * FROM turmas";
        $result = $conn->query($sql);

        while ($row = $result->fetch_assoc()) {

            echo "<option value='" . $row['id'] . "'>" . $row['nome'] . "</option>";
        }

        ?>

    </select>

    <button name="cadastrar">Cadastrar</button>

</form>