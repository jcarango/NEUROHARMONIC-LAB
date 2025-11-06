@extends('filament::layouts.app')

@section('content')
    <div class="flex flex-col space-y-6">
        <!-- Título de la página -->
        <h1 class="text-2xl font-semibold text-gray-900">Reproduciendo Terapia: {{ $therapy->name }}</h1>

        <!-- Descripción de la Terapia -->
        <p class="text-gray-700">{{ $therapy->description }}</p>

        <!-- Reproductor de audio -->
        <div class="bg-white p-4 rounded-lg shadow">
            <audio controls class="w-full">
                <source src="{{ asset('storage/'.$therapy->audio) }}" type="audio/ogg">
                Tu navegador no soporta el elemento de audio.
            </audio>
        </div>

        <!-- Botón de regreso -->
        <div class="mt-4">
            <a href="{{ route('admin.therapies.index') }}" class="inline-block px-4 py-2 text-white bg-blue-500 hover:bg-blue-600 rounded-lg">
                Volver
            </a>
        </div>
    </div>
@endsection
