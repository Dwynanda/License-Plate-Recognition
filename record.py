import cv2
import time
import os
from datetime import datetime

# Koneksi CCTV
cctv_sub = "rtsp://admin:L2034E56@192.168.1.13:554/cam/realmonitor?channel=1&subtype=1" #  <-- IP CCTV

kamera = cv2.VideoCapture(cctv_sub)

folder = "recording"
os.makedirs(folder, exist_ok=True)

durasi_record = 10

while True:
    ret, frame = kamera.read()

    if not ret:
        print("Gagal membaca CCTV")
        break

    tinggi, lebar = frame.shape[:2]

    waktu = datetime.now().strftime("%Y%m%d_%H%M%S")
    nama_file = os.path.join(folder, f"{waktu}.mp4")

    fourcc = cv2.VideoWriter_fourcc(*'mp4v')
    video = cv2.VideoWriter(nama_file, fourcc, 20.0, (lebar, tinggi))

    waktu_mulai = time.time()

    print(f"Merekam: {nama_file}")

    while time.time() - waktu_mulai < durasi_record:
        ret, frame = kamera.read()

        if not ret:
            print("Koneksi CCTV terputus")
            break

        # Efek negatif
        frame_negatif = cv2.bitwise_not(frame)

        # Simpan frame negatif
        video.write(frame_negatif)

        cv2.imshow("CCTV Recording - Negative", frame_negatif)

        if cv2.waitKey(1) & 0xFF == ord('q'):
            break

    video.release()

    if not ret:
        break

    if cv2.waitKey(1) & 0xFF == ord('q'):
        break

    print("Rekaman selesai.")

kamera.release()
cv2.destroyAllWindows()