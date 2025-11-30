<?php

namespace App\Controllers;

// Importa o Model de Produto
use App\Models\Produto;

class ProdutoController
{

    // Busca os produtos e chama a tela de listar
    public function listar()
    {
        // Chama a Model e a função que busca os dados e armazena na var
        $listar_produtos = Produto::buscarTodos();

        render("produtos/listar_produtos.php", [
            'title' => "Lista de Produtos",
            'produtos' => $listar_produtos
        ]);
    }

    public function salvar()
    {
        //1. Limpa os dados, remove tudo que nao for texto puro
        $dados = [
            'nome'      => filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS),
            'categoria' => filter_input(INPUT_POST, 'categoria', FILTER_SANITIZE_SPECIAL_CHARS),
            // Preço precisa permitir frações (centavos)
            'preco'     => filter_input(INPUT_POST, 'preco', FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION),
            'descricao' => filter_input(INPUT_POST, 'descricao', FILTER_SANITIZE_SPECIAL_CHARS),
            'imagem'    => null //Começa vazio, preenche abaixo se tiver upload
        ];

        // Upload de Imagem 
        if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === 0) {

            $pasta_destino = 'assets/img/'; // Pasta onde vai salvar

            // Pega a extensão do arquivo (jpg, png)
            $extensao = pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION);

            // Cria um nome novo único para não substituir fotos iguais
            $novo_nome_imagem = "produto_" . time() . "." . $extensao;

            // Move o arquivo para a pasta
            if (move_uploaded_file($_FILES['imagem']['tmp_name'], $pasta_destino . $novo_nome_imagem)) {
                $dados['imagem'] = $novo_nome_imagem;
            }
        }

        // Cria a lista de erros
        $erros = [];
        if (empty($dados['nome'])) {
            $erros[] = 'O campo NOME não pode ficar em branco!';
        }
        if (empty($dados['preco'])) {
            $erros[] = 'O campo PREÇO é obrigatório!';
        }

        // Se não houver erros salva
        if (empty($erros)) {
            // Chama o Model de Produto
            Produto::salvar($dados);
            header('Location: /produtos'); // Redireciona para a lista de produtos
            exit;
        } else {
            // Se houver erros, volta para o formulário
            $_SESSION['erros'] = $erros;
            $_SESSION['dados'] = $dados;
            header('Location: /produtos/salvar'); // Volta para cadastro de produtos
            exit;
        }
    }
}
