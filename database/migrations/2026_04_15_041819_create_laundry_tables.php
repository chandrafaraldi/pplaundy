<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('level', function ($table) {
            $table->id('id_level');
            $table->string('level_name', 50);
            $table->timestamps();
        });

        Schema::create('users', function ($table) {
            $table->id();
            $table->string('name');
            $table->string('username')->unique();
            $table->string('password');
            $table->foreignId('id_level')->constrained('level', 'id_level');
            $table->timestamps();
        });

        Schema::create('customer', function ($table) {
            $table->id('id_customer');
            $table->string('customer_name', 50);
            $table->string('phone', 15);
            $table->text('address');
            $table->timestamps();
        });

        Schema::create('type_of_service', function ($table) {
            $table->id('id_service');
            $table->string('service_name', 50);
            $table->integer('price');
            $table->timestamps();
        });

        Schema::create('trans_order', function ($table) {
            $table->id('id_order');
            $table->foreignId('id_customer')->constrained('customer', 'id_customer');
            $table->string('order_code', 50)->unique();
            $table->date('order_date');
            $table->integer('order_status')->default(0);
            $table->decimal('total', 12, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trans_order');
        Schema::dropIfExists('type_of_service');
        Schema::dropIfExists('customer');
        Schema::dropIfExists('users');
        Schema::dropIfExists('level');
    }
};