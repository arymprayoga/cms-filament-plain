<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const TABLES = [
        'articles',
        'categories',
        'products',
        'milestones',
        'hero_slides',
        'promotion_banners',
        'home_sections',
        'contacts',
        'kol_applications',
        'kols',
        'email_settings',
        'how_to_guides',
        'tutorials',
        'social_media',
    ];

    private const SLUG_TABLES = [
        'articles',
        'categories',
        'products',
        'milestones',
        'hero_slides',
        'kols',
        'how_to_guides',
        'tutorials',
    ];

    public function up(): void
    {
        foreach (self::TABLES as $table) {
            if (! Schema::hasColumn($table, 'domain_slug')) {
                Schema::table($table, function (Blueprint $blueprint) {
                    $blueprint->string('domain_slug')->default('global')->after('id');
                });
            }

            DB::table($table)->whereNull('domain_slug')->orWhere('domain_slug', '')->update(['domain_slug' => 'global']);
        }

        DB::table('domains')->updateOrInsert(
            ['slug' => 'global'],
            ['name' => 'Global', 'created_at' => now(), 'updated_at' => now()]
        );
        DB::table('domains')->updateOrInsert(
            ['slug' => 'regional'],
            ['name' => 'Regional', 'created_at' => now(), 'updated_at' => now()]
        );

        foreach (self::TABLES as $table) {
            if ($this->hasForeignKey($table, "{$table}_domain_slug_foreign")) {
                continue;
            }

            Schema::table($table, function (Blueprint $blueprint) {
                $blueprint->foreign('domain_slug')->references('slug')->on('domains')->cascadeOnDelete();
                $blueprint->index('domain_slug');
            });
        }

        foreach (self::SLUG_TABLES as $table) {
            if ($this->hasUniqueIndex($table, "{$table}_slug_domain_slug_unique")) {
                continue;
            }

            Schema::table($table, function (Blueprint $blueprint) use ($table) {
                if ($this->hasUniqueIndex($table, "{$table}_slug_unique")) {
                    $blueprint->dropUnique("{$table}_slug_unique");
                }
                $blueprint->unique(['slug', 'domain_slug'], "{$table}_slug_domain_slug_unique");
            });
        }
    }

    public function down(): void
    {
        foreach (self::SLUG_TABLES as $table) {
            Schema::table($table, function (Blueprint $blueprint) use ($table) {
                $blueprint->dropUnique("{$table}_slug_domain_slug_unique");
                $blueprint->unique('slug', "{$table}_slug_unique");
            });
        }

        foreach (self::TABLES as $table) {
            Schema::table($table, function (Blueprint $blueprint) use ($table) {
                $foreignName = "{$table}_domain_slug_foreign";
                $indexName = "{$table}_domain_slug_index";

                $blueprint->dropForeign($foreignName);
                $blueprint->dropIndex($indexName);
                $blueprint->dropColumn('domain_slug');
            });
        }
    }

    private function hasForeignKey(string $table, string $foreignKeyName): bool
    {
        $conn = Schema::getConnection();

        if ($conn->getDriverName() === 'sqlite') {
            $result = $conn->select("PRAGMA foreign_key_list({$table})");

            foreach ($result as $row) {
                if ($row->from === 'domain_slug') {
                    return true;
                }
            }

            return false;
        }

        $dbName = $conn->getDatabaseName();

        $result = $conn->selectOne(
            "SELECT COUNT(*) as count FROM information_schema.TABLE_CONSTRAINTS
             WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND CONSTRAINT_NAME = ? AND CONSTRAINT_TYPE = 'FOREIGN KEY'",
            [$dbName, $table, $foreignKeyName]
        );

        return $result && $result->count > 0;
    }

    private function hasUniqueIndex(string $table, string $indexName): bool
    {
        $conn = Schema::getConnection();

        if ($conn->getDriverName() === 'sqlite') {
            $indexes = $conn->select("PRAGMA index_list({$table})");

            foreach ($indexes as $index) {
                if ($index->name === $indexName) {
                    return true;
                }
            }

            return false;
        }

        $dbName = $conn->getDatabaseName();

        $result = $conn->selectOne(
            "SELECT COUNT(*) as count FROM information_schema.TABLE_CONSTRAINTS
             WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND CONSTRAINT_NAME = ? AND CONSTRAINT_TYPE = 'UNIQUE'",
            [$dbName, $table, $indexName]
        );

        return $result && $result->count > 0;
    }
};
