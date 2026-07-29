<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Client;
use App\Models\Employee;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = Ticket::with('client', 'employee')->latest()->paginate(10);
        return view('tickets.index', compact('tickets'));
    }

    public function create()
    {
        $clients = Client::where('status', 'active')->get();
        $employees = Employee::all();
        return view('tickets.create', compact('clients', 'employees'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'ticket_number' => 'required|unique:tickets',
            'client_id' => 'required|exists:clients,id',
            'description' => 'required',
            'employee_id' => 'nullable|exists:employees,id',
            'report_date' => 'required|date',
            'status' => 'required|in:open,in_progress,resolved',
        ]);

        Ticket::create($validated);

        return redirect()->route('tickets.index')->with('success', 'Ticket created successfully.');
    }

    public function show(Ticket $ticket)
    {
        return view('tickets.show', compact('ticket'));
    }

    public function edit(Ticket $ticket)
    {
        $clients = Client::where('status', 'active')->get();
        $employees = Employee::all();
        return view('tickets.edit', compact('ticket', 'clients', 'employees'));
    }

    public function update(Request $request, Ticket $ticket)
    {
        $validated = $request->validate([
            'ticket_number' => 'required|unique:tickets,ticket_number,' . $ticket->id,
            'client_id' => 'required|exists:clients,id',
            'description' => 'required',
            'employee_id' => 'nullable|exists:employees,id',
            'report_date' => 'required|date',
            'status' => 'required|in:open,in_progress,resolved',
        ]);

        $ticket->update($validated);

        return redirect()->route('tickets.index')->with('success', 'Ticket updated successfully.');
    }

    public function destroy(Ticket $ticket)
    {
        $ticket->delete();

        return redirect()->route('tickets.index')->with('success', 'Ticket deleted successfully.');
    }
}
