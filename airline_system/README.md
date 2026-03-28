# Airline Reservation System

A comprehensive web-based airline reservation system built with HTML, PHP, and MySQL for XAMPP.

## 🎯 Project Overview

This system manages complete airline operations including passengers, flights, tickets, employees, and bookings with automatic fare calculation.

**Developed by:** Bogu Karkeya Sai (24BAI1197)  
**Course:** Database Systems (BCSE302P)  
**Semester:** Winter 2025-26

## ✨ Features

### Core Functionality

1. **Record Viewing Operations**
   - View all records in tabular format
   - Navigate to First/Last record
   - Previous/Next navigation
   - Advanced search functionality

2. **DML Operations (Frontend)**
   - ✅ **Insert:** Add new passengers, flights, tickets, employees
   - ✅ **Update:** Modify existing records
   - ✅ **Delete:** Remove records (with cascade handling)

3. **Application-Based Processing**
   - 💰 **Automatic Fare Calculation**
     - Base fare calculation
     - Distance-based pricing (₹200 per 1000 km)
     - Seat type multiplier (Economy 1x, Business 2.5x, First Class 4x)
     - Lounge access charge (+₹500)
     - Inflight meal charge (+₹300)
     - GST calculation (5%)
     - Complete fare breakdown display

### Modules

1. **Dashboard**
   - Real-time statistics
   - Recent bookings
   - Upcoming flights
   - Revenue summary

2. **Passenger Management**
   - Complete CRUD operations
   - Age auto-calculation from DOB
   - Search by name, phone, email, ID
   - Record navigation (First/Previous/Next/Last)

3. **Flight Management**
   - Flight scheduling
   - Route and aircraft assignment
   - Departure/arrival time management
   - Base fare configuration

4. **Ticket Management**
   - View all bookings
   - Update ticket status
   - Seat assignment
   - Print-ready ticket view

5. **Booking System**
   - Step-by-step booking process
   - Real-time fare calculation
   - Detailed fare breakdown
   - Instant confirmation

6. **Employee Management**
   - Staff roster management
   - Salary tracking
   - Flight assignments
   - Service years calculation

## 📋 Database Schema

The system implements the complete ER diagram with:
- **15 tables** including core entities and relationships
- **Foreign key constraints** for data integrity
- **Cascade delete** for related records
- **Sample data** pre-loaded

### Main Tables:
- Airport, Terminal, Route
- Aircraft (with Boeing/Airbus specifics)
- Flight
- Employee (with Flight_Staff, Pilots, Flight_Attendants, Ground_Staff)
- Passenger
- Ticket (weak entity)
- Assign_Flight (M:N relationship)

## 🚀 Installation & Setup

### Prerequisites
- XAMPP (with Apache and MySQL)
- Web browser
- Text editor (optional)

### Step 1: Install XAMPP
1. Download XAMPP from [https://www.apachefriends.org/](https://www.apachefriends.org/)
2. Install and start Apache and MySQL services

### Step 2: Setup Database
1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Import the database:
   - Click "Import" tab
   - Choose file: `airline_system/database.sql`
   - Click "Go"
3. Database `airline_reservation` will be created with sample data

### Step 3: Deploy Application
1. Copy the `airline_system` folder to XAMPP's `htdocs` directory:
   ```
   Windows: C:\xampp\htdocs\airline_system
   Mac: /Applications/XAMPP/htdocs/airline_system
   Linux: /opt/lampp/htdocs/airline_system
   ```

### Step 4: Access the Application
Open your browser and navigate to:
```
http://localhost/airline_system/
```

## 📁 Project Structure

```
airline_system/
├── index.php                 # Dashboard
├── database.sql             # Database schema & sample data
├── css/
│   └── style.css           # Responsive styling
├── includes/
│   ├── db_connect.php      # Database connection
│   └── functions.php       # Utility functions
└── pages/
    ├── passengers.php      # Passenger management
    ├── flights.php         # Flight management
    ├── tickets.php         # Ticket management
    ├── booking.php         # New booking with fare calculator
    └── employees.php       # Employee management
```

## 🎨 UI Features

- **Modern gradient design** with purple theme
- **Responsive layout** for all screen sizes
- **Color-coded status badges** for quick identification
- **Interactive cards** with hover effects
- **Print-ready** ticket views
- **Real-time calculations** and feedback
- **Step-by-step wizards** for complex operations

## 💡 Usage Examples

### Creating a New Booking
1. Go to "New Booking" page
2. Select passenger and flight
3. Choose seat type, meal preferences, lounge access
4. Click "Calculate Fare" to see detailed breakdown
5. Assign seat number
6. Confirm booking and pay

### Managing Passengers
1. Go to "Passengers" page
2. Use search to find specific passengers
3. Navigate records using First/Previous/Next/Last buttons
4. Edit details inline
5. View all passengers in table view

### Searching Records
All modules support search functionality:
- Passengers: By ID, name, phone, email
- Flights: By flight number, category
- Tickets: By ticket number, passenger, flight
- Employees: By ID, name, category

## 🔧 Configuration

### Database Connection
Edit `includes/db_connect.php` if needed:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'airline_reservation');
```

### Fare Calculation Logic
Modify `includes/functions.php` to customize:
- Distance multiplier (default: ₹200/1000km)
- Seat type multipliers
- Extra charges (lounge, meals)
- Tax rates

## 📊 Sample Data

The system comes pre-loaded with:
- 5 Airports (JFK, LHR, DXB, DEL, BOM)
- 5 Terminals
- 5 Routes
- 4 Aircraft (Boeing & Airbus)
- 5 Flights
- 5 Employees (Pilots, Attendants, Ground Staff)
- 5 Passengers
- 5 Tickets

## 🔐 Security Features

- SQL injection prevention (prepared statements)
- Input sanitization
- XSS protection
- Cascade delete for data integrity

## 📝 Functional Requirements Met

✅ **Record Viewing Operations**
- View all records ✓
- Navigate to First record ✓
- Navigate to Last record ✓
- Search functionality ✓

✅ **DML Operations (Frontend)**
- Insert ✓
- Update ✓
- Delete ✓

✅ **Application-Based Processing**
- Fare Calculation with breakdown ✓
- Age auto-calculation ✓
- Service years calculation ✓
- Revenue reporting ✓

## 🐛 Troubleshooting

**Database connection error:**
- Ensure MySQL is running in XAMPP
- Check database credentials in `db_connect.php`

**Page not loading:**
- Ensure Apache is running
- Check file is in correct htdocs folder
- Verify URL: `http://localhost/airline_system/`

**Foreign key constraint errors:**
- Import database.sql fresh
- Ensure related records exist before adding

## 📞 Support

For issues or questions:
- Email: 24bai1197@vit.ac.in
- Check XAMPP logs: xampp/logs/

## 📄 License

This project is created for academic purposes as part of Database Systems coursework.

---

**© 2026 Airline Reservation System | Database Systems Project**
