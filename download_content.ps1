$urls = @(
"https://www.Alogotriton.com/",
"https://www.Alogotriton.com/About%20us.html",
"https://www.Alogotriton.com/Contact%20us.html",
"https://www.Alogotriton.com/API%20Services.html",
"https://www.Alogotriton.com/apipricing.html",
"https://www.Alogotriton.com/Blog.html",
"https://www.Alogotriton.com/Payment.html",
"https://www.Alogotriton.com/Terms%20and%20condition.html",
"https://www.Alogotriton.com/Helpcenter.html",
"https://www.Alogotriton.com/refund%20and%20cancellation%20policy.html",
"https://www.Alogotriton.com/Disclaimer.html",
"https://www.Alogotriton.com/Privacy%20policies.html",
"https://www.Alogotriton.com/Grievance%20addressal.html"
)

foreach ($url in $urls) {
    $pathParts = $url -split '/'
    $lastPart = $pathParts[-1]
    if ($lastPart -eq "") { $filename = "home.html" }
    else {
        $filename = [System.Net.WebUtility]::UrlDecode($lastPart)
        if (-not $filename.EndsWith('.html')) { $filename += ".html" }
    }
    try {
        Invoke-WebRequest -Uri $url -OutFile $filename
    } catch {
        Write-Host "Failed to download $url"
    }
}
