// Configuração dos sons
const sounds = {
    background: new Audio('/sounds/background.mp3'),
    question: new Audio('/sounds/question.mp3'),
    correct: new Audio('/sounds/correct.mp3'),
    wrong: new Audio('/sounds/wrong.mp3'),
    final: new Audio('/sounds/final.mp3'),
    help: new Audio('/sounds/help.mp3')
};

// Configuração do volume e tratamento de erros
Object.values(sounds).forEach(sound => {
    sound.volume = 0.5;
    sound.addEventListener('error', () => {
        console.warn('Arquivo de áudio não encontrado:', sound.src);
    });
});

// Função auxiliar para tocar som com tratamento de erro
function playSound(soundName) {
    try {
        const sound = sounds[soundName];
        if (sound && sound.play) {
            const playPromise = sound.play();
            if (playPromise !== undefined) {
                playPromise.catch(error => {
                    console.warn('Erro ao tocar som:', error);
                });
            }
        }
    } catch (error) {
        console.warn('Erro ao tocar som:', error);
    }
}

// Função auxiliar para pausar som com tratamento de erro
function pauseSound(soundName) {
    try {
        const sound = sounds[soundName];
        if (sound && sound.pause) {
            sound.pause();
        }
    } catch (error) {
        console.warn('Erro ao pausar som:', error);
    }
}

// Loop da música de fundo
sounds.background.loop = true;
    
// Estado do jogo
let gameState = {
    currentQuestion: null,
    selectedAnswer: null,
    phase: 1,
    questionIndex: 0,
    currentPrize: 0,
    guaranteedPrize: 0,
    helpsUsed: {
        audience: false,
        cards: false,
        university: false,
        alex: false
    },
    skipsLeft: 3
};

// Prêmios por fase
const PRIZES = {
    1: [1000, 2000, 3000, 4000, 5000],
    2: [10000, 20000, 30000, 40000, 50000],
    3: [100000, 200000, 300000, 400000, 500000],
    4: [1000000]
};

function formatPrizeBoxAmount(value) {
    if (!value) {
        return '0 MIL';
    }

    if (value >= 1000000) {
        return '1 MILHÃO';
    }

    return `${(value / 1000).toLocaleString('pt-BR')} MIL`;
}

// Quando o documento estiver pronto
$(document).ready(function() {
    // Inicializar o jogo
    $('#start-game').click(function() {
        startGame();
    });

    // Selecionar resposta
    $('.answer').click(function() {
        if ($(this).prop('disabled')) return;
        
        $('.answer').removeClass('selected correct wrong').prop('disabled', false);
        $(this).addClass('selected');
        gameState.selectedAnswer = $(this).data('option');
        $('#confirm-answer').prop('disabled', false);
    });

    // Confirmar resposta
    $('#confirm-answer').click(function() {
        if (!gameState.selectedAnswer) return;
        
        const answer = gameState.selectedAnswer;
        checkAnswer(answer);
    });

    // Parar o jogo
    $('#stop-game').click(function() {
        $('#stop-prize').text(gameState.currentPrize.toLocaleString('pt-BR'));
        $('#stop-game-modal').show();
    });

    // Confirmar parar o jogo
    $('#confirm-stop').click(function() {
        stopGame();
    });

    // Ajuda da plateia
    $('#help-audience').click(function() {
        if (gameState.helpsUsed.audience) return;
        useAudienceHelp();
    });

    // Ajuda das cartas
    $('#help-cards').click(function() {
        if (gameState.helpsUsed.cards) return;
        useCardsHelp();
    });

    // Ajuda dos universitários
    $('#help-university').click(function() {
        if (gameState.helpsUsed.university) return;
        useUniversityHelp();
    });

    // Eventos dos novos botões
    $('#help-alex').click(function() {
        if (gameState.helpsUsed.alex) return;
        useAlexHelp();
    });

    $('#help-skip').click(function() {
        if (gameState.skipsLeft <= 0) return;
        useSkip();
    });

    // Fechar modais
    $('.close-modal').click(function() {
        $('.modal').hide();
        playSound('background');
    });

    // Novo jogo
    $('#new-game').click(function() {
        location.reload();
    });

    // Fechar modais
    $('.help-modal-close').click(function() {
        $('.help-modal').hide();
        playSound('background');
    });
});

