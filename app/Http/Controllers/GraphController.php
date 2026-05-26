<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GraphController extends Controller
{
    /**
     * Return the hospital routing graph for Dijkstra's algorithm.
     * Distances are in minutes (estimated travel time).
     */
    public function index()
    {
        $graph = [
            'User' => [
                'LPU University Health Centre' => 3,
                'City Central General' => 5,
                'St. Mary Specialized' => 12,
                'Apollo Health Hub' => 18,
                'Green Valley Clinic' => 22,
            ],
            'LPU University Health Centre' => [
                'User' => 3,
                'City Central General' => 6,
                'St. Mary Specialized' => 14,
            ],
            'City Central General' => [
                'User' => 5,
                'LPU University Health Centre' => 6,
                'St. Mary Specialized' => 8,
                'Apollo Health Hub' => 10,
                'Green Valley Clinic' => 15,
            ],
            'St. Mary Specialized' => [
                'User' => 12,
                'City Central General' => 8,
                'Green Valley Clinic' => 7,
            ],
            'Apollo Health Hub' => [
                'User' => 18,
                'City Central General' => 10,
                'Green Valley Clinic' => 20,
            ],
            'Green Valley Clinic' => [
                'City Central General' => 15,
                'St. Mary Specialized' => 7,
                'Apollo Health Hub' => 20,
            ],
        ];

        return response()->json($graph);
    }
}
