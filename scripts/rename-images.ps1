Param(
  [string]$ImagesDir = "src/assets/images",
  [string]$Prefix = "img-",
  [string]$Ext = ".jpeg"
)

$ErrorActionPreference = 'Stop'

if (!(Test-Path $ImagesDir)) {
  throw "Directory not found: $ImagesDir"
}

$files = Get-ChildItem -Path $ImagesDir -Filter *.jpeg | Sort-Object Name
if ($files.Count -eq 0) {
  Write-Host "No .jpeg files found in $ImagesDir"
  exit 0
}

$i = 1
$map = @()
foreach ($f in $files) {
  $new = "{0}{1:D3}{2}" -f $Prefix, $i, $f.Extension
  $map += [PSCustomObject]@{ Old = $f.Name; New = $new }
  $i++
}

$map | Export-Csv -NoTypeInformation -Path (Join-Path $ImagesDir 'rename-map.csv')

foreach ($m in $map) {
  Rename-Item -Path (Join-Path $ImagesDir $m.Old) -NewName $m.New -Force
}

Write-Host ("Renamed {0} files in {1}" -f $files.Count, $ImagesDir)


