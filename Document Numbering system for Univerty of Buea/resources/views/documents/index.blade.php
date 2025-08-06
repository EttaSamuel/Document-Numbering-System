@extends('layouts.app')

@section('content')
<div class="bg-white p-6 rounded-lg shadow">
    <h1 class="text-2xl font-semibold mb-4">Documents</h1>
    <table class="min-w-full bg-white">
        <thead>
            <tr>
                <th class="py-2 px-4 border-b border-gray-200">Reference Number</th>
                <th class="py-2 px-4 border-b border-gray-200">Title</th>
                <th class="py-2 px-4 border-b border-gray-200">Department</th>
                <th class="py-2 px-4 border-b border-gray-200">Created At</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($documents as $document)
              <tr>
                <td class="py-2 px-4 border-b border-gray-200">{{ $document->reference_number}}</td> 
                <td class="py-2 px-4 border-b border-gray-200">{{ $document->title}}</td>
                <td class="py-2 px-4 border-b border-gray-200">{{ $document->department->name}}</td>
                <td class="py-2 px-4 border-b border-gray-200">{{ $document->created_at}}</td>
              </tr>  
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-9 ml-6">
    <a href="{{ url('/documents/create')}}" class="bg-blue-500 text-white py-2 px-4 rounded">Create Document</a>
</div>
@endsection