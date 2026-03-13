<?php
include("../includes/conexao.php");

if (isset($_POST['salvar'])) {

    $jogo = $_POST['jogo'];
    $p1 = $_POST['placar1'];
    $p2 = $_POST['placar2'];

    $sql = "UPDATE jogos SET placar1='$p1',placar2='$p2',status='finalizado'
WHERE id='$jogo'";

    $conn->query($sql);
}
?>