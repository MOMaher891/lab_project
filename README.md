# 🧪 Al-Rahman Clinical Laboratory Management System (LIMS)
### نظام إدارة المعامل الطبية المتكامل والتقارير المخبرية

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 12">
  <img src="https://img.shields.io/badge/Livewire-3.x-FB70A9?style=for-the-badge&logo=livewire&logoColor=white" alt="Livewire 3">
  <img src="https://img.shields.io/badge/TailwindCSS-3.x-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white" alt="Tailwind CSS">
  <img src="https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.2+">
  <img src="https://img.shields.io/badge/License-MIT-green?style=for-the-badge" alt="License">
</p>

---

## 📌 About the Project | نبذة عن النظام

**Al-Rahman Lab System** is a modern, full-featured Clinical Laboratory Information Management System (LIMS) built using **Laravel 12**, **Livewire 3**, and **Tailwind CSS**. It streamlines laboratory operations from patient intake, billing, test parameter configuration, sample processing, automated reference range evaluation, to high-resolution bilingual PDF report generation with Arabic text reshaping.

**نظام معمل الرحمن** هو نظام إلكتروني متكامل وشامل لإدارة المعامل الطبية والتحاليل الإكلينيكية، مبني بأحدث تقنيات الويب لتسهيل وتسريع دورة العمل المخبرية ابتداءً من استقبال المرضى وتسجيل الزيارات وإدارة العروض والفواتير، وحتى إدخال النتائج الطبية بدقة وطباعة التقارير المخبرية المعتمدة بتنسيق PDF عالي الجودة يدعم اللغة العربية بشكل مثالي.

---

## ✨ Key Features | المميزات الرئيسية

### 1. 🏥 Patient Management & Clinical Timeline (إدارة المرضى والسجل الطبي)
- **Patient Registration**: Easy intake with demographic details (Age, Gender, Phone, National ID/Passport).
- **Patient Timeline**: Complete chronological history of previous visits, previous test results, and trend tracking.
- **Medical Attachments**: Store prescriptions, external reports, and doctor notes directly on the patient profile.

### 2. 📋 Visit Reception & Financial Management (تسجيل الزيارات والفواتير)
- **Visit Creation**: Multi-test selection with dynamic real-time price calculation.
- **Packages & Offers**: Automatic discount computation for seasonal campaigns and bundled checkups.
- **Payment Tracking**: Record total cost, discounts, paid amount, and outstanding balances.

### 3. 🔬 Comprehensive Test Directory & Panel Engine (دليل التحاليل والقواميس الطبية)
- **Clinical Laboratory Dictionary**: Built-in reference dictionary (`ClinicalLaboratoryDictionary`) covering hundreds of clinical assays with standard SI/conventional units, normal reference ranges, and age/gender criteria.
- **Multi-Parameter Panels**: Support for simple assays and complex panels (e.g., CBC, Lipid Profile, Liver Function, Renal Function, Semen Analysis, Urine Routine).
- **Multiple Reporting Templates**:
  - **Standard Tabular Template**: Numerical and textual parameters with reference intervals and flags.
  - **Microbiology Template**: Organism identification, colony counts, and antibiotic sensitivity/resistance antibiograms (Sensitive, Intermediate, Resistant).
  - **Narrative / Descriptive Template**: Histopathology, Cytology, and formatted clinical text reports.

### 4. ⚡ Interactive Results Entry & Auto-Flagging (إدخال النتائج والتقييم التلقائي)
- **Livewire Real-time Entry**: Fast, keyboard-friendly result entry interface with zero full-page reloads.
- **Automated Flagging**: Instant visual detection and badges for abnormal results (`High`, `Low`, `Normal`, `Abnormal`).
- **Historical Comparison**: Side-by-side view of a patient's previous historical results for the same test parameters.

### 5. 📄 Certified Bilingual PDF Medical Reports (تقارير مخبرية معتمدة PDF)
- **High-Quality PDF Generation**: Powered by `barryvdh/laravel-dompdf` with complete Arabic text reshaping and bi-directional support via `khaled.alshamaa/ar-php`.
- **Customizable Report Layout**: Dynamic header, laboratory logo, director information, digital signature, watermark, and custom medical disclaimers.

### 6. 🌐 Public Client Landing Page (الموقع التعريفي العام)
- Modern, responsive landing page featuring laboratory services, active offers/packages, home visit request info, and contact details.

### 7. 🔐 Role-Based Access Control (RBAC) (الأدوار والصلاحيات)
- Role and permission management via `spatie/laravel-permission` (Admin, Receptionist, Lab Technician/Doctor).

---

