param(
    [string]$RepoName = "myshop",
    [string]$Visibility = "public",
    [string]$Branch = "main"
)

if (-not (Get-Command gh -ErrorAction SilentlyContinue)) {
    Write-Error "gh CLI not found. Install from https://cli.github.com/ and authenticate (gh auth login)."
    exit 1
}

if (-not (Test-Path -Path .git)) {
    git init
    git add .
    git commit -m "Initial commit: Symfony e-commerce demo"
    git branch -M $Branch
}

gh repo create $RepoName --$Visibility --source=. --remote=origin --push
Write-Host "Repository created and pushed to origin/$Branch."