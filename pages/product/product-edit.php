<h1>Editar Produto</h1>
<?php
$sql = "SELECT * FROM produtos WHERE id=" . $_REQUEST["id"];
$result = $connection->query($sql);
$item = $result->fetch_object();
?>

<form action="?page=product-save" method="POST">
    <input type="hidden" name="action" value="edit">
    <input type="hidden" name="id" value="<?php print $item->id; ?>">
    <div class="mb-3">
        <label>Nome</label>
        <input required value="<?php print $item->nome; ?>" type="text" name="nome" class="form-control">
    </div>
    <div class="mb-3">
        <label>Tamanho</label>
        <input required value="<?php print $item->tamanho; ?>" type="text" name="tamanho" class="form-control">
    </div>
    <div class="mb-3">
        <label>Quantidade no Sistema</label>
        <input required value="<?php print $item->qtd_sistema; ?>" type="number" name="qtd_sistema" class="form-control">
    </div>
    <div class="mb-3">
        <label>Quantidade no Estoque</label>
        <input required value="<?php print $item->qtd_estoque; ?>" type="number" name="qtd_estoque" class="form-control">
    </div>
    <div class="mb-3">
        <button type="submit" class="btn btn-primary">submit</button>
    </div>
</form>