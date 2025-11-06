document.addEventListener('DOMContentLoaded', function() {
    const audioElement = document.getElementById('therapy-audio');
    const gpioIndicators = @json($gpioSequence); // Aquí están las secuencias GPIO del backend
    
    const gpioStatuses = {};

    gpioIndicators.forEach(gpio => {
        const gpioElement = document.getElementById(`gpio-${gpio.id}`);
        if (!gpioElement) return;

        gpioStatuses[gpio.id] = {
            element: gpioElement,
            start: gpio.inicio,  // Tiempo de inicio en segundos
            duration: gpio.duracion,  // Duración en segundos
            state: 'off'
        };
    });

    // Función para actualizar el estado de los GPIOs según el tiempo de audio
    function updateGpioStatus() {
        const currentTime = audioElement.currentTime;

        gpioIndicators.forEach(gpio => {
            const gpioStatus = gpioStatuses[gpio.id];

            if (!gpioStatus) return;

            const isActive = currentTime >= gpioStatus.start && currentTime < gpioStatus.start + gpioStatus.duration;

            if (isActive && gpioStatus.state === 'off') {
                gpioStatus.state = 'on';
                gpioStatus.element.classList.add('bg-green-500');
                gpioStatus.element.classList.remove('bg-red-500');
            } else if (!isActive && gpioStatus.state === 'on') {
                gpioStatus.state = 'off';
                gpioStatus.element.classList.remove('bg-green-500');
                gpioStatus.element.classList.add('bg-red-500');
            }
        });
    }

    // Evento para actualizar el estado de los GPIO cada vez que el audio se actualiza
    audioElement.addEventListener('timeupdate', updateGpioStatus);

    // Reproducir el audio al cargar la página
    audioElement.play();
});
