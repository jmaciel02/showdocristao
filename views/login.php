<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Show do Milhão</title>
    <link rel="stylesheet" href="/css/style.css">
    <link rel="icon" type="image/png" href="/images/favicon.png">
    <link rel="icon" type="image/x-icon" href="data:image/x-icon;base64,">
</head>
<body>
    <header>
        <h1>Show do Milhão</h1>
    </header>
    
    <main>
        <div class="auth-container">
            <h2>Login</h2>
            <?php if (isset($error)): ?>
                <div class="error-message"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form action="/login" method="POST" class="auth-form">
                <div class="form-group">
                    <label for="email">E-mail:</label>
                    <input type="email" id="email" name="email" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Senha:</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="button">Entrar</button>
                    <a href="/register" class="button button-secondary">Criar Conta</a>
                </div>
            </form>
        </div>
    </main>

    <footer>
        <p>&copy; 2024 Show do Milhão - Todos os direitos reservados</p>
    </footer>
</body>
</html> 
