-- SkyWing Airlines - Normalized Database Schema (3NF)
-- Database: AirlineReservationSystem

-- ============================================
-- CORE TABLES (3NF Normalized)
-- ============================================

-- Users table (for authentication)
CREATE TABLE IF NOT EXISTS Users (
    Username VARCHAR(50) PRIMARY KEY,
    Password VARCHAR(255) NOT NULL,
    Role ENUM('passenger', 'staff') NOT NULL,
    Display_Name VARCHAR(100) NOT NULL,
    Created_At TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Addresses table (extracted to eliminate transitive dependency - 3NF)
CREATE TABLE IF NOT EXISTS Addresses (
    Address_ID INT AUTO_INCREMENT PRIMARY KEY,
    Street VARCHAR(255) NOT NULL,
    City VARCHAR(100) NOT NULL,
    State VARCHAR(100),
    Zip_Code VARCHAR(20) NOT NULL,
    Country VARCHAR(100) DEFAULT 'India',
    Created_At TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Passenger table (1NF: atomic values, 3NF: address via foreign key)
CREATE TABLE IF NOT EXISTS Passenger (
    Passenger_ID VARCHAR(10) PRIMARY KEY,
    Username VARCHAR(50),
    First_Name VARCHAR(50) NOT NULL,
    Last_Name VARCHAR(50) NOT NULL,
    Email VARCHAR(100) NOT NULL,
    Phone VARCHAR(20) NOT NULL,
    Date_of_Birth DATE,
    Gender ENUM('Male', 'Female', 'Other'),
    Address_ID INT,
    FOREIGN KEY (Address_ID) REFERENCES Addresses(Address_ID) 
        ON DELETE SET NULL ON UPDATE CASCADE,
    FOREIGN KEY (Username) REFERENCES Users(Username) 
        ON DELETE SET NULL ON UPDATE CASCADE,
    Created_At TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Aircraft table
CREATE TABLE IF NOT EXISTS Aircraft (
    Aircraft_ID VARCHAR(10) PRIMARY KEY,
    Aircraft_Type VARCHAR(50) NOT NULL,
    Model_Name VARCHAR(100) NOT NULL,
    Capacity INT NOT NULL CHECK (Capacity > 0),
    Status ENUM('Active', 'Maintenance', 'Retired') DEFAULT 'Active',
    Created_At TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Flight table (with aircraft reference)
CREATE TABLE IF NOT EXISTS Flight (
    Flight_No VARCHAR(20) PRIMARY KEY,
    Aircraft_ID VARCHAR(10) NOT NULL,
    Origin VARCHAR(50) NOT NULL,
    Destination VARCHAR(50) NOT NULL,
    Departure_Time TIME NOT NULL,
    Arrival_Time TIME NOT NULL,
    Price DECIMAL(10,2) NOT NULL,
    Status ENUM('On Time', 'Delayed', 'Cancelled', 'Boarding', 'Departed', 'Arrived') DEFAULT 'On Time',
    FOREIGN KEY (Aircraft_ID) REFERENCES Aircraft(Aircraft_ID) 
        ON DELETE RESTRICT ON UPDATE CASCADE,
    Created_At TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Ticket table (1NF: atomic values)
CREATE TABLE IF NOT EXISTS Ticket (
    Ticket_Number VARCHAR(20) PRIMARY KEY,
    Passenger_ID VARCHAR(10) NOT NULL,
    Flight_No VARCHAR(20) NOT NULL,
    Fare DECIMAL(10,2) NOT NULL,
    Seat_Type ENUM('Economy', 'Premium Economy', 'Business', 'First Class') NOT NULL,
    Booking_Date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    Status ENUM('Confirmed', 'Cancelled', 'Used') DEFAULT 'Confirmed',
    FOREIGN KEY (Passenger_ID) REFERENCES Passenger(Passenger_ID) 
        ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (Flight_No) REFERENCES Flight(Flight_No) 
        ON DELETE RESTRICT ON UPDATE CASCADE
);

-- ============================================
-- ISA HIERARCHY (Employee Specialization)
-- ============================================

-- Master Employee table
CREATE TABLE IF NOT EXISTS Employee (
    Employee_ID VARCHAR(10) PRIMARY KEY,
    Username VARCHAR(50),
    First_Name VARCHAR(50) NOT NULL,
    Last_Name VARCHAR(50) NOT NULL,
    Email VARCHAR(100) NOT NULL,
    Phone VARCHAR(20) NOT NULL,
    Date_of_Birth DATE,
    Gender ENUM('Male', 'Female', 'Other'),
    Hire_Date DATE NOT NULL,
    Salary DECIMAL(10,2) NOT NULL,
    Address_ID INT,
    Employee_Type ENUM('Pilot', 'Flight_Attendant', 'Ground_Staff', 'Admin') NOT NULL,
    FOREIGN KEY (Address_ID) REFERENCES Addresses(Address_ID) 
        ON DELETE SET NULL ON UPDATE CASCADE,
    FOREIGN KEY (Username) REFERENCES Users(Username) 
        ON DELETE SET NULL ON UPDATE CASCADE,
    Created_At TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Pilot specialization
CREATE TABLE IF NOT EXISTS Pilot (
    Pilot_ID VARCHAR(10) PRIMARY KEY,
    Employee_ID VARCHAR(10) NOT NULL,
    License_Number VARCHAR(50) NOT NULL,
    Flight_Hours INT DEFAULT 0,
    Rank VARCHAR(50) DEFAULT 'Captain',
    FOREIGN KEY (Employee_ID) REFERENCES Employee(Employee_ID) 
        ON DELETE CASCADE ON UPDATE CASCADE
);

-- Flight Attendant specialization
CREATE TABLE IF NOT EXISTS Flight_Attendant (
    Attendant_ID VARCHAR(10) PRIMARY KEY,
    Employee_ID VARCHAR(10) NOT NULL,
    Certification VARCHAR(100),
    Languages VARCHAR(255),
    FOREIGN KEY (Employee_ID) REFERENCES Employee(Employee_ID) 
        ON DELETE CASCADE ON UPDATE CASCADE
);

-- Ground Staff specialization
CREATE TABLE IF NOT EXISTS Ground_Staff (
    Staff_ID VARCHAR(10) PRIMARY KEY,
    Employee_ID VARCHAR(10) NOT NULL,
    Department VARCHAR(50) NOT NULL,
    Shift ENUM('Morning', 'Evening', 'Night') DEFAULT 'Morning',
    FOREIGN KEY (Employee_ID) REFERENCES Employee(Employee_ID) 
        ON DELETE CASCADE ON UPDATE CASCADE
);

-- ============================================
-- FLIGHT CREW ASSIGNMENTS (junction table)
-- ============================================

CREATE TABLE IF NOT EXISTS Flight_Crew (
    Assignment_ID INT AUTO_INCREMENT PRIMARY KEY,
    Flight_No VARCHAR(20) NOT NULL,
    Employee_ID VARCHAR(10) NOT NULL,
    Role VARCHAR(50) NOT NULL,
    Assigned_Date DATE NOT NULL,
    FOREIGN KEY (Flight_No) REFERENCES Flight(Flight_No) 
        ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (Employee_ID) REFERENCES Employee(Employee_ID) 
        ON DELETE CASCADE ON UPDATE CASCADE,
    UNIQUE KEY unique_assignment (Flight_No, Employee_ID, Assigned_Date)
);

-- ============================================
-- SAMPLE DATA
-- ============================================

-- Sample users (passwords should be hashed in production)
INSERT INTO Users (Username, Password, Role, Display_Name) VALUES
('passenger', 'pass123', 'passenger', 'Aarav Sharma'),
('staff', 'staff123', 'staff', 'Admin Staff'),
('pilot1', 'pilot123', 'staff', 'Captain Arjun Mehta');

-- Sample addresses
INSERT INTO Addresses (Street, City, State, Zip_Code) VALUES
('123 MG Road', 'Delhi', 'Delhi', '110001'),
('456 Marine Drive', 'Mumbai', 'Maharashtra', '400001'),
('789 Brigade Road', 'Bangalore', 'Karnataka', '560001'),
('101 Salt Lake', 'Kolkata', 'West Bengal', '700001'),
('202 GH Road', 'Chennai', 'Tamil Nadu', '600001');

-- Sample passengers
INSERT INTO Passenger (Passenger_ID, Username, First_Name, Last_Name, Email, Phone, Address_ID) VALUES
('P001', 'passenger', 'Aarav', 'Sharma', 'aarav.sharma@email.com', '9876543210', 1),
('P002', NULL, 'Priya', 'Patel', 'priya.patel@email.com', '9876543211', 2),
('P003', NULL, 'Rohan', 'Gupta', 'rohan.gupta@email.com', '9876543212', 3);

-- Sample aircraft
INSERT INTO Aircraft (Aircraft_ID, Aircraft_Type, Model_Name, Capacity, Status) VALUES
('AC001', 'Boeing 737', 'Boeing 737-800', 180, 'Active'),
('AC002', 'Airbus A320', 'Airbus A320-200', 150, 'Active'),
('AC003', 'Boeing 777', 'Boeing 777-300', 350, 'Active');

-- Sample flights
INSERT INTO Flight (Flight_No, Aircraft_ID, Origin, Destination, Departure_Time, Arrival_Time, Price, Status) VALUES
('AI-302', 'AC001', 'Delhi', 'Mumbai', '06:30:00', '08:45:00', 5500, 'On Time'),
('6E-178', 'AC002', 'Bangalore', 'Chennai', '09:15:00', '10:30:00', 3200, 'On Time'),
('UK-810', 'AC001', 'Mumbai', 'Kolkata', '11:00:00', '13:30:00', 7800, 'Delayed');

-- Sample tickets
INSERT INTO Ticket (Ticket_Number, Passenger_ID, Flight_No, Fare, Seat_Type, Status) VALUES
('TK1001', 'P001', 'AI-302', 5500, 'Economy', 'Confirmed'),
('TK1002', 'P002', '6E-178', 4200, 'Economy', 'Confirmed');

-- Sample employees
INSERT INTO Employee (Employee_ID, Username, First_Name, Last_Name, Email, Phone, Hire_Date, Salary, Address_ID, Employee_Type) VALUES
('E001', 'pilot1', 'Arjun', 'Mehta', 'arjun.mehta@skywing.com', '9876500001', '2020-01-15', 250000, 1, 'Pilot'),
('E002', NULL, 'Kavitha', 'Rao', 'kavitha.rao@skywing.com', '9876500002', '2019-06-20', 250000, 2, 'Pilot'),
('E003', NULL, 'Deepak', 'Verma', 'deepak.verma@skywing.com', '9876500003', '2021-03-10', 35000, 3, 'Ground_Staff'),
('E004', NULL, 'Ritu', 'Sharma', 'ritu.sharma@skywing.com', '9876500004', '2021-05-01', 35000, 4, 'Ground_Staff');

-- Employee specializations
INSERT INTO Pilot (Pilot_ID, Employee_ID, License_Number, Flight_Hours, Rank) VALUES
('PL001', 'E001', 'PILOT-2020-001', 5000, 'Captain'),
('PL002', 'E002', 'PILOT-2019-002', 6500, 'Captain');

INSERT INTO Ground_Staff (Staff_ID, Employee_ID, Department, Shift) VALUES
('GS001', 'E003', 'Check-in', 'Morning'),
('GS002', 'E004', 'Security', 'Evening');