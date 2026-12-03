<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0551_record', function (Blueprint $table) {
            $table->id();
            $table->string('folio_no');
            $table->string('room_code');
            $table->boolean('checked_in')->default(false);
            $table->string('owner_name');
            $table->unsignedInteger('quantity_count')->default(0);
            $table->date('renewal_on')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0551_record');
    }
};
