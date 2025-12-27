<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Article;

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Article::query()->orderBy('published_date', 'desc');

        // Filter berdasarkan tahun
        if ($request->filled('tahun')) {
            $query->whereYear('published_date', $request->tahun);
        }

        // Filter berdasarkan pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                  ->orWhere('writer', 'LIKE', "%{$search}%")
                  ->orWhere('publisher', 'LIKE', "%{$search}%");
            });
        }

        $artikel = $query->paginate(9);

        // Check if AJAX request
        if ($request->ajax() || $request->wantsJson()) {
            $html = $this->renderArtikelList($artikel);
            $pagination = $artikel->appends($request->query())->onEachSide(1)->links()->render();
            
            return response()->json([
                'html' => $html,
                'pagination' => $pagination
            ]);
        }

        return view('artikel.index', compact('artikel'));
    }

    private function renderArtikelList($artikel)
    {
        if ($artikel->count() > 0) {
            $html = '<div class="space-y-8">';
            
            foreach ($artikel as $item) {
                $imageUrl = asset('storage/' . $item->gambar);
                $detailUrl = route('detail-artikel', ['id' => $item->id_article]);
                $tanggal = $item->published_date->translatedFormat('d F Y');
                $title = e($item->title);
                $publisher = e($item->publisher);
                $writer = e($item->writer);
                
                $html .= <<<HTML
                <div class="flex gap-4">
                    <img 
                        src="{$imageUrl}"
                        alt="Author"
                        class="w-20 h-20 rounded-full object-cover"
                    />
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Terbit : {$tanggal}</p>
                        <a href="{$detailUrl}">
                            <h3 class="font-semibold hover:text-green-700 cursor-pointer underline">
                                {$title}
                            </h3>
                        </a>
                        <p class="text-sm text-gray-600 mt-1">
                            Penerbit : {$publisher}
                        </p>
                        <p class="text-sm text-gray-600">
                            Oleh {$writer}
                        </p>
                    </div>
                </div>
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
                <p class="text-gray-500 text-lg">Tidak ada artikel yang ditemukan</p>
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
        $artikel = Article::findOrFail($id);
        return view('artikel.detail-artikel', compact('artikel'));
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
