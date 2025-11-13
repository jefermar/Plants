<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('operations', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('storage_id');
            $table->foreign('storage_id')->references('id')->on('storages')->onDelete('cascade');

            $table->unsignedBigInteger('mist_id');
            $table->foreign('mist_id')->references('id')->on('mists')->onDelete('cascade');

            $table->unsignedBigInteger('press_id');
            $table->foreign('press_id')->references('id')->on('presses')->onDelete('cascade');

            $table->unsignedBigInteger('grow_id');
            $table->foreign('grow_id')->references('id')->on('grows')->onDelete('cascade');

            $table->unsignedBigInteger('finish_id');
            $table->foreign('finish_id')->references('id')->on('finishes')->onDelete('cascade');

            $table->unsignedBigInteger('plant_tracking_id');
            $table->foreign('plant_tracking_id')->references('id')->on('plant_trackings')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('operations');
    }
};
