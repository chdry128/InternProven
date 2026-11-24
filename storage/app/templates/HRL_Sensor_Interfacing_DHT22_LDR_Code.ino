// =========================================================================
// HIMALAYAN ROBOTICS LAB (HRL)
// Assignment 04: Environmental Sensors Interfacing (DHT22 & LDR)
// Project: Autonomous Greenhouse Monitoring Robot (AGMR-1)
// Author: Junior Robotics & Embedded Systems Engineer
// Simulation Environment: Wokwi Simulator (Arduino Uno + DHT22 + LDR)
// =========================================================================

#include <DHT.h>

#define DHTPIN 2       // Digital Pin connected to DHT22
#define DHTTYPE DHT22  // DHT 22 (AM2302)
#define LDRPIN A0      // Analog Pin connected to LDR voltage divider

DHT dht(DHTPIN, DHTTYPE);

unsigned long lastSensorReadMillis = 0;
const long sensorInterval = 2000; // Sample every 2 seconds

void setup() {
  Serial.begin(9600);
  while (!Serial) { ; }

  dht.begin();
  pinMode(LDRPIN, INPUT);

  Serial.println(F("=================================================="));
  Serial.println(F("HRL AGMR-1: Environmental Sensing Subsystem Ready"));
  Serial.println(F("Sensors: DHT22 (Temp/Humidity) & LDR (Light Intensity)"));
  Serial.println(F("Timestamp(ms),Temperature(C),Humidity(%),LightRaw(ADC),LightEst(Lux)"));
  Serial.println(F("=================================================="));
}

void loop() {
  unsigned long currentMillis = millis();

  // Non-blocking 2-second sensor reading interval
  if (currentMillis - lastSensorReadMillis >= sensorInterval) {
    lastSensorReadMillis = currentMillis;

    // Read DHT22 values
    float temperature = dht.readTemperature();
    float humidity = dht.readHumidity();

    // Read Analog Light Value (0 to 1023)
    int ldrRaw = analogRead(LDRPIN);
    
    // Approximate Lux estimation from 10k divider: Lux proportional to ADC
    // 0 = pitch black, 1023 = full direct sunlight (~50,000 Lux)
    float estimatedLux = (float)ldrRaw * 48.8; 

    // Check for sensor read failure
    if (isnan(temperature) || isnan(humidity)) {
      Serial.println(F("[ERROR] Failed to read from DHT22 sensor! Check wiring."));
      return;
    }

    // Output formatted telemetry line
    Serial.print(currentMillis);
    Serial.print(F(","));
    Serial.print(temperature, 1);
    Serial.print(F(","));
    Serial.print(humidity, 1);
    Serial.print(F(","));
    Serial.print(ldrRaw);
    Serial.print(F(","));
    Serial.println(estimatedLux, 0);

    // Greenhouse climate threshold checks
    if (temperature > 32.0) {
      Serial.println(F("  [ALERT] High Temperature Warning: Ventilation fan activation needed!"));
    }
    if (humidity > 85.0) {
      Serial.println(F("  [ALERT] High Humidity Warning: Risk of fungal spore germination!"));
    }
  }
}
