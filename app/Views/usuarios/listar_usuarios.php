

    <table class="table table-striped table-dark">
      <thead class="thead-dark">
        <tr>
          <th scope="col">ID</th>
          <th scope="col">Nome</th>
          <th scope="col">Email</th>
          <th scope="col">Celular</th>
          <th scope="col">CPF</th>
          <th scope="col">Cidade</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($usuarios as $u): ?>
        <tr>
          <td><?= $u['id_usuario'] ?></td>
          <td><?= $u['nome'] ?></td>
          <td><?= $u['email'] ?></td>
          <td><?= $u['celular'] ?></td>
          <td><?= $u['cpf'] ?></td>
          <td><?= $u['cidade'] ?></td>
        </tr>
        <?php endforeach; ?>

   <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2"><i class="fas fa-users me-2"></i>Lista de Usuários</h1>
                    <a href="/usuarios/inserir" class="btn btn-outline-warning">
                        <i class="fas fa-user-plus me-1"></i> Adicionar Novo Usuário
                    </a>
                </div>
</body>

</html>