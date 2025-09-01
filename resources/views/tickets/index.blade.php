@extends('layouts.app')

@section('content')
    <h2>Tickets of {{ Auth::user()->company->name }}</h2>

    <table>
        <thead>
            <tr>
                <th>Title</th>
                <th>Description</th>
                <th>User</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tickets as $ticket)
                <tr>
                    <td>{{ $ticket->title }}</td>
                    <td>{{ $ticket->description }}</td>
                    <td>{{ $ticket->user->name }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
