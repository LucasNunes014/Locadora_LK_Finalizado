<?php 

namespace App\Controllers;

// Importa o Model de produto
use App\Models\Produto;

class ProdutoController{

    // Busca os usuarios e chama a tela de listar
    public function listar(){
        // Chama a Model e a função que busca os dados e armazena na var
        $listar_produtos= Produto::buscarTodos();

        render("produtos/listar_produtos.php", [
            'title' => "Lista de Produtos",
            'produtos'=> $listar_produtos
        ]);
    }
}