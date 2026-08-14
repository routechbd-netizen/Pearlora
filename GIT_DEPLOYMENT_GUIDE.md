# Git Deployment to Hostinger Guide

## Option 1: Hostinger Git Integration (Recommended)

Hostinger supports Git deployment directly from GitHub.

### Step 1: Initialize Git Repository
```bash
cd c:\xampp\htdocs\ecommerce
git init
git add .
git commit -m "Initial commit"
```

### Step 2: Create GitHub Repository
1. Go to https://github.com/new
2. Create a new repository (e.g., `pearlora-ecommerce`)
3. Don't initialize with README (we already have files)

### Step 3: Connect to GitHub
```bash
git remote add origin https://github.com/YOUR_USERNAME/pearlora-ecommerce.git
git branch -M main
git push -u origin main
```

### Step 4: Set up Hostinger Git Deployment
1. Log in to Hostinger hPanel
2. Go to Websites → Manage → Git
3. Click "Connect to Git"
4. Enter your GitHub repository URL
5. Select branch: `main`
6. Select deployment folder: `public_html`
7. Click "Connect"

### Step 5: Automatic Deployment
- Now when you push changes to GitHub, Hostinger will automatically deploy
- You can also trigger manual deployment from hPanel

## Workflow for Updates

1. Make changes locally
2. Commit changes:
```bash
git add .
git commit -m "Your commit message"
```
3. Push to GitHub:
```bash
git push
```
4. Hostinger automatically deploys within a few minutes

## Important Notes

### Config File Handling
The `config/config.php` is in `.gitignore` to prevent overwriting production settings.

**For first deployment:**
1. Upload `config/config.php` manually to Hostinger via FTP/File Manager
2. Set production database credentials

**For future deployments:**
- Config file won't be overwritten
- Only code changes will be deployed

### Database Changes
If you make database schema changes:
1. Export the SQL changes
2. Apply them manually in Hostinger phpMyAdmin
3. Or create migration scripts

### File Uploads
User uploaded images are in `assets/images/uploads/` which is excluded from Git.
- These files won't be synced
- They remain on the server

## Option 2: Manual FTP Sync (Alternative)

If Git deployment doesn't work, use FileZilla:

1. Install FileZilla
2. Configure with Hostinger FTP credentials (from hPanel)
3. Sync local files to `public_html`
4. Exclude `config/config.php` from sync

## Option 3: CI/CD with GitHub Actions (Advanced)

For automated testing and deployment, you can set up GitHub Actions.

Create `.github/workflows/deploy.yml`:
```yaml
name: Deploy to Hostinger

on:
  push:
    branches: [ main ]

jobs:
  deploy:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v2
      - name: Deploy via FTP
        uses: SamKirkland/FTP-Deploy-Action@4.3.0
        with:
          server: ftp.pearlorabd.shop
          username: ${{ secrets.FTP_USERNAME }}
          password: ${{ secrets.FTP_PASSWORD }}
          server-dir: /public_html/
```

## Quick Start Commands

```bash
# Initialize Git
git init

# Add all files
git add .

# Commit
git commit -m "Initial commit"

# Add remote
git remote add origin https://github.com/YOUR_USERNAME/pearlora-ecommerce.git

# Push
git push -u origin main

# Future updates
git add .
git commit -m "Update feature"
git push
```

## Troubleshooting

### Deployment not triggering
- Check if Git is connected in Hostinger hPanel
- Verify branch name matches (main vs master)
- Check GitHub repository is public or SSH key is configured

### Config file overwritten
- Ensure `config/config.php` is in `.gitignore`
- Manually restore config on Hostinger

### Database connection errors
- Verify Hostinger database credentials
- Check if database exists in Hostinger
- Ensure database user has proper permissions
