<?php

namespace App\Http\Controllers\Api\External;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AlphaInvestmentController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        return response()->json([
            ['asset' => 'CDB', 'type' => 'fixed_income', 'value' => 50000],
            ['asset' => 'Tesouro', 'type' => 'fixed_income', 'value' => 25000],
        ]);
    }
}
