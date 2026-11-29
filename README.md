# 📚 LMS — Modern Library Management System

> An intuitive, transactional library operations system featuring live analytics, automated inventory tracking, and full bilingual support (Khmer / English).

![PHP](https://img.shields.io/badge/Language-PHP_8.x-4F5D95?style=flat-square&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/Database-MySQL_InnoDB-00758F?style=flat-square&logo=mysql&logoColor=white)
![Chart.js](https://img.shields.io/badge/Analytics-Chart.js-FF6384?style=flat-square&logo=chartdotjs&logoColor=white)
![Theme](https://img.shields.io/badge/UI-Light_%2F_Dark_Mode-333333?style=flat-square)
![License](https://img.shields.io/badge/License-MIT-blue?style=flat-square)

---

### 🖥️ Dashboard Showcase

<p align="center">
  <img src="assets/lms.png" alt="LMS Dashboard Showcase" width="100%" style="border-radius: 10px; border: 1px solid #444; box-shadow: 0 8px 24px rgba(0,0,0,0.25);" />
</p>

---

## ⚡ System Highlights & Architecture

Unlike basic CRUD tools, **LMS** is built around an enterprise-grade **ACID Transaction Engine** (`begin_transaction`, `commit`, `rollback`) ensuring that book inventories and member borrowing ledgers stay strictly synchronized even during network interruptions.

```text
       [ Member Requests Book ]
                  │
                  ▼
   ┌──────────────────────────────┐
   │ Check Available Stock (> 0)? │
   └──────────────┬───────────────┘
          YES     │     NO ──► [ Request Denied ]
                  ▼
   ┌──────────────────────────────┐
   │   START MYSQL TRANSACTION    │
   ├──────────────────────────────┤
   │ 1. Record Borrow Ledger      │
   │ 2. Decrement Available Book  │
   │ 3. Commit / Rollback on Err  │
   └──────────────┬───────────────┘
                  ▼
       [ Transaction Verified ]
```

---

## 💎 Core Capabilities

### 1. 🔄 Transactional Borrow & Return Engine

- **Automatic Inventory Sync:** Real-time decrement of available stock upon borrowing; instantaneous restoration upon book return.
- **Overdue Tracking:** Automatic detection of overdue loans comparing `due_date < CURDATE()`.
- **Penalty-Free Returns:** One-click return processing logging explicit `return_date` timestamps.

### 2. 📊 Live Visual Intelligence (Dashboard)

- **Metric Cards:** Quick-glance counters for Total Books, Active Members, Currently Borrowed, and Overdue items.
- **Dynamic Analytics Bar Chart:** Integrated with **Chart.js** displaying comparative borrowing volume against return rates.

### 3. 🌐 Dual-Language Localization & Adaptive UI

- **Instant Language Toggle:** Seamless switching between **English (EN)** and **Khmer (KH)** using clean localization dictionaries (`lang/en.php` and `lang/kh.php`).
- **Persistent Theme Memory:** Native Light / Dark mode toggle with zero-flicker state persistence via `localStorage`.
- **Khmer Typography:** Dedicated web fonts (_Kantumruy Pro_) ensuring balanced legibility.

---

## 🛠️ Technology Specification

- **Backend Engine:** Native PHP (Procedural with MySQLi Prepared Statements)
- **Data Layer:** MySQL / MariaDB (InnoDB Engine for full Foreign Key & Transaction support)
- **Data Visualization:** Chart.js
- **Iconography & Styling:** Font Awesome 6, Custom Responsive Grid & CSS Variables

---

## 📂 Directory Layout

```text
lms/
├── assets/
│   ├── css/style.css             # Unified CSS variables & theme tokens
│   ├── js/                       # Theme controller & interactive scripts
│   └── lms.png           # Application preview
├── config/
│   └── db_connect.php            # MySQLi connection & utf8mb4 charset
├── core/
│   └── functions.php             # Translation helper `t()` & session bootstrapper
├── includes/
│   ├── header.php                # Responsive sidebar & language selector
│   └── footer.php                # Layout termination & script loader
├── lang/
│   ├── en.php                    # English dictionary
│   └── kh.php                    # Khmer dictionary
├── books.php                     # Book inventory & catalog management
├── members.php                   # Member registration & directory
├── borrows.php                   # Active borrowing ledger & issue portal
├── return_book.php               # ACID-compliant book return processor
├── index.php                     # Central analytics dashboard
├── lms_db.sql                    # Production-ready database seed
└── README.md                     # Documentation
```

---

## 🚀 Local Installation & Setup

1. **Deploy Repository:**

    ```bash
    git clone https://github.com/reabphirom002/lms-library-management.git lms
    ```

    _(Ensure it resides in your web server's root, e.g. `htdocs/ResearchProject/lms`)_

2. **Database Provisioning:**
    - Open **phpMyAdmin** (`http://localhost/phpmyadmin`).
    - Create database **`lms_db`** with collation **`utf8mb4_general_ci`**.
    - Import the **`lms_db.sql`** file provided in the repository root.

3. **Database Configuration:**
   Verify `config/db_connect.php`:

    ```php
    $servername = "localhost";
    $username   = "root";
    $password   = "";
    $dbname     = "lms_db";
    ```

4. **Launch Application:**
   Visit: `http://localhost/ResearchProject/lms/`

---

## 📜 License

Distributed under the **MIT License**.
