<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        if (Article::count() > 0) {
            return;
        }

        Article::create([
            'title' => 'Apa Itu PPF untuk Jam Tangan Mewah?',
            'slug' => 'apa-itu-ppf-untuk-jam-tangan-mewah',
            'content' => "Paint Protection Film (PPF) adalah lapisan film transparan yang dipasang pada permukaan jam untuk mencegah goresan halus.\n\nPada jam tangan mewah, PPF membantu menjaga kondisi case, bezel, crystal, dan bracelet agar nilai jam tetap terjaga.",
        ]);

        Article::create([
            'title' => 'Tips Merawat Jam Tangan Setelah Dipasang PPF',
            'slug' => 'tips-merawat-jam-tangan-setelah-dipasang-ppf',
            'content' => "Hindari merendam jam dalam air selama 24 jam pertama setelah pemasangan agar film menempel sempurna.\n\nBersihkan permukaan dengan kain mikrofiber lembut dan hindari cairan pembersih yang keras.",
        ]);
    }
}
