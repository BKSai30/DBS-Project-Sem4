-- Run this SQL in Supabase SQL Editor

-- Users table
CREATE TABLE IF NOT EXISTS users (
    username VARCHAR(50) PRIMARY KEY,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL CHECK (role IN ('passenger', 'staff')),
    display_name VARCHAR(100) NOT NULL
);

-- Passenger table
CREATE TABLE IF NOT EXISTS passenger (
    passenger_id VARCHAR(10) PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL
);

-- Flight table
CREATE TABLE IF NOT EXISTS flight (
    flight_no VARCHAR(20) PRIMARY KEY,
    origin VARCHAR(50) NOT NULL,
    destination VARCHAR(50) NOT NULL,
    departure TIME NOT NULL,
    arrival TIME NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    status VARCHAR(20) NOT NULL
);

-- Ticket table
CREATE TABLE IF NOT EXISTS ticket (
    ticket_number VARCHAR(20) PRIMARY KEY,
    passenger_id VARCHAR(10) NOT NULL REFERENCES passenger(passenger_id),
    flight_no VARCHAR(20) NOT NULL REFERENCES flight(flight_no),
    fare DECIMAL(10,2) NOT NULL,
    seat_type VARCHAR(20) NOT NULL
);

-- Employee table
CREATE TABLE IF NOT EXISTS employee (
    employee_id VARCHAR(10) PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    position VARCHAR(50) NOT NULL,
    salary DECIMAL(10,2) NOT NULL
);

-- Enable RLS (Row Level Security) - optional
ALTER TABLE users ENABLE ROW LEVEL SECURITY;
ALTER TABLE passenger ENABLE ROW LEVEL SECURITY;
ALTER TABLE flight ENABLE ROW LEVEL SECURITY;
ALTER TABLE ticket ENABLE ROW LEVEL SECURITY;
ALTER TABLE employee ENABLE ROW LEVEL SECURITY;

-- Insert sample users
INSERT INTO users (username, password, role, display_name) VALUES
('passenger', 'pass123', 'passenger', 'Aarav Sharma'),
('staff', 'staff123', 'staff', 'Admin Staff')
ON CONFLICT (username) DO NOTHING;

-- Insert sample passengers
INSERT INTO passenger (passenger_id, first_name, last_name, email, phone) VALUES
('P001', 'Aarav', 'Sharma', 'aarav.sharma@email.com', '9876543210'),
('P002', 'Priya', 'Patel', 'priya.patel@email.com', '9876543211'),
('P003', 'Rohan', 'Gupta', 'rohan.gupta@email.com', '9876543212')
ON CONFLICT (passenger_id) DO NOTHING;

-- Insert sample flights
INSERT INTO flight (flight_no, origin, destination, departure, arrival, price, status) VALUES
('AI-302', 'Delhi', 'Mumbai', '06:30:00', '08:45:00', 5500, 'On Time'),
('6E-178', 'Bangalore', 'Chennai', '09:15:00', '10:30:00', 3200, 'On Time')
ON CONFLICT (flight_no) DO NOTHING;

-- Insert sample tickets
INSERT INTO ticket (ticket_number, passenger_id, flight_no, fare, seat_type) VALUES
('TK1001', 'P001', 'AI-302', 5500, 'Economy'),
('TK1002', 'P002', '6E-178', 3200, 'Economy')
ON CONFLICT (ticket_number) DO NOTHING;

-- Insert sample employees
INSERT INTO employee (employee_id, name, position, salary) VALUES
('S001', 'Captain Arjun Mehta', 'Pilot', 250000),
('S002', 'Deepak Verma', 'Ground-Staff', 35000)
ON CONFLICT (employee_id) DO NOTHING;
