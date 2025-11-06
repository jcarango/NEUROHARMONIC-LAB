from AWSIoTPythonSDK.MQTTLib import AWSIoTMQTTShadowClient
import logging
import time
import json
import threading
import RPi.GPIO as GPIO

# Led shadow JSON Schema
#
# 
# Name: Led
# {
#     "state: {
#               "desired": {
#                          "estado": {
#                               "disponibilidad": true|false,
#                               "estado": true|false
#                           },
#                          "ports": {
#                               "GPIO20": true|false,
#                               "GPIO21": true1false
#                           }
#                }
#      }
#}

PORT02 = 2
PORT03 = 3
PORT04 = 4
PORT05 = 5
PORT06 = 6
PORT07 = 7
PORT08 = 8
PORT09 = 9
PORT10 = 10
PORT11 = 11
PORT12 = 12
PORT13 = 13
PORT14 = 14
PORT15 = 15
PORT16 = 16
PORT17 = 17
PORT18 = 18
PORT19 = 19
PORT20 = 20
PORT21 = 21
PORT22 = 22
PORT23 = 23
PORT24 = 24
PORT25 = 25
PORT26 = 26
PORT27 = 27

deviceShadowHandler = None

# Initiate GPIO for LED
GPIO.setmode(GPIO.BCM)
GPIO.setwarnings(False)
GPIO.setup(PORT02, GPIO.OUT)
GPIO.setup(PORT03, GPIO.OUT)
GPIO.setup(PORT04, GPIO.OUT)
GPIO.setup(PORT05, GPIO.OUT)
GPIO.setup(PORT06, GPIO.OUT)
GPIO.setup(PORT07, GPIO.OUT)
GPIO.setup(PORT08, GPIO.OUT)
GPIO.setup(PORT09, GPIO.OUT)
GPIO.setup(PORT10, GPIO.OUT)
GPIO.setup(PORT11, GPIO.OUT)
GPIO.setup(PORT12, GPIO.OUT)
GPIO.setup(PORT13, GPIO.OUT)
GPIO.setup(PORT14, GPIO.OUT)
GPIO.setup(PORT15, GPIO.OUT)
GPIO.setup(PORT16, GPIO.OUT)
GPIO.setup(PORT17, GPIO.OUT)
GPIO.setup(PORT18, GPIO.OUT)
GPIO.setup(PORT19, GPIO.OUT)
GPIO.setup(PORT20, GPIO.OUT)
GPIO.setup(PORT21, GPIO.OUT)
GPIO.setup(PORT22, GPIO.OUT)
GPIO.setup(PORT23, GPIO.OUT)
GPIO.setup(PORT24, GPIO.OUT)
GPIO.setup(PORT25, GPIO.OUT)
GPIO.setup(PORT26, GPIO.OUT)
GPIO.setup(PORT27, GPIO.OUT)

def turnPortOn(gpionum):
    GPIO.output(gpionum, GPIO.HIGH)

def turnPortOff(gpionum):
    GPIO.output(gpionum, GPIO.LOW)

def changeStatusPort(gpionum, state):
    if state == 0:
        GPIO.output(gpionum, GPIO.LOW)
    else:
        GPIO.output(gpionum, GPIO.HIGH)


def getDeviceStatus():
    while True:
        print("Getting device status...\n")
        deviceShadowHandler.shadowGet(customShadowCallback_get, 50)
        time.sleep(5)    

def customShadowCallback_get(payload, responseStatus, token):
    if responseStatus == "timeout":
        print("Get request with token " + token + " time out!")
    if responseStatus == "accepted":
        print("========== Printing Device Current Status =========")
        print(payload)
        payloadDict = json.loads(payload)
        #{"state":{"desired":{"light":0},"reported":{"light":100}
        try:
            desired = payloadDict["state"]["desired"]["ports"]['GPIO20']
            desiredTime = payloadDict["metadata"]["desired"]["ports"]['GPIO20']["timestamp"]
        except Exception:
            print("Failed to get desired state and timestamp.")
        else:
            print("Desired status: " + str(desired) + " @ " + time.ctime(int(desiredTime)))

        try:
            reported = payloadDict["state"]["reported"]["ports"]['GPIO20']
            #"metadata":{"desired":{"light":{"timestamp":1533893848}},"reported":{"light":{"timestamp":1533893853}}}
            reportedTime = payloadDict["metadata"]["reported"]["ports"]['GPIO20']["timestamp"]
        except Exception:
            print("Failed to get reported time or timestamp")
        else:
            print("Reported status: " + str(reported) + " @ " + time.ctime(int(reportedTime)))
        
        print("=======================================\n\n")
    if responseStatus == "rejected":
        print("Get request with token " + token + " rejected!")

