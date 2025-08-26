<?php

namespace App\Http\ViewComposers;

use Illuminate\View\View;
use App\Http\Services\HistoryContextsService;

class HistoryContextsComposer
{
    /**
     * Store an instance of the history context service
     *
     * @var App\Http\Services\HistoryContextsService
     */
    private $contextService;

    /**
     * Create a new view composer instance.
     *
     * @param  Illuminate\Http\Request $request
     * @param  App\Http\Services\HistoryContextsService
     * @return void
     */
    public function __construct(HistoryContextsService $contextService)
    {
        // Store an instance of the contexts service
        $this->contextService = $contextService;
    }

    /**
     * Bind data to the view
     *
     * @param View $view
     * @return void
     */
    public function compose(View $view)
    {
        $view->with('contexts', $this->contextService->getHistoryContexts());
    }
}
