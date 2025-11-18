@echo off
echo --- Stopping All LPR Platform Services ---

echo.
echo Stopping uvicorn processes (Backend and Gate Controller)...
taskkill /IM uvicorn.exe /F /T > nul 2>&1
REM Uvicorn often runs under the main python interpreter, so we need to be more specific
for /f "tokens=2" %%i in ('tasklist /v /fi "imagename eq python.exe" /fi "windowtitle eq Backend" ^| find "python.exe"') do (
    taskkill /pid %%i /f
)
for /f "tokens=2" %%i in ('tasklist /v /fi "imagename eq python.exe" /fi "windowtitle eq Gate Controller" ^| find "python.exe"') do (
    taskkill /pid %%i /f
)


echo.
echo Stopping Plate Detector simulator...
for /f "tokens=2" %%i in ('tasklist /v /fi "imagename eq python.exe" /fi "windowtitle eq Plate Detector" ^| find "python.exe"') do (
    taskkill /pid %%i /f
)

echo.
echo Stopping frontend dev server (Node.js)...
for /f "tokens=2" %%i in ('tasklist /v /fi "imagename eq node.exe" /fi "windowtitle eq Frontend" ^| find "node.exe"') do (
    taskkill /pid %%i /f
)
REM Sometimes npm starts node without a clear window title link
taskkill /IM node.exe /F > nul 2>&1

echo.
echo --- All services stopped. ---
pause
