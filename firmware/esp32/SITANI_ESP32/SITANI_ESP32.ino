#include <WiFi.h>
#include <HTTPClient.h>
#include <ArduinoJson.h>
#include <Wire.h>
#include <RTClib.h>
#include <ModbusMaster.h>

// Konfigurasi WiFi & Server — sesuaikan jika berpindah jaringan.
const char* kWifiSsid     = "Dito";
const char* kWifiPassword = "123456789";
// Gunakan alamat VPS SITANI.ID agar ESP32 bisa diakses dari mana saja.
const char* kApiBaseUrl   = "http://217.216.146.43";
const char* kDeviceCode   = "SITANI-01";
const char* kFirmwareVersion = "1.3.0";

constexpr uint8_t kRs485DirectionPin = 4;
constexpr int8_t kModbusRxPin = 16;
constexpr int8_t kModbusTxPin = 17;
constexpr uint8_t kRelayPin = 18;
constexpr uint8_t kModbusSlaveId = 1;
constexpr uint32_t kModbusBaud = 4800;
constexpr uint16_t kFirstSensorRegister = 0x0000;
constexpr uint8_t kSensorRegisterCount = 7;
constexpr uint8_t kRelayOnLevel = LOW;
constexpr uint8_t kRelayOffLevel = HIGH;

constexpr uint32_t kSensorIntervalMs = 5000;
constexpr uint32_t kPumpPollIntervalMs = 2000;
constexpr uint32_t kHeartbeatIntervalMs = 20000;
constexpr uint32_t kWifiRetryIntervalMs = 10000;
constexpr uint32_t kHttpTimeoutMs = 5000;

ModbusMaster sensor;
RTC_DS3231 rtc;
bool rtcAvailable = false;
uint32_t lastSensorReadAt = 0;
uint32_t lastPumpPollAt = 0;
uint32_t lastHeartbeatAt = 0;
uint32_t lastWifiAttemptAt = 0;
bool hasWifiAttempted = false;
bool pumpIsOn = false;

struct SensorReading {
    float moisture;
    float temperature;
    uint16_t ec;
    float ph;
    uint16_t nitrogen;
    uint16_t phosphorus;
    uint16_t potassium;
};

String deviceApiUrl(const char* endpoint)
{
    return String(kApiBaseUrl) + "/api/device/" + kDeviceCode + "/" + endpoint;
}

void beforeTransmission()
{
    digitalWrite(kRs485DirectionPin, HIGH);
    delayMicroseconds(50);
}

void afterTransmission()
{
    delayMicroseconds(50);
    digitalWrite(kRs485DirectionPin, LOW);
}

void printModbusError(uint16_t address, uint8_t result)
{
    Serial.print(F("Modbus gagal di register 0x"));
    Serial.print(address, HEX);
    Serial.print(F(", kode 0x"));
    if (result < 0x10) {
        Serial.print('0');
    }
    Serial.println(result, HEX);
}

bool readSensorRegisters(uint16_t (&raw)[kSensorRegisterCount])
{
    bool allRegistersRead = true;

    for (uint8_t index = 0; index < kSensorRegisterCount; ++index) {
        const uint16_t address = kFirstSensorRegister + index;
        const uint8_t result = sensor.readHoldingRegisters(address, 1);

        if (result != sensor.ku8MBSuccess) {
            printModbusError(address, result);
            allRegistersRead = false;
            continue;
        }

        raw[index] = sensor.getResponseBuffer(0);
        Serial.print(F("Register 0x"));
        Serial.print(address, HEX);
        Serial.print(F(" = "));
        Serial.println(raw[index]);
    }

    return allRegistersRead;
}

bool readSoilSensor(SensorReading& reading)
{
    uint16_t raw[kSensorRegisterCount] = {};
    if (!readSensorRegisters(raw)) {
        Serial.println(F("Pembacaan tidak lengkap; data tidak dikirim ke server."));
        return false;
    }

    // Assumed map: 0=moisture, 1=temperature, 2=EC, 3=pH, 4=N, 5=P, 6=K.
    // Verify register addresses and scales against the exact probe manual.
    reading.moisture = raw[0] / 10.0f;
    reading.temperature = static_cast<int16_t>(raw[1]) / 10.0f;
    reading.ec = raw[2];
    reading.ph = raw[3] / 10.0f;
    reading.nitrogen = raw[4];
    reading.phosphorus = raw[5];
    reading.potassium = raw[6];

    Serial.println(F("--- Sensor 7-in-1 ---"));
    Serial.printf("Moisture: %.1f %%\n", reading.moisture);
    Serial.printf("Temperature: %.1f C\n", reading.temperature);
    Serial.printf("EC: %u uS/cm\n", static_cast<unsigned int>(reading.ec));
    Serial.printf("pH: %.1f\n", reading.ph);
    Serial.printf("Nitrogen: %u\n", static_cast<unsigned int>(reading.nitrogen));
    Serial.printf("Phosphorus: %u\n", static_cast<unsigned int>(reading.phosphorus));
    Serial.printf("Potassium: %u\n", static_cast<unsigned int>(reading.potassium));

    return true;
}

