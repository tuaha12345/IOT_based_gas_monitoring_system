#include <WiFi.h>
#include <HTTPClient.h>
#include <U8g2lib.h>
#include <Wire.h>

// OLED Display initialization (I2C)
U8G2_SSD1306_128X64_NONAME_F_HW_I2C u8g2(U8G2_R0, /* reset=*/ U8X8_PIN_NONE);

// WiFi credentials
const char* ssid = "sohel";
const char* password = "123456789";

// Server URLs
String GAS_API_URL = "http://iotgas.jibonhiseb.xyz/gas_api.php";
const int userId = 1;
const char* deviceId = "sohel-esp32";

// Pin configuration
const int GAS_SENSOR_PIN = 34;
const int RELAY_PIN = 25;
const int BUZZER_PIN = 26;
const int LED_PIN = 27;

// Thresholds - Adjusted for Bangladesh pollution levels
const int NORMAL_THRESHOLD = 501;    // Normal air quality
const int WARNING_THRESHOLD = 700;   // Gas detection - LED warning
const int CRITICAL_THRESHOLD = 1000; // Dangerous gas - LED + Buzzer alarm

// State variables
int lastSavedValue = 0;
int currentValue = 0;
bool dataInserted = false;
bool gasFlowStatus = true; // true = ON, false = OFF
bool isWarningActive = false;   // Track if warning is active (LED only)
bool isCriticalActive = false;  // Track if critical is active (LED + Buzzer)
unsigned long lastReadTime = 0;
unsigned long lastServerCheck = 0;
unsigned long lastDisplayUpdate = 0;
unsigned long lastAlarmToggle = 0;
const unsigned long READ_INTERVAL = 2000;
const unsigned long SERVER_CHECK_INTERVAL = 5000;
const unsigned long DISPLAY_UPDATE_INTERVAL = 500;
const unsigned long ALARM_BEEP_INTERVAL = 500; // Beep/blink every 500ms

String displayStatus = "Initializing...";
String alertLevel = "NORMAL";

void setup() {
  Serial.begin(9600);
  
  // Pin setup
  pinMode(RELAY_PIN, OUTPUT);
  pinMode(BUZZER_PIN, OUTPUT);
  pinMode(LED_PIN, OUTPUT);
  pinMode(GAS_SENSOR_PIN, INPUT);
  
  // Initial relay state
  digitalWrite(RELAY_PIN, HIGH);
  digitalWrite(BUZZER_PIN, LOW);
  digitalWrite(LED_PIN, LOW);
  
  // Initialize OLED
  u8g2.begin();
  u8g2.setContrast(255); // Max brightness
  
  // Show startup screen
  showStartupScreen();
  delay(2000);
  
  // Connect to WiFi
  connectWiFi();
  
  Serial.println("===============================");
  Serial.println("Gas Monitoring System Ready!");
  Serial.println("===============================");
  Serial.println("Thresholds:");
  Serial.println("- Normal: <= 501");
  Serial.println("- Warning: 700-999 (LED blinks)");
  Serial.println("- Critical: >= 1000 (LED+Buzzer)");
  Serial.println("===============================");
}

