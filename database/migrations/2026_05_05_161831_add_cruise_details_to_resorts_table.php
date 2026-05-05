<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    Schema::table('resorts', function (Blueprint $table) {
        $table->string('ship_name')->nullable();    // Назва лайнера
        $table->string('ship_class')->nullable();   // Клас судна
        $table->text('itinerary')->nullable();      // Маршрут (зберігатимемо як текст)
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('resorts', function (Blueprint $table) {
            //
        });
    }
};
