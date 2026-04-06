<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Perguntas - Show do Milhão</title>
    <link rel="stylesheet" href="/css/style.css">
    <link rel="icon" type="image/jpeg" href="/images/show_do_milhao.jpg">
    <link rel="icon" type="image/png" href="/images/favicon.png">
    <link rel="icon" type="image/x-icon" href="data:image/x-icon;base64,">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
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
            <h2>Gerenciar Perguntas</h2>
            
            <?php if (isset($success)): ?>
                <div class="success-message"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if (isset($error)): ?>
                <div class="error-message"><?php echo $error; ?></div>
            <?php endif; ?>

            <div class="questions-actions">
                <button id="add-question" class="button">Adicionar Pergunta</button>
                
                <div class="filters">
                    <select id="phase-filter" class="select">
                        <option value="">Todas as Fases</option>
                        <option value="1">Fase 1</option>
                        <option value="2">Fase 2</option>
                        <option value="3">Fase 3</option>
                        <option value="4">Fase 4</option>
                    </select>
                    
                    <input type="text" id="search" class="input" placeholder="Pesquisar pergunta...">
                </div>
            </div>

            <table class="admin-table questions-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Pergunta</th>
                        <th>Fase</th>
                        <th>Respostas</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($questions as $question): ?>
                    <tr>
                        <td><?php echo $question['id']; ?></td>
                        <td><?php echo htmlspecialchars($question['text']); ?></td>
                        <td>Fase <?php echo $question['phase']; ?></td>
                        <td>
                            <button class="button button-small view-answers" data-question-id="<?php echo $question['id']; ?>">
                                Ver Respostas
                            </button>
                        </td>
                        <td>
                            <button class="button button-small edit-question" data-question-id="<?php echo $question['id']; ?>">
                                Editar
                            </button>
                            <button class="button button-small button-danger delete-question" data-question-id="<?php echo $question['id']; ?>">
                                Excluir
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="pagination">
                <?php if ($currentPage > 1): ?>
                    <a href="?page=<?php echo $currentPage - 1; ?>" class="button button-small">&laquo; Anterior</a>
                <?php endif; ?>
                
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <a href="?page=<?php echo $i; ?>" class="button button-small <?php echo $i === $currentPage ? 'active' : ''; ?>">
                        <?php echo $i; ?>
                    </a>
                <?php endfor; ?>
                
                <?php if ($currentPage < $totalPages): ?>
                    <a href="?page=<?php echo $currentPage + 1; ?>" class="button button-small">Próxima &raquo;</a>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <!-- Modal de Pergunta -->
    <div id="question-modal" class="modal">
        <div class="modal-content">
            <h3>Adicionar Pergunta</h3>
            <form id="question-form" class="admin-form">
                <input type="hidden" name="id" id="question-id">
                
                <div class="form-group">
                    <label for="question-text">Pergunta:</label>
                    <textarea name="text" id="question-text" required></textarea>
                </div>
                
                <div class="form-group">
                    <label for="question-phase">Fase:</label>
                    <select name="phase" id="question-phase" required>
                        <option value="1">Fase 1</option>
                        <option value="2">Fase 2</option>
                        <option value="3">Fase 3</option>
                        <option value="4">Fase 4</option>
                    </select>
                </div>
                
                <div class="answers-container">
                    <h4>Respostas</h4>
                    
                    <div class="form-group">
                        <label>Resposta A:</label>
                        <input type="text" name="answers[0][text]" required>
                        <label class="checkbox-label">
                            <input type="radio" name="correct_answer" value="0" required>
                            Correta
                        </label>
                    </div>
                    
                    <div class="form-group">
                        <label>Resposta B:</label>
                        <input type="text" name="answers[1][text]" required>
                        <label class="checkbox-label">
                            <input type="radio" name="correct_answer" value="1">
                            Correta
                        </label>
                    </div>
                    
                    <div class="form-group">
                        <label>Resposta C:</label>
                        <input type="text" name="answers[2][text]" required>
                        <label class="checkbox-label">
                            <input type="radio" name="correct_answer" value="2">
                            Correta
                        </label>
                    </div>
                    
                    <div class="form-group">
                        <label>Resposta D:</label>
                        <input type="text" name="answers[3][text]" required>
                        <label class="checkbox-label">
                            <input type="radio" name="correct_answer" value="3">
                            Correta
                        </label>
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="button">Salvar</button>
                    <button type="button" class="button button-secondary close-modal">Cancelar</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal de Respostas -->
    <div id="answers-modal" class="modal">
        <div class="modal-content">
            <h3>Respostas</h3>
            <div id="answers-list"></div>
            <button class="button close-modal">Fechar</button>
        </div>
    </div>

    <!-- Modal de Confirmação -->
    <div id="confirm-modal" class="modal">
        <div class="modal-content">
            <h3>Confirmar Exclusão</h3>
            <p>Tem certeza que deseja excluir esta pergunta?</p>
            <div class="modal-actions">
                <button id="confirm-delete" class="button button-danger">Sim, Excluir</button>
                <button class="button button-secondary close-modal">Cancelar</button>
            </div>
        </div>
    </div>

    <footer>
        <p>&copy; 2024 Show do Milhão - Todos os direitos reservados</p>
    </footer>

    <script>
        $(document).ready(function() {
            // Abrir modal de adicionar pergunta
            $('#add-question').click(function() {
                $('#question-form')[0].reset();
                $('#question-id').val('');
                $('.modal-content h3').text('Adicionar Pergunta');
                $('#question-modal').show();
            });

            // Fechar modais
            $('.close-modal').click(function() {
                $('.modal').hide();
            });

            // Editar pergunta
            $('.edit-question').click(function() {
                const questionId = $(this).data('question-id');
                
                $.get(`/admin/questions/${questionId}`, function(data) {
                    $('#question-id').val(data.id);
                    $('#question-text').val(data.text);
                    $('#question-phase').val(data.phase);
                    
                    data.answers.forEach((answer, index) => {
                        $(`input[name="answers[${index}][text]"]`).val(answer.text);
                        if (answer.correct) {
                            $(`input[name="correct_answer"][value="${index}"]`).prop('checked', true);
                        }
                    });
                    
                    $('.modal-content h3').text('Editar Pergunta');
                    $('#question-modal').show();
                });
            });

            // Ver respostas
            $('.view-answers').click(function() {
                const questionId = $(this).data('question-id');
                
                $.get(`/admin/questions/${questionId}/answers`, function(data) {
                    let html = '<ul class="answers-list">';
                    data.forEach((answer, index) => {
                        html += `
                            <li class="${answer.correct ? 'correct' : ''}">
                                ${String.fromCharCode(65 + index)}: ${answer.text}
                                ${answer.correct ? ' (Correta)' : ''}
                            </li>
                        `;
                    });
                    html += '</ul>';
                    
                    $('#answers-list').html(html);
                    $('#answers-modal').show();
                });
            });

            // Excluir pergunta
            $('.delete-question').click(function() {
                const questionId = $(this).data('question-id');
                $('#confirm-delete').data('question-id', questionId);
                $('#confirm-modal').show();
            });

            $('#confirm-delete').click(function() {
                const questionId = $(this).data('question-id');
                
                $.ajax({
                    url: `/admin/questions/${questionId}`,
                    method: 'DELETE',
                    success: function() {
                        location.reload();
                    }
                });
            });

            // Filtrar perguntas
            $('#phase-filter').change(function() {
                filterQuestions();
            });

            $('#search').keyup(function() {
                filterQuestions();
            });

            function filterQuestions() {
                const phase = $('#phase-filter').val();
                const search = $('#search').val().toLowerCase();
                
                $('.questions-table tbody tr').each(function() {
                    const questionPhase = $(this).find('td:nth-child(3)').text().replace('Fase ', '');
                    const questionText = $(this).find('td:nth-child(2)').text().toLowerCase();
                    
                    const matchesPhase = !phase || questionPhase === phase;
                    const matchesSearch = !search || questionText.includes(search);
                    
                    $(this).toggle(matchesPhase && matchesSearch);
                });
            }

            // Submeter formulário
            $('#question-form').submit(function(e) {
                e.preventDefault();
                
                const formData = $(this).serializeArray();
                const questionId = $('#question-id').val();
                const url = questionId ? `/admin/questions/${questionId}` : '/admin/questions';
                const method = questionId ? 'PUT' : 'POST';
                
                $.ajax({
                    url: url,
                    method: method,
                    data: formData,
                    success: function() {
                        location.reload();
                    }
                });
            });
        });
    </script>
</body>
</html> 
