<?php require_once 'includes/header.php'; ?>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <div class="hero-text">
                    <div style="color: var(--primary); font-size: 0.9rem; margin-bottom: 1rem;">JOGO NOVO</div>
                    <h1><span class="inter">INTER</span><span class="classe">CLASSE</span></h1>
                    <h2 style="color: var(--text-secondary); font-size: 1.5rem; margin-bottom: 1rem;">ETEC 2026</h2>
                    <p>O Interclasse da ETEC é all Acompanhe os confrontos, veja o ranking das turmas e torça pela sua!</p>
                    <div style="display: flex; gap: 1rem;">
                        <a href="pages/modalidades.php" class="btn-primary">SAIBA MAIS</a>
                        <a href="pages/calendario.php" class="btn-secondary">VER HORÁRIOS</a>
                    </div>
                </div>

                <div>
                    <div style="background: linear-gradient(135deg, rgba(255, 68, 68, 0.2) 0%, rgba(255, 68, 68, 0.05) 100%); padding: 2rem; border-radius: 8px; border: 1px solid var(--border);">
                        <h3 style="color: var(--primary); margin-bottom: 1.5rem;">PRÓXIMAS PARTIDAS</h3>
                        <?php
                        $proximasPartidas = obterProximasPartidas(3);
                        if (count($proximasPartidas) > 0) {
                            foreach ($proximasPartidas as $partida):
                        ?>
                            <div style="padding: 1rem 0; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center;">
                                <div>
                                    <div style="font-weight: bold; margin-bottom: 0.3rem;">
                                        <?php echo sanitizar($partida['time1'] ?? 'Time 1'); ?> X <?php echo sanitizar($partida['time2'] ?? 'Time 2'); ?>
                                    </div>
                                    <div style="color: var(--text-secondary); font-size: 0.85rem;">
                                        <?php echo sanitizar($partida['modalidade'] ?? 'Modalidade'); ?>
                                    </div>
                                </div>
                                <div style="text-align: right;">
                                    <div style="color: var(--primary); font-weight: bold; font-size: 1.2rem;">
                                        <?php echo formatarHora($partida['data_hora']); ?>
                                    </div>
                                    <div style="color: var(--text-secondary); font-size: 0.85rem;">
                                        <?php 
                                        $status = strtotime($partida['data_hora']) > time() ? 'PRÓXIMO' : 'FINALIZADO';
                                        echo $status;
                                        ?>
                                    </div>
                                </div>
                            </div>
                        <?php 
                            endforeach;
                        } else {
                            echo '<div style="color: var(--text-secondary); text-align: center; padding: 2rem;">Nenhuma partida agendada no momento</div>';
                        }
                        ?>
                    </div>
                </div>
            </div>

            <!-- Estatísticas -->
            <div class="hero-stats">
                <div class="stat-item">
                    <div class="stat-number">240</div>
                    <div class="stat-label">ATLETAS</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">6</div>
                    <div class="stat-label">TURMAS</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">7</div>
                    <div class="stat-label">MODALIDADES</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">50</div>
                    <div class="stat-label">PARTIDAS</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">100</div>
                    <div class="stat-label">PONTOS</div>
                </div>
            </div>
        </div>
    </section>

<?php require_once 'includes/footer.php'; ?>
