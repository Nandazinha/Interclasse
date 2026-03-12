<?php require_once '../includes/header.php'; ?>

    <section class="section">
        <div class="container">
            <div class="section-subtitle">CLASSIFICAÇÃO POR MODALIDADE</div>
            <h1 class="section-title">CONFRONTOS</h1>

            <div style="background-color: var(--bg-secondary); border: 1px solid var(--border); border-radius: 8px; padding: 2rem; margin-bottom: 2rem;">
                <h3 style="color: var(--primary); margin-bottom: 1.5rem;">QUINTA FEIRA</h3>

                <?php
                $partidas = [
                    ['time1' => 'VÔLEI FEMININO', 'time2' => '3DS', 'time1_icon' => '🏐', 'time2_icon' => '🏐', 'resultado' => '2 X 1', 'horario' => '08:00', 'status' => 'AO VIVO'],
                    ['time1' => 'FUTSAL MASCULINO', 'time2' => '3DM', 'time1_icon' => '⚽', 'time2_icon' => '⚽', 'resultado' => '3 X 2', 'horario' => '09:00', 'status' => 'PRÓXIMO'],
                    ['time1' => 'XADREZ', 'time2' => 'SALA DE AULA', 'time1_icon' => '♟️', 'time2_icon' => '♟️', 'resultado' => '1 X 0', 'horario' => '12:00', 'status' => 'AGENDADO'],
                ];

                foreach ($partidas as $partida):
                ?>
                    <div style="padding: 1.5rem; border: 1px solid var(--border); border-radius: 4px; margin-bottom: 1rem; display: flex; justify-content: space-between; align-items: center;">
                        <div style="display: flex; align-items: center; gap: 1rem;">
                            <div style="font-size: 2rem;"><?php echo $partida['time1_icon']; ?></div>
                            <div>
                                <div style="font-weight: bold;"><?php echo $partida['time1']; ?></div>
                                <div style="color: var(--text-secondary); font-size: 0.85rem;"><?php echo $partida['time2']; ?></div>
                            </div>
                        </div>

                        <div style="text-align: center;">
                            <div style="font-size: 1.5rem; font-weight: bold; color: var(--primary);"><?php echo $partida['resultado']; ?></div>
                            <div style="color: var(--text-secondary); font-size: 0.85rem;">-</div>
                        </div>

                        <div style="text-align: right;">
                            <div style="color: var(--primary); font-weight: bold; font-size: 1.2rem;"><?php echo $partida['horario']; ?></div>
                            <div style="color: var(--text-secondary); font-size: 0.85rem;"><?php echo $partida['status']; ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

<?php require_once '../includes/footer.php'; ?>
