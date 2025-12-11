# Dell Solar Lab Program - Demo Content Specification

## Overview

This document describes the comprehensive demo content created for the Dell Solar Lab program at Sci-Bono Discovery Centre.

## Content Summary

### Organization
- **Name:** Dell Solar Lab - Sci-Bono
- **Code:** DELL-SL
- **Description:** Dell Technologies Solar Learning Lab providing digital skills training to educators and youth

### Staff Accounts
1. **Program Manager**
   - Name: Ezekiel Shabe
   - Email: ezekiel.shabe@sci-bono.co.za
   - Password: DellSolar2024!
   - Role: Admin

2. **Lead Trainer**
   - Name: Zelda Fynn
   - Email: zelda.fynn@sci-bono.co.za
   - Password: Trainer2024!
   - Role: Trainer

---

## Course 1: Computer Literacy Fundamentals

**Code:** DELL-CL101
**Duration:** 20 hours
**Level:** Beginner
**Status:** Published

### Description
Essential digital skills for educators and learners. Covers computer hardware, internet basics, productivity software, and digital safety.

### Modules (4)

#### Module 1: Understanding Computer Hardware
1. **Introduction to Computer Hardware** - Components, CPU, RAM, storage, peripherals
2. **Peripheral Devices and Ports** - USB, HDMI, connections, wireless technology
3. **Basic Computer Maintenance** - Updates, cleaning, troubleshooting

#### Module 2: Internet and Email Basics
4. **Internet Basics and Browsers** - WWW, browsers, navigation
5. **Search Engines and Research Skills** - Google, search techniques, source evaluation
6. **Email Essentials** - Email structure, etiquette, professional communication

#### Module 3: Microsoft Office Essentials
7. **Microsoft Word Basics** - Document creation, formatting, professional documents
8. **Excel Spreadsheet Basics** - Cells, formulas (SUM, AVERAGE), formatting
9. **PowerPoint Presentation Skills** - Slide design, presentation principles

#### Module 4: Digital Safety and Ethics
10. **Online Safety and Privacy** - Passwords, phishing, social media privacy
11. **Digital Citizenship** - Netiquette, digital footprint, information literacy
12. **Copyright and Creative Commons** - Copyright basics, CC licenses, fair use

### Assessment
- **Title:** Computer Literacy Final Assessment
- **Type:** Quiz
- **Questions:** 8 (MCQ, True/False, Multiple Select, Short Answer, Essay)
- **Time Limit:** 45 minutes
- **Passing Score:** 70%
- **Max Attempts:** 3

**Question Types:**
- 3 Multiple Choice (CPU identification, URL definition, Excel formulas)
- 2 True/False (Password safety, Creative Commons)
- 1 Multiple Select (Input devices)
- 1 Short Answer (Email components)
- 1 Essay (Digital citizenship principles)

---

## Course 2: Introduction to Scratch Programming

**Code:** DELL-SCR101
**Duration:** 16 hours
**Level:** Beginner
**Status:** Published

### Description
Learn block-based programming with Scratch! Perfect for educators teaching coding to children ages 8-16. Build interactive stories, games, and animations.

### Modules (4)

#### Module 1: Scratch Basics
1. **Welcome to Scratch** - What is Scratch, why use it, getting started
2. **The Scratch Interface** - Stage, sprites, blocks palette, scripts area
3. **Your First Program** - Hello world, moving sprites, basic blocks

#### Module 2: Programming Concepts
4. **Motion and Events** - Motion blocks, event triggers, keyboard input
5. **Variables and Data** - Creating variables, storing information, displaying data
6. **Loops and Conditionals** - Repeat blocks, forever loops, if-then statements

#### Module 3: Creative Projects
7. **Building a Simple Game** - Catch the Apple game walkthrough
8. **Interactive Storytelling** - Multiple sprites, dialogue, scene changes
9. **Sound and Music** - Sound effects, music blocks, recording audio

#### Module 4: Teaching with Scratch
10. **Scratch in the Classroom** - Lesson planning, classroom management
11. **Assessment Strategies** - Rubrics, peer review, portfolios
12. **Resources and Community** - ScratchEd, CS First, community engagement

### Assessment
- **Title:** Scratch Programming Assessment
- **Type:** Quiz
- **Questions:** 8
- **Time Limit:** 40 minutes
- **Passing Score:** 70%
- **Max Attempts:** 3

