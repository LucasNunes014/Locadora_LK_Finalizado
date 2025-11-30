<?php

namespace App\Controllers;

// Importa o Model de usuario
use App\Models\Usuario;

class UsuarioController
{

    // Busca os usuarios e chama a tela de listar
    public function listar()
    {
        // Chama a Model e a função que busca os dados e armazena na var
        $listar_usuarios = Usuario::buscarTodos();

        render("usuarios/listar_usuarios.php", [
            'title' => "Lista de Usuarios",
            'usuarios' => $listar_usuarios
        ]);
    }

    public function salvar()
    {
        //1. Limpa os dados, remove tudo que nao for texto puro
        $dados = [
            'nome' => filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS),
            'senha' => filter_input(INPUT_POST, 'senha', FILTER_DEFAULT),
            'nome_social' => filter_input(INPUT_POST, 'nome_social', FILTER_SANITIZE_SPECIAL_CHARS),
            'genero'     => filter_input(INPUT_POST, 'genero', FILTER_SANITIZE_SPECIAL_CHARS),
            'cpf' => filter_input(INPUT_POST, 'cpf', FILTER_SANITIZE_SPECIAL_CHARS),
            'rg' => filter_input(INPUT_POST, 'rg', FILTER_SANITIZE_SPECIAL_CHARS),
            'data_nascimento' => $_POST['data_nascimento'],
            'celular' => filter_input(INPUT_POST, 'celular', FILTER_SANITIZE_SPECIAL_CHARS),
            'rua' => filter_input(INPUT_POST, 'rua', FILTER_SANITIZE_SPECIAL_CHARS),
            'numero' => filter_input(INPUT_POST, 'numero', FILTER_SANITIZE_SPECIAL_CHARS),
            'complemento' => filter_input(INPUT_POST, 'complemento', FILTER_SANITIZE_SPECIAL_CHARS),
            'bairro' => filter_input(INPUT_POST, 'bairro', FILTER_SANITIZE_SPECIAL_CHARS),
            'cidade' => filter_input(INPUT_POST, 'cidade', FILTER_SANITIZE_SPECIAL_CHARS),
            'estado' => filter_input(INPUT_POST, 'estado', FILTER_SANITIZE_SPECIAL_CHARS),
            'email' => filter_input(INPUT_POST, 'email', FILTER_SANITIZE_SPECIAL_CHARS),
            'nivel_acesso' => !empty($_POST['nivel_acesso']) ? $_POST['nivel_acesso'] : 'Cliente',
            'cep' => filter_input(INPUT_POST, 'cep', FILTER_SANITIZE_SPECIAL_CHARS),
        ];

        print_r($dados);

        //Cria a lista de erros
        $erros = [];
        if (empty($dados['nome'])) {
            $erros[] = 'o campo NOME não pode ficar em branco!';
        } elseif (strlen($dados['nome']) < 4) { // Verifica se o nome tem menos de 4 letras
            $erros[] = 'o campo NOME deve ter mais de 3 caracteres!';
        }

        //Se nao houver erros salva
        if (empty($erros)) {
            $id = Usuario::salvar($dados);
            header('Location: /usuarios');
        } else {
            //Se houver erros, volta para o formulario
            $_SESSION['erros'] = $erros;
            $_SESSION['dados'] = $dados;
            // header('Location: /usuarios/inserir');
        }
    }       

    
}
