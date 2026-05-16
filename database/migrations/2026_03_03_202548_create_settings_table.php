<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_selected');
            $table->boolean('is_auto_approval');
            $table->string('approval_condition')->unique();
            $table->unsignedInteger('approval_threshold_days')->nullable();
        });

        // is_selectedが2つ以上trueにならないようにするための追加設定
        DB::statement('
            CREATE UNIQUE INDEX only_one_true
            ON settings ((CASE WHEN is_selected = 1 THEN 1 END))
        ');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
