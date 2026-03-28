-- Airline Reservation System Database Schema
-- Drop existing database if exists and create new
DROP DATABASE IF EXISTS airline_reservation;
CREATE DATABASE airline_reservation;
USE airline_reservation;

-- 1. Airport Table
CREATE TABLE Airport (
    Airport_Code VARCHAR(10) PRIMARY KEY,
    Name VARCHAR(100) NOT NULL,
    Location VARCHAR(100) NOT NULL,
    Private_or_Public ENUM('Private', 'Public') NOT NULL,
    Type ENUM('International', 'Domestic') NOT NULL
);

-- 2. Terminal Table
CREATE TABLE Terminal (
    Terminal_Number VARCHAR(10) PRIMARY KEY,
    Airport_Code VARCHAR(10) NOT NULL,
    Capacity INT NOT NULL,
    FOREIGN KEY (Airport_Code) REFERENCES Airport(Airport_Code) ON DELETE CASCADE
);

-- 3. Route Table
CREATE TABLE Route (
    Route_Id VARCHAR(10) PRIMARY KEY,
    Source_Airport_Code VARCHAR(10) NOT NULL,
    Destination_Airport_Code VARCHAR(10) NOT NULL,
    Distance INT NOT NULL,
    FOREIGN KEY (Source_Airport_Code) REFERENCES Airport(Airport_Code),
    FOREIGN KEY (Destination_Airport_Code) REFERENCES Airport(Airport_Code)
);

-- 4. Aircraft Table
CREATE TABLE Aircraft (
    Aircraft_Number VARCHAR(10) PRIMARY KEY,
    Model VARCHAR(50) NOT NULL,
    Capacity INT NOT NULL,
    Manufacturer ENUM('Boeing', 'Airbus') NOT NULL
);

-- 5. Boeing Specifics Table
CREATE TABLE Boeing_Specifics (
    Aircraft_Number VARCHAR(10) PRIMARY KEY,
    Boeing_Series_ID VARCHAR(20),
    FOREIGN KEY (Aircraft_Number) REFERENCES Aircraft(Aircraft_Number) ON DELETE CASCADE
);

-- 6. Airbus Specifics Table
CREATE TABLE Airbus_Specifics (
    Aircraft_Number VARCHAR(10) PRIMARY KEY,
    Airbus_Family_Type VARCHAR(20),
    FOREIGN KEY (Aircraft_Number) REFERENCES Aircraft(Aircraft_Number) ON DELETE CASCADE
);

-- 7. Flight Table
CREATE TABLE Flight (
    Flight_Number VARCHAR(10) PRIMARY KEY,
    Flight_Category VARCHAR(50) NOT NULL,
    Route_Id VARCHAR(10) NOT NULL,
    Aircraft_Number VARCHAR(10) NOT NULL,
    Departure_Time DATETIME,
    Arrival_Time DATETIME,
    Base_Fare DECIMAL(10, 2) DEFAULT 1000,
    FOREIGN KEY (Route_Id) REFERENCES Route(Route_Id),
    FOREIGN KEY (Aircraft_Number) REFERENCES Aircraft(Aircraft_Number)
);

-- 8. Employee Table
CREATE TABLE Employee (
    Emp_Id VARCHAR(10) PRIMARY KEY,
    First_Name VARCHAR(50) NOT NULL,
    Last_Name VARCHAR(50) NOT NULL,
    Salary DECIMAL(10, 2) NOT NULL,
    Staff_Category ENUM('Pilot', 'Flight Attendant', 'Ground Staff') NOT NULL,
    Hire_Date DATE
);

-- 9. Flight Staff Table
CREATE TABLE Flight_Staff (
    Emp_Id VARCHAR(10) PRIMARY KEY,
    Specific_Role ENUM('Pilot', 'Flight Attendant') NOT NULL,
    Duty_Position VARCHAR(50),
    FOREIGN KEY (Emp_Id) REFERENCES Employee(Emp_Id) ON DELETE CASCADE
);

-- 10. Pilots Table
CREATE TABLE Pilots (
    Emp_Id VARCHAR(10) PRIMARY KEY,
    Pilot_License_Level VARCHAR(50),
    Flight_Hours INT DEFAULT 0,
    FOREIGN KEY (Emp_Id) REFERENCES Flight_Staff(Emp_Id) ON DELETE CASCADE
);

-- 11. Flight Attendants Table
CREATE TABLE Flight_Attendants (
    Emp_Id VARCHAR(10) PRIMARY KEY,
    Position VARCHAR(50),
    Languages_Known VARCHAR(100),
    FOREIGN KEY (Emp_Id) REFERENCES Flight_Staff(Emp_Id) ON DELETE CASCADE
);

