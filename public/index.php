<?php
session_start(); // INICIA A SESSÃO

// Importa o autoload do composer para carregar as rotas
require __DIR__ . '/../vendor/autoload.php';

use App\Controllers\UsuarioController;
use App\Controllers\ProdutoController;
// use App\Models\Produto; // Não precisa importar Model aqui, só Controller

function render($view, $data = []) {
    extract($data);
    ob_start();
    require __DIR__ . '/../app/Views/' . $view;
    $content = ob_get_clean();
    require __DIR__ . '/../app/Views/layouts/base.php';
}

function render_sem_template($view, $data = []) {
    extract($data);
    ob_start();
    require __DIR__ . '/../app/Views/' . $view;
}

function render_sem_login($view, $data = []) {
    extract($data);
    ob_start();
    $content = ob_get_clean();
    // carrega a página da rota
    require __DIR__ . '/../app/Views/' . $view;
}

// Obtem a URL do navegador
$url = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Navegação Geral
if ($url == "/" || $url == "/index.php") {
    render_sem_template('home.php', ['title' => 'Bem-Vindo', 'Lenda' => 'Agora eu sou uma Lenda do PHP!']);

} else if ($url == "/sobre") {
    render('sobre.php',  ['title' => 'Sobre a Página!']);

} else if ($url == "/dashboard") {
    // dashboard
    render('dashboard.php', ['title' => 'Dashboard - Locadora Lk']);

} else if ($url == "/home") {
    // home
    render('home.php', ['title' => 'Home - Locadora Lk']);
} 

// --- USUÁRIOS ---
else if ($url == "/usuarios") {
    // Cria uma instancia do Controller e chama a função de Listar
    $controller = new UsuarioController();
    $controller->listar();

} else if ($url == "/usuarios/inserir") {
    render('usuarios/form_usuarios.php',  ['title' => 'Cadastrar Usuário!']);

} else if ($url == "/usuarios/salvar" && $_SERVER['REQUEST_METHOD'] == 'POST') { 
    $controller = new UsuarioController();
    $controller->salvar(); 
}

//Produtos ( esse é com voces! eu acrdito RS)
else if ($url == "/produtos") {
    $controller = new ProdutoController();
    $controller->listar();

} else if ($url == "/produtos/inserir") {
    // CORREÇÃO AQUI: Mudamos de cadastrar_produtos.php para form_produtos.php
    render('produtos/form_produtos.php',  ['title' => 'Cadastrar Produtos!']);

} else if ($url == "/produtos/salvar" && $_SERVER['REQUEST_METHOD'] == 'POST') { 
    $controller = new ProdutoController();
    $controller->salvar(); 
}
else {
    // Página 404 simples (opcional)
    echo "<h1>Página não encontrada (404)</h1>";
}