<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * One row per year holding the last correlative number handed out, so new
     * complaints are numbered under a row lock instead of COUNT(*) + 1 (which
     * collided on concurrent submissions and after deleting an entry).
     */
    public function up(): void
    {
        Schema::create('complaint_book_sequences', function (Blueprint $table) {
            $table->unsignedSmallInteger('year')->primary();
            $table->unsignedInteger('last_number')->default(0);
            $table->timestamps();
        });

        // Continue from the highest correlative already issued each year ("0001-2026").
        $lastByYear = [];

        foreach (DB::table('complaint_book_entries')->pluck('correlative') as $correlative) {
            if (! preg_match('/^(\d+)-(\d{4})$/', $correlative, $matches)) {
                continue;
            }

            $year = (int) $matches[2];

            $lastByYear[$year] = max($lastByYear[$year] ?? 0, (int) $matches[1]);
        }

        foreach ($lastByYear as $year => $lastNumber) {
            DB::table('complaint_book_sequences')->insert([
                'year'        => $year,
                'last_number' => $lastNumber,
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('complaint_book_sequences');
    }
};
