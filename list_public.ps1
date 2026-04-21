$ftp_user = 'ftp_insumos@domplacampo.com'
$ftp_pass = 'j0z^,R;}Z8ej'
$ftp_host = 'domplacampo.com'
$url = "ftp://$ftp_host/public_html/insumos/public/"
$credentials = New-Object System.Net.NetworkCredential($ftp_user, $ftp_pass)
$request = [System.Net.FtpWebRequest]::Create($url)
$request.Credentials = $credentials
$request.Method = [System.Net.WebRequestMethods+Ftp]::ListDirectory
$response = $request.GetResponse()
$reader = New-Object System.IO.StreamReader($response.GetResponseStream())
$reader.ReadToEnd()
$reader.Close()
$response.Close()
