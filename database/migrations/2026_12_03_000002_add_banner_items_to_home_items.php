<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Two-image banner block on the homepage (ব্র্যান্ড পরিষেবা / বিশ্ব প্রদর্শনী),
 * now edited from Admin > Theme Setting.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (DB::table('home_items')->where('section', 'banner')->exists()) {
            return;
        }

        $now = now();
        DB::table('home_items')->insert([
            ['section' => 'banner', 'title' => 'ব্র্যান্ড পরিষেবা', 'image' => 'welcome/images/tiptop/brand-service.jpg',
             'youtube' => null, 'sort' => 1, 'status' => true, 'created_at' => $now, 'updated_at' => $now],
            ['section' => 'banner', 'title' => 'বিশ্ব প্রদর্শনী', 'image' => 'welcome/images/tiptop/exhibition.jpg',
             'youtube' => null, 'sort' => 2, 'status' => true, 'created_at' => $now, 'updated_at' => $now],
        ]);
    }

    public function down(): void
    {
        DB::table('home_items')->where('section', 'banner')->delete();
    }
};
