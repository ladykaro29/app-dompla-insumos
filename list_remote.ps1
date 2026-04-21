$ftp_user = 'ftp_insumos@domplacampo.com'
$ftp_pass = 'j0z^,R;}Z8ej'
$ftp_host = 'domplacampo.com'

$credentials = New-Object System.Net.NetworkCredential($ftp_user, $ftp_pass)

function Get-FTPListing($path) {
    Write-Host "Listing: $path"
    $url = "ftp://$ftp_host/$path"
    $request = [System.Net.FtpWebRequest]::Create($url)
    $request.Credentials = $credentials
    $request.Method = [System.Net.WebRequestMethods+Ftp]::ListDirectoryDetails
    
    try {
        $response = $request.GetResponse()
        $reader = New-Object System.IO.StreamReader($response.GetResponseStream())
        $data = $reader.ReadToEnd()
        $reader.Close()
        $response.Close()
        return $data
    } catch {
        Write-Host "Error listing ${path}: $($error[0])"
        return $null
    }
}

$root = Get-FTPListing ""
Write-Host "Root Contents:`n$root"

$public_html = Get-FTPListing "public_html"
Write-Host "public_html Contents:`n$public_html"

$insumos = Get-FTPListing "public_html/insumos"
Write-Host "public_html/insumos Contents:`n$insumos"
