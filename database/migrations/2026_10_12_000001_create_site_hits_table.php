<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Une ligne par page vue ou par action (demande d'audit, appel…).
        // Aucune adresse IP n'est conservée : seulement une empreinte anonyme qui change chaque jour.
        Schema::create('site_hits', function (Blueprint $table) {
            $table->id();
            $table->string('type', 10);            // view | event
            $table->string('name', 80);            // chemin de la page ou nom de l'action
            $table->string('label', 80)->nullable();
            $table->char('visitor', 16);
            $table->string('source', 60)->nullable();
            $table->string('device', 10)->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['type', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_hits');
    }
};
