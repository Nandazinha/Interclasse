<?php
session_start();

// Verificar se usuario eh administrador
if (!isset($_SESSION['logado']) || $_SESSION['tipo'] !== 'organizacao') {
    header('Location: login.html');
    exit;
}

$usuario = $_SESSION['usuario'];
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Admin - INTERCLASSE ETEC 2026</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .dashboard-container {
            display: grid;
            grid-template-columns: 250px 1fr;
            min-height: 100vh;
        }

        .sidebar {
            background-color: var(--bg-card);
            border-right: 1px solid var(--border-color);
            padding: 20px;
        }

        .sidebar-menu {
            list-style: none;
        }

        .sidebar-menu li {
            margin-bottom: 15px;
        }

        .sidebar-menu a {
            color: var(--text-primary);
            text-decoration: none;
            display: block;
            padding: 10px 15px;
            border-radius: 6px;
            transition: all 0.3s;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background-color: var(--accent-color);
            color: white;
        }

        .main-content {
            padding: 40px;
        }

        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 20px;
        }

        .dashboard-header h1 {
            font-size: 32px;
        }

        .user-info {
            text-align: right;
        }

        .user-info p {
            color: var(--text-secondary);
            margin-bottom: 10px;
        }

        .logout-btn {
            background-color: var(--accent-color);
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
        }

        .logout-btn:hover {
            background-color: var(--primary-light);
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .dashboard-card {
            background-color: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 20px;
            text-align: center;
        }

        .dashboard-card .number {
            font-size: 36px;
            font-weight: bold;
            color: var(--accent-color);
            margin-bottom: 10px;
        }

        .dashboard-card h3 {
            margin-bottom: 15px;
            font-size: 16px;
        }

        .dashboard-card p {
            color: var(--text-secondary);
            font-size: 12px;
        }

        .admin-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 30px;
        }

        .action-btn {
            background-color: var(--bg-card);
            border: 1px solid var(--border-color);
            color: var(--text-primary);
            padding: 15px;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
            transition: all 0.3s;
            display: inline-block;
        }

        .action-btn:hover {
            border-color: var(--accent-color);
            background-color: rgba(211, 47, 47, 0.05);
        }
    </style>
</head>

<body>
    <div class="dashboard-container">
        <aside class="sidebar">
            <div style="margin-bottom: 30px;">
                <div style="font-size: 20px; font-weight: bold;">
                    <span style="color: var(--text-primary);">INTER</span><span style="color: var(--accent-color);">CLASSE</span>
                </div>
                <p style="color: var(--text-secondary); font-size: 12px; margin-top: 5px;">Painel Admin</p>
            </div>
            <ul class="sidebar-menu">
                <li><a href="admin_dashboard.php" class="active">Dashboard</a></li>
                <li><a href="admin_modalidades.php">Modalidades</a></li>
                <li><a href="admin_turmas.php">Turmas</a></li>
                <li><a href="admin_times.php">Times</a></li>
                <li><a href="admin_jogadores.php">Jogadores</a></li>
                <li><a href="admin_confrontos.php">Confrontos</a></li>
                <li><a href="admin_calendario.php">Calendario</a></li>
                <li><a href="admin_usuarios.php">Usuarios</a></li>
            </ul>
        </aside>

        <main class="main-content">
            <div class="dashboard-header">
                <h1>Painel Administrativo</h1>
                <div class="user-info">
                    <p>Administrador: <strong><?php echo htmlspecialchars($usuario); ?></strong></p>
                    <form method="POST" action="logout.php" style="display: inline;">
                        <button type="submit" class="logout-btn">Sair</button>
                    </form>
                </div>
            </div>

            <h2 style="margin-bottom: 20px;">Resumo do Evento</h2>
            <div class="dashboard-grid">
                <div class="dashboard-card">
                    <div class="number">240</div>
                    <h3>Atletas</h3>
                    <p>Participantes registrados</p>
                </div>
                <div class="dashboard-card">
                    <div class="number">6</div>
                    <h3>Turmas</h3>
                    <p>Turmas participantes</p>
                </div>
                <div class="dashboard-card">
                    <div class="number">7</div>
                    <h3>Modalidades</h3>
                    <p>Esportes em disputa</p>
                </div>
                <div class="dashboard-card">
                    <div class="number">50+</div>
                    <h3>Partidas</h3>
                    <p>Jogos agendados</p>
                </div>
            </div>

            <h2 style="margin-bottom: 20px; margin-top: 40px;">Acoes Rapidas</h2>
            <div class="admin-actions">
                <a href="admin_jogadores.php" class="action-btn">Cadastrar Jogador</a>
                <a href="admin_times.php" class="action-btn">Cadastrar Time</a>
                <a href="admin_confrontos.php" class="action-btn">Agendar Confronto</a>
                <a href="admin_calendario.php" class="action-btn">Gerenciar Calendario</a>
                <a href="admin_modalidades.php" class="action-btn">Gerenciar Modalidades</a>
                <a href="admin_usuarios.php" class="action-btn">Gerenciar Usuarios</a>
            </div>
        </main>
    </div>
</body>

</html>