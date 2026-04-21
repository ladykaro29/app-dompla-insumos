$ftp_user = 'ftp_insumos@domplacampo.com'
$ftp_pass = 'j0z^,R;}Z8ej'
$ftp_host = 'domplacampo.com'
$remote_dir = '' # El usuario FTP ya apunta a la carpeta correcta

$exclude = @('.git', '.claude', '.gemini', 'Documentacion', '.env.example', 'deploy.py', 'deploy.ps1', 'implementation_plan.md', 'index.html', 'root_test.php', 'db_test*', '.htaccess.off', '.htaccess.bak')

function Upload-File($localPath, $remotePath) {
    Write-Host "Uploading $localPath to $remotePath"
    $full_url = "ftp://$ftp_host/$remotePath"
    # Use -T to upload file. Use --ftp-create-dirs to handle missing directories
    curl.exe -u "$($ftp_user):$($ftp_pass)" --ftp-create-dirs -T "$localPath" "$full_url"
}

Get-ChildItem -Path . -Recurse | ForEach-Object {
    $item = $_
    $relativePath = $item.FullName.Substring((Get-Item .).FullName.Length + 1)
    
    # Check if part of exclusion
    $skip = $false
    foreach ($ex in $exclude) {
        if ($relativePath.StartsWith($ex)) {
            $skip = $true
            break
        }
    }
    
    if (-not $skip -and -not $item.PSIsContainer) {
        $remotePath = "$remote_dir/$relativePath".Replace('\', '/')
        Upload-File $item.FullName $remotePath
    }
}
