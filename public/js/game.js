// Configuração dos sons
const sounds = {
    iniciarJogo: new Audio('/sounds/vamos_iniciar_jogo.mp3'),
    certoDisso: new Audio('/sounds/voce_esta_certo_disso.mp3'),
    querParar: new Audio('/sounds/voce_quer_mesmo_parar.mp3'),
    proximaPergunta: new Audio('/sounds/vamos_proxima_pergunta.mp3'),
    pularPergunta: new Audio('/sounds/vamos_pular_essa_pergunta.mp3'),
    plateia: new Audio('/sounds/vamos_ver_que_plateia_dizer.mp3'),
    universitarios: new Audio('/sounds/universitario_tem_a_dizer.mp3'),
    errou: new Audio('/sounds/voce_errou_que_pena.mp3'),
    classicoPergunta: new Audio('/sounds/som_classico_do_jogo_antes_da_pergunta.mp3'),
    // Novos sons adicionados
    certaResposta: new Audio('/sounds/certa_resposta.mp3'),
    fimDeJogo: new Audio('/sounds/fim_de_jogo.mp3'),
    alexIA: new Audio('/sounds/alexia_oque_voce_diz.mp3'),
    cartas: new Audio('/sounds/pediu_ajuda_as_cartas.mp3')
};

// Verificar suporte a áudio
let audioSupported = false;
try {
    const testAudio = new Audio();
    audioSupported = !!testAudio.canPlayType && testAudio.canPlayType('audio/mpeg') !== '';
} catch (e) {
    console.warn('Áudio não suportado neste navegador');
}

// Configuração do volume e tratamento de erros
Object.values(sounds).forEach(sound => {
    sound.volume = 0.7;
    sound.addEventListener('error', () => {
        console.warn('Arquivo de áudio não encontrado:', sound.src);
    });
});

