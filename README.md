# MedPulse — Clinic Appointment, EMR & Billing Portal

**MedPulse** is a web-based Clinic Management System built with **Laravel 10**, **MySQL**, and **Bootstrap 5**. It streamlines patient appointment booking, electronic medical records (EMR) documentation, and consultation billing between patients and clinic administrators/doctors.

---

## Core Features
- **Role-Based Access Control (RBAC):** Separate dashboards and permissions for **Admin/Doctor** (`admin`) and **Patient** (`patient`) roles.
- **Appointment Booking & Scheduling:** Patients can request appointments with preferred doctors, dates, times, and consultation reasons.
- **Electronic Medical Records (EMR):** Doctors/Admins can record clinical findings (**Diagnosis / Dx**) and prescribed medications (**Prescription / Rx**) directly on each appointment.
- **Billing & Payment Tracking:** Consultation fee recording with real-time **Paid / Unpaid** payment status badges.

---

## Tech Stack
- **Backend:** PHP 8.x, Laravel 10
- **Frontend:** Blade Templates, Bootstrap 5, Vite
- **Database:** MySQL (XAMPP)

---

## Installation & Local Setup

1. **Clone the repository**
   `git clone [https://github.com/geneblazobryxbobact-lab/medpulse-clinic-portal.git](https://github.com/geneblazobryxbobact-lab/medpulse-clinic-portal.git)`
   `cd medpulse-clinic-portal`

2. **Install PHP & Frontend dependencies**
   `composer install`
   `npm install && npm run build`

3. **Configure environment variables**
   `cp .env.example .env`
   `php artisan key:generate`
   Update the database settings in `.env`: `DB_DATABASE=medpulse`, `DB_USERNAME=root`, `DB_PASSWORD=`

4. **Run database migrations and seeders**
   `php artisan migrate --seed`

5. **Start the local development server**
   `php artisan serve`
   Open `[http://127.0.0.1:8000](http://127.0.0.1:8000)` in your browser.

---

## Default Test Accounts (via Seeder)
| Role | Email | Password |
| :--- | :--- | :--- |
| **Admin / Doctor** | `admin@medpulse.com` | `password123` |
| **Patient** | `patient@medpulse.com` | `password123` |

---

## Group Members & Contributions
- **Bryxbob Geneblazo** — Lead Developer: System Architecture, Database Migrations/Seeders, RBAC, EMR & Billing Module
- **Gian Carlos Galiza** — Backend Logic: Appointment Controller, Request Validation & Route Protection
- **Juan Miguel Laxamana** — Frontend UI/UX: Bootstrap 5 Dashboard Layout, Modals & Custom Styling
- **Kurt Ashley Adam** — Database & QA: Schema Testing, Seeder Verification, Functional QA & End-to-End Bug Testing
- **Jherhickson David** — Documentation & Presentation: System Documentation PDF, User Guide, Presentation Slides & Demo Coordination
**subject:** Web Technologies 2 | Pamantasan ng Lungsod ng Muntinlupa (CITCS)
