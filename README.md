![NOVALINK Billing System](bg.png)

# 📡 NOVALINK Billing System

A web-based billing and subscriber management system for Internet Service Providers, built for **Nova Link Digital Systems Corp.** (Passi City, Iloilo).

It handles subscriber records, monthly billing generation, payment collection, official receipts/invoices, and reporting — with role-based access for Admin, Accounting, and Cashier staff.

---

## ✨ Features

- **Subscriber Management** — add, edit, and track customers by Area/Municipality and Barangay/Street
- **Automated Monthly Billing** — generates bills with balance carryover and advance-payment credit handling
- **Service Fee & Materials Charges** — record ad-hoc charges (e.g. password change, materials used) that automatically roll into the subscriber's *next* bill and clear once paid
- **Payments & Receipts** — record payments, print Official Receipts, Invoices, and Billing Statements
- **Bulk Printing** — print billing statements and installation forms in batch, filterable by Area and Barangay/Street
- **Reports** — monthly sales, unpaid accounts, last payment, and disconnection reports
- **Role-Based Access** — Admin, Accounting, and Cashier roles with different permissions
- **Installation Records** — printable installation forms and wiring sketches with material lists

## 🛠️ Tech Stack

| Component | Technology |
|---|---|
| Backend | PHP 7.4+ |
| Database | MySQL 5.7+ / MariaDB |
| Frontend | HTML5, CSS3, vanilla JavaScript |
| Server | Apache (XAMPP recommended for local development) |
| Character Set | UTF-8 MB4 |

## 📁 Project Structure

```
billing_system/
├── ajax/                   # AJAX endpoints (search, dependent dropdowns, etc.)
├── css/, js/, images/      # Static assets
├── includes/               # Shared header/sidebar/footer partials
├── config.php              # Database connection & app settings
├── database.sql            # Full schema + sample data
├── login.php / index.php   # Auth & dashboard
├── customers.php / customer_ledger.php   # Subscriber management
├── billings.php / payments.php           # Billing generation & payment collection
├── print_billing_statement.php           # Printable billing statement
├── print_invoice.php / print_receipt.php # Printable invoice / OR
├── print_installation.php / print_sketch.php  # Installation forms
├── manage_areas.php / manage_barangays.php    # Area & Barangay/Street management
├── manage_packages.php     # Internet packages/pricing
├── reports.php + *_report.php            # Reporting modules
├── users.php / settings.php              # User accounts & system settings
└── SYSTEM_DOCUMENTATION.md, System Guide.md, UserGuide.txt  # Extended docs
```

## 🚀 Getting Started

1. **Install a local server stack** such as [XAMPP](https://www.apachefriends.org/) (Apache + MySQL + PHP 7.4+).
2. **Copy this folder** into your server's web root (e.g. `htdocs/billing_system`).
3. **Create the database** by importing `database.sql` via phpMyAdmin or the MySQL CLI:
   ```
   mysql -u root -p < database.sql
   ```
   This creates the `ar_novalink_billing` database, all tables, and sample data.
4. **Check `config.php`** matches your MySQL credentials:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'ar_novalink_billing');
   ```
5. **Visit** `http://localhost/billing_system/login.php` and log in.

### Default Login Credentials

| Username | Password | Role |
|---|---|---|
| `admin` | `admin123` | Administrator |
| `accounting` | `password123` | Accounting |
| `cashier` | `password123` | Cashier |

> ⚠️ Change these credentials before deploying to a real/production environment.

## 📚 Documentation

- **`SYSTEM_DOCUMENTATION.md`** — full module-by-module reference, database overview, and workflow diagrams
- **`System Guide.md`** — condensed operational guide
- **`UserGuide.txt`** — plain-text quick reference for end users

## 🗄️ Database Notes

If you're upgrading an existing database instead of importing `database.sql` fresh, check the bottom of `database.sql` for **UPGRADE BLOCK** comments — these contain the incremental `CREATE TABLE` / `ALTER TABLE` statements needed to add newer features (Barangay/Street filtering, Service Fee & Materials charges) without losing existing data.

---

*NOVA LINK DIGITAL SYSTEMS CORP. — F. Palmares Street, Passi City, Iloilo*