// Função auxiliar para tocar som com tratamento de erro
function playSound(soundName) {
    if (!audioSupported) {
        console.log('Áudio não suportado, ignorando som:', soundName);
        return;
    }
    
    try {
        const sound = sounds[soundName];
        if (!sound) {
            console.warn('Som não encontrado:', soundName);
            return;
        }
        
        // Resetar o áudio para o início
        sound.currentTime = 0;
        
        const playPromise = sound.play();
        if (playPromise !== undefined) {
            playPromise.catch(error => {
                console.warn('Erro ao tocar som:', soundName, error.message);
            });
        }
    } catch (error) {
        console.warn('Erro ao tocar som:', soundName, error.message);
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
        
        // Tocar som "você está certo disso?"
        playSound('certoDisso');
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
        playSound('querParar');
        $('#stop-game-modal').show();
    });

    // Confirmar parar o jogo
    $('#confirm-stop').click(function() {
        stopGame();
    });

    // Ajuda da plateia
    $('#help-audience').click(function() {
        if (gameState.helpsUsed.audience) return;
        playSound('plateia');
        setTimeout(() => useAudienceHelp(), 2500);
    });

    // Ajuda das cartas
    $('#help-cards').click(function() {
        if (gameState.helpsUsed.cards) return;
        useCardsHelp();
    });

    // Ajuda dos universitários
    $('#help-university').click(function() {
        if (gameState.helpsUsed.university) return;
        playSound('universitarios');
        setTimeout(() => useUniversityHelp(), 2500);
    });

    // Eventos dos novos botões
    $('#help-alex').click(function() {
        if (gameState.helpsUsed.alex) return;
        useAlexHelp();
    });

    $('#help-skip').click(function() {
        if (gameState.skipsLeft <= 0) return;
        playSound('pularPergunta');
        setTimeout(() => useSkip(), 2000);
    });

    // Fechar modais
    $('.close-modal').click(function() {
        $('.modal').hide();
    });

    // Novo jogo
    $('#new-game').click(function() {
        location.reload();
    });

    // Fechar modais
    $('.help-modal-close').click(function() {
        $('.help-modal').hide();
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
    
    // Tocar som de iniciar jogo
    playSound('iniciarJogo');
    
    // Atualizar interface
    updatePrizes();
    updatePrizeValues(); // Atualizar valores de errar/parar/acertar
    enableGameControls();
    
    // Carregar primeira pergunta após o áudio
    setTimeout(() => loadQuestion(true), 3000);
}

function loadQuestion(forceNew = false) {
    // Carregar próxima pergunta do servidor
    const forceParam = forceNew ? '&force=1' : '';

    $.get(`/game/question?phase=${gameState.phase}&index=${gameState.questionIndex}${forceParam}`, function(data) {
        if (data.error) {
            showGameOver('Erro ao carregar pergunta: ' + data.error);
            return;
        }
        
        // Pausar qualquer som em andamento e tocar o clássico
        Object.values(sounds).forEach(s => { try { s.pause(); s.currentTime = 0; } catch(e){} });
        playSound('classicoPergunta');
        
        // Esperar o som começar e depois exibir a pergunta
        setTimeout(() => {
            // Atualizar estado
            gameState.currentQuestion = data;
            gameState.selectedAnswer = null;
            
            // Limpar seleção anterior e resetar estilos inline (ex: opacity das cartas)
            $('.answer').removeClass('selected correct wrong').prop('disabled', false).css('opacity', '');
            $('#confirm-answer').prop('disabled', true);
            
            // Exibir pergunta
            $('#question-text').text(data.text);
            $('.answer[data-option="1"] .answer-label').text(data.answer1);
            $('.answer[data-option="2"] .answer-label').text(data.answer2);
            $('.answer[data-option="3"] .answer-label').text(data.answer3);
            $('.answer[data-option="4"] .answer-label').text(data.answer4);
            
            // Atualizar valores dinâmicos de errar/parar/acertar
            updatePrizeValues();
        }, 500);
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
        
        // Tocar som de acerto
        playSound('certaResposta');
        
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
        updatePrizeValues(); // Atualizar valores de errar/parar/acertar
        
        // Verificar se completou a fase atual
        if (gameState.questionIndex === PRIZES[gameState.phase].length - 1) {
            if (gameState.phase === 4) {
                // Ganhou o jogo!
                playSound('fimDeJogo');
                saveGame(1000000, function() {
                    setTimeout(() => {
                        showGameOver('Parabéns! Você ganhou o MILHÃO!');
                    }, 2000);
                });
            } else {
                // Avançar para próxima fase
                gameState.phase++;
                gameState.questionIndex = 0;
                // Delay para tocar som da próxima pergunta após o som de acerto
                setTimeout(() => playSound('proximaPergunta'), 2000);
                setTimeout(loadQuestion, 4500);
            }
        } else {
            // Avançar para próxima pergunta
            gameState.questionIndex++;
            // Delay para tocar som da próxima pergunta após o som de acerto
            setTimeout(() => playSound('proximaPergunta'), 2000);
            setTimeout(loadQuestion, 4500);
        }
    } else {
        // Resposta errada
        $selectedAnswer.addClass('wrong');
        $correctAnswer.addClass('reveal-correct');
        playSound('errou');
        
        // Jogador recebe o prêmio garantido
        const finalPrize = gameState.guaranteedPrize;
        
        saveGame(finalPrize, function() {
            setTimeout(() => {
                showGameOver(`Que pena! Você errou. Seu prêmio final é R$ ${finalPrize.toLocaleString('pt-BR')}`);
            }, 3000);
        });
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
        loadQuestion();
    }, 2000);
}

function handleWrongAnswer() {
    setTimeout(() => {
        showGameOver(`Que pena! Você errou. Seu prêmio final é R$ ${gameState.guaranteedPrize.toLocaleString('pt-BR')}`);
    }, 2000);
}

function saveGame(prize, callback) {
    $.ajax({
        url: '/game/end',
        method: 'POST',
        data: {
            prize: prize,
            csrf_token: typeof CSRF_TOKEN !== 'undefined' ? CSRF_TOKEN : ''
        },
        success: function(response) {
            try {
                response = typeof response === 'string' ? JSON.parse(response) : response;
                if (callback) callback(response.success === true);
            } catch (e) {
                console.error('Erro ao processar resposta:', e);
                if (callback) callback(false);
            }
        },
        error: function(xhr, status, error) {
            console.error('Erro ao salvar jogo:', error);
            if (callback) callback(false);
        }
    });
}

function stopGame() {
    if (!gameState.currentQuestion) return;
    
    saveGame(gameState.currentPrize, function(success) {
        showGameOver(`Você decidiu parar! Seu prêmio final é R$ ${gameState.currentPrize.toLocaleString('pt-BR')}`);
    });
    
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
    
    gameState.helpsUsed.cards = true;
    $('#help-cards').prop('disabled', true);
    
    // Tocar som de cartas
    playSound('cartas');
    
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
    
    gameState.helpsUsed.alex = true;
    $('#help-alex').prop('disabled', true);
    
    // Tocar som da Alex IA
    playSound('alexIA');
    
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
