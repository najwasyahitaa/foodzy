
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            if (!Schema::hasColumn('payments', 'transaction_id')) {
                $table->string('transaction_id')->nullable();
            }

            if (!Schema::hasColumn('payments', 'payment_type')) {
                $table->string('payment_type')->nullable();
            }

            if (!Schema::hasColumn('payments', 'transaction_status')) {
                $table->string('transaction_status')->nullable();
            }

            if (!Schema::hasColumn('payments', 'fraud_status')) {
                $table->string('fraud_status')->nullable();
            }

            if (!Schema::hasColumn('payments', 'paid_at')) {
                $table->timestamp('paid_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $columns = [
                'transaction_id',
                'payment_type',
                'transaction_status',
                'fraud_status',
                'paid_at',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('payments', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
