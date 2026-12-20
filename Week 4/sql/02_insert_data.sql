-- LearnHub Week 3 - 02_insert_data.sql
-- INSERT sample data (run after 01_schema.sql)

INSERT INTO Wp_Subject (SubjectID, SubjectName) VALUES
(1, 'Technology'),
(2, 'Language'),
(3, 'Science'),
(4, 'Skills');

INSERT INTO Wp_CourseLevel (LevelID, LevelName) VALUES
(1, 'Beginner'),
(2, 'Intermediate'),
(3, 'Advanced');

INSERT INTO Wp_Course (CourseID, Title, Description, Image, Alt, SubjectID, LevelID, LengthWeeks) VALUES
(1, 'Web Design',       'Learn HTML and CSS.',                   'https://picsum.photos/id/1/300/200.jpg',  'Laptop on a desk for learning to code', 1, 1, 6),
(2, 'English',          'Improve reading and writing.',          'https://picsum.photos/id/24/300/200.jpg', 'Open book for reading and study',       2, 1, 4),
(3, 'Mathematics',      'Algebra and geometry basics.',          'https://picsum.photos/id/20/300/200.jpg', 'Notebook and pen for taking notes',    3, 2, 8),
(4, 'PHP Fundamentals', 'Arrays, loops and functions in PHP.',   'https://picsum.photos/id/0/300/200.jpg',  'Laptop and coffee on a work desk',     1, 2, 5),
(5, 'Study Skills',     'Plan your time and take better notes.', 'https://picsum.photos/id/60/300/200.jpg', 'Bright workspace set up for studying', 4, 1, 1);

INSERT INTO Wp_Resource (ResourceID, Title, ResourceType, FileName, CourseID) VALUES
(1, 'Web Design Basics',        'Video',    'media/web-design-lesson.mp4',        1),
(2, 'HTML and CSS Cheat Sheet', 'Document', 'materials/html-css-cheatsheet.pdf',  1),
(3, 'Essay Writing Guide',      'Document', 'materials/essay-writing-guide.pdf',  2),
(4, 'Math Formula Sheet',       'Document', 'materials/math-formula-sheet.pdf',   3),
(5, 'Science Notes',            'Document', 'materials/science-notes.pdf',        3),
(6, '5 Study Skills That Work', 'Audio',    'media/study-skills-lesson.mp3',      5);
