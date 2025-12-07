<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CarController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = Car::query();

        if ($request->has('model_id')) {
            $query->whereHas('carModel', function ($q) use ($request) {
                $q->where('id', $request->get('model_id'));
            });
        }

        if ($request->has('comfort_id')) {
            $query->whereHas('carModel.comfortCategory', function ($q) use ($request) {
                $q->where('id', $request->get('comfort_id'));
            });
        }

        $userComfortLevelIds = $user->position?->categories()->pluck('comfort_categories.id')->toArray() ?? [];
      

        $query->whereHas('carModel.comfortCategory', function ($q) use ($userComfortLevelIds) {
            $q->whereIn('id', $userComfortLevelIds);
        });

        $query->whereDoesntHave('reservations', function ($q) {
            $currentDate = Carbon::now();
            $q->where('end_time', '>', $currentDate);
        });

        return response()->json($query->get());
    }
}
