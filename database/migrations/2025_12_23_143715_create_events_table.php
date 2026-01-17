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
        Schema::create('mab_events', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->dateTime('start_date');
            $table->dateTime('end_date');
            $table->string('place');
            $table->decimal('price');
            $table->unsignedBigInteger('category_id');
            $table->foreign('category_id')
                   ->references('id')
                   ->on('mab_categories')
                   ->onDelete('cascade');
            $table->integer('capacity');
            $table->string('image');
            $table->unsignedBigInteger('created_by');
            $table->foreign('created_by')
                   ->references('id')
                   ->on('mab_users')
                   ->onDelete('cascade');
            $table->boolean('is_free');
            $table->timestamps();
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mab_events');
    }
};
