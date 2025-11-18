#!/bin/bash
set -e
trap 'cleanup' INT TERM

PID_FILE="lpr_pids.txt"
LOG_DIR="logs"

# Function to check if a port is in use
is_listening() {
    ss -tln | grep -q ":$1\b"
}

cleanup() {
    echo -e "\n--- Shutting down all services... ---"
    if [ -f "$PID_FILE" ]; then
        PIDS_TO_KILL=$(cat $PID_FILE)
        kill -15 $PIDS_TO_KILL >/dev/null 2>&1
        sleep 2
        kill -9 $PIDS_TO_KILL >/dev/null 2>&1 || true
        rm "$PID_FILE"
    fi
    echo "All services stopped."
    exit 0
}

# --- Preparation ---
echo "--- LPR Platform Starter ---"
if [ ! -f "venv/bin/activate" ]; then
    echo "Error: Python venv not found. Run install.sh."
    exit 1
fi
source venv/bin/activate
mkdir -p "$LOG_DIR"
rm -f "$PID_FILE"

# --- Start Services with Health Checks ---
start_service() {
    local name="$1"
    local port="$2"
    local cmd="$3"

    echo "Starting $name (port $port)..."
    eval "$cmd" &
    local pid=$!
    echo $pid >> "$PID_FILE"

    echo "Waiting for $name to be ready..."
    for i in {1..20}; do
        if is_listening "$port"; then
            echo "$name is up and running on port $port."
            return 0
        fi
        sleep 1
    done
    echo "Error: $name failed to start on port $port."
    cat "$LOG_DIR/${name,,}_server.log" # Show log on failure
    exit 1
}

start_service "Backend" 8000 "uvicorn backend.main:app --host 0.0.0.0 --port 8000 > \"$LOG_DIR/backend_server.log\" 2>&1"
start_service "Gate Controller" 8001 "uvicorn gate-controller.gate_controller:app --host 0.0.0.0 --port 8001 > \"$LOG_DIR/gate_controller_server.log\" 2>&1"
start_service "Frontend" 5173 "(cd frontend && npm run dev > \"../$LOG_DIR/frontend_server.log\" 2>&1)"

echo "Starting plate detector simulator..."
python -u plate-detector/detector.py > "$LOG_DIR/plate_detector.log" 2>&1 &
echo $! >> "$PID_FILE"

# --- Monitoring ---
echo -e "\n--- All services are running. ---"
echo "Press Ctrl+C to stop all services."
wait
