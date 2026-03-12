<?php require_once '../includes/header.php'; ?>

    <section class="section">
        <div class="container">
            <div class="section-subtitle">JOGADORES</div>
            <h1 class="section-title">VÔLEI FEMININO 3DS</h1>

            <div style="display: flex; gap: 1rem; margin-bottom: 2rem; overflow-x: auto; padding-bottom: 1rem;">
                <?php
                $modalidades = ['VÔLEI FEMININO', 'VÔLEI MASCULINO', 'FUTSAL FEMININO', 'FUTSAL MASCULINO', 'XADREZ', 'DAMAS'];
                foreach ($modalidades as $mod):
                ?>
                    <button style="padding: 0.6rem 1.2rem; background-color: var(--bg-secondary); border: 1px solid var(--border); color: var(--text-primary); border-radius: 4px; cursor: pointer; white-space: nowrap; transition: all 0.3s;">
                        <?php echo $mod; ?>
                    </button>
                <?php endforeach; ?>
            </div>

            <div class="cards-grid">
                <?php
                $jogadores = [
                    ['nome' => 'LEMONTOGORI', 'posicao' => 'Levantadora', 'numero' => 1, 'avatar' => '👩‍🦰'],
                    ['nome' => 'LEMONTOGORI', 'posicao' => 'Oposta', 'numero' => 2, 'avatar' => '👩‍🦱'],
                    ['nome' => 'LEMONTOGORI', 'posicao' => 'Ponteira', 'numero' => 3, 'avatar' => '👩‍🦳'],
                    ['nome' => 'LEMONTOGORI', 'posicao' => 'Central', 'numero' => 4, 'avatar' => '👩'],
                    ['nome' => 'LEMONTOGORI', 'posicao' => 'Libero', 'numero' => 5, 'avatar' => '👩‍🦲'],
                    ['nome' => 'LEMONTOGORI', 'posicao' => 'Ponteira', 'numero' => 6, 'avatar' => '👩‍🦰'],
                    ['nome' => 'LEMONTOGORI', 'posicao' => 'Central', 'numero' => 7, 'avatar' => '👩‍🦱'],
                    ['nome' => 'LEMONTOGORI', 'posicao' => 'Levantadora', 'numero' => 8, 'avatar' => '👩‍🦳'],
                ];

                foreach ($jogadores as $jogador):
                ?>
                    <a href="jogador-detalhe.php?id=<?php echo $jogador['numero']; ?>" style="text-decoration: none; color: inherit;">
                        <div class="card" style="text-align: center;">
                            <div style="font-size: 3rem; margin-bottom: 1rem;"><?php echo $jogador['avatar']; ?></div>
                            <div class="card-title"><?php echo $jogador['nome']; ?></div>
                            <div class="card-subtitle"><?php echo $jogador['posicao']; ?></div>
                            <div style="color: var(--primary); font-weight: bold; margin-top: 1rem;">#{<?php echo $jogador['numero']; ?>}</div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

<?php require_once '../includes/footer.php'; ?>
