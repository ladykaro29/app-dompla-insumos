$ftp_user = 'ftp_insumos@domplacampo.com'
$ftp_pass = 'j0z^,R;}Z8ej'
$ftp_host = 'domplacampo.com'
$remote_dir = 'public_html/insumos'

Write-Host "Restoring .htaccess files to $ftp_host..."

# Upload root .htaccess
$root_htaccess = ".htaccess"
$remote_root_url = "ftp://$ftp_host/$remote_dir/.htaccess"
curl.exe -u "$($ftp_user):$($ftp_pass)" -T "$root_htaccess" "$remote_root_url"

# Upload public/.htaccess
$public_htaccess = "public/.htaccess"
$remote_public_url = "ftp://$ftp_host/$remote_dir/public/.htaccess"
curl.exe -u "$($ftp_user):$($ftp_pass)" -T "$public_htaccess" "$remote_public_url"

Write-Host "Done! Please check if the site is now visible."
