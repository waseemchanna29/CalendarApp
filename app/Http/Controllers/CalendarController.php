<?php

namespace App\Http\Controllers;

use App\Services\GoogleCalendarService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Exception;

class CalendarController extends Controller
{
    protected $calendarService;

    /**
     * Display the calendar events page
     */
    public function index()
    {
        try {
            $user = auth()->user();
            
            // Check if user has calendar access
            if (!$user->google_access_token) {
                return redirect()->route('dashboard')
                    ->with('error', 'Please reconnect your Google account to access calendar features.');
            }

            $this->calendarService = new GoogleCalendarService($user);
            $events = $this->calendarService->listEvents(10);
            
            return view('calendar.index', compact('events'));
            
        } catch (Exception $e) {
            Log::error('Calendar Index Error: ' . $e->getMessage());
            return view('calendar.index', ['events' => []])
                ->with('error', 'Failed to fetch events. Please try reconnecting your Google account.');
        }
    }

    /**
     * Store a new calendar event
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'summary' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'start_datetime' => 'required|date|after:now',
            'end_datetime' => 'required|date|after:start_datetime',
            'location' => 'nullable|string|max:255',
            'attendees' => 'nullable|string', // Comma-separated emails
        ]);

        try {
            $user = auth()->user();
            $this->calendarService = new GoogleCalendarService($user);

            // Parse attendees if provided
            $attendees = [];
            if (!empty($validated['attendees'])) {
                $emails = array_map('trim', explode(',', $validated['attendees']));
                foreach ($emails as $email) {
                    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        $attendees[] = ['email' => $email];
                    }
                }
            }

            $event = $this->calendarService->createEvent(
                $validated['summary'],
                $validated['description'] ?? '',
                $validated['start_datetime'],
                $validated['end_datetime'],
                $validated['location'] ?? null,
                $attendees
            );

            return redirect()->route('calendar.index')
                ->with('success', 'Event created successfully in your Google Calendar!');
                
        } catch (Exception $e) {
            Log::error('Create Event Error: ' . $e->getMessage());
            return back()
                ->withInput()
                ->with('error', 'Failed to create event: ' . $e->getMessage());
        }
    }

    /**
     * Delete a calendar event
     */
    public function destroy($eventId)
    {
        try {
            $user = auth()->user();
            $this->calendarService = new GoogleCalendarService($user);
            
            $this->calendarService->deleteEvent($eventId);
            
            return redirect()->route('calendar.index')
                ->with('success', 'Event deleted successfully!');
                
        } catch (Exception $e) {
            Log::error('Delete Event Error: ' . $e->getMessage());
            return back()->with('error', 'Failed to delete event: ' . $e->getMessage());
        }
    }

    /**
     * Show edit form for an event
     */
    public function edit($eventId)
    {
        try {
            $user = auth()->user();
            $this->calendarService = new GoogleCalendarService($user);
            
            $event = $this->calendarService->getEvent($eventId);
            
            return view('calendar.edit', compact('event'));
            
        } catch (Exception $e) {
            Log::error('Edit Event Error: ' . $e->getMessage());
            return redirect()->route('calendar.index')
                ->with('error', 'Failed to fetch event details.');
        }
    }

    /**
     * Update a calendar event
     */
    public function update(Request $request, $eventId)
    {
        $validated = $request->validate([
            'summary' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'start_datetime' => 'required|date',
            'end_datetime' => 'required|date|after:start_datetime',
            'location' => 'nullable|string|max:255',
        ]);

        try {
            $user = auth()->user();
            $this->calendarService = new GoogleCalendarService($user);

            $event = $this->calendarService->updateEvent(
                $eventId,
                $validated['summary'],
                $validated['description'] ?? '',
                $validated['start_datetime'],
                $validated['end_datetime'],
                $validated['location'] ?? null
            );

            return redirect()->route('calendar.index')
                ->with('success', 'Event updated successfully!');
                
        } catch (Exception $e) {
            Log::error('Update Event Error: ' . $e->getMessage());
            return back()
                ->withInput()
                ->with('error', 'Failed to update event: ' . $e->getMessage());
        }
    }
}