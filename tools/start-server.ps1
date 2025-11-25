# Start-server.ps1
# Helper: clears sessions then starts the Laravel dev server on port 8000.
# Usage: Open PowerShell in the project root and run: .\tools\start-server.ps1

Write-Output "Running session clear before starting the server..."
php artisan session:clear

Write-Output "Starting Laravel dev server on http://127.0.0.1:8000"
$process = Start-Process -FilePath php -ArgumentList "artisan","serve","--host=127.0.0.1","--port=8000" -NoNewWindow -PassThru

try {
	# Wait until server process exits (e.g., Ctrl+C in console)
	Wait-Process -Id $process.Id
} finally {
	Write-Output "Server stopped. Clearing sessions to auto-logout..."
	php artisan session:clear
	Write-Output "Done."
}
