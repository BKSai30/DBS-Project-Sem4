-- Create database
CREATE DATABASE IF NOT EXISTS AirlineReservationSystem;
USE AirlineReservationSystem;

-- Users table
CREATE TABLE IF NOT EXISTS Users (
    Username VARCHAR(50) PRIMARY KEY,
    Password VARCHAR(255) NOT NULL,
    Role ENUM('passenger', 'staff') NOT NULL,
    Display_Name VARCHAR(100) NOT NULL
);

-- Passenger table
CREATE TABLE IF NOT EXISTS Passenger (
    Passenger_Id VARCHAR(10) PRIMARY KEY,
    First_Name VARCHAR(50) NOT NULL,
    Last_Name VARCHAR(50) NOT NULL,
    Email VARCHAR(100) NOT NULL,
    Phone VARCHAR(20) NOT NULL
);

-- Flight table
CREATE TABLE IF NOT EXISTS Flight (
    Flight_No VARCHAR(20) PRIMARY KEY,
    Origin VARCHAR(50) NOT NULL,
    Destination VARCHAR(50) NOT NULL,
    Departure TIME NOT NULL,
    Arrival TIME NOT NULL,
    Price DECIMAL(10,2) NOT NULL,
    Status VARCHAR(20) NOT NULL
);

-- Ticket table
CREATE TABLE IF NOT EXISTS Ticket (
    Ticket_Number VARCHAR(20) PRIMARY KEY,
    Passenger_Id VARCHAR(10) NOT NULL,
    Flight_No VARCHAR(20) NOT NULL,
    Fare DECIMAL(10,2) NOT NULL,
    Seat_Type VARCHAR(20) NOT NULL,
    FOREIGN KEY (Passenger_Id) REFERENCES Passenger(Passenger_Id),
    FOREIGN KEY (Flight_No) REFERENCES Flight(Flight_No)
);

-- Employee table
CREATE TABLE IF NOT EXISTS Employee (
    Employee_Id VARCHAR(10) PRIMARY KEY,
    Name VARCHAR(100) NOT NULL,
    Position VARCHAR(50) NOT NULL,
    Salary DECIMAL(10,2) NOT NULL
);

-- Insert sample users (password should be hashed in production)
INSERT INTO Users (Username, Password, Role, Display_Name) VALUES
('passenger', 'pass123', 'passenger', 'Aarav Sharma'),
('staff', 'staff123', 'staff', 'Admin Staff');

-- Insert sample passengers
INSERT INTO Passenger (Passenger_Id, First_Name, Last_Name, Email, Phone) VALUES
('P001', 'Aarav', 'Sharma', 'aarav.sharma@email.com', '9876543210'),
('P002', 'Priya', 'Patel', 'priya.patel@email.com', '9876543211'),
('P003', 'Rohan', 'Gupta', 'rohan.gupta@email.com', '9876543212');

-- Insert sample flights
INSERT INTO Flight (Flight_No, Origin, Destination, Departure, Arrival, Price, Status) VALUES
('AI-302', 'Delhi', 'Mumbai', '06:30:00', '08:45:00', 5500, 'On Time'),
('6E-178', 'Bangalore', 'Chennai', '09:15:00', '10:30:00', 3200, 'On Time');

-- Insert sample tickets
INSERT INTO Ticket (Ticket_Number, Passenger_Id, Flight_No, Fare, Seat_Type) VALUES
('TK1001', 'P001', 'AI-302', 5500, 'Economy'),
('TK1002', 'P002', '6E-178', 3200, 'Economy');

-- Insert sample employees
INSERT INTO Employee (Employee_Id, Name, Position, Salary) VALUES
('S001', 'Captain Arjun Mehta', 'Pilot', 250000),
('S002', 'Deepak Verma', 'Ground-Staff', 35000);
