<?php

namespace HC\Histories\AppMembers\Application;

use HC\Histories\AppMembers\Domain\AppMembersEntityCollection;
use HC\Histories\AppMembers\Domain\AppMembersRepository;

class FindAllAppMembers
{
    private AppMembersRepository $repository;

    public function __construct(AppMembersRepository $repository)
    {
        $this->repository = $repository;
    }

    public function execute(): ?AppMembersEntityCollection
    {
        return $this->repository->findAll();
    }
}
