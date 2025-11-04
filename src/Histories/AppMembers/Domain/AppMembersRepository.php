<?php

namespace HC\Histories\AppMembers\Domain;

interface AppMembersRepository
{
    public function findAll(): ?AppMembersEntityCollection;
    public function find(Int $id): ?AppMembersEntity;
    public function findByUser(Int $userId): ?AppMembersEntity;
    public function create(AppMembersEntity $entity): Int;
}
