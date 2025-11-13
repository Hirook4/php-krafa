<h1>Estoque</h1>

<?php
$sql = "SELECT * FROM produtos";
$result = $connection->query($sql);
$rowCount = $result->num_rows;

if ($rowCount > 0) {
    print "<table class='table table-striped'>";
    print "<tr>
    <th scope='col'>Última Conferência</th>
    <th scope='col'>Nome do Produto</th>
    <th scope='col'>Tamanho</th>
    <th scope='col'>Quantidade no Sistema</th>
    <th scope='col'>Quantidade no Estoque</th>
    <th scope='col'>Divergencia</th>
    <th scope='col'>Conferente</th>
    <th scope='col'>Funções</th>
    </tr>";

    while ($row = $result->fetch_object()) {
        print "<tr>";
        print "<td>" . $row->data_conferencia . "</td>";
        print "<td>" . $row->nome . "</td>";
        print "<td>" . $row->tamanho . "</td>";
        print "<td>" . $row->qtd_sistema . "</td>";
        print "<td>" . $row->qtd_estoque . "</td>";
        $divergencia = ($row->divergencia == 0) ? "<span class='text-danger fw-bold'>Sim</span>" : "<span class='text-success fw-bold'>Não</span>";
        print "<td>" . $divergencia . "</td>";
        print "<td><strong>" . $row->conferente . "</strong></td>";
        print "<td><button onclick=\"location.href='?page=product-edit&id={$row->id}'\" type='button' class='mx-1 btn btn-primary'>Editar</button>";
        print "<button onclick=\"if(confirm('Deseja deletar $row->nome?')){location.href='?page=product-save&action=delete&id=" . $row->id . "';}else{false;}\" class='mx-1 btn btn-danger'>Excluir</button>";
        print "</tr>";
    }

    print "</tbody></table>";
} else {
    print "<p class='alert alert-danger'>Nenhum Produto Encontrado</p>";
}
