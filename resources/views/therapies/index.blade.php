@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="text-2xl font-bold mb-4">Lista de Terapias</h1>

    <table class="table-auto w-full">
        <thead>
            <tr>
                <th class="px-4 py-2">Nombre</th>
                <th class="px-4 py-2">Descripción</th>
                <th class="px-4 py-2">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($therapies as $therapy)
                <tr>
                    <td class="border px-4 py-2">{{ $therapy->name }}</td>
                    <td class="border px-4 py-2">{{ $therapy->description }}</td>
                    <td class="border px-4 py-2">
                        <button 
                            class="btn btn-success" 
                            onclick="playAudio('{{ route('therapies.play', $therapy->id) }}')">
                            Reproducir
                        </button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Modal -->
<div id="audio-modal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center">
    <div class="bg-white p-4 rounded shadow-lg w-1/2">
        <h2 id="modal-title" class="text-xl font-bold mb-4"></h2>
        <audio id="modal-audio" class="w-full"></audio>
        <div class="flex gap-4 mt-4">
            <button onclick="audioPlayer.play()" class="btn btn-primary">Play</button>
            <button onclick="pauseAudio()" class="btn btn-warning">Pause</button>
            <button onclick="stopAudio()" class="btn btn-danger">Stop</button>
        </div>
        <button onclick="closeModal()" class="btn btn-secondary mt-4">Cerrar</button>
    </div>
</div>

<script>
    let audioPlayer; // Variable global para manejar el reproductor de audio

    function playAudio(url) {
        fetch(url)
            .then(response => response.json())
            .then(data => {
                // Asignar el nombre de la terapia al modal
                document.getElementById('modal-title').textContent = data.therapyName;

                // Configurar el reproductor de audio
                audioPlayer = document.getElementById('modal-audio');
                audioPlayer.src = data.audioUrl;

                // Reproducir el audio
                audioPlayer.load();
                audioPlayer.play();

                // Mostrar la modal
                document.getElementById('audio-modal').classList.remove('hidden');
            })
            .catch(error => {
                console.error('Error al cargar el audio:', error);
                alert('No se pudo cargar el audio. Verifica la consola para más detalles.');
            });
    }

    function pauseAudio() {
        if (audioPlayer) {
            audioPlayer.pause();
        }
    }

    function stopAudio() {
        if (audioPlayer) {
            audioPlayer.pause();
            audioPlayer.currentTime = 0; // Reinicia el audio
        }
    }

    function closeModal() {
        stopAudio(); // Detener el audio al cerrar
        document.getElementById('audio-modal').classList.add('hidden');
    }
</script>

@endsection
