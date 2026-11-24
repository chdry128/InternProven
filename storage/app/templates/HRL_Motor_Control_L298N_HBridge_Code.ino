// =========================================================================
// HIMALAYAN ROBOTICS LAB (HRL)
// Assignment 05: Actuators, Motor Control and Robot Movement
// Project: Autonomous Greenhouse Monitoring Robot (AGMR-1)
// Author: Junior Robotics & Embedded Systems Engineer
// Simulation Environment: Wokwi Simulator / Tinkercad (Arduino Uno + L298N Dual H-Bridge)
// =========================================================================

// Motor A (Left Wheel) Pin Mapping
const int ENA = 5;  // PWM Speed Control (0-255)
const int IN1 = 7;  // Direction Forward
const int IN2 = 8;  // Direction Reverse

// Motor B (Right Wheel) Pin Mapping
const int ENB = 6;  // PWM Speed Control (0-255)
const int IN3 = 11; // Direction Forward
const int IN4 = 12; // Direction Reverse

void setup() {
  Serial.begin(9600);
  while (!Serial) { ; }

  // Set all motor control pins as outputs
  pinMode(ENA, OUTPUT);
  pinMode(ENB, OUTPUT);
  pinMode(IN1, OUTPUT);
  pinMode(IN2, OUTPUT);
  pinMode(IN3, OUTPUT);
  pinMode(IN4, OUTPUT);

  // Initialize motors to complete stop
  stopMotors();

  Serial.println(F("=================================================="));
  Serial.println(F("HRL AGMR-1: L298N Dual H-Bridge Motor Subsystem"));
  Serial.println(F("Executing Locomotion Calibration Sequence..."));
  Serial.println(F("=================================================="));
}

void loop() {
  // Demo Sequence: Forward -> Stop -> Turn Right -> Stop -> Turn Left -> Stop -> Reverse -> Stop
  Serial.println(F("[MOVE] Moving FORWARD at 65% Speed (PWM 165)..."));
  moveForward(165);
  delay(2000);

  Serial.println(F("[STOP] Full Stop"));
  stopMotors();
  delay(1000);

  Serial.println(F("[TURN] Executing Point Turn RIGHT (PWM 180)..."));
  turnRight(180);
  delay(800); // 90-degree approximate turn calibration

  Serial.println(F("[STOP] Full Stop"));
  stopMotors();
  delay(1000);

  Serial.println(F("[TURN] Executing Point Turn LEFT (PWM 180)..."));
  turnLeft(180);
  delay(800);

  Serial.println(F("[STOP] Full Stop"));
  stopMotors();
  delay(1000);

  Serial.println(F("[MOVE] Reversing at 50% Speed (PWM 130)..."));
  moveBackward(130);
  delay(1500);

  Serial.println(F("[STOP] Calibration Sequence Complete. Idle."));
  stopMotors();
  while(1) { delay(1000); } // Halt after one full sequence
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

void turnLeft(int speed) {
  analogWrite(ENA, speed);
  analogWrite(ENB, speed);
  digitalWrite(IN1, LOW);
  digitalWrite(IN2, HIGH);
  digitalWrite(IN3, HIGH);
  digitalWrite(IN4, LOW);
}

void stopMotors() {
  analogWrite(ENA, 0);
  analogWrite(ENB, 0);
  digitalWrite(IN1, LOW);
  digitalWrite(IN2, LOW);
  digitalWrite(IN3, LOW);
  digitalWrite(IN4, LOW);
}
