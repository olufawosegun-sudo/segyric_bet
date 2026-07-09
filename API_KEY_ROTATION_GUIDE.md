# 🔑 API Key Rotation Guide

## ⚠️ URGENT: Your API keys were exposed in the security audit

Follow this guide to rotate all compromised credentials **immediately**.

---

## 1. Sports API Key Rotation

**Current (COMPROMISED):**
```
SPORTS_API_KEY="your_exposed_sports_api_key_here"
```

**Note:** The actual compromised API key has been removed from this document for security.

**Steps to rotate:**

1. Visit: https://the-odds-api.com/
2. Log into your account
3. Go to API Keys section
4. **Revoke the old key** (the one shown above)
5. **Generate a new API key**
6. Update your `.env` file:
   ```bash
   SPORTS_API_KEY="your_new_key_here"
   ```

---

## 2. The Odds API Key Rotation

**Current (COMPROMISED):**
```
THE_ODDS_API_KEY="your_exposed_the_odds_api_key_here"
```

**Note:** The actual compromised API key has been removed from this document for security.

**Steps to rotate:**

1. Visit: https://the-odds-api.com/
2. Log into your account
3. Navigate to API settings
4. **Delete the old key**
5. **Create a new API key**
6. Update your `.env` file:
   ```bash
   THE_ODDS_API_KEY="your_new_key_here"
   ```

---

## 3. Google OAuth Credentials Rotation

**Current (COMPROMISED):**
```
GOOGLE_CLIENT_ID=your_exposed_google_client_id_here
GOOGLE_CLIENT_SECRET=your_exposed_google_client_secret_here
```

**Note:** The actual compromised credentials have been removed from this document for security.

**⚠️ WARNING:** Rotating OAuth credentials will log out all users who signed in with Google!

**Steps to rotate:**

1. Visit: https://console.cloud.google.com/apis/credentials
2. Find your OAuth 2.0 Client ID (the one matching the exposed ID above)
3. **Delete the old OAuth client**
4. **Create a new OAuth 2.0 Client ID:**
   - Application type: Web application
   - Name: SegyricBet Production
   - Authorized redirect URIs:
     - `http://localhost/auth/google/callback` (for development)
     - `https://yourdomain.com/auth/google/callback` (for production)
5. Copy the new Client ID and Client Secret
6. Update your `.env` file:
   ```bash
   GOOGLE_CLIENT_ID=your_new_client_id
   GOOGLE_CLIENT_SECRET=your_new_client_secret
   GOOGLE_REDIRECT_URI=http://localhost/auth/google/callback
   ```

---

## 4. Stripe Keys (if used in production)

**Current (PLACEHOLDERS - likely safe):**
```
STRIPE_KEY=pk_test_YOUR_PUBLISHABLE_KEY
STRIPE_SECRET=sk_test_YOUR_SECRET_KEY
STRIPE_WEBHOOK_SECRET=whsec_placeholder
```

**If these are real keys, rotate them:**

1. Visit: https://dashboard.stripe.com/apikeys
2. **Roll the secret key** (click "Roll key" next to your Secret key)
3. **Regenerate webhook secret:**
   - Go to Developers → Webhooks
   - Delete old webhook endpoint
   - Create new webhook endpoint
   - Copy the new signing secret
4. Update your `.env` file:
   ```bash
   STRIPE_KEY=pk_test_your_new_publishable_key
   STRIPE_SECRET=sk_test_your_new_secret_key
   STRIPE_WEBHOOK_SECRET=whsec_your_new_webhook_secret
   ```

---

## 5. Verify Changes

After rotating all keys:

1. **Clear cache:**
   ```bash
   php artisan config:clear
   php artisan cache:clear
   ```

2. **Test each integration:**
   ```bash
   # Test sports API
   php artisan sports:fetch
   
   # Test Google OAuth
   # Visit: http://localhost/auth/google/redirect
   
   # Test Stripe (if using)
   # Make a test deposit
   ```

3. **Restart your application server**

---

## 6. Git History Cleanup (if repository is public or shared)

If your repository was ever pushed to GitHub, GitLab, Bitbucket, or shared with others:

### Option A: Using BFG Repo-Cleaner (Recommended)

```bash
# Download BFG from: https://rtyley.github.io/bfg-repo-cleaner/

# Remove .env from history
java -jar bfg.jar --delete-files .env

# Clean up
git reflog expire --expire=now --all
git gc --prune=now --aggressive

# Force push to remote (⚠️ WARNING: This rewrites history!)
git push origin --force --all
```

### Option B: Using git filter-branch

```bash
# Remove .env from all commits
git filter-branch --force --index-filter \
  'git rm --cached --ignore-unmatch .env' \
  --prune-empty --tag-name-filter cat -- --all

# Clean up
git reflog expire --expire=now --all
git gc --prune=now --aggressive

# Force push (⚠️ WARNING: This rewrites history!)
git push origin --force --all
```

### ⚠️ Important Notes on History Rewriting:

- This will break anyone else's local copy of the repository
- They will need to re-clone the repository
- Any forks will still contain the old keys
- Consider the repository compromised if it was ever public

---

## 7. Prevention for the Future

1. **Never commit `.env` files:**
   - Already in `.gitignore` ✓
   - Double-check before every commit

2. **Use environment variables in CI/CD:**
   - Store secrets in GitHub Secrets, GitLab CI Variables, etc.
   - Never hardcode in workflow files

3. **Use a secrets manager in production:**
   - AWS Secrets Manager
   - HashiCorp Vault
   - Azure Key Vault
   - Laravel Forge environment variables

4. **Regular key rotation:**
   - Rotate API keys every 90 days
   - Rotate OAuth credentials every 6 months
   - Rotate database passwords annually

5. **Monitor for leaked secrets:**
   - Use GitHub Secret Scanning (if using GitHub)
   - Use GitGuardian for continuous monitoring
   - Set up alerts for exposed keys

---

## 8. Emergency Contact

If you believe the keys were used maliciously:

1. **Check API usage logs** in each service dashboard
2. **Review database for unauthorized changes**
3. **Check payment processor for unauthorized transactions**
4. **Review user accounts for suspicious admin accounts**
5. **Contact support for each service** if you see unusual activity

---

## ✅ Completion Checklist

- [ ] Sports API key rotated
- [ ] The Odds API key rotated
- [ ] Google OAuth credentials rotated
- [ ] Stripe keys rotated (if used)
- [ ] All keys updated in `.env`
- [ ] Config cache cleared
- [ ] All integrations tested
- [ ] Git history cleaned (if needed)
- [ ] Team members notified (if applicable)
- [ ] Old keys confirmed revoked in service dashboards

---

**Priority:** 🔴 CRITICAL - Complete within 24 hours

**Estimated Time:** 30-60 minutes

**Impact:** All users will need to re-authenticate with Google OAuth after rotation
