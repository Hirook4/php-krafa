<?php
switch ($_REQUEST["action"] ?? "") {
    case 'create':
        $nome = trim($_POST["nome"]);
        $usuario = trim($_POST["usuario"]);
        $senha = $_POST["senha"];

        if (empty($nome) || empty($usuario) || empty($senha)) {
            echo "<script>alert('Preencha todos os campos!');</script>";
            break;
        }

        $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

        $sql = "INSERT INTO usuarios (nome, usuario, senha) VALUES (?, ?, ?)";
        $stmt = $connection->prepare($sql);
        $stmt->bind_param("sss", $nome, $usuario, $senhaHash);

        if ($stmt->execute()) {
            echo "<script>alert('Usuário Cadastrado com Sucesso!');</script>";
        } else {
            echo "<script>alert('Erro ao Cadastrar Usuário!');</script>";
        }

        echo "<script>location.href='?page=user-list';</script>";
        break;

    case 'edit':
        $id = (int)$_POST["id"];
        $nome = trim($_POST["nome"]);
        $senha = trim($_POST["senha"]);

        if (!empty($senha)) {
            /* Atualiza tudo */
            $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
            $stmt = $connection->prepare("UPDATE usuarios SET nome=?, senha=? WHERE id=?");
            $stmt->bind_param("ssi", $nome, $senhaHash, $id);
        } else {
            /* Atualiza nome */
            $stmt = $connection->prepare("UPDATE usuarios SET nome=? WHERE id=?");
            $stmt->bind_param("si", $nome, $id);
        }

        if ($stmt->execute()) {
            echo "<script>alert('Usuário atualizado com sucesso!');</script>";
        } else {
            echo "<script>alert('Erro ao atualizar usuário!');</script>";
        }

        echo "<script>location.href='?page=user-list';</script>";
        break;


    case 'delete':
        $sql = "DELETE FROM usuarios WHERE id = ?";
        $stmt = $connection->prepare($sql);
        $stmt->bind_param("i", $_REQUEST["id"]);
        $result = $stmt->execute();

        if ($result) {
            print "<script>alert('Usuário Excluído com Sucesso!');</script>";
        } else {
            print "<script>alert('Erro ao Excluir Usuário.');</script>";
        }

        print "<script>location.href='?page=user-list';</script>";
        break;
    default:
        echo "<script>alert('404')</script>";
        break;
}