**Question Types:**
- 4 Multiple Choice (Forever block, costume changes, stage coordinates, looks blocks)
- 2 True/False (Variables, broadcasting)
- 1 Multiple Select (Event blocks)
- 1 Short Answer (Control block category)
- 1 Essay (Teaching loops to Grade 5)

---

## Course 3: 3D Design with Tinkercad
*(To be implemented - follows same pattern)*

**Code:** DELL-TK101
**Duration:** 12 hours
**Level:** Beginner

### Planned Modules (4)
1. Tinkercad Interface and Basics
2. 3D Design Techniques
3. Preparing for 3D Printing
4. Curriculum Integration for Educators

### Planned Content
- 12 lessons (3 per module)
- 1 comprehensive assessment (8 questions)
- Practical design projects
- Classroom integration strategies

---

## Course 4: Robotics and Automation Basics
*(To be implemented - follows same pattern)*

**Code:** DELL-ROB101
**Duration:** 24 hours
**Level:** Intermediate

### Planned Modules (4)
1. Introduction to Robotics
2. Electronics Fundamentals
3. Arduino Programming
4. Building and Programming Robots

### Planned Content
- 12 lessons (3 per module)
- 1 comprehensive assessment (8 questions)
- Hands-on robot building activities
- Arduino coding projects

---

## Implementation Details

### Database Structure

**Tables Populated:**
- `organizations` - 1 record (Dell Solar Lab)
- `users` - 2 records (Manager, Trainer)
- `courses` - 2 records (Computer Literacy, Scratch)
- `modules` - 8 records (4 per course)
- `lessons` - 24 records (12 per course)
- `assessments` - 2 records (1 per course)
- `questions` - 16 records (8 per assessment)
- `question_options` - 40+ records (for MCQ and Multiple Select)

### Content Quality Standards

1. **Authentic Content** - No Lorem Ipsum, professional educational writing
2. **Practical Focus** - Real-world applications and classroom examples
3. **Progressive Difficulty** - Beginner to intermediate progression
4. **Assessment Variety** - All 8 question types represented
5. **South African Context** - Relevant to local educators and learners

### Running the Seed

```bash
# From project root
./database/seeds/run_seeds.sh

# Or manually
php database/seeds/004_dell_solar_lab_program.php
```

### Extensibility

The seed file is designed to be:
- **Modular** - Easy to add Courses 3 & 4
- **Reusable** - Pattern can be copied for other organizations
- **Testable** - Transaction-based for safe testing
- **Documented** - Clear structure and comments

---

## Future Enhancements

### Phase 3 Extensions (if time permits):
1. **Course 3: 3D Design with Tinkercad**
   - Tinkercad interface tutorials
   - Design projects (keychain, pencil holder, puzzle)
   - 3D printing preparation
   - Classroom integration

2. **Course 4: Robotics and Automation**
   - Robot components and sensors
   - Arduino programming basics
   - Building simple robots
   - Automation projects

3. **Demo Learner Accounts**
   - 20 sample learner accounts
   - Varied enrollment status
   - Sample progress data
   - Sample assessment submissions

4. **Resource Files**
   - PDF lesson guides
   - Video tutorial placeholders
   - Project templates
   - Assessment answer keys

---

## Testing the Demo Content

### Verification Checklist

**After running seed:**
- [ ] Login as Program Manager (ezekiel.shabe@sci-bono.co.za)
- [ ] Verify 2 courses are published
- [ ] Check each course has 4 modules
- [ ] Verify each module has 3 lessons
- [ ] Review lesson content (no Lorem Ipsum)
- [ ] Check assessments are published
- [ ] Verify questions display correctly
- [ ] Test enrolling a learner
- [ ] Take a sample assessment
- [ ] Check progress tracking

### Sample User Journeys

1. **Educator Onboarding**
   - Register as trainer
   - Browse available courses
   - Enroll in Computer Literacy
   - Complete Module 1
   - Take assessment

2. **Program Management**
   - Login as manager
   - View course roster
   - Enroll bulk users
   - Monitor progress
   - Generate reports

---

## Credits

**Content Created For:** Sci-Bono Discovery Centre
**Program:** Dell Technologies Solar Learning Lab
**Sprint:** Sprint 6 - Phase 3
**Date:** 2024

**Educational Alignment:**
- South African CAPS curriculum compatible
- UNESCO ICT Competency Framework
- ISTE Standards for Educators
- 21st Century Skills Framework
