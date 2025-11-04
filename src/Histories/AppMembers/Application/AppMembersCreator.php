<?php

namespace HC\Histories\AppMembers\Application;

use HC\Histories\AppMembers\Domain\AppMembersEntity;
use HC\Histories\AppMembers\Domain\AppMembersRepository;

class AppMembersCreator
{
    private AppMembersRepository $repository;

    public function __construct(AppMembersRepository $repository)
    {
        $this->repository = $repository;
    }

    public function execute(AppMembersEntity $entity): Int
    {
        return $this->repository->create($entity);
    }
}
