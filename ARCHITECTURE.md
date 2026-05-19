# PROJECT ARCHITECTURE
# POS & QR ORDER SYSTEM
# WARMINDO BANG GAGA

---

# 1. PROJECT OVERVIEW

## Nama Project
Warmindo Bang Gaga POS & QR Order System

## Deskripsi Project

Project ini merupakan sistem digitalisasi operasional Warmindo Bang Gaga yang mencakup:

- POS Kasir
- QR Order Pelanggan
- Kitchen Display System
- Dashboard Admin
- Reporting
- Thermal Printing Bluetooth
- Flutter Android WebView Wrapper

Sistem dibangun menggunakan:

- Laravel sebagai backend utama
- TailAdmin sebagai dashboard UI
- Flutter sebagai Android WebView Wrapper
- Bluetooth Thermal Printer menggunakan native bridge Flutter

Semua sistem menggunakan 1 backend Laravel untuk mempermudah maintenance dan pengembangan jangka panjang.

---

# 2. PROJECT GOALS

## Goal Utama

Membangun sistem operasional warmindo yang:

- cepat
- modern
- mudah digunakan
- scalable
- mobile friendly
- hemat biaya development

---

## Goal Bisnis

### 1. Mempercepat Pelayanan
Customer dapat order langsung dari meja menggunakan QR.

### 2. Mengurangi Human Error
Order langsung masuk ke sistem kitchen dan kasir.

### 3. Meningkatkan Efisiensi Kasir
Kasir lebih fokus pembayaran dan monitoring transaksi.

### 4. Digitalisasi Operasional
Seluruh transaksi tercatat otomatis.

### 5. Siap Scale Up
Sistem dapat dikembangkan untuk:
- multi outlet
- loyalty
- inventory
- mobile apps
- online ordering

---

# 3. TECH STACK

## Backend

- Laravel 12
- PHP 8.3+
- MySQL / MariaDB
- Laravel Sanctum
- Laravel Queue

---

## Frontend

- TailAdmin
- Blade Template
- AlpineJS
- AJAX

---

## Mobile App

- Flutter
- WebView Flutter
- Javascript Bridge

---

## Thermal Printing

- ESC/POS
- Bluetooth Thermal Printer

---

## Hosting

- VPS Ubuntu
- Nginx
- Supervisor
- Redis (optional)

---

# 4. SYSTEM ARCHITECTURE

```text
                    ┌────────────────────┐
                    │   CUSTOMER PHONE   │
                    │  QR ORDER SYSTEM   │
                    └─────────┬──────────┘
                              │
                              ▼
                     Laravel QR Ordering
                              │
                              ▼
┌─────────────────────────────────────────────────────┐
│                    LARAVEL CORE                    │
│                                                     │
│ Dashboard │ POS │ Kitchen │ Report │ API │ Admin   │
└───────────────┬────────────────────────────────────┘
                │
                ▼
      Flutter Android WebView App
                │
                ▼
       Javascript Bridge Channel
                │
                ▼
      Native Flutter Bluetooth Layer
                │
                ▼
      Bluetooth Thermal Printer
```

---

# 5. SYSTEM MODULES

# MODULE 1 — AUTHENTICATION

## Features

- Login
- Logout
- Role Management
- Permission Access
- Session Management

## Roles

- Super Admin
- Kasir
- Kitchen
- Owner

---

# MODULE 2 — DASHBOARD ADMIN

## Features

- Statistik penjualan
- Grafik omzet
- Monitoring transaksi
- Monitoring meja
- Monitoring order realtime

---

# MODULE 3 — MASTER MENU

## Features

- CRUD menu
- Kategori menu
- Upload gambar
- Harga menu
- Status stok
- Menu tersedia/habis

---

# MODULE 4 — TABLE MANAGEMENT

## Features

- CRUD meja
- Generate QR meja
- Status meja
- Kapasitas meja

## QR Pattern

```text
/pos?table_id=1
```

---

# MODULE 5 — QR ORDER CUSTOMER

## Features

- Scan QR meja
- List menu
- Search menu
- Cart
- Checkout
- Notes order
- Mobile responsive

---

# MODULE 6 — POS KASIR

## Features

- Input order manual
- Merge QR order
- Payment cash/qris
- Split bill
- Print receipt
- Hold order
- Re-open order

---

# MODULE 7 — KITCHEN DISPLAY SYSTEM

## Features

- Realtime incoming order
- Status order:
  - Pending
  - Cooking
  - Ready
  - Served

- Audio notification
- Large card display

---

# MODULE 8 — REPORTING

## Features

### Sales Report
- Daily
- Weekly
- Monthly

### Product Report
- Best seller
- Revenue per menu

### Cashier Report
- Shift
- Transaction log

---

# MODULE 9 — SETTINGS

## Features

- Restaurant profile
- Tax
- Service fee
- Logo
- Printer settings

---

# MODULE 10 — FLUTTER WEBVIEW APP

## Purpose

Membuat pengalaman POS seperti aplikasi native Android tanpa harus membuat full mobile app.

---

## Features

- Android WebView
- Fullscreen mode
- Auto login session
- Javascript Bridge
- Bluetooth printer access

---

# MODULE 11 — BLUETOOTH PRINT BRIDGE

## Objective

Menghubungkan Laravel Web POS dengan native Bluetooth printer menggunakan Flutter bridge.

---

## Architecture

```text
Laravel POS
↓
Javascript postMessage()
↓
Flutter WebView Listener
↓
Flutter Bluetooth Printer
↓
Thermal Print
```

---

## Communication Method

### Laravel → Flutter

Menggunakan:
```javascript
PrintChannel.postMessage()
```

