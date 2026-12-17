Set-Location $PSScriptRoot
Write-Host 'Start ./start-local.ps1 in another terminal for the PHP backend.'
& node "$PSScriptRoot\node_modules\vite\bin\vite.js" --host 127.0.0.1 --port 5173 --strictPort
