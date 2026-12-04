# PLMun RoomSync
**Web-Based Campus Directory, Real-Time Room Status, and Online Reservation System**  
*Web Technologies 2 (WEBTEC2) Final Project — Group 1 (ACT 2A, CITCS — Pamantasan ng Lungsod ng Muntinlupa)*

---

## Overview
**PLMun RoomSync** eliminates uncertainty around classroom and computer laboratory availability on campus. It provides students, faculty, and campus staff with a real-time room directory, an automated schedule-release clock engine, PIN-verified room reservations for authorized professors and section officers, check-in/early time-out attendance tracking, and an auditable administrative dashboard.

## Core Features
- **Public Live Campus Board (`/`):** Real-time status cards (`Available`, `Occupied`, `Maintenance`), room capacity, PC counts, projector indicators, active class/faculty details, and live `Asia/Manila` clock auto-sync.
- **Real-Time Schedule Engine:** Automatically transitions occupied rooms back to `Available` the moment their scheduled `end_time` passes and logs every transition in the audit trail.
- **Authorized PIN-Based Room Reservations:** Restricts room booking to registered Professors, Class Representatives, and Assistant Class Reps using 4-digit Verification PINs, complete with time-conflict detection.
- **Room Check-In & Early Time-Out:** Allows authorized reservers to confirm arrival on-site (`Occupied`) or release a room early (`Available`) if a session finishes ahead of schedule.
- **Role-Based Access Control (Admin vs. Custodian):**
  - **Admin:** Full system control including room/building CRUD, Soft-Delete Retrieve Bins, End-of-Day Campus Reset, and authorized reserver management.
  - **Custodian:** Room status/schedule updates, reservation approval/decline workflow, and utilization reporting.
- **Audit Trail & Printable Utilization Reports:** Complete history of status updates and a printable campus inventory summary.

---

## Tech Stack
- **Backend:** Laravel 12 (PHP 8.2+)
- **Frontend:** Blade Templates, Tailwind CSS, Vite
- **Authentication:** Laravel Breeze (Unified Dark Mode UI)
- **Database:** SQLite

---

## Local Setup Instructions
```bash
git clone <your-github-repo-url>
cd plmun-roomsync
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm run build
php artisan serve