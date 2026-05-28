<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class GuestLayout extends Component
{
    public function __construct(
        public ?string $heroImage = null,
        public ?string $heroSubtitle = null,
        public ?string $journalLine = null,
        public ?string $documentTitle = null,
    ) {}

    /**
     * Get the view / contents that represents the component.
     */
    public function render(): View
    {
        return view('layouts.guest', [
            'heroImage' => $this->heroImage,
            'heroSubtitle' => $this->heroSubtitle,
            'journalLine' => $this->journalLine,
            'documentTitle' => $this->documentTitle,
        ]);
    }
}
