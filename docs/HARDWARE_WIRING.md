# PANDUAN PENGKABELAN PERANGKAT KERAS (HARDWARE WIRING) SITANI.ID

Head Unit Irigasi Pintar Perkebunan Kopi (Air Naningan, Tanggamus) berbasis **ESP32 (Firmware v1.7.0)**, Sensor Tanah **Soil 7-in-1 Modbus RTU RS485**, **RTC DS3231**, **LCD 20x4 I2C**, **Tombol Layar Tactile**, dan **Modul Relay Pompa Siram**.

---

## 1. Pin Mapping ESP32 (WROOM-32 30/38 Pin)

| Komponen | Pin Komponen | Pin ESP32 | Mode / Keterangan |
|---|---|---|---|
| **Relay Pompa Siram** | IN | **GPIO 5** | Kontrol Active HIGH (`HIGH` = Pompa ON & LED Menyala, `LOW` = Pompa OFF & Safe Boot) |
| | VCC | 5V / VIN | Catu daya coil relay |
| | GND | GND | Ground bersama (Common GND) |
| **Tombol Layar LCD** | Kaki 1 | **GPIO 23** | Tombol push-button tactile (Internal Pull-Up ESP32, deteksi `LOW` saat ditekan) |
| | Kaki 2 | GND | Terhubung langsung ke GND |
| **LCD 20x4 I2C** | SDA | **GPIO 21** | Jalur I2C Data (Paralel bersama RTC DS3231) |
| | SCL | **GPIO 22** | Jalur I2C Clock (Paralel bersama RTC DS3231) |
| | VCC | 5V / VIN | Catu daya modul dan lampu latar (*Backlight*) LCD |
| | GND | GND | Ground bersama |
| **RTC DS3231** | SDA | **GPIO 21** | I2C Data waktu real-time |
| | SCL | **GPIO 22** | I2C Clock waktu real-time |
| | VCC | 3.3V / 5V | Catu daya modul RTC (backup baterai CR2032) |
| | GND | GND | Ground bersama |
| **RS485 MAX485** | RO (Receiver Out) | **GPIO 16** (RX2) | Serial2 RX UART |
| | DI (Driver In) | **GPIO 17** (TX2) | Serial2 TX UART |
| | DE (Driver Enable) | **GPIO 4** | Flow control (dijumper satu dengan RE) |
| | RE (Receiver Enable)| **GPIO 4** | Flow control (dijumper satu dengan DE) |
| | VCC | 5V | Catu daya transceiver MAX485 |
| | GND | GND | Ground bersama |

---

## 2. Pengkabelan Sensor Soil 7-in-1 ke MAX485 & Catu Daya

Sensor Soil 7-in-1 memerlukan daya DC 9V - 24V (ideal 12V dari solar charge controller / Aki PLTS perkebunan).

| Warna Kabel Sensor | Jalur Koneksi | Keterangan |
|---|---|---|
| **Cokelat (VCC)** | +12V DC (PLTS / Aki) | **JANGAN** disambungkan langsung ke pin 3.3V atau 5V ESP32 |
| **Hitam (GND)** | GND Power Supply & GND ESP32 | **Wajib Common Ground** antara sumber 12V dan ESP32 |
| **Kuning (A+)** | Terminal Pin A pada MAX485 | Jalur diferensial RS485 Data (+) |
| **Biru (B-)** | Terminal Pin B pada MAX485 | Jalur diferensial RS485 Data (-) |

---

## 3. Register Modbus RTU Soil 7-in-1 (Baudrate 4800, 8-N-1)

Baudrate sensor fisik perkebunan yang terkonfirmasi stabil pada unit SITANI-01 adalah **4800 baud**, 8 data bit, No parity, 1 stop bit. Slave ID default pabrikan: `1`.

| Register Address | Deskripsi Parameter | Skala Pembacaan | Satuan |
|---|---|---|---|
| `0x0000` | Kelembapan Tanah (Moisture) | `Nilai / 10.0` | % VWC |
| `0x0001` | Suhu Tanah (Temperature) | `Nilai / 10.0` | °C |
| `0x0002` | Daya Hantar Listrik (EC) | `Nilai * 1.0` | µS/cm |
| `0x0003` | Derajat Keasaman (pH) | `Nilai / 10.0` | pH |
| `0x0004` | Nitrogen Tanah (N) | `Nilai * 1.0` | mg/kg |
| `0x0005` | Fosfor Tanah (P) | `Nilai * 1.0` | mg/kg |
| `0x0006` | Kalium Tanah (K) | `Nilai * 1.0` | mg/kg |

Query frame Modbus RTU (Read 7 Holding Registers mulai address 0x0000):
`01 03 00 00 00 07 04 08`

---

## 4. Cara Kerja Layar LCD 20x4 & Tombol Standby (Power Saving)

1. **Auto-Detection I2C Address**:
   Saat booting, firmware secara otomatis memindai alamat I2C modul LCD (`0x27` atau `0x3F`).
2. **Boot Splash**:
   Saat pertama kali dinyalakan, layar menyala selama 3 detik menampilkan versi firmware dan status inisialisasi, kemudian masuk ke mode standby (layar mati).
3. **Tombol Layar (GPIO 23)**:
   - Tekan tombol tactile sekali $\rightarrow$ Layar menyala dan menampilkan ringkasan data tanah, pompa, dan waktu.
   - Tekan tombol sekali lagi $\rightarrow$ Layar langsung mati manual.
   - Jika dibiarkan menyala, layar akan **mati otomatis setelah 30 detik** (*Auto-Sleep*) untuk menghemat konsumsi daya sistem PLTS.
