<?php

namespace App\Repositories;

use App\Models\Tag;
use App\Repositories\Contracts\TagRepositoryInterface;

class TagRepository extends BaseRepository implements TagRepositoryInterface
{
    public function __construct(Tag $model)
    {
        parent::__construct($model);
    }

    public function findByName(string $name)
    {
        return $this->model->where('name', $name)->first();
    }

    public function findOrCreateByName(string $name, ?string $description = null)
    {
        $tag = $this->findByName($name);

        if (!$tag) {
            $tag = $this->create([
                'name' => $name,
                'description' => $description,
            ]);
        }

        return $tag;
    }
}
