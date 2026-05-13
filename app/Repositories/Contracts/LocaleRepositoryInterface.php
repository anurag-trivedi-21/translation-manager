<?php

namespace App\Repositories\Contracts;

interface LocaleRepositoryInterface extends RepositoryInterface
{
    public function findByCode(string $code);
    
    public function getActive();
}
