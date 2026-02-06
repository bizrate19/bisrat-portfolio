<?php

use App\Livewire\ArtGallery;
use Illuminate\Support\Facades\Route;
use App\Livewire\ContactPage;

// This tells Laravel to show the ArtGallery when you visit the main page
Route::get('/', ArtGallery::class);
Route::get('/contact', ContactPage::class);
// Drawing detail page
Route::get('/drawing/{drawing}', function (App\Models\Drawing $drawing) {
	return view('drawings.show', compact('drawing'));
});
