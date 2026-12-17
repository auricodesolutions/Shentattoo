param([int]$Port = 8091)
& 'C:\xampp\php\php.exe' -d extension=gd -S "127.0.0.1:$Port" -t "$PSScriptRoot\dist" "$PSScriptRoot\dist\router.php"

