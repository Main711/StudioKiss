@echo off
setlocal
cd /d "%~dp0"
where node >nul 2>nul
if errorlevel 1 (
  echo Install Node.js 24 LTS and run START.bat again.
  pause
  exit /b 1
)
if not exist "node_modules\.bin\wp-playground-cli.cmd" (
  call npm ci --no-audit --no-fund
  if errorlevel 1 (
    echo Installation failed. See README.md.
    pause
    exit /b 1
  )
)
echo StudioKiss: http://127.0.0.1:9400/
echo WordPress admin: http://127.0.0.1:9400/wp-admin/
echo Press Ctrl+C to stop.
call npm start
pause
