<?php

namespace HC\Histories\novedades\Infrastructure;

use App\NewPropect;
use HC\Histories\novedades\Domain\NovedadesEntity;
use HC\Histories\novedades\Domain\NovedadesRepository;

class EloquentNovedadesRepository implements NovedadesRepository

{
    private NewPropect $model;

    public function __construct()
    {
        $this->model = new NewPropect();
    }

    public function create(NovedadesEntity $entity): Int
    {
        $data = $this->model->create($entity->toArray());

        return $data->id;
    }

    
}
