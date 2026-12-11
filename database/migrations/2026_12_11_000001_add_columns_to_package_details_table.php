<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('package_details', function (Blueprint $table) {
            if (! Schema::hasColumn('package_details', 'package_id')) {
                $table->foreignId('package_id')
                    ->after('id')
                    ->constrained('packages')
                    ->cascadeOnDelete();
            }

            if (! Schema::hasColumn('package_details', 'detail')) {
                $table->string('detail')->after('package_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('package_details', function (Blueprint $table) {
            if (Schema::hasColumn('package_details', 'package_id')) {
                $table->dropConstrainedForeignId('package_id');
            }

            if (Schema::hasColumn('package_details', 'detail')) {
                $table->dropColumn('detail');
            }
        });
    }
};
