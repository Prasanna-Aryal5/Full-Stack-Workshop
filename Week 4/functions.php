<?php
// functions.php - functions only (no HTML, no page output).
// Every page requires connect.php first, then this file.

const RESOURCE_TYPES = ['Document', 'Video', 'Audio'];
const TITLE_MAX      = 100;   // same as Wp_Resource.Title VARCHAR(100)
const FILENAME_MAX   = 150;   // same as Wp_Resource.FileName VARCHAR(150)

/** Escape text before printing it into HTML. */
function e($text) {
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

/** 1 => "1 week", 6 => "6 weeks". */
function formatDuration($weeks) {
    $weeks = (int) $weeks;
    return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

/**
 * Courses with their subject and level (JOIN from Week 3).
 * Searching and filtering happen in SQL, with prepared statements.
 * Column aliases (AS) give the short names the page code uses.
 */
function getCourses(PDO $pdo, ?string $level = null, string $search = '', ?int $limit = null): array {
    $sql = 'SELECT c.CourseID AS id, c.Title AS title, c.Description AS description,
                   c.Image AS image, c.Alt AS alt,
                   s.SubjectName AS subject, l.LevelName AS level, c.LengthWeeks AS length
            FROM Wp_Course c
            INNER JOIN Wp_Subject     s ON c.SubjectID = s.SubjectID
            INNER JOIN Wp_CourseLevel l ON c.LevelID   = l.LevelID';

    $where  = [];
    $params = [];

    if ($level !== null && $level !== '') {
        $where[] = 'l.LevelName = :level';
        $params['level'] = $level;
    }
    if ($search !== '') {
        $where[] = '(c.Title LIKE :search OR c.Description LIKE :search2)';
        $params['search']  = '%' . $search . '%';
        $params['search2'] = '%' . $search . '%';
    }
    if ($where) {
        $sql .= ' WHERE ' . implode(' AND ', $where);
    }
    $sql .= ' ORDER BY c.CourseID';
    if ($limit !== null) {
        $sql .= ' LIMIT ' . (int) $limit;       // whole number only, so it is safe
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

/** Level names that at least one course uses (for the filter buttons). */
function getUsedLevels(PDO $pdo): array {
    $stmt = $pdo->prepare(
        'SELECT DISTINCT l.LevelName
         FROM Wp_CourseLevel l
         INNER JOIN Wp_Course c ON c.LevelID = l.LevelID
         ORDER BY l.LevelID'
    );
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_COLUMN);
}

/** Resources with their course name (INNER JOIN), newest first. */
function getResources(PDO $pdo, ?string $type = null, string $search = ''): array {
    $sql = 'SELECT r.ResourceID, r.Title, r.ResourceType, r.FileName, r.ThumbnailFile,
                   c.Title AS CourseName
            FROM Wp_Resource r
            INNER JOIN Wp_Course c ON r.CourseID = c.CourseID';

    $where  = [];
    $params = [];

    if ($type !== null && $type !== '') {
        $where[] = 'r.ResourceType = :type';
        $params['type'] = $type;
    }
    if ($search !== '') {
        $where[] = '(r.Title LIKE :search OR c.Title LIKE :search2)';
        $params['search']  = '%' . $search . '%';
        $params['search2'] = '%' . $search . '%';
    }
    if ($where) {
        $sql .= ' WHERE ' . implode(' AND ', $where);
    }
    $sql .= ' ORDER BY r.ResourceID DESC';

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

/** One resource by ID, or false if it does not exist. */
function getResource(PDO $pdo, int $id) {
    $stmt = $pdo->prepare(
        'SELECT ResourceID, Title, ResourceType, FileName, CourseID, ThumbnailFile
         FROM Wp_Resource WHERE ResourceID = :id'
    );
    $stmt->execute(['id' => $id]);
    return $stmt->fetch();
}

/** All courses for the dropdown in the add/edit form. */
function getCourseOptions(PDO $pdo): array {
    $stmt = $pdo->prepare('SELECT CourseID, Title AS CourseName FROM Wp_Course ORDER BY Title');
    $stmt->execute();
    return $stmt->fetchAll();
}

/**
 * Validate the add/edit form on the SERVER.
 * Returns [list of error messages, cleaned values].
 */
function validateResourceForm(PDO $pdo, array $post): array {
    $errors = [];

    $title    = trim($post['title'] ?? '');
    $type     = $post['type'] ?? '';
    $fileName = trim($post['file_name'] ?? '');
    $courseId = filter_var($post['course_id'] ?? '', FILTER_VALIDATE_INT);

    if ($title === '' || mb_strlen($title) > TITLE_MAX) {
        $errors[] = 'Title is required and must be at most ' . TITLE_MAX . ' characters.';
    }

    if (!in_array($type, RESOURCE_TYPES, true)) {
        $errors[] = 'Please choose a type: ' . implode(', ', RESOURCE_TYPES) . '.';
    }

    if ($fileName === '' || mb_strlen($fileName) > FILENAME_MAX) {
        $errors[] = 'File name is required and must be at most ' . FILENAME_MAX . ' characters.';
    } elseif (!preg_match('~^[A-Za-z0-9_./-]+$~', $fileName) || str_contains($fileName, '..') || $fileName[0] === '/') {
        // only a simple relative path, e.g. materials/notes.pdf
        $errors[] = 'File name may only use letters, numbers, / . _ - (for example materials/notes.pdf).';
    }

    if ($courseId === false || $courseId < 1) {
        $errors[] = 'Please choose a valid course.';
    } else {
        $check = $pdo->prepare('SELECT COUNT(*) FROM Wp_Course WHERE CourseID = :id');
        $check->execute(['id' => $courseId]);
        if (!$check->fetchColumn()) {
            $errors[] = 'Please choose an existing course.';
        }
    }

    return [$errors, [
        'title'     => $title,
        'type'      => $type,
        'file_name' => $fileName,
        'course_id' => $courseId === false ? 0 : $courseId,
    ]];
}
