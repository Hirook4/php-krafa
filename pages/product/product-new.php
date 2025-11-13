<h1>Cadastrar Produto</h1>
<form action="?page=product-save" method="POST">
    <input type="hidden" name="action" value="create">
    <div class="mb-3">
        <label>Nome</label>
        <input required type="text" name="nome" class="form-control">
    </div>
    <div class="mb-3">
        <label>Tamanho</label>
        <input required type="text" name="tamanho" class="form-control">
    </div>
    <div class="mb-3">
        <label>Quantidade Sistema</label>
        <input required type="number" name="qtd_sistema" class="form-control">
    </div>
    <div class="mb-3">
        <label>Quantidade Estoque</label>
        <input required type="number" name="qtd_estoque" class="form-control">
    </div>
    <div class="mb-3">
        <button type="submit" class="btn btn-primary">Criar Produto</button>
    </div>
</form>