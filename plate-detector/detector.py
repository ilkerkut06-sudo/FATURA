import requests
import time
import random
import string
import schedule

BACKEND_URL = "http://localhost:8000/api/logs/"

def generate_random_plate():
    """Generates a random Turkish license plate."""
    city_code = str(random.randint(1, 81)).zfill(2)
    letters = ''.join(random.choices(string.ascii_uppercase, k=random.choice([2, 3])))
    numbers = str(random.randint(10, 9999)).zfill(random.choice([2, 3, 4]))
    return f"{city_code}{letters}{numbers}"

def simulate_plate_detection():
    """Simulates a plate detection event and sends it to the backend."""
    plate = generate_random_plate()
    vehicle_types = ["registered", "guest", "banned"]
    cameras = ["Giris Kamerasi 1", "Cikis Kamerasi A", "Otopark Giris"]
    gates = ["Ana Kapi", "Personel Kapisi", "Otopark Cikis"]

    log_data = {
        "plate": plate,
        "owner_name": random.choice(["Ahmet Yilmaz", "Ayse Kaya", "Misafir Arac", "Tanimlanamadi", "Mehmet Ozturk"]),
        "vehicle_type": random.choice(vehicle_types),
        "camera_name": random.choice(cameras),
        "gate_name": random.choice(gates),
        "gate_action_result": "success" if random.random() > 0.1 else "failed",
        "ocr_confidence": round(random.uniform(0.85, 0.99), 2)
    }

    try:
        response = requests.post(BACKEND_URL, json=log_data)
        if response.status_code == 200:
            print(f"Successfully sent log for plate: {log_data['plate']}")
        else:
            print(f"Failed to send log. Status code: {response.status_code}, Response: {response.text}")
    except requests.exceptions.RequestException as e:
        print(f"Error connecting to backend: {e}")

def main():
    print("Starting plate detection simulator...")
    # Run once immediately
    simulate_plate_detection()

    # Schedule to run every 5 seconds
    schedule.every(5).seconds.do(simulate_plate_detection)

    while True:
        schedule.run_pending()
        time.sleep(1)

if __name__ == "__main__":
    main()
