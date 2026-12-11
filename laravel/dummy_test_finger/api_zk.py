from flask import Flask, request, jsonify
from flask_cors import CORS
from zk import ZK, const

app = Flask(__name__)
CORS(app) # Mengizinkan request lintas origin (Laravel ke Python)

# ==========================================
# KONFIGURASI MESIN ZKTECO
# ==========================================
MACHINE_IP = '192.168.130.203' 
MACHINE_PORT = 4370

def get_connection():
    zk = ZK(MACHINE_IP, port=MACHINE_PORT, timeout=5, password=0, force_udp=False, ommit_ping=False)
    return zk.connect()

@app.route('/api/zk/add', methods=['POST'])
def add_user():
    data = request.json
    uid = data.get('uid')
    name = data.get('name')
    
    if not uid or not name:
        return jsonify({"success": False, "message": "UID dan Nama wajib dikirim"}), 400

    try:
        conn = get_connection()
        # Daftarkan user ke mesin
        conn.set_user(uid=int(uid), name=name, privilege=const.USER_DEFAULT, password='', group_id='', user_id=str(uid))
        conn.disconnect()
        return jsonify({"success": True, "message": f"User {name} (UID: {uid}) berhasil didaftarkan di mesin."})
    except Exception as e:
        return jsonify({"success": False, "message": str(e)}), 500

@app.route('/api/zk/delete/<int:uid>', methods=['DELETE'])
def delete_user(uid):
    try:
        conn = get_connection()
        conn.delete_user(uid=uid)
        conn.disconnect()
        return jsonify({"success": True, "message": f"User UID {uid} berhasil dihapus dari mesin."})
    except Exception as e:
        return jsonify({"success": False, "message": str(e)}), 500

@app.route('/api/zk/list', methods=['GET'])
def list_users():
    try:
        conn = get_connection()
        users = conn.get_users()
        conn.disconnect()
        
        user_list = []
        for user in users:
            user_list.append({
                "uid": user.uid,
                "name": user.name,
                "privilege": "Admin" if user.privilege == const.USER_ADMIN else "User"
            })
            
        return jsonify({"success": True, "data": user_list})
    except Exception as e:
        return jsonify({"success": False, "message": str(e)}), 500

if __name__ == '__main__':
    # Jalankan server di port 5001
    app.run(host='0.0.0.0', port=5001, debug=True)