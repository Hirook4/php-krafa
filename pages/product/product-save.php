<?php
switch ($_REQUEST["action"]) {
    case 'create':
        $nome = $_POST["nome"];
        $tamanho = $_POST["tamanho"];
        $qtd_sistema = $_POST["qtd_sistema"];
        $qtd_estoque = $_POST["qtd_estoque"];

        $sql = "INSERT INTO produtos(nome,tamanho,qtd_sistema,qtd_estoque) VALUES ('{$nome}','{$tamanho}','{$qtd_sistema}','{$qtd_estoque}')";
        $result = $connection->query($sql);

        if ($result == true) {
            print "<script>alert('Produto Adicionado com Sucesso!')</script>;";
            print "<script>location.href='?page=list';</script>;";
        } else {
            if ($result == true) {
                print "<script>alert('Erro ao Adicionar Produto')</script>;";
                print "<script>location.href='?page=list';</script>;";
            }
        }
        break;

    case 'edit':
        $sql = "UPDATE produtos SET nome = ?, tamanho = ?, qtd_sistema = ?, qtd_estoque = ? WHERE id = ?";
        $stmt = $connection->prepare($sql);
        $stmt->bind_param("ssiii", $_POST["nome"], $_POST["tamanho"], $_POST["qtd_sistema"], $_POST["qtd_estoque"], $_REQUEST["id"]);
        $result = $stmt->execute();

        if ($result) {
            print "<script>alert('Atualização Salva com Sucesso!');</script>";
        } else {
            print "<script>alert('Erro ao Atualizar Produto!');</script>";
        }

        print "<script>location.href='?page=product-list';</script>";
        break;


    case 'delete':
        $stmt = $connection->prepare("DELETE FROM produtos WHERE id = ?");
        $stmt->bind_param("i", $_REQUEST["id"]);
        $result = $stmt->execute();

        if ($result) {
            print "<script>alert('Produto Excluído com Sucesso!');</script>";
        } else {
            print "<script>alert('Erro ao Excluir Produto.');</script>";
        }

        print "<script>location.href='?page=product-list';</script>";
        break;

    default:
        print "<script>alert('404')</script>;";
        break;
}
