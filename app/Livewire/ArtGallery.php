<?php

namespace App\Livewire;

use App\Models\Drawing;
use Livewire\Component;

class ArtGallery extends Component
{
    public $activeCategory = 'All';

    public function setCategory($category)
    {
        $this->activeCategory = $category;
    }

    public function render()
    {
        $query = Drawing::query();

        if ($this->activeCategory !== 'All') {
            $query->where('category', $this->activeCategory);
        }

        return view('livewire.art-gallery', [
            'drawings' => $query->latest()->get(),
        ]);
    }
}
