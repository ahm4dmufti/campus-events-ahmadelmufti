<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEventRequest;
use App\Http\Requests\UpdateEventRequest;
use App\Models\Category;
use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    /**
     * List events, nearest date first, optionally for one category.
     */
    public function index(Request $request)
    {
        // 0 when no category was chosen
        $categoryId = $request->integer('category_id');

        $events = Event::with('category')
            ->when($categoryId, fn ($query) => $query->where('category_id', $categoryId))
            ->orderBy('event_date')
            ->get();

        return view('events.index', [
            'events' => $events,
            'categories' => Category::orderBy('name')->get(),
            'categoryId' => $categoryId,
        ]);
    }

    /**
     * Show the empty form for a new event.
     */
    public function create()
    {
        return view('events.create', [
            'event' => new Event,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    /**
     * Save a new event.
     */
    public function store(StoreEventRequest $request)
    {
        Event::create($request->validated());

        return redirect()->route('events.index')->with('success', 'Event added.');
    }

    /**
     * Show one event.
     */
    public function show(Event $event)
    {
        return view('events.show', ['event' => $event]);
    }

    /**
     * Show the form filled with an event's data.
     */
    public function edit(Event $event)
    {
        return view('events.edit', [
            'event' => $event,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    /**
     * Save the changes to an event.
     */
    public function update(UpdateEventRequest $request, Event $event)
    {
        $event->update($request->validated());

        return redirect()->route('events.index')->with('success', 'Event updated.');
    }

    /**
     * Delete an event.
     */
    public function destroy(Event $event)
    {
        $event->delete();

        return redirect()->route('events.index')->with('success', 'Event deleted.');
    }
}
