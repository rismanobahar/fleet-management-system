# 🏭 Fleet Management System (Employee Service Vehicle Request System)

3[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](YOUR_LICENSE_URL_HERE)
[![Build Status](https://img.shields.io/badge/Status-Active-brightgreen)](YOUR_CI_STATUS_URL_HERE)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](https://github.com/nvtid-org/fleet-management-system/blob/main/LICENSE)
[![Build Status](https://img.shields.io/badge/Status-Active-brightgreen)](https://github.com/nvtid-org/fleet-management-system/actions)

## 💡 What It Does (The Elevator Pitch)

This system streamlines the company vehicle rental process for employees and management. It provides a centralized platform where employees can easily request vehicles for business use, while allowing stakeholders to efficiently review, approve, or reject requests. This digitizes the entire booking workflow, ensuring transparent fleet allocation and accurate usage tracking without manual paperwork.

---

## 🚀 Quick Start (Installation Steps)

Follow these steps to get the project running locally for development:

1. **Clone the Repository**
```bash
git clone https://github.com/nvtid-org/fleet-management-system.git
cd FLEET-MANAGEMENT-SYSTEM
cd fleet-management-system
```

2. **Install Dependencies:**
```bash
#  Install PHP Dependencies
composer install
```

3. **Setup Environment & Database:**
```bash
# Create the environment file
cp .env.example .env

# Generate Application Key
php artisan key:generate

# IMPORTANT: Update .env with your MS SQL Server details.
```

4. **Run Development Server:**
```bash
# Run the Laravel backend server
php artisan serve
```

---

## ⚙️ Tech Stack

This project uses the following technology stack:

* **Backend Framework:** Laravel (v12.26.4)
* **Language:** PHP (v8.3.9)
* **Database:** Microsoft SQL Server
* **Frontend:** React (via Inertia.js)
* **Package Manager:** Composer (v2.8.3)

---

## 🧑‍💻 Essential Commands

These are the primary commands for development and maintenance:

* **Run Migrations:**
    ```bash
    php artisan migrate
    ```
* **Clear Cache/Views:**
    ```bash
    php artisan optimize:clear
    ```
* **Run Tests:**
    ```bash
    # Example: If you have tests set up
    php artisan test
    ```

---

## 📚 Detailed Documentation & Resources

For detailed information, code structure, and development guidelines, please refer to the documentation in the **[/docs](docs)**:

* **[Full User Guide](docs/tutorials/user_guide.md):** Detailed instructions on how to use the daily check features.
* **[API & CLI Reference](docs/reference/cli.md):** A complete list of all commands, controllers, and endpoints.
* **[Architecture & Code Structure](docs/concepts/architecture_overview.md):** Details on the `app/Http/Controllers` structure and file logic.
* **[Project Management & Log (Notion)](https://www.notion.so/FAI-Management-System-2a86b4a32fc980a3bfcee5aee1af7f21?source=copy_link)**