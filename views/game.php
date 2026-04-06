<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Show do Milhão</title>
    <link rel="stylesheet" href="/css/style.css">
    <link rel="icon" type="image/jpeg" href="/images/show_do_milhao.jpg">
</head>
<body class="game-page">
    <header>
        <div class="container">
            <div class="user-info">
                <span>Jogador: <?php echo htmlspecialchars($_SESSION['user_name'] ?? ''); ?></span>
                <a href="/logout" class="button button-secondary">Sair</a>
            </div>
        </div>
    </header>
    
    <main>
        <div class="container">
            <div class="game-container">
                <img src="/images/show_do_milhao.jpg" alt="Show do Milhão" class="game-logo">
                
                <div class="prize-info">
                    <h2>Prêmio Atual: R$ <span id="current-prize">0</span></h2>
                    <p>Prêmio Garantido: R$ <span id="guaranteed-prize">0</span></p>
                </div>

                <div class="question-container">
                    <p id="question-text" class="question-text">Aguardando início do jogo...</p>
                </div>
                
                <div class="answers-container">
                    <button class="answer" data-option="1">
                        <span class="answer-number">1</span>
                        <span class="answer-label">ZODÍACO</span>
                    </button>
                    <button class="answer" data-option="2">
                        <span class="answer-number">2</span>
                        <span class="answer-label">CHINÊS</span>
                    </button>
                    <button class="answer" data-option="3">
                        <span class="answer-number">3</span>
                        <span class="answer-label">INDIANO</span>
                    </button>
                    <button class="answer" data-option="4">
                        <span class="answer-number">4</span>
                        <span class="answer-label">CIGANO</span>
                    </button>
                </div>

                <div class="prize-values">
                    <div class="prize-value">
                        <div class="prize-value-amount">1 MIL</div>
                        <div class="prize-value-label">ERRAR</div>
                    </div>
                    <div class="prize-value">
                        <div class="prize-value-amount">2 MIL</div>
                        <div class="prize-value-label">PARAR</div>
                    </div>
                    <div class="prize-value">
                        <div class="prize-value-amount">5 MIL</div>
                        <div class="prize-value-label">ACERTAR</div>
                    </div>
                </div>

                <div class="help-container">
                    <button id="help-audience" class="help-button">Ajuda da Plateia</button>
                    <button id="help-cards" class="help-button">Cartas</button>
                    <button id="help-university" class="help-button">Universitários</button>
                    <button id="help-alex" class="help-button">Alex IA</button>
                    <button id="help-skip" class="help-button">Pular (<span id="skips-left">3</span>)</button>
                </div>

                <div class="action-buttons">
                    <button id="start-game" class="button">Iniciar Jogo</button>
                    <button id="stop-game" class="button button-secondary" disabled>Parar</button>
                    <button id="confirm-answer" class="button" disabled>Confirmar Resposta</button>
                </div>
            </div>
        </div>
    </main>

    <!-- Modal da Ajuda da Plateia -->
    <div id="audience-modal" class="help-modal">
        <div class="help-modal-content">
            <h3 class="help-modal-title">Votação da Plateia</h3>
            <div class="help-modal-body">
                <div class="audience-votes">
                    <!-- Será preenchido via JavaScript -->
                </div>
            </div>
            <div class="help-modal-footer">
                <button class="help-modal-close">Fechar</button>
            </div>
        </div>
    </div>

    <!-- Modal dos Universitários -->
    <div id="university-modal" class="help-modal">
        <div class="help-modal-content">
            <h3 class="help-modal-title">Opinião dos Universitários</h3>
            <div class="help-modal-body">
                <div class="university-opinions">
                    <!-- Será preenchido via JavaScript -->
                </div>
            </div>
            <div class="help-modal-footer">
                <button class="help-modal-close">Fechar</button>
            </div>
        </div>
    </div>

    <!-- Modal de Game Over -->
    <div id="game-over-modal" class="help-modal">
        <div class="help-modal-content">
            <h3 class="help-modal-title">Fim de Jogo</h3>
            <div class="help-modal-body">
                <p id="game-over-message" style="text-align: center; font-size: 1.25rem;"></p>
            </div>
            <div class="help-modal-footer">
                <button id="new-game" class="help-modal-close">Novo Jogo</button>
                <a href="/ranking" class="help-modal-close" style="margin-left: 1rem;">Ver Ranking</a>
            </div>
        </div>
    </div>

    <!-- Modal de Confirmação para Parar -->
    <div id="stop-game-modal" class="help-modal">
        <div class="help-modal-content">
            <h3 class="help-modal-title">Parar o Jogo</h3>
            <div class="help-modal-body">
                <p style="text-align: center; font-size: 1.25rem;">
                    Tem certeza que deseja parar o jogo?<br>
                    Você levará R$ <span id="stop-prize">0</span>
                </p>
            </div>
            <div class="help-modal-footer">
                <button id="confirm-stop" class="help-modal-close" style="background: var(--danger);">Sim, Parar</button>
                <button class="help-modal-close" style="margin-left: 1rem;">Não, Continuar</button>
            </div>
        </div>
    </div>

    <!-- Modal do Alex -->
    <div id="alex-modal" class="help-modal">
        <div class="help-modal-content">
            <h3 class="help-modal-title">Ajuda do Alex</h3>
            <div class="help-modal-body">
                <div class="alex-opinion">
                    <!-- Será preenchido via JavaScript -->
                </div>
            </div>
            <div class="help-modal-footer">
                <button class="help-modal-close">Fechar</button>
            </div>
        </div>
    </div>

    <audio id="background-music" src="/sounds/background.mp3" loop></audio>
    <audio id="question-sound" src="/sounds/question.mp3"></audio>
    <audio id="correct-sound" src="/sounds/correct.mp3"></audio>
    <audio id="wrong-sound" src="/sounds/wrong.mp3"></audio>
    <audio id="final-sound" src="/sounds/final.mp3"></audio>
    <audio id="help-sound" src="/sounds/help.mp3"></audio>

    <script>
        const CSRF_TOKEN = '<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES); ?>';
    </script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="/js/game.js"></script>
</body>
</html> 
