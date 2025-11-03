<!-- resources/views/tickets/show.blade.php -->

@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Ticket #{{ $ticket->id }}</h1>

    <div class="card mt-4">
        <div class="card-header">
            <h3>{{ $ticket->title }}</h3>
            <span class="badge badge-{{ $ticket->priority }}">{{ ucfirst($ticket->priority) }}</span>
        </div>
        <div class="card-body">
            <p><strong>Description:</strong> {{ $ticket->description }}</p>
            <p><strong>Category:</strong> {{ $ticket->category ? $ticket->category->name : 'Uncategorized' }}</p>
            <p><strong>Created At:</strong> {{ $ticket->created_at }}</p>
        </div>
    </div>

    <!-- แสดงปุ่มกลับไปยังหน้า index หรือแก้ไข ticket -->
    <a href="{{ route('tickets.index') }}" class="btn btn-secondary mt-4">Back to Tickets</a>
</div>
@endsection
