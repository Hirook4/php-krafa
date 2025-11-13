<?php
session_start();

/* Se o usuário NÃO estiver logado, redireciona para login.php */
if (!isset($_SESSION['usuario_id'])) {
    header("Location: pages/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Krafa Estoque</title>
    <link rel="icon" type="image/x-icon" href="php.png">
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>

<body>
    <nav class="px-5 navbar navbar-expand-lg navbar-light bg-light">
        <a class="navbar-brand" href="?page=">Krafa Estoques</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" href="?page=product-list">Lista de Produtos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="?page=product-new">Cadastrar Produto</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="?page=user-list">Lista de Usuários</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="?page=user-new">Cadastrar Usuário</a>
                </li>
            </ul>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="?page=logout">Sair</a>
                </li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <div class="row">
            <div class="col mt-5">
                <?php
                $page = isset($_REQUEST["page"]) ? $_REQUEST["page"] : "";
                include("connection.php");
                switch ($page) {
                    case "product-new":
                        include("pages/product/product-new.php");
                        break;
                    case "product-save":
                        include("pages/product/product-save.php");
                        break;
                    case "product-list":
                        include("pages/product/product-list.php");
                        break;
                    case "product-edit":
                        include("pages/product/product-edit.php");
                        break;
                    /* Usuário */
                    case "user-new":
                        include("pages/user/user-new.php");
                        break;
                    case "user-save":
                        include("pages/user/user-save.php");
                        break;
                    case "user-list":
                        include("pages/user/user-list.php");
                        break;
                    case "user-edit":
                        include("pages/user/user-edit.php");
                        break;
                    /* Login */
                    case "login-action":
                        include("pages/login-action.php");
                        break;
                    case "logout":
                        /* Destrói a sessão e redireciona para login */
                        session_destroy();
                        header("Location: pages/login.php");
                        exit;
                    default:
                        include("pages/product/product-list.php");
                        print "<h1>Bem Vindo!</h1>";
                        break;
                }
                ?>
            </div>
        </div>
    </div>
    <script src="js/bootstrap.bundle.min.js"></script>
</body>

</html>