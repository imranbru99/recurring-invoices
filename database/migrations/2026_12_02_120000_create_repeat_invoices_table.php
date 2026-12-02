<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('repeat_invoices', function (Blueprint $table) {
            $table->id();
            $table->string('client');
            $table->string('cadence');
            $table->decimal('amount', 12, 2)->default(0);
            $table->date('next_on')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('repeat_invoices');
    }
};
