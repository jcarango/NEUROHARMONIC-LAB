import json
import time
import threading
import logging
import asyncio
import RPi.GPIO as GPIO
from subprocess import call


GPIO1 = 1
GPIO2 = 2
GPIO3 = 3
GPIO4 = 4
GPIO5 = 5
GPIO6 = 6
GPIO7 = 7
GPIO8 = 8
GPIO9 = 9

GPIO01 = 1
GPIO02 = 2
GPIO03 = 3
GPIO04 = 4
GPIO05 = 5
GPIO06 = 6
GPIO07 = 7
GPIO08 = 8
GPIO09 = 9

GPIO10 = 10
GPIO11 = 11
GPIO12 = 12
GPIO13 = 13
GPIO14 = 14
GPIO15 = 15
GPIO16 = 16
GPIO17 = 17
GPIO18 = 18
GPIO19 = 19
GPIO20 = 20
GPIO21 = 21
GPIO22 = 22
GPIO23 = 23
GPIO24 = 24
GPIO25 = 25
GPIO26 = 26
GPIO27 = 27

GPI10 = 10
GPI11 = 11
GPI12 = 12
GPI13 = 13
GPI14 = 14
GPI15 = 15
GPI16 = 16
GPI17 = 17
GPI18 = 18
GPI19 = 19
GPI20 = 20
GPI21 = 21
GPI22 = 22
GPI23 = 23
GPI24 = 24
GPI25 = 25
GPI26 = 26
GPI27 = 27

# Initiate GPIO for LED
GPIO.setmode(GPIO.BCM)
GPIO.setwarnings(False)
GPIO.setup(GPIO01, GPIO.OUT)
GPIO.setup(GPIO02, GPIO.OUT)
GPIO.setup(GPIO03, GPIO.OUT)
GPIO.setup(GPIO04, GPIO.OUT)
GPIO.setup(GPIO05, GPIO.OUT)
GPIO.setup(GPIO06, GPIO.OUT)
GPIO.setup(GPIO07, GPIO.OUT)
GPIO.setup(GPIO08, GPIO.OUT)
GPIO.setup(GPIO09, GPIO.OUT)
GPIO.setup(GPIO10, GPIO.OUT)
GPIO.setup(GPIO11, GPIO.OUT)
GPIO.setup(GPIO12, GPIO.OUT)
GPIO.setup(GPIO13, GPIO.OUT)
GPIO.setup(GPIO14, GPIO.OUT)
GPIO.setup(GPIO15, GPIO.OUT)
GPIO.setup(GPIO16, GPIO.OUT)
GPIO.setup(GPIO17, GPIO.OUT)
GPIO.setup(GPIO18, GPIO.OUT)
GPIO.setup(GPIO19, GPIO.OUT)
GPIO.setup(GPIO20, GPIO.OUT)
GPIO.setup(GPIO21, GPIO.OUT)
GPIO.setup(GPIO22, GPIO.OUT)
GPIO.setup(GPIO23, GPIO.OUT)
GPIO.setup(GPIO24, GPIO.OUT)
GPIO.setup(GPIO25, GPIO.OUT)
GPIO.setup(GPIO26, GPIO.OUT)
GPIO.setup(GPIO27, GPIO.OUT)

GPIO.output(GPIO01, GPIO.LOW)
GPIO.output(GPIO02, GPIO.LOW)
GPIO.output(GPIO03, GPIO.LOW)
GPIO.output(GPIO04, GPIO.LOW)
GPIO.output(GPIO05, GPIO.LOW)
GPIO.output(GPIO06, GPIO.LOW)
GPIO.output(GPIO07, GPIO.LOW)
GPIO.output(GPIO08, GPIO.LOW)
GPIO.output(GPIO09, GPIO.LOW)
GPIO.output(GPIO10, GPIO.LOW)
GPIO.output(GPIO11, GPIO.LOW)
GPIO.output(GPIO12, GPIO.LOW)
GPIO.output(GPIO13, GPIO.LOW)
GPIO.output(GPIO14, GPIO.LOW)
GPIO.output(GPIO15, GPIO.LOW)
GPIO.output(GPIO16, GPIO.LOW)
GPIO.output(GPIO17, GPIO.LOW)
GPIO.output(GPIO18, GPIO.LOW)
GPIO.output(GPIO19, GPIO.LOW)
GPIO.output(GPIO20, GPIO.LOW)
GPIO.output(GPIO21, GPIO.LOW)
GPIO.output(GPIO22, GPIO.LOW)
GPIO.output(GPIO23, GPIO.LOW)
GPIO.output(GPIO24, GPIO.LOW)
GPIO.output(GPIO25, GPIO.LOW)
GPIO.output(GPIO26, GPIO.LOW)
GPIO.output(GPIO27, GPIO.LOW)

class doTherapy:
    # Clase para reproducir terapias
    opstatus = 'bussy'

    def __init__(self, name, thing, id, description, secuences, urlfile):
        self.name = name
        self.thing = thing
        self.urlfile = urlfile
        self.id = id
        self.description = description
        self.secuences = secuences

    def turnPortOn(self,gpionum):
        GPIO.output(globals()[gpionum], GPIO.HIGH)
        print("ON " + gpionum)

    def turnPortOff(self,gpionum):
        GPIO.output(globals()[gpionum], GPIO.LOW)
        print("OFF " + gpionum)

    def playSecuenceAsync(self,gpionum, start, duration):
        print("Se inicia secuencia async" )
        time.sleep(start)
        self.turnPortOn(gpionum)
        time.sleep(duration)
        self.turnPortOff(gpionum)

    def playSecuence(self):
        print("nombre " + self.name)
        print("Parámetros de entrada " + json.dumps(self.secuences))

        #for key in (self.secuences["secuences"]):
        for key in (self.secuences):
            print("Se inicia secuencia ",key )
            keysecuence = threading.Thread(target=self.playSecuenceAsync, args=(key["portName"], key["startSeconds"], key["durationSeconds"],))
            keysecuence.start()
                       
    def reproducirAudio(self, urlfile):
        print("Se reproduce audio")
        sfile = '/var/www/html/dist' + self.urlfile
        scmd="play -v 1.5 '{}'".format(sfile)
        call([scmd], shell=True)
        

    def start(self):
        # Se inicia rutina de reproducir terapias
        keysecuence = threading.Thread(target=self.reproducirAudio, args=(self.urlfile,))
        keysecuence.start()

        print("Se inicia programa de reproducir terapias")
        print(self.secuences)

        payload = json.dumps(self.secuences)

        self.playSecuence()

