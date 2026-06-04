<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('opportunities', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('source_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->longText('description')->nullable();
            $table->string('category')->nullable()->index();
            $table->string('source')->nullable()->index();
            $table->string('source_url', 2048)->unique();
            $table->string('city')->nullable()->index();
            $table->string('country')->nullable()->index();
            $table->boolean('online_event')->default(false)->index();
            $table->dateTime('start_date')->nullable()->index();
            $table->dateTime('end_date')->nullable();
            $table->string('organizer')->nullable();
            $table->string('image_url', 2048)->nullable();
            $table->dateTime('application_deadline')->nullable()->index();
            $table->json('tags')->nullable();
            $table->string('status')->default('published')->index();
            $table->string('dedupe_hash', 64)->unique();
            $table->timestamps();

            $table->fullText(['title', 'description']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('opportunities');
    }
};
