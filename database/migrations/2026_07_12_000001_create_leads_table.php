<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(config('leads.leads_table', 'leads'), function (Blueprint $table) {
            $table->id();
            $table->morphs('owner');
            $table->nullableMorphs('subject');

            $table->string('name')->nullable();
            $table->string('handle')->nullable();
            $table->string('channel')->nullable();
            $table->string('source')->nullable();
            $table->string('source_url', 1024)->nullable();

            $table->string('contact_email')->nullable();
            $table->string('contact_phone')->nullable();
            $table->string('contact_handle')->nullable();

            $table->text('why')->nullable();
            $table->text('how')->nullable();
            $table->unsignedTinyInteger('score')->default(0);
            $table->string('status')->default('new');

            $table->string('dedupe_hash', 64)->nullable()->unique();

            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['owner_type', 'owner_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(config('leads.leads_table', 'leads'));
    }
};
