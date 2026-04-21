# Deploy-SSH.ps1 - Deploy via SSH to the production server
# Run: .\Deploy-SSH.ps1

param(
    [string]$SSHHost = "domplacampo.com",
    [string]$SSHUser = "ftp_insumos",
    [string]$SSHPass = "j0z^,R;}Z8ej",
    [string]$RemotePath = "/home/hch0akjjbhb7/public_html/insumos",
    [int]$SSHPort = 22
)

Write-Host "==========================================" -ForegroundColor Cyan
Write-Host "SSH DEPLOYMENT SCRIPT" -ForegroundColor Cyan
Write-Host "==========================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "Target: $SSHUser@$SSHHost`:$RemotePath" -ForegroundColor Yellow
Write-Host ""

# Test SSH connection first
Write-Host "Testing SSH connection..." -ForegroundColor Green
$sshTest = ssh -o StrictHostKeyChecking=no -o UserKnownHostsFile=/dev/null -p $SSHPort "$SSHUser@$SSHHost" "echo 'SSH OK'" 2>&1

if ($LASTEXITCODE -ne 0) {
    Write-Host "ERROR: SSH connection failed!" -ForegroundColor Red
    Write-Host "Details: $sshTest" -ForegroundColor Red
    exit 1
}
Write-Host "✓ SSH connection successful" -ForegroundColor Green
Write-Host ""

# Upload critical files first
Write-Host "--- Step 1: Uploading .env (CRITICAL) ---" -ForegroundColor Cyan
if (Test-Path ".env") {
    scp -P $SSHPort -o StrictHostKeyChecking=no -o UserKnownHostsFile=/dev/null ".env" "$SSHUser@$SSHHost`:$RemotePath/.env" 2>&1
    if ($LASTEXITCODE -eq 0) {
        Write-Host "✓ .env uploaded" -ForegroundColor Green
    } else {
        Write-Host "✗ Failed to upload .env" -ForegroundColor Red
    }
} else {
    Write-Host "✗ .env file not found" -ForegroundColor Red
}

Write-Host ""
Write-Host "--- Step 2: Uploading .htaccess ---" -ForegroundColor Cyan
if (Test-Path ".htaccess") {
    scp -P $SSHPort -o StrictHostKeyChecking=no -o UserKnownHostsFile=/dev/null ".htaccess" "$SSHUser@$SSHHost`:$RemotePath/.htaccess" 2>&1
    if ($LASTEXITCODE -eq 0) {
        Write-Host "✓ .htaccess uploaded" -ForegroundColor Green
    } else {
        Write-Host "✗ Failed to upload .htaccess" -ForegroundColor Red
    }
} else {
    Write-Host "✗ .htaccess file not found" -ForegroundColor Red
}

Write-Host ""
Write-Host "--- Step 3: Uploading index.php ---" -ForegroundColor Cyan
if (Test-Path "index.php") {
    scp -P $SSHPort -o StrictHostKeyChecking=no -o UserKnownHostsFile=/dev/null "index.php" "$SSHUser@$SSHHost`:$RemotePath/index.php" 2>&1
    if ($LASTEXITCODE -eq 0) {
        Write-Host "✓ index.php uploaded" -ForegroundColor Green
    } else {
        Write-Host "✗ Failed to upload index.php" -ForegroundColor Red
    }
} else {
    Write-Host "✗ index.php file not found" -ForegroundColor Red
}

Write-Host ""
Write-Host "--- Step 4: Syncing app, config, public directories ---" -ForegroundColor Cyan

# Upload directories using SCP recursively
$dirs = @("app", "config", "public")
foreach ($dir in $dirs) {
    if (Test-Path $dir) {
        Write-Host "  Uploading $dir/..." -ForegroundColor Yellow
        scp -r -P $SSHPort -o StrictHostKeyChecking=no -o UserKnownHostsFile=/dev/null "$dir/*" "$SSHUser@$SSHHost`:$RemotePath/$dir/" 2>&1 | Out-Null
        if ($LASTEXITCODE -eq 0) {
            Write-Host "  ✓ $dir/ uploaded" -ForegroundColor Green
        }
    }
}

Write-Host ""
Write-Host "==========================================" -ForegroundColor Cyan
Write-Host "✓ Deployment complete!" -ForegroundColor Green
Write-Host "==========================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "Next steps:" -ForegroundColor Yellow
Write-Host "  1. Visit: https://insumos.domplacampo.com/test.php"
Write-Host "  2. Check: https://insumos.domplacampo.com/diag.php"
Write-Host "  3. Login: https://insumos.domplacampo.com/"
Write-Host ""
Write-Host "If you see errors, check the diagnostic report at /diag.php" -ForegroundColor Yellow
