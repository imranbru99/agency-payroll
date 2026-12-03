<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0660_diary', function (Blueprint $table) {
            $table->id();
            $table->string('owner_name');
            $table->string('location_name');
            $table->string('witness_name');
            $table->string('attachment_ref');
            $table->boolean('public_flag')->default(false);
            $table->date('happened_on')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0660_diary');
    }
};
