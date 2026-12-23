<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'khanza';

    public function up(): void
    {
        Schema::table('alarm_log', function (Blueprint $table) {
            if (! Schema::connection('khanza')->hasColumn('alarm_log', 'item_count')) {
                $table->unsignedSmallInteger('item_count')->default(0)->after('no_rawat');
            }
            if (! Schema::connection('khanza')->hasColumn('alarm_log', 'revisi_count')) {
                $table->unsignedSmallInteger('revisi_count')->default(0)->after('item_count');
            }
        });
    }

    public function down(): void
    {
        Schema::table('alarm_log', function (Blueprint $table) {
            $cols = [];
            if (Schema::connection('khanza')->hasColumn('alarm_log', 'revisi_count')) {
                $cols[] = 'revisi_count';
            }
            if (Schema::connection('khanza')->hasColumn('alarm_log', 'item_count')) {
                $cols[] = 'item_count';
            }
            if (! empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
