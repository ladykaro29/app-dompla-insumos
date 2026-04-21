$ftp_user = 'ftp_insumos@domplacampo.com'
$ftp_pass = 'j0z^,R;}Z8ej'
$ftp_host = 'domplacampo.com'

# Create empty files locally
"" | Out-File -FilePath "empty.htaccess" -Encoding ascii

# Upload to root and public
curl.exe -u "$($ftp_user):$($ftp_pass)" -T "empty.htaccess" "ftp://$ftp_host/public_html/insumos/.htaccess"
curl.exe -u "$($ftp_user):$($ftp_pass)" -T "empty.htaccess" "ftp://$ftp_host/public_html/insumos/public/.htaccess"
