<?php

namespace App\Models\Concerns;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;

/**
 * Normalizes Filament FileUpload values (which may arrive as temp-upload arrays)
 * down to a clean relative path string on the `public_assets` disk.
 *
 * Models using this trait should override imageFields()/imageCollectionFields()
 * to declare which columns (and, for JSON array columns, which nested keys)
 * hold image paths.
 */
trait NormalizesImages
{
    protected static function bootNormalizesImages(): void
    {
        static::saving(function (self $model): void {
            $model->normalizeImageFields();
        });
    }

    /**
     * Plain string columns that hold a single image path.
     *
     * @return list<string>
     */
    protected function imageFields(): array
    {
        return [];
    }

    /**
     * JSON array columns whose items contain image paths, keyed by column
     * name with the list of item keys to normalize, e.g. ['sliders' => ['background_image']].
     *
     * @return array<string, list<string>>
     */
    protected function imageCollectionFields(): array
    {
        return [];
    }

    public function normalizeImageFields(): void
    {
        foreach ($this->imageFields() as $field) {
            $this->{$field} = $this->normalizeImageValue($this->{$field});
        }

        foreach ($this->imageCollectionFields() as $field => $imageKeys) {
            $this->{$field} = $this->normalizeCollectionImages($this->{$field}, $imageKeys);
        }
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public static function normalizeFormImageData(array $data): array
    {
        $instance = new static;

        foreach ($instance->imageFields() as $field) {
            if (array_key_exists($field, $data)) {
                $data[$field] = $instance->normalizeImageValue($data[$field], requireExists: true);
            }
        }

        foreach ($instance->imageCollectionFields() as $field => $imageKeys) {
            if (array_key_exists($field, $data)) {
                $data[$field] = $instance->normalizeCollectionImages($data[$field], $imageKeys, requireExists: true);
            }
        }

        return $data;
    }

    /**
     * @param  array<int, array<string, mixed>>|null  $items
     * @param  list<string>  $imageKeys
     * @return array<int, array<string, mixed>>|null
     */
    public function normalizeCollectionImages(?array $items, array $imageKeys, bool $requireExists = false): ?array
    {
        if (blank($items)) {
            return $items;
        }

        return collect($items)
            ->map(function (array $item) use ($imageKeys, $requireExists): array {
                foreach ($imageKeys as $key) {
                    if (array_key_exists($key, $item)) {
                        $item[$key] = $this->normalizeImageValue($item[$key], $requireExists);
                    }
                }

                return $item;
            })
            ->values()
            ->all();
    }

    public function normalizeImageValue(mixed $value, bool $requireExists = false): ?string
    {
        if (blank($value)) {
            return null;
        }

        if (is_array($value)) {
            $value = Arr::first(array_filter(Arr::wrap($value), fn (mixed $item): bool => filled($item)));
        }

        if (! is_string($value)) {
            return null;
        }

        $path = ltrim($value, '/');

        if ($requireExists && ! Storage::disk('public_assets')->exists($path)) {
            return null;
        }

        return $path;
    }
}
