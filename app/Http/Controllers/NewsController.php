<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\News;

class NewsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = News::query()->orderBy('created_at', 'desc');

        // Filter berdasarkan bulan
        if ($request->filled('bulan')) {
            $tanggal = explode('-', $request->bulan);
            $tahun = $tanggal[0];
            $bulan = $tanggal[1];
            
            $query->whereYear('created_at', $tahun)
                  ->whereMonth('created_at', $bulan);
        }

        // Filter berdasarkan pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                  ->orWhere('content', 'LIKE', "%{$search}%");
            });
        }

        $berita = $query->paginate(9);

        // Check if AJAX request
        if ($request->ajax() || $request->wantsJson()) {
            $html = $this->renderBeritaCards($berita);
            $pagination = $berita->appends($request->query())->onEachSide(1)->links()->render();
            
            return response()->json([
                'html' => $html,
                'pagination' => $pagination
            ]);
        }

        return view('berita.index', compact('berita'));
    }

    private function renderBeritaCards($berita)
    {
        if ($berita->count() > 0) {
            $html = '<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">';
            
            foreach ($berita as $item) {
                $imageUrl = asset('storage/' . $item->image);
                $detailUrl = route('detail-berita', ['id' => $item->id_news]);
                $tanggal = $item->created_at->translatedFormat('d F Y');
                $title = e($item->title);
                $content = e(\Illuminate\Support\Str::limit(strip_tags($item->content), 120));
                
                $html .= <<<HTML
                <article class="bg-white rounded-xl shadow hover:shadow-md transition overflow-hidden">
                    <img src="{$imageUrl}" class="w-full h-48 object-cover" />
                    <div class="p-4">
                        <div class="flex items-center justify-between mb-3">
                            <span class="inline-block bg-yellow-200 text-xs font-semibold px-3 py-1 rounded-full">
                                NEWS
                            </span>
                            <span class="inline-block text-xs font-light px-3 py-1 rounded-full text-gray-500">
                                {$tanggal}
                            </span>
                        </div>
                        <h3 class="font-semibold text-base mb-2">
                            {$title}
                        </h3>
                        <p class="text-sm text-gray-600 mb-3">
                            {$content}
                        </p>
                        <a href="{$detailUrl}" class="text-green-600 text-sm font-medium hover:underline">
                            Baca Selengkapnya
                        </a>
                    </div>
                </article>
HTML;
            }
            
            $html .= '</div>';
            return $html;
        } else {
            return <<<HTML
            <div class="text-center py-12">
                <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <p class="text-gray-500 text-lg">Tidak ada berita yang ditemukan</p>
            </div>
HTML;
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $berita = News::findOrFail($id);
         $beritaLainnya = News::where('id_news', '!=', $berita->id_news)
        ->latest()
        ->limit(3)
        ->get();
        return view('berita.detail-berita', compact('berita', 'beritaLainnya'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
