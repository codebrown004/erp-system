<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('companies', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->string('code', 20)->unique();
            $table->string('name', 160);
            $table->string('legal_name', 200)->nullable();
            $table->string('registration_number', 80)->nullable()->index();
            $table->string('tax_number', 80)->nullable()->index();
            $table->char('base_currency', 3)->default('PHP')->index();
            $table->string('timezone', 80)->default('Asia/Manila');
            $table->string('locale', 12)->default('en');
            $table->string('status', 24)->default('active')->index();
            $table->string('address_line_1', 180)->nullable();
            $table->string('address_line_2', 180)->nullable();
            $table->string('city', 120)->nullable()->index();
            $table->string('state', 120)->nullable();
            $table->string('postal_code', 40)->nullable();
            $table->string('country', 120)->nullable()->index();
            $table->json('settings')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('branches', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('company_id')->constrained()->cascadeOnDelete();
            $table->string('code', 30);
            $table->string('name', 160);
            $table->string('type', 40)->default('branch')->index();
            $table->string('timezone', 80)->default('Asia/Manila');
            $table->boolean('is_head_office')->default(false)->index();
            $table->string('status', 24)->default('active')->index();
            $table->string('address_line_1', 180)->nullable();
            $table->string('address_line_2', 180)->nullable();
            $table->string('city', 120)->nullable();
            $table->string('state', 120)->nullable();
            $table->string('postal_code', 40)->nullable();
            $table->string('country', 120)->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['company_id', 'code']);
        });

        Schema::create('cost_centers', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('company_id')->constrained()->cascadeOnDelete();
            $table->string('code', 30);
            $table->string('name', 160);
            $table->string('manager_name', 160)->nullable();
            $table->string('status', 24)->default('active')->index();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['company_id', 'code']);
        });

        Schema::create('divisions', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('company_id')->constrained()->cascadeOnDelete();
            $table->string('code', 30);
            $table->string('name', 160);
            $table->string('status', 24)->default('active')->index();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['company_id', 'code']);
        });

        Schema::create('business_units', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('company_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('division_id')->nullable()->constrained()->nullOnDelete();
            $table->string('code', 30);
            $table->string('name', 160);
            $table->string('status', 24)->default('active')->index();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['company_id', 'code']);
        });

        Schema::create('departments', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('company_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('branch_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignUuid('parent_id')->nullable()->constrained('departments')->nullOnDelete();
            $table->foreignUuid('cost_center_id')->nullable()->constrained()->nullOnDelete();
            $table->string('code', 40);
            $table->string('name', 160);
            $table->string('status', 24)->default('active')->index();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['company_id', 'code']);
            $table->index(['company_id', 'branch_id']);
        });

        Schema::create('warehouses', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('company_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('branch_id')->nullable()->constrained()->nullOnDelete();
            $table->string('code', 40);
            $table->string('name', 160);
            $table->string('type', 40)->default('standard')->index();
            $table->string('status', 24)->default('active')->index();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['company_id', 'code']);
        });

        Schema::create('locations', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('company_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('branch_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignUuid('warehouse_id')->nullable()->constrained()->nullOnDelete();
            $table->string('code', 40);
            $table->string('name', 160);
            $table->string('type', 40)->default('storage')->index();
            $table->string('status', 24)->default('active')->index();
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['company_id', 'code']);
            $table->index(['company_id', 'warehouse_id']);
        });

        DB::statement(<<<'SQL'
            CREATE VIEW organization_structure_summary AS
            SELECT
                companies.id AS company_id,
                companies.code AS company_code,
                companies.name AS company_name,
                companies.status AS company_status,
                COUNT(DISTINCT branches.id) AS branches_count,
                COUNT(DISTINCT departments.id) AS departments_count,
                COUNT(DISTINCT warehouses.id) AS warehouses_count,
                COUNT(DISTINCT locations.id) AS locations_count
            FROM companies
            LEFT JOIN branches ON branches.company_id = companies.id AND branches.deleted_at IS NULL
            LEFT JOIN departments ON departments.company_id = companies.id AND departments.deleted_at IS NULL
            LEFT JOIN warehouses ON warehouses.company_id = companies.id AND warehouses.deleted_at IS NULL
            LEFT JOIN locations ON locations.company_id = companies.id AND locations.deleted_at IS NULL
            WHERE companies.deleted_at IS NULL
            GROUP BY companies.id, companies.code, companies.name, companies.status
        SQL);
    }

    public function down(): void
    {
        DB::statement('DROP VIEW IF EXISTS organization_structure_summary');
        Schema::dropIfExists('locations');
        Schema::dropIfExists('warehouses');
        Schema::dropIfExists('departments');
        Schema::dropIfExists('business_units');
        Schema::dropIfExists('divisions');
        Schema::dropIfExists('cost_centers');
        Schema::dropIfExists('branches');
        Schema::dropIfExists('companies');
    }
};
