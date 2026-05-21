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
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->uuid('tenant_id'); // campo UUID
            // $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->string('provider');
            $table->foreignId('plan_id')->nullable()->constrained('planes');
            // $table->string('plan_id')->nullable();
            $table->decimal('amount', 8, 2)->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->date('expires_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
    }
};
