<?php

namespace HC\Histories\AppMembers\Application;

use HC\Histories\AppMembers\Domain\AppMembersEntity;
use HC\Histories\AppMembers\Domain\AppMembersRepository;

class CreateNewAppMembers
{
    private AppMembersCreator $MembersCreator;

    public function __construct(AppMembersRepository $repository)
    {
        $this->MembersCreator = new AppMembersCreator($repository);
    }

    public function execute(array $dataArray): Int
    {
        $this->validateUserEmailNotExist($dataArray['email']);

        $entity = AppMembersEntity::fromArray($dataArray);

        return $this->MembersCreator->execute($entity);
    }

    private function validateUserEmailNotExist(String $email): void
    {
    }
}