// Funções do jogo
function startGame() {
    // Resetar estado
    gameState = {
        currentQuestion: null,
        selectedAnswer: null,
        phase: 1,
        questionIndex: 0,
        currentPrize: 0,
        guaranteedPrize: 0,
        helpsUsed: {
            audience: false,
            cards: false,
            university: false,
            alex: false
        },
        skipsLeft: 3
    };
    $('#skips-left').text(3);
    
    // Iniciar música de fundo
    playSound('background');
    
    // Atualizar interface
    updatePrizes();
    enableGameControls();
    loadQuestion(true);
}

function loadQuestion(forceNew = false) {
    // Carregar próxima pergunta do servidor
    const forceParam = forceNew ? '&force=1' : '';

    $.get(`/game/question?phase=${gameState.phase}&index=${gameState.questionIndex}${forceParam}`, function(data) {
        if (data.error) {
            showGameOver('Erro ao carregar pergunta: ' + data.error);
            return;
        }

        gameState.currentQuestion = data;
        
        // Tocar som de pergunta
        playSound('question');
        
        // Atualizar interface
        $('#question-text').text(data.text);
        
        // Preencher alternativas
        const answers = [data.answer1, data.answer2, data.answer3, data.answer4];
        answers.forEach((answer, index) => {
            $(`.answer[data-option="${index + 1}"] .answer-label`).text(answer);
        });
        
        // Resetar seleção
        $('.answer').removeClass('selected correct wrong reveal-correct')
            .prop('disabled', false)
            .css('opacity', '1');
        $('#confirm-answer').prop('disabled', true);
        
        // Atualizar valores de prêmios
        updatePrizeValues();
    }).fail(function() {
        showGameOver('Erro ao carregar pergunta. Por favor, tente novamente.');
    });
}

function updatePrizeValues() {
    const prizes = PRIZES[gameState.phase];
    const currentIndex = gameState.questionIndex;
    
    // Valores para errar, parar e acertar
    const wrongPrize = gameState.guaranteedPrize;
    const stopPrize = gameState.currentPrize;
    const correctPrize = prizes[currentIndex];
    
    // Atualizar interface
    $('.prize-value').eq(0).find('.prize-value-amount').text(formatPrizeBoxAmount(wrongPrize));
    $('.prize-value').eq(1).find('.prize-value-amount').text(formatPrizeBoxAmount(stopPrize));
    $('.prize-value').eq(2).find('.prize-value-amount').text(formatPrizeBoxAmount(correctPrize));
}

