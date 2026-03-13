<?php
include("includes/header.php");
include("includes/conexao.php");

$sql = "SELECT * FROM turmas ORDER BY pontos DESC";
$result = $conn->query($sql);
?>

<div class="container">

    <h2>Ranking de Turmas</h2>

    <?php while ($row = $result->fetch_assoc()) { ?>

        <div class="card">

            <h3><?php echo $row['nome']; ?></h3>

            <p><?php echo $row['pontos']; ?> pontos</p>

        </div>

    <?php } ?>

</div>

<?php include("includes/footer.php"); ?>