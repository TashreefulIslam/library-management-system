-- Create the Database
CREATE DATABASE LibraryDB1;
USE LibraryDB1;
-- Create admin table
CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    password VARCHAR(255)
);
-- Create Users Table (Library Members)
CREATE TABLE Users (
    UserID INT PRIMARY KEY AUTO_INCREMENT,
    FullName VARCHAR(100) NOT NULL,
    Email VARCHAR(100) UNIQUE NOT NULL,
    Phone VARCHAR(15),
    Address TEXT,
    DateOfBirth DATE,
    RegistrationDate TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

ALTER TABLE Users ADD PasswordHash VARCHAR(255) AFTER RegistrationDate;

-- Create Books Table
CREATE TABLE Books (
    BookID INT PRIMARY KEY AUTO_INCREMENT,
    Title VARCHAR(255) NOT NULL,
    ISBN VARCHAR(20) UNIQUE NOT NULL,
    Publisher VARCHAR(100),
    PublicationYear INT,  -- Added missing column
    TotalCopies INT DEFAULT 1,
    AvailableCopies INT DEFAULT 1,
    ShelfLocation VARCHAR(50)
);

-- Create Authors Table
CREATE TABLE Authors (
    AuthorID INT PRIMARY KEY AUTO_INCREMENT,
    Name VARCHAR(100) NOT NULL,
    BirthYear INT
);

-- Create BookAuthors Table (Many-to-Many Relationship)
CREATE TABLE BookAuthors (
    BookID INT,
    AuthorID INT,
    PRIMARY KEY (BookID, AuthorID),
    FOREIGN KEY (BookID) REFERENCES Books(BookID) ON DELETE CASCADE,
    FOREIGN KEY (AuthorID) REFERENCES Authors(AuthorID) ON DELETE CASCADE
);

-- Create Categories Table
CREATE TABLE Categories (
    CategoryID INT PRIMARY KEY AUTO_INCREMENT,
    CategoryName VARCHAR(100) UNIQUE NOT NULL
);

-- Create BookCategory Table (Many-to-Many Relationship)
CREATE TABLE BookCategory (
    BookID INT,
    CategoryID INT,
    PRIMARY KEY (BookID, CategoryID),
    FOREIGN KEY (BookID) REFERENCES Books(BookID) ON DELETE CASCADE,
    FOREIGN KEY (CategoryID) REFERENCES Categories(CategoryID) ON DELETE CASCADE
);

-- Create Loans Table (Book Borrowing Records)
CREATE TABLE Loans (
    LoanID INT PRIMARY KEY AUTO_INCREMENT,
    UserID INT,
    BookID INT,
    LoanDate TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    DueDate DATE NOT NULL,
    ReturnDate DATE DEFAULT NULL,
    Status ENUM('Borrowed', 'Returned', 'Overdue') DEFAULT 'Borrowed',
    FOREIGN KEY (UserID) REFERENCES Users(UserID) ON DELETE CASCADE,
    FOREIGN KEY (BookID) REFERENCES Books(BookID) ON DELETE CASCADE
);

-- Create Reservations Table (Book Reservations)
CREATE TABLE Reservations (
    ReservationID INT PRIMARY KEY AUTO_INCREMENT,
    UserID INT,
    BookID INT,
    ReservationDate TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    Status ENUM('Pending', 'Fulfilled', 'Cancelled') DEFAULT 'Pending',
    FOREIGN KEY (UserID) REFERENCES Users(UserID) ON DELETE CASCADE,
    FOREIGN KEY (BookID) REFERENCES Books(BookID) ON DELETE CASCADE
);

-- Create Payments Table (Fine Payment Records)
CREATE TABLE Payments (
    PaymentID INT PRIMARY KEY AUTO_INCREMENT,
    UserID INT,
    LoanID INT,
    Amount DECIMAL(10,2) NOT NULL CHECK (Amount >= 0),
    PaymentDate TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (UserID) REFERENCES Users(UserID) ON DELETE CASCADE,
    FOREIGN KEY (LoanID) REFERENCES Loans(LoanID) ON DELETE CASCADE
);


-- Insert Users
INSERT INTO Users (FullName, Email, Phone, Address, DateOfBirth, RegistrationDate) VALUES
('John Doe', 'johndoe@example.com', '1234567890', '123 Main St', '1995-06-15', '2023-01-01'),
('Alice Smith', 'alice@example.com', '9876543210', '456 Oak St', '1998-09-22', '2023-02-15'),
('Robert Brown', 'robert@example.com', '5678901234', '789 Pine St', '2000-03-10', '2023-03-10');

-- Insert Books (Fixed missing PublicationYear)
INSERT INTO Books (Title, ISBN, Publisher, PublicationYear, TotalCopies, AvailableCopies, ShelfLocation) VALUES
('The Great Gatsby', '9780743273565', 'Scribner', 1925, 5, 5, 'A1-10'),
('1984', '9780451524935', 'Signet Classics', 1949, 3, 3, 'B2-20'),
('To Kill a Mockingbird', '9780061120084', 'Harper Perennial', 1960, 4, 4, 'C3-30');

-- Insert Authors
INSERT INTO Authors (Name, BirthYear) VALUES
('F. Scott Fitzgerald', 1896),
('George Orwell', 1903),
('Harper Lee', 1926);

-- Insert BookAuthors (Check BookID and AuthorID dynamically)
INSERT INTO BookAuthors (BookID, AuthorID) 
SELECT b.BookID, a.AuthorID 
FROM Books b, Authors a 
WHERE (b.Title = 'The Great Gatsby' AND a.Name = 'F. Scott Fitzgerald') 
   OR (b.Title = '1984' AND a.Name = 'George Orwell') 
   OR (b.Title = 'To Kill a Mockingbird' AND a.Name = 'Harper Lee');

-- Insert Categories
INSERT INTO Categories (CategoryName) VALUES
('Classic Literature'),
('Dystopian'),
('Historical Fiction');

-- Insert BookCategory (Check BookID and CategoryID dynamically)
INSERT INTO BookCategory (BookID, CategoryID) 
SELECT b.BookID, c.CategoryID 
FROM Books b, Categories c 
WHERE (b.Title = 'The Great Gatsby' AND c.CategoryName = 'Classic Literature') 
   OR (b.Title = '1984' AND c.CategoryName = 'Dystopian') 
   OR (b.Title = 'To Kill a Mockingbird' AND c.CategoryName = 'Historical Fiction');

-- Insert Loans
INSERT INTO Loans (UserID, BookID, LoanDate, DueDate, ReturnDate, Status) VALUES
(1, 1, '2024-01-10', '2024-02-10', NULL, 'Borrowed'),
(2, 2, '2024-01-15', '2024-02-15', '2024-02-14', 'Returned'),
(3, 3, '2024-01-20', '2024-02-20', NULL, 'Borrowed');

-- Ensure correct loan status updates
UPDATE Loans SET Status = 'Returned' WHERE ReturnDate IS NOT NULL;

-- Insert Reservations
INSERT INTO Reservations (UserID, BookID, ReservationDate, Status) VALUES
(1, 3, '2024-02-01', 'Pending'),
(2, 1, '2024-02-05', 'Fulfilled'),
(3, 2, '2024-02-10', 'Cancelled');

-- Ensure LoanID exists before inserting Payments
INSERT INTO Payments (UserID, LoanID, Amount, PaymentDate) 
SELECT 1, LoanID, 5.00, '2024-02-16' FROM Loans WHERE UserID = 1 LIMIT 1;
INSERT INTO Payments (UserID, LoanID, Amount, PaymentDate) 
SELECT 2, LoanID, 10.00, '2024-02-22' FROM Loans WHERE UserID = 2 LIMIT 1;
INSERT INTO Payments (UserID, LoanID, Amount, PaymentDate) 
SELECT 3, LoanID, 0.00, '2024-02-25' FROM Loans WHERE UserID = 3 LIMIT 1;