function checkAnswer(answer) {
    if (!gameState.currentQuestion) return;
    
    const isCorrect = answer === gameState.currentQuestion.correct_answer;
    const $selectedAnswer = $(`.answer[data-option="${answer}"]`);
    const $correctAnswer = $(`.answer[data-option="${gameState.currentQuestion.correct_answer}"]`);
    
    // Desabilitar todas as respostas
    $('.answer').prop('disabled', true);
    $('#confirm-answer').prop('disabled', true);
    
    if (isCorrect) {
        // Resposta correta
        $selectedAnswer.addClass('correct');
        playSound('correct');
        
        // Atualizar prêmios
        gameState.currentPrize = PRIZES[gameState.phase][gameState.questionIndex];
        
        // Atualizar prêmio garantido em fases específicas
        if (gameState.phase === 1 && gameState.questionIndex === 4) {
            gameState.guaranteedPrize = 5000;
        } else if (gameState.phase === 2 && gameState.questionIndex === 4) {
            gameState.guaranteedPrize = 50000;
        } else if (gameState.phase === 3 && gameState.questionIndex === 4) {
            gameState.guaranteedPrize = 500000;
        }
        
        updatePrizes();
        
        // Verificar se completou a fase atual
        if (gameState.questionIndex === PRIZES[gameState.phase].length - 1) {
            if (gameState.phase === 4) {
                // Ganhou o jogo!
                setTimeout(() => {
                    showGameOver('Parabéns! Você ganhou o MILHÃO!', true);
                }, 2000);
            } else {
                // Avançar para próxima fase
                gameState.phase++;
                gameState.questionIndex = 0;
                setTimeout(loadQuestion, 2000);
            }
        } else {
            // Avançar para próxima pergunta
            gameState.questionIndex++;
            setTimeout(loadQuestion, 2000);
        }
    } else {
        // Resposta errada
        $selectedAnswer.addClass('wrong');
        $correctAnswer.addClass('reveal-correct');
        playSound('wrong');
        
        // Jogador recebe o prêmio garantido
        const finalPrize = gameState.guaranteedPrize;
        
        setTimeout(() => {
            showGameOver(`Que pena! Você errou. Seu prêmio final é R$ ${finalPrize.toLocaleString('pt-BR')}`, false);
        }, 2000);
    }
}

function handleCorrectAnswer() {
    // Atualizar prêmio
    const prizes = PRIZES[gameState.phase];
    gameState.currentPrize = prizes[gameState.questionIndex];
    
    // Atualizar prêmio garantido
    if (gameState.phase === 1 && gameState.questionIndex === 4) {
        gameState.guaranteedPrize = 5000;
    } else if (gameState.phase === 2 && gameState.questionIndex === 4) {
        gameState.guaranteedPrize = 50000;
    }
    
    // Atualizar interface
    updatePrizes();
    
    // Verificar se ganhou o jogo
    if (gameState.phase === 4) {
        setTimeout(() => {
    playSound('final');
            showGameOver('Parabéns! Você ganhou o prêmio máximo de R$ 1.000.000!');
        }, 2000);
        return;
    }
    
    // Avançar para próxima pergunta
    setTimeout(() => {
        gameState.questionIndex++;
        
        // Verificar se passa de fase
        if (gameState.questionIndex >= PRIZES[gameState.phase].length) {
            gameState.phase++;
            gameState.questionIndex = 0;
        }
        
        // Carregar próxima pergunta
        playSound('background');
        loadQuestion();
    }, 2000);
}

function handleWrongAnswer() {
    setTimeout(() => {
        showGameOver(`Que pena! Você errou. Seu prêmio final é R$ ${gameState.guaranteedPrize.toLocaleString('pt-BR')}`);
    }, 2000);
}

function stopGame() {
    if (!gameState.currentQuestion) return;
    
    // Salvar o jogo no servidor
    $.ajax({
        url: '/game/end',
        method: 'POST',
        data: {
            prize: gameState.currentPrize,
            phase: gameState.phase,
            question_index: gameState.questionIndex
        },
        success: function(response) {
            try {
                response = typeof response === 'string' ? JSON.parse(response) : response;
                if (response.success) {
                    showGameOver(`Você decidiu parar! Seu prêmio final é R$ ${gameState.currentPrize.toLocaleString('pt-BR')}`, true);
                } else {
                    showGameOver('Erro ao salvar o jogo: ' + (response.error || 'Erro desconhecido'));
                }
            } catch (e) {
                console.error('Erro ao processar resposta:', e);
                showGameOver('Erro ao processar resposta do servidor');
            }
        },
        error: function(xhr, status, error) {
            console.error('Erro na requisição:', error);
            showGameOver('Erro ao salvar o jogo. Por favor, tente novamente.');
        }
    });
    
    // Esconder modal de confirmação
    $('#stop-game-modal').hide();
}

