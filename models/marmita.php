<?php

namespace RestauranteLegal\Models;

use Exception;

class Marmita
{

    private int $idMarmita;
    private string $pratoMarmita;
    private float $precoMarmita;
    private string $validadeMarmita;
    private string $tabela = "marmitas";

    // Construtor
    public function __construct(
        int $idMarmita,
        string $pratoMarmita,
        float $precoMarmita,
        string $validadeMarmita
    ) {

        $this->setIdMarmita($idMarmita);
        $this->setPratoMarmita($pratoMarmita);
        $this->setPrecoMarmita($precoMarmita);
        $this->setValidadeMarmita($validadeMarmita);

    }

    // Getters

    public function getIdMarmita(): int
    {
        return $this->idMarmita;
    }

    public function getPratoMarmita(): string
    {
        return $this->pratoMarmita;
    }

    public function getPrecoMarmita(): float
    {
        return $this->precoMarmita;
    }

    public function getValidadeMarmita(): string
    {
        return $this->validadeMarmita;
    }

    public function getPrecoFormatado(): string
    {
        return "R$ " . number_format($this->precoMarmita, 2, ',', '.');
    }

    // Setters

    public function setIdMarmita(int $pIdMarmita): void
    {
        $this->idMarmita = $pIdMarmita;
    }

    public function setPratoMarmita(string $pPratoMarmita): void
    {

        if ($pPratoMarmita == "") {
            throw new Exception("O prato da marmita precisa ser preenchido");
        } else if (strlen($pPratoMarmita) < 3) {
            throw new Exception("O prato precisa ter ao menos 3 caracteres");
        }

        $this->pratoMarmita = $pPratoMarmita;
    }

    public function setPrecoMarmita(float $pPrecoMarmita): void
    {

        if ($pPrecoMarmita <= 0) {
            throw new Exception("O preço deve ser maior que zero");
        }

        $this->precoMarmita = $pPrecoMarmita;
    }

    public function setValidadeMarmita(string $pValidadeMarmita): void
    {

        $this->validadeMarmita = $pValidadeMarmita;
    }

    // Aplicar desconto em porcentagem

    public function aplicarDesconto(float $valorDesconto): void
    {

        if ($valorDesconto < 0 || $valorDesconto > 100) {
            throw new Exception("O desconto deve estar entre 0 e 100%");
        }

        $this->precoMarmita = $this->precoMarmita - ($this->precoMarmita * $valorDesconto / 100);

    }

    // Método HTML

    public function getMarmitaHTML(): string
    {

        return "Id: " . $this->getIdMarmita() . "<br>
        Prato: " . $this->getPratoMarmita() . "<br>
        Preço: " . $this->getPrecoFormatado() . "<br>
        Validade: " . $this->getValidadeMarmita();

    }

}