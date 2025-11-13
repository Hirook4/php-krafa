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

            <div class="mb-0">
                <label for="senha" class="form-label fw-semibold">Senha</label>
                <input required type="password" name="senha" id="senha" class="form-control" placeholder="Digite sua senha">
                <small id="erro_senha" class="text-danger d-block" style="min-height: 2em;"></small>
            </div>

            <button type="submit" id="botao" class="btn btn-primary w-100 py-2 fw-semibold disabled" disabled>Entrar</button>

            <div class="text-center mt-4">
                <small class="text-muted">&copy; <?php echo date('Y'); ?> Krafa Estoque</small>
            </div>
        </form>
    </div>
    <script src="/krafa/js/bootstrap.bundle.min.js"></script>
    <script>
        const usuarioInput = document.getElementById('usuario');
        const senhaInput = document.getElementById('senha');
        const erro_usuario = document.getElementById('erro_usuario');
        const erro_senha = document.getElementById('erro_senha');
        const botao = document.getElementById('botao');

        let usuarioValido = false;
        let senhaValida = false;
        let timeout = null;

        function atualizarBotao() {
            if (usuarioValido && senhaValida) {
                botao.disabled = false;
                botao.classList.remove('disabled');
            } else {
                botao.disabled = true;
                botao.classList.add('disabled');
            }
        }

        usuarioInput.addEventListener('input', () => {
            clearTimeout(timeout);
            const valorUsuario = usuarioInput.value.trim();
            erro_usuario.textContent = '';
            usuarioValido = false;
            atualizarBotao();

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
                            erro_usuario.textContent = 'Usuário conferido ✅';
                            erro_usuario.classList.remove('text-danger');
                            erro_usuario.classList.add('text-success');
                            usuarioValido = true;
                        } else {
                            erro_usuario.textContent = 'Usuário inexistente ❌';
                            erro_usuario.classList.remove('text-success');
                            erro_usuario.classList.add('text-danger');
                            usuarioValido = false;
                        }
                        atualizarBotao();
                    });
            }, 300);
        });

        senhaInput.addEventListener('input', () => {
            const valorSenha = senhaInput.value.trim();
            erro_senha.textContent = '';
            senhaValida = false;

            if (valorSenha.length < 6) {
                erro_senha.textContent = 'A senha deve ter pelo menos 6 caracteres ❌';
                erro_senha.classList.remove('text-success');
                erro_senha.classList.add('text-danger');
            } else {
                erro_senha.textContent = 'Senha Válida ✅';
                erro_senha.classList.remove('text-danger');
                erro_senha.classList.add('text-success');
                senhaValida = true;
            }
            atualizarBotao();
        });
    </script>
</body>

</html>