<div class="container-listagem-produtos" style="margin: 50px auto; max-width: 1000px;">

  <!--Título e Botão -->
  <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom border-warning">
    <h1 class="h2 text-warning">Lista de Produtos</h1>
    <a href="/produtos/inserir" class="btn btn-outline-warning">
      Adicionar Novo Produto
    </a>
  </div>

  <!-- Tabela -->
  <div class="table-responsive">  
    <table class="table table-striped table-dark table-hover align-middle">
      <thead>
        <tr>
          <th scope="col">ID</th>
          <th scope="col">Capa</th>
          <th scope="col">Nome</th>
          <th scope="col">Categoria</th>
          <th scope="col">Preço</th>
          <th scope="col">Ações</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($produtos as $p): ?>
          <tr>
            <td><?= $p['id'] ?></td>

            <!-- Imagem -->
            <td>
              <?php if (!empty($p['imagem'])): ?>
                <img src="/assets/img/<?= $p['imagem'] ?>" alt="Capa" width="50" style="border-radius: 5px;">
              <?php else: ?>
                <span>Sem foto</span>
              <?php endif; ?>
            </td>
            <td><?= $p['nome'] ?></td>
            <td><?= $p['categoria'] ?></td>
            <td style="color: #00ff00; font-weight: bold;">
              R$ <?= number_format($p['preco'], 2, ',', '.') ?>
            </td>
            <!-- Botões Editar e Exclui -->
            <td>
              <a href="/produtos/<?= $p['id'] ?>/editar" class="btn btn-sm btn-primary">
                Editar
              </a>
              <a href="/produtos/<?= $p['id'] ?>/excluir" class="btn btn-sm btn-danger" onclick="return confirm('Tem certeza que deseja excluir?');">
                Excluir
              </a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>