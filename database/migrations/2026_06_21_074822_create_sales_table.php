<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sales', function (Blueprint $table) {
            $table->id();

                $table->string('invoice_number')->unique();
                $table->date('invoice_date');

                // User relation
                $table->foreignId('user_id')
                    ->nullable()
                    ->constrained('users')
                    ->nullOnDelete();

                $table->decimal('sub_total', 15, 2)->default(0);
                $table->decimal('discount', 15, 2)->default(0);
                $table->decimal('tax_amount', 15, 2)->default(0);
                $table->decimal('grand_total', 15, 2);

                $table->decimal('paid_amount', 15, 2)->default(0);
                $table->decimal('due_amount', 15, 2)->default(0);

                $table->enum('payment_status', [
                    'pending',
                    'partial',
                    'paid'
                ])->default('pending');

                $table->enum('status', [
                    'draft',
                    'completed',
                    'cancelled'
                ])->default('completed');

                $table->text('remarks')->nullable();

                $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};