void loop() {
  // Check WiFi connection
  if (WiFi.status() != WL_CONNECTED) {
    connectWiFi();
  }
  
  unsigned long currentMillis = millis();
  
  // Read gas sensor periodically
  if (currentMillis - lastReadTime >= READ_INTERVAL) {
    lastReadTime = currentMillis;
    currentValue = analogRead(GAS_SENSOR_PIN);
    
    Serial.print("Gas Value: ");
    Serial.println(currentValue);
    
    // Determine alert level and set alarm states
    if (currentValue >= CRITICAL_THRESHOLD) {
      // CRITICAL: Both LED and Buzzer alarm
      alertLevel = "CRITICAL!";
      isCriticalActive = true;
      isWarningActive = false;
    } else if (currentValue >= WARNING_THRESHOLD) {
      // WARNING: LED only
      alertLevel = "WARNING";
      isCriticalActive = false;
      isWarningActive = true;
      // Turn off buzzer when dropping from critical to warning
      digitalWrite(BUZZER_PIN, LOW);
    } else {
      // NORMAL: Everything off
      alertLevel = "NORMAL";
      isCriticalActive = false;
      isWarningActive = false;
      // Turn off everything
      digitalWrite(BUZZER_PIN, LOW);
      digitalWrite(LED_PIN, LOW);
    }
    
    // Handle gas detection logic
    handleGasDetection();
  }
  
  // Continuous alarm handling
  if (isCriticalActive || isWarningActive) {
    if (currentMillis - lastAlarmToggle >= ALARM_BEEP_INTERVAL) {
      lastAlarmToggle = currentMillis;
      
      // Toggle LED and buzzer for blinking/beeping effect
      static bool alarmState = false;
      alarmState = !alarmState;
      
      if (isCriticalActive) {
        // CRITICAL: Both LED and Buzzer
        digitalWrite(LED_PIN, alarmState ? HIGH : LOW);
        digitalWrite(BUZZER_PIN, alarmState ? HIGH : LOW);
      } else if (isWarningActive) {
        // WARNING: LED only
        digitalWrite(LED_PIN, alarmState ? HIGH : LOW);
        digitalWrite(BUZZER_PIN, LOW); // Keep buzzer off
      }
    }
  }
  
  // Check server for control commands periodically
  if (currentMillis - lastServerCheck >= SERVER_CHECK_INTERVAL) {
    lastServerCheck = currentMillis;
    checkGasControlStatus();
  }
  
  // Update display periodically
  if (currentMillis - lastDisplayUpdate >= DISPLAY_UPDATE_INTERVAL) {
    lastDisplayUpdate = currentMillis;
    updateDisplay();
  }
  
  delay(100);
}

void showStartupScreen() {
  u8g2.clearBuffer();
  u8g2.setFont(u8g2_font_ncenB10_tr);
  u8g2.drawStr(5, 20, "GAS MONITOR");
  u8g2.setFont(u8g2_font_6x10_tr);
  u8g2.drawStr(25, 40, "System v1.0");
  u8g2.drawStr(20, 55, "Initializing...");
  u8g2.sendBuffer();
}

void updateDisplay() {
  u8g2.clearBuffer();
  
  // Title
  u8g2.setFont(u8g2_font_6x10_tr);
  u8g2.drawStr(0, 8, "GAS MONITORING");
  u8g2.drawHLine(0, 10, 128);
  
  // Gas value - larger font
  u8g2.setFont(u8g2_font_ncenB10_tr);
  char gasStr[20];
  sprintf(gasStr, "Gas: %d", currentValue);
  u8g2.drawStr(0, 26, gasStr);
  
  // Alert level
  u8g2.setFont(u8g2_font_6x10_tr);
  u8g2.drawStr(0, 38, "Status:");
  
  // Change display based on alert level
  if (alertLevel == "CRITICAL!") {
    // Blink effect for critical
    if ((millis() / 300) % 2 == 0) {
      u8g2.drawBox(43, 28, 85, 12);
      u8g2.setDrawColor(0); // Inverted color
      u8g2.drawStr(45, 38, alertLevel.c_str());
      u8g2.setDrawColor(1); // Normal color
    } else {
      u8g2.drawStr(45, 38, alertLevel.c_str());
    }
  } else if (alertLevel == "WARNING") {
    // Show warning with indicator
    u8g2.drawStr(45, 38, "WARNING");
  } else {
    u8g2.drawStr(45, 38, "NORMAL");
  }
  
  u8g2.drawHLine(0, 42, 128);
  
  // Gas flow status
  u8g2.drawStr(0, 52, "Flow:");
  u8g2.drawStr(35, 52, gasFlowStatus ? "ON" : "OFF");
  
  // WiFi status
  if (WiFi.status() == WL_CONNECTED) {
    u8g2.drawStr(70, 52, "WiFi:OK");
  } else {
    u8g2.drawStr(70, 52, "WiFi:--");
  }
  
  // Status message at bottom
  u8g2.setFont(u8g2_font_5x7_tr);
  String truncStatus = displayStatus.substring(0, 25);
  u8g2.drawStr(0, 63, truncStatus.c_str());
  
  u8g2.sendBuffer();
}

