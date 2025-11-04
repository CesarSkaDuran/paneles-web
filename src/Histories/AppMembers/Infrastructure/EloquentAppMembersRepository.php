<?php

namespace HC\Histories\AppMembers\Infrastructure;

use App\Afiliacion;
use App\Solicitud;
use HC\Histories\AppMembers\Domain\AppMembersEntity;
use HC\Histories\AppMembers\Domain\AppMembersRepository;
use HC\Histories\AppMembers\Domain\AppMembersEntityCollection;
class EloquentAppMembersRepository implements AppMembersRepository
{
    private Solicitud $model;
    private int $AVAILABLE_STATUS = 1;
    public function __construct()
    { 
        $this->model = new Solicitud();
    }
    public function findAll(): ?AppMembersEntityCollection
    {
        $data = $this->model->where('status', $this->AVAILABLE_STATUS)->get();

        return AppMembersEntityCollection::fromArray($data ? $data->toArray() : []);
    }
    
    public function find(Int $id): ?AppMembersEntity
    {
        $response = $this->model->where('id', $id)->first();

        return $response ? AppMembersEntity::fromArray($response->toArray()) : null;
    }
    

    public function findByUser(Int $userId): ?AppMembersEntity
    {
        $response = $this->model->where('user_id', $userId)->first();

        return $response ? AppMembersEntity::fromArray($response->toArray()) : null;
    }

    public function create(AppMembersEntity $entity): Int
    {
        $created = $this->model->create($entity->toArray());

        return $created->id;
    }
}
