$ErrorActionPreference = 'Stop'

$adresse = (Read-Host 'Adresse Gmail expediteur').Trim()
if ($adresse -notmatch '^[^@\s]+@gmail\.com$') {
    throw 'Saisissez une adresse @gmail.com valide.'
}

$secret = Read-Host 'Mot de passe application Google' -AsSecureString
$motDePasse = [System.Net.NetworkCredential]::new('', $secret).Password -replace '\s', ''
if ($motDePasse.Length -ne 16) {
    throw 'Le mot de passe application Google doit contenir 16 caracteres.'
}

$dossier = Join-Path $env:LOCALAPPDATA 'SDoc'
$null = New-Item -ItemType Directory -Path $dossier -Force
$destination = Join-Path $dossier 'gmail.json'
$configuration = @{ email = $adresse; password = $motDePasse } | ConvertTo-Json
[IO.File]::WriteAllText($destination, $configuration)
Write-Host 'Configuration Gmail enregistree. Rechargez le formulaire SDoc.'
