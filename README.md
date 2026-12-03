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
   ```bash
  git clone https://github.com/geneblazobryxbobact-lab/medpulse-clinic-portal.git
   cd medpulse-clinic-portal