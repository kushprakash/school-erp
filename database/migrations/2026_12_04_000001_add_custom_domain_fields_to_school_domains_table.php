<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('school_domains', function (Blueprint $table) {
            if (!Schema::hasColumn('school_domains', 'www_enabled')) {
                $table->boolean('www_enabled')->default(true)->after('domain');
            }
            if (!Schema::hasColumn('school_domains', 'verification_token')) {
                $table->string('verification_token', 128)->nullable()->after('www_enabled');
            }
            if (!Schema::hasColumn('school_domains', 'dns_status')) {
                $table->string('dns_status', 32)->default('pending')->after('verification_token');
            }
            if (!Schema::hasColumn('school_domains', 'ssl_status')) {
                $table->string('ssl_status', 32)->default('pending')->after('dns_status');
            }
            if (!Schema::hasColumn('school_domains', 'ssl_expiry_at')) {
                $table->timestamp('ssl_expiry_at')->nullable()->after('status');
            }
            if (!Schema::hasColumn('school_domains', 'verified_at')) {
                $table->timestamp('verified_at')->nullable()->after('ssl_expiry_at');
            }
            if (!Schema::hasColumn('school_domains', 'activated_at')) {
                $table->timestamp('activated_at')->nullable()->after('verified_at');
            }
            if (!Schema::hasColumn('school_domains', 'nginx_config_path')) {
                $table->string('nginx_config_path')->nullable()->after('activated_at');
            }
            if (!Schema::hasColumn('school_domains', 'error_message')) {
                $table->text('error_message')->nullable()->after('nginx_config_path');
            }
        });

        if (!Schema::hasTable('school_domain_logs')) {
            Schema::create('school_domain_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('school_domain_id')->constrained('school_domains')->cascadeOnDelete();
                $table->string('step', 64);
                $table->string('status', 32)->default('info');
                $table->text('message');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('school_domain_logs');
        Schema::table('school_domains', function (Blueprint $table) {
            $cols = [
                'www_enabled', 'verification_token', 'dns_status', 'ssl_status',
                'ssl_expiry_at', 'verified_at', 'activated_at', 'nginx_config_path', 'error_message',
            ];
            foreach ($cols as $col) {
                if (Schema::hasColumn('school_domains', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
