<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EventController extends Controller
{
    // GET /api/events
    public function index(): JsonResponse
    {
        return response()->json(Event::all());
    }

    // GET /api/events/{id}
    public function show(int $id): JsonResponse
    {
        return response()->json(Event::findOrFail($id));
    }

    // POST /api/events
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'required|string',
            'start_date'  => 'required|date',
            'location'    => 'required|string|max:255',
        ]);

        $event = Event::create($data);

        return response()->json($event, 201);
    }

    // PUT /api/events/{id}
    public function update(Request $request, int $id): JsonResponse
    {
        $event = Event::findOrFail($id);

        $data = $request->validate([
            'name'        => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'start_date'  => 'sometimes|date',
            'location'    => 'sometimes|string|max:255',
        ]);

        $event->update($data);

        return response()->json($event);
    }

    // DELETE /api/events/{id}
    public function destroy(int $id): JsonResponse
    {
        Event::findOrFail($id)->delete();

        return response()->json(['message' => 'Event deleted successfully.']);
    }
}