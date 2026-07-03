<?php

namespace App\Observers;

use App\Models\Layout;

class LayoutObserver
{
    /**
     * Handle the Layout "created" event.
     */
    public function created(Layout $layout): void
    {
        //
    }

    /**
     * Handle the Layout "updated" event.
     */
    public function updated(Layout $layout): void
    {
        //
    }

    /**
     * Handle the Layout "deleted" event.
     */
    public function deleted(Layout $layout): void
    {
        //
    }

    /**
     * Handle the Layout "restored" event.
     */
    public function restored(Layout $layout): void
    {
        //
    }

    /**
     * Handle the Layout "force deleted" event.
     */
    public function forceDeleted(Layout $layout): void
    {
        //
    }
}
