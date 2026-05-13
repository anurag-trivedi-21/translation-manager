<?php

namespace App\Repositories\Contracts;

interface TagRepositoryInterface extends RepositoryInterface
{
    public function findByName(string $name);
    
    public function findOrCreateByName(string $name, ?string $description = null);
}
