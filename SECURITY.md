# Security Policy

## 🔒 Reporting a Vulnerability

We take security vulnerabilities seriously. If you discover a security issue, please report it responsibly.

### ⚠️ DO NOT create a public GitHub issue for security vulnerabilities

Instead, please email us directly at: **shuldeshoff@mail.ru**

### 📧 What to Include

When reporting a vulnerability, please include:

1. **Description** of the vulnerability
2. **Steps to reproduce** the issue
3. **Potential impact** of the vulnerability
4. **Suggested fix** (if you have one)
5. **Your contact information** for follow-up

### ⏱️ Response Time

- We will acknowledge your email within **48 hours**
- We will provide a detailed response within **7 days**
- We will work on a fix and keep you updated on progress

### 🎁 Recognition

We maintain a list of security researchers who have responsibly disclosed vulnerabilities to us. If you'd like to be recognized, please let us know in your report.

## 🛡️ Supported Versions

| Version | Supported          |
| ------- | ------------------ |
| 1.x     | ✅ Yes             |
| < 1.0   | ❌ No              |

## 🔐 Security Best Practices

When using this module, we recommend:

1. **Keep dependencies up to date**
   ```bash
   composer update
   ```

2. **Use environment variables** for sensitive data
   ```env
   DB_PASSWORD=your-secure-password
   ```

3. **Enable CSRF protection** in production

4. **Use HTTPS** for API endpoints in production

5. **Implement rate limiting** for API endpoints
   ```php
   Route::middleware('throttle:60,1')->group(function () {
       // Your routes
   });
   ```

6. **Validate all input** (already implemented via Form Requests)

7. **Use authentication** for sensitive endpoints
   ```php
   Route::middleware('auth:sanctum')->post('/bookings', ...);
   ```

## 🔍 Known Security Considerations

### Database

- ✅ SQL Injection protection (Eloquent ORM)
- ✅ Mass assignment protection (fillable attributes)
- ✅ Foreign key constraints

### Validation

- ✅ All input validated via Form Requests
- ✅ Type casting on models
- ✅ Business rule validation

### API

- ⚠️ Rate limiting recommended (not included by default)
- ⚠️ Authentication recommended for production (not included by default)

## 📚 Additional Resources

- [Laravel Security Best Practices](https://laravel.com/docs/security)
- [OWASP Top Ten](https://owasp.org/www-project-top-ten/)

## ✅ Security Checklist for Production

Before deploying to production, ensure:

- [ ] All dependencies are up to date
- [ ] Environment variables are properly configured
- [ ] Database credentials are secure
- [ ] HTTPS is enabled
- [ ] CSRF protection is enabled
- [ ] Rate limiting is configured
- [ ] Authentication is implemented
- [ ] Error reporting is configured (don't expose sensitive data)
- [ ] Logs are monitored
- [ ] Backups are configured

---

Thank you for helping keep this project secure! 🙏

