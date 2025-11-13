<?php
session_start();
include("../connection.php");

$usuario = $_POST["usuario"] ?? '';
$senha = $_POST["senha"] ?? '';

/* Consulta */
$sql = "SELECT * FROM usuarios WHERE usuario = '$usuario' LIMIT 1";
$result = $connection->query($sql);

if ($result->num_rows > 0) {
    $user = $result->fetch_object();

    /* Verifica senha (com hash) */
    if (password_verify($senha, $user->senha)) {
        /* Cria Sessão */
        $_SESSION["usuario_id"] = $user->id;
        $_SESSION["usuario_nome"] = $user->usuario;

        /* Redireciona para pagina principal */
        header("Location: ../index.php");
        exit;
    } else {
        echo "<script>alert('Senha incorreta!'); history.back();</script>";
        exit;
    }
} else {
    echo "<script>alert('Usuário não encontrado!'); history.back();</script>";
    exit;
}
