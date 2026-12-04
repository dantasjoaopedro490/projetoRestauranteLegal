<?php
namespace RestauranteLegal\DAO;

use PDO;
class PratoDAO
{
    private ?PDO $db;
    private string $tabela = "pratos";

    public function __construct(PDO $conexao)
    {
        $this->db = $conexao;
    }

    //metodos da API
    public function getall()
    {
        $query = "SELECT idPrato, nomePrato, descricao, preco FROM " . $this->tabela;

        $stmt = $this->db->prepare($query);

        $stmt->execute();

        return $stmt;
    }

}

?>