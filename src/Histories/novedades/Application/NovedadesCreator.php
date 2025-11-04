<?php


namespace HC\Histories\novedades\Application;


use HC\Histories\novedades\Domain\NovedadesEntity;
use HC\Histories\novedades\Domain\NovedadesRepository;

class NovedadesCreator
{
    private NovedadesRepository $repository;

    public function __construct(NovedadesRepository $repository)
    {
        $this->repository = $repository;
    }

    public function execute(NovedadesEntity $entity): Int
    {
        $response = $this->repository->create($entity);

        return $response;
    }
}
