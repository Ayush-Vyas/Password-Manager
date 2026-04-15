# 🔐 Password Manager

**Password Manager** is a secure PHP-based web application that allows users to safely store, manage, and retrieve their passwords. The system uses encryption techniques to protect sensitive data and ensures that user credentials remain confidential.

---

## 🚀 Features

### 👤 User Authentication

* User Registration & Login
* Secure Session Management
* Logout Functionality

---

### 🔑 Password Management

* Store Website Credentials (URL, Username, Password)
* View Saved Passwords
* Edit / Update Credentials
* Delete Stored Passwords

---

### 🔒 Security Features

* Password Encryption before storage
* Secure database handling
* Protection against unauthorized access
* Hidden password display (masked view)

---

### ⚡ Additional Functionalities

* Clean and responsive UI
* Dashboard for managing all credentials
* Organized storage system

---

## 🧰 Tech Stack

* **Frontend:** HTML, CSS, JavaScript
* **Backend:** PHP
* **Database:** MySQL
* **Server:** WAMP / XAMPP

---

## 📁 Project Structure

```id="pm1"
Password-Manager/
│
├── assets/                # CSS, JS, UI files
├── database/              # SQL file (optional/sample)
├── vault/                 # Stored passwords (ignored in Git)
│
├── index.php              # Landing page
├── dashboard.php          # User dashboard
├── add_password.php       # Add new credentials
├── view_passwords.php     # View stored data
├── edit_password.php      # Update credentials
├── delete_password.php    # Remove credentials
│
├── login.php
├── register.php
├── logout.php
│
├── config.php (ignored)
└── README.md
```

---

## ⚙️ Setup Instructions (Run Locally)

1. Install **WAMP / XAMPP**

2. Place project folder inside:

   ```
   /www (WAMP) OR /htdocs (XAMPP)
   ```

3. Start Apache & MySQL

4. Import database:

   * Open phpMyAdmin
   * Create database (e.g., `password_manager`)
   * Import SQL file (if provided)

5. Configure database:

   * Create your own `config.php`
   * Add credentials:

     ```php
     mysqli_connect("localhost", "root", "", "password_manager");
     ```

6. Run project:

   ```
   http://localhost/Password-Manager/
   ```

---

## 🔐 Security Notes

* Sensitive files (`config.php`, `.env`) are excluded using `.gitignore`
* Do NOT upload real passwords or personal data
* Encryption is applied before storing passwords
* Use strong passwords for testing

---

## 📸 Screenshots

<img width="1919" height="913" alt="image" src="https://github.com/user-attachments/assets/2c478a28-f47b-46d0-82b5-bcdec8c75db9" />

* Login / Register Page
* Dashboard
* Add Password Form
* Stored Credentials View

---

## 📌 Future Enhancements

* AES Encryption for stronger security
* Master Password System
* Two-Factor Authentication (2FA)
* Password Strength Checker
* Auto Password Generator
* Cloud Deployment

---

## 👨‍💻 Authors

* Ayush Vyas
* Aarchi Patel

---

## ⭐ Support

If you found this project useful, give it a ⭐ on GitHub!

---
