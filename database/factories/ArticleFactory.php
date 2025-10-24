<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Article;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Article>
 */
class ArticleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Pastikan direktori penyimpanan tersedia
        Storage::disk('public')->makeDirectory('articles');

        // Buat nama file unik
        $filename = Str::uuid() . '.pdf';
        $filePath = 'articles/' . $filename;

        // Buat konten PDF sederhana (pakai DomPDF)
        $pdfContent = Pdf::loadHTML('<h1>' . e($this->faker->sentence()) . '</h1><p>' . e($this->faker->paragraph()) . '</p>')
            ->output();

        // Simpan file ke storage publik
        Storage::disk('public')->put($filePath, $pdfContent);

        // URL publik ke file PDF (pastikan APP_URL di .env sudah benar)
        $publicUrl = asset('storage/' . $filePath);

        return [
            'title' => $this->faker->sentence(),
            'writer' => $this->faker->name(),
            'publisher' => $this->faker->company() . ' ' . $this->faker->randomElement(['Organization', 'Foundation', 'Institute']),
            'published_date' => $this->faker->date(),
            'article' => $publicUrl,
        ];
    }
}
