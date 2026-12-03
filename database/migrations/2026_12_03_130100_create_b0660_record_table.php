<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0660_record', function (Blueprint $table) {
            $table->id();
            $table->string('pay_period');
            $table->string('worker_name');
            $table->decimal('deduction_amt', 12, 2)->default(0);
            $table->boolean('billable')->default(false);
            $table->dateTime('window_start')->nullable();
            $table->unsignedInteger('sequence_no')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0660_record');
    }
};
