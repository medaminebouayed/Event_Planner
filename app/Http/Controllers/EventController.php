<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Categorie;
use App\Http\Requests\storeEventRequest;
use App\Http\Requests\updateEventRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $category_id = $request->input('category_id');
        
        $query = Event::with('categorie');

        // Filtering
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('place', 'like', "%{$search}%");
            });
        }

        if ($category_id) {
            $query->where('category_id', $category_id);
        }

        if (Auth()->check() && Auth()->user()->hasRole('admin')) {
            $events = $query->latest()->paginate(10)->withQueryString();
            $categories = Categorie::all();
            return view('admin.events.index', compact('events', 'categories'));
        } else {
            $query->where('status', 'active'); // Filter active events
            $events = $query->latest()->paginate(3)->withQueryString();
            $categories = Categorie::all();
            return view('welcome', compact('events', 'categories'));
        }
    }

    public function home2(Request $request)
    {
         $search = $request->input('search');
        $category_id = $request->input('category_id');
        
        $query = Event::with('categorie');

        // Filtering
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('place', 'like', "%{$search}%");
            });
        }

        if ($category_id) {
            $query->where('category_id', $category_id);
        }

        if (Auth()->check() && Auth()->user()->hasRole('admin')) {
            $events = $query->latest()->paginate(10)->withQueryString();
            $categories = Categorie::all();
            return view('admin.events.index', compact('events', 'categories'));
        } else {
            $query->where('status', 'active'); // Filter active events
            $events = $query->latest()->paginate(3)->withQueryString();
            $categories = Categorie::all();
            return view('homepage-2', compact('events', 'categories'));
        }
    }

    public function home3(Request $request)
    {
                $search = $request->input('search');
        $category_id = $request->input('category_id');
        
        $query = Event::with('categorie');

        // Filtering
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('place', 'like', "%{$search}%");
            });
        }

        if ($category_id) {
            $query->where('category_id', $category_id);
        }

        if (Auth()->check() && Auth()->user()->hasRole('admin')) {
            $events = $query->latest()->paginate(10)->withQueryString();
            $categories = Categorie::all();
            return view('admin.events.index', compact('events', 'categories'));
        } else {
            $query->where('status', 'active'); // Filter active events
            $events = $query->latest()->paginate(3)->withQueryString();
            $categories = Categorie::all();
            return view('homepage-3', compact('events', 'categories'));
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Categorie::all();
        return view('admin.events.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(storeEventRequest $request)
    {
        $validated = $request->validated();
        $validated['created_by'] = Auth::id();
        $validated['is_free'] = $validated['price'] == 0 ? 1 : 0;
        
        // Handle image upload
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('events', 'public');
            $validated['image'] = $imagePath;
        }
        
        Event::create($validated);
        return redirect()->route('admin.events')->with('success', 'Event created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $event = Event::with('categorie')->findOrFail($id);
        
        $recommendations = Event::with('categorie')
            ->where('category_id', $event->category_id)
            ->where('id', '!=', $event->id)
            ->latest()
            ->take(3)
            ->get();
            
        return view('events.event', compact('event', 'recommendations'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $event = Event::findOrFail($id);
        $categories = Categorie::all();
        return view('admin.events.edit', compact('event', 'categories'));
    }

    public function update(updateEventRequest $request, string $id)
    {
        $event = Event::findOrFail($id);
        $validated = $request->validated();
        $validated['is_free'] = $validated['price'] == 0 ? 1 : 0;
        
        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if it exists
            if ($event->image && Storage::disk('public')->exists($event->image)) {
                Storage::disk('public')->delete($event->image);
            }
            $imagePath = $request->file('image')->store('events', 'public');
            $validated['image'] = $imagePath;
        }
        
        $event->update($validated);
        return redirect()->route('admin.events')->with('success', 'Event updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $event = Event::findOrFail($id);
        $event->delete();
        return redirect()->route('admin.events')->with('success', 'Event deleted successfully!');
    }
}
