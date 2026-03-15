<?php

namespace App\Repository;

use App\Models\Translation;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;


interface TranslationInterface
{
    public function all(array $filters = [], int $perPage = 20);
    public function find($id): ?Translation;
    public function create(array $data): Translation;
    public function update($id, array $data): ?Translation;
    public function export(string $locale): Collection;
}
