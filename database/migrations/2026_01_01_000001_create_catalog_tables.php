<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('categories', function (Blueprint $table) { $table->id(); $table->string('name')->unique(); $table->string('description')->nullable(); $table->boolean('active')->default(true); $table->timestamps(); });
        Schema::create('donors', function (Blueprint $table) { $table->id(); $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete(); $table->enum('type',['persona','negocio','restaurante','empresa'])->default('persona'); $table->string('business_name')->nullable(); $table->string('address'); $table->string('district'); $table->text('description')->nullable(); $table->timestamps(); });
        Schema::create('organizations', function (Blueprint $table) { $table->id(); $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete(); $table->string('name'); $table->string('ruc', 11)->nullable()->unique(); $table->string('address'); $table->string('district'); $table->string('phone',20)->nullable(); $table->unsignedInteger('beneficiaries')->default(0); $table->text('description')->nullable(); $table->boolean('verified')->default(false); $table->timestamps(); });
    }
    public function down(): void { Schema::dropIfExists('organizations'); Schema::dropIfExists('donors'); Schema::dropIfExists('categories'); }
};
