#!/bin/bash
set -e # Exit immediately if a command exits with a non-zero status.

echo "--- LPR Platform Installer for Linux ---"

# --- Python Virtual Environment Setup ---
echo "Removing existing virtual environment if it exists..."
rm -rf venv
echo "Creating a fresh Python virtual environment..."
python3 -m venv venv

# Activate the virtual environment for this script
source venv/bin/activate

echo "--- Installing Python Dependencies ---"
echo "Installing backend requirements..."
pip install -r backend/requirements.txt

echo "Installing plate-detector requirements..."
pip install -r plate-detector/requirements.txt

echo "Installing gate-controller requirements..."
pip install -r gate-controller/requirements.txt

echo "Installing Playwright for verification..."
pip install playwright
playwright install --with-deps

echo "--- Installing Frontend Dependencies ---"
if [ -d "frontend/node_modules" ]; then
    echo "Frontend dependencies already installed. Skipping."
else
    echo "Installing frontend dependencies (this may take a while)..."
    (cd frontend && npm install)
fi


# --- Final Steps ---
echo "Making start script executable..."
chmod +x start_all.sh

echo -e "\n--- Installation Complete! ---"
echo "To start all services, run: ./start_all.sh"
