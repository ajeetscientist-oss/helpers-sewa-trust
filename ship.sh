#!/bin/bash
# Helper Seva Trust - Local Ship Script
# इसे अपनी स्थानीय मशीन से चलाएँ: bash ship.sh
set -e

SERVER_IP="200.97.164.91"
SERVER_USER="root"
DEPLOY_PATH="/var/www/helperssewatrust.org"

echo "🚀 Shipping local changes to Server ($SERVER_IP)..."

# 1. Check for uncommitted changes
if [ -n "$(git status --porcelain)" ]; then
    echo "📝 Uncommitted changes found. Committing..."
    git add .
    
    # Prompt for commit message or use default
    read -p "Enter commit message (default: 'Auto-deploy updates'): " commit_msg
    if [ -z "$commit_msg" ]; then
        commit_msg="Auto-deploy updates"
    fi
    
    git commit -m "$commit_msg"
fi

# 2. Push to remote Git
echo "📤 Pushing changes to remote main branch..."
git push origin main

# 3. Trigger remote deploy script via SSH
echo "⚡ Connecting to VPS via SSH to run deploy.sh..."
ssh -o ConnectTimeout=10 -t ${SERVER_USER}@${SERVER_IP} "bash ${DEPLOY_PATH}/deploy.sh"

echo "🎉 Shipping Complete! App is live at https://www.helperssewatrust.org"
