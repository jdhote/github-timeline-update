# Email Verification & Automated GitHub Update System

A **PHP 8.3-based web application** that allows users to register with their email, verify their account through a secure link, and receive periodic **GitHub timeline updates** via email. A **CRON job** runs every 5 minutes to fetch updates and deliver them to verified users automatically.  
Users can **unsubscribe at any time** via a link included in every email.

---

## 📌 Features

- **Email Verification Flow**  
  - Users sign up with their email address.  
  - A unique verification link is sent via email.  
  - Only verified users are added to the mailing list.

- **Automated GitHub Updates**  
  - CRON job runs every 5 minutes to fetch the latest GitHub timeline updates.  
  - Sends updates automatically to all verified users.

- **Lightweight Pending System**  
  - Temporary storage of unverified users in `pending.txt`.  
  - Cleared upon successful verification.

- **Unsubscribe Anytime**  
  - Every email contains an **unsubscribe link**.  
  - Clicking the link immediately removes the user from the mailing list.


---

## 🛠️ Tech Stack

- **Backend:** PHP 8.3  
- **Frontend:** HTML, CSS  
- **Scheduler:** CRON (5-minute interval)  
- **Email Delivery:** PHP `mail()` function

---

## 🚀 Setup Instructions

1. **Clone the Repository**
   ```bash
   git clone https://github.com/jdhote/github-timeline-update.git
   cd github-timeline-update
