<?php

namespace App\Services;

use App\Dto\MaterielListDto;
use App\Repository\StockRepository;

class StockService
{
    public function __construct(
        private readonly StockRepository $stockRepository
    ) {}

    /**
     * @return MaterielListDto[]
     */
    public function listerStockEtClient(): array
    {
        $stocks = $this->stockRepository->findStockAndClient();
        $result = [];

        foreach ($stocks as $stock) {
            $client = $stock->getClient();

            $result[] = new MaterielListDto(
                reference: $stock->getReference(),
                client: $client?->getNom(), // ou getNomComplet() selon ton entité
                telephone: $client?->getTelephone(),
                materiel: $stock->getMateriel(),
                quantite: $stock->getQuantite(),
                dateDebut: $stock->getDateDebut(),
                dateFin: $stock->getDateFin(),
                statut: $stock->getStatut(),
            );
        }

        return $result;
    }
}