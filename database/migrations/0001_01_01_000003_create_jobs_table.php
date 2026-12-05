<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blood_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('requester_id')->constrained('users')->cascadeOnDelete();
            $table->string('patient_name');
            $table->string('blood_group')->index();
            $table->unsignedSmallInteger('units')->default(1);
            $table->string('hospital');
            $table->string('location');
            $table->foreignId('district_id')->nullable()->constrained()->nullOnDelete();
            $table->string('urgency')->default('Normal')->index();
            $table->date('needed_by')->index();
            $table->string('contact_number', 20);
            $table->text('notes')->nullable();
            $table->string('status')->default('Pending')->index();
            $table->timestamp('expires_at')->nullable()->index();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('fulfilled_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();

            // Serves the donor matching query: open requests for a blood group,
            // newest and most urgent first.
            $table->index(['blood_group', 'status', 'needed_by']);
            $table->index(['requester_id', 'status']);
            $table->index(['district_id', 'blood_group']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blood_requests');
    }
};
