<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

class AdminTicketController extends Controller
{
    public function index(Request $request)
    {
        $tickets = Ticket::with('event')
            ->when($request->search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhereHas('event', function ($eventQuery) use ($search) {
                        $eventQuery->where('title', 'like', "%{$search}%");
                    });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.tickets.index', compact('tickets'));
    }

    public function create()
    {
        $events = Event::orderBy('title')->get();

        return view('admin.tickets.create', compact('events'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'event_id' => ['required', 'exists:events,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'quota' => ['required', 'integer', 'min:1'],
        ]);

        $validated['sold'] = 0;

        Ticket::create($validated);

        return redirect()
            ->route('admin.tickets.index')
            ->with('success', 'Tiket berhasil ditambahkan.');
    }

    public function edit(Ticket $ticket)
    {
        $events = Event::orderBy('title')->get();

        return view('admin.tickets.edit', compact('ticket', 'events'));
    }

    public function update(Request $request, Ticket $ticket)
    {
        $validated = $request->validate([
            'event_id' => ['required', 'exists:events,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'quota' => [
                'required',
                'integer',
                'min:' . max(1, (int) $ticket->sold),
            ],
        ]);

        $ticket->update($validated);

        return redirect()
            ->route('admin.tickets.index')
            ->with('success', 'Tiket berhasil diperbarui.');
    }

    public function destroy(Ticket $ticket)
    {
        if ($ticket->registrations()->exists()) {
            return redirect()
                ->route('admin.tickets.index')
                ->with('error', 'Tiket tidak dapat dihapus karena sudah memiliki data pendaftaran peserta.');
        }

        try {
            $ticket->delete();
        } catch (QueryException $exception) {
            return redirect()
                ->route('admin.tickets.index')
                ->with('error', 'Tiket gagal dihapus karena masih memiliki data terkait.');
        }

        return redirect()
            ->route('admin.tickets.index')
            ->with('success', 'Tiket berhasil dihapus.');
    }
}
