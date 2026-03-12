<?php require_once '../includes/header.php'; ?>

    <section class="section">
        <div class="container">
            <div class="section-subtitle">O QUE TÁ ROLANDO?</div>
            <h1 class="section-title">MODALIDADES</h1>

            <div class="cards-grid">
                <?php
                $modalidades = [
                    ['nome' => 'VÔLEI FEMININO', 'icon' => '🏐', 'partidas' => 16, 'descricao' => 'Equipes Femininas - Quadra 1'],
                    ['nome' => 'VÔLEI MASCULINO', 'icon' => '🏐', 'partidas' => 16, 'descricao' => 'Equipes Masculinas - Quadra 1'],
                    ['nome' => 'FUTSAL FEMININO', 'icon' => '⚽', 'partidas' => 12, 'descricao' => 'Futsal Feminino - Ginásio'],
                    ['nome' => 'FUTSAL MASCULINO', 'icon' => '⚽', 'partidas' => 12, 'descricao' => 'Futsal Masculino - Ginásio'],
                    ['nome' => 'XADREZ', 'icon' => '♟️', 'partidas' => 8, 'descricao' => 'Torneio Individual'],
                    ['nome' => 'DAMAS', 'icon' => '🎯', 'partidas' => 8, 'descricao' => 'Torneio Individual'],
                    ['nome' => 'PING PONG', 'icon' => '🏓', 'partidas' => 6, 'descricao' => 'Torneio Individual'],
                ];

                foreach ($modalidades as $mod):
                ?>
                    <div class="card">
                        <div style="font-size: 2.5rem; margin-bottom: 1rem;"><?php echo $mod['icon']; ?></div>
                        <div class="card-title"><?php echo $mod['nome']; ?></div>
                        <div class="card-subtitle"><?php echo $mod['descricao']; ?></div>
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 1rem;">
                            <span style="color: var(--primary); font-weight: bold;"><?php echo $mod['partidas']; ?> PARTIDAS</span>
                            <a href="../pages/confrontos.php" style="color: var(--primary); text-decoration: none;">→</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

<?php require_once '../includes/footer.php'; ?>
