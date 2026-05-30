# Banking System Management Project

## Overview

This project is a web-based Banking System developed using PHP and MySQL. It allows users to create accounts, perform banking transactions, and enables administrators to manage and approve accounts.

The application demonstrates database management, transaction processing, user authentication, and role-based access control using PHP and MySQL.

---

## Features

### User Features

* User Registration
* User Login & Logout
* Account Verification
* Deposit Money
* Withdraw Money
* Transfer Money
* View Transaction History

### Admin Features

* Admin Login
* Account Approval System
* Admin Approval Management
* User Account Monitoring
* Transaction Monitoring

---

## Technologies Used

* PHP
* MySQL
* HTML
* CSS
* JavaScript
* XAMPP
* phpMyAdmin

---

## Project Structure

```text
Banking-System/
│
├── index.php                 # Home Page
├── login.php                 # User Login
├── signup.php                # User Registration
├── logout.php                # Logout Functionality
│
├── student.php               # User Account Information
├── user.php                  # User Dashboard
│
├── deposite.php              # Deposit Money Module
├── withdraw.php              # Withdraw Money Module
├── transfer.php              # Fund Transfer Module
├── userTransaction.php       # User Transactions
├── showTransaction.php       # Transaction History Display
│
├── admin.php                 # Admin Dashboard
├── adminManagement.php       # Admin Management
├── approveAdmin.php          # Admin Approval Process
├── accountApproval.php       # Account Approval
├── accountVerify.php         # Account Verification
├── approve.php               # Approval Handler
│
├── connect.php               # Database Connection
├── database.php              # Database Configuration
│
├── header.php                # Common Header
├── adminHeader.php           # Admin Header
├── footer.php                # Common Footer
```

---

## Database

The project uses MySQL to manage:

* User Information
* Account Details
* Transaction Records
* Account Approval Status

### Main Tables

* student //user
* usertransaction

---

## Installation

### Prerequisites

* XAMPP
* PHP
* MySQL
* Web Browser

### Setup Steps

1. Clone the repository:

```bash
git clone https://github.com/khushiSingh75/banking-system-php.git
```

2. Move the project folder into:

```text
xampp/htdocs/
```

3. Start Apache and MySQL from XAMPP.

4. Create a database in phpMyAdmin.

5. Import the provided SQL file.

6. Configure database credentials inside:

```text
connect.php
```

7. Open in browser:

```text
http://localhost/banking-system-php/
```

---


## Current Status

The project is fully functional in a local XAMPP environment.

A live deployment is currently unavailable. Users can run the application locally by following the installation instructions above.

---

## Learning Outcomes

This project demonstrates:

* PHP & MySQL Integration
* CRUD Operations
* Session Management
* Authentication & Authorization
* Database Design
* Banking Transaction Logic
* Admin/User Role Management

## Author
**Khushi Singh**

This project is developed for educational and academic purposes.