template <typename TDocument>
bool postJson(const String& url, const TDocument& document)
{
    if (WiFi.status() != WL_CONNECTED) {
        Serial.println(F("Wi-Fi offline; lewati pengiriman HTTP."));
        return false;
    }

    HTTPClient http;
    http.setTimeout(kHttpTimeoutMs);
    if (!http.begin(url)) {
        Serial.println(F("Gagal memulai koneksi HTTP."));
        return false;
    }

    http.addHeader(F("Content-Type"), F("application/json"));
    String payload;
    serializeJson(document, payload);
    const int responseCode = http.POST(payload);

    if (responseCode >= 200 && responseCode < 300) {
        Serial.printf("POST berhasil (HTTP %d).\n", responseCode);
        http.end();
        return true;
    }

    Serial.printf("POST gagal (HTTP %d).\n", responseCode);
    if (responseCode > 0) {
        Serial.println(http.getString());
    }
    http.end();
    return false;
}

void sendSensorData(const SensorReading& reading)
{
    StaticJsonDocument<384> document;
    document["device_code"] = kDeviceCode;
    document["moisture"] = reading.moisture;
    document["temperature"] = reading.temperature;
    document["ec"] = reading.ec;
    document["ph"] = reading.ph;
    document["nitrogen"] = reading.nitrogen;
    document["phosphorus"] = reading.phosphorus;
    document["potassium"] = reading.potassium;

    postJson(String(kApiBaseUrl) + "/api/sensor/store", document);
}

void pollPumpCommand()
{
    if (WiFi.status() != WL_CONNECTED) {
        return;
    }

    HTTPClient http;
    http.setTimeout(kHttpTimeoutMs);
    if (!http.begin(deviceApiUrl("pump-status"))) {
        Serial.println(F("Gagal memulai polling status pompa."));
        return;
    }

    const int responseCode = http.GET();
    if (responseCode < 200 || responseCode >= 300) {
        Serial.printf("Polling pompa gagal (HTTP %d).\n", responseCode);
        http.end();
        return;
    }

    StaticJsonDocument<128> document;
    const DeserializationError error = deserializeJson(document, http.getStream());
    http.end();

    if (error || !document["pump_status"].is<int>()) {
        Serial.println(F("Respons status pompa tidak valid."));
        return;
    }

    const int requestedStatus = document["pump_status"].as<int>();
    if (requestedStatus != 0 && requestedStatus != 1) {
        Serial.println(F("Nilai status pompa harus 0 atau 1."));
        return;
    }

    pumpIsOn = requestedStatus == 1;
    digitalWrite(kRelayPin, pumpIsOn ? kRelayOnLevel : kRelayOffLevel);
    Serial.println(pumpIsOn ? F("Pompa ON dari dashboard.") : F("Pompa OFF dari dashboard."));
}

void sendHeartbeat()
{
    if (WiFi.status() != WL_CONNECTED) {
        return;
    }

    StaticJsonDocument<256> document;
    document["wifi_rssi"] = WiFi.RSSI();
    document["ip_address"] = WiFi.localIP().toString();
    document["mac_address"] = WiFi.macAddress();
    document["firmware_version"] = kFirmwareVersion;

    postJson(deviceApiUrl("status"), document);
}

void connectWifiIfNeeded()
{
    if (WiFi.status() == WL_CONNECTED) {
        return;
    }

    const uint32_t now = millis();
    if (hasWifiAttempted && now - lastWifiAttemptAt < kWifiRetryIntervalMs) {
        return;
    }

    hasWifiAttempted = true;
    lastWifiAttemptAt = now;
    Serial.println(F("Mencoba menghubungkan Wi-Fi..."));
    WiFi.begin(kWifiSsid, kWifiPassword);
}

void printRtcTime()
{
    if (!rtcAvailable) {
        return;
    }

    const DateTime now = rtc.now();
    Serial.printf(
        "RTC: %02u:%02u:%02u\n",
        static_cast<unsigned int>(now.hour()),
        static_cast<unsigned int>(now.minute()),
        static_cast<unsigned int>(now.second())
    );
}

void setup()
{
    Serial.begin(115200);

    pinMode(kRelayPin, OUTPUT);
    digitalWrite(kRelayPin, kRelayOffLevel);
    pinMode(kRs485DirectionPin, OUTPUT);
    digitalWrite(kRs485DirectionPin, LOW);

    Serial2.begin(kModbusBaud, SERIAL_8N1, kModbusRxPin, kModbusTxPin);
    sensor.begin(kModbusSlaveId, Serial2);
    sensor.preTransmission(beforeTransmission);
    sensor.postTransmission(afterTransmission);

    Wire.begin(21, 22);
    rtcAvailable = rtc.begin();
    if (!rtcAvailable) {
        Serial.println(F("RTC DS3231 tidak ditemukan; lanjut tanpa RTC."));
    }

    WiFi.mode(WIFI_STA);
    WiFi.setAutoReconnect(true);
    connectWifiIfNeeded();

    Serial.println(F("SITANI ESP32 siap."));
    Serial.println(F("RS485: RO->GPIO16, DI->GPIO17, DE+RE->GPIO4."));
    Serial.println(F("Sensor: diasumsikan holding register 0x0000-0x0006."));
}

void loop()
{
    connectWifiIfNeeded();
    const uint32_t now = millis();

    if (now - lastSensorReadAt >= kSensorIntervalMs) {
        lastSensorReadAt = now;
        printRtcTime();

        SensorReading reading{};
        if (readSoilSensor(reading)) {
            sendSensorData(reading);
        }
    }

    if (now - lastPumpPollAt >= kPumpPollIntervalMs) {
        lastPumpPollAt = now;
        pollPumpCommand();
    }

    if (now - lastHeartbeatAt >= kHeartbeatIntervalMs) {
        lastHeartbeatAt = now;
        sendHeartbeat();
    }
}
