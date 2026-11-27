<?php

namespace RestauranteLegal\DAO;
use PDO;
Class PratoDAO{
private PDO $db;
private string $tabela = "pratos";
public function __construct(PDO $conexao) {
    $this->db = $conexao;

    }
    
public function getall(){
    $query = "SELECT idPrato, nomePrato, 
    descricao, preco FROM " . $this->tabela;

    $stmt = $this->db->prepare($query);
    $stmt->execute();
    return $stmt;
}
}
//Metodos da API
