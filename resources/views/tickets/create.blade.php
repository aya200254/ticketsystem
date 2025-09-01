@extends('layouts.app')

@section('title', 'Create Ticket')

@section('content')
<div class="card shadow-lg rounded-4">
    <div class="card-header bg-primary text-white">
        <h4 class="mb-0">Create New Ticket</h4>
    </div>
    <div class="card-body">
        {{-- Errors --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Form --}}
        <form action="{{ route('tickets.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="title" class="form-label">Ticket Title</label>
                <input type="text" name="title" id="title" 
                       class="form-control" placeholder="Enter ticket title" required>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Ticket Description</label>
                <textarea name="description" id="description" rows="4" 
                          class="form-control" placeholder="Enter ticket details" required></textarea>
            </div>

            <button type="submit" class="btn btn-success">Save Ticket</button>
            <a href="{{ route('tickets.index') }}" class="btn btn-secondary">Back</a>
        </form>
        @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
        <strong>✅ Success!</strong> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

    </div>
</div>
@endsection
