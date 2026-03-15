<?php

namespace App\Services;

use App\Repository\TranslationInterface;
use Exception;

class TranslationService
{
    protected $translationRepository;

    public function __construct(TranslationInterface $translationRepository)
    {
        $this->translationRepository = $translationRepository;
    }

    public function getAll(array $filters = [], int $perPage = 20)
    {
        return $this->translationRepository->all($filters, $perPage);
    }

    public function find($id)
    {
        return $this->translationRepository->find($id);
    }

    public function create(array $data)
    {

        return $this->translationRepository->create($data);
    }

    public function update($id, array $data)
    {
        $translation = $this->translationRepository->find($id);
        if (!$translation) {
            throw new Exception('Translation not found');
        }
        return $this->translationRepository->update($id, $data);
    }

    public function export(string $locale)
    {
        return $this->translationRepository->export($locale);
    }
}
