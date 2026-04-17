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
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->text('bio')->nullable();
            $table->string('avatar_url')->nullable();
            $table->string('company_name')->nullable();  // Untuk Client
            $table->string('headline')->nullable();      // Untuk Freelancer
            $table->string('location')->nullable();
            $table->decimal('hourly_rate', 10, 2)->nullable();
            $table->string('portfolio_url')->nullable();
            $table->float('rating_avg')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
