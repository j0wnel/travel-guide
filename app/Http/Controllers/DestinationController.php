<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DestinationController extends Controller
{
    /**
     * Display a listing of the destinations.
     */
    public function index(): View
    {
        $destinations = Destination::all();

        return view('destinations.index', compact('destinations'));
    }

    /**
     * Display the specified destination.
     */
    public function show(Destination $destination): View
    {
        return view('destinations.show', compact('destination'));
    }
}