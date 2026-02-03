<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class NewsController extends Controller
{
    public function index()
    {
        // 1. Definisi kategori (Slug ini harus sesuai dengan yang didukung API CNN)
        $categories = [
            'Terbaru'       => 'terbaru',
            'Hiburan'       => 'hiburan',
            'Gaya Hidup'    => 'gaya-hidup',
            'Olahraga'      => 'olahraga',
            'Nasional'      => 'nasional',
            'Internasional' => 'internasional'
        ];

        // 2. Ambil data secara paralel (CNN, Republika, Kumparan)
        $responses = Http::pool(fn ($pool) => [
            $pool->as('terbaru')->get('https://berita-indo-api-next.vercel.app/api/cnn-news/'), ('https://berita-indo-api-next.vercel.app/api/kumparan-news/'), ('https://berita-indo-api-next.vercel.app/api/republika-news/'),
            $pool->as('hiburan')->get('https://berita-indo-api-next.vercel.app/api/cnn-news/hiburan'), ('https://berita-indo-api-next.vercel.app/api/kumparan-news/'), ('https://berita-indo-api-next.vercel.app/api/republika-news/'),
            $pool->as('gaya-hidup')->get('https://berita-indo-api-next.vercel.app/api/cnn-news/gaya-hidup'), ('https://berita-indo-api-next.vercel.app/api/kumparan-news/'), ('https://berita-indo-api-next.vercel.app/api/republika-news/'),
            $pool->as('olahraga')->get('https://berita-indo-api-next.vercel.app/api/cnn-news/olahraga'), ('https://berita-indo-api-next.vercel.app/api/kumparan-news/'), ('https://berita-indo-api-next.vercel.app/api/republika-news/'),
            $pool->as('nasional')->get('https://berita-indo-api-next.vercel.app/api/cnn-news/nasional'), ('https://berita-indo-api-next.vercel.app/api/kumparan-news/'), ('https://berita-indo-api-next.vercel.app/api/republika-news/'),
            $pool->as('internasional')->get('https://berita-indo-api-next.vercel.app/api/cnn-news/internasional'), ('https://berita-indo-api-next.vercel.app/api/kumparan-news/'), ('https://berita-indo-api-next.vercel.app/api/republika-news/'),
            
            // Sumber Tambahan
            $pool->as('republika')->get('https://berita-indo-api-next.vercel.app/api/republika-news/'),
            $pool->as('kumparan')->get('https://berita-indo-api-next.vercel.app/api/kumparan-news/'),
        ]);

        // 3. Ambil data dasar dari Republika dan Kumparan
        $republikaData = $responses['republika']->successful() ? $responses['republika']->json()['data'] : [];
        $kumparanData = $responses['kumparan']->successful() ? $responses['kumparan']->json()['data'] : [];

        $allNews = [];
        $allCnnCombined = [];

        // 4. Proses Campuran Berita untuk setiap Kategori
        foreach ($categories as $label => $id) {
            $cnnData = $responses[$id]->successful() ? $responses[$id]->json()['data'] : [];
            
            // Simpan semua CNN untuk mixedNews nanti
            $allCnnCombined = array_merge($allCnnCombined, $cnnData);

            /** * LOGIKA PENCAMPURAN:
             * Kita gabungkan CNN kategori tertentu dengan berita Republika & Kumparan,
             * lalu di-shuffle (acak) agar posisinya tidak selalu CNN di atas.
             */
            $allNews[$id] = collect($cnnData)
                ->merge(collect($republikaData)->take(5)) // Ambil sedikit dari Republika
                ->merge(collect($kumparanData)->take(5))  // Ambil sedikit dari Kumparan
                ->shuffle() 
                ->all();
        }

        // 5. Gabungan besar untuk Headline / Eksplorasi Utama
        $mixedNews = collect($allCnnCombined)
            ->merge($republikaData)
            ->merge($kumparanData)
            ->shuffle();

        return view('index', compact('categories', 'allNews', 'mixedNews'));
    }

    public function show($category, $slug)
    {
        // Logika routing API tetap sama agar detail berita bisa dibuka dari sumber manapun
        if ($category === 'republika') {
            $apiUrl = "https://berita-indo-api-next.vercel.app/api/republika-news/";
        } elseif ($category === 'kumparan') {
            $apiUrl = "https://berita-indo-api-next.vercel.app/api/kumparan-news/";
        } else {
            $apiUrl = ($category === 'terbaru') 
                ? "https://berita-indo-api-next.vercel.app/api/cnn-news/"
                : "https://berita-indo-api-next.vercel.app/api/cnn-news/{$category}";
        }

        $response = Http::get($apiUrl);
        $data = $response->successful() ? $response->json()['data'] : [];

        // Cari berita berdasarkan slug
        $news = collect($data)->first(fn($item) => Str::slug($item['title']) === $slug);

        // Jika tidak ketemu di kategori spesifik, cari di semua sumber (Global Search)
        if (!$news) {
            // Kita bisa menambahkan pencarian global di sini jika diperlukan
            abort(404, 'Berita tidak ditemukan.');
        }

        $relatedNews = collect($data)->where('title', '!=', $news['title'])->take(3);
        $popularNews = collect($data)->shuffle()->take(3);

        return view('detail', compact('news', 'category', 'relatedNews', 'popularNews'));
    }
}