function showGameOver(message) {
    $('#game-over-message').text(message);
    $('#game-over-modal').show();
}

function updatePrizes() {
    $('#current-prize').text(gameState.currentPrize.toLocaleString('pt-BR'));
    $('#guaranteed-prize').text(gameState.guaranteedPrize.toLocaleString('pt-BR'));
}

function enableGameControls() {
    $('#start-game').prop('disabled', true).hide();
    $('#stop-game').prop('disabled', false).show();
    $('.help-button').prop('disabled', false);
    $('.answer').prop('disabled', false);
}

// Funções de ajuda
function useAudienceHelp() {
    if (!gameState.currentQuestion) return;
    
    playSound('help');
    gameState.helpsUsed.audience = true;
    $('#help-audience').prop('disabled', true);
    
    // Simular votação da plateia
    const votes = [40, 30, 20, 10]; // Porcentagens base
    const correctIndex = gameState.currentQuestion.correct_answer - 1;
    
    // Aumentar chance da resposta correta
    votes[correctIndex] = 60;
    
    // Ajustar outras porcentagens
    const remaining = 100 - votes[correctIndex];
    const others = [0,1,2,3].filter(i => i !== correctIndex);
    others.forEach((index, i) => {
        votes[index] = Math.floor(remaining / (others.length - i));
    });
    
    // Preencher e mostrar modal
    const $votes = $('#audience-modal .audience-votes').empty();
    const answers = [
        gameState.currentQuestion.answer1,
        gameState.currentQuestion.answer2,
        gameState.currentQuestion.answer3,
        gameState.currentQuestion.answer4
    ];
    
    answers.forEach((answer, index) => {
        const $voteBar = $(`
            <div class="vote-bar">
                <div class="vote-label">${answer}</div>
                <div class="vote-progress">
                    <div class="vote-progress-bar" style="width: 0%"></div>
                </div>
                <div class="vote-percentage">0%</div>
            </div>
        `);
        $votes.append($voteBar);
        
        // Animar a barra de progresso
        setTimeout(() => {
            $voteBar.find('.vote-progress-bar').css('width', votes[index] + '%');
            $voteBar.find('.vote-percentage').text(votes[index] + '%');
        }, 100 * index);
    });
    
    $('#audience-modal').show();
}

function useCardsHelp() {
    if (!gameState.currentQuestion) return;
    
    playSound('help');
    gameState.helpsUsed.cards = true;
    $('#help-cards').prop('disabled', true);
    
    // Eliminar duas respostas erradas
    const correctIndex = gameState.currentQuestion.correct_answer - 1;
    const wrongIndexes = [0,1,2,3].filter(i => i !== correctIndex);
    const eliminateIndexes = wrongIndexes.sort(() => Math.random() - 0.5).slice(0, 2);
    
    // Desabilitar respostas eliminadas
    eliminateIndexes.forEach(index => {
        $(`.answer[data-option="${index + 1}"]`).prop('disabled', true).css('opacity', '0.5');
    });
}

function useUniversityHelp() {
    if (!gameState.currentQuestion) return;
    
    playSound('help');
    gameState.helpsUsed.university = true;
    $('#help-university').prop('disabled', true);
    
    // Simular opiniões dos universitários
    const correctAnswer = gameState.currentQuestion['answer' + gameState.currentQuestion.correct_answer];
    const opinions = [
        `Analisando a questão, acredito que seja "${correctAnswer}"`,
        `Tenho quase certeza que é "${correctAnswer}"`,
        `Pela lógica, a resposta deve ser "${correctAnswer}"`
    ];
    
    // Preencher e mostrar modal
    const $opinions = $('#university-modal .university-opinions').empty();
    
    opinions.forEach((opinion, index) => {
        const $opinion = $(`
            <div class="university-opinion">
                <strong>Universitário ${index + 1}:</strong><br>
                ${opinion}
            </div>
        `);
        $opinions.append($opinion);
        
        // Animar entrada das opiniões
        $opinion.hide().delay(500 * index).fadeIn();
    });
    
    $('#university-modal').show();
}

