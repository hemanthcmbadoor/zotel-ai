<?php

namespace App\Http\Controllers;

use App\Http\Requests\SearchRequest;
use App\Services\BookingSearchService;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    protected $searchService;

    public function __construct(BookingSearchService $searchService)
    {
        $this->searchService = $searchService;
    }

    /**
     * Display the initial landing page with the search form.
     */
    public function index()
    {
        return view('search', ['results' => []]);
    }

    /**
     * Handles the Web-based search and returns the Blade view with results.
     */
    public function search(SearchRequest $request)
    {
        $data = $request->validated();
        $results = $this->searchService->search($data);

        return view('search', compact('results'));
    }
}
