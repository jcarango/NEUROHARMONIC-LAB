<div class="bg-white rounded-lg shadow-lg p-6 px-10 w-[90%] max-w-6xl mx-auto">
    <!-- Encabezado -->
    <div class="border-b pb-4 mb-4">
        <h3 class="text-xl font-semibold text-gray-800">Ejecutando Terapia</h3>
    </div>

    <!-- Información de la terapia -->
    <div class="space-y-2">
        <p class="text-gray-700">
            <strong>Nombre:</strong> {{ $record->name ?? 'Sin nombre disponible' }}
        </p>
        <p class="text-gray-700">
            <strong>Descripción:</strong> {{ $record->description ?? 'Sin descripción disponible' }}
        </p>
    </div>

    <!-- Archivo de audio -->
    @if(isset($record->audio) && $record->audio)
        <div class="w-full">
            <h3 class="text-lg font-bold mb-4">{{ $record->name }}</h3>
            <audio id="therapy-audio" controls class="w-full rounded-lg shadow">
                <source src="{{ asset('storage/' . $record->audio) }}" type="audio/mp3">
                Tu navegador no soporta el elemento de audio.
            </audio>
        </div>

        <div class="mt-6">
            <h4 class="text-md font-semibold mb-2">Secuencia GPIO</h4>
            <div id="gpio-indicators" class="flex flex-wrap gap-4">
                @foreach($gpioSequence as $gpio)
                <div id="gpio-{{ $gpio['id'] }}" class="gpio-status bg-gray-500 text-red-500 text-sm font-medium px-4 py-2 rounded-lg shadow relative">
                    <div class="gpio-name">{{ $gpio['name'] }}</div>
                    <div class="gpio-points flex mt-2" id="points-{{ $gpio['id'] }}">
                        @for ($i = 0; $i < $gpio['duracion']; $i++)
                            <div class="point"></div>
                        @endfor
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    @else
        <p class="text-red-500 mt-4">No hay archivo de audio disponible para esta terapia.</p>
    @endif
</div>

<script id="gpio-data" type="application/json">
    @json($gpioSequence)  <!-- Esta es la secuencia GPIO que pasas al frontend -->
</script>

<link rel="stylesheet" href="{{ asset('css/therapy.css') }}">
<script src="{{ asset('js/therapy.js') }}" defer></script>

<script>
   document.addEventListener('DOMContentLoaded', function () {
       // Obtener la secuencia GPIO desde el script
       const gpioSequence = JSON.parse(document.getElementById('gpio-data').textContent);
       const audioElement = document.getElementById('therapy-audio');
       
       // Enviar la secuencia al backend cuando inicie el audio
       audioElement.addEventListener('play', function() {
           fetch('/api/control-gpio', {
               method: 'POST',
               headers: {
                   'Content-Type': 'application/json',
               },
               body: JSON.stringify({
                   gpio_sequence: gpioSequence,  // Secuencia GPIO
                   audio_url: audioElement.src    // URL del archivo de audio
               })
           })
           .then(response => response.json())
           .then(data => {
               console.log('GPIO control enviado al backend', data);
           })
           .catch(error => {
               console.error('Error al enviar la solicitud', error);
           });
       });
   });
</script>
