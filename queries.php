<?php
function createUser(PDO $pdo, string $name, string $email, string $passwordHash): int
{
    $sql = "INSERT INTO users (name, email, password_hash) VALUES (:name, :email, :hash)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':name' => $name, ':email' => $email, ':hash' => $passwordHash]);
    return (int)$pdo->lastInsertId();
}

function findUserByEmail(PDO $pdo, string $email): ?array
{
    $sql = "SELECT * FROM users WHERE email = :email LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    return $user ?: null;
}

function getPublishedEvents(PDO $pdo): array
{
    $sql = "SELECT e.*, u.name AS author_name
            FROM events e
            JOIN users u ON e.user_id = u.id
            WHERE e.is_published = 1
            ORDER BY e.event_date ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getAllEvents(PDO $pdo): array
{
    $sql = "SELECT e.*, u.name AS author_name
            FROM events e
            JOIN users u ON e.user_id = u.id
            ORDER BY e.event_date ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getEventById(PDO $pdo, int $id): ?array
{
    $sql = "SELECT * FROM events WHERE id = :id LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);
    $event = $stmt->fetch(PDO::FETCH_ASSOC);
    return $event ?: null;
}

function createEvent(PDO $pdo, int $userId, string $title, string $description, string $date): int
{
    $sql = "INSERT INTO events (user_id, title, description, event_date)
            VALUES (:user_id, :title, :description, :event_date)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':user_id' => $userId,
        ':title' => $title,
        ':description' => $description,
        ':event_date' => $date,
    ]);
    return (int)$pdo->lastInsertId();
}

function updateEvent(PDO $pdo, int $id, int $userId, string $title, string $description, string $date): void
{
    $sql = "UPDATE events
            SET title = :title, description = :description, event_date = :event_date
            WHERE id = :id AND user_id = :user_id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':id' => $id,
        ':user_id' => $userId,
        ':title' => $title,
        ':description' => $description,
        ':event_date' => $date,
    ]);
}

function deleteEvent(PDO $pdo, int $id, int $userId): void
{
    $sql = "DELETE FROM events WHERE id = :id AND user_id = :user_id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id, ':user_id' => $userId]);
}

function togglePublish(PDO $pdo, int $id, int $userId): void
{
    $sql = "UPDATE events
            SET is_published = NOT is_published
            WHERE id = :id AND user_id = :user_id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id, ':user_id' => $userId]);
}