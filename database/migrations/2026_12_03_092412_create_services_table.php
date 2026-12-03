<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150)->unique();
            $table->decimal('default_price', 8, 2)->default(25.00);
            $table->integer('duration_minutes')->default(60);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Precargar los servicios actuales de VitaSpa para no empezar en blanco
        $initialServices = [
            'Masaje Terapeutico', 'Masaje relajante', 'Masaje combinado',
            'Masaje dreno linfatico', 'Masaje de descarga o deportivo', 'Masaje craneofacial',
            'Masaje de reflexologia podal', 'Masaje piernas cansadas', 'Masaje terapeutico cuppin',
            'Masaje relajante con piedras calientes', 'Masaje terapeutico con termoterapia',
            'Masaje reductivo', 'Maderoterapia con drenolinfático', 'Facial Hidratante',
            'Limpieza facial', 'Exfoliacion corporal', 'Depilalcion laser',
            'Paquete 1 individual', 'Paquete 2 individual', 'Paquete 1 pareja',
            'Paquete 2 pareja', 'Paquete de masaje', 'Paquete de depilación',
            'Reflexologia de manos'
        ];

        foreach ($initialServices as $serviceName) {
            DB::table('services')->insert([
                'name' => $serviceName,
                'default_price' => 25.00,
                'duration_minutes' => 60,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
