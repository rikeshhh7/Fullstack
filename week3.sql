-- Week 3 workshop queries

-- create tables
CREATE TABLE Categories (
    CategoryID INT AUTO_INCREMENT PRIMARY KEY,
    CategoryName VARCHAR(100) NOT NULL
);

CREATE TABLE Courses (
    CourseID INT AUTO_INCREMENT PRIMARY KEY,
    CourseName VARCHAR(100) NOT NULL,
    CourseLevel VARCHAR(20) NOT NULL,
    DurationWeeks INT NOT NULL,
    CategoryID INT NOT NULL,
    FOREIGN KEY (CategoryID) REFERENCES Categories(CategoryID)
);

CREATE TABLE Resources (
    ResourceID INT AUTO_INCREMENT PRIMARY KEY,
    Title VARCHAR(150) NOT NULL,
    ResourceURL VARCHAR(255) NOT NULL,
    CourseID INT NOT NULL,
    FOREIGN KEY (CourseID) REFERENCES Courses(CourseID)
);

-- insert data
INSERT INTO Categories (CategoryName) VALUES
('Web Development'), ('Web Design'), ('Programming');

INSERT INTO Courses (CourseName, CourseLevel, DurationWeeks, CategoryID) VALUES
('HTML', 'Beginner', 6, 1),
('CSS', 'Beginner', 4, 2),
('Programming', 'Intermediate', 5, 3),
('JavaScript', 'Intermediate', 6, 1);

INSERT INTO Resources (Title, ResourceURL, CourseID) VALUES
('W3Schools HTML Tutorial', 'https://www.w3schools.com/html/', 1),
('HTML Cheat Sheet', 'https://www.w3schools.com/html/html_examples.asp', 1),
('W3Schools CSS Tutorial', 'https://www.w3schools.com/css/', 2),
('Python Tutorial', 'https://www.w3schools.com/python/', 3);

-- check data
SELECT * FROM Categories;
SELECT * FROM Courses;
SELECT * FROM Resources;

-- inner join
SELECT r.Title, c.CourseName
FROM Resources r
INNER JOIN Courses c ON r.CourseID = c.CourseID;

-- left join
SELECT c.CourseName, r.Title
FROM Courses c
LEFT JOIN Resources r ON c.CourseID = r.CourseID;

-- view
CREATE VIEW course_resources AS
SELECT c.CourseName, r.Title
FROM Courses c
INNER JOIN Resources r ON c.CourseID = r.CourseID;

SELECT * FROM course_resources;

-- count resources for each course
SELECT c.CourseName, COUNT(r.ResourceID) AS ResourceCount
FROM Courses c
LEFT JOIN Resources r ON r.CourseID = c.CourseID
GROUP BY c.CourseID, c.CourseName;

-- cte
WITH ResourceCounts AS (
    SELECT CourseID, COUNT(*) AS ResourceCount
    FROM Resources
    GROUP BY CourseID
)
SELECT c.CourseName, rc.ResourceCount
FROM Courses c
INNER JOIN ResourceCounts rc ON rc.CourseID = c.CourseID;
