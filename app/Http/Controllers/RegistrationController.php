<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Registration;
use App\Models\Event;
use App\Http\Requests\storeRegistrationRequest;
use Illuminate\Support\Facades\Auth;

class RegistrationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $query = Registration::with(['user', 'event.categorie']);

        if (Auth::user()->hasRole('admin')) {
            $query->when($search, function ($q) use ($search) {
                $q->whereHas('user', function ($qu) use ($search) {
                    $qu->where('name', 'like', "%{$search}%")
                       ->orWhere('email', 'like', "%{$search}%");
                })->orWhereHas('event', function ($qe) use ($search) {
                    $qe->where('title', 'like', "%{$search}%");
                });
            });
            $registrations = $query->latest()->paginate(10)->withQueryString();
            return view('admin.registrations.index', compact('registrations'));
        } else {
            $query->where('user_id', Auth::id())
                  ->when($search, function ($q) use ($search) {
                      $q->whereHas('event', function ($qe) use ($search) {
                          $qe->where('title', 'like', "%{$search}%");
                      });
                  });
            $registrations = $query->latest()->paginate(6)->withQueryString();
            return view('registrations.index', compact('registrations'));
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(storeRegistrationRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = Auth::id();

        if (Auth::user()->hasRole('admin')) {
            return redirect()->back()->with('error', 'Administrators cannot register for events.');
        }

        $existingRegistration = Registration::where('user_id', Auth::id())
            ->where('event_id', $data['event_id'])
            ->get();

        if ($existingRegistration->isNotEmpty()) {
            return redirect()->back()->with('error', 'You are already registered for this event.');
        }

        $event = Event::find($data['event_id']);
        if (!$event || $event->capacity <= 0) {
            return redirect()->back()->with('error', 'This event is fully booked.');
        }

        Registration::create($data);
        
        // Decrement capacity
        $event = Event::find($data['event_id']);
        if ($event) {
            $event->decrement('capacity');
        }

        return redirect()->back()->with('success', 'Registration successful!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $registration = Registration::find($id);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(updateRegistrationRequest $request, string $id)
    {
        $registration = Registration::find($id);
        $registration->update($request->validated());
        return redirect()->back()->with('success', 'Registration updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $registration = Registration::findOrFail($id);
        
        // Authorization: Admin can delete any, user can only delete their own
        if (Auth::user()->hasRole('admin') || $registration->user_id === Auth::id()) {
            $registration->delete();
            
            // Increment capacity
            $event = Event::find($registration->event_id);
            if ($event) {
                $event->increment('capacity');
            }

            return redirect()->back()->with('success', 'Registration cancelled successfully.');
        }

        return redirect()->back()->with('error', 'Unauthorized action.');
    }
}
