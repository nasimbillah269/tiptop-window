<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Homepage content managed from Admin > Theme Setting.
 * section: hero | category | video
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('home_items')) {
            return;
        }

        Schema::create('home_items', function (Blueprint $table) {
            $table->id();
            $table->string('section', 20)->index();
            $table->string('title')->nullable();
            $table->string('image')->nullable();
            $table->string('youtube', 100)->nullable();
            $table->integer('sort')->default(0);
            $table->boolean('status')->default(true);
            $table->timestamps();
        });

        // Start with the content the homepage already shows.
        $img = fn ($f) => 'welcome/images/tiptop/' . $f;
        $now = now();
        $rows = [];
        $add = function ($section, $items) use (&$rows, $now) {
            foreach ($items as $i => [$title, $image]) {
                $rows[] = ['section' => $section, 'title' => $title, 'image' => $image, 'youtube' => null,
                           'sort' => $i + 1, 'status' => true, 'created_at' => $now, 'updated_at' => $now];
            }
        };

        $add('hero', [
            ['আপনার জানালার জন্য প্রিমিয়াম ব্লাইন্ডস', $img('hero-1.jpg')],
            ['আলো নিয়ন্ত্রণ করুন, স্টাইল বাড়ান', $img('hero-2.jpg')],
            ['প্রতিটি ঘরের জন্য নিখুঁত সমাধান', $img('hero-3.jpg')],
        ]);
        $add('category', [
            ['হানিকম্ব ব্লাইন্ডস', $img('cat-honeycomb.jpg')],
            ['শাংগ্রি-লা ব্লাইন্ডস', $img('cat-shangrila.jpg')],
            ['রোমান ব্লাইন্ডস', $img('cat-roman.jpg')],
            ['রোলার ব্লাইন্ডস', $img('cat-roller.jpg')],
            ['জেব্রা ব্লাইন্ডস', $img('cat-zebra.jpg')],
            ['ভিনিসিয়ান ব্লাইন্ডস', $img('cat-venetian.jpg')],
        ]);
        $add('video', [
            ['রোলার ব্লাইন্ডস ইনস্টলেশন', $img('cat-roller.jpg')],
            ['জেব্রা ব্লাইন্ডসে আলো নিয়ন্ত্রণ', $img('cat-zebra.jpg')],
            ['হানিকম্ব ব্লাইন্ডসের বৈশিষ্ট্য', $img('cat-honeycomb.jpg')],
            ['রোমান ব্লাইন্ডস — ঘরের নতুন রূপ', $img('cat-roman.jpg')],
            ['শাংগ্রি-লা ব্লাইন্ডস ডেমো', $img('cat-shangrila.jpg')],
            ['সঠিক মাপ নেওয়ার নিয়ম', $img('cat-venetian.jpg')],
        ]);

        DB::table('home_items')->insert($rows);
    }

    public function down(): void
    {
        Schema::dropIfExists('home_items');
    }
};
