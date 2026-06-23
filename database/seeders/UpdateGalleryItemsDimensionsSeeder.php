<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\GalleryItem;
use Illuminate\Support\Facades\Storage;

class UpdateGalleryItemsDimensionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        GalleryItem::all()->each(function ($item) {
            if ($item->width === null || $item->height === null) {
                $path = storage_path('app/public/' . $item->file_path);
                if (file_exists($path)) {
                    $dimensions = getimagesize($path);
                    $item->update([
                        'width' => $dimensions[0] ?? null,
                        'height' => $dimensions[1] ?? null,
                    ]);
                }
            }
        });
    }
}
