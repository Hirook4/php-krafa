<h1>Estoque</h1>

<?php
$sql = "SELECT * FROM usuarios";
$result = $connection->query($sql);
$rowCount = $result->num_rows;

if ($rowCount > 0) {
    print "<table class='table table-striped'>";
    print "<tr>
    <th scope='col'>Data Cadastro</th>
    <th scope='col'>Nome</th>
    <th scope='col'>Usuário</th>
    <th scope='col'>Funções</th>
    </tr>";

    while ($row = $result->fetch_object()) {
        print "<tr>";
        print "<td>" . $row->data_cadastro . "</td>";
        print "<td>" . $row->nome . "</td>";
        print "<td>" . $row->usuario . "</td>";
        print "<td><button onclick=\"location.href='?page=user-edit&id={$row->id}'\" type='button' class='mx-1 btn btn-primary'>Editar</button>";
        print "<button onclick=\"if(confirm('Deseja deletar $row->nome?')){location.href='?page=user-save&action=delete&id=" . $row->id . "';}else{false;}\" class='mx-1 btn btn-danger'>Excluir</button>";
        print "</tr>";
    }

    print "</tbody></table>";
} else {
    print "<p class='alert alert-danger'>Nenhum Usuário Encontrado</p>";
}
