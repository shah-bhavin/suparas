<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('business_id')->nullable()->after('id')->constrained('businesses')->nullOnDelete();
            $table->string('phone', 25)->nullable()->after('email')->index();
            $table->string('customer_type', 20)->default('b2c')->after('password')->index(); // b2c | b2b | staff | admin
            $table->boolean('is_active')->default(true)->after('customer_type')->index();
        });

        Schema::create('customer_business_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained('businesses')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('firm_name');
            $table->string('business_type', 50)->nullable(); // dealer | retailer | contractor | builder
            $table->string('gstin', 20)->nullable()->index();
            $table->string('pan', 20)->nullable();
            $table->text('billing_address')->nullable();
            $table->string('city', 100)->nullable();
            $table->string('state', 100)->nullable();
            $table->string('pincode', 10)->nullable()->index();
            $table->string('approval_status', 20)->default('pending')->index(); // pending | approved | rejected | suspended
            $table->text('admin_remarks')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['business_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customer_business_details');

        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('business_id');
            $table->dropColumn(['phone', 'customer_type', 'is_active']);
        });
    }
};