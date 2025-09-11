<?php

namespace App\Http\Controllers;

use App\Models\Tour;
use App\Models\Province;
use App\Models\Category;
use App\Models\Inclusion;
use App\Models\Hotel;
use Illuminate\Http\Request;

class TourPageController extends Controller
{
    /**
     * Menampilkan halaman daftar semua paket wisata.
     */
    public function index(Request $request)
    {
        // Memulai query pada model Tour dengan eager loading untuk relasi yang diperlukan
        $query = Tour::with(['province', 'categories', 'inclusions']);

        // Filter berdasarkan pencarian nama atau lokasi
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('location', 'like', '%' . $search . '%');
            });
        }

        // Filter berdasarkan rentang harga
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->input('min_price'));
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->input('max_price'));
        }

        // Filter berdasarkan provinsi
        if ($request->filled('province')) {
            $query->where('province_id', $request->input('province'));
        }

        // Filter berdasarkan kategori
        if ($request->filled('category')) {
            $categoryId = $request->input('category');
            $query->whereHas('categories', function($q) use ($categoryId) {
                $q->where('categories.id', $categoryId);
            });
        }

        // Filter berdasarkan inklusi
        if ($request->filled('inclusion')) {
            $inclusionId = $request->input('inclusion');
            $query->whereHas('inclusions', function($q) use ($inclusionId) {
                $q->where('inclusions.id', $inclusionId);
            });
        }

        // Mengambil data tur dengan pagination dan sorting terbaru
        $tours = $query->latest()->paginate(9);
        
        // Memastikan pagination links menyertakan semua parameter filter
        $tours->appends($request->query());

        // Mengambil data untuk dropdown filter
        $provinces = Province::all();
        $categories = Category::all();
        $inclusions = Inclusion::all();
        
        // Mengambil data hotel (ambil 3 secara acak sebagai contoh)
        $hotels = Hotel::inRandomOrder()->take(3)->get();

        return view('tours.index', compact('tours', 'provinces', 'categories', 'inclusions', 'hotels'));
    }

    /**
     * Menampilkan halaman detail untuk satu paket wisata.
     */
    public function show(Tour $tour)
    {
        $tour->load(['province', 'categories', 'inclusions', 'hotels']);
        return view('tours.show', compact('tour'));
    }
}
