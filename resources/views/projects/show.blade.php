@extends('layouts.app')
@section('content')

<div class="max-w-4xl mx-auto p-6">
  <div class="bg-white rounded-xl shadow p-6">
    <h1 class="text-2xl font-bold mb-2">{{ $project->title }}</h1>
    <p class="text-gray-600 mb-4">{{ $project->location }}</p>

    <div class="mb-4">
      <span class="px-3 py-1 rounded-full text-sm bg-gray-100">
        Status: <b>{{ $project->status }}</b>
      </span>
    </div>

    <p class="text-gray-800 whitespace-pre-line">{{ $project->description }}</p>

    @if($project->image)
      <img src="{{ asset('storage/'.$project->image) }}" class="mt-6 rounded-lg w-full max-h-[420px] object-cover">
    @endif
  </div>
</div>

@endsection