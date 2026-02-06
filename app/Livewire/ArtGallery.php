<?php

namespace App\Livewire;

use App\Models\Drawing;
use App\Models\SiteSetting;
use Livewire\Component;
use Livewire\Attributes\Layout; // Fixes red lines

class ArtGallery extends Component
{
    public $activeCategory = 'All';

    public function setCategory($category) {
        $this->activeCategory = $category;
    }

    #[Layout('components.layouts.app')] // Tells Livewire which file to use
    public function render() {
        $query = Drawing::query();

        if ($this->activeCategory !== 'All') {
            $query->where('category', $this->activeCategory);
        }

        return view('livewire.art-gallery', [
            'drawings' => $query->latest()->get(),
            // Manual check to avoid "getValue" errors
            'logoLight' => SiteSetting::where('key', 'logo_light')->first()?->value,
            'logoDark' => SiteSetting::where('key', 'logo_dark')->first()?->value,
        ]);
    }
}
