<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('payment_methods', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('cardholder_name');
            $table->longText('card_number'); // encrypted
            $table->string('expiry_date'); // เปลี่ยนจาก expiry เป็น expiry_date
            $table->longText('cvv'); // encrypted
            $table->timestamps();
            
        });
    }

    public function down(): void {
        Schema::dropIfExists('payment_methods');
    }
};