<?php
namespace App\Services;

use Google_Client;
use Google_Service_Calendar;
use Google_Service_Calendar_Event;
use Google_Service_Calendar_EventDateTime;
use Google_Service_Calendar_EventAttendee;
use App\Models\User;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\Log;

class GoogleCalendarService
{
    protected $client;
    protected $service;
    protected $user;

    /**
     * Initialize Google Calendar Service
     */
    public function __construct(User $user)
    {
        $this->user = $user;
        $this->initializeClient();
    }

    /**
     * Initialize Google Client
     */
    protected function initializeClient()
    {
        $this->client = new Google_Client();
        $this->client->setClientId(config('services.google.client_id'));
        $this->client->setClientSecret(config('services.google.client_secret'));
        $this->client->setRedirectUri(config('services.google.redirect'));
        
        // Set the access token
        if ($this->user->google_access_token) {
            $this->client->setAccessToken($this->user->google_access_token);
        }

        // Check if token is expired and refresh if needed
        if ($this->client->isAccessTokenExpired()) {
            $this->refreshAccessToken();
        }

        $this->service = new Google_Service_Calendar($this->client);
    }

    /**
     * Refresh the access token
     */
    protected function refreshAccessToken()
    {
        if (!$this->user->google_refresh_token) {
            throw new Exception('No refresh token available. Please reconnect your Google account.');
        }

        try {
            $newToken = $this->client->fetchAccessTokenWithRefreshToken($this->user->google_refresh_token);
            
            if (isset($newToken['error'])) {
                throw new Exception('Failed to refresh token: ' . $newToken['error_description']);
            }
            
            // Update user's access token
            $this->user->update([
                'google_access_token' => $newToken['access_token'],
                'google_token_expires_at' => now()->addSeconds($newToken['expires_in']),
            ]);
            
            $this->client->setAccessToken($newToken['access_token']);
            
            Log::info('Access token refreshed for user: ' . $this->user->id);
            
        } catch (Exception $e) {
            Log::error('Token refresh failed: ' . $e->getMessage());
            throw new Exception('Failed to refresh access token. Please reconnect your Google account.');
        }
    }

    /**
     * Create a new calendar event
     */
    public function createEvent(
        string $summary, 
        string $description = '', 
        string $startDateTime, 
        string $endDateTime, 
        ?string $location = null,
        array $attendees = [],
        string $timeZone = 'Asia/Karachi'
    ) {
        $event = new Google_Service_Calendar_Event([
            'summary' => $summary,
            'description' => $description,
            'start' => [
                'dateTime' => Carbon::parse($startDateTime)->toRfc3339String(),
                'timeZone' => $timeZone,
            ],
            'end' => [
                'dateTime' => Carbon::parse($endDateTime)->toRfc3339String(),
                'timeZone' => $timeZone,
            ],
        ]);

        // Add location if provided
        if ($location) {
            $event->setLocation($location);
        }

        // Add attendees if provided
        if (!empty($attendees)) {
            $attendeeObjects = [];
            foreach ($attendees as $attendee) {
                $attendeeObject = new Google_Service_Calendar_EventAttendee();
                $attendeeObject->setEmail($attendee['email']);
                $attendeeObjects[] = $attendeeObject;
            }
            $event->setAttendees($attendeeObjects);
        }

        // Set reminders
        $reminders = new \Google_Service_Calendar_EventReminders();
        $reminders->setUseDefault(false);
        
        $reminderOverrides = [];
        
        // Email reminder - 1 day before
        $emailReminder = new \Google_Service_Calendar_EventReminder();
        $emailReminder->setMethod('email');
        $emailReminder->setMinutes(24 * 60);
        $reminderOverrides[] = $emailReminder;
        
        // Popup reminder - 10 minutes before
        $popupReminder = new \Google_Service_Calendar_EventReminder();
        $popupReminder->setMethod('popup');
        $popupReminder->setMinutes(10);
        $reminderOverrides[] = $popupReminder;
        
        $reminders->setOverrides($reminderOverrides);
        $event->setReminders($reminders);

        try {
             $optParams = [
                'sendUpdates' => 'all', // Send emails to all attendees (organizer and attendees)
                // Options: 'all', 'externalOnly', 'none'
            ];
            $createdEvent = $this->service->events->insert('primary', $event, $optParams);
            Log::info('Event created successfully', [
                'user_id' => $this->user->id,
                'event_id' => $createdEvent->getId(),
                'attendees_count' => count($attendees)
            ]);
            
            return $createdEvent;
        } catch (Exception $e) {
            Log::error('Event creation failed: ' . $e->getMessage());
            throw new Exception('Failed to create event: ' . $e->getMessage());
        }
    }

