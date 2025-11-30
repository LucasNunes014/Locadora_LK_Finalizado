<div class="container-listagem-usuarios" style="margin: 50px auto; max-width: 1100px;">
  <!-- Cabeçalho -->
  <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom border-warning">
    <h1 class="h2 text-warning">Lista de Usuários</h1>
    <a href="/usuarios/novo" class="btn btn-warning fw-bold">
      Adicionar Novo Usuário
    </a>
  </div>
  <!-- Tabela -->
  <div class="table-responsive">
    <table class="table table-striped table-dark table-hover align-middle">
      <thead class="text-warning">
        <tr>
          <th scope="col">ID</th>
          <th scope="col">Nome</th>
          <th scope="col">Email</th>
          <th scope="col">Celular</th>
          <th scope="col">CPF</th>
          <th scope="col">Cidade</th>
          <th scope="col" class="text-end">Ações</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($usuarios as $u): ?>
          <tr>
            <td>#<?= $u['id'] ?></td>
            <td><span class="fw-bold text-light"><?= $u['nome'] ?></span></td>
            <td><?= $u['email'] ?></td>
            <td><?= $u['celular'] ?></td>
            <td><?= $u['cpf'] ?></td>
            <td><?= $u['cidade'] ?> - <?= $u['estado'] ?></td>
            <td class="text-end">
              <a href="/usuarios/<?= $u['id'] ?>/editar" class="btn btn-sm btn-primary me-1">
                Editar
              </a>
              <a href="/usuarios/<?= $u['id'] ?>/deletar" class="btn btn-sm btn-danger" onclick="return confirm('Tem certeza que deseja excluir?');">
                Excluir
              </a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>