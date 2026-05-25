<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // 1. Data Menu Kopi
        $coffeeBlends = [
            [
                'name' => 'Cappuccino',
                'image' => 'cappuccino',
                'desc' => 'Kombinasi sempurna espresso mantap, susu panas, dan busa tebal.',
                'price' => 35000
            ],
            [
                'name' => 'Latte',
                'image' => 'latte',
                'desc' => 'Espresso lembut dengan paduan susu murni hangat yang dominan.',
                'price' => 38000
            ],
            [
                'name' => 'Espresso',
                'image' => 'espresso',
                'desc' => 'Ekstrak kopi murni yang pekat, hitam, dan beraroma kuat.',
                'price' => 25000
            ]
        ];

        // 2. Data Keunggulan Cafe
        $features = [
            [
                'title' => 'Supreme Beans',
                'icon' => 'ingredient',
                'desc' => 'Kami menggunakan biji kopi pilihan terbaik langsung dari petani lokal.'
            ],
            [
                'title' => 'High Quality',
                'icon' => 'badge',
                'desc' => 'Setiap cangkir kopi dibuat dengan standar kualitas dan presisi tinggi.'
            ],
            [
                'title' => 'Extraordinary Room',
                'icon' => 'coffee-cup',
                'desc' => 'Suasana cafe yang nyaman dan estetik, cocok untuk bersantai atau produktif.'
            ]
        ];

        // 3. Data Testimoni (Sudah ditambahkan 'role' untuk mengatasi error baris 296)
        $testimonials = [
            [
                'name' => 'Andi Wijaya',
                'role' => 'Software Engineer',
                'quote' => 'Tempat paling pewe buat ngoding! Cappuccino-nya juara banget, rasa espressonya tetep berasa.',
                'rating' => 5
            ],
            [
                'name' => 'Siti Rahma',
                'role' => 'Designer',
                'quote' => 'Suasana cafe Bean Scene tenang banget, pelayanannya ramah, dan Lattenya lembut di lidah.',
                'rating' => 5
            ],
            [
                'name' => 'Budi Santoso',
                'role' => 'Student',
                'quote' => 'Kopinya beneran premium, harganya ramah kantong pelajar. Pas banget buat nongkrong sore.',
                'rating' => 4
            ]
        ];

        // Kirim semua variabel ke view 'home'
        return view('home', compact('coffeeBlends', 'features', 'testimonials'));
    }
}