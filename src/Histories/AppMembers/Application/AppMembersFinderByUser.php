<?php

namespace HC\Histories\AppMembers\Application;

use HC\Histories\AppMembers\Domain\AppMembersEntity;
use HC\Histories\AppMembers\Domain\AppMembersRepository;

class AppMembersFinderByUser
{
    private AppMembersRepository $repository;

    public function __construct(AppMembersRepository $repository)
    {
        $this->repository = $repository;
    }

    public function execute(Int $userId): ?AppMembersEntity
    {
        return $this->repository->findByUser($userId);
    }
}
