<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Usuários - Show do Milhão</title>
    <link rel="stylesheet" href="/css/style.css">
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
            <h2>Gerenciar Usuários</h2>
            
            <?php if (isset($success)): ?>
                <div class="success-message"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if (isset($error)): ?>
                <div class="error-message"><?php echo $error; ?></div>
            <?php endif; ?>

            <div class="users-actions">
                <button id="add-user" class="button">Adicionar Usuário</button>
                
                <div class="filters">
                    <select id="role-filter" class="select">
                        <option value="">Todos os Tipos</option>
                        <option value="admin">Administrador</option>
                        <option value="user">Usuário</option>
                    </select>
                    
                    <input type="text" id="search" class="input" placeholder="Pesquisar usuário...">
                </div>
            </div>

            <table class="admin-table users-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>E-mail</th>
                        <th>Tipo</th>
                        <th>Jogos</th>
                        <th>Maior Prêmio</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?php echo $user['id']; ?></td>
                        <td><?php echo htmlspecialchars($user['name']); ?></td>
                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                        <td>
                            <span class="role-badge <?php echo $user['role']; ?>">
                                <?php echo $user['role'] === 'admin' ? 'Administrador' : 'Usuário'; ?>
                            </span>
                        </td>
                        <td><?php echo $user['total_games']; ?></td>
                        <td>R$ <?php echo number_format($user['highest_prize'], 2, ',', '.'); ?></td>
                        <td>
                            <button class="button button-small edit-user" data-user-id="<?php echo $user['id']; ?>">
                                Editar
                            </button>
                            <?php if ($user['id'] !== $_SESSION['user_id']): ?>
                            <button class="button button-small button-danger delete-user" data-user-id="<?php echo $user['id']; ?>">
                                Excluir
                            </button>
                            <?php endif; ?>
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

    <!-- Modal de Usuário -->
    <div id="user-modal" class="modal">
        <div class="modal-content">
            <h3>Adicionar Usuário</h3>
            <form id="user-form" class="admin-form">
                <input type="hidden" name="id" id="user-id">
                
                <div class="form-group">
                    <label for="user-name">Nome:</label>
                    <input type="text" name="name" id="user-name" required>
                </div>
                
                <div class="form-group">
                    <label for="user-email">E-mail:</label>
                    <input type="email" name="email" id="user-email" required>
                </div>
                
                <div class="form-group">
                    <label for="user-password">Senha:</label>
                    <input type="password" name="password" id="user-password" minlength="6">
                    <small class="help-text">Deixe em branco para manter a senha atual ao editar</small>
                </div>
                
                <div class="form-group">
                    <label for="user-role">Tipo:</label>
                    <select name="role" id="user-role" required>
                        <option value="user">Usuário</option>
                        <option value="admin">Administrador</option>
                    </select>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="button">Salvar</button>
                    <button type="button" class="button button-secondary close-modal">Cancelar</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal de Confirmação -->
    <div id="confirm-modal" class="modal">
        <div class="modal-content">
            <h3>Confirmar Exclusão</h3>
            <p>Tem certeza que deseja excluir este usuário? Esta ação não pode ser desfeita.</p>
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
            // Abrir modal de adicionar usuário
            $('#add-user').click(function() {
                $('#user-form')[0].reset();
                $('#user-id').val('');
                $('#user-password').prop('required', true);
                $('.modal-content h3').text('Adicionar Usuário');
                $('#user-modal').show();
            });

            // Fechar modais
            $('.close-modal').click(function() {
                $('.modal').hide();
            });

            // Editar usuário
            $('.edit-user').click(function() {
                const userId = $(this).data('user-id');
                
                $.get(`/admin/users/${userId}`, function(data) {
                    $('#user-id').val(data.id);
                    $('#user-name').val(data.name);
                    $('#user-email').val(data.email);
                    $('#user-role').val(data.role);
                    $('#user-password').prop('required', false);
                    
                    $('.modal-content h3').text('Editar Usuário');
                    $('#user-modal').show();
                });
            });

            // Excluir usuário
            $('.delete-user').click(function() {
                const userId = $(this).data('user-id');
                $('#confirm-delete').data('user-id', userId);
                $('#confirm-modal').show();
            });

            $('#confirm-delete').click(function() {
                const userId = $(this).data('user-id');
                
                $.ajax({
                    url: `/admin/users/${userId}`,
                    method: 'DELETE',
                    success: function() {
                        location.reload();
                    }
                });
            });

            // Filtrar usuários
            $('#role-filter').change(function() {
                filterUsers();
            });

            $('#search').keyup(function() {
                filterUsers();
            });

            function filterUsers() {
                const role = $('#role-filter').val();
                const search = $('#search').val().toLowerCase();
                
                $('.users-table tbody tr').each(function() {
                    const userRole = $(this).find('td:nth-child(4) .role-badge').hasClass('admin') ? 'admin' : 'user';
                    const userName = $(this).find('td:nth-child(2)').text().toLowerCase();
                    const userEmail = $(this).find('td:nth-child(3)').text().toLowerCase();
                    
                    const matchesRole = !role || userRole === role;
                    const matchesSearch = !search || userName.includes(search) || userEmail.includes(search);
                    
                    $(this).toggle(matchesRole && matchesSearch);
                });
            }

            // Submeter formulário
            $('#user-form').submit(function(e) {
                e.preventDefault();
                
                const formData = $(this).serializeArray();
                const userId = $('#user-id').val();
                const url = userId ? `/admin/users/${userId}` : '/admin/users';
                const method = userId ? 'PUT' : 'POST';
                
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
