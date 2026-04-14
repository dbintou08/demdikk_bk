<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('parcels', function (Blueprint $table) {
            $table->id();

            // Caissier qui a créé le colis
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();

            // Agences
            $table->foreignId('origin_agency_id')->constrained('agencies')->restrictOnDelete();
            $table->foreignId('destination_agency_id')->constrained('agencies')->restrictOnDelete();

            // Numéro de suivi unique
            $table->string('tracking_number')->unique();

            // Type et caractéristiques
            $table->enum('type', ['valise', 'enveloppe', 'carton']);
            $table->unsignedInteger('quantity')->default(1);
            $table->decimal('weight', 8, 2)->nullable(); // en kg, null pour enveloppe
            $table->decimal('amount', 10, 2);            // montant calculé

            // Expéditeur
            $table->string('sender_name');
            $table->string('sender_phone');
            $table->string('sender_id_type')->nullable();  // CNI, passeport...
            $table->string('sender_id_number')->nullable();

            // Destinataire
            $table->string('recipient_name');
            $table->string('recipient_phone');
            $table->string('recipient_address')->nullable();
            $table->string('recipient_email')->nullable(); // pour les notifications

            // Statut
            $table->enum('status', ['enregistre', 'en_transit', 'arrive'])
                  ->default('enregistre');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parcels');
    }
};