    /**
     * List upcoming calendar events
     */
    public function listEvents(int $maxResults = 10, ?string $timeMin = null, ?string $timeMax = null)
    {
        $optParams = [
            'maxResults' => $maxResults,
            'orderBy' => 'startTime',
            'singleEvents' => true,
            'timeMin' => $timeMin ?? Carbon::now()->toRfc3339String(),
        ];

        if ($timeMax) {
            $optParams['timeMax'] = $timeMax;
        }

        try {
            $results = $this->service->events->listEvents('primary', $optParams);
            return $results->getItems();
        } catch (Exception $e) {
            Log::error('List events failed: ' . $e->getMessage());
            throw new Exception('Failed to fetch events: ' . $e->getMessage());
        }
    }

    /**
     * Get a specific event
     */
    public function getEvent(string $eventId)
    {
        try {
            return $this->service->events->get('primary', $eventId);
        } catch (Exception $e) {
            Log::error('Get event failed: ' . $e->getMessage());
            throw new Exception('Failed to fetch event: ' . $e->getMessage());
        }
    }

    /**
     * Update an existing event
     */
    public function updateEvent(
        string $eventId,
        string $summary,
        string $description = '',
        string $startDateTime,
        string $endDateTime,
        ?string $location = null,
        string $timeZone = 'Asia/Karachi'
    ) {
        try {
            // Get the existing event
            $event = $this->service->events->get('primary', $eventId);
            
            // Update event properties
            $event->setSummary($summary);
            $event->setDescription($description);
            
            $start = new Google_Service_Calendar_EventDateTime();
            $start->setDateTime(Carbon::parse($startDateTime)->toRfc3339String());
            $start->setTimeZone($timeZone);
            $event->setStart($start);
            
            $end = new Google_Service_Calendar_EventDateTime();
            $end->setDateTime(Carbon::parse($endDateTime)->toRfc3339String());
            $end->setTimeZone($timeZone);
            $event->setEnd($end);
            
            if ($location) {
                $event->setLocation($location);
            }
            
            // Update the event
            $updatedEvent = $this->service->events->update('primary', $eventId, $event);
            
            Log::info('Event updated successfully', [
                'user_id' => $this->user->id,
                'event_id' => $eventId
            ]);
            
            return $updatedEvent;
        } catch (Exception $e) {
            Log::error('Update event failed: ' . $e->getMessage());
            throw new Exception('Failed to update event: ' . $e->getMessage());
        }
    }

    /**
     * Delete a calendar event
     */
    public function deleteEvent(string $eventId)
    {
        try {
            $this->service->events->delete('primary', $eventId);
            
            Log::info('Event deleted successfully', [
                'user_id' => $this->user->id,
                'event_id' => $eventId
            ]);
            
            return true;
        } catch (Exception $e) {
            Log::error('Delete event failed: ' . $e->getMessage());
            throw new Exception('Failed to delete event: ' . $e->getMessage());
        }
    }

    /**
     * Get calendar list
     */
    public function getCalendarList()
    {
        try {
            $calendarList = $this->service->calendarList->listCalendarList();
            return $calendarList->getItems();
        } catch (Exception $e) {
            Log::error('Get calendar list failed: ' . $e->getMessage());
            throw new Exception('Failed to fetch calendar list: ' . $e->getMessage());
        }
    }

    /**
     * Quick add event (using natural language)
     */
    public function quickAddEvent(string $text)
    {
        try {
            $event = $this->service->events->quickAdd('primary', $text);
            
            Log::info('Quick add event created', [
                'user_id' => $this->user->id,
                'event_id' => $event->getId()
            ]);
            
            return $event;
        } catch (Exception $e) {
            Log::error('Quick add event failed: ' . $e->getMessage());
            throw new Exception('Failed to create event: ' . $e->getMessage());
        }
    }
}