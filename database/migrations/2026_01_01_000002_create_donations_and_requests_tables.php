<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('donations', function (Blueprint $table) {
            $table->id(); $table->foreignId('donor_id')->constrained('users')->cascadeOnDelete(); $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->string('title'); $table->text('description')->nullable(); $table->decimal('quantity', 10, 2); $table->string('unit',20);
            $table->date('expiration_date')->nullable(); $table->string('pickup_address'); $table->string('district'); $table->dateTime('available_from'); $table->dateTime('available_until')->nullable();
            $table->enum('status',['available','reserved','delivered','cancelled','expired'])->default('available'); $table->timestamps();
        });
        Schema::create('food_requests', function (Blueprint $table) {
            $table->id(); $table->foreignId('donation_id')->constrained()->cascadeOnDelete(); $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
            $table->text('message')->nullable(); $table->decimal('requested_quantity',10,2)->nullable(); $table->enum('status',['pending','approved','rejected','completed','cancelled'])->default('pending'); $table->text('response_note')->nullable(); $table->timestamps();
            $table->unique(['donation_id','organization_id']);
        });
        Schema::create('cache', function (Blueprint $table) { $table->string('key')->primary(); $table->mediumText('value'); $table->integer('expiration'); });
        Schema::create('jobs', function (Blueprint $table) { $table->id(); $table->string('queue')->index(); $table->longText('payload'); $table->unsignedTinyInteger('attempts'); $table->unsignedInteger('reserved_at')->nullable(); $table->unsignedInteger('available_at'); $table->unsignedInteger('created_at'); });
    }
    public function down(): void { Schema::dropIfExists('jobs'); Schema::dropIfExists('cache'); Schema::dropIfExists('food_requests'); Schema::dropIfExists('donations'); }
};
