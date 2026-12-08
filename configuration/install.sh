
set -e

echo "Kita cek koneksi internet mu dulu pren..."
if ping -c 3 -W 3 8.8.8.8 > /dev/null 2>&1; then
    echo "Oke, koneksi internet mu aman"
else
    echo "Waduh, kamu belum terhubung ke internet nih!"
    exit 1
fi

echo "Updating sistem..."
sudo apt update -y
sudo apt upgrade -y
echo "Sistem telah di perbarui"

echo "Wait..."
echo "Tunggu..."
echo "Bentar..."
echo "Sabar co.."
echo "Menginstal tools Sistem ANPR..."
sudo apt install -y mariadb-server
sudo systemctl enable mariadb
sudo systemctl start mariadb

sudo apt install -y php php-cli php-common php-mysql php-xml php-curl php-mbstring php-zip php-bcmath php-gd
cd laravel
sudo apt install -y composer
cd ..

RUN_USER="${SUDO_USER:-$(whoami)}"
PROJECT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"

sudo chmod -R 755 $PROJECT_DIR
sudo chown -R $RUN_USER:$RUN_USER $PROJECT_DIR

cd python
source venv/bin/activate
python -m pip install --upgrade pip
pip install -r configuration/requirements.txt
cd ..

echo "Loading..."
source venv/bin/deactivate
cd laravel
sudo cp .env.example .env
sudo php artisan key:generate
cd..

echo "Proses penginstalan tools telah berhasil"
echo "Gunakan perintah berikut untuk menjalankan sistem ANPR :"
echo "cd /home/yoeda/anpr-python && source venv/bin/activate && python main.py & cd /home/yoeda/anpr-laravel && php artisan serve --host=0.0.0.0 --port=8000"



