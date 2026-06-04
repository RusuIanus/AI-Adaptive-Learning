# 🎓 AI Adaptive Learning Platform

## 📖 Overview

AI Adaptive Learning Platform is a full-stack educational web application developed as a third-year university course project in Information Technologies.

The platform provides adaptive learning and testing capabilities, allowing students to improve their knowledge through personalized recommendations, performance analysis, and educational content.

The system is inspired by Item Response Theory (IRT) concepts and includes separate roles for students and teachers.

---

# 🚀 Features

## 👨‍🎓 Student Features

* User registration and login
* Email verification
* Password recovery
* Personal dashboard
* Adaptive testing system
* Practice mode
* Knowledge base access
* Performance analytics
* Weak topic detection
* Personalized recommendations
* Progress tracking
* Certificates
* Reports history

---

## 👨‍🏫 Teacher Features

* Teacher dashboard
* Student group management
* Student assignment management
* Test creation and editing
* Question management
* Subject management
* Module and submodule management
* Knowledge base management
* Performance analytics
* Question quality analysis
* Statistics and reporting

---

# 🛠️ Technologies

## Frontend

* HTML5
* CSS3
* JavaScript
* Bootstrap

## Backend

* PHP

## Database

* MySQL
* phpMyAdmin

## Tools

* Git
* GitHub
* XAMPP
* Postman

## Additional Features

* JSON Import System
* PDF Certificate Generation
* Session Management
* Authentication & Authorization
* Role-Based Access Control (RBAC)

---

# 🗄️ Database Structure

The platform uses a relational MySQL database consisting of 14 interconnected tables:

* users
* subjects
* questions
* question_attempts
* results
* mistakes
* certificates
* assigned_tests
* class_groups
* group_students
* knowledge_modules
* knowledge_submodules
* email_verifications
* password_resets

---

# 📥 JSON Question Import

The system includes an automatic JSON import module.

Features:

* Import large sets of questions
* Validate question structure
* Automatically insert data into MySQL
* Simplify educational content management

---

# 🔐 Security

Implemented security mechanisms:

* Password hashing
* Session management
* Role verification
* Protected teacher-only sections
* Email verification
* Password recovery system

---

# 📸 Screenshots

## Authentication

### Login & Registration

![Login & Registration](screenshots/01_login_register.jpg)

User registration, authentication, email verification and password recovery.

---

## Student Dashboard

### Main Dashboard

![Student Dashboard](screenshots/02_student_dashboard.jpg)

Student learning overview and statistics.

### Subject Progress

![Subject Progress](screenshots/03_subjects_progress.jpg)

Progress tracking across learning domains.

### Adaptive Testing

![Adaptive Testing](screenshots/04_adaptive_tests.jpg)

Adaptive testing system inspired by IRT principles.

### Knowledge Base

![Knowledge Base](screenshots/05_knowledge_base.jpg)

Educational content organized into modules and submodules.

### Reports & Certificates

![Reports & Certificates](screenshots/06_reports_certificates.jpg)

Automatic report generation and certificate management.

### Learning Recommendations

![Learning Recommendations](screenshots/07_learning_recommendations.jpg)

Personalized recommendations based on performance.

### Student Analytics

![Student Analytics](screenshots/08_student_analytics.jpg)

Performance monitoring and learning statistics.

---

## Database

### Database Structure

![Database Structure](screenshots/09_database_structure.jpg)

Relational MySQL database architecture.

---

## Teacher Dashboard

### Teacher Dashboard

![Teacher Dashboard](screenshots/10_teacher_dashboard.jpg)

Teacher administration panel.

### Group Management

![Group Management](screenshots/11_group_management.jpg)

Managing student groups.

### Test Assignment

![Test Assignment](screenshots/12_test_assignment.jpg)

Assigning tests to groups and students.

### Question Management

![Question Management](screenshots/13_question_management.jpg)

Creating and editing questions.

### Subject Management

![Subject Management](screenshots/14_subject_management.jpg)

Managing educational subjects and content.

### Question Analytics

![Question Analytics](screenshots/15_question_analytics.jpg)

Question quality analysis and statistics.

---

## Architecture

### Teacher Panel

![Teacher Panel](screenshots/16_teacher_panel.jpg)

Role-based teacher functionality.

### Project Structure

![Project Structure](screenshots/17_project_structure.jpg)

Project directory structure and organization.

---

# ⚙️ Installation

1. Install XAMPP or another PHP/MySQL environment.
2. Import the SQL database structure from the `bdmaker` directory.
3. Configure database connection settings.
4. Start Apache and MySQL.
5. Open the application in your browser.

---

# 🎯 Educational Purpose

This project was developed as a third-year university course project for the Information Technologies specialization.

The goal of the project is to combine:

* Web Development
* Database Design
* Adaptive Learning Systems
* User Management
* Educational Analytics

---

# 🔗 Repository

GitHub Repository:

https://github.com/RusuIanus/AI-Adaptive-Learning

---

# 👨‍💻 Author

Ianuș Rusu

3rd Year Student – Information Technologies

State University of Moldova

Course Project – 2026
