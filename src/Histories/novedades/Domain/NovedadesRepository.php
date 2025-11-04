<?php

namespace HC\Histories\novedades\Domain;

interface NovedadesRepository
{
    public function create(NovedadesEntity $entity): Int;
//    public function find(Int $id): ?AppointmentEntity;
}
