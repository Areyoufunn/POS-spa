from zk import ZK, const
import sys

# ==========================================
# KONFIGURASI MESIN ZKTECO
# ==========================================
# GANTI IP INI DENGAN IP MESIN X105 ANDA
MACHINE_IP = '192.168.130.203' 
MACHINE_PORT = 4370

def connect_device():
    zk = ZK(MACHINE_IP, port=MACHINE_PORT, timeout=5, password=0, force_udp=False, ommit_ping=False)
    try:
        conn = zk.connect()
        print(f"[SUKSES] Terhubung ke mesin di {MACHINE_IP}")
        return conn
    except Exception as e:
        print(f"[ERROR] Gagal terhubung ke mesin: {e}")
        sys.exit(1)

def list_users(conn):
    print("\n--- DAFTAR USER DI MESIN ---")
    users = conn.get_users()
    if not users:
        print("Belum ada user yang terdaftar di mesin.")
    for user in users:
        privilege = "Admin" if user.privilege == const.USER_ADMIN else "User Biasa"
        # Hapus bagian fingerprint_id, ganti dengan user_id
        print(f"UID: {user.uid} | Nama: {user.name} | Hak Akses: {privilege} | User ID: {user.user_id}")
    print("----------------------------\n")

def add_user(conn, uid, name):
    print(f"\nMendaftarkan User baru: UID={uid}, Nama={name}...")
    try:
        # pyzk butuh tipe data int untuk UID dan string untuk nama
        conn.set_user(uid=int(uid), name=name, privilege=const.USER_DEFAULT, password='', group_id='', user_id=str(uid))
        print(f"[SUKSES] User {name} (UID: {uid}) berhasil didaftarkan di mesin!")
        print("Silakan minta karyawan menempelkan sidik jarinya di mesin sekarang.")
    except Exception as e:
        print(f"[ERROR] Gagal mendaftarkan user: {e}")

def delete_user(conn, uid):
    print(f"\nMenghapus User dengan UID={uid}...")
    try:
        conn.delete_user(uid=int(uid))
        print(f"[SUKSES] User dengan UID {uid} berhasil dihapus dari mesin.")
    except Exception as e:
        print(f"[ERROR] Gagal menghapus user: {e}")

if __name__ == '__main__':
    if len(sys.argv) < 2:
        print("Penggunaan:")
        print("  python dummy_zk.py list")
        print("  python dummy_zk.py add <UID> \"<Nama Karyawan>\"")
        print("  python dummy_zk.py delete <UID>")
        sys.exit(1)

    action = sys.argv[1]
    
    # Koneksi ke mesin
    conn = connect_device()

    if action == 'list':
        list_users(conn)
    elif action == 'add':
        if len(sys.argv) < 4:
            print("[ERROR] Format salah. Gunakan: python dummy_zk.py add <UID> \"<Nama>\"")
        else:
            uid = sys.argv[2]
            name = sys.argv[3]
            add_user(conn, uid, name)
    elif action == 'delete':
        if len(sys.argv) < 3:
            print("[ERROR] Format salah. Gunakan: python dummy_zk.py delete <UID>")
        else:
            uid = sys.argv[2]
            delete_user(conn, uid)
    else:
        print(f"[ERROR] Perintah '{action}' tidak dikenal.")

    # Putuskan koneksi
    conn.disconnect()
    print("\nKoneksi ke mesin diputus.")