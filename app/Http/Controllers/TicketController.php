<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    // Constructor to apply auth middleware for routes that need authentication
    public function __construct()
    {
        $this->middleware('auth');  // ทำให้เฉพาะผู้ใช้ที่ล็อกอินแล้วสามารถใช้ฟังก์ชันนี้ได้
    }

    // Display a listing of the tickets
    public function index()
    {
        // ดึงข้อมูล ticket ทั้งหมดจากฐานข้อมูล
        $tickets = Ticket::latest()->paginate(10);  // แสดงผลแบบแบ่งหน้า

        return view('tickets.index', compact('tickets'));  // ส่งข้อมูลไปยัง view
    }

    // Show the form for creating a new ticket
    public function create()
    {
        $categories = Category::all();  // ดึงข้อมูลประเภท ticket
        return view('tickets.create', compact('categories'));
    }

    // Store a newly created ticket in the database
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'priority' => 'required|in:low,normal,high,urgent',
            'category_id' => 'nullable|exists:categories,id',
        ]);

        $data['user_id'] = Auth::id();  // ใช้ ID ของผู้ใช้ที่ล็อกอินอยู่

        Ticket::create($data);  // สร้าง ticket ใหม่

        return redirect()->route('tickets.index')->with('success', 'Ticket created successfully.');
    }

    // Display the specified ticket
    public function show(Ticket $ticket)
    {
        return view('tickets.show', compact('ticket'));  // แสดงข้อมูลของ ticket
    }

    // Show the form for editing the specified ticket
    public function edit(Ticket $ticket)
    {
        // ตรวจสอบว่าเจ้าของ ticket หรือ admin
        if ($ticket->user_id != Auth::id() && !Auth::user()->is_admin) {
            return redirect()->route('tickets.index')->with('error', 'You do not have permission to edit this ticket.');
        }

        $categories = Category::all();  // ดึงข้อมูลประเภท ticket
        return view('tickets.edit', compact('ticket', 'categories'));
    }

    // Update the specified ticket in the database
    public function update(Request $request, Ticket $ticket)
    {
        // ตรวจสอบว่าเจ้าของ ticket หรือ admin
        if ($ticket->user_id != Auth::id() && !Auth::user()->is_admin) {
            return redirect()->route('tickets.index')->with('error', 'You do not have permission to update this ticket.');
        }

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'priority' => 'required|in:low,normal,high,urgent',
            'category_id' => 'nullable|exists:categories,id',
        ]);

        $ticket->update($data);  // อัพเดตข้อมูลของ ticket

        return redirect()->route('tickets.index')->with('success', 'Ticket updated successfully.');
    }

    // Remove the specified ticket from the database
    public function destroy(Ticket $ticket)
    {
        // ตรวจสอบว่าเจ้าของ ticket หรือ admin
        if ($ticket->user_id != Auth::id() && !Auth::user()->is_admin) {
            return redirect()->route('tickets.index')->with('error', 'You do not have permission to delete this ticket.');
        }

        $ticket->delete();  // ลบ ticket ที่เลือก

        return redirect()->route('tickets.index')->with('success', 'Ticket deleted successfully.');
    }
}
