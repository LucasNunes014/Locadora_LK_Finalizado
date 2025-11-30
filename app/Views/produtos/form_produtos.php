<div class="container-cadastro-usuarios">
  <!--enviar a foto-->
  <form class="row g-2" method="POST" action="/produtos/salvar" enctype="multipart/form-data">

    <h1 class="titulo-cadastro-usuarios">Cadastro de Produtos</h1>

    <!-- Nome do Produto -->
    <div class="col-md-12">
      <label for="input-nome" class="form-label">Nome do Filme/Jogo</label>
      <input type="text" placeholder="Ex: Matrix" class="form-control"
        value="<?= isset($dados['nome']) ? $dados['nome'] : null ?>"
        id="input-nome" name="nome">
    </div>

    <!--Categoria -->
    <div class="col-md-6">
      <label for="input-categoria" class="form-label">Categoria</label>
      <select id="input-categoria" class="form-select" name="categoria">
        <option selected disabled>Selecione...</option>
        <option value="Ação" <?= isset($dados['categoria']) && $dados['categoria'] == "Ação" ? "selected" : null ?>>Ação</option>
        <option value="Comédia" <?= isset($dados['categoria']) && $dados['categoria'] == "Comédia" ? "selected" : null ?>>Comédia</option>
        <option value="Terror" <?= isset($dados['categoria']) && $dados['categoria'] == "Terror" ? "selected" : null ?>>Terror</option>
        <option value="Ficção" <?= isset($dados['categoria']) && $dados['categoria'] == "Ficção" ? "selected" : null ?>>Ficção Científica</option>
        <option value="Romance" <?= isset($dados['categoria']) && $dados['categoria'] == "Romance" ? "selected" : null ?>>Romance</option>
        <option value="Jogos" <?= isset($dados['categoria']) && $dados['categoria'] == "Jogos" ? "selected" : null ?>>Jogos</option>
      </select>
    </div>

    <!-- Preço -->
    <div class="col-md-6">
      <label for="input-preco" class="form-label">Preço (R$)</label>
      <input type="number" step="0.01" placeholder="0.00" class="form-control"
        value="<?= isset($dados['preco']) ? $dados['preco'] : null ?>"
        id="input-preco" name="preco">
    </div>

    <!-- Imagem -->
    <div class="col-md-12">
      <label for="input-imagem" class="form-label">Capa do Filme</label>
      <input type="file" class="form-control" id="input-imagem" name="imagem">
    </div>

    <!-- Descrição -->
    <div class="col-md-12">
      <label for="input-descricao" class="form-label">Sinopse / Descrição</label>
      <textarea class="form-control" id="input-descricao" name="descricao" rows="4"
        placeholder="Digite um resumo sobre o filme..."><?= isset($dados['descricao']) ? $dados['descricao'] : null ?></textarea>
    </div>

    <!-- Botão -->
    <div class="botao-usuarios">
      <div class="col-12 d-flex justify-content-center">
        <div class="col-md-3">
          <button type="submit" class="btn btn-outline-warning w-100">Cadastrar Produto</button>
        </div>
      </div>
    </div>

  </form>
</div>