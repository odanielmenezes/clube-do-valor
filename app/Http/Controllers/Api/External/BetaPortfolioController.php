<?php

namespace App\Http\Controllers\Api\External;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class BetaPortfolioController extends Controller
{
    public function show(int $id): JsonResponse
    {
        sleep(2);

        if (random_int(1, 10) === 1) {
            return response()->json([
                'message' => 'Temporary broker failure',
            ], 500);
        }

        return response()->json([
            ['asset' => 'Acoes', 'type' => 'variable_income', 'value' => 30000],
            ['asset' => 'FIIs', 'type' => 'variable_income', 'value' => 20000],
        ]);
    }
}
