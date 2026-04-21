$ftp_user = 'ftp_insumos@domplacampo.com'
$ftp_pass = 'j0z^,R;}Z8ej'
$ftp_host = 'domplacampo.com'
$credentials = New-Object System.Net.NetworkCredential($ftp_user, $ftp_pass)

function Get-PWD() {
    $request = [System.Net.FtpWebRequest]::Create("ftp://$ftp_host/")
    $request.Credentials = $credentials
    $request.Method = [System.Net.WebRequestMethods+Ftp]::PrintWorkingDirectory
    $response = $request.GetResponse()
    $reader = New-Object System.IO.StreamReader($response.GetResponseStream())
    Write-Host "PWD: $($reader.ReadToEnd())"
    $reader.Close()
    $response.Close()
}

Get-PWD
