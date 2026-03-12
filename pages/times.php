<?php require_once '../includes/header.php'; ?>

    <section class="section">
        <div class="container">
            <div class="section-subtitle">NOSSOS MONSTROS:</div>
            <h1 class="section-title">TURMAS E JOGADORES</h1>

            <div class="cards-grid">
                <?php
                $times = [
                    ['nome' => '3DS', 'icon' => '🏐', 'modalidade' => 'VÔLEI FEMININO', 'jogadores' => 12, 'vitórias' => 5, 'derrotas' => 2],
                    ['nome' => '3DM', 'icon' => '⚽', 'modalidade' => 'FUTSAL MASCULINO', 'jogadores' => 11, 'vitórias' => 4, 'derrotas' => 3],
                    ['nome' => '3ADM', 'icon' => '🏐', 'modalidade' => 'VÔLEI MASCULINO', 'jogadores' => 12, 'vitórias' => 6, 'derrotas' => 1],
                    ['nome' => '3DI', 'icon' => '⚽', 'modalidade' => 'FUTSAL FEMININO', 'jogadores' => 10, 'vitórias' => 3, 'derrotas' => 4],
                    ['nome' => '2DS', 'icon' => '♟️', 'modalidade' => 'XADREZ', 'jogadores' => 8, 'vitórias' => 5, 'derrotas' => 2],
                    ['nome' => '2DM', 'icon' => '🎯', 'modalidade' => 'DAMAS', 'jogadores' => 8, 'vitórias' => 4, 'derrotas' => 3],
                ];

                foreach ($times as $time):
                ?>
                    <a href="jogadores.php?time=<?php echo urlencode($time['nome']); ?>" style="text-decoration: none; color: inherit;">
                        <div class="card">
                            <div style="font-size: 2.5rem; margin-bottom: 1rem;"><?php echo $time['icon']; ?></div>
                            <div class="card-title"><?php echo $time['nome']; ?></div>
                            <div class="card-subtitle"><?php echo $time['modalidade']; ?></div>

                            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; margin-top: 1rem; padding-top: 1rem; border-top: 1px solid var(--border);">
                                <div style="text-align: center;">
                                    <div style="color: var(--primary); font-weight: bold; font-size: 1.3rem;"><?php echo $time['jogadores']; ?></div>
                                    <div style="color: var(--text-secondary); font-size: 0.75rem;">JOGADORES</div>
                                </div>
                                <div style="text-align: center;">
                                    <div style="color: var(--primary); font-weight: bold; font-size: 1.3rem;"><?php echo $time['vitórias']; ?></div>
                                    <div style="color: var(--text-secondary); font-size: 0.75rem;">VITÓRIAS</div>
                                </div>
                                <div style="text-align: center;">
                                    <div style="color: var(--primary); font-weight: bold; font-size: 1.3rem;"><?php echo $time['derrotas']; ?></div>
                                    <div style="color: var(--text-secondary); font-size: 0.75rem;">DERROTAS</div>
                                </div>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

<?php require_once '../includes/footer.php'; ?>