---

## Flutter Listener

Menggunakan:
```dart
JavascriptChannel
```

---

## Data Format

Menggunakan JSON.

### Example

```json
{
  "invoice": "INV-001",
  "table": "A1",
  "items": [
    {
      "name": "Indomie Goreng",
      "qty": 2,
      "price": 12000
    }
  ],
  "total": 24000
}
```

---

# 6. DATABASE DESIGN

# TABLE: users

```php
id
name
email
password
role_id
created_at
updated_at
```

---

# TABLE: roles

```php
id
name
```

---

# TABLE: categories

```php
id
name
slug
icon
```

---

# TABLE: products

```php
id
category_id
name
slug
description
price
image
stock
is_available
```

---

# TABLE: tables

```php
id
name
qr_code
capacity
status
```

---

# TABLE: orders

```php
id
invoice_number
table_id
customer_name
subtotal
tax
discount
grand_total
payment_method
payment_status
order_status
created_by
```

---

# TABLE: order_items

```php
id
order_id
product_id
qty
price
notes
subtotal
```

---

# TABLE: payments

```php
id
order_id
method
amount
reference_number
paid_at
```

---

# TABLE: settings

```php
id
key
value
```

---

# TABLE: activity_logs

```php
id
user_id
action
description
ip_address
created_at
```

---

# 7. FLUTTER BRIDGE FLOW

# PRINT RECEIPT FLOW

```text
Kasir klik tombol print
↓
Laravel generate receipt JSON
↓
Javascript postMessage()
↓
Flutter menerima event
↓
Flutter connect Bluetooth printer
↓
Flutter generate ESC/POS
↓
Printer thermal mencetak struk
```

---

# WHY JSON INSTEAD HTML?

## Advantages

- lebih cepat
- lebih stabil
- universal printer
- layout konsisten
- tidak tergantung browser print

---

# 8. FOLDER STRUCTURE

# Laravel

```text
app/
├── Http/
├── Models/
├── Services/
├── Repositories/
├── Helpers/

resources/
├── views/
│   ├── admin/
│   ├── pos/
│   ├── kitchen/
│   └── customer/
```

---

# Flutter

```text
lib/
├── main.dart
├── screens/
├── services/
├── bridge/
├── printer/
├── models/
```

---

# 9. DEVELOPMENT RULES

# Backend Rules

- gunakan service layer
- gunakan repository pattern
- validation di FormRequest
- gunakan API Resource
- gunakan clean architecture

---

# Frontend Rules

- mobile first
- reusable component
- responsive UI
- clean Tailwind structure

---

# Flutter Rules

- flutter hanya sebagai wrapper
- business logic tetap di Laravel
- gunakan bridge JSON
- hindari duplicate logic

---

# Printing Rules

- jangan print HTML
- gunakan ESC/POS
- gunakan JSON payload

---

# 10. DEVELOPMENT PHASES

# PHASE 1 — PROJECT SETUP [DONE]

## Duration
2–3 Hari

## Scope

- [x] Setup Laravel
- [x] Setup TailAdmin
- [x] Setup authentication
- [x] Setup role permission
- [x] Setup database

---

# PHASE 2 — MASTER DATA [DONE]

## Duration
3–4 Hari

## Scope

- [x] Menu
- [x] Kategori
- [x] Table management
- [x] QR generator

---

# PHASE 3 — QR ORDER CUSTOMER [DONE]

## Duration
5–7 Hari

## Scope

- [x] Customer ordering
- [x] Cart
- [x] Checkout
- [x] Session meja
- [x] Mobile responsive

---

# PHASE 4 — POS SYSTEM [DONE]

## Duration
7–10 Hari

## Scope

- [x] POS UI
- [x] Transaction
- [x] Payment
- [x] Receipt
- [x] Invoice

---

# PHASE 5 — KITCHEN DISPLAY [DONE]

## Duration
3–5 Hari

## Scope

- [x] Realtime order
- [x] Kitchen status
- [x] Order management

---

# PHASE 6 — FLUTTER WEBVIEW APP

## Duration
3–5 Hari

## Scope

- Flutter WebView
- Android wrapper
- Session handling
- Fullscreen POS mode

---

# PHASE 7 — BLUETOOTH BRIDGE

## Duration
3–5 Hari

## Scope

- Javascript bridge
- Bluetooth thermal print
- ESC/POS integration
- Printer management

---

# PHASE 8 — REPORTING [DONE]

## Duration
3–4 Hari

## Scope

- [x] Sales report
- [x] Dashboard analytics
- [x] Export Excel/PDF

---

# PHASE 9 — TESTING & DEPLOYMENT [DONE]

## Duration
2–4 Hari

## Scope

- [x] QA testing
- [x] Bug fixing
- [x] Production deployment
- [x] Printer testing
- [x] Device testing

---

# 11. ESTIMATED TIMELINE

# MVP VERSION

```text
20–30 Hari Kerja
```

---

# FULL VERSION

```text
30–45 Hari Kerja
```

---

# 12. FUTURE DEVELOPMENT

## Planned Features

### Multi Outlet
### Inventory System
### Loyalty Member
### WhatsApp Notification
### QRIS Gateway
### Kitchen Tablet Mode
### Online Ordering
### Offline Mode
### Employee Attendance

---

# 13. FINAL OBJECTIVE

Project ini dirancang untuk menjadi:

- sistem operasional utama Warmindo
- scalable untuk multi cabang
- mudah digunakan kasir
- cepat untuk customer
- stabil untuk operasional harian
- mudah maintenance
- siap dikembangkan menjadi ecosystem bisnis digital

---
