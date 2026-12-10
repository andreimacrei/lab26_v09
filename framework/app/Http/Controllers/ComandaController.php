<?php
declare(strict_types=1);

namespace SpalatorieCovoare\Framework\Http\Controllers;

use Illuminate\Http\JsonResponse;
use SpalatorieCovoare\Domain\ComandaCovoare;
use SpalatorieCovoare\Framework\Http\Requests\ComandaRequest;

final class ComandaController
{
    public function __invoke(ComandaRequest $request, ComandaCovoare $comanda): JsonResponse
    {
        $data = $request->validated();
        return response()->json(['metriPatrati' => $data['metriPatrati'], 'laDomiciliu' => $data['laDomiciliu'], 'cost' => $comanda->cost($data['metriPatrati'], $data['laDomiciliu'])], 201);
    }
}
