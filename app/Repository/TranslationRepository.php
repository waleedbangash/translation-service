<?php

namespace App\Repository;

use App\Models\Tag;
use App\Models\Translation;

use App\Repository\TranslationInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class TranslationRepository implements TranslationInterface
{
    public function all(array $filters = [], int $perPage = 5)
    {

        $page = request()->get('page', 1);
        $cacheKey = 'translations_' . md5(json_encode($filters) . '_' . $page);


        return Cache::remember($cacheKey, 300, function () use ($filters, $perPage) {

            return $query = Translation::select('id', 'translation_key', 'locale', 'content')->with('tags')
                ->when($filters['translation_key'] ?? null, function ($query, $key) {
                    $query->where('translation_key', 'like', "%$key%");
                })
                ->when($filters['locale'] ?? null, function ($query, $locale) {
                    $query->where('locale', $locale);
                })
                ->when($filters['tags'] ?? null, function ($query, $tags) {
                    $query->whereHas('tags', function ($q) use ($tags) {
                        $q->whereIn('name', $tags);
                    });
                })
                ->paginate($perPage);
        });
    }

    public function find($id): ?Translation
    {
        $translation = Translation::select('id', 'translation_key', 'locale', 'content')->with('tags')->find($id);

        return $translation;
    }

    public function create(array $data): Translation
    {

        $translation = Translation::create([
            'translation_key' => $data['key'],
            'locale' => $data['locale'],
            'content' => $data['content'],
        ]);

        if (!empty($data['tags'])) {

            $tagIds = Tag::whereIn('name', $data['tags'])->pluck('id');

            $translation->tags()->sync($tagIds);
        }

        return $translation;
    }

    public function update($id, array $data): ?Translation
    {
        $translation = Translation::find($id);
        $translation->update([
            'translation_key' => $data['key'],
            'locale' => $data['locale'],
            'content' => $data['content'],
        ]);

        if (isset($data['tags'])) {
            $tagIds = Tag::whereIn('name', $data['tags'])->pluck('id');
            $translation->tags()->sync($tagIds);
        }

        return $translation;
    }

    public function export(string $locale): Collection
    {
        $translations = Cache::remember(
            "translations_$locale",
            60,
            function () use ($locale) {

                return Translation::where('locale', $locale)
                    ->pluck('content', 'translation_key');
            }
        );

        return $translations;
    }
}
