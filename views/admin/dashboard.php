<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Administrativo - Show do Milhão</title>
    <link rel="stylesheet" href="/css/style.css">
    <link rel="icon" type="image/jpeg" href="/images/show_do_milhao.jpg">
    <link rel="icon" type="image/png" href="/images/favicon.png">
    <link rel="icon" type="image/x-icon" href="data:image/x-icon;base64,">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <header>
        <h1>Show do Milhão</h1>
        <div class="user-info">
            <span>Administrador: <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
            <a href="/logout" class="button button-secondary">Sair</a>
        </div>
    </header>
    
    <main>
        <div class="admin-container">
            <h2>Dashboard Administrativo</h2>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <h3>Total de Usuários</h3>
                    <p class="stat-number"><?php echo $totalUsers; ?></p>
                </div>
                
                <div class="stat-card">
                    <h3>Total de Perguntas</h3>
                    <p class="stat-number"><?php echo $totalQuestions; ?></p>
                </div>
                
                <div class="stat-card">
                    <h3>Jogos Realizados</h3>
                    <p class="stat-number"><?php echo $totalGames; ?></p>
                </div>
                
                <div class="stat-card">
                    <h3>Média de Prêmios</h3>
                    <p class="stat-number">R$ <?php echo number_format($averagePrize, 2, ',', '.'); ?></p>
                </div>
            </div>

            <div class="chart-container">
                <div class="chart-card">
                    <h3>Distribuição de Perguntas por Fase</h3>
                    <canvas id="questionsChart"></canvas>
                </div>
                
                <div class="chart-card">
                    <h3>Jogos por Dia (Últimos 7 dias)</h3>
                    <canvas id="gamesChart"></canvas>
                </div>
            </div>

            <div class="recent-games">
                <h3>Jogos Recentes</h3>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Jogador</th>
                            <th>Prêmio</th>
                            <th>Data</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentGames as $game): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($game['user_name']); ?></td>
                            <td>R$ <?php echo number_format($game['prize'], 2, ',', '.'); ?></td>
                            <td><?php echo date('d/m/Y H:i', strtotime($game['created_at'])); ?></td>
                            <td>
                                <span class="status-badge <?php echo $game['finished'] ? 'finished' : 'in-progress'; ?>">
                                    <?php echo $game['finished'] ? 'Finalizado' : 'Em Andamento'; ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="admin-actions">
                <a href="/admin/questions" class="button">Gerenciar Perguntas</a>
                <a href="/admin/users" class="button">Gerenciar Usuários</a>
                <a href="/game" class="button button-secondary">Jogar</a>
            </div>
        </div>
    </main>

    <footer>
        <p>&copy; 2024 Show do Milhão - Todos os direitos reservados</p>
    </footer>

    <script>
        // Gráfico de distribuição de perguntas
        const questionsCtx = document.getElementById('questionsChart').getContext('2d');
        new Chart(questionsCtx, {
            type: 'pie',
            data: {
                labels: ['Fase 1', 'Fase 2', 'Fase 3', 'Fase 4'],
                datasets: [{
                    data: <?php echo json_encode($questionsByPhase); ?>,
                    backgroundColor: [
                        '#4CAF50',
                        '#2196F3',
                        '#FFC107',
                        '#F44336'
                    ]
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        // Gráfico de jogos por dia
        const gamesCtx = document.getElementById('gamesChart').getContext('2d');
        new Chart(gamesCtx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($gamesDates); ?>,
                datasets: [{
                    label: 'Jogos',
                    data: <?php echo json_encode($gamesCount); ?>,
                    borderColor: '#2196F3',
                    tension: 0.1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });

        // Atualização automática das estatísticas
        setInterval(() => {
            $.get('/admin/stats', function(data) {
                $('.stat-number').each(function(index) {
                    $(this).text(data.stats[index]);
                });
            });
        }, 30000);
    </script>
</body>
</html> 
