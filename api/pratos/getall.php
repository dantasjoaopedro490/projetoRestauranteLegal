<?php
// localhost/restaurantelegal/api/prato/getall.php
 
// Headers obrigatórios
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
 
// Incluir arquivos de banco de dados e modelo
require_once '../../Config/Database.php';
require_once '../../DAO/PratoDAO.php';
 
use RestauranteLegal\Config\Database;
use RestauranteLegal\DAO\PratoDAO;
 
// Instanciar o objeto Database e obter a conexão
$database = new Database();
$db = $database->conectar();
 
// Instanciar o objeto Pizza
$pratoDAO = new PratoDAO($db);
 
try {
    //colocar para demonstrar erro com coluna errada mas lá no método read em pizza
    // Chamar o método getall() para buscar as pizzas
    $stmt = $pratoDAO->getall();
    $num = $stmt->rowCount();
 
    // Verificar se mais de 0 registros foram encontrados
    if ($num > 0) {
        // Array de pratos
        $pratos_arr = array();
 
        // Percorrer o resultado da consulta
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            // A função extract transforma $row['nome'] em apenas $nome            
 
            $prato_item = array(
                "idPrato" => $row['idPrato'],
                "nomePrato" => $row['nomePrato'],
                "descricao" => $row['descricao'],
                "preco" => $row['preco']
            );
 
            array_push($pratos_arr, $prato_item);
        }
 
        // Definir o código de resposta como 200 OK
        http_response_code(200);
 
        // Mostrar os dados das pizzas em formato JSON
        echo json_encode($pratos_arr);
    } else {
        // Se nenhuma pizza for encontrada, definir o código de resposta como 404 Not Found
        http_response_code(404);
 
        // Informar ao usuário que nenhuma pizza foi encontrada
        echo json_encode(
            array("Mensagem" => "Nenhuma prato encontrado.")
        );
    }
} catch (PDOException $e) {
    echo json_encode(array("Erro de Banco de Dados: " => $e->getMessage()));
} catch (Throwable $e) {
    echo json_encode(array("Erro: " => $e->getMessage()));
}
 
 