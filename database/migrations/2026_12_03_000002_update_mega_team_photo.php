<?php

use App\Models\Team;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('teams')) {
            return;
        }

        // Update Mega's team photo
        Team::where('name', 'like', '%mega%')->update([
            'image' => 'assets/images/teams/mega.jpg',
        ]);

        // Add or update Dimas Chandra Winata
        $nextOrder = ((int) Team::max('order')) + 1;
        Team::updateOrCreate(
            ['name' => 'Dimas Chandra Winata'],
            [
                'position' => 'IT Support and Development',
                'image' => 'assets/images/teams/dimas-chandra-winata.jpg',
                'order' => $nextOrder,
                'is_active' => true,
            ]
        );
    }

    public function down(): void
    {
        // Keep current team photos/records on rollback
    }
};
