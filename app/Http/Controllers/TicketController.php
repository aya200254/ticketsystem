<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    /**
     * Display a listing of the resource.
     */

       // عرض جميع التذاكر
    public function index()
    {

        $tickets = Ticket::all();
        return Ticket::all(); 
         $tickets = Ticket::where('company_id', Auth::user()->company_id)->get();
        return view('tickets.index', compact('tickets'));
    }

    // عرض فورم إنشاء
    public function create()
    {
        return view('tickets.create');
    }

    // حفظ تذكرة جديدة
 public function store(Request $request)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'required|string',
    ]);

    Ticket::create($request->all());

    return redirect()->route('tickets.create')
                     ->with('success', 'Ticket created successfully!');
}

    // عرض تفاصيل التذكرة
    public function show(Ticket $ticket)
    {
        return view('tickets.show', compact('ticket'));
    }

    // عرض فورم تعديل
    public function edit(Ticket $ticket)
    {
        return view('tickets.edit', compact('ticket'));
    }

    // تحديث التذكرة
    public function update(Request $request, Ticket $ticket)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'status' => 'required|in:open,in_progress,closed'
        ]);

        $ticket->update($request->all());

        return redirect()->route('tickets.index')->with('success', 'Ticket Updated Successfully!');
    }

    // حذف تذكرة
    public function destroy(Ticket $ticket)
    {
        $ticket->delete();
        return redirect()->route('tickets.index')->with('success', 'Ticket Deleted Successfully!');
    }
}

