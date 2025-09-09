# Script PowerShell para executar o servidor PHP embutido
# CRUD de Contatos - PHP 7.4 + SQLite

Write-Host "=== CRUD de Contatos - Servidor PHP ===" -ForegroundColor Green
Write-Host ""

# Verificar se o PHP está instalado no caminho esperado
$phpPath = "C:\php74\php.exe"
if (-not (Test-Path $phpPath)) {
    Write-Host "ERRO: PHP não encontrado em $phpPath" -ForegroundColor Red
    Write-Host "Verifique se o PHP 7.4 está instalado corretamente." -ForegroundColor Yellow
    Read-Host "Pressione Enter para sair"
    exit 1
}

# Verificar extensões necessárias
Write-Host "Verificando extensões PHP..." -ForegroundColor Yellow
$extensions = & $phpPath -m | Select-String "sqlite"
if (-not $extensions) {
    Write-Host "AVISO: Extensões SQLite não encontradas!" -ForegroundColor Red
    Write-Host "Verifique se pdo_sqlite e sqlite3 estão habilitadas no php.ini" -ForegroundColor Yellow
    Write-Host ""
} else {
    Write-Host "✓ Extensões SQLite encontradas:" -ForegroundColor Green
    $extensions | ForEach-Object { Write-Host "  - $($_.Line)" -ForegroundColor Cyan }
    Write-Host ""
}

# Iniciar servidor
Write-Host "Iniciando servidor PHP em http://localhost:8000" -ForegroundColor Green
Write-Host "Pressione Ctrl+C para parar o servidor" -ForegroundColor Yellow
Write-Host ""

try {
    & $phpPath -S localhost:8000
} catch {
    Write-Host "Erro ao iniciar servidor: $($_.Exception.Message)" -ForegroundColor Red
    Read-Host "Pressione Enter para sair"
}

