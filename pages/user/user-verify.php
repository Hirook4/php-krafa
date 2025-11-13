<?php
header('Content-Type: application/json');
include('../../connection.php');

if (isset($_GET['usuario'])) {
    $usuario = trim($_GET['usuario']);

    $stmt = $connection->prepare("SELECT id FROM usuarios WHERE usuario = ?");
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $stmt->store_result();

    echo json_encode(['existente' => $stmt->num_rows > 0]);

    $stmt->close();
} else {
    echo json_encode(['erro' => 'Parâmetro "usuario" não informado.']);
}
