-- LearnHub Week 3 - 03_queries.sql
-- SELECT, INNER JOIN, LEFT JOIN, VIEW, GROUP BY, CTE (run one at a time)

SELECT * FROM Wp_Subject;
SELECT * FROM Wp_CourseLevel;
SELECT * FROM Wp_Course;
SELECT * FROM Wp_Resource;

SELECT c.Title AS CourseName, r.Title AS ResourceTitle, r.ResourceType
FROM Wp_Resource r
INNER JOIN Wp_Course c ON r.CourseID = c.CourseID
ORDER BY c.Title, r.Title;

SELECT c.Title, s.SubjectName, l.LevelName, c.LengthWeeks
FROM Wp_Course c
INNER JOIN Wp_Subject     s ON c.SubjectID = s.SubjectID
INNER JOIN Wp_CourseLevel l ON c.LevelID   = l.LevelID
ORDER BY c.Title;

SELECT c.Title AS CourseName, r.Title AS ResourceTitle, r.ResourceType
FROM Wp_Course c
LEFT JOIN Wp_Resource r ON c.CourseID = r.CourseID
ORDER BY c.Title, r.Title;

SELECT c.Title AS CourseWithoutResources
FROM Wp_Course c
LEFT JOIN Wp_Resource r ON c.CourseID = r.CourseID
WHERE r.ResourceID IS NULL;

CREATE VIEW Wp_course_resources AS
SELECT c.Title AS CourseName,
       s.SubjectName,
       r.Title AS ResourceTitle,
       r.ResourceType
FROM Wp_Course c
INNER JOIN Wp_Subject  s ON c.SubjectID = s.SubjectID
INNER JOIN Wp_Resource r ON c.CourseID  = r.CourseID;

SELECT * FROM Wp_course_resources;

SELECT c.Title AS CourseName, COUNT(r.ResourceID) AS ResourceCount
FROM Wp_Course c
LEFT JOIN Wp_Resource r ON c.CourseID = r.CourseID
GROUP BY c.CourseID, c.Title
ORDER BY ResourceCount DESC, c.Title;

WITH ResourceCounts AS (
    SELECT CourseID, COUNT(*) AS ResourceCount
    FROM Wp_Resource
    GROUP BY CourseID
)
SELECT c.Title AS CourseName, rc.ResourceCount
FROM ResourceCounts rc
INNER JOIN Wp_Course c ON rc.CourseID = c.CourseID
WHERE rc.ResourceCount > 1
ORDER BY rc.ResourceCount DESC;
