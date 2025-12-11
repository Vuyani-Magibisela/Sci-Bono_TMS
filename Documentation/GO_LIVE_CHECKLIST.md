# Go-Live Checklist

Complete pre-launch, launch day, and post-launch checklist for Sci-Bono Training Management System production deployment.

**Purpose:** Ensure smooth, error-free production launch with minimal risk.

**Target Audience:** System Administrators, DevOps Engineers, Project Managers

---

## Table of Contents

1. [Pre-Launch (1 Week Before)](#pre-launch-1-week-before)
2. [Pre-Launch (24 Hours Before)](#pre-launch-24-hours-before)
3. [Launch Day](#launch-day)
4. [Post-Launch (24 Hours)](#post-launch-24-hours)
5. [Post-Launch (1 Week)](#post-launch-1-week)
6. [Communication Plan](#communication-plan)

---

## Pre-Launch (1 Week Before)

### UAT and Quality Assurance

- [ ] **UAT signed off** by all stakeholders
  - Program Manager approval
  - System Administrator approval
  - Lead Trainer approval
  - Representative learner approval

- [ ] **All critical bugs fixed** and retested
  - Zero critical bugs remaining
  - High priority bugs documented with workarounds
  - Medium/low bugs tracked for post-launch

- [ ] **Performance tests passed**
  - Page load time < 3 seconds
  - 100 concurrent users tested successfully
  - Database queries optimized
  - Load balancing configured (if applicable)

- [ ] **Security audit completed**
  - All items from SECURITY_HARDENING_CHECKLIST.md verified
  - Penetration testing completed
  - SSL/TLS configuration verified (Grade A or A+)
  - Vulnerability scan clean

### Documentation

- [ ] **User documentation finalized**
  - SYSTEM_ADMIN_GUIDE.md reviewed and updated
  - TRAINER_GUIDE.md reviewed and updated
  - Quick start guides created
  - Video tutorials recorded (optional)

- [ ] **Technical documentation updated**
  - DEPLOYMENT_GUIDE.md current
  - API_DOCUMENTATION.md current
  - BACKUP_RECOVERY_GUIDE.md reviewed
  - Architecture diagrams updated

- [ ] **Help system populated**
  - FAQ section complete with 30+ questions
  - Support contact information updated
  - Troubleshooting guides available

### Infrastructure

- [ ] **Production server provisioned**
  - Server meets minimum specifications
  - Ubuntu 22.04 LTS installed
  - PHP 8.2 installed and configured
  - MySQL 8.0 installed and secured
  - Apache 2.4 configured with SSL
  - All required PHP extensions installed

- [ ] **Domain and DNS configured**
  - Domain registered: training.sci-bono.co.za
  - DNS A record pointing to production server
  - DNS propagation verified (48 hours)
  - CAA records configured for Let's Encrypt

- [ ] **SSL certificate installed**
  - Let's Encrypt certificate obtained
  - Certificate valid for 90 days
  - Auto-renewal configured and tested
  - HTTPS redirect working
  - SSL Labs test score A or A+

- [ ] **Firewall configured**
  - UFW enabled
  - Only necessary ports open (22, 80, 443)
  - SSH restricted to key authentication
  - Fail2ban configured and active

- [ ] **Email service configured**
  - SMTP credentials configured in .env
  - Test emails sent successfully
  - SPF, DKIM, DMARC records configured
  - Email deliverability tested to major providers

- [ ] **Backup system operational**
  - Automated backup script tested
  - Backup cron job scheduled
  - Backup verification script working
  - Off-site backup sync configured
  - Recovery tested successfully

- [ ] **Monitoring and alerting configured**
  - Server monitoring active (CPU, RAM, disk)
  - Application uptime monitoring (UptimeRobot/Pingdom)
  - Log monitoring configured
  - Alert email recipients configured
  - Slack/SMS alerts configured (optional)

### Data and Content

- [ ] **Demo content prepared**
  - Dell Solar Lab courses complete (4 courses)
  - 48 lessons with rich content
  - 32 assessments functional
  - 96 resources uploaded
  - Demo user accounts created

- [ ] **Production database ready**
  - Database created: sci_bono_tms
  - Database user created with appropriate permissions
  - Character set: utf8mb4
  - Collation: utf8mb4_unicode_ci
  - Initial migrations run
  - Seed data loaded

- [ ] **File storage prepared**
  - storage/ directory created with correct permissions
  - public/uploads/ directory created
  - Symbolic links configured
  - Disk space sufficient (50GB+ free)

### Application

- [ ] **Code deployed to production**
  - Latest stable version pulled from repository
  - .env file configured for production
  - APP_ENV=production
  - APP_DEBUG=false
  - Strong secrets generated
  - Composer dependencies installed (--no-dev --optimize-autoloader)

- [ ] **Database migrations run**
  - All Sprint 1-6 migrations executed
  - course_trainers table created
  - audit_log table created
  - email_queue table created
  - Performance indexes added

- [ ] **File permissions set**
  - Application owned by www-data:www-data
  - Directories: 755
  - Files: 644
  - Writable directories: 775 (storage, uploads)
  - .env: 600

- [ ] **Caching configured**
  - OPcache enabled and configured
  - Application cache cleared
  - Browser caching headers set
  - Gzip compression enabled

### Testing

- [ ] **Smoke tests passed**
  - scripts/smoke_test.sh executed successfully
  - All 10+ checks passed
  - No errors in logs

- [ ] **Integration tests passed**
  - PHPUnit test suite run: `vendor/bin/phpunit`
  - 88+ tests passed
  - No failures or errors

- [ ] **End-to-end testing**
  - Complete user journeys tested on production
  - Login/logout working
  - Course enrollment working
  - Assessment submission working
  - Grading working
  - Certificate generation working

- [ ] **Browser compatibility tested**
  - Chrome (latest)
  - Firefox (latest)
  - Safari (latest)
  - Edge (latest)
  - Mobile browsers (iOS Safari, Chrome Android)

- [ ] **Performance verified**
  - Page load times < 3 seconds
  - API response times < 500ms
  - File upload working
  - No console errors

### Team Preparation

- [ ] **Deployment team identified**
  - Deployment lead assigned
  - Technical support identified (2-3 people)
  - Backup person assigned
  - On-call schedule created

- [ ] **Deployment procedure reviewed**
  - All team members understand steps
  - Rollback procedure understood
  - Emergency contacts documented
  - Communication channels established

- [ ] **Support team briefed**
  - Expected launch issues discussed
  - Known limitations documented
  - Escalation procedure defined
  - Support hours defined (24/7 first week)

---

## Pre-Launch (24 Hours Before)

### Final Verifications

- [ ] **Final backup created**
  - Full database backup
  - Full file system backup
  - Backup stored safely off-site
  - Restore tested one final time

- [ ] **DNS verified**
  - Domain resolves correctly
  - No DNS caching issues
  - Accessible from multiple networks

- [ ] **SSL verified**
  - Certificate valid
  - HTTPS working
  - No mixed content warnings
  - SSL Labs retest passed

- [ ] **Final smoke tests**
  - All critical paths tested
  - All user roles tested
  - No errors in logs
  - Performance acceptable

### Pre-Launch Communications

- [ ] **Stakeholders notified**
  - Management informed of launch schedule
  - Program Manager briefed
  - Trainers notified
  - Initial users identified

- [ ] **Support team ready**
  - On-call schedule confirmed
  - Support email monitored
  - Phone support available
  - Escalation path clear

- [ ] **Maintenance window scheduled** (if needed)
  - Users notified if staging is shared
  - Downtime minimized
  - Rollback time allocated

---

## Launch Day

### Pre-Launch (Morning)

**Time: 08:00 - 09:00**

- [ ] **Team check-in meeting**
  - Confirm all ready
  - Review deployment steps
  - Assign responsibilities
  - Establish communication protocol

- [ ] **Final system check**
  - Server resources adequate (CPU, RAM, disk)
  - No unexpected processes running
  - Logs clean
  - Monitoring active

- [ ] **Create final staging backup**
  ```bash
  sudo /var/www/html/Sci-Bono_TrainingSys/scripts/backup_production.sh
  ```

### Deployment (09:00 - 11:00)

**Time: 09:00**

- [ ] **Start deployment log**
  - Document start time
  - Note who is performing deployment
  - Record any deviations from plan

**Time: 09:05**

- [ ] **Run pre-deployment checks**
  ```bash
  sudo /var/www/html/Sci-Bono_TrainingSys/scripts/pre_deploy_check.sh
  ```
  - All checks must pass
  - Fix any issues before proceeding

**Time: 09:15**

- [ ] **Execute deployment script**
  ```bash
  sudo /var/www/html/Sci-Bono_TrainingSys/scripts/deploy_production.sh v1.0.0
  ```
  - Monitor output carefully
  - Watch for any errors
  - Verify each step completes

**Time: 09:45**

- [ ] **Run smoke tests**
  ```bash
  sudo /var/www/html/Sci-Bono_TrainingSys/scripts/smoke_test.sh
  ```
  - All tests must pass
  - Investigate any failures immediately

**Time: 10:00**

- [ ] **Manual verification**
  - [ ] Visit homepage: https://training.sci-bono.co.za
  - [ ] Login as admin
  - [ ] Login as trainer
  - [ ] Login as learner
  - [ ] Create test course
  - [ ] Enroll in course
  - [ ] Complete lesson
  - [ ] Take assessment
  - [ ] Submit assessment
  - [ ] Grade assessment
  - [ ] Generate certificate
  - [ ] Download report

**Time: 10:30**

- [ ] **Cross-browser testing**
  - [ ] Test in Chrome
  - [ ] Test in Firefox
  - [ ] Test in Safari
  - [ ] Test on mobile device

**Time: 10:45**

- [ ] **Performance check**
  - [ ] Run speed test (PageSpeed Insights)
  - [ ] Check server load (htop)
  - [ ] Review logs for errors
  - [ ] Monitor database connections

**Time: 11:00**

- [ ] **Deploy Dell Solar Lab content**
  ```bash
  cd /var/www/html/Sci-Bono_TrainingSys
  php database/seeds/run_seeds.php 4
  php database/seeds/run_seeds.php 5
  ```
  - [ ] Verify courses visible
  - [ ] Verify resources accessible
  - [ ] Verify assessments functional

### Go-Live Decision

**Time: 11:00**

- [ ] **Go/No-Go decision meeting**
  - Review all checklist items
  - Review any issues found
  - Decide: Launch or Rollback
  - Document decision

**If GO:**

- [ ] **Enable production mode**
  - Verify APP_ENV=production in .env
  - Verify APP_DEBUG=false
  - Clear all caches
  - Restart services

- [ ] **Announce launch**
  - Send internal announcement
  - Update website status
  - Social media announcement (if applicable)

**If NO-GO:**

- [ ] **Execute rollback**
  ```bash
  sudo /var/www/html/Sci-Bono_TrainingSys/scripts/rollback.sh
  ```
  - Document issues
  - Schedule next attempt
  - Notify stakeholders

### Post-Deployment (11:00 - 18:00)

**Time: 11:00 - 12:00**

- [ ] **Monitor closely**
  - Watch error logs in real-time
  - Monitor server resources
  - Track user registrations
  - Watch for failed requests

**Time: 12:00**

- [ ] **Lunch break** (rotate team, maintain coverage)

**Time: 13:00 - 18:00**

- [ ] **Continued monitoring**
  - Check logs every 30 minutes
  - Respond to any user issues immediately
  - Update stakeholders hourly
  - Document all issues

**Time: 18:00**

- [ ] **End-of-day review**
  - Count registrations
  - Count course enrollments
  - Review error logs
  - Assess system stability
  - Team debrief

---

## Post-Launch (24 Hours)

### Monitoring

- [ ] **Continuous log monitoring**
  ```bash
  tail -f /var/www/html/Sci-Bono_TrainingSys/storage/logs/app.log
  tail -f /var/log/apache2/error.log
  tail -f /var/log/mysql/error.log
  ```

- [ ] **Server resource monitoring**
  - CPU usage normal (<70%)
  - Memory usage normal (<80%)
  - Disk space adequate (>20% free)
  - No disk I/O bottlenecks

- [ ] **Application monitoring**
  - Uptime: 99.9%+
  - Response times acceptable
  - No error spikes
  - Database connections stable

- [ ] **User activity monitoring**
  - Track registrations
  - Track logins
  - Track enrollments
  - Track assessment submissions
  - Track support requests

### Issue Response

- [ ] **Triage issues by priority**
  - Critical: Fix immediately
  - High: Fix within 4 hours
  - Medium: Fix within 24 hours
  - Low: Schedule for next update

- [ ] **Document all issues**
  - Issue description
  - Steps to reproduce
  - Workaround (if any)
  - Resolution
  - Time to resolve

- [ ] **Communicate status**
  - Update stakeholders on major issues
  - Provide workarounds to users
  - Set expectations for fixes

### Data Verification

- [ ] **Verify backups running**
  - Check latest backup timestamp
  - Verify backup size reasonable
  - Test backup integrity

- [ ] **Verify data integrity**
  - No orphaned records
  - Foreign key constraints intact
  - Progress tracking accurate
  - Scores calculating correctly

### User Support

- [ ] **Monitor support channels**
  - Email: support@sci-bono.co.za
  - Phone line
  - In-app chat (if enabled)

- [ ] **Common issues documentation**
  - Update FAQ as issues arise
  - Create knowledge base articles
  - Share solutions with team

- [ ] **User feedback collection**
  - Send feedback survey to early users
  - Track satisfaction scores
  - Identify pain points

---

## Post-Launch (1 Week)

### System Health

- [ ] **Week 1 metrics review**
  - Uptime percentage
  - Average response time
  - Error rate
  - Peak concurrent users
  - Total registrations
  - Total enrollments
  - Total assessments completed

- [ ] **Performance optimization**
  - Identify slow queries
  - Add missing indexes
  - Optimize frequently accessed pages
  - Review caching strategy

- [ ] **Security review**
  - Review access logs for suspicious activity
  - Check for failed login attempts
  - Verify SSL certificate expiry (should be ~89 days)
  - Run security scan

### Bug Fixes

- [ ] **Address critical bugs** (if any found)
  - Prioritize by user impact
  - Test fixes thoroughly
  - Deploy with minimal downtime

- [ ] **Address high priority bugs**
  - Schedule fixes
  - Test on staging first
  - Deploy during low-traffic period

- [ ] **Document known issues**
  - Create public known issues page
  - Provide workarounds
  - Set expectations for fixes

### User Adoption

- [ ] **Training sessions conducted**
  - Admin training
  - Trainer training
  - Learner orientation

- [ ] **User engagement**
  - Active users per day
  - Courses with enrollments
  - Assessments completed
  - Certificates issued

- [ ] **User feedback analysis**
  - Common feature requests
  - Usability issues
  - Performance complaints
  - Success stories

### Communications

- [ ] **Week 1 report to stakeholders**
  - Launch summary
  - Key metrics
  - Issues encountered and resolved
  - User feedback summary
  - Next steps

- [ ] **Celebrate success**
  - Thank deployment team
  - Share success stories
  - Recognize contributors

---

## Communication Plan

### Internal Communications

**Before Launch:**
- Email to Sci-Bono staff: 1 week before
- Email to trainers: 3 days before
- Team briefing: 1 day before

**Launch Day:**
- Morning team meeting: 08:00
- Status updates: Every 2 hours
- End-of-day review: 18:00

**After Launch:**
- Daily status email: First week
- Weekly report: Ongoing

### External Communications

**Launch Announcement (Day 1):**

```
Subject: Introducing the Sci-Bono Training Management System

Dear [User/Partner],

We're excited to announce the launch of the Sci-Bono Training Management System!

Access the platform: https://training.sci-bono.co.za

Features:
✓ Online course delivery
✓ Interactive assessments
✓ Progress tracking
✓ Certificate generation
✓ Dell Solar Lab programs

Getting Started:
1. Register at the link above
2. Explore available courses
3. Enroll and start learning

Need Help?
- User Guide: [Link]
- Support Email: support@sci-bono.co.za
- Support Phone: [Number]

Thank you for being part of this journey!

Sci-Bono Discovery Centre
```

**Week 1 Update:**

```
Subject: Week 1 Update - Sci-Bono TMS

We've completed our first week! Here's what's happening:

By the Numbers:
- XX registered users
- XX course enrollments
- XX assessments completed
- XX certificates issued

Thank you for your patience and feedback. Keep it coming!
```

### Issue Communications

**For Critical Issues:**

```
Subject: [URGENT] System Issue - [Brief Description]

We're aware of an issue affecting [feature/users].

What's happening: [Description]
When: [Time detected]
Impact: [Who is affected]
Status: [Investigating/Working on fix/Resolved]
ETA: [Expected resolution time]

Workaround: [If available]

We'll update you within [timeframe].
```

**For Resolved Issues:**

```
Subject: [RESOLVED] System Issue - [Brief Description]

The issue affecting [feature/users] has been resolved.

Issue: [Description]
Duration: [Start time - End time]
Cause: [Root cause]
Resolution: [What was done]

We apologize for any inconvenience. Thank you for your patience.
```

---

## Rollback Procedure

**If critical issues arise and rollback is necessary:**

1. **Make the decision quickly**
   - Don't wait too long
   - Better to rollback and fix than struggle forward

2. **Execute rollback**
   ```bash
   sudo /var/www/html/Sci-Bono_TrainingSys/scripts/rollback.sh
   ```

3. **Verify rollback successful**
   - Test critical paths
   - Check data integrity
   - Verify system stable

4. **Communicate rollback**
   - Notify users
   - Explain situation
   - Set expectations for re-launch

5. **Post-mortem**
   - Identify what went wrong
   - Fix issues
   - Update procedures
   - Schedule new launch date

---

## Success Criteria

Launch is considered successful when:

- [ ] Zero critical bugs in production
- [ ] System uptime > 99.5% in first week
- [ ] Page load times < 3 seconds
- [ ] No data loss or corruption
- [ ] User satisfaction > 4.0/5.0
- [ ] 50+ user registrations in first week
- [ ] 20+ course enrollments in first week
- [ ] Positive feedback from stakeholders
- [ ] Support volume manageable
- [ ] Team confident in system stability

---

## Post-Launch Optimization Plan

**Week 2-4:**
- Monitor metrics and optimize
- Fix medium/low priority bugs
- Implement user feedback
- Add requested features
- Improve documentation

**Month 2-3:**
- Sprint 7 planning (if applicable)
- Advanced features
- Mobile app exploration
- API expansions
- Integration opportunities

---

**Document Version:** 1.0
**Last Updated:** Sprint 6 - Go-Live Phase
**Deployment Date:** [To be scheduled after UAT]
