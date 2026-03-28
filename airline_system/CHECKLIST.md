# ✅ DEPLOYMENT CHECKLIST

## Before Demonstration

### Step 1: XAMPP Setup
- [ ] XAMPP is installed
- [ ] Open XAMPP Control Panel
- [ ] Start Apache service (should show "Running" in green)
- [ ] Start MySQL service (should show "Running" in green)

### Step 2: Database Setup
- [ ] Open browser and go to: http://localhost/phpmyadmin
- [ ] Click "Import" tab
- [ ] Click "Choose File" and select: `airline_system/database.sql`
- [ ] Click "Go" button
- [ ] Verify success message appears
- [ ] Click "airline_reservation" database in left sidebar
- [ ] Verify 15 tables are created:
  - [ ] Airport
  - [ ] Terminal
  - [ ] Route
  - [ ] Aircraft
  - [ ] Boeing_Specifics
  - [ ] Airbus_Specifics
  - [ ] Flight
  - [ ] Employee
  - [ ] Flight_Staff
  - [ ] Pilots
  - [ ] Flight_Attendants
  - [ ] Ground_Staff
  - [ ] Assign_Flight
  - [ ] Passenger
  - [ ] Ticket

### Step 3: File Deployment
- [ ] Copy `airline_system` folder to XAMPP's htdocs directory
  - Windows: `C:\xampp\htdocs\`
  - Mac: `/Applications/XAMPP/htdocs/`
  - Linux: `/opt/lampp/htdocs/`
- [ ] Verify folder structure:
  - [ ] htdocs/airline_system/index.php exists
  - [ ] htdocs/airline_system/css/ folder exists
  - [ ] htdocs/airline_system/includes/ folder exists
  - [ ] htdocs/airline_system/pages/ folder exists

### Step 4: Test Application
- [ ] Open browser
- [ ] Go to: http://localhost/airline_system/
- [ ] Dashboard loads successfully
- [ ] Statistics show:
  - [ ] Total Passengers: 5
  - [ ] Confirmed Tickets: (number)
  - [ ] Total Revenue: (amount)
  - [ ] Active Flights: 5
- [ ] Recent bookings table displays data
- [ ] Upcoming flights table displays data

### Step 5: Test Each Module

#### Dashboard
- [ ] URL: http://localhost/airline_system/index.php
- [ ] Statistics cards display correctly
- [ ] Recent bookings table shows data
- [ ] Upcoming flights table shows data
- [ ] Navigation links work

#### Passengers Module
- [ ] URL: http://localhost/airline_system/pages/passengers.php
- [ ] Search box works
- [ ] Can add new passenger
- [ ] Can view/edit existing passenger
- [ ] Navigation buttons work (First, Previous, Next, Last)
- [ ] Can update passenger details
- [ ] Can delete passenger (with confirmation)
- [ ] All passengers table displays

#### Flights Module
- [ ] URL: http://localhost/airline_system/pages/flights.php
- [ ] Search box works
- [ ] Can add new flight
- [ ] Can view/edit existing flight
- [ ] Navigation buttons work
- [ ] Can update flight details
- [ ] Can delete flight (with confirmation)
- [ ] All flights table displays

#### Tickets Module
- [ ] URL: http://localhost/airline_system/pages/tickets.php
- [ ] Search box works
- [ ] Can view ticket details
- [ ] Navigation buttons work
- [ ] Can update ticket status
- [ ] Can assign seat number
- [ ] Status badges show correctly
- [ ] All tickets table displays

#### Booking Module (Most Important!)
- [ ] URL: http://localhost/airline_system/pages/booking.php
- [ ] Step indicator displays
- [ ] Can select passenger from dropdown
- [ ] Can select flight from dropdown
- [ ] Can select seat type
- [ ] Can select meal preference
- [ ] Can select lounge access
- [ ] Can select seat position
- [ ] Click "Calculate Fare" button
- [ ] **Fare breakdown displays with:**
  - [ ] Base Fare
  - [ ] Distance Charge
  - [ ] Seat Type multiplier
  - [ ] Subtotal
  - [ ] Lounge charge (if Yes)
  - [ ] Meal charge (if not None)
  - [ ] GST (5%)
  - [ ] Total Fare
- [ ] Can enter seat number
- [ ] Can confirm booking
- [ ] Success message appears with ticket number
- [ ] Recent bookings table updates

#### Employees Module
- [ ] URL: http://localhost/airline_system/pages/employees.php
- [ ] Statistics cards show correctly
- [ ] Search box works
- [ ] Can add new employee
- [ ] Can view/edit existing employee
- [ ] Navigation buttons work
- [ ] Can update employee details
- [ ] Years of service calculates correctly
- [ ] Assigned flights section displays (if any)
- [ ] Can delete employee
- [ ] All employees table displays

### Step 6: Test Special Features

#### Record Navigation
- [ ] First button goes to first record
- [ ] Previous button goes to previous record
- [ ] Next button goes to next record
- [ ] Last button goes to last record
- [ ] Record counter shows "Record X of Y"

#### Search Functionality
- [ ] Search in Passengers works
- [ ] Search in Flights works
- [ ] Search in Tickets works
- [ ] Search in Employees works
- [ ] Clear button resets search

#### Application Logic
- [ ] Age calculation from DOB is correct
- [ ] Service years calculation is correct
- [ ] Fare calculation is accurate
- [ ] Revenue total matches sum of confirmed tickets

#### UI/UX
- [ ] All pages have consistent header
- [ ] Navigation menu works on all pages
- [ ] Colors and styling are consistent
- [ ] Tables are readable
- [ ] Buttons have hover effects
- [ ] Status badges are color-coded
- [ ] Forms are properly aligned
- [ ] Responsive on smaller screens

### Step 7: Documentation Check
- [ ] README.md file exists
- [ ] SETUP_GUIDE.html file exists
- [ ] QUICKSTART.md file exists
- [ ] PROJECT_SUMMARY.txt file exists
- [ ] All documentation is readable

## Common Issues & Solutions

### Issue: "Connection failed"
**Solution:** Start MySQL in XAMPP Control Panel

### Issue: "404 Not Found"
**Solution:** Ensure files are in htdocs/airline_system/ folder

### Issue: "Database not found"
**Solution:** Import database.sql via phpMyAdmin

### Issue: "Table doesn't exist"
**Solution:** Drop and re-import database.sql

### Issue: No data showing
**Solution:** Database imported successfully? Check tables have data

### Issue: Styling not loading
**Solution:** Check css/style.css file exists

## Demonstration Flow (Recommended)

1. **Start with Dashboard**
   - Show statistics
   - Explain recent bookings
   - Show upcoming flights

2. **Demonstrate Passengers**
   - Show search
   - Show navigation (First/Last/Previous/Next)
   - Add a new passenger
   - Edit existing passenger
   - Show age calculation

3. **Show Flights**
   - Browse flights
   - Show route details
   - Edit a flight

4. **Main Feature: Booking**
   - Select passenger
   - Select flight
   - Choose seat type (show Business or First Class for higher fare)
   - Add lounge and meal
   - **Click Calculate Fare**
   - **Show detailed breakdown**
   - Confirm booking
   - Show success message

5. **Show Tickets**
   - Find the just-created booking
   - Show ticket details
   - Update status

6. **Show Employees**
   - Show statistics
   - Browse employees
   - Show service years calculation
   - Show assigned flights

## Presentation Points

✅ **Requirement 1: Record Viewing**
- "As you can see, I can view all records in this table"
- "I can navigate to First record" (click First)
- "Navigate to Last record" (click Last)
- "Search for specific records" (type in search)

✅ **Requirement 2: DML Operations**
- "I can INSERT new records" (show add form)
- "I can UPDATE existing records" (show edit)
- "I can DELETE records" (show delete with confirmation)

✅ **Requirement 3: Application Logic**
- "The system calculates fare automatically based on multiple factors"
- "It shows base fare, distance charges, seat multipliers"
- "Adds optional services like lounge and meals"
- "Calculates GST and shows complete breakdown"
- "Also calculates age from birth date automatically"
- "Calculates employee service years"

## Final Verification

- [ ] All 3 functional requirements are working
- [ ] All 6 modules are accessible
- [ ] Sample data is present
- [ ] UI looks professional
- [ ] No errors in browser console (F12)
- [ ] No PHP errors displayed
- [ ] All forms submit correctly
- [ ] All tables display data
- [ ] Navigation is smooth
- [ ] Documentation is complete

## Ready for Demonstration! 🎉

Once all checkboxes are ticked, your system is ready for demonstration.

**Access URL:** http://localhost/airline_system/

**Good Luck! ✈️**
