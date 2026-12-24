# AKAL CAMPUS CONNECT – University Department & Club Management Portal
### Akal University, Talwandi Sabo, Bathinda, Punjab, India

---

## 1. Quick Access URLs & Demo Accounts

### Live Portal Links
- **Home Page (Target Folder):** [http://localhost/akal-campus-connect/](http://localhost/akal-campus-connect/)
- **Home Page (Workspace Folder):** [http://localhost/aublog/](http://localhost/aublog/)
- **One-Click Installer (Target):** [http://localhost/akal-campus-connect/install.php](http://localhost/akal-campus-connect/install.php)
- **One-Click Installer (Workspace):** [http://localhost/aublog/install.php](http://localhost/aublog/install.php)
- **Sign In Screen:** [http://localhost/akal-campus-connect/login.php](http://localhost/akal-campus-connect/login.php)

### Demo Login Credentials

| Role | Institutional Email | Password | Access Scope |
| :--- | :--- | :--- | :--- |
| **Administrator** | `admin@akal.test` | `Admin@123` | Complete University Control (Departments, Clubs, Approvals, Rankings, Reports) |
| **Club President** | `president@akal.test` | `President@123` | CodeAkal Tech Club (Members, Events, Reports, Meetings, Gallery) |
| **Student** | `student@akal.test` | `Student@123` | CSE Senior Student (Club Member, Registered Events, Certificates) |

*(Alternative demo logins: `admin@akal.edu.in` / `admin123`, `president.tech@akal.edu.in` / `president123`, `gurpreet.singh@akal.edu.in` / `student123`)*

---

## 2. Root Cause Analysis & Automated Resolution

### What Caused the Error in Your Screenshot?
The error:
```
SQLSTATE[HY000] [2002] No connection could be made because the target machine actively refused it
```
occurred due to three factors on your local machine:
1. **Zombie Background Process (`PID 340`):** An older `mysqld.exe` process from a previous session had hung and remained in Windows memory. It kept an exclusive lock on `C:\xampp\mysql\data\ibdata1`, causing MariaDB to fail with `The innodb_system data file 'ibdata1' must be writable`.
2. **File Permissions (ACL):** The MySQL data folder `C:\xampp\mysql\data` lacked full access permissions for the standard user context.
3. **Port Mismatch:** Your XAMPP MySQL configuration (`my.ini`) was set to listen on **Port 3307**, while default PHP scripts attempted to connect on port 3306.

### How It Was Automatically Fixed:
1. **Terminated Zombie Process:** Killed the hung process `PID 340`, immediately releasing the lock on `ibdata1`.
2. **Repaired Folder Permissions:** Applied full control permissions across `C:\xampp\mysql\data`.
3. **Dual-Port Auto-Detection in PHP:** Updated `config/config.php` and `config/db.php` to automatically detect and try port `3307` and port `3306` gracefully.
4. **Started MySQL Service:** Launched MySQL standalone background daemon listening on port `3307`.
5. **Seeded Both Databases:** Initialized all 19 tables in both `akal_campus` and `akal_campus_connect`, with verified `.test` demo accounts.

---

## 3. Technology Stack

- **Frontend:** HTML5, CSS3, JavaScript (ES6+), Bootstrap 5.3
- **Icons:** Font Awesome 6.5.2
- **Data Visualizations:** Chart.js 4.4.3
- **Typography:** Plus Jakarta Sans & Playfair Display (Google Fonts)
- **Backend:** Core PHP (Structured, Procedural + PDO Prepared Statements)
- **Database:** MySQL / MariaDB (Relational schema with foreign keys and cascade rules)
- **Server Environment:** Apache / XAMPP on Windows

---

## 4. XAMPP Startup & Maintenance Guide

### How to Start Apache & MySQL in XAMPP
1. Open **XAMPP Control Panel** (`C:\xampp\xampp-control.exe`).
2. Click **Start** next to **Apache**.
3. Click **Start** next to **MySQL**.
4. Open [http://localhost/akal-campus-connect/](http://localhost/akal-campus-connect/) in your browser.

### Troubleshooting: If MySQL Fails to Start in XAMPP in the Future

#### 1. Port 3306 / 3307 Conflict
If another program (such as native MySQL Server or Docker) is using port 3306:
1. In XAMPP Control Panel, click **Config** next to MySQL > choose `my.ini`.
2. Change `port=3306` to `port=3307` under both `[client]` and `[mysqld]`.
3. Save `my.ini` and click **Start** in XAMPP.
4. Our `config/db.php` automatically connects to whichever port is active!

#### 2. Corrupted MySQL Data (Table Recovery)
If MySQL crashes due to unexpected Windows shutdown:
1. Open `C:\xampp\mysql\`.
2. Rename `data` to `data_corrupted`.
3. Make a copy of `C:\xampp\mysql\backup` and rename it to `data`.
4. Copy your database folders (`akal_campus`, `akal_campus_connect`) from `data_corrupted` into the new `data` folder (do NOT copy `ibdata1` or `aria*` files).
5. Start MySQL in XAMPP.
6. Open `http://localhost/akal-campus-connect/install.php` to verify and seed.
