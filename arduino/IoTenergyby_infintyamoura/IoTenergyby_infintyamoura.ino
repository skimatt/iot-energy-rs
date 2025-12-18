#include <ESP8266WiFi.h>
#include <PZEM004Tv30.h>
/* =============================
   KONFIGURASI WIFI
============================= */
const char* ssid = "Bitcoin_anjlok";
const char* pass = "miskin iya ";
/* =============================
   KONFIGURASI SERVER
 
============================= */
const char* host = "**************";  // IP LAPTOP
// ← GANTI DENGAN IP LAPTOP (ipconfig)
const int httpPort = 80;

/* =============================
   PZEM (TX ↔ RX)
============================= */
PZEM004Tv30 pzem(D6, D7);  
// D6 = TX ESP → RX PZEM
// D7 = RX ESP ← TX PZEM

void setup() {
  Serial.begin(115200);

  /* WIFI CONNECT */
  WiFi.begin(ssid, pass);
  Serial.print("Menghubungkan WiFi");

  while (WiFi.status() != WL_CONNECTED) {
    delay(500);
    Serial.print(".");
  }

  Serial.println("\nWiFi Terhubung");
  Serial.print("IP ESP: ");
  Serial.println(WiFi.localIP());
}

void loop() {

  /* =============================
     BACA DATA PZEM
  ============================= */
  float voltage = pzem.voltage();
  float current = pzem.current();
  float power   = pzem.power();
  float energy  = pzem.energy();
  float pf      = pzem.pf();

  if (isnan(voltage)) {
    Serial.println("Sensor PZEM belum terbaca!");
    delay(2000);
    return;
  }
  /* =============================
     BUAT URL SESUAI save.php
  ============================= */
  String url = "/pzem-api/save.php?";
  url += "voltage=" + String(voltage);
  url += "&current=" + String(current);
  url += "&power="   + String(power);
  url += "&energy="  + String(energy);
  url += "&pf="      + String(pf);

  Serial.println("Kirim ke server:");
  Serial.println(url);
  /* =============================
     KIRIM DATA KE SERVER
  ============================= */
  WiFiClient client;
  if (!client.connect(host, httpPort)) {
    Serial.println("Gagal konek server");
    delay(5000);
    return;
  }
  client.print(String("GET ") + url + " HTTP/1.1\r\n" +
               "Host: " + host + "\r\n" +
               "Connection: close\r\n\r\n");

  Serial.println("Data terkirim OK");
  /* =============================
     INTERVAL KIRIM DATA
     (DATABASE)
  ============================= */
  delay(600000);  
  // 10 menit (AMAN untuk database)
}