// Função para ajuda do Alex
function useAlexHelp() {
    if (!gameState.currentQuestion) return;
    
    playSound('help');
    gameState.helpsUsed.alex = true;
    $('#help-alex').prop('disabled', true);
    
    const correctAnswer = gameState.currentQuestion['answer' + gameState.currentQuestion.correct_answer];
    const explanations = {
        1: [
            "Analisando o contexto histórico e cultural,",
            "Baseado em dados científicos,",
            "Considerando os aspectos fundamentais,"
        ],
        2: [
            "De acordo com estudos especializados,",
            "Com base em pesquisas recentes,",
            "Após uma análise detalhada,"
        ],
        3: [
            "Examinando os elementos apresentados,",
            "Através de uma perspectiva técnica,",
            "Utilizando conhecimentos específicos,"
        ],
        4: [
            "Com absoluta certeza,",
            "Sem sombra de dúvidas,",
            "Posso afirmar com convicção que"
        ]
    };
    
    const phaseExplanations = explanations[gameState.phase];
    const randomExplanation = phaseExplanations[Math.floor(Math.random() * phaseExplanations.length)];
    
    const alexOpinion = `${randomExplanation} a resposta correta é "${correctAnswer}".`;
    
    $('#alex-modal .alex-opinion').html(`
        <div class="alex-message">
            <p>${alexOpinion}</p>
        </div>
    `);
    
    $('#alex-modal').show();
}

// Função para usar pulo
function useSkip() {
    if (gameState.skipsLeft <= 0) return;
    
    playSound('help');
    gameState.skipsLeft--;
    $('#skips-left').text(gameState.skipsLeft);
    
    if (gameState.skipsLeft === 0) {
        $('#help-skip').prop('disabled', true);
    }
    
    // Carregar próxima pergunta
    loadQuestion(true);
}

// Funções auxiliares
function generateAudienceVotes(correctIndex) {
    const votes = [0, 0, 0, 0];
    let remaining = 100;
    
    // Garantir que a resposta correta tenha mais votos
    votes[correctIndex] = Math.floor(Math.random() * 31) + 40; // 40-70%
    remaining -= votes[correctIndex];
    
    // Distribuir votos restantes
    for (let i = 0; i < 4; i++) {
        if (i !== correctIndex) {
            const vote = i === 3 ? remaining : Math.floor(Math.random() * remaining);
            votes[i] = vote;
            remaining -= vote;
        }
    }
    
    return votes;
}

function generateUniversityOpinions(correctIndex) {
    const opinions = [];
    const answers = ['A', 'B', 'C', 'D'];
    
    // Primeiro universitário - 80% de chance de acertar
    if (Math.random() < 0.8) {
        opinions.push(`Acredito que a resposta correta seja a ${answers[correctIndex]}, porque...`);
    } else {
        const wrongIndex = (correctIndex + 1) % 4;
        opinions.push(`Não tenho certeza, mas acho que é a ${answers[wrongIndex]}, porque...`);
    }
    
    // Segundo universitário - 70% de chance de acertar
    if (Math.random() < 0.7) {
        opinions.push(`Pela minha experiência, a resposta é ${answers[correctIndex]}, pois...`);
    } else {
        const wrongIndex = (correctIndex + 2) % 4;
        opinions.push(`Estou em dúvida, mas vou na ${answers[wrongIndex]}, porque...`);
    }
    
    // Terceiro universitário - 60% de chance de acertar
    if (Math.random() < 0.6) {
        opinions.push(`Com base no meu conhecimento, escolho a ${answers[correctIndex]}, já que...`);
    } else {
        const wrongIndex = (correctIndex + 3) % 4;
        opinions.push(`É um tema complexo, mas vou de ${answers[wrongIndex]}, porque...`);
    }
    
    return opinions;
} 
