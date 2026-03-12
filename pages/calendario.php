<?php require_once '../includes/header.php'; ?>

    <section class="section">
        <div class="container">
            <div class="section-subtitle">HORÁRIOS</div>
            <h1 class="section-title">CALENDÁRIO DOS JOGOS</h1>

            <div style="display: flex; gap: 1rem; margin-bottom: 2rem; overflow-x: auto; padding-bottom: 1rem;">
                <?php
                $datas = ['10/08', '11/08', '12/08', '13/08', '14/08'];
                foreach ($datas as $data):
                ?>
                    <button style="padding: 0.8rem 1.5rem; background-color: var(--bg-secondary); border: 1px solid var(--border); color: var(--text-primary); border-radius: 4px; cursor: pointer; white-space: nowrap; transition: all 0.3s;" onclick="this.style.borderColor='var(--primary)'; this.style.backgroundColor='var(--primary)';">
                        <?php echo $data; ?>
                    </button>
                <?php endforeach; ?>
            </div>

            <div style="background-color: var(--bg-secondary); border: 1px solid var(--border); border-radius: 8px; padding: 2rem;">
                <h3 style="color: var(--primary); margin-bottom: 1.5rem;">PARTIDAS NA DATA SELECIONADA</h3>

                <?php
                $jogos = [
                    ['modalidade' => 'VÔLEI FEMININO', 'time1' => '3DS', 'time2' => '3ADM', 'horario' => '08:00', 'resultado' => '2 X 1', 'status' => 'FINALIZADO'],
                    ['modalidade' => 'VÔLEI FEMININO', 'time1' => '2DS', 'time2' => '2DM', 'horario' => '09:00', 'resultado' => '3 X 0', 'status' => 'FINALIZADO'],
                    ['modalidade' => 'FUTSAL MASCULINO', 'time1' => '3DM', 'time2' => '3DS', 'horario' => '10:00', 'resultado' => '25 X 10', 'status' => 'FINALIZADO'],
                ];

                foreach ($jogos as $jogo):
                ?>
                    <div style="padding: 1.5rem; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <div style="color: var(--primary); font-size: 0.85rem; font-weight: bold; margin-bottom: 0.3rem;"><?php echo $jogo['modalidade']; ?></div>
                            <div style="font-weight: bold;"><?php echo $jogo['time1']; ?> X <?php echo $jogo['time2']; ?></div>
                        </div>

                        <div style="text-align: center;">
                            <div style="font-size: 1.3rem; font-weight: bold; color: var(--primary);"><?php echo $jogo['resultado']; ?></div>
                        </div>

                        <div style="text-align: right;">
                            <div style="color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.3rem;"><?php echo $jogo['horario']; ?></div>
                            <div style="color: var(--text-secondary); font-size: 0.85rem;"><?php echo $jogo['status']; ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

<?php require_once '../includes/footer.php'; ?>
