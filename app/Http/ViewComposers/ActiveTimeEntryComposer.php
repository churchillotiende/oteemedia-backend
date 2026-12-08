<?php

namespace App\Http\ViewComposers;

use App\Traits\Shared\HasActiveTimeEntry;
use Illuminate\View\View;

class ActiveTimeEntryComposer
{
    use HasActiveTimeEntry;

    public function compose(View $view)
    {
        $view->with('hasActiveTimeEntry', $this->hasActiveTimeEntry());
    }
}
