// =========================================================================
// HIMALAYAN ROBOTICS LAB (HRL)
// Assignment 07: Obstacle Detection and Autonomous Decision-Making
// Project: Autonomous Greenhouse Monitoring Robot (AGMR-1)
// Author: Junior Robotics & Embedded Systems Engineer
// Simulation Environment: Wokwi Simulator (Arduino Uno + HC-SR04 + L298N)
// =========================================================================

// HC-SR04 Ultrasonic Sensor Pins
const int TRIG_PIN = 9;
const int ECHO_PIN = 10;

// Warning LED and Buzzer
const int ALERT_LED = 3;
const int ALERT_BUZZER = 13;

// Motor Control Pins (L298N)
const int ENA = 5;
const int ENB = 6;
const int IN1 = 7;
const int IN2 = 8;
const int IN3 = 11;
const int IN4 = 12;

// Obstacle Distance Thresholds (Centimeters)
const float SAFE_DISTANCE_CM = 25.0;     // Safe cruising distance
const float STOP_DISTANCE_CM = 15.0;     // Immediate emergency stop distance

// State Machine Definition
enum RobotState {
  STATE_FORWARD,
  STATE_OBSTACLE_DETECTED,
  STATE_REVERSE,
  STATE_AVOIDANCE_TURN
};

RobotState currentState = STATE_FORWARD;
unsigned long stateChangeMillis = 0;

void setup() {
  Serial.begin(9600);
  while (!Serial) { ; }

  // Ultrasonic Pin Configuration
  pinMode(TRIG_PIN, OUTPUT);
  pinMode(ECHO_PIN, INPUT);

  // Indicators
  pinMode(ALERT_LED, OUTPUT);
  pinMode(ALERT_BUZZER, OUTPUT);

  // Motor Driver Pins
  pinMode(ENA, OUTPUT);
  pinMode(ENB, OUTPUT);
  pinMode(IN1, OUTPUT);
  pinMode(IN2, OUTPUT);
  pinMode(IN3, OUTPUT);
  pinMode(IN4, OUTPUT);

  digitalWrite(TRIG_PIN, LOW);
  stopMotors();

  Serial.println(F("=================================================="));
  Serial.println(F("HRL AGMR-1: Autonomous Obstacle Avoidance Armed"));
  Serial.println(F("Safe Distance: 25cm | Emergency Stop: 15cm"));
  Serial.println(F("=================================================="));
}

void loop() {
  float distance = measureDistanceCM();

  // State Machine Logic
  switch (currentState) {
    case STATE_FORWARD:
      digitalWrite(ALERT_LED, LOW);
      digitalWrite(ALERT_BUZZER, LOW);
      
      if (distance <= STOP_DISTANCE_CM) {
        Serial.print(F("[COLLISION IMMINENT] Distance: "));
        Serial.print(distance);
        Serial.println(F(" cm. Triggering Emergency Stop!"));
        stopMotors();
        tone(ALERT_BUZZER, 2000, 200);
        digitalWrite(ALERT_LED, HIGH);
        currentState = STATE_REVERSE;
        stateChangeMillis = millis();
      } else if (distance <= SAFE_DISTANCE_CM) {
        Serial.print(F("[OBSTACLE WARN] Distance: "));
        Serial.print(distance);
        Serial.println(F(" cm. Slowing down & initiating turn."));
        digitalWrite(ALERT_LED, HIGH);
        currentState = STATE_AVOIDANCE_TURN;
        stateChangeMillis = millis();
      } else {
        // Clear path: cruise forward
        moveForward(160);
      }
      break;

    case STATE_REVERSE:
      // Reverse straight for 600ms to back away from obstacle
      moveBackward(140);
      digitalWrite(ALERT_LED, HIGH);
      if (millis() - stateChangeMillis >= 600) {
        stopMotors();
        currentState = STATE_AVOIDANCE_TURN;
        stateChangeMillis = millis();
      }
      break;

    case STATE_AVOIDANCE_TURN:
      // Point turn right for 750ms to find clear path
      turnRight(175);
      if (millis() - stateChangeMillis >= 750) {
        stopMotors();
        // Check if path is now clear
        float newDistance = measureDistanceCM();
        if (newDistance > SAFE_DISTANCE_CM) {
          Serial.println(F("[PATH CLEAR] Resuming Autonomous Forward Motion."));
          currentState = STATE_FORWARD;
        } else {
          // Still blocked: turn again
          Serial.println(F("[STILL BLOCKED] Executing secondary evasion turn..."));
          stateChangeMillis = millis();
        }
      }
      break;
  }

  delay(50); // 20 Hz loop frequency
}

// Measure Distance using Ultrasonic Time-of-Flight
float measureDistanceCM() {
  // Clear trigger
  digitalWrite(TRIG_PIN, LOW);
  delayMicroseconds(2);

  // Send 10us HIGH pulse
  digitalWrite(TRIG_PIN, HIGH);
  delayMicroseconds(10);
  digitalWrite(TRIG_PIN, LOW);

  // Read Echo pulse duration in microseconds (timeout at 25ms = ~4.2m)
  long duration = pulseIn(ECHO_PIN, HIGH, 25000);

  if (duration == 0) {
    return 400.0; // Out of range or no echo returned
  }

  // Speed of sound = 343 m/s = 0.0343 cm/microsecond
  // Distance = (Duration * 0.0343) / 2
  float distance = (duration * 0.0343) / 2.0;
  return distance;
}

void moveForward(int speed) {
  analogWrite(ENA, speed);
  analogWrite(ENB, speed);
  digitalWrite(IN1, HIGH);
  digitalWrite(IN2, LOW);
  digitalWrite(IN3, HIGH);
  digitalWrite(IN4, LOW);
}

void moveBackward(int speed) {
  analogWrite(ENA, speed);
  analogWrite(ENB, speed);
  digitalWrite(IN1, LOW);
  digitalWrite(IN2, HIGH);
  digitalWrite(IN3, LOW);
  digitalWrite(IN4, HIGH);
}

void turnRight(int speed) {
  analogWrite(ENA, speed);
  analogWrite(ENB, speed);
  digitalWrite(IN1, HIGH);
  digitalWrite(IN2, LOW);
  digitalWrite(IN3, LOW);
  digitalWrite(IN4, HIGH);
}

void stopMotors() {
  analogWrite(ENA, 0);
  analogWrite(ENB, 0);
  digitalWrite(IN1, LOW);
  digitalWrite(IN2, LOW);
  digitalWrite(IN3, LOW);
  digitalWrite(IN4, LOW);
}
