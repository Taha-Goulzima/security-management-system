# Security Personnel Management System

A simple, modern PHP application for managing security agents, sites, and shifts.

## 🚀 Setup Instructions

1.  **Database Setup**
    - Open phpMyAdmin or your MySQL client.
    - Create a database named `security_management` (or allow the script to do it).
    - Import the file `database/schema.sql`.

2.  **Configuration**
    - Open `app/Config/Database.php`.
    - Check the credentials (default: `root`, password empty). Update if necessary.

3.  **Run the Application**
    - Place the project folder `emsi-proj` in `htdocs`.
    - Open your browser and go to `http://localhost/emsi-proj/public`.

## 🔑 Default Credentials

**Administrator:**
- Email: `admin@emsi.ma`
- Password: `admin123`

**Agents:**
- Create new agents via the Admin Panel.
- They will use the email you provide and the initial password you set.

## 📱 Features

- **Admin Panel**: Manage Agents, Sites, and Assign Shifts.
- **Agent Dashboard**: Mobile-friendly view to check schedule and Mark Attendance (Check-in/Out).
- **Security**: Password hashing, Session management, Input validation.

## 📂 Project Structure

- `app/`: Core application logic (MVC).
- `public/`: Public entry point (`index.php`) and assets.
- `database/`: SQL scripts.
- `routes/`: Route definitions.

## 👨‍💻 Developed by
Your AI Assistant using PHP, MySQL, and TailwindCSS.
