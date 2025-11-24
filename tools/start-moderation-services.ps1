param(
    [string]$Secret = "",
    [string]$TextPort = "5057",
    [string]$ImagePort = "5058"
)

$ErrorActionPreference = "Stop"

function Start-ServiceInstance($servicePath, $port, $secret) {
    if (-not (Test-Path $servicePath)) {
        throw "Service path not found: $servicePath"
    }

    Push-Location $servicePath
    try {
        if (-not (Test-Path ".venv")) {
            Write-Host "Creating venv in $servicePath" -ForegroundColor Cyan
            python -m venv .venv
        }
    .\.venv\Scripts\Activate.ps1
    Write-Host "Installing requirements in $servicePath" -ForegroundColor Cyan
        pip install --upgrade pip | Out-Null
        pip install -r requirements.txt | Out-Null

    # Build the command string for the child PowerShell
    $envSet = ""
    if ($secret -ne "") { $envSet = "`$env:INTERNAL_SECRET='$secret'; " }
    $cmd = "cd '$servicePath'; ./.venv/Scripts/Activate.ps1; ${envSet}`$env:PYTHONUNBUFFERED='1'; uvicorn app:app --host 127.0.0.1 --port $port --log-level warning"

    Write-Host "Starting uvicorn on 127.0.0.1:$port" -ForegroundColor Green
    Start-Process -WindowStyle Minimized powershell -ArgumentList @('-NoProfile', '-Command', $cmd)
    } finally {
        Pop-Location
    }
}

$root = Split-Path -Parent $MyInvocation.MyCommand.Path
$textPath = Join-Path $root "semantic_moderation"
$imagePath = Join-Path $root "image_moderation"

Start-ServiceInstance -servicePath $textPath -port $TextPort -secret $Secret
Start-ServiceInstance -servicePath $imagePath -port $ImagePort -secret $Secret

Write-Host "Both services initiated. Use Test-NetConnection 127.0.0.1 -Port $TextPort / $ImagePort to verify." -ForegroundColor Yellow
