$ftp_user = 'ftp_insumos@domplacampo.com'
$ftp_pass = 'j0z^,R;}Z8ej'
$ftp_host = 'domplacampo.com'
$remote_dir = 'public_html/insumos'

$credentials = New-Object System.Net.NetworkCredential($ftp_user, $ftp_pass)

# Upload index.php
Write-Host "Uploading index.php..."
$url_index = "ftp://$ftp_host/$remote_dir/index.php"
curl.exe -u "$($ftp_user):$($ftp_pass)" -T "index.php" "$url_index"

# Rename .htaccess to .htaccess.bak
Write-Host "Renaming .htaccess..."
$url_rename = "ftp://$ftp_host/$remote_dir/.htaccess"
$request = [System.Net.FtpWebRequest]::Create($url_rename)
$request.Credentials = $credentials
$request.Method = [System.Net.WebRequestMethods+Ftp]::Rename
$request.RenameTo = ".htaccess.bak"
try {
    $response = $request.GetResponse()
    $response.Close()
} catch {
    Write-Host "Rename failed (maybe file doesn't exist or already renamed)"
}
