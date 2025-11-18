@echo off
echo --- LPR Platform Installer for Windows ---

REM --- Python Virtual Environment Setup ---
if not exist "venv" (
    echo Creating Python virtual environment...
    python -m venv venv
) else (
    echo Python virtual environment already exists.
)

REM Activate the virtual environment for this script
call venv\Scripts\activate.bat

echo --- Installing Python Dependencies ---
echo Installing backend requirements...
pip install -r backend/requirements.txt

echo Installing plate-detector requirements...
pip install -r plate-detector/requirements.txt

echo Installing gate-controller requirements...
pip install -r gate-controller/requirements.txt

echo --- Installing Frontend Dependencies ---
if exist "frontend\\node_modules" (
    echo Frontend dependencies already installed. Skipping.
) else (
    echo Installing frontend dependencies (this may take a while)...
    cd frontend
    call npm install
    cd ..
)

echo.
echo --- Installation Complete! ---
echo To start all services, run: start_all.bat
pause
