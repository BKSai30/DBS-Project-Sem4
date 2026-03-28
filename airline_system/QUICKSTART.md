# 🚀 Quick Start Guide

## Airline Reservation System - Fast Setup

### ⚡ 3-Minute Setup

1. **Start XAMPP**
   - Open XAMPP Control Panel
   - Click "Start" for Apache and MySQL
   - Wait for green "Running" status

2. **Import Database**
   - Visit: http://localhost/phpmyadmin
   - Click "Import" → Choose `database.sql`
   - Click "Go"

3. **Access Application**
   - Open browser
   - Go to: http://localhost/airline_system/
   - Done! 🎉

---

## 📂 Project Files

```
airline_system/
├── 📄 index.php              → Main Dashboard
├── 📄 database.sql           → Database Schema
├── 📄 README.md              → Full Documentation
├── 📄 SETUP_GUIDE.html       → Visual Setup Guide
├── 📁 css/
│   └── style.css            → Styling
├── 📁 includes/
│   ├── db_connect.php       → Database Connection
│   └── functions.php        → Helper Functions
└── 📁 pages/
    ├── passengers.php       → Passenger Management
    ├── flights.php          → Flight Management
    ├── tickets.php          → Ticket Management
    ├── booking.php          → New Booking + Fare Calculator
    └── employees.php        → Employee Management
```

---

## ✨ What You Can Do

### 1️⃣ Manage Passengers
- Add new passengers
- Update passenger details
- Search by name, phone, email
- Navigate records (First/Previous/Next/Last)
- View complete passenger list

### 2️⃣ Manage Flights
- Create flight schedules
- Assign routes and aircraft
- Set departure/arrival times
- Configure base fares

### 3️⃣ Book Tickets
- Select passenger and flight
- Choose seat type (Economy/Business/First Class)
- Select preferences (meals, lounge)
- **Automatic fare calculation**
- View detailed fare breakdown
- Confirm booking instantly

### 4️⃣ Manage Tickets
- View all bookings
- Update ticket status
- Assign seat numbers
- Cancel tickets
- Print ticket details

### 5️⃣ Manage Employees
- Add staff members
- Track salaries
- View flight assignments
- Calculate service years

---

## 💰 Fare Calculator Features

The system includes intelligent fare calculation:

**Base Components:**
- Base fare from flight
- Distance charge (₹200 per 1000 km)

**Multipliers:**
- Economy: 1.0x
- Business: 2.5x
- First Class: 4.0x

**Add-ons:**
- Lounge Access: +₹500
- Inflight Meal: +₹300
- GST: +5%

**Example:**
```
Base Fare:              ₹1,500
Distance (5570 km):     ₹1,114
Subtotal:               ₹2,614
Business (2.5x):        ₹6,535
Lounge:                 +₹500
Meal:                   +₹300
GST (5%):              +₹367
─────────────────────────────
TOTAL:                  ₹7,702
```

---

## 🔍 Search & Navigation

**Every page includes:**
- 🔎 Search bar
- ⏮️ First record button
- ⏪ Previous record button
- ⏩ Next record button
- ⏭️ Last record button
- 📊 View all records table

---

## 📊 Sample Data Included

- ✅ 5 Airports (JFK, LHR, DXB, DEL, BOM)
- ✅ 5 Routes (International)
- ✅ 4 Aircraft (Boeing 747, 777, Airbus A320, A380)
- ✅ 5 Flights
- ✅ 5 Employees (Pilots, Attendants, Ground Staff)
- ✅ 5 Passengers
- ✅ 5 Tickets

Ready to test immediately!

---

## 🎨 UI Highlights

- Modern gradient design
- Responsive layout
- Color-coded status badges
- Interactive hover effects
- Print-ready views
- Step-by-step wizards
- Real-time calculations

---

## ✅ Requirements Met

### Record Viewing Operations
✅ View all records  
✅ Navigate to First record  
✅ Navigate to Last record  
✅ Search functionality  

### DML Operations
✅ Insert  
✅ Update  
✅ Delete  

### Application Processing
✅ Fare Calculation  
✅ Age Calculation  
✅ Service Years Calculation  
✅ Revenue Reporting  

---

## 🆘 Quick Troubleshooting

**"Connection failed"**
→ Start MySQL in XAMPP

**"404 Not Found"**
→ Check files are in htdocs/airline_system/

**"Database not found"**
→ Import database.sql in phpMyAdmin

---

## 🌐 URLs

- **Application:** http://localhost/airline_system/
- **phpMyAdmin:** http://localhost/phpmyadmin/
- **Setup Guide:** http://localhost/airline_system/SETUP_GUIDE.html

---

## 📧 Support

**Student:** Bogu Karkeya Sai  
**Reg No:** 24BAI1197  
**Course:** BCSE302P - Database Systems  

---

**Happy Testing! ✈️**
