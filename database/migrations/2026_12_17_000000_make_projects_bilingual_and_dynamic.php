<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/*
 * Projects become bilingual and drive the public product pages.
 * Translatable columns hold JSON: {"en": "...", "ar": "..."}.
 * Existing rows are converted in place: their text becomes the English value.
 */
return new class extends Migration
{
    private const TRANSLATABLE = ['badge', 'category', 'tagline', 'tags', 'url_label', 'cta_label',
        'why_eyebrow', 'why_title', 'why_body', 'meta_title', 'meta_description'];

    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->string('slug')->nullable()->after('id');
            foreach (self::TRANSLATABLE as $column) {
                $table->json($column)->nullable();
            }
            $table->json('sections')->nullable();
            $table->string('url_ar')->nullable()->after('url');
            $table->boolean('is_featured')->default(false)->after('is_active');
        });

        // Turn existing plain text into {"en": ...} before changing the column types.
        foreach (DB::table('projects')->get() as $row) {
            $specs = [];
            foreach ((array) json_decode($row->specifications ?? '[]', true) as $key => $value) {
                $specs[] = is_array($value) ? $value : ['key' => ['en' => (string) $key, 'ar' => null], 'value' => ['en' => (string) $value, 'ar' => null]];
            }

            DB::table('projects')->where('id', $row->id)->update([
                'slug' => $this->uniqueSlug($row->name, $row->id),
                'name' => json_encode(['en' => $row->name, 'ar' => null], JSON_UNESCAPED_UNICODE),
                'description' => json_encode(['en' => $row->description, 'ar' => null], JSON_UNESCAPED_UNICODE),
                'specifications' => json_encode($specs, JSON_UNESCAPED_UNICODE),
            ]);
        }

        Schema::table('projects', function (Blueprint $table) {
            $table->json('name')->change();
            $table->json('description')->nullable()->change();
            $table->unique('slug');
        });
    }

    public function down(): void
    {
        foreach (DB::table('projects')->get() as $row) {
            $specs = [];
            foreach ((array) json_decode($row->specifications ?? '[]', true) as $item) {
                if (filled($item['key']['en'] ?? null)) {
                    $specs[$item['key']['en']] = $item['value']['en'] ?? '';
                }
            }
            DB::table('projects')->where('id', $row->id)->update([
                'name' => json_decode($row->name, true)['en'] ?? '',
                'description' => json_decode($row->description ?? 'null', true)['en'] ?? null,
                'specifications' => json_encode($specs, JSON_UNESCAPED_UNICODE),
            ]);
        }

        Schema::table('projects', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->string('name')->change();
            $table->text('description')->nullable()->change();
            $table->dropColumn(['slug', 'sections', 'url_ar', 'is_featured', ...self::TRANSLATABLE]);
        });
    }

    private function uniqueSlug(string $name, int $id): string
    {
        $slug = Str::slug(Str::before(Str::before($name, ' – '), ' — ')) ?: 'project';

        return DB::table('projects')->where('slug', $slug)->where('id', '!=', $id)->exists() ? "$slug-$id" : $slug;
    }
};
