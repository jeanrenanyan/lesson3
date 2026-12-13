<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CastleResource;
use App\Models\Castle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CastleController extends Controller
{
    public function index(Request $request)
    {
        $request->user()->loadMissing('friends:id');

        return CastleResource::collection(
            Castle::with('user')->latest()->get()
        );
    }

    public function show(Request $request, Castle $castle)
    {
        $request->user()->loadMissing('friends:id');
        $castle->load('user');

        return new CastleResource($castle);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string'],
            'description' => ['required', 'string', 'min:10', 'max:200'],
            'type' => ['required', 'string'],
            'full_description' => ['required', 'string', 'min:10', 'max:500'],
            'image' => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        $request->user()->loadMissing('friends:id');
        $validated['image'] = $validated['image']->store('', 'public');

        $castle = $request->user()->castles()->create($validated);
        $castle->load('user');

        return (new CastleResource($castle))
            ->response()
            ->setStatusCode(201);
    }

    public function update(Request $request, Castle $castle)
    {
        Gate::authorize('update-castle', $castle);

        $validated = $request->validate([
            'name' => ['required', 'string'],
            'description' => ['required', 'string', 'min:10', 'max:200'],
            'type' => ['required', 'string'],
            'full_description' => ['required', 'string', 'min:10', 'max:500'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        $request->user()->loadMissing('friends:id');

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('', 'public');
        } else {
            unset($validated['image']);
        }

        $castle->update($validated);
        $castle->load('user');

        return new CastleResource($castle);
    }
}
