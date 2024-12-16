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
        $peranans = Peranan::all();

        // Array to display certain peranan only
        $chosenPerananIds = [1, 2];

        // Array to hold filtered data
        $perananData = [];

        // Loop through peranan
        foreach ($peranans as $peranan) {
            // Check if the peranan's id is in the chosen peranan id array
            if (in_array($peranan->id, $chosenPerananIds)) {
                $perananData[] = $peranan;
            }
        }
        
        return $perananData;
    }
}