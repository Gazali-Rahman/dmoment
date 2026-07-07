<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->string('gdrive_folder_id')->nullable();
            $table->string('gdrive_selected_folder_id')->nullable();
            $table->string('selection_status')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['gdrive_folder_id', 'gdrive_selected_folder_id', 'selection_status']);
        });
    }
};
