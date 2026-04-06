<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Show do Milhão</title>
    <link rel="stylesheet" href="/css/style.css">
    <link rel="icon" type="image/png" href="/images/favicon.png">
    <link rel="icon" type="image/x-icon" href="data:image/x-icon;base64,">
</head>
<body>
    <header>
        <h1>Show do Milhão</h1>
        <div class="auth-buttons">
            <a href="/login" class="button">Entrar</a>
            <a href="/register" class="button button-secondary">Registrar</a>
        </div>
    </header>
    
    <main>
        <div class="home-container">
            <section class="hero">
                <h2>Teste seus conhecimentos e ganhe 1 milhão!</h2>
                <p class="lead">
                    Participe do mais famoso quiz de perguntas e respostas do Brasil.
                    Responda corretamente a todas as perguntas e ganhe o prêmio máximo!
                </p>
                <div class="hero-actions">
                    <a href="/register" class="button button-large">Começar a Jogar</a>
                    <a href="#how-to-play" class="button button-large button-secondary">Como Jogar</a>
                </div>
            </section>

            <section id="how-to-play" class="how-to-play">
                <h2>Como Jogar</h2>
                
                <div class="steps-grid">
                    <div class="step-card">
                        <div class="step-number">1</div>
                        <h3>Crie sua conta</h3>
                        <p>Registre-se gratuitamente para começar a jogar e competir com outros jogadores.</p>
                    </div>
                    
                    <div class="step-card">
                        <div class="step-number">2</div>
                        <h3>Responda as perguntas</h3>
                        <p>São 16 perguntas divididas em 4 fases, com dificuldade e prêmios crescentes.</p>
                    </div>
                    
                    <div class="step-card">
                        <div class="step-number">3</div>
                        <h3>Use as ajudas</h3>
                        <p>Você tem direito a 3 tipos de ajuda: Universitários, Cartas e Plateia.</p>
                    </div>
                    
                    <div class="step-card">
                        <div class="step-number">4</div>
                        <h3>Ganhe prêmios</h3>
                        <p>Acerte todas as perguntas e ganhe o prêmio máximo de 1 milhão de reais!</p>
                    </div>
                </div>
            </section>

            <section class="prizes">
                <h2>Prêmios por Fase</h2>
                
                <div class="prizes-grid">
                    <div class="prize-card">
                        <h3>Fase 1</h3>
                        <ul>
                            <li>Pergunta 1: R$ 1.000</li>
                            <li>Pergunta 2: R$ 2.000</li>
                            <li>Pergunta 3: R$ 3.000</li>
                            <li>Pergunta 4: R$ 4.000</li>
                            <li>Pergunta 5: R$ 5.000</li>
                        </ul>
                    </div>
                    
                    <div class="prize-card">
                        <h3>Fase 2</h3>
                        <ul>
                            <li>Pergunta 6: R$ 10.000</li>
                            <li>Pergunta 7: R$ 20.000</li>
                            <li>Pergunta 8: R$ 30.000</li>
                            <li>Pergunta 9: R$ 40.000</li>
                            <li>Pergunta 10: R$ 50.000</li>
                        </ul>
                    </div>
                    
                    <div class="prize-card">
                        <h3>Fase 3</h3>
                        <ul>
                            <li>Pergunta 11: R$ 100.000</li>
                            <li>Pergunta 12: R$ 200.000</li>
                            <li>Pergunta 13: R$ 300.000</li>
                            <li>Pergunta 14: R$ 400.000</li>
                            <li>Pergunta 15: R$ 500.000</li>
                        </ul>
                    </div>
                    
                    <div class="prize-card highlight">
                        <h3>Fase 4</h3>
                        <ul>
                            <li>Pergunta 16: R$ 1.000.000</li>
                        </ul>
                    </div>
                </div>
            </section>

            <section class="ranking">
                <h2>Melhores Jogadores</h2>
                
                <table class="ranking-table">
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
            </section>
        </div>
    </main>

    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3>Sobre o Jogo</h3>
                <p>
                    Show do Milhão é um jogo de perguntas e respostas baseado no famoso programa de TV brasileiro.
                    Teste seus conhecimentos em diversas áreas e divirta-se!
                </p>
            </div>
            
            <div class="footer-section">
                <h3>Links Úteis</h3>
                <ul>
                    <li><a href="#how-to-play">Como Jogar</a></li>
                    <li><a href="/register">Registrar</a></li>
                    <li><a href="/login">Entrar</a></li>
                    <li><a href="/ranking">Ranking</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h3>Contato</h3>
                <ul>
                    <li>Email: contato@showdomilhao.com</li>
                    <li>Telefone: (11) 1234-5678</li>
                </ul>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; 2024 Show do Milhão - Todos os direitos reservados</p>
        </div>
    </footer>
</body>
</html> 
