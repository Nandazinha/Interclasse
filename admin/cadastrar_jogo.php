<?php
include("../includes/conexao.php");
include("../css/style.css");


if (isset($_POST['cadastrar'])) {

    $modalidade = $_POST['modalidade'];
    $turma1 = $_POST['turma1'];
    $turma2 = $_POST['turma2'];
    $data = $_POST['data'];
    $hora = $_POST['hora'];

    $sql = "INSERT INTO jogos
(modalidade_id,turma1_id,turma2_id,data,hora,status)
VALUES
('$modalidade','$turma1','$turma2','$data','$hora','agendado')";

    $conn->query($sql);
}
