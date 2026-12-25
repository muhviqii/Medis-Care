<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\QueryException;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('sessions')) {
            $this->createSessionsTable();

            return;
        }

        try {
            DB::table('sessions')->limit(1)->get();
        } catch (QueryException $exception) {
            if (($exception->getCode() !== '42S02') || ((int) ($exception->errorInfo[1] ?? 0) !== 1932)) {
                throw $exception;
            }

            Schema::dropIfExists('sessions');
            $this->createSessionsTable();
        }
    }

    public function down(): void
    {
        // Session data is runtime state and should not be removed by rolling back migrations.
    }

    private function createSessionsTable(): void
    {
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }
};
