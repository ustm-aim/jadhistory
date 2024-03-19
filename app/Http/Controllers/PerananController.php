<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peranan;

class PerananController extends Controller
{
    /**
     * Display list of peranan
     */
    public function getPeranan()
    {
        return Peranan::all();
    }
}