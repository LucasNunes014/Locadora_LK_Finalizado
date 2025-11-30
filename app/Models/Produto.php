<?php
// Em qual pasta ele está
namespace App\Models;

use PDO;
use App\Core\Database;
use PDOException;

// Mesmo nome do arquivo
class Produto
{

    // Aqui declaramaos a função para cada operação do CRUD

    // Busca todos os produtos no BD
    public static function buscarTodos()
    {
        // Primeiro vamos conectar no banco de dados
        // Precisamos importar o PDO antes de criar a classe
        // Como vamos utilizar arquivo DATABASE, importamos ele tambem
        $pdo = Database::conectar();

        // Geramos o script SQL de consulta
        $sql = "SELECT * FROM produtos";

        // Retornamos o resutado da consulta
        return $pdo->query($sql)->fetchAll();
    }

    public static function salvar($dados)
    {
        try {
            $pdo = Database::conectar();

            // Produtos não tem senha criptografada, então removemos aquela linha

            // SQL ajustado para a tabela PRODUTOS
            $sql = "INSERT INTO produtos (nome, descricao, preco, imagem, categoria)";
            $sql .= " VALUES (:nome, :descricao, :preco, :imagem, :categoria)";

            //Prepara o SQL para ser inserido no BD e limpa códigos maliciosos
            $stmt = $pdo->prepare($sql);

            // Passa as variaveis para o SQL
            $stmt->bindParam(':nome', $dados['nome']);
            $stmt->bindParam(':descricao', $dados['descricao']);
            $stmt->bindParam(':preco', $dados['preco']);
            $stmt->bindParam(':imagem', $dados['imagem']);
            $stmt->bindParam(':categoria', $dados['categoria']);

            // executa o SQL
            $stmt->execute();

            // Retorna o ID do registro no BD
            return (int) $pdo->lastInsertId();
        } catch (PDOException $e) {
            echo "Erro ao Inserir: " . $e->getMessage();
            exit;
        }
    }
}