## 🛠️ Technology Stack | التقنيات المستخدمة

- **Framework**: [Laravel 12](https://laravel.com)
- **Frontend / Reactivity**: [Livewire 3](https://livewire.laravel.com) & [Volt](https://livewire.laravel.com/docs/volt)
- **Styling**: [Tailwind CSS 3](https://tailwindcss.com) + Alpine.js
- **Typography**: Google Fonts (*Cairo* for Arabic, *Outfit* / *Inter* for Latin)
- **PDF Generation**: [dompdf](https://github.com/barryvdh/laravel-dompdf) + [Ar-PHP](https://github.com/khaled-alshamaa/ar-php)
- **Excel & Sheets**: [Maatwebsite Excel](https://laravel-excel.com/)
- **Permissions**: [Spatie Laravel Permission](https://spatie.be/docs/laravel-permission)
- **Database**: MySQL / SQLite

---

## 📁 Directory Structure Overview | هيكل المشروع

```
lab-project/
├── app/
│   ├── Http/Controllers/        # HTTP & PDF Report Controllers
│   ├── Livewire/                # Livewire Components
│   │   ├── Offers/              # Promotional Offers Management
│   │   ├── Patients/            # Patient Directory & Medical Timelines
│   │   ├── Results/             # Real-time Medical Results Entry
│   │   ├── Settings/            # Lab System & Report Configurations
│   │   ├── Tests/               # Test Catalog & Parameters Setup
│   │   └── Visits/              # Visit Intake & Invoicing
│   ├── Models/                  # Eloquent Models (Patient, Visit, Test, etc.)
│   └── Services/                # Clinical Laboratory Dictionary & Helpers
├── database/
│   ├── migrations/              # Database Schema Migrations
│   └── seeders/                 # Default Users, Roles, Tests & Parameters
├── resources/
│   ├── views/
│   │   ├── livewire/            # Blade Templates for Livewire Components
│   │   ├── pdf/                 # Medical Report PDF Templates
│   │   │   └── templates/       # Standard, Microbiology, Narrative
│   │   └── welcome.blade.php    # Public-facing Landing Page
│   └── css/app.css              # Custom Tailwind Styles & Arabic Typography
└── routes/
    ├── web.php                  # Web Application Routes
    └── auth.php                 # Authentication Routes
```

---

## 🚀 Getting Started & Installation | دليل التثبيت والتشغيل

### Prerequisites
- **PHP**: `^8.2` or higher
- **Composer**: `^2.x`
- **Node.js**: `^18.x` or `^20.x` & **npm**
- **MySQL / MariaDB** (or SQLite)

### 1. Clone the Repository
```bash
git clone https://github.com/your-username/lab-project.git
cd lab-project
```

### 2. Install Dependencies
```bash
# Install PHP dependencies
composer install

# Install Node dependencies
npm install
```

### 3. Environment Configuration
Copy `.env.example` to `.env` and configure your database settings:
```bash
cp .env.example .env
```

Generate the application encryption key:
```bash
php artisan key:generate
```

### 4. Database Setup & Seeding
Run the database migrations and seed default roles, users, and clinical test dictionaries:
```bash
php artisan migrate --seed
```

### 5. Compile Assets
```bash
npm run build
# OR for local development with hot reload:
npm run dev
```

### 6. Run the Application
```bash
php artisan serve
```

Visit the application at: **[http://https://lab.scigatemsa.com:8000](http://https://lab.scigatemsa.com:8000)**

---

## 🔑 Default Credentials | بيانات الدخول الافتراضية

After running `php artisan db:seed`, the following default user accounts will be ready:

| Role (الدور) | Email (البريد الإلكتروني) | Password (كلمة المرور) |
| :--- | :--- | :--- |
| **Admin Doctor** (مدير المعمل) | `admin@alrahman.com` | `password` |
| **Front Desk** (موظف الاستقبال) | `reception@alrahman.com` | `password` |

---

## 🧪 Running Tests | تشغيل الاختبارات

Run the automated test suite using PHPUnit:
```bash
php artisan test
```

---

## ⚙️ Configuration & Customization | الإعدادات والتخصيص

From the **Settings (`/settings`)** panel in the staff dashboard, administrators can customize:
- Laboratory Name in Arabic and English (`معمل الرحمن` / `Al-Rahman Lab`).
- Director and Clinical Pathologist information.
- Inquiry and Home Visit telephone numbers.
- High-resolution Laboratory Logo and Digital Stamp/Signature for medical reports.
- Report footer disclaimers and quality accreditation notes.

---

## 📄 License

This project is licensed under the [MIT License](LICENSE).
