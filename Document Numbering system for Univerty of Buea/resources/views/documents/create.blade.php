@extends('layouts.app')
@section('content')
<div class="bg-white p-6 rounded-lg shadow">
    <h1 class="text-2xl font-semibold mb-4">Create Document</h1>
    <form action="{{ url('/documents')}}" method="POST">
        @csrf
        <div class="mb-4">
            <label for="title" class="block text-gray-700">Title</label>
            <input type="text" name="title" id="title" class="w-full p-2 border border-gray-300 rounded mt-1">
        </div>
        <div class="mb-4">
            <label for="department_id" class="block text-gray-700">Department</label>
            <select name="department_id" id="department_id" class="w-full p-2 border border-gray-300 rounded mt-1">
                @foreach ($departments as $department)
                    <option value="{{ $department->id}}">{{ $department->name}}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-4">
            <label for="content" class="block text-gray-700">Content</label>
            <textarea name="content" id="content" class="w-full p-2 border border-gray-300 rounded mt-1"></textarea>
        </div>
        <button type="submit" class="bg-blue-500 text-white py-2 px-4 rounded">Create</button>
    </form>
</div>
@endsection