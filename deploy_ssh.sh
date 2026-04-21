#!/bin/bash
# deploy_ssh.sh - Deploy via SSH to the server
# Usage: bash deploy_ssh.sh

# Configuration
SSH_HOST="domplacampo.com"
SSH_USER="ftp_insumos"
SSH_PORT="22"
REMOTE_PATH="/home/hch0akjjbhb7"  # Change this to your actual document root

echo "=========================================="
echo "SSH DEPLOYMENT SCRIPT"
echo "=========================================="
echo "Target: $SSH_USER@$SSH_HOST:$REMOTE_PATH"
echo ""

# Check if we can connect
echo "Testing SSH connection..."
ssh -p $SSH_PORT $SSH_USER@$SSH_HOST "echo 'SSH connection OK'" || {
    echo "ERROR: Cannot connect via SSH"
    echo "Please check:"
    echo "  1. Host: $SSH_HOST"
    echo "  2. User: $SSH_USER"
    echo "  3. Port: $SSH_PORT"
    exit 1
}

echo ""
echo "--- Step 1: Uploading .env (CRITICAL) ---"
scp -P $SSH_PORT .env $SSH_USER@$SSH_HOST:$REMOTE_PATH/.env || {
    echo "ERROR: Failed to upload .env"
    exit 1
}
echo "✓ .env uploaded"

echo ""
echo "--- Step 2: Uploading .htaccess ---"
scp -P $SSH_PORT .htaccess $SSH_USER@$SSH_HOST:$REMOTE_PATH/.htaccess || {
    echo "ERROR: Failed to upload .htaccess"
    exit 1
}
echo "✓ .htaccess uploaded"

echo ""
echo "--- Step 3: Uploading index.php ---"
scp -P $SSH_PORT index.php $SSH_USER@$SSH_HOST:$REMOTE_PATH/index.php || {
    echo "ERROR: Failed to upload index.php"
    exit 1
}
echo "✓ index.php uploaded"

echo ""
echo "--- Step 4: Syncing app, config, public directories ---"
rsync -avz -e "ssh -p $SSH_PORT" \
    --exclude='.git' \
    --exclude='.claude' \
    --exclude='node_modules' \
    --exclude='*.py' \
    --exclude='*.ps1' \
    --exclude='test*' \
    app/ config/ public/ \
    $SSH_USER@$SSH_HOST:$REMOTE_PATH/ || {
    echo "ERROR: Failed to sync directories"
    exit 1
}
echo "✓ Directories synced"

echo ""
echo "=========================================="
echo "✓ Deployment complete!"
echo "=========================================="
echo ""
echo "Next steps:"
echo "1. Visit: https://insumos.domplacampo.com/test.php"
echo "2. Check: https://insumos.domplacampo.com/diag.php"
echo "3. Login: https://insumos.domplacampo.com/"
echo ""
