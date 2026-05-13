<?php

namespace App\Repositories;

use App\Models\Locale;
use App\Repositories\Contracts\LocaleRepositoryInterface;

class LocaleRepository extends BaseRepository implements LocaleRepositoryInterface
{
    public function __construct(Locale $model)
    {
        parent::__construct($model);
    }

    public function findByCode(string $code)
    {
        return $this->model->where('code', $code)->first();
    }

    public function getActive()
    {
        return $this->model->active()->get();
    }
}
