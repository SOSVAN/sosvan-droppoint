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
        // Pirma sukuriame faq_sections lentelę
        Schema::create('faq_sections', function (Blueprint $table) {
            $table->id();
            $table->json('name'); // JSON: {"lt": "Pavadinimas", "en": "Title", "ru": "Название"}
            $table->enum('status', ['ACTIVE', 'DISABLED']);
            $table->integer('position')->nullable();
            $table->timestamps();
        });

        // Tada sukuriame faq_items lentelę su foreign key
        Schema::create('faq_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('faq_section_id')->constrained()->onDelete('cascade'); // susieja su faq_sections.id
            $table->json('name'); // JSON: {"lt": "Klausimas", "en": "Question", "ru": "Вопрос"}
            $table->json('description'); // JSON: {"lt": "Atsakymas", "en": "Answer", "ru": "Ответ"}
            $table->enum('status', ['ACTIVE', 'DISABLED']);
            $table->integer('position')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('faq_items'); // Pirma trinti vaikines lenteles
        Schema::dropIfExists('faq_sections');
    }
};
