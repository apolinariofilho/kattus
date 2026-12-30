param([switch]$Update)
$ErrorActionPreference = 'Stop'

if (-not (Get-Command docker -ErrorAction SilentlyContinue)) { throw 'Instale o Docker Desktop e tente novamente.' }
docker compose version | Out-Null
if (-not (Test-Path '.env')) {
    if ($Update) { throw 'Não existe .env; use o instalador sem -Update na instalação inicial.' }
    Copy-Item '.env.example' '.env'
}
$lines = @(Get-Content '.env')
$values = @{}
foreach ($line in $lines) {
    if ($line -match '^([A-Z0-9_]+)=(.*)$') { $values[$matches[1]] = $matches[2] }
}
function Set-EnvValue([string]$Name, [string]$Value) {
    $script:lines = @($script:lines | Where-Object { $_ -notmatch ('^' + [regex]::Escape($Name) + '=') })
    $safe = $Value.Replace('"', '\"')
    $script:lines += "$Name=`"$safe`""
}
function New-Secret([int]$Length=48) {
    $bytes = [byte[]]::new($Length)
    [System.Security.Cryptography.RandomNumberGenerator]::Fill($bytes)
    [Convert]::ToBase64String($bytes).TrimEnd('=').Replace('+','A').Replace('/','B')
}
if (-not $values['APP_KEY']) {
    $keyBytes = [byte[]]::new(32)
    [System.Security.Cryptography.RandomNumberGenerator]::Fill($keyBytes)
    Set-EnvValue 'APP_KEY' ('base64:' + [Convert]::ToBase64String($keyBytes))
}
if (-not $values['DB_PASSWORD']) { Set-EnvValue 'DB_PASSWORD' (New-Secret) }
if (-not $values['DB_ROOT_PASSWORD']) { Set-EnvValue 'DB_ROOT_PASSWORD' (New-Secret) }
if (-not $values['ADMIN_EMAIL']) { Set-EnvValue 'ADMIN_EMAIL' 'admin@admin.com' }
if (-not $values['ADMIN_PASSWORD']) {
    $secure = Read-Host 'Defina a senha do admin@admin.com (não será incluída no Git)' -AsSecureString
    $ptr = [Runtime.InteropServices.Marshal]::SecureStringToBSTR($secure)
    try { $plain = [Runtime.InteropServices.Marshal]::PtrToStringBSTR($ptr) } finally { [Runtime.InteropServices.Marshal]::ZeroFreeBSTR($ptr) }
    if ([string]::IsNullOrWhiteSpace($plain)) { throw 'A senha não pode ficar vazia.' }
    Set-EnvValue 'ADMIN_PASSWORD' $plain
}
Set-Content -Path '.env' -Value $lines -Encoding utf8
docker compose up -d --build
if ($LASTEXITCODE -ne 0) { throw 'O deploy falhou. Consulte os logs com: docker compose logs -f app' }
Write-Host 'Kattus CRM ativo. Banco e arquivos ficam em volumes persistentes; atualizações não apagam esses dados.'
