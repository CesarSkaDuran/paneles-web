<?php

namespace HC\Histories\AppMembers\Domain;

class AppMembersEntityCollection
{
    private array $collection;

    public function __construct(array $collection)
    {
        $this->collection = $collection;
    }

    public static function fromArray(array $data): self
    {
        $newCollection = array_map(function($appMembersData) {
            return AppMembersEntity::fromArray($appMembersData);
        }, $data);

        return new self(
            $newCollection
        );
    }

    public function toArray(): array
    {
        return array_map(function($appMembersEntity) {
            return $appMembersEntity->toArray();
        }, $this->collection);
    }
}
