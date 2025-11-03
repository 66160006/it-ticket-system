<!-- resources/views/home.blade.php -->
@extends('layouts.app')

@section('content')
<div class="container">
    <div class="jumbotron text-center">
        <h1>Welcome to the IT Support Ticket System</h1>
        <p>This is the home page of the support system.</p>
        <p>Start by creating a new ticket or checking your existing ones.</p>

        <a href="{{ route('tickets.create') }}" class="btn btn-primary btn-lg">Create New Ticket</a>
    </div>
</div>
@endsection
