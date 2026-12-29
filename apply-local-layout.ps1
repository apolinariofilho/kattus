$ErrorActionPreference = 'Stop'

$container = 'krayin-crm'
$appRoot = '/var/www/html/laravel-crm'
$layoutRoot = 'packages/Webkul/Admin/src/Resources/views/components/layouts'
$files = @(
    "$layoutRoot/index.blade.php",
    "$layoutRoot/header/index.blade.php",
    "$layoutRoot/sidebar/index.blade.php"
)

foreach ($file in $files) {
    $source = Join-Path $PSScriptRoot $file
    if (-not (Test-Path -LiteralPath $source)) {
        throw "Arquivo não encontrado: $source"
    }

    docker cp $source "${container}:${appRoot}/$file"
    if ($LASTEXITCODE -ne 0) {
        throw "Falha ao copiar $file para o contêiner $container."
    }
}

docker exec -w $appRoot $container php artisan view:clear
if ($LASTEXITCODE -ne 0) {
    throw 'Falha ao limpar o cache das telas.'
}

Write-Host 'Layout atualizado no servidor local. Recarregue a página com Ctrl+F5.'
