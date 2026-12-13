<?php

namespace App\Models;

use App\Core\Model;

final class YogaType extends Model
{
    protected static string $table = 'yoga_types';

    public static function activeOrdered(): array
    {
        try {
            return self::where(['is_active' => 1], 'sort_order ASC, id ASC');
        } catch (\Throwable $e) {
            return [];
        }
    }

    public static function allOrdered(): array
    {
        try {
            return self::all('is_active DESC, sort_order ASC, id ASC');
        } catch (\Throwable $e) {
            return [];
        }
    }

    public static function resolveFromRequest(?string $idOrProgram, ?string $programName = null): ?array
    {
        if ($idOrProgram !== null && $idOrProgram !== '' && ctype_digit($idOrProgram)) {
            $found = self::find((int) $idOrProgram);
            if ($found && (int) $found['is_active'] === 1) {
                return $found;
            }
        }

        $lookup = trim((string) ($programName ?: ($idOrProgram ?? '')));
        if ($lookup === '') {
            return null;
        }

        $stmt = static::db()->prepare(
            'SELECT * FROM yoga_types WHERE is_active = 1 AND (LOWER(name) = LOWER(:name) OR LOWER(slug) = LOWER(:slug)) LIMIT 1'
        );
        $stmt->execute([
            'name' => $lookup,
            'slug' => self::slugify($lookup),
        ]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public static function slugify(string $name): string
    {
        $slug = strtolower(trim($name));
        $slug = preg_replace('/[^a-z0-9]+/', '-', $slug) ?? '';
        $slug = trim($slug, '-');

        return $slug !== '' ? $slug : 'yoga-type';
    }

    public static function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = self::slugify($name);
        $slug = $base;
        $counter = 2;

        while (true) {
            $stmt = static::db()->prepare('SELECT id FROM yoga_types WHERE slug = :slug LIMIT 1');
            $stmt->execute(['slug' => $slug]);
            $existing = $stmt->fetch();

            if (!$existing || ($ignoreId !== null && (int) $existing['id'] === $ignoreId)) {
                return $slug;
            }

            $slug = $base . '-' . $counter;
            $counter++;
        }
    }
}
