# PANDUAN DEPLOYMENT SITANI.ID DI VPS LINUX UBUNTU

Panduan langkah-demi-langkah deployment platform IoT SITANI.ID pada server VPS Ubuntu 22.04 / 24.04 LTS.

---

## 1. Persiapan Server VPS

Update paket server dan install Docker serta Docker Compose:

```bash
sudo apt update && sudo apt upgrade -y
sudo apt install -y curl git ufw

# Install Docker
curl -fsSL https://get.docker.com -o get-docker.sh
sudo sh get-docker.sh

# Pasang Docker Compose plugin
sudo apt install -y docker-compose-plugin
```

## 2. Konfigurasi Firewall UFW

Buka port penting untuk HTTP, HTTPS, dan MQTT:

```bash
sudo ufw allow 22/tcp      # SSH
sudo ufw allow 80/tcp      # HTTP
sudo ufw allow 443/tcp     # HTTPS SSL
sudo ufw allow 1883/tcp    # Mosquitto MQTT Broker
sudo ufw enable
```

## 3. Clone Repository & Setup Environment

```bash
git clone https://github.com/sitani-id/sitani-iot.git /opt/sitani
cd /opt/sitani

# Buat file konfigurasi rahasia (.env)
cp backend/.env.example backend/.env
nano backend/.env
```

Pastikan mengisi parameter berikut:
- `JWT_SECRET`: Kunci acak minimal 32 karakter.
- `DATABASE_URL`: `postgresql://postgres:postgres@db:5432/sitani`
- `MQTT_BROKER_URL`: `mqtt://mosquitto:1883`

## 4. Konfigurasi Kredensial Mosquitto

Buat file password Mosquitto terenkripsi:

```bash
cd /opt/sitani/deployment/mosquitto
touch password.txt
docker run --rm -v $(pwd):/mosquitto/config eclipse-mosquitto:2.0 \
  mosquitto_passwd -b /mosquitto/config/password.txt sitani_backend sitani_secure_pass

docker run --rm -v $(pwd):/mosquitto/config eclipse-mosquitto:2.0 \
  mosquitto_passwd -b /mosquitto/config/password.txt nodered_sitani_core sitani_secure_pass

docker run --rm -v $(pwd):/mosquitto/config eclipse-mosquitto:2.0 \
  mosquitto_passwd -b /mosquitto/config/password.txt sitani_device device_secure_token
```

## 5. Sertifikat SSL (Let's Encrypt Certbot)

```bash
sudo apt install -y certbot
sudo certbot certonly --standalone -d sitani.id -d www.sitani.id
```

## 6. Jalankan Docker Compose

```bash
cd /opt/sitani/deployment
docker compose up -d --build
```

Periksa status seluruh kontainer:
```bash
docker compose ps
```

Container yang aktif:
1. `sitani_db`: PostgreSQL 16
2. `sitani_mosquitto`: Mosquitto MQTT Broker
3. `sitani_backend`: Node.js REST API & Built-in React Frontend
4. `sitani_nodered`: Node-RED Engine
5. `sitani_nginx`: Reverse Proxy & SSL Terminating

Dashboard SITANI.ID siap diakses pada `https://sitani.id`!

