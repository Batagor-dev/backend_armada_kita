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
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();

            // UUID publik untuk API dan frontend
            // Contoh: 550e8400-e29b-41d4-a716-446655440000
            $table->uuid('uuid')->unique();

            // Kategori kendaraan
            // Contoh: Mobil, Motor, Bus, Pickup
            $table->foreignId('category_id')
                ->constrained('vehicle_categories')
                ->cascadeOnDelete();

            // Merek kendaraan
            // Contoh: Toyota, Honda, Yamaha
            $table->foreignId('brand_id')
                ->constrained('brands')
                ->cascadeOnDelete();

            // URL SEO Friendly
            // Contoh: toyota-avanza-g-2024
            $table->string('slug')->unique();

            // Nama kendaraan yang tampil ke user
            // Contoh: Toyota Avanza G CVT
            $table->string('name');

            // Seri kendaraan
            // Contoh: Avanza, Brio, NMAX
            $table->string('model')->nullable();

            // Tahun produksi kendaraan
            // Contoh: 2024
            $table->year('year')->nullable();

            // Nomor polisi kendaraan
            // Contoh: Z 1234 AB
            $table->string('license_plate')->unique();

            // Warna kendaraan
            // Contoh: Putih, Hitam, Silver
            $table->string('color')->nullable();

            // Kapasitas penumpang
            // Contoh: 5, 7, 12
            $table->integer('seat_capacity')->nullable();

            // Jenis transmisi
            // Contoh: Manual, Automatic
            $table->string('transmission')->nullable();

            // Jenis bahan bakar
            // Contoh: Bensin, Solar, Hybrid, Listrik
            $table->string('fuel_type')->nullable();

            // Kilometer kendaraan
            // Contoh: 25000
            $table->integer('mileage')->nullable();

            // Harga sewa per hari
            // Contoh: 350000
            $table->unsignedBigInteger('daily_price');

            // Deskripsi kendaraan
            // Contoh:
            // "Toyota Avanza 2024 kondisi prima,
            // AC dingin, cocok untuk perjalanan keluarga."
            $table->text('description')->nullable();

            // Kendaraan unggulan
            // true = tampil di homepage
            // false = normal
            $table->boolean('featured')->default(false);

            $table->timestamps();

            // Soft delete agar data tidak hilang permanen
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
