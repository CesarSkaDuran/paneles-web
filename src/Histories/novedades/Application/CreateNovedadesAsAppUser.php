<?php

namespace HC\Histories\novedades\Application;

use HC\Histories\novedades\Domain\NovedadesEntity;
use HC\Histories\novedades\Domain\NovedadesRepository;

class CreateNovedadesAsAppUser
{
    private NovedadesCreator $creator;

    public function __construct(NovedadesRepository $repository)
    {
        $this->creator = new NovedadesCreator($repository);
    }

    public function execute(array $data): Int
    {
        return $this->creator->execute(NovedadesEntity::fromArray($data));
    }
}
