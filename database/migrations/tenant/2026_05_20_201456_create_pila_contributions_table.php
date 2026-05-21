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
        Schema::create('pila_contributions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->onDelete('cascade');
            $table->decimal('health', 15, 2)->nullable();
            $table->decimal('pension', 15, 2)->nullable();
            $table->decimal('arl', 15, 2)->nullable();
            $table->decimal('eps', 15, 2)->nullable();
            $table->decimal('compensation_fund', 15, 2)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pila_contributions');
    }
};
