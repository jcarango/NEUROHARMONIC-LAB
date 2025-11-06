import RPi.GPIO as GPIO
import sys
import json
import time

# Configuración inicial de GPIO
GPIO.setmode(GPIO.BCM)  # Usar la numeración BCM
GPIO.setwarnings(False)

# Obtener la secuencia GPIO desde el argumento
gpio_sequence = json.loads(sys.argv[1])  # Recibir el JSON desde el frontend

# Configurar los pines GPIO según la secuencia
for gpio in gpio_sequence:
    pin_number = gpio['pin_number']
    GPIO.setup(pin_number, GPIO.OUT)  # Configurar cada pin como salida

# Función para controlar los pines GPIO según la secuencia de inicio y duración
def control_gpio():
    for gpio in gpio_sequence:
        pin_number = gpio['pin_number']
        start_time = gpio['inicio']  # Tiempo de inicio en segundos
        duration = gpio['duracion']  # Duración en segundos

        # Encender el GPIO cuando llega el tiempo de inicio
        print(f"Encendiendo GPIO {pin_number} a {start_time} segundos.")
        GPIO.output(pin_number, GPIO.HIGH)  # Encender el pin

        # Esperar hasta el final de la duración
        time.sleep(duration)

        # Apagar el GPIO después de la duración
        print(f"Apagando GPIO {pin_number} después de {duration} segundos.")
        GPIO.output(pin_number, GPIO.LOW)  # Apagar el pin

# Ejecutar el control de los GPIOs
control_gpio()

# Limpiar la configuración de GPIO al final del script
GPIO.cleanup()
