IoT Energy Monitoring System 

Tech Stack:
- Backend: PHP Native + MySQL (XAMPP)
- Frontend: HTML, CSS, JavaScript
- Chart: Chart.js
- Device: ESP8266 + PZEM-004T v3

Alur Sistem:
ESP8266 -> HTTP GET -> save.php -> MySQL
Dashboard -> realtime.php -> fetch() -> UI realtime

Catatan:
- Webdev fokus ke UI/UX & frontend
- Logic backend & IoT tidak diubah
- Sistem masih prototype, belum production

Goal:
1. Merapikan UI/UX agar siap digunakan klien (RS)

2. Histori Data (PALING PENTING)
    Tujuan:
    Lihat data kemarin / minggu lalu
    Bukan cuma realtime

    Yang ditambahkan:
    history.php
    Query:
    SELECT * FROM pzem 
    WHERE time BETWEEN '2025-01-01' AND '2025-01-02'
    ORDER BY time ASC;

    Webdev skie : UI tabel + grafik
    iotdev infinityamoura : validasi data IoT

3. Filter Waktu
    Dropdown:
    Hari ini
    7 hari
    30 hari

4. Laporan Energi (PDF / Excel)
    Isi laporan:
    Total kWh
    Rata-rata daya
    Jam puncak
    Teknologi:
    PHP + library export
    Atau CSV dulu (AMAN)
    UNTUK PERSIAPAN AUDIT ENERGI RUMAH SAKIT

Contact:
s.reubun 0812-4290-7693
