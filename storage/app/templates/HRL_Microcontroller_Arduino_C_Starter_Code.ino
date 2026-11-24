// =========================================================================
// HIMALAYAN ROBOTICS LAB (HRL)
// Assignment 03: Microcontroller Programming Fundamentals
// Project: Autonomous Greenhouse Monitoring Robot (AGMR-1)
// Author: Junior Robotics & Embedded Systems Engineer
// Simulation Environment: Wokwi Simulator (Arduino Uno)
// =========================================================================

// Pin Definitions
const int LED_PIN = 3;       // Status indicator LED
const int BUZZER_PIN = 13;   // Audio alert buzzer
const int BUTTON_PIN = 4;    // Mode select push button

// Global State Variables
int systemMode = 0;          // 0 = Standby, 1 = Active Monitoring
bool lastButtonState = HIGH;
unsigned long previousBlinkMillis = 0;
const long blinkInterval = 500;  // 500ms blink rate

void setup() {
  // Initialize Serial Communication at 9600 baud rate
  Serial.begin(9600);
  while (!Serial) { ; } // Wait for serial port to connect (Native USB)

  // Configure Digital Pin Modes
  pinMode(LED_PIN, OUTPUT);
  pinMode(BUZZER_PIN, OUTPUT);
  pinMode(BUTTON_PIN, INPUT_PULLUP); // Internal pullup enabled

  // Initial State: Turn off outputs
  digitalWrite(LED_PIN, LOW);
  digitalWrite(BUZZER_PIN, LOW);

  Serial.println(F("=================================================="));
  Serial.println(F("HRL AGMR-1: Microcontroller System Initialized"));
  Serial.println(F("Firmware Version: 1.0.0-PROTOTYPE"));
  Serial.println(F("Press Button (Pin 4) to toggle Monitoring Mode."));
  Serial.println(F("=================================================="));
}

void loop() {
  // Read mode button with simple debounce
  bool currentButtonState = digitalRead(BUTTON_PIN);
  if (lastButtonState == HIGH && currentButtonState == LOW) {
    systemMode = (systemMode == 0) ? 1 : 0;
    Serial.print(F("[EVENT] System Mode Changed to: "));
    Serial.println(systemMode == 1 ? F("ACTIVE MONITORING") : F("STANDBY"));
    
    // Audio beep on toggle
    tone(BUZZER_PIN, 1200, 100);
    delay(50);
  }
  lastButtonState = currentButtonState;

  // Non-blocking LED status blinker
  unsigned long currentMillis = millis();
  if (systemMode == 1) {
    if (currentMillis - previousBlinkMillis >= blinkInterval) {
      previousBlinkMillis = currentMillis;
      int ledState = digitalRead(LED_PIN);
      digitalWrite(LED_PIN, !ledState);
    }
  } else {
    digitalWrite(LED_PIN, LOW); // Solid off in standby
  }
}
