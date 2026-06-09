# EduAI E-Learning Platform - Documentation

## Table of Contents
1. [System Overview](#system-overview)
2. [Installation & Setup](#installation--setup)
3. [Accessing the System](#accessing-the-system)
4. [User Roles](#user-roles)
5. [Student Features](#student-features)
6. [Teacher Features](#teacher-features)
7. [Course Management](#course-management)
8. [Quiz System](#quiz-system)
9. [AI Features](#ai-features)
10. [API Endpoints](#api-endpoints)
11. [Database](#database)
12. [Troubleshooting](#troubleshooting)

---

## System Overview

EduAI is an e-learning platform for university students and teachers. It includes course management, quizzes, progress tracking, and an AI chatbot assistant.

Main features:
- AI Chatbot for student support
- Course and material management
- Quiz creation and grading
- Progress analytics
- AI-powered course recommendations
- Video lessons and Zoom integration

---

## Installation & Setup

### Requirements
- XAMPP (Apache + MySQL + PHP)
- Any modern web browser
- PHP 7.4 or higher
- MySQL 5.7 or higher

### Installation Steps

1. Install XAMPP
   - Download from https://www.apachefriends.org/
   - Install to C:\xampp

2. Copy project files
   - Place E-learning folder in C:\xampp\htdocs\
   - Path should be: C:\xampp\htdocs\E-learning\

3. Start services
   - Open XAMPP Control Panel
   - Start Apache
   - Start MySQL

4. Run setup
   - Open browser: http://localhost/E-learning/setup.php
   - Setup creates database, directories, and demo accounts
   - Click "Go to Login" when complete

---

## Accessing the System

### Main URLs

Homepage: http://localhost/E-learning/
Login: http://localhost/E-learning/login.php
Register: http://localhost/E-learning/register.php
Setup: http://localhost/E-learning/setup.php
Student Dashboard: http://localhost/E-learning/student/dashboard.php
Teacher Dashboard: http://localhost/E-learning/teacher/dashboard.php

### Demo Accounts

Teacher Account:
Email: teacher1@elearn.com
Password: password

Student Account:
Email: student1@elearn.com
Password: password

---

## User Roles

### Student Access

Dashboard: http://localhost/E-learning/student/dashboard.php

Available pages:
- Dashboard - overview, stats, recommendations
- Courses - browse and enroll
- Course View - materials, videos, quizzes
- Quiz Take - complete timed quizzes
- Results - quiz history
- Chatbot - AI assistant

### Teacher Access

Dashboard: http://localhost/E-learning/teacher/dashboard.php

Available pages:
- Dashboard - overview and stats
- Manage Courses - create, edit, delete
- Upload Materials - PDFs, videos, exams
- Create Quiz - build MCQ quizzes
- Students Progress - track performance
- Meeting Manage - schedule Zoom sessions

---

## Student Features

### Dashboard

Statistics shown:
- Enrolled Courses - total courses enrolled
- Quizzes Taken - number of completed quizzes
- Average Score - overall performance percentage
- Streak - learning activity status

My Enrolled Courses:
- View all enrolled courses
- Shows material and quiz counts
- Filter by category
- Quick access to course content

Performance Analytics:
- Circular chart showing average score
- Status indicator:
  - On Track (70%+) - green
  - Needs Work (50-69%) - yellow
  - At Risk (<50%) - red

Recent Quizzes:
- Last 5 quiz attempts with scores
- Color-coded by performance
- Link to full results page

AI Recommendations:
- Personalized course suggestions
- Based on activity and performance
- Analyzes enrollment patterns

### Browsing Courses

URL: http://localhost/E-learning/student/courses.php

Features:
- Browse all active courses
- Filter by category
- Search by title
- View course details
- One-click enrollment

### Taking Quizzes

URL: http://localhost/E-learning/student/quiz_take.php?id=QUIZ_ID

Features:
- Timed quizzes with countdown
- Multiple choice questions
- One attempt per quiz
- Instant scoring
- View correct answers after submission

Quiz process:
1. Start quiz (timer begins)
2. Answer questions
3. Submit
4. View score and answers
5. Return to dashboard

### Viewing Results

URL: http://localhost/E-learning/student/results.php

Shows:
- Complete quiz history
- Score percentages
- Date and time of attempts
- Filter by course

---

## Teacher Features

### Dashboard

Statistics:
- My Courses - total courses created
- Students - enrolled students across all courses
- Quizzes - total quizzes created
- Materials - total uploaded materials

Quick Actions:
- New Course
- Upload Material
- Create Quiz
- View Progress

Recent Quiz Results:
- Live feed of student submissions
- Student names and scores
- Color-coded performance
- Timestamp for each attempt

My Courses Table:
- All created courses
- Enrollment counts
- Status (active/inactive)
- Quick edit and upload links

### Managing Courses

URL: http://localhost/E-learning/teacher/courses_manage.php

Features:
- Create new courses (title, description, category)
- Edit existing courses
- Delete courses
- Set Zoom meeting links
- Toggle active/inactive status
- View enrollment stats

### Uploading Materials

URL: http://localhost/E-learning/teacher/upload_material.php

Supported types:
- PDF documents
- Video files (MP4, AVI, MOV)
- Past exam papers
- External links (YouTube, Drive, etc.)

Upload process:
1. Select course
2. Choose material type
3. Upload file or paste link
4. Add title and description
5. Submit

Storage:
- PDFs: /uploads/materials/
- Videos: /uploads/videos/
- Exams: /uploads/exams/

### Creating Quizzes

URL: http://localhost/E-learning/teacher/quiz_create.php

Configuration:
- Quiz title
- Associated course
- Time limit (minutes)
- Total marks
- Multiple choice questions

Question format:
- Question text
- Options A, B, C, D
- Correct answer selection

Features:
- Add multiple questions
- Set time limits
- Custom scoring

### Tracking Progress

URL: http://localhost/E-learning/teacher/students_progress.php

Analytics:
- Per-course performance
- Individual student tracking
- Quiz breakdowns
- Average scores
- Trends over time

### Managing Meetings

URL: http://localhost/E-learning/teacher/meeting_manage.php

Features:
- Zoom integration
- Schedule meetings
- Send notifications
- Meeting notes

---

## Course Management

### Course Categories

- Database Systems
- Web Development
- Software Engineering
- Cybersecurity
- Mobile Development
- Cloud Computing

### Course Structure

Each course contains:
- Description and objectives
- Teacher information
- Learning materials
- Video lectures
- Quizzes
- Live Zoom sessions

### Enrollment

Process:
1. Student browses courses
2. Clicks "Enroll" button
3. System checks if already enrolled
4. Adds enrollment record
5. Course appears in "My Courses"
6. Student gains access to materials

---

## Quiz System

### Quiz Types

- Conceptual quizzes - theory and understanding
- Practical quizzes - application
- Final exams - comprehensive assessment

### Features

Student features:
- Timer with visual countdown
- Single attempt per quiz
- Auto-save progress
- Instant feedback
- Question-by-question review

Teacher features:
- Question bank
- Custom scoring
- Time control
- Performance analytics
- Grade distribution stats

### Grading

90-100% - A (Excellent)
80-89%  - B (Very Good)
70-79%  - C (Good)
60-69%  - D (Satisfactory)
<60%    - F (Fail)

### Quiz Workflow

Student side:
1. View available quizzes
2. Click "Take Quiz"
3. Timer starts
4. Answer questions
5. Submit before time expires
6. View score and correct answers
7. Results saved to history

Teacher side:
1. Create quiz with questions
2. Set time limit and marks
3. Publish to course
4. Monitor submissions
5. View analytics
6. Export results

---

## AI Features

### AI Chatbot

Location: Floating button (bottom-right corner) on student pages

Capabilities:
- Answer course questions
- Provide study tips
- Recommend resources
- Help with platform navigation
- Suggest learning paths
- 24/7 availability

Usage example:
Student: "What should I study for Database Systems?"
Chatbot: "Focus on relational design, SQL queries, normalization, transactions, and indexing. Start with Week 1-3 materials, then try the practice quizzes."

### Smart Recommendations

Algorithm considers:
- Current enrolled courses
- Quiz performance
- Time spent on materials
- Category preferences
- Difficulty progression

Recommendation types:
- Next level courses
- Related topics
- Skill gap courses
- Career-aligned courses

### Performance Prediction

Predicts student success likelihood
Identifies at-risk students early
Suggests interventions

Status indicators:
- On Track (70%+ avg) - consistent progress, regular participation
- Needs Work (50-69% avg) - irregular progress, some missed quizzes
- At Risk (<50% avg) - falling behind, low engagement

---

## API Endpoints

Base URL: http://localhost/E-learning/api/

### 1. Chatbot API

Endpoint: chatbot_api.php
Method: POST

Request:
{
  "message": "What is normalization?",
  "student_id": 123
}

Response:
{
  "reply": "Normalization is the process of organizing data...",
  "timestamp": "2025-01-15 10:30:00"
}

### 2. Recommendation API

Endpoint: recommend.php
Method: GET
Parameters: student_id=123

Response:
{
  "recommendations": [
    {
      "course_id": 5,
      "title": "Advanced Database Systems",
      "category": "Database",
      "score": 0.87
    }
  ]
}

### 3. Quiz Submission API

Endpoint: submit_quiz.php
Method: POST

Request:
{
  "quiz_id": 10,
  "student_id": 123,
  "answers": {
    "1": "A",
    "2": "C",
    "3": "B"
  }
}

Response:
{
  "score": 8,
  "total": 10,
  "percentage": 80,
  "passed": true
}

### 4. Enrollment API

Endpoint: enroll.php
Method: POST

Request:
{
  "course_id": 7,
  "student_id": 123
}

Response:
{
  "success": true,
  "message": "Successfully enrolled"
}

### 5. Review API

Endpoint: get_review.php
Method: GET
Parameters: course_id=7

Response:
{
  "reviews": [
    {
      "student_name": "Amanuel Agape",
      "rating": 5,
      "comment": "Excellent course!",
      "date": "2025-01-10"
    }
  ],
  "average_rating": 4.5
}

### 6. Performance Prediction API

Endpoint: predict.php
Method: POST

Request:
{
  "student_id": 123,
  "course_id": 5
}

Response:
{
  "predicted_score": 78.5,
  "confidence": 0.85,
  "status": "on_track"
}

---

## Database

Database name: elearning_db

### Main Tables

users - all users (students, teachers)
- user_id (primary key)
- name
- email (unique)
- password_hash
- role ('student' or 'teacher')
- created_at

courses - all courses
- course_id (primary key)
- teacher_id (foreign key to users)
- title
- description
- category
- zoom_link
- status ('active' or 'inactive')
- created_at

enrollments - student course enrollments
- enrollment_id (primary key)
- student_id (foreign key to users)
- course_id (foreign key to courses)
- enrolled_at
- unique constraint on (student_id, course_id)

materials - learning materials
- material_id (primary key)
- course_id (foreign key to courses)
- title
- type ('pdf', 'video', 'exam', 'link')
- file_path
- uploaded_at

quizzes - quiz information
- quiz_id (primary key)
- course_id (foreign key to courses)
- title
- time_limit (minutes)
- total_marks
- created_at

quiz_questions - individual questions
- question_id (primary key)
- quiz_id (foreign key to quizzes)
- question_text
- option_a, option_b, option_c, option_d
- correct_answer ('A', 'B', 'C', or 'D')

quiz_results - student quiz attempts
- result_id (primary key)
- quiz_id (foreign key to quizzes)
- student_id (foreign key to users)
- score
- total
- taken_at
- unique constraint on (quiz_id, student_id) - one attempt per quiz

student_features - for AI recommendations
- student_id (foreign key to users)
- avg_score
- quizzes_taken
- courses_enrolled
- engagement_score
- last_updated

### Relationships

Teachers create courses (1:many)
Students enroll in courses (many:many through enrollments)
Courses have materials (1:many)
Courses have quizzes (1:many)
Quizzes have questions (1:many)
Students take quizzes (many:many through quiz_results)

---

## Troubleshooting

### Common Issues

1. Database Connection Error
Problem: Cannot connect to MySQL
Solutions:
- Start MySQL in XAMPP Control Panel
- Check if port 3306 is available
- Verify credentials in config/db.php
- Run setup.php again

2. Page Not Found (404)
Problem: Wrong URL or Apache not running
Solutions:
- Start Apache in XAMPP
- Check URL: http://localhost/E-learning/
- Verify folder is in C:\xampp\htdocs\E-learning\
- Check Apache port (80 or 8080)

3. Upload Failed
Problem: Cannot upload files
Solutions:
- Run setup.php to create directories
- Check folder permissions
- Verify php.ini settings:
  upload_max_filesize = 50M
  post_max_size = 50M
- Restart Apache after php.ini changes

4. Login Doesn't Work
Problem: Can't login with correct credentials
Solutions:
- Run setup.php to import database
- Clear browser cookies/cache
- Verify demo accounts in database
- Check session settings

5. Chatbot Not Responding
Problem: No reply from chatbot
Solutions:
- Check /api/chatbot_api.php exists
- Open browser console (F12) for errors
- Test API directly
- Verify database connection

6. Quiz Timer Not Working
Problem: Timer doesn't count down
Solutions:
- Enable JavaScript in browser
- Check console for errors (F12)
- Clear browser cache
- Try different browser

7. No Recommendations
Problem: AI recommendations not showing
Solutions:
- Enroll in at least one course
- Complete at least one quiz
- Check /api/recommend.php file
- Verify student_features table

8. Port 80 Already in Use
Problem: Apache won't start
Solutions:
- Stop Skype (uses port 80)
- Stop IIS (Windows)
- Change Apache port:
  - Edit httpd.conf
  - Change "Listen 80" to "Listen 8080"
  - Access via http://localhost:8080/E-learning/

### Log Files

Apache errors: C:\xampp\apache\logs\error.log
MySQL errors: C:\xampp\mysql\data\mysql_error.log

PHP errors:
Enable in php.ini:
display_errors = On
error_reporting = E_ALL

### Performance Tips

Slow loading:
- Clear browser cache
- Optimize images
- Check MySQL query performance
- Increase PHP memory in php.ini:
  memory_limit = 256M

Slow queries:
- Add database indexes
- Optimize JOINs
- Use LIMIT for large results
- Enable MySQL query cache

---

## System Requirements

Minimum:
- Windows 7/8/10/11 (64-bit)
- 4 GB RAM
- 2 GB free space
- Chrome 90+, Firefox 88+, Edge 90+

Recommended:
- Windows 10/11 (64-bit)
- 8 GB RAM or more
- 5 GB free space
- Latest Chrome or Firefox
- Stable internet connection

---

## Security

Password security:
- Passwords hashed using bcrypt
- Minimum 6 characters required
- Never stored in plain text

Session management:
- PHP sessions for authentication
- Role-based access control
- Auto logout on inactivity

SQL injection prevention:
- Prepared statements
- Parameter binding
- Input validation

File upload security:
- File type validation
- File size limits
- Sanitized file names
- Separate upload directories

For production:
- Change default database credentials
- Use HTTPS (SSL)
- Add CSRF tokens
- Rate limit APIs
- Enable security headers
- Regular backups
- Keep software updated

---

## Support

Email: info@elearn.edu.et
Documentation: This file

Department of Information Systems
Specializations: Database Management, Web Development, Software Engineering, AI & Machine Learning

---

## Technology Stack

Backend: PHP 7.4+
Database: MySQL 5.7+
Frontend: HTML5, Tailwind CSS, JavaScript
Charts: Chart.js
Icons: Unicode Emojis

Third-party:
- Tailwind CSS (CDN)
- Chart.js (CDN)
- Google Fonts (Inter)

---

## Quick Start

For Students:
1. Go to http://localhost/E-learning/
2. Click "Get Started" or "Login"
3. Use: student1@elearn.com / password
4. Browse and enroll in courses
5. Access materials and take quizzes
6. Track progress on dashboard
7. Use chatbot for help (bottom-right)

For Teachers:
1. Go to http://localhost/E-learning/login.php
2. Use: teacher1@elearn.com / password
3. Create a new course
4. Upload materials
5. Create quizzes
6. Monitor student progress
7. Schedule meetings

---

## Maintenance

Regular tasks:
- Database backup (weekly)
- Clear logs (monthly)
- Update dependencies (quarterly)
- Monitor disk space

Backup:
mysqldump -u root elearning_db > backup_YYYYMMDD.sql
xcopy /E /I C:\xampp\htdocs\E-learning\uploads backup_uploads\

Restore:
mysql -u root elearning_db < backup_YYYYMMDD.sql
xcopy /E /I backup_uploads\ C:\xampp\htdocs\E-learning\uploads\

---

## Future Features

Planned:
- Mobile app (iOS & Android)
- Live streaming
- Advanced analytics
- Gamification (badges, leaderboards)
- Discussion forums
- Email notifications
- SMS alerts
- Multi-language support
- Course progress tracking
- Essay/assignment submission
- Group projects
- Calendar integration

---

Last Updated: January 2025
Version: 1.0
Platform: EduAI E-Learning System
