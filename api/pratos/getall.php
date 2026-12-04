<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

use PDO;
use PDOException;
use Throwable;

use RestauranteLegal\Config\Database;
use RestauranteLegal\DAO\PratoDAO;
use RestauranteLegal\DAO\BebidaDAO;

// Headers obrigatórios
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . '/../../Config/Database.php';
require_once __DIR__ . '/../../DAO/PratoDAO.php';
require_once __DIR__ . '/../../DAO/BebidaDAO.php';

try {
    $database = new Database();
    $db = $database->conectar();

    $pratoDAO = new PratoDAO($db);
    $bebidaDAO = new BebidaDAO($db);

    $stmtPratos = $pratoDAO->getall();
    $pratos = $stmtPratos->fetchAll(PDO::FETCH_ASSOC);

    $stmtBebidas = $bebidaDAO->getall();
    $bebidas = $stmtBebidas->fetchAll(PDO::FETCH_ASSOC);

    if (count($pratos) > 0 || count($bebidas) > 0) {
        http_response_code(200);
        echo json_encode([
            "pratos" => $pratos,
            "bebidas" => $bebidas
        ], JSON_UNESCAPED_UNICODE);
    } else {
        http_response_code(404);
        echo json_encode(["Mensagem" => "Nenhum prato ou bebida encontrado."], JSON_UNESCAPED_UNICODE);
    }

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["Erro de Banco de Dados" => $e->getMessage()], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(["Erro" => $e->getMessage()], JSON_UNESCAPED_UNICODE);
}