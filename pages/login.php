<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Krafa Estoque - Login</title>
    <link rel="icon" type="image/x-icon" href="/php.png">
    <link rel="stylesheet" href="/krafa/css/bootstrap.min.css">
</head>

<body class="bg-light d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow-lg border-0 p-4" style="width: 100%; max-width: 400px; border-radius: 1rem;">
        <div class="text-center mb-4">
            <h4 class="fw-bold text-primary">Krafa Estoque</h4>
        </div>
        <form method="POST" action="/krafa/pages/login-action.php">
            <div class="mb-0">
                <label for="usuario" class="form-label fw-semibold">Usuário</label>
                <input required type="text" name="usuario" id="usuario" class="form-control" placeholder="Digite seu usuário">
                <small id="erro_usuario" class="text-danger d-block" style="min-height: 2em;"></small>
            </div>
            <div class="mb-3">
                <label for="senha" class="form-label fw-semibold">Senha</label>
                <input required type="password" name="senha" id="senha" class="form-control" placeholder="Digite sua senha">
            </div>
            <button type="submit" id="botao" class="btn btn-primary w-100 py-2 fw-semibold">Entrar</button>
            <div class="text-center mt-4">
                <small class="text-muted">&copy; <?php echo date('Y'); ?> Krafa Estoque</small>
            </div>
        </form>
    </div>
    <script src="/krafa/js/bootstrap.bundle.min.js"></script>
    <script>
        let usuarioExiste = false;
        const usuarioInput = document.getElementById('usuario');
        const erro_usuario = document.getElementById('erro_usuario');
        const botao = document.getElementById('botao');
        let timeout = null;

        usuarioInput.addEventListener('input', () => {
            clearTimeout(timeout);
            const valorUsuario = usuarioInput.value.trim();
            erro_usuario.textContent = '';
            usuarioExiste = false;

            if (valorUsuario.length < 5) {
                erro_usuario.textContent = 'Usuário deve ter pelo menos 5 caracteres.';
                erro_usuario.classList.remove('text-success');
                erro_usuario.classList.add('text-danger');
                return;
            }

            timeout = setTimeout(() => {
                fetch(`user/user-verify.php?usuario=${encodeURIComponent(valorUsuario)}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.existente) {
                            erro_usuario.textContent = 'Usuário Conferido ✅';
                            erro_usuario.classList.remove('text-danger');
                            erro_usuario.classList.add('text-success');
                            usuarioExiste = false;
                        } else {
                            erro_usuario.textContent = 'Usuário Inexistente ❌';
                            erro_usuario.classList.remove('text-success');
                            erro_usuario.classList.add('text-danger');
                            usuarioExiste = true;
                        }
                    })
            }, 300);
        });
    </script>
</body>

</html>