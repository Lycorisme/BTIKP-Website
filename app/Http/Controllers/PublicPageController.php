<?php

namespace App\Http\Controllers;

use App\Models\Page; // <-- Tambahkan ini
use Illuminate\Http\Request;

class PublicPageController extends Controller
{
    /**
     * Menampilkan halaman statis berdasarkan slug.
     */
    public function show($slug)
    {
        // Cari halaman di database berdasarkan slug
        // Jika tidak ketemu, otomatis tampilkan halaman 404 Not Found
        $page = Page::where('slug', $slug)->firstOrFail();

        // Kirim data 'page' ke view
        return view('public.page', [
            'page' => $page
        ]);
    }
}
