<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('logo')->nullable();
            $table->string('url')->nullable();
            $table->string('category')->nullable();
            $table->string('title')->nullable();
            $table->json('stats')->nullable();
            $table->text('body')->nullable();
            $table->text('quote')->nullable();
            $table->string('author')->nullable();
            $table->string('role')->nullable();
            $table->text('approach')->nullable();
            $table->text('impact')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('testimonials');
    }
};
