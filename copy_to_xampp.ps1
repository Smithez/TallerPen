# Copiar proyecto "App ciber" a la carpeta htdocs de XAMPP
# Uso: ejecutar desde PowerShell con permisos de usuario (no necesariamente administrador)

$source = 'C:\Users\USUARIO\Documents\PROYECTOS\App ciber'
$destination = 'C:\xampp\htdocs\App ciber'

Write-Host "Origen: $source"
Write-Host "Destino: $destination"

if (-not (Test-Path $source)) {
    Write-Error "La carpeta de origen no existe: $source"
    exit 1
}

if (-not (Test-Path 'C:\xampp\htdocs')) {
    Write-Error "No se encontró la carpeta C:\xampp\htdocs. ¿XAMPP está instalado en C:\xampp?"
    exit 1
}

# Crear carpeta destino si no existe
if (-not (Test-Path $destination)) {
    New-Item -ItemType Directory -Path $destination -Force | Out-Null
    Write-Host "Carpeta destino creada: $destination"
}

# Copiar todo el contenido (sobrescribe si ya existe)
Write-Host "Copiando archivos..."
Copy-Item -Path (Join-Path $source '*') -Destination $destination -Recurse -Force -Verbose

Write-Host "Copia completada. Archivos copiados a: $destination"
Write-Host "Ahora inicia XAMPP (Apache y MySQL) y visita: http://localhost/App%20ciber/"