-- 12. Ground Staff Table
CREATE TABLE Ground_Staff (
    Emp_Id VARCHAR(10) PRIMARY KEY,
    Type VARCHAR(50) NOT NULL,
    Shift ENUM('Morning', 'Evening', 'Night'),
    FOREIGN KEY (Emp_Id) REFERENCES Employee(Emp_Id) ON DELETE CASCADE
);

-- 13. Assign Flight (M:N relationship between Employee and Flight)
CREATE TABLE Assign_Flight (
    Emp_Id VARCHAR(10),
    Flight_Number VARCHAR(10),
    Assignment_Date DATE,
    PRIMARY KEY (Emp_Id, Flight_Number),
    FOREIGN KEY (Emp_Id) REFERENCES Employee(Emp_Id) ON DELETE CASCADE,
    FOREIGN KEY (Flight_Number) REFERENCES Flight(Flight_Number) ON DELETE CASCADE
);

-- 14. Passenger Table
CREATE TABLE Passenger (
    Passenger_Id VARCHAR(10) PRIMARY KEY,
    First_Name VARCHAR(50) NOT NULL,
    M_Initial VARCHAR(5),
    Last_Name VARCHAR(50) NOT NULL,
    Street VARCHAR(100),
    City VARCHAR(50),
    Zip_Code VARCHAR(10),
    Phone_Number VARCHAR(15) NOT NULL,
    Date_Of_Birth DATE NOT NULL,
    Email VARCHAR(100)
);

-- 15. Ticket Table (Weak Entity)
CREATE TABLE Ticket (
    Ticket_Number VARCHAR(20) PRIMARY KEY,
    Passenger_Id VARCHAR(10) NOT NULL,
    Flight_Number VARCHAR(10) NOT NULL,
    Fare DECIMAL(10, 2) NOT NULL,
    Seat_Type ENUM('Economy', 'Business', 'First Class') NOT NULL,
    Inflight_Meal ENUM('Veg', 'Non-Veg', 'Vegan', 'None') DEFAULT 'None',
    Lounge_Access ENUM('Yes', 'No') DEFAULT 'No',
    Window_or_Not ENUM('Window', 'Aisle', 'Middle') DEFAULT 'Aisle',
    Booking_Date DATETIME DEFAULT CURRENT_TIMESTAMP,
    Seat_Number VARCHAR(10),
    Status ENUM('Confirmed', 'Cancelled', 'Pending') DEFAULT 'Pending',
    FOREIGN KEY (Passenger_Id) REFERENCES Passenger(Passenger_Id) ON DELETE CASCADE,
    FOREIGN KEY (Flight_Number) REFERENCES Flight(Flight_Number) ON DELETE CASCADE
);

-- Insert Sample Data

-- Airports
INSERT INTO Airport VALUES
('JFK', 'John F. Kennedy International Airport', 'New York, USA', 'Public', 'International'),
('LHR', 'Heathrow Airport', 'London, UK', 'Public', 'International'),
('DXB', 'Dubai International Airport', 'Dubai, UAE', 'Public', 'International'),
('DEL', 'Indira Gandhi International Airport', 'Delhi, India', 'Public', 'International'),
('BOM', 'Chhatrapati Shivaji Maharaj International Airport', 'Mumbai, India', 'Public', 'International');

-- Terminals
INSERT INTO Terminal VALUES
('T-1', 'JFK', 5000),
('T-5', 'LHR', 8000),
('T-3', 'DXB', 10000),
('T-3', 'DEL', 7000),
('T-2', 'BOM', 6000);

-- Routes
INSERT INTO Route VALUES
('R-501', 'JFK', 'LHR', 5570),
('R-502', 'LHR', 'JFK', 5570),
('R-503', 'DXB', 'DEL', 2200),
('R-504', 'DEL', 'BOM', 1400),
('R-505', 'BOM', 'DXB', 2000);

-- Aircraft
INSERT INTO Aircraft VALUES
('AC-101', 'Boeing 747', 416, 'Boeing'),
('AC-202', 'Airbus A320', 150, 'Airbus'),
('AC-303', 'Boeing 777', 350, 'Boeing'),
('AC-404', 'Airbus A380', 525, 'Airbus');

-- Boeing Specifics
INSERT INTO Boeing_Specifics VALUES
('AC-101', '747-800'),
('AC-303', '777-300ER');

