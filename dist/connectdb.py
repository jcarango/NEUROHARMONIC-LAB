import mysql.connector
import sys
from doTherapy import doTherapy

# Conexión a la base de datos MySQL
def get_database():
    connection = mysql.connector.connect(
        host="127.0.0.1",
        user="root",
        password="Albion21",
        database="kamara"
    )
    return connection

def get_therapy_data(therapy_id):
    # Conexión a la base de datos
    connection = get_database()
    cursor = connection.cursor(dictionary=True)

    # Obtener la terapia por su ID
    cursor.execute("SELECT * FROM therapies WHERE id = %s", (therapy_id,))
    therapy_data = cursor.fetchone()
    
    # Obtener las secuencias de GPIO asociadas a esta terapia
    cursor.execute("""
        SELECT tg.inicio, tg.duracion, g.name, g.pin_number
        FROM therapy_gpio tg
        JOIN gpios g ON tg.gpio_id = g.id
        WHERE tg.therapy_id = %s
    """, (therapy_id,))
    
    gpio_sequence = cursor.fetchall()
    
    # Cerrar la conexión
    cursor.close()
    connection.close()

    return therapy_data, gpio_sequence

if __name__ == "__main__":
    # Obtenemos el ID de la terapia pasado como argumento
    therapy_id = int(sys.argv[1])

    # Obtener los datos de la terapia y las secuencias de GPIO
    therapy_data, gpio_sequence = get_therapy_data(therapy_id)

    # Imprimir los datos obtenidos para debug
    print(f"Terapia: {therapy_data['name']}")
    print(f"Descripción: {therapy_data['description']}")
    print(f"Audio: {therapy_data['audio']}")
    
    # Imprimir las secuencias de GPIO
    print("Secuencias GPIO:")
    for gpio in gpio_sequence:
        print(f"GPIO: {gpio['name']} (Pin {gpio['pin_number']}), Inicio: {gpio['inicio']}, Duración: {gpio['duracion']}")

    # Llamar a la función que ejecutará la terapia (modifica según sea necesario)
    x = doTherapy(therapy_data["name"], "raspberry_serial_here", therapy_data["id"], therapy_data["description"], gpio_sequence, therapy_data["audio"][1:])
    x.start()
