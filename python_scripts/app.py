from flask import Flask, request, jsonify

app = Flask(__name__)

# Ruta para recibir el JSON desde Laravel
@app.route('/api/send-data', methods=['POST'])
def handle_data():
    data = request.json
    print("Datos recibidos:", data)
    
    # Aquí puedes procesar el JSON y ejecutar la lógica de los GPIO
    response = {
        'message': 'Datos procesados exitosamente',
        'received_data': data
    }
    return jsonify(response), 200

if __name__ == '__main__':
    app.run(host='0.0.0.0', port=5000)
