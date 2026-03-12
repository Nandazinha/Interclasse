<?php require_once '../includes/header.php'; ?>

    <section class="section">
        <div class="container">
            <div class="section-subtitle">PÓDIOS E DESTAQUE INDIVIDUAIS</div>
            <h1 class="section-title">CAMPEÕES</h1>

            <!-- Pódio -->
            <div style="display: flex; justify-content: center; align-items: flex-end; gap: 2rem; margin-bottom: 3rem; flex-wrap: wrap;">
                <!-- 2º Lugar -->
                <div style="text-align: center;">
                    <div style="width: 100px; height: 130px; background-color: var(--bg-secondary); border: 4px solid #c0c0c0; border-radius: 8px; display: flex; align-items: center; justify-content: center; margin-bottom: 1rem; font-size: 2rem;">
                        🥈
                    </div>
                    <div style="font-size: 1.2rem; font-weight: bold;">3ADM</div>
                    <div style="color: var(--primary); font-weight: bold; margin-top: 0.5rem;">18 PTS</div>
                    <div style="color: var(--text-secondary); font-size: 0.85rem;">2º LUGAR</div>
                </div>

                <!-- 1º Lugar -->
                <div style="text-align: center;">
                    <div style="width: 100px; height: 160px; background-color: var(--bg-secondary); border: 4px solid #ffd700; border-radius: 8px; display: flex; align-items: center; justify-content: center; margin-bottom: 1rem; font-size: 2.5rem;">
                        🥇
                    </div>
                    <div style="font-size: 1.2rem; font-weight: bold;">3DS</div>
                    <div style="color: var(--primary); font-weight: bold; margin-top: 0.5rem;">21 PTS</div>
                    <div style="color: var(--text-secondary); font-size: 0.85rem;">1º LUGAR</div>
                </div>

                <!-- 3º Lugar -->
                <div style="text-align: center;">
                    <div style="width: 100px; height: 110px; background-color: var(--bg-secondary); border: 4px solid #cd7f32; border-radius: 8px; display: flex; align-items: center; justify-content: center; margin-bottom: 1rem; font-size: 2rem;">
                        🥉
                    </div>
                    <div style="font-size: 1.2rem; font-weight: bold;">3DM</div>
                    <div style="color: var(--primary); font-weight: bold; margin-top: 0.5rem;">15 PTS</div>
                    <div style="color: var(--text-secondary); font-size: 0.85rem;">3º LUGAR</div>
                </div>
            </div>

            <!-- Tabela de Ranking -->
            <div style="background-color: var(--bg-secondary); border: 1px solid var(--border); border-radius: 8px; overflow: hidden;">
                <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem; padding: 1.5rem; background-color: var(--bg-dark); border-bottom: 1px solid var(--border); font-weight: bold; color: var(--primary); font-size: 0.85rem;">
                    <div>POSIÇÃO</div>
                    <div>TIME</div>
                    <div>PONTOS</div>
                    <div>MODALIDADES</div>
                </div>

                <?php
                $ranking = [
                    ['posicao' => 1, 'time' => '3DS', 'pontos' => 21, 'modalidades' => 'Vôlei, Futsal, Xadrez'],
                    ['posicao' => 2, 'time' => '3ADM', 'pontos' => 18, 'modalidades' => 'Vôlei, Futsal, Damas'],
                    ['posicao' => 3, 'time' => '3DM', 'pontos' => 15, 'modalidades' => 'Futsal, Ping Pong'],
                    ['posicao' => 4, 'time' => '3DI', 'pontos' => 12, 'modalidades' => 'Futsal, Xadrez'],
                    ['posicao' => 5, 'time' => '2DS', 'pontos' => 9, 'modalidades' => 'Xadrez, Damas'],
                    ['posicao' => 6, 'time' => '2DM', 'pontos' => 6, 'modalidades' => 'Damas, Ping Pong'],
                ];

                foreach ($ranking as $item):
                ?>
                    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem; padding: 1.5rem; border-bottom: 1px solid var(--border); align-items: center;">
                        <div style="font-size: 1.3rem; font-weight: bold; color: var(--primary);"><?php echo $item['posicao']; ?></div>
                        <div style="font-weight: bold;"><?php echo $item['time']; ?></div>
                        <div style="font-size: 1.1rem; font-weight: bold; color: var(--primary);"><?php echo $item['pontos']; ?></div>
                        <div style="color: var(--text-secondary); font-size: 0.9rem;"><?php echo $item['modalidades']; ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

<?php require_once '../includes/footer.php'; ?>
