<?php
include("includes/header.php");
include("includes/conexao.php");

$sql = "SELECT * FROM jogos ORDER BY data";
$result = $conn->query($sql);
?>

<div class="container">

    <h2>Calendário de Jogos</h2>

    <?php while ($row = $result->fetch_assoc()) { ?>

        <div class="card">

            Data: <?php echo $row['data']; ?>

            <br>

            Hora: <?php echo $row['hora']; ?>

        </div>

    <?php } ?>

</div>

<?php include("includes/footer.php"); ?>