<?php

use App\Livewire\ArtGallery;
use Illuminate\Support\Facades\Route;
use App\Livewire\ContactPage;

// This tells Laravel to show the ArtGallery when you visit the main page
Route::get('/', ArtGallery::class);
Route::get('/contact', ContactPage::class);
