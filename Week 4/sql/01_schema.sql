-- LearnHub Week 3 - 01_schema.sql
-- CREATE TABLE statements (run first, inside your own database)

DROP VIEW  IF EXISTS Wp_course_resources;
DROP TABLE IF EXISTS Wp_Resource;
DROP TABLE IF EXISTS Wp_Course;
DROP TABLE IF EXISTS Wp_CourseLevel;
DROP TABLE IF EXISTS Wp_Subject;

CREATE TABLE Wp_Subject (
    SubjectID   INT         NOT NULL AUTO_INCREMENT,
    SubjectName VARCHAR(50) NOT NULL,
    PRIMARY KEY (SubjectID),
    UNIQUE (SubjectName)
) ENGINE = InnoDB;

CREATE TABLE Wp_CourseLevel (
    LevelID   INT         NOT NULL AUTO_INCREMENT,
    LevelName VARCHAR(30) NOT NULL,
    PRIMARY KEY (LevelID),
    UNIQUE (LevelName)
) ENGINE = InnoDB;

CREATE TABLE Wp_Course (
    CourseID    INT          NOT NULL AUTO_INCREMENT,
    Title       VARCHAR(100) NOT NULL,
    Description VARCHAR(255) NOT NULL,
    Image       VARCHAR(255) NOT NULL,
    Alt         VARCHAR(150) NOT NULL,
    SubjectID   INT          NOT NULL,
    LevelID     INT          NOT NULL,
    LengthWeeks INT          NOT NULL,
    PRIMARY KEY (CourseID),
    FOREIGN KEY (SubjectID) REFERENCES Wp_Subject (SubjectID),
    FOREIGN KEY (LevelID)   REFERENCES Wp_CourseLevel (LevelID)
) ENGINE = InnoDB;

CREATE TABLE Wp_Resource (
    ResourceID   INT          NOT NULL AUTO_INCREMENT,
    Title        VARCHAR(100) NOT NULL,
    ResourceType VARCHAR(20)  NOT NULL,
    FileName     VARCHAR(150) NOT NULL,
    CourseID     INT          NOT NULL,
    PRIMARY KEY (ResourceID),
    FOREIGN KEY (CourseID) REFERENCES Wp_Course (CourseID)
) ENGINE = InnoDB;
