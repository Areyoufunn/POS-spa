from zk import ZK, const
import sys

# Konfigurasi koneksi perangkat ZKTeco / Solution X105
ip = '192.168.130.203'
port = 4370

zk = ZK(ip, port=port, timeout=5, password=0, force_udp=False, ommit_ping=False)

try:
    # Hubungkan ke mesin
    conn = zk.connect()
    print("Berhasil terhubung ke mesin absensi ZKTeco!")

    # Ambil log kehadiran dari mesin
    attendances = conn.get_attendance()
    for attendance in attendances:
        print(f"User UID: {attendance.user_id}, Waktu: {attendance.timestamp}, Status: {attendance.status}")

    # Nyalakan kembali perangkat jika sebelumnya dimatikan sementara
    conn.enable_device()

except Exception as e:
    print(f"Gagal terhubung ke mesin: {e}")
finally:
    try:
        conn.disconnect()
    except:
        pass