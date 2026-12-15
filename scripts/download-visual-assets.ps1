$ErrorActionPreference = 'Stop'
Set-StrictMode -Version Latest

$repoRoot = Split-Path -Parent $PSScriptRoot
$targetFolder = Join-Path $repoRoot 'public\images\components'
New-Item -ItemType Directory -Path $targetFolder -Force | Out-Null

$assets = @(
    @{ Name = 'cpu.jpg'; Url = 'https://images.pexels.com/photos/30083229/pexels-photo-30083229.jpeg?auto=compress&cs=tinysrgb&w=1200&h=900&fit=crop' },
    @{ Name = 'gpu.jpg'; Url = 'https://images.pexels.com/photos/6704945/pexels-photo-6704945.jpeg?auto=compress&cs=tinysrgb&w=1200&h=900&fit=crop' },
    @{ Name = 'ram.jpg'; Url = 'https://images.pexels.com/photos/34301923/pexels-photo-34301923.jpeg?auto=compress&cs=tinysrgb&w=1200&h=900&fit=crop' },
    @{ Name = 'motherboard.jpg'; Url = 'https://images.pexels.com/photos/37368175/pexels-photo-37368175.jpeg?auto=compress&cs=tinysrgb&w=1200&h=900&fit=crop' },
    @{ Name = 'storage.jpg'; Url = 'https://images.pexels.com/photos/28666524/pexels-photo-28666524.jpeg?auto=compress&cs=tinysrgb&w=1200&h=900&fit=crop' },
    @{ Name = 'psu.jpg'; Url = 'https://images.pexels.com/photos/35147159/pexels-photo-35147159.jpeg?auto=compress&cs=tinysrgb&w=1200&h=900&fit=crop' },
    @{ Name = 'cooling.jpg'; Url = 'https://images.pexels.com/photos/15860738/pexels-photo-15860738.jpeg?auto=compress&cs=tinysrgb&w=1200&h=900&fit=crop' },
    @{ Name = 'case.jpg'; Url = 'https://images.pexels.com/photos/34338616/pexels-photo-34338616.jpeg?auto=compress&cs=tinysrgb&w=1200&h=900&fit=crop' },
    @{ Name = 'hero.jpg'; Url = 'https://images.pexels.com/photos/13071305/pexels-photo-13071305.jpeg?auto=compress&cs=tinysrgb&w=1600&h=1000&fit=crop' }
)

$downloaded = 0
$skipped = 0
$failed = @()

foreach ($asset in $assets) {
    $destination = Join-Path $targetFolder $asset.Name

    if (Test-Path $destination) {
        $existing = Get-Item $destination
        if ($existing.Length -gt 15000) {
            Write-Host ("SKIP  {0} already exists ({1:N0} KB)" -f $asset.Name, ($existing.Length / 1KB))
            $skipped++
            continue
        }
        Remove-Item $destination -Force
    }

    try {
        Write-Host ("GET   {0}" -f $asset.Name)
        Invoke-WebRequest -Uri $asset.Url -OutFile $destination -UseBasicParsing -Headers @{
            'User-Agent' = 'Mozilla/5.0'
        }

        $bytes = [System.IO.File]::ReadAllBytes($destination)
        $isJpeg = $bytes.Length -gt 15000 -and $bytes[0] -eq 0xFF -and $bytes[1] -eq 0xD8

        if (-not $isJpeg) {
            Remove-Item $destination -Force -ErrorAction SilentlyContinue
            throw 'The downloaded response is not a valid JPEG image.'
        }

        Write-Host ("OK    {0} ({1:N0} KB)" -f $asset.Name, ($bytes.Length / 1KB))
        $downloaded++
    }
    catch {
        Remove-Item $destination -Force -ErrorAction SilentlyContinue
        Write-Warning ("FAILED {0}: {1}" -f $asset.Name, $_.Exception.Message)
        $failed += $asset.Name
    }
}

Write-Host ''
Write-Host ("Downloaded: {0} | Already present: {1} | Failed: {2}" -f $downloaded, $skipped, $failed.Count)
Write-Host ("Image folder: {0}" -f $targetFolder)

if ($failed.Count -gt 0) {
    Write-Warning 'Some images could not be downloaded. The original SVG illustrations remain available as fallbacks.'
    exit 1
}