-- Airbus Specifics
INSERT INTO Airbus_Specifics VALUES
('AC-202', 'A320-Neo'),
('AC-404', 'A380-800');

-- Flights
INSERT INTO Flight VALUES
('AI-101', 'Commercial', 'R-501', 'AC-101', '2026-04-15 08:00:00', '2026-04-15 20:00:00', 1500),
('AI-202', 'Commercial', 'R-502', 'AC-303', '2026-04-16 10:00:00', '2026-04-16 22:00:00', 1600),
('AI-303', 'Commercial', 'R-503', 'AC-202', '2026-04-17 14:00:00', '2026-04-17 18:00:00', 800),
('AI-404', 'Commercial', 'R-504', 'AC-202', '2026-04-18 06:00:00', '2026-04-18 08:30:00', 500),
('AI-505', 'Commercial', 'R-505', 'AC-404', '2026-04-19 16:00:00', '2026-04-19 19:00:00', 900);

-- Employees
INSERT INTO Employee VALUES
('E001', 'John', 'Smith', 95000, 'Pilot', '2020-01-15'),
('E002', 'Sarah', 'Johnson', 85000, 'Pilot', '2019-05-20'),
('E003', 'Michael', 'Williams', 45000, 'Flight Attendant', '2021-03-10'),
('E004', 'Emily', 'Brown', 42000, 'Flight Attendant', '2021-07-15'),
('E005', 'David', 'Jones', 35000, 'Ground Staff', '2022-02-01');

-- Flight Staff
INSERT INTO Flight_Staff VALUES
('E001', 'Pilot', 'Captain'),
('E002', 'Pilot', 'First Officer'),
('E003', 'Flight Attendant', 'Lead Purser'),
('E004', 'Flight Attendant', 'Cabin Crew');

-- Pilots
INSERT INTO Pilots VALUES
('E001', 'ATPL (Airline Transport Pilot)', 5000),
('E002', 'ATPL', 3500);

-- Flight Attendants
INSERT INTO Flight_Attendants VALUES
('E003', 'Lead Purser', 'English, Spanish, French'),
('E004', 'Cabin Crew', 'English, Hindi');

-- Ground Staff
INSERT INTO Ground_Staff VALUES
('E005', 'Maintenance Engineer', 'Morning');

-- Assign Flight
INSERT INTO Assign_Flight VALUES
('E001', 'AI-101', '2026-04-15'),
('E002', 'AI-101', '2026-04-15'),
('E003', 'AI-101', '2026-04-15'),
('E001', 'AI-202', '2026-04-16'),
('E004', 'AI-303', '2026-04-17');

-- Passengers
INSERT INTO Passenger VALUES
('P-001', 'James', 'A', 'Wilson', '123 Main St', 'New York', '10001', '1234567890', '1990-05-15', 'james.w@email.com'),
('P-002', 'Maria', 'B', 'Garcia', '456 Oak Ave', 'London', 'SW1A', '4471234567', '1985-08-22', 'maria.g@email.com'),
('P-003', 'Ahmed', 'K', 'Ali', '789 Palm Rd', 'Dubai', '12345', '9711234567', '1992-12-10', 'ahmed.a@email.com'),
('P-004', 'Priya', 'S', 'Sharma', '321 Park Lane', 'Delhi', '110001', '9876543210', '1995-03-18', 'priya.s@email.com'),
('P-005', 'Robert', 'T', 'Taylor', '654 Beach Blvd', 'Mumbai', '400001', '9823456789', '1988-07-25', 'robert.t@email.com');

-- Tickets
INSERT INTO Ticket VALUES
('TKT-001', 'P-001', 'AI-101', 2500, 'Economy', 'Veg', 'No', 'Window', '2026-03-20 10:00:00', '12A', 'Confirmed'),
('TKT-002', 'P-002', 'AI-101', 5500, 'Business', 'Non-Veg', 'Yes', 'Window', '2026-03-21 11:30:00', '2B', 'Confirmed'),
('TKT-003', 'P-003', 'AI-303', 1200, 'Economy', 'Veg', 'No', 'Aisle', '2026-03-22 14:00:00', '15C', 'Confirmed'),
('TKT-004', 'P-004', 'AI-404', 800, 'Economy', 'Veg', 'No', 'Window', '2026-03-23 09:00:00', '20A', 'Pending'),
('TKT-005', 'P-005', 'AI-505', 8500, 'First Class', 'Non-Veg', 'Yes', 'Window', '2026-03-24 16:30:00', '1A', 'Confirmed');