def customShadowCallback_upate(payload, responseStatus, token):
    # payload is a JSON string which will be parsed by jason lib
    if responseStatus == "timeout":
        print("Update request with " + token + " time out!")
    if responseStatus == "accepted":
        playloadDict = json.loads(payload)
        print("~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~")
        print("Update request with token: " + token + " accepted!")
        print("ports: " + payload)
        print("~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~\n\n")
    if responseStatus == "rejected":
        print("Update request " + token + " rejected!")

def customShadowDeltaCallback(payload, responseStatus, token):
    print("Delta: \n")
    playloadDict = json.loads(payload)
    portsdesired = playloadDict["state"]["ports"]
    payupdate = {}
    payupdate["state"] = {}
    payupdate["state"]["reported"] = {}
    payupdate["state"]["reported"]["ports"] = []
    ports = []
    pjson = '{'

    for key in portsdesired:
        print(key[4:6] + ' estado ' +  str(portsdesired[key]))
        changeStatusPort(int(key[4:6]), int(portsdesired[key]))
        ports.append({key : portsdesired[key]})
        #ports.append({key : portsdesired[key]})
        pjson += '"'+key+'":'+str(portsdesired[key])+','

    pjson = pjson.rstrip(pjson[-1]) + '}'
    payupdate["state"]["reported"]["ports"].append(pjson)
    jsonPayload = json.dumps(payupdate)
    jsonPayload = jsonPayload.replace("[","")
    jsonPayload = jsonPayload.replace("]","")
    jsonPayload = jsonPayload.replace("\\","")
    jsonPayload = jsonPayload.replace("\"{","{")
    jsonPayload = jsonPayload.replace("}\"","}")

    print("payload is: " + jsonPayload + "\n")
    deviceShadowHandler.shadowUpdate(jsonPayload, customShadowCallback_upate, 60)



def customShadowCallback_delete(payload, responseStatus, token):
    if responseStatus == "timeout":
        print("Delete request " + token + " time out!")
    if responseStatus == "accepted":
        print("Delete request with token " + token + " accepted!")
    if responseStatus == "rejected":
        print("Delete request with token " + token + " rejected!")

# Cofigure logging
logger = logging.getLogger("AWSIoTPythonSDK.core")
logger.setLevel(logging.ERROR)
streamHandler = logging.StreamHandler()
formatter = logging.Formatter('%(asctime)s - %(name)s - %(levelname)s - %(message)s')
streamHandler.setFormatter(formatter)
logger.addHandler(streamHandler)

# AWS IoT Core endpoint. Need change some values to yours.
awsiotHost = "a3sn6ygji0ii48-ats.iot.us-east-2.amazonaws.com"
awsiotPort = 8883;
# AWS IoT Root Certificate. Needn't change.
rootCAPath = "root-CA.crt"
# Device private key. Need change to yours.
privateKeyPath = "raspberry.private.key"
# Device certificate. Need change to yours.
certificatePath = "raspberry.cert.pem"
myAWSIoTMQTTShadowClient = None;
myAWSIoTMQTTShadowClient = AWSIoTMQTTShadowClient("RaspberryLedController")
myAWSIoTMQTTShadowClient.configureEndpoint(awsiotHost, awsiotPort)
myAWSIoTMQTTShadowClient.configureCredentials(rootCAPath, privateKeyPath, certificatePath)

myAWSIoTMQTTShadowClient.configureAutoReconnectBackoffTime(1, 32, 20)
myAWSIoTMQTTShadowClient.configureConnectDisconnectTimeout(60) # 10sec
myAWSIoTMQTTShadowClient.configureMQTTOperationTimeout(50) #5sec

#connect to AWS IoT
myAWSIoTMQTTShadowClient.connect()

#create a devcie Shadow with persistent subscription
thingName = "raspberry"
deviceShadowHandler = myAWSIoTMQTTShadowClient.createShadowHandlerWithName(thingName, True)

#Delete shadow JSON doc
#  deviceShadowHandler.shadowDelete(customShadowCallback_delete, 50)
deviceShadowHandler.shadowRegisterDeltaCallback(customShadowDeltaCallback)

#start a thread to get device status every 5 seconds
statusLoopThread = threading.Thread(target=getDeviceStatus)
statusLoopThread.start()

#update shadow in a loop
loopCount = 0
while True:
    #desiredState = "off"
    #if (loopCount % 2 == 0):
    #    desiredState = "true"
    #print("To change Led desired status to \"" + desiredState + "\" ...\n")
    #jsonPayload = '{"state":{"desired":{"light":"' + desiredState + '"}}}'
    #print("payload is: " + jsonPayload + "\n")
    #deviceShadowHandler.shadowUpdate(jsonPayload, customShadowCallback_upate, 60)
    loopCount += 1
    time.sleep(5)
