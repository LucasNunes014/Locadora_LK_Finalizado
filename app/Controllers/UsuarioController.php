<?php 

namespace App\Controllers;

// Importa o Model de usuario
use App\Models\Usuario;

class UsuarioController{

    // Busca os usuarios e chama a tela de listar
    public function listar(){
        // Chama a Model e a função que busca os dados e armazena na var
        $listar_usuarios = Usuario::buscarTodos();

        render("usuarios/listar_usuarios.php", [
            'title' => "Lista de Usuarios",
            'usuarios'=> $listar_usuarios
        ]);
    }
}