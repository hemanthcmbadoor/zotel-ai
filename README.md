
# Zotel Stay - Hotel Booking Engine Search MVP

A high-performance Laravel-based search engine for hotel room availability and dynamic pricing, developed as a technical assessment for Zotel.

## 🚀 Quick Start

### Prerequisites
* PHP 8.3+
* Composer
* MySQL 8.0+

### Installation

1. **Clone and Install:**
   ```bash
   git clone https://github.com/hemanthcmbadoor/zotel-ai.git
   cd zotel-ai
   composer install
   npm install && npm run build
   ```

2. **Environment Setup:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   *Note: Ensure you update `.env` with your local database credentials.*

3. **Database & Seeding:**
   This command creates the schema and populates 30 days of inventory for Standard and Deluxe rooms to make the search functional immediately.
   ```bash
   php artisan migrate:fresh --seed
   ```

4. **Run Server:**
   ```bash
   php artisan serve
   ```
   Visit: `http://localhost:8000` or `http://127.0.0.1:8000`

---

## 🛠 Architectural Decisions

### 1. Daily Inventory & Rates Pattern
Instead of a static "total rooms" column, I implemented a **Daily Inventory** schema.
* **Why?** This is the industry standard for hospitality. It allows the system to handle "Sold Out" states for specific dates within a range (e.g., booked out on Friday, available on Saturday) and supports future features like seasonal price surging or event-based rates.

### 2. Service-Oriented Architecture (API-Ready)
All core search and pricing logic is encapsulated in `App\Services\BookingSearchService`.
* **Design Choice:** By decoupling logic from the Controller, the application is inherently **API-Ready**. While this MVP uses a Web route returning a Blade view, the Service returns a structured array that can be exposed as a JSON API endpoint in minutes, ensuring zero code duplication.

### 3. Dynamic Pricing Engine
The system automatically calculates the total stay price based on:
* **Base Nightly Rates:** Set per room type.
* **Long Stay Discount:** 15% reduction applied automatically for stays of 5 nights or more.
* **Last Minute Discount:** 10% reduction for bookings made within 2 days of arrival.

### 4. Defensive Programming & Validation
* **FormRequests:** Implemented `SearchRequest` to handle strict date validation (e.g., ensuring check-out is after check-in and dates are not in the past).
* **Eloquent Scopes:** Used for clean, readable inventory queries.
* **Accessors:** Used Model Accessors to handle UI concerns like randomized room images and availability status logic.

---

## 📁 Technical Stack
* **Backend:** Laravel 13.x
* **Frontend:** Blade Templates + Tailwind CSS
* **Database:** MySQL
* **Tools:** Eloquent ORM, Carbon (Date API).

---

## 📝 Implementation Notes
* **Scalability:** The `room_inventories` table uses a composite unique index on `[room_type_id, date]` to ensure lookup speeds.
* **UX/UI:** The interface provides clear feedback on why a price was reduced (displaying specific discounts) and uses visual desaturation for "Sold Out" rooms.
* **Asset Management:** Room images are served via a Model Accessor from the `public/images/rooms` directory to simulate a dynamic content environment.

---
