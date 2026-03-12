<?php
session_start();

// Verificar se usuario esta logado
if (!isset($_SESSION['logado']) || $_SESSION['tipo'] !== 'aluno') {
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
    <title>Dashboard - INTERCLASSE ETEC 2026</title>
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
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .dashboard-card {
            background-color: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 20px;
        }

        .dashboard-card h3 {
            margin-bottom: 15px;
            color: var(--accent-color);
        }

        .dashboard-card p {
            color: var(--text-secondary);
            font-size: 14px;
        }

        .stats-table {
            width: 100%;
            border-collapse: collapse;
            background-color: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            overflow: hidden;
        }

        .stats-table th {
            background-color: var(--accent-color);
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }

        .stats-table td {
            padding: 12px 15px;
            border-bottom: 1px solid var(--border-color);
        }

        .stats-table tr:hover {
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
            </div>
            <ul class="sidebar-menu">
                <li><a href="dashboard.php" class="active">Dashboard</a></li>
                <li><a href="modalidades.php">Modalidades</a></li>
                <li><a href="confrontos.php">Confrontos</a></li>
                <li><a href="calendario.php">Calendario</a></li>
                <li><a href="turmas.php">Turmas</a></li>
                <li><a href="jogadores.php">Jogadores</a></li>
                <li><a href="ranking.php">Ranking</a></li>
            </ul>
        </aside>

        <main class="main-content">
            <div class="dashboard-header">
                <h1>Dashboard</h1>
                <div class="user-info">
                    <p>Bem-vindo, <strong><?php echo htmlspecialchars($usuario); ?></strong></p>
                    <form method="POST" action="logout.php" style="display: inline;">
                        <button type="submit" class="logout-btn">Sair</button>
                    </form>
                </div>
            </div>

            <div class="dashboard-grid">
                <div class="dashboard-card">
                    <h3>Meu Time</h3>
                    <p>Turma: 3A</p>
                    <p>Modalidade: Volei Feminino</p>
                    <p>Posicao: Levantadora</p>
                </div>
                <div class="dashboard-card">
                    <h3>Proximos Jogos</h3>
                    <p>13/08 - Volei Feminino vs 3B</p>
                    <p>Horario: 12:00</p>
                    <p>Local: Ginasio ETEC</p>
                </div>
                <div class="dashboard-card">
                    <h3>Minha Estatistica</h3>
                    <p>Jogos: 5</p>
                    <p>Pontos: 48</p>
                    <p>Vitorias: 4</p>
                </div>
            </div>

            <h2 style="margin-bottom: 20px;">Ultimos Resultados</h2>
            <table class="stats-table">
                <thead>
                    <tr>
                        <th>Data</th>
                        <th>Modalidade</th>
                        <th>Adversario</th>
                        <th>Resultado</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>12/08/2026</td>
                        <td>Volei Feminino</td>
                        <td>3A vs 3B</td>
                        <td>25 x 10</td>
                        <td style="color: var(--accent-color);">Vitoria</td>
                    </tr>
                    <tr>
                        <td>11/08/2026</td>
                        <td>Volei Feminino</td>
                        <td>3A vs 2A</td>
                        <td>25 x 20</td>
                        <td style="color: var(--accent-color);">Vitoria</td>
                    </tr>
                    <tr>
                        <td>10/08/2026</td>
                        <td>Volei Feminino</td>
                        <td>3A vs 1A</td>
                        <td>20 x 25</td>
                        <td style="color: #888;">Derrota</td>
                    </tr>
                </tbody>
            </table>
        </main>
    </div>
</body>

</html>