void connectWiFi() {
  displayStatus = "Connecting WiFi...";
  updateDisplay();
  
  WiFi.begin(ssid, password);
  Serial.print("Connecting to WiFi");
  
  int attempts = 0;
  while (WiFi.status() != WL_CONNECTED && attempts < 20) {
    delay(500);
    Serial.print(".");
    attempts++;
    
    if (attempts % 3 == 0) {
      updateDisplay();
    }
  }
  
  if (WiFi.status() == WL_CONNECTED) {
    Serial.println();
    Serial.println("WiFi connected: " + WiFi.localIP().toString());
    displayStatus = "WiFi Connected";
  } else {
    displayStatus = "WiFi Failed";
  }
  
  updateDisplay();
  delay(1000);
}

void handleGasDetection() {
  if (currentValue >= WARNING_THRESHOLD) {
    bool shouldInsert = false;
    
    if (!dataInserted) {
      shouldInsert = true;
      dataInserted = true;
    } else if (abs(currentValue - lastSavedValue) > 100) {
      shouldInsert = true;
    }
    
    if (shouldInsert) {
      lastSavedValue = currentValue;
      bool isCritical = (currentValue >= CRITICAL_THRESHOLD);
      
      displayStatus = "Sending data...";
      sendGasReading(currentValue, isCritical);
      
      if (isCritical) {
        Serial.println("⚠️⚠️⚠️ CRITICAL ALERT! ⚠️⚠️⚠️");
        displayStatus = "CRITICAL ALERT!";
      } else {
        Serial.println("⚠️ WARNING: Elevated gas");
        displayStatus = "Gas Warning";
      }
    }
    
  } else if (currentValue <= NORMAL_THRESHOLD) {
    if (dataInserted) {
      dataInserted = false;
      lastSavedValue = 0;
      Serial.println("✓ Gas level normal");
      displayStatus = "System Normal";
    } else {
      displayStatus = "Monitoring...";
    }
  }
}

void sendGasReading(int gasValue, bool isAlert) {
  if (WiFi.status() == WL_CONNECTED) {
    HTTPClient http;
    
    String url = GAS_API_URL + "?action=insert_reading";
    url += "&user_id=" + String(userId);
    url += "&gas_value=" + String(gasValue);
    url += "&alert=" + String(isAlert ? 1 : 0);
    url += "&device_id=" + String(deviceId);
    
    Serial.println("Sending to: " + url);
    
    http.begin(url);
    http.setTimeout(10000);
    
    int httpCode = http.GET();
    
    if (httpCode == 200) {
      String response = http.getString();
      Serial.println("✓ Data sent successfully");
      Serial.println("Response: " + response);
    } else {
      Serial.println("✗ Failed to send data");
      Serial.println("HTTP Code: " + String(httpCode));
    }
    
    http.end();
  } else {
    Serial.println("WiFi Disconnected");
    displayStatus = "WiFi Lost";
    connectWiFi();
  }
}

void checkGasControlStatus() {
  if (WiFi.status() == WL_CONNECTED) {
    HTTPClient http;
    
    String url = GAS_API_URL + "?action=get_control";
    url += "&user_id=" + String(userId);
    url += "&device_id=" + String(deviceId);
    
    http.begin(url);
    http.setTimeout(10000);
    
    int httpCode = http.GET();
    
    if (httpCode == 200) {
      String response = http.getString();
      
      if (response.indexOf("\"gas_flow\":true") > 0 || response.indexOf("\"gas_flow\":1") > 0) {
        digitalWrite(RELAY_PIN, HIGH);
        gasFlowStatus = true;
        Serial.println("Gas Control: FLOW ON");
      } else if (response.indexOf("\"gas_flow\":false") > 0 || response.indexOf("\"gas_flow\":0") > 0) {
        digitalWrite(RELAY_PIN, LOW);
        gasFlowStatus = false;
        Serial.println("Gas Control: FLOW OFF");
      }
    } else {
      Serial.println("Failed to check control status: " + String(httpCode));
    }
    
    http.end();
  }
}