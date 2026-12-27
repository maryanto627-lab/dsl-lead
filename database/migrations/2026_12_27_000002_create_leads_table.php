<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leads', function (Blueprint $table) {
            $table->id();

            // PIC sales. restrictOnDelete: user tidak bisa dihapus selama masih punya lead
            // (nonaktifkan via users.is_active atau pindahkan PIC terlebih dahulu).
            $table->foreignId('user_id')->constrained()->restrictOnDelete();

            $table->string('company_name');
            $table->string('contact_person');
            $table->string('phone', 30);
            $table->string('email')->nullable();
            $table->string('city', 100);

            $table->enum('source', ['tiktok', 'youtube', 'website', 'referral', 'cold_call', 'other'])
                ->default('other');
            $table->enum('status', ['new', 'contacted', 'qualified', 'proposal_sent', 'negotiation', 'won', 'lost'])
                ->default('new');

            $table->decimal('estimated_value', 15, 2)->default(0);
            $table->dateTime('next_follow_up')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            // Index untuk pola query yang paling sering: list per sales + filter.
            $table->index(['user_id', 'status']);
            $table->index('status');
            $table->index('city');
            $table->index('source');
            $table->index('next_follow_up');
            $table->index('company_name');
            $table->index('phone');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
