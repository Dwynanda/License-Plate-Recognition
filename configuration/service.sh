#script untuk membuat service otomatisasi menjalankan sistem anpr dari jam 01.00 - 00.00

set -e

USER_NAME="${SUDO_USER:-$(whoami)}"
PROJECT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"

echo "Membuat service..."

sudo tee /etc/systemd/system/anpr-start.service> /dev/null <<EOF
[Unit]
Description=Service untuk menjalankan sistem ANPR
After=network.target mariadb.service

[Service]
Type=simple
User=$USER_NAME
WorkingDirectory=$PROJECT_DIR
ExecStart=/bin/bash -c 'cd "$PROJECT_DIR/python" && source venv/bin/activate && python main.py & cd "$PROJECT_DIR/laravel" && php artisan serve --host=0.0.0.0 --port=8000 & wait'
Restart=on-failure
KillMode=control-group
EOF

sudo tee /etc/systemd/system/anpr-start.timer> /dev/null <<EOF
[Unit]
Description=Timer untuk menjalankan sistem ANPR pada pukul 01.00

[Timer]
OnCalendar=*-*-* 01:00:00
Persistent=true
Unit=anpr-start.service

[Install]
WantedBy=timers.target
EOF

sudo tee /etc/systemd/system/anpr-stop.service > /dev/null <<EOF
[Unit]
Description=Service untuk menghentikan sistem ANPR

[Service]
Type=oneshot
ExecStart=/usr/bin/systemctl stop anpr-start.service
EOF

sudo tee /etc/systemd/system/anpr-stop.timer> /dev/null <<EOF
[Unit]
Description=Timer untuk menghentikan sistem ANPR pada pukul 00.00

[Timer]
OnCalendar=*-*-* 00:00:00
Persistent=true
Unit=anpr-stop.service

[Install]
WantedBy=timers.target
EOF

sudo systemctl daemon-reload
sudo systemctl enable --now anpr-start.timer
sudo systemctl enable --now anpr-stop.timer
sudo systemctl start anpr-start.service
sudo systemctl status anpr-start.service

echo "Service untuk otomatisasi sistem ANPR berhasil dibuat!"