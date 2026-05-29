# Quick Deployment Guide

This guide will help you deploy your Vue.js + Node.js application to various hosting providers.

## 🚀 Render.com (Recommended - Best Value)

### Step 1: Prepare Your Project
1. Make sure your `package.json` has:
   ```json
   {
     "scripts": {
       "start": "node server.js",
       "build": "vite build"
     }
   }
   ```

### Step 2: Deploy to Render
1. **Sign up** at [render.com](https://render.com)
2. **Click "New +"** → **"Web Service"**
3. **Connect your Git repository** (GitHub/GitLab/Bitbucket)
4. **Configure your service**:
   - **Name**: build-and-save-construction
   - **Environment**: Node
   - **Build Command**: `npm install && npm run build`
   - **Start Command**: `npm start`
   - **Plan**: Free (or $7/month for always-on)

5. **Add Environment Variables** (if needed):
   - `NODE_ENV=production`
   - `PORT` (auto-set by Render)
   - `SMTP_HOST` (if using email)
   - `SMTP_USER` (if using email)
   - `SMTP_PASS` (if using email)
   - `CONTACT_EMAIL` (if using email)

6. **Click "Create Web Service"**
7. **Wait for deployment** (usually 2-5 minutes)

### Step 3: Custom Domain (Optional)
1. Go to your service settings
2. Click "Custom Domains"
3. Add your domain
4. Update DNS records as instructed

---

## 🚂 Railway.app (Easiest Deployment)

### Step 1: Deploy
1. **Sign up** at [railway.app](https://railway.app)
2. **Click "New Project"**
3. **Deploy from GitHub** (connect your repo)
4. Railway will auto-detect Node.js and deploy!

### Step 2: Configure
1. **Add Environment Variables** in the Variables tab
2. **Set Build Command** (if needed): `npm run build`
3. **Set Start Command**: `npm start`

### Step 3: Custom Domain
1. Go to Settings → Domains
2. Add your custom domain
3. Update DNS records

---

## ✈️ Fly.io (Best for Global Performance)

### Step 1: Install Fly CLI
```bash
# Windows (PowerShell)
iwr https://fly.io/install.ps1 -useb | iex

# Or download from: https://fly.io/docs/hands-on/install-flyctl/
```

### Step 2: Create Fly App
```bash
fly auth login
fly launch
```

### Step 3: Configure
1. Answer the prompts:
   - App name: build-and-save-construction
   - Region: Choose closest to your users
   - PostgreSQL: No (unless you need it)
   - Redis: No

2. **Create `fly.toml`** (auto-generated, but verify):
```toml
app = "build-and-save-construction"
primary_region = "iad"

[build]

[http_service]
  internal_port = 3000
  force_https = true
  auto_stop_machines = true
  auto_start_machines = true
  min_machines_running = 0
  processes = ["app"]

[[vm]]
  memory_mb = 256
```

### Step 4: Deploy
```bash
fly deploy
```

### Step 5: Set Secrets (Environment Variables)
```bash
fly secrets set NODE_ENV=production
fly secrets set SMTP_HOST=your-smtp-host
# ... etc
```

---

## 🌊 DigitalOcean App Platform

### Step 1: Deploy
1. **Sign up** at [digitalocean.com](https://digitalocean.com)
2. **Go to App Platform**
3. **Create App** → **GitHub** (connect repo)
4. **Configure**:
   - **Build Command**: `npm install && npm run build`
   - **Run Command**: `npm start`
   - **Plan**: Basic ($5/month)

### Step 2: Environment Variables
1. Go to Settings → App-Level Environment Variables
2. Add your variables

---

## 📋 Pre-Deployment Checklist

Before deploying anywhere, make sure:

- [ ] **Build works locally**: `npm run build`
- [ ] **Server starts**: `npm start` (after build)
- [ ] **Environment variables** are documented
- [ ] **Port is dynamic**: Server uses `process.env.PORT || 3000`
- [ ] **Dependencies are correct**: `npm install --production` works
- [ ] **Git is clean**: All changes committed
- [ ] **.env file is NOT committed** (should be in .gitignore)

---

## 🔧 Common Issues & Solutions

### Issue: "Cannot find module"
**Solution**: Make sure all dependencies are in `dependencies`, not `devDependencies`

### Issue: "Port already in use"
**Solution**: Your server should use `process.env.PORT` (already configured)

### Issue: "Build fails"
**Solution**: 
- Check Node.js version (should be 14+)
- Run `npm install` locally first
- Check for any missing dependencies

### Issue: "404 on routes"
**Solution**: Make sure your server.js has the catch-all route:
```javascript
app.get('*', (req, res) => {
  res.sendFile(path.join(__dirname, 'dist', 'index.html'));
});
```
(This is already in your server.js ✅)

### Issue: "Contact form doesn't work"
**Solution**: 
- Check API endpoint is `/api/contact`
- Verify CORS is enabled (already done ✅)
- Check environment variables are set

---

## 📊 Cost Comparison

| Provider | Free Tier | Paid (Monthly) | Paid (Yearly) | Best For |
|----------|-----------|----------------|---------------|----------|
| Render | ✅ 750hrs | $7 | $84 | Best overall value |
| Railway | ✅ $5 credit | $5-10 | $60-120 | Easiest setup |
| Fly.io | ✅ 3 VMs | $3-10 | $36-120 | Global performance |
| DigitalOcean | ❌ | $5 | $60 | Reliability |

---

## 🎯 My Recommendation

**Start with Render's free tier**:
1. It's free to try
2. Easy deployment
3. $7/month if you need always-on (~$84/year)
4. Great documentation
5. Automatic SSL
6. Git-based deployments

**If you need more control**: Use Railway or Fly.io

**If you need reliability**: Use DigitalOcean App Platform

---

## 📞 Need Help?

If you encounter issues:
1. Check the hosting provider's documentation
2. Check server logs in the hosting dashboard
3. Test locally first: `npm run build && npm start`
4. Verify environment variables are set correctly

