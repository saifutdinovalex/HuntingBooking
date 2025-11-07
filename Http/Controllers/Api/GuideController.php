<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\GuideResource;
use App\Models\Guide;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class GuideController extends Controller
{
    public function index(Request $request): ResourceCollection
    {
        $validated = $request->validate([
            'min_experience' => 'sometimes|nullable|integer|min:0|max:50',
            'max_experience' => 'sometimes|nullable|integer|min:0|max:50',
            'search' => 'sometimes|nullable|string|max:255',
            'per_page' => 'sometimes|integer|min:1|max:100',
        ]);

        $query = Guide::active();

        if (isset($validated['min_experience']) && $validated['min_experience'] !== null) {
            $query->withMinExperience((int) $validated['min_experience']);
        }

        if (isset($validated['max_experience']) && $validated['max_experience'] !== null) {
            $query->withMaxExperience((int) $validated['max_experience']);
        }

        if (isset($validated['search']) && $validated['search'] !== null) {
            $query->where('name', 'like', '%' . $validated['search'] . '%');
        }

        $perPage = $validated['per_page'] ?? 15;
        
        $guides = $query->orderBy('experience_years', 'desc')
                       ->orderBy('name')
                       ->paginate($perPage);

        return GuideResource::collection($guides);
    }
}