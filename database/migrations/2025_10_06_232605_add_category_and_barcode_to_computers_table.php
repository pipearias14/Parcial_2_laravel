<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('computers', function (Blueprint $table) {
            // Usamos el estándar 'category_id'
            $table->foreignId('category_id')
                  ->nullable()
                  ->constrained('categories') // Laravel infiere que la tabla es 'categories' y la columna 'id'
                  ->onDelete('set null');

            $table->string('barcode')->nullable()->unique();
        });
    }

    public function down(): void
    {
        Schema::table('computers', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->dropColumn('category_id');
            $table->dropColumn('barcode');
        });
    }
};