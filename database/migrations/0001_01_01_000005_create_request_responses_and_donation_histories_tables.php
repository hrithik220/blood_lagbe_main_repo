<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('request_responses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('blood_request_id')->constrained()->cascadeOnDelete();
            $table->foreignId('donor_id')->constrained('users')->cascadeOnDelete();
            // offered -> accepted | declined, by the requester
            $table->string('status')->default('offered')->index();
            $table->text('message')->nullable();
            $table->timestamp('responded_at')->nullable();
            $table->timestamp('accepted_at')->nullable();
            $table->timestamp('declined_at')->nullable();
            $table->timestamps();

            // A donor may only offer to donate once per request.
            $table->unique(['blood_request_id', 'donor_id']);
            $table->index(['donor_id', 'status']);
            $table->index(['blood_request_id', 'status']);
        });

        Schema::create('donation_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('donor_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('blood_request_id')->nullable()->constrained()->nullOnDelete();
            $table->date('donated_at')->index();
            $table->unsignedSmallInteger('units')->default(1);
            $table->string('hospital')->nullable();
            $table->timestamps();

            $table->index(['donor_id', 'donated_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donation_histories');
        Schema::dropIfExists('request_responses');
    }
};
