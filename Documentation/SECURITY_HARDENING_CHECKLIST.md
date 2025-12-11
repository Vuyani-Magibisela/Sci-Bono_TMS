# Security Hardening Checklist

Complete security hardening guide for Sci-Bono Training Management System production deployment.

**Purpose:** Ensure production environment is secure against common vulnerabilities and attacks.

**Target Audience:** System Administrators, DevOps Engineers

---

## Table of Contents

1. [Operating System Security](#operating-system-security)
2. [Web Server Security](#web-server-security)
3. [PHP Security](#php-security)
4. [MySQL Security](#mysql-security)
5. [Application Security](#application-security)
6. [Network Security](#network-security)
7. [SSL/TLS Configuration](#ssltls-configuration)
8. [Monitoring and Logging](#monitoring-and-logging)
9. [Backup Security](#backup-security)
10. [Security Auditing](#security-auditing)

---

## Operating System Security

### User and Permission Management

- [ ] **Create dedicated application user**
  ```bash
  useradd -m -s /bin/bash scibono
  usermod -aG www-data scibono
  ```

- [ ] **Disable root SSH login**
  ```bash
  # Edit /etc/ssh/sshd_config
  PermitRootLogin no
  systemctl restart sshd
  ```

- [ ] **Use SSH key authentication only**
  ```bash
  # Disable password authentication in /etc/ssh/sshd_config
  PasswordAuthentication no
  ChallengeResponseAuthentication no
  ```

- [ ] **Set strong password policy**
  ```bash
  # Install libpam-pwquality
  apt install libpam-pwquality

  # Edit /etc/pam.d/common-password
  minlen=12 ucredit=-1 lcredit=-1 dcredit=-1 ocredit=-1
  ```

- [ ] **Configure automatic security updates**
  ```bash
  apt install unattended-upgrades
  dpkg-reconfigure -plow unattended-upgrades
  ```

### Firewall Configuration

- [ ] **Enable UFW firewall**
  ```bash
  ufw default deny incoming
  ufw default allow outgoing
  ufw allow 22/tcp     # SSH
  ufw allow 80/tcp     # HTTP
  ufw allow 443/tcp    # HTTPS
  ufw enable
  ```

- [ ] **Rate limit SSH connections**
  ```bash
  ufw limit 22/tcp
  ```

- [ ] **Configure fail2ban**
  ```bash
  apt install fail2ban

  # Create /etc/fail2ban/jail.local
  [DEFAULT]
  bantime = 3600
  findtime = 600
  maxretry = 5

  [sshd]
  enabled = true

  [apache-auth]
  enabled = true

  systemctl enable fail2ban
  systemctl start fail2ban
  ```

### System Hardening

- [ ] **Disable unnecessary services**
  ```bash
  systemctl disable bluetooth
  systemctl disable cups
  systemctl list-unit-files --state=enabled  # Review
  ```

- [ ] **Set correct file permissions**
  ```bash
  # Application directory
  chown -R www-data:www-data /var/www/html/Sci-Bono_TrainingSys
  find /var/www -type d -exec chmod 755 {} \;
  find /var/www -type f -exec chmod 644 {} \;

  # Writable directories
  chmod -R 775 /var/www/html/Sci-Bono_TrainingSys/storage
  chmod -R 775 /var/www/html/Sci-Bono_TrainingSys/public/uploads
  ```

- [ ] **Secure sensitive files**
  ```bash
  chmod 600 /var/www/html/Sci-Bono_TrainingSys/.env
  chmod 600 /root/.my.cnf  # MySQL credentials
  ```

- [ ] **Enable AppArmor/SELinux**
  ```bash
  # Ubuntu/Debian (AppArmor)
  systemctl enable apparmor
  systemctl start apparmor

  # CentOS/RHEL (SELinux)
  setenforce 1
  # Edit /etc/selinux/config
  SELINUX=enforcing
  ```

---

## Web Server Security

### Apache Security

- [ ] **Hide Apache version**
  ```apache
  # /etc/apache2/conf-available/security.conf
  ServerTokens Prod
  ServerSignature Off
  ```

- [ ] **Disable directory listing**
  ```apache
  <Directory /var/www/html>
      Options -Indexes
  </Directory>
  ```

- [ ] **Limit request size**
  ```apache
  LimitRequestBody 104857600  # 100MB
  ```

- [ ] **Enable security modules**
  ```bash
  a2enmod headers
  a2enmod rewrite
  a2enmod ssl
  systemctl restart apache2
  ```

- [ ] **Configure security headers**
  ```apache
  # /etc/apache2/sites-available/sci-bono-tms.conf
  <VirtualHost *:443>
      Header always set X-Frame-Options "SAMEORIGIN"
      Header always set X-Content-Type-Options "nosniff"
      Header always set X-XSS-Protection "1; mode=block"
      Header always set Referrer-Policy "strict-origin-when-cross-origin"
      Header always set Content-Security-Policy "default-src 'self'; script-src 'self' 'unsafe-inline' cdnjs.cloudflare.com; style-src 'self' 'unsafe-inline' fonts.googleapis.com; font-src 'self' fonts.gstatic.com; img-src 'self' data:; frame-ancestors 'self';"
      Header always set Permissions-Policy "geolocation=(), microphone=(), camera=()"
  </VirtualHost>
  ```

- [ ] **Disable unused HTTP methods**
  ```apache
  <Directory /var/www/html>
      <LimitExcept GET POST PUT DELETE OPTIONS>
          Require all denied
      </LimitExcept>
  </Directory>
  ```

- [ ] **Configure ModSecurity (Web Application Firewall)**
  ```bash
  apt install libapache2-mod-security2
  cp /etc/modsecurity/modsecurity.conf-recommended /etc/modsecurity/modsecurity.conf

  # Edit /etc/modsecurity/modsecurity.conf
  SecRuleEngine On

  # Install OWASP Core Rule Set
  git clone https://github.com/coreruleset/coreruleset.git /usr/share/modsecurity-crs
  cp /usr/share/modsecurity-crs/crs-setup.conf.example /usr/share/modsecurity-crs/crs-setup.conf

  a2enmod security2
  systemctl restart apache2
  ```

### Nginx Security (Alternative)

- [ ] **Hide Nginx version**
  ```nginx
  # /etc/nginx/nginx.conf
  server_tokens off;
  ```

- [ ] **Configure security headers**
  ```nginx
  add_header X-Frame-Options "SAMEORIGIN" always;
  add_header X-Content-Type-Options "nosniff" always;
  add_header X-XSS-Protection "1; mode=block" always;
  ```

- [ ] **Rate limiting**
  ```nginx
  limit_req_zone $binary_remote_addr zone=login:10m rate=5r/m;

  location /auth/login {
      limit_req zone=login burst=3 nodelay;
  }
  ```

---

## PHP Security

### PHP Configuration

- [ ] **Update PHP to latest stable version**
  ```bash
  php -v  # Should be 8.0+
  apt update && apt upgrade php
  ```

- [ ] **Secure php.ini settings**
  ```ini
  # /etc/php/8.2/apache2/php.ini

  # Hide PHP version
  expose_php = Off

  # Disable dangerous functions
  disable_functions = exec,passthru,shell_exec,system,proc_open,popen,curl_exec,curl_multi_exec,parse_ini_file,show_source

  # File uploads
  file_uploads = On
  upload_max_filesize = 100M
  post_max_size = 100M
  max_file_uploads = 20

  # Session security
  session.cookie_httponly = 1
  session.cookie_secure = 1
  session.cookie_samesite = Strict
  session.use_strict_mode = 1
  session.use_only_cookies = 1

  # Error handling
  display_errors = Off
  display_startup_errors = Off
  log_errors = On
  error_log = /var/log/php/error.log

  # Resource limits
  memory_limit = 256M
  max_execution_time = 300
  max_input_time = 300

  # Enable opcache
  opcache.enable = 1
  opcache.memory_consumption = 256
  opcache.interned_strings_buffer = 16
  opcache.max_accelerated_files = 10000
  opcache.validate_timestamps = 0  # Production only
  ```

- [ ] **Restrict PHP file access**
  ```apache
  <FilesMatch "\.ph(p[3-7]?|tml)$">
      Require all denied
  </FilesMatch>
  <FilesMatch "^(index\.php)$">
      Require all granted
  </FilesMatch>
  ```

- [ ] **Create PHP error log directory**
  ```bash
  mkdir -p /var/log/php
  chown www-data:www-data /var/log/php
  chmod 755 /var/log/php
  ```

---

## MySQL Security

### MySQL Configuration

- [ ] **Secure MySQL installation**
  ```bash
  mysql_secure_installation
  # - Set root password
  # - Remove anonymous users
  # - Disallow root login remotely
  # - Remove test database
  ```

- [ ] **Create application-specific database user**
  ```sql
  CREATE USER 'scibono_app'@'localhost' IDENTIFIED BY 'STRONG_PASSWORD_HERE';
  GRANT SELECT, INSERT, UPDATE, DELETE ON sci_bono_tms.* TO 'scibono_app'@'localhost';
  FLUSH PRIVILEGES;
  ```

- [ ] **Secure my.cnf configuration**
  ```ini
  # /etc/mysql/my.cnf or /etc/mysql/mysql.conf.d/mysqld.cnf

  [mysqld]
  # Bind to localhost only
  bind-address = 127.0.0.1

  # Disable local infile
  local_infile = 0

  # Enable SSL
  ssl-ca=/etc/mysql/ssl/ca.pem
  ssl-cert=/etc/mysql/ssl/server-cert.pem
  ssl-key=/etc/mysql/ssl/server-key.pem

  # Logging
  log_error = /var/log/mysql/error.log
  slow_query_log = 1
  slow_query_log_file = /var/log/mysql/slow-query.log
  long_query_time = 2
  ```

- [ ] **Set file permissions on MySQL data directory**
  ```bash
  chown -R mysql:mysql /var/lib/mysql
  chmod 700 /var/lib/mysql
  ```

- [ ] **Enable MySQL audit logging**
  ```sql
  INSTALL PLUGIN audit_log SONAME 'audit_log.so';
  SET GLOBAL audit_log_policy='ALL';
  ```

---

## Application Security

### Environment Configuration

- [ ] **Secure .env file**
  ```bash
  chmod 600 /var/www/html/Sci-Bono_TrainingSys/.env
  chown www-data:www-data /var/www/html/Sci-Bono_TrainingSys/.env
  ```

- [ ] **Verify .env settings**
  ```env
  APP_ENV=production
  APP_DEBUG=false
  APP_URL=https://training.sci-bono.co.za

  # Strong session secret
  SESSION_SECRET=<64-character-random-string>

  # CSRF token secret
  CSRF_SECRET=<64-character-random-string>

  # Database credentials
  DB_HOST=localhost
  DB_NAME=sci_bono_tms
  DB_USER=scibono_app
  DB_PASS=<strong-password>
  ```

- [ ] **Generate secure secrets**
  ```bash
  # Generate random strings for secrets
  openssl rand -base64 48
  ```

### CSRF Protection

- [ ] **Verify CSRF middleware is enabled**
  - Check `src/Middleware/CsrfMiddleware.php`
  - Verify all POST routes use CSRF tokens
  - Test forms include `<?= csrf_token_field() ?>`

### Rate Limiting

- [ ] **Verify rate limiting configuration**
  - Check `src/Middleware/RateLimitMiddleware.php`
  - Limits applied to:
    - Login: 5 requests per 5 minutes
    - Password reset: 5 requests per 5 minutes
    - File uploads: 10 per minute
    - Assessment submissions: 30 per minute
    - API endpoints: 60 per minute

### File Upload Security

- [ ] **Verify file upload validation**
  - MIME type verification enabled
  - File size limits enforced
  - Allowed extensions whitelist
  - Unique file naming
  - No executable permissions on uploads

- [ ] **Configure upload directory**
  ```bash
  # Remove execute permissions
  find /var/www/html/Sci-Bono_TrainingSys/public/uploads -type f -exec chmod 644 {} \;
  find /var/www/html/Sci-Bono_TrainingSys/storage/uploads -type f -exec chmod 644 {} \;
  ```

### Input Validation

- [ ] **Verify input sanitization**
  - All user input validated
  - PDO prepared statements for database queries
  - HTML escaping on output
  - No eval() or similar dangerous functions

---

## Network Security

### DNS Configuration

- [ ] **Configure proper DNS records**
  ```
  A     training.sci-bono.co.za      -> <server-ip>
  AAAA  training.sci-bono.co.za      -> <ipv6-address>
  CAA   sci-bono.co.za               -> 0 issue "letsencrypt.org"
  ```

- [ ] **Enable DNSSEC** (if supported by DNS provider)

### IP Restrictions

- [ ] **Whitelist admin IPs** (optional)
  ```apache
  <Location /admin>
      Require ip 197.242.xxx.xxx
      Require ip 10.0.0.0/8
  </Location>
  ```

### DDoS Protection

- [ ] **Configure connection limits**
  ```apache
  # mod_qos or mod_evasive
  apt install libapache2-mod-qos
  a2enmod qos

  # /etc/apache2/mods-available/qos.conf
  QS_ClientEntries 100000
  QS_SrvMaxConnPerIP 50
  ```

---

## SSL/TLS Configuration

### Let's Encrypt SSL

- [ ] **Install Certbot**
  ```bash
  apt install certbot python3-certbot-apache
  ```

- [ ] **Obtain SSL certificate**
  ```bash
  certbot --apache -d training.sci-bono.co.za
  ```

- [ ] **Configure auto-renewal**
  ```bash
  certbot renew --dry-run
  systemctl enable certbot.timer
  systemctl start certbot.timer
  ```

### SSL Configuration

- [ ] **Use strong SSL protocols and ciphers**
  ```apache
  SSLEngine on
  SSLCertificateFile /etc/letsencrypt/live/training.sci-bono.co.za/fullchain.pem
  SSLCertificateKeyFile /etc/letsencrypt/live/training.sci-bono.co.za/privkey.pem

  SSLProtocol -all +TLSv1.2 +TLSv1.3
  SSLCipherSuite ECDHE-ECDSA-AES128-GCM-SHA256:ECDHE-RSA-AES128-GCM-SHA256:ECDHE-ECDSA-AES256-GCM-SHA384:ECDHE-RSA-AES256-GCM-SHA384
  SSLHonorCipherOrder on

  # Enable HSTS
  Header always set Strict-Transport-Security "max-age=31536000; includeSubDomains; preload"
  ```

- [ ] **Force HTTPS redirect**
  ```apache
  <VirtualHost *:80>
      ServerName training.sci-bono.co.za
      Redirect permanent / https://training.sci-bono.co.za/
  </VirtualHost>
  ```

- [ ] **Test SSL configuration**
  - Visit: https://www.ssllabs.com/ssltest/
  - Target grade: A or A+

---

## Monitoring and Logging

### Log Configuration

- [ ] **Configure application logging**
  ```bash
  # Ensure log directory exists
  mkdir -p /var/www/html/Sci-Bono_TrainingSys/storage/logs
  chown -R www-data:www-data /var/www/html/Sci-Bono_TrainingSys/storage/logs
  chmod 755 /var/www/html/Sci-Bono_TrainingSys/storage/logs
  ```

- [ ] **Configure log rotation**
  ```bash
  # Create /etc/logrotate.d/sci-bono-tms
  /var/www/html/Sci-Bono_TrainingSys/storage/logs/*.log {
      daily
      missingok
      rotate 30
      compress
      delaycompress
      notifempty
      create 0640 www-data www-data
      sharedscripts
  }
  ```

- [ ] **Enable audit logging**
  - Verify `audit_log` table exists
  - Enable audit logging in application

### Monitoring Tools

- [ ] **Install monitoring tools**
  ```bash
  # Install htop for resource monitoring
  apt install htop

  # Install netdata for real-time monitoring
  bash <(curl -Ss https://my-netdata.io/kickstart.sh)
  ```

- [ ] **Configure email alerts**
  ```bash
  # Install mailutils
  apt install mailutils

  # Configure alerts in /etc/aliases
  root: admin@sci-bono.co.za
  ```

- [ ] **Set up uptime monitoring**
  - Register with external service (UptimeRobot, Pingdom)
  - Monitor: https://training.sci-bono.co.za/health

---

## Backup Security

### Backup Configuration

- [ ] **Secure backup directory**
  ```bash
  mkdir -p /var/backups/sci-bono-tms
  chown root:root /var/backups/sci-bono-tms
  chmod 700 /var/backups/sci-bono-tms
  ```

- [ ] **Encrypt backups**
  ```bash
  # Install encryption tools
  apt install gpg

  # Create GPG key for backups
  gpg --gen-key

  # Encrypt backup
  tar -czf - /path/to/backup | gpg --encrypt --recipient backup@sci-bono.co.za > backup.tar.gz.gpg
  ```

- [ ] **Automated backup schedule**
  ```bash
  # Create cron job
  crontab -e

  # Daily backup at 2 AM
  0 2 * * * /var/www/html/Sci-Bono_TrainingSys/scripts/backup_production.sh
  ```

- [ ] **Off-site backup storage**
  - Configure S3/Backblaze/Wasabi
  - Test restoration process monthly

---

## Security Auditing

### Regular Security Checks

- [ ] **Run security scanners**
  ```bash
  # Install Lynis security auditing tool
  apt install lynis
  lynis audit system

  # Run ClamAV antivirus
  apt install clamav clamav-daemon
  freshclam
  clamscan -r /var/www/html/Sci-Bono_TrainingSys
  ```

- [ ] **Check for vulnerable packages**
  ```bash
  # Update package lists
  apt update

  # Check for security updates
  apt list --upgradable

  # Check PHP dependencies
  composer audit
  ```

- [ ] **Review access logs**
  ```bash
  # Check Apache access logs for suspicious activity
  tail -f /var/log/apache2/access.log | grep -E "POST|PUT|DELETE"

  # Check for 404 errors (scanning attempts)
  grep "404" /var/log/apache2/access.log | tail -50
  ```

### Penetration Testing Checklist

- [ ] **SQL Injection testing**
  - Test all forms with SQL injection payloads
  - Verify prepared statements used everywhere

- [ ] **XSS (Cross-Site Scripting) testing**
  - Test input fields with XSS payloads
  - Verify HTML escaping on output

- [ ] **CSRF testing**
  - Test forms without CSRF tokens
  - Verify token validation

- [ ] **Authentication testing**
  - Test brute force protection
  - Test session fixation
  - Test password reset flow

- [ ] **Authorization testing**
  - Test vertical privilege escalation
  - Test horizontal privilege escalation
  - Verify RBAC enforcement

- [ ] **File upload testing**
  - Test malicious file uploads
  - Test file type bypass attempts
  - Test path traversal

### Security Tools

- [ ] **OWASP ZAP** - Automated web application scanner
- [ ] **Burp Suite** - Manual penetration testing
- [ ] **Nikto** - Web server scanner
- [ ] **SQLMap** - SQL injection testing
- [ ] **WPScan** - Vulnerability scanner

---

## Security Maintenance Schedule

### Daily

- [ ] Monitor error logs
- [ ] Review audit logs for suspicious activity
- [ ] Check backup completion

### Weekly

- [ ] Review failed login attempts
- [ ] Check for security updates
- [ ] Review firewall logs

### Monthly

- [ ] Run full security scan (Lynis)
- [ ] Update all software packages
- [ ] Review user accounts and permissions
- [ ] Test backup restoration
- [ ] Review SSL certificate expiration

### Quarterly

- [ ] Full penetration testing
- [ ] Review and update security policies
- [ ] Security awareness training for staff
- [ ] Disaster recovery drill

---

## Incident Response Plan

### Security Incident Procedure

1. **Detect** - Identify security incident through monitoring/alerts
2. **Contain** - Isolate affected systems immediately
3. **Eradicate** - Remove threat and vulnerabilities
4. **Recover** - Restore systems from clean backups
5. **Review** - Document and learn from incident

### Emergency Contacts

```
Security Team Lead:     [Name] [Phone] [Email]
System Administrator:   [Name] [Phone] [Email]
Database Administrator: [Name] [Phone] [Email]
Management:            [Name] [Phone] [Email]
```

### Breach Response Checklist

- [ ] Activate incident response team
- [ ] Preserve evidence (logs, files)
- [ ] Notify affected users (POPIA compliance)
- [ ] Change all credentials
- [ ] Review and patch vulnerability
- [ ] Document incident for compliance

---

## Compliance

### POPIA (Protection of Personal Information Act)

- [ ] Data encryption at rest and in transit
- [ ] User consent for data collection
- [ ] Data retention policy implemented
- [ ] Right to erasure capability
- [ ] Data breach notification procedures
- [ ] Privacy policy published

---

## Final Security Verification

Before going live, verify:

- [ ] All items in this checklist completed
- [ ] Security scan shows no critical vulnerabilities
- [ ] SSL test grade A or higher
- [ ] Backups tested and verified
- [ ] Monitoring and alerting active
- [ ] Incident response plan documented
- [ ] Team trained on security procedures

---

**Last Updated:** Sprint 6 - Production Deployment
**Review Frequency:** Monthly
**Next Review:** [Date]
