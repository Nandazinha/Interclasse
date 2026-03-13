<?php
include("includes/header.php");
include("includes/conexao.php");

$sql = "SELECT * FROM jogos";
$result = $conn->query($sql);
?>

<div class="container">

    <h2>Confrontos</h2>

    <?php while ($row = $result->fetch_assoc()) { ?>

        <div class="card">

            Jogo <?php echo $row['id']; ?>

            <br>

            Placar:
            <?php echo $row['placar1']; ?>
            x
            <?php echo $row['placar2']; ?>

        </div>

    <?php } ?>

</div>

<?php include("includes/footer.php"); ?>