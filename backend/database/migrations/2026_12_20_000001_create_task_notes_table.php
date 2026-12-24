<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // SQLite does not enforce the length in VARCHAR(160).
        DB::statement(<<<'SQL'
            CREATE TABLE task_notes (
                task_id BIGINT NOT NULL PRIMARY KEY REFERENCES tasks(id) ON DELETE CASCADE,
                body VARCHAR(160) NOT NULL CHECK (length(body) <= 160 AND length(trim(body)) > 0)
            )
            SQL);
    }

    public function down(): void
    {
        Schema::dropIfExists('task_notes');
    }
};
