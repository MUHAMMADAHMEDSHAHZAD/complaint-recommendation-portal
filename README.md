# 🎓 Complaint & Recommendation Management Portal

A full-stack web-based portal built with **PHP** and **MySQL** that allows students to file complaints, track their resolution status, submit feedback, and receive category-specific recommendations — while giving administrators a centralized dashboard to manage, assign, and resolve issues efficiently.

This was developed as a **Final Year Project (FYP)**, simulating a real-world institutional complaint-handling system with role-based access control (Student / Admin), a ticketing workflow, and basic analytics.

---

## 📌 Overview

Educational institutions often rely on informal or paper-based methods to handle student complaints — leading to lost requests, no accountability, and no way to track resolution timelines. This project digitizes that entire workflow into a simple, structured web portal:

- Students register, log in, and raise complaints under specific categories.
- Each complaint is assigned a unique **ticket number** and tracked through a defined status lifecycle.
- Admins can view, assign, and resolve complaints, and reply with a resolution message.
- Once resolved, students are prompted to confirm satisfaction — reopening the ticket automatically if they are not satisfied.
- A general feedback and recommendations module supports lighter-weight, non-complaint interactions.

---

## ✨ Features

### 👨‍🎓 Student Side
- **Account Registration & Login** — students sign up with name, registration number, email, degree, semester, and password.
- **Password Recovery** — reset password using registered email + registration number verification.
- **Dashboard** — live stats showing total, pending, and resolved complaint counts.
- **Submit Complaint** — file a new complaint under a category (Academic, Hostel, Transport, I.T Support), with subject and description. Auto-assigned a unique ticket number (`MNS-<timestamp>`).
- **Category-Based Tips** — contextual recommendation tips shown while filing a complaint.
- **Track Complaint Status** — view full complaint history with live status badges.
- **Satisfaction Confirmation** — once resolved, student confirms satisfaction; if unsatisfied, ticket reopens automatically.
- **General Feedback** — submit open-ended feedback outside the formal complaint system.
- **Recommendations Page** — browse general tips organized by category.

### 🛠️ Admin Side
- **Secure Admin Login** — separate authentication restricted to `admin` role.
- **Analytics Dashboard** — total/pending/resolved counts, complaints by category, unresolved-by-category breakdown.
- **Role-based Complaint Visibility** — super admin sees all; department admins see only their department's complaints.
- **Assign Complaints** — route incoming complaints to the relevant department.
- **Resolve Complaints** — reply with resolution message, triggers student satisfaction prompt.
- **View Student Feedback** — dedicated panel to review all feedback.

---

## 🧱 Tech Stack

| Layer | Technology |
|---|---|
| Backend | PHP (procedural, mysqli) |
| Database | MySQL |
| Frontend | HTML5, CSS3, Bootstrap 5 |
| Session Management | PHP Sessions |
| Hosting | InfinityFree |

---

## 🗄️ Database Schema

**`users`** — id, email, password, full_name, reg_no, degree, semester, role (admin/student)

**`complaints`** — id, ticket_no, student_email, category, subject, description, assigned_to, status, admin_reply, satisfaction_status, created_at

**`feedback`** — id, student_email, message, date_submitted

**`recommendations`** — id, category, tip_text

---

## 🔄 Complaint Lifecycle
