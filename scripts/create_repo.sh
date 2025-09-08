#!/usr/bin/env bash
set -euo pipefail

REPO_NAME=${1:-myshop}
VISIBILITY=${2:-public}
BRANCH=${3:-main}

echo "Creating GitHub repo '$REPO_NAME' with visibility '$VISIBILITY'..."

if ! command -v gh >/dev/null 2>&1; then
  echo "gh CLI not found. Install from https://cli.github.com/ and authenticate (gh auth login)." >&2
  exit 1
fi

# Initialize git if needed
if [ ! -d .git ]; then
  git init
  git add .
  git commit -m "Initial commit: Symfony e-commerce demo"
  git branch -M "$BRANCH"
fi

# Create repo and push
gh repo create "$REPO_NAME" --"$VISIBILITY" --source=. --remote=origin --push

echo "Repository created and pushed to origin/$BRANCH."