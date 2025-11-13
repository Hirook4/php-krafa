<h1>Editar Usuários</h1>
<?php
$sql = "SELECT * FROM usuarios WHERE id=" . $_REQUEST["id"];
$result = $connection->query($sql);
$item = $result->fetch_object();
?>

<form action="?page=user-save" method="POST" onsubmit="return validarSenha()">
    <input type="hidden" name="action" value="edit">
    <input type="hidden" name="id" value="<?php print $item->id; ?>">
    <div class="mb-3">
        <label>Nome</label>
        <input required value="<?php print $item->nome; ?>" type="text" name="nome" class="form-control">
    </div>
    <div class="mb-3">
        <label>Usuário</label>
        <input disabled value="<?php print $item->usuario; ?>" type="text" class="form-control">
    </div>
    <div class="mb-3">
        <label>Senha</label>
        <input type="password" id="senha" name="senha" class="form-control">
        <small class="text-primary">Deixe em branco para manter a mesma senha!</small>

    </div>
    <div class="mb-0">
        <label>Confirmar Senha</label>
        <input type="password" id="confirmar_senha" name="confirmar_senha" class="form-control">
        <small id="erro_senha" class="text-danger d-block" style="min-height: 2em;"></small>
    </div>
    <div class="mb-3">
        <button type="submit" class="btn btn-primary">submit</button>
    </div>
</form>

<!-- <script>
    /* Verificações de Usuário*/
    let usuarioDisponivel = false;
    const usuarioInput = document.getElementById('usuario');
    const erro_usuario = document.getElementById('erro_usuario');
    let timeout = null;

    usuarioInput.addEventListener('input', () => {
        clearTimeout(timeout);
        const valorUsuario = usuarioInput.value.trim();
        erro_usuario.textContent = '';
        usuarioDisponivel = false;

        if (valorUsuario.length < 5) {
            erro_usuario.textContent = 'Usuário deve ter pelo menos 5 caracteres.';
            erro_usuario.classList.remove('text-success');
            erro_usuario.classList.add('text-danger');
            return;
        }

        timeout = setTimeout(() => {
            fetch(`pages/user/user-verify.php?usuario=${encodeURIComponent(valorUsuario)}`)
                .then(response => response.json())
                .then(data => {
                    if (data.existente) {
                        erro_usuario.textContent = 'Esse usuário já está em uso!';
                        erro_usuario.classList.remove('text-success');
                        erro_usuario.classList.add('text-danger');
                        usuarioDisponivel = false;
                    } else {
                        erro_usuario.textContent = 'Usuário disponível!';
                        erro_usuario.classList.remove('text-danger');
                        erro_usuario.classList.add('text-success');
                        usuarioDisponivel = true;
                    }
                })
        }, 300);
    });

    /* Verificações de Senha */
    function validarSenha() {
        const senha = document.getElementById('senha').value.trim();
        const confirmar = document.getElementById('confirmar_senha').value.trim();
        const erro_senha = document.getElementById('erro_senha');

        erro_senha.textContent = '';

        if (!usuarioDisponivel) {
            alert('Escolha outro nome de usuário, este já está em uso!');
            return false;
        }

        if (senha === '' || confirmar === '') {
            erro_senha.textContent = 'Preencha os campos de senha!';
            return false;
        }

        if (senha !== confirmar) {
            erro_senha.textContent = 'As senhas não coincidem!';
            return false;
        }

        if (senha.length < 6) {
            erro_senha.textContent = 'A senha deve ter pelo menos 6 caracteres.';
            return false;
        }

        return true;
    }

    document.getElementById('confirmar_senha').addEventListener('input', () => {
        const senha = document.getElementById('senha').value;
        const confirmar = document.getElementById('confirmar_senha').value;
        const erro_senha = document.getElementById('erro_senha');

        if (confirmar && senha !== confirmar) {
            erro_senha.textContent = 'As senhas não coincidem!';
        } else {
            erro_senha.textContent = '';
        }
    });
</script> -->