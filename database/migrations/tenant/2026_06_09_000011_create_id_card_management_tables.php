<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('id_card_templates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->onDelete('cascade');
            $table->string('name');
            $table->string('holder_type'); // student, staff
            $table->string('orientation')->default('portrait'); // portrait, landscape
            // Layout & Styling
            $table->string('card_bg_color')->default('#1e3a5f');
            $table->string('header_text_color')->default('#ffffff');
            $table->string('body_text_color')->default('#1a1a2e');
            $table->string('accent_color')->default('#f0c040');
            $table->string('background_image')->nullable();
            $table->string('logo_image')->nullable();
            $table->string('signature_image')->nullable();
            // Field visibility toggles (stored as boolean)
            $table->boolean('show_photo')->default(true);
            $table->boolean('show_name')->default(true);
            $table->boolean('show_class_section')->default(true);
            $table->boolean('show_roll_no')->default(true);
            $table->boolean('show_dob')->default(true);
            $table->boolean('show_blood_group')->default(true);
            $table->boolean('show_contact')->default(true);
            $table->boolean('show_admission_no')->default(true);
            $table->boolean('show_qr_code')->default(true);
            $table->boolean('show_barcode')->default(false);
            $table->boolean('show_validity')->default(false);
            $table->string('validity_text')->nullable(); // e.g. "Valid: 2025-2026"
            // Footer text
            $table->string('footer_title')->nullable(); // e.g. "School Name"
            $table->string('footer_address')->nullable();
            $table->string('footer_phone')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('generated_id_cards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->onDelete('cascade');
            $table->foreignId('id_card_template_id')->constrained('id_card_templates')->onDelete('cascade');
            $table->string('holder_type'); // student, employee
            $table->unsignedBigInteger('holder_id');
            $table->string('card_number')->unique();
            $table->date('generated_date');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('generated_id_cards');
        Schema::dropIfExists('id_card_templates');
    }
};
