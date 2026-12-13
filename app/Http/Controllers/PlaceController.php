<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Sneakyx\MotisLaravelClient\Facades\Motis;
use Sneakyx\MotisPhpClient\Exception\MotisApiException;
use Sneakyx\MotisPhpClient\Exception\MotisNetworkException;
use Sneakyx\MotisPhpClient\Model\GeocodeMatch;

class PlaceController extends Controller
{
    private const MIN_QUERY_LENGTH = 2;

    private const MAX_QUERY_LENGTH = 200;

    private const TYPES = ['STOP', 'ADDRESS', 'PLACE'];

    public function __invoke(Request $request): JsonResponse
    {
        $query = trim((string) $request->query('q', ''));

        if (mb_strlen($query) < self::MIN_QUERY_LENGTH || mb_strlen($query) > self::MAX_QUERY_LENGTH) {
            return response()->json([]);
        }

        try {
            $matches = Motis::client()->geocode(
                $query,
                language: [app()->getLocale()],
                type: self::TYPES,
                numResults: 8,
            );
        } catch (MotisApiException|MotisNetworkException $exception) {
            report($exception);

            return response()->json([]);
        }

        return response()->json(array_map(
            function (GeocodeMatch $match): array {
                $areas = $match->getAreas() ?? [];
                $area = null;

                foreach ($areas as $candidate) {
                    if ($candidate->getDefault()) {
                        $area = $candidate;
                        break;
                    }
                }

                return [
                    'name' => $match->getName(),
                    'id' => $match->getId(),
                    'type' => $match->getType(),
                    'lat' => $match->getLat(),
                    'lon' => $match->getLon(),
                    'area' => ($area ?? $areas[0] ?? null)?->getName(),
                ];
            },
            $matches,
        ));
    }
}
