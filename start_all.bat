@echo off
echo --- LPR Platform Starter for Windows ---

REM --- Preparation ---
echo Activating virtual environment...
if not exist "venv\\Scripts\\activate.bat" (
    echo Error: Python virtual environment not found. Please run install.bat first.
    pause
    exit /b
)
call venv\\Scripts\\activate.bat

echo.
echo --- Starting All Services in Separate Windows ---

REM Each service will run in its own command prompt window.
REM Closing the window will terminate the service.

echo Starting main backend service (port 8000)...
start "Backend" cmd /k "uvicorn backend.main:app --host 0.0.0.0 --port 8000"

echo Starting gate controller service (port 8001)...
start "Gate Controller" cmd /k "uvicorn gate-controller.gate_controller:app --host 0.0.0.0 --port 8001"

echo Starting plate detector simulator...
start "Plate Detector" cmd /k "python -u plate-detector/detector.py"

echo Starting frontend dev server (port 5173)...
start "Frontend" cmd /k "cd frontend && npm run dev"

echo.
echo --- All services are starting in new windows. ---
echo You can stop all services by closing each command window.
