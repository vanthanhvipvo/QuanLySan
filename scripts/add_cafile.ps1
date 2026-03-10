$txt = @"
; Added by script - CA bundle path
openssl.cafile = "D:\DoAn\QuanLySan\extras\ssl\cacert.pem"
curl.cainfo = "D:\DoAn\QuanLySan\extras\ssl\cacert.pem"
"@

Add-Content -Path 'C:\xampp2\php\php.ini' -Value $txt
Write-Output 'Appended CA config to php.ini'
