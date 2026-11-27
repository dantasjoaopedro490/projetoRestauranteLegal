<?php
namespace RestauranteLegal\Models;
 
use Exception;
 
class Marmita {
    private int $idMarmita;
    private string $nomeMarmita;
    private string $descricao;
    private float $preco;
    private string $tabela = "Marmita";
 
    public function __construct(int $idMarmita, string $nomeMarmita, string $descricao, float $preco) {
        $this->setIdMarmita($idMarmita);
        $this->setNomeMarmita($nomeMarmita);
        $this->setDescricao($descricao);
        $this->setPreco($preco);
    }

    public function setIdMarmita(int $idMarmita): void {
        $this->idMarmita = $idMarmita;
    }

    public function setNomeMarmita(string $nomeMarmita): void {

        if (trim($nomeMarmita) === "") {
        throw new Exception("O nome da marmita não pode ser vazio.");
        } else if (strlen($nomeMarmita) < 3) {
        throw new Exception("O nome da marmita deve ter ao menos 3 caracteres.");
        }
        $this->nomeMarmita = $nomeMarmita;
    }

    public function setDescricao(string $descricao): void {
        $this->descricao = $descricao;
    }

    public function setPreco($preco): void {

        if (!is_numeric($preco)) {
            throw new Exception("O preço deve ser um valor numérico válido. Textos não são permitidos.");
        }


        if ($preco < 0) {
            throw new Exception("O preço da marmita não pode ser menor do que zero.");
        }
        $this->preco = (float) $preco;
    }


    public function aplicarDesconto(float $porcentagemDesconto): void {
        if ($porcentagemDesconto < 0 || $porcentagemDesconto > 100) {
        throw new Exception("O valor do desconto deve ser entre 0 e 100 porcento.");
        }
        $desconto = ($this->preco * $porcentagemDesconto) / 100;
        $this->preco -= $desconto;
    }
 
    //Getters
    public function getIdMarmita(): int {
        return $this->idMarmita;
    }
 
    public function getNomeMarmita(): string {
        return $this->nomeMarmita;
    }
 
    public function getDescricao(): string {
        return $this->descricao;
    }
 
    public function getPrecoFormatado(): string {
        return "R$ " . number_format($this->preco, 2);
    }
 
    public function getMarmitaHTML(): string {
        return "======MARMITA FEITA====== <br>
                id: " . $this->getIdMarmita() . " <br>
                Nome da Marmita: " . $this->getNomeMarmita() . " <br>
                Descrição: " . $this->getDescricao() . " <br>
                Preço: " . $this->getPrecoFormatado() . " <br><br>";
    }
}