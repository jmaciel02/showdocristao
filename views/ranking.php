<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ranking - Show do Cristão</title>
    <link rel="stylesheet" href="/css/style.css">
    <link rel="icon" type="image/png" href="/images/show_do_cristao.png">
</head>
<body>
    <header>
        <div class="container">
            <h1>Show do Cristão</h1>
            <div class="user-info">
                <?php if (isset($_SESSION['user_name'])): ?>
                    <span>Jogador: <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                    <a href="/logout" class="button button-secondary">Sair</a>
                <?php else: ?>
                    <a href="/login" class="button">Entrar</a>
                    <a href="/register" class="button button-secondary">Registrar</a>
                <?php endif; ?>
            </div>
        </div>
    </header>
    
    <main>
        <div class="container">
            <img src="/images/show_do_cristao.png" alt="Show do Cristão" class="game-logo">
            
            <div class="ranking-container">
                <h2>Ranking dos Melhores Jogadores</h2>
                
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Posição</th>
                                <th>Jogador</th>
                                <th>Prêmio</th>
                                <th>Data</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($topPlayers as $position => $player): ?>
                            <tr>
                                <td><?php echo $position + 1; ?>º</td>
                                <td><?php echo htmlspecialchars($player['user_name']); ?></td>
                                <td>R$ <?php echo number_format($player['score'], 2, ',', '.'); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($player['created_at'])); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="action-buttons">
                    <?php if (isset($_SESSION['user_name'])): ?>
                        <a href="/game" class="button">Jogar Novamente</a>
                    <?php else: ?>
                        <a href="/register" class="button">Começar a Jogar</a>
                    <?php endif; ?>
                    <a href="/" class="button button-secondary">Voltar para Home</a>
                </div>
            </div>
        </div>
    </main>
</body>
</html> 
