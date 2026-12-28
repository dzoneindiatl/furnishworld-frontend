<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user_review', function (Blueprint $table) {
            $table->bigInteger('user_id')->nullable()->change();
            $table->string('title')->nullable()->change();
        });
    }

    public function down(): void
    {
        $hasGuestReviews = DB::table('user_review')
            ->whereNull('user_id')
            ->orWhereNull('title')
            ->exists();

        if ($hasGuestReviews) {
            throw new RuntimeException(
                'Cannot make review user_id and title required while guest reviews have null values.'
            );
        }

        Schema::table('user_review', function (Blueprint $table) {
            $table->bigInteger('user_id')->nullable(false)->change();
            $table->string('title')->nullable(false)->change();
        });
    }
};
