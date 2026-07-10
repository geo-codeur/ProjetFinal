<?php
require_once 'php_connect.php';

function getPopularSearches(): array {
    return ['Victor Hugo', 'Gustave Flaubert', 'Roman réaliste', 'Émile Zola'];
}

function getBooks(PDO $pdo, string $query = ''): array {
    if (trim($query) === '') {
        return [];
    }

    $sql = 'SELECT * FROM livres WHERE titre LIKE :q OR auteur LIKE :q OR genre LIKE :q ORDER BY id ASC';
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['q' => '%' . $query . '%']);

    return $stmt->fetchAll();
}

function getBookById(PDO $pdo, int $id): ?array {
    $stmt = $pdo->prepare('SELECT * FROM livres WHERE id = ?');
    $stmt->execute([$id]);
    $book = $stmt->fetch();

    return $book ?: null;
}

function getWishlistBooks(PDO $pdo, int $userId): array {
    $stmt = $pdo->prepare(
        'SELECT b.*
         FROM liste_lecture w
         JOIN livres b ON b.id = w.livre_id
         WHERE w.lecteur_id = ?
         ORDER BY w.date_creation DESC'
    );
    $stmt->execute([$userId]);

    return $stmt->fetchAll();
}

function isBookInWishlist(PDO $pdo, int $userId, int $bookId): bool {
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM liste_lecture WHERE lecteur_id = ? AND livre_id = ?');
    $stmt->execute([$userId, $bookId]);
    return (int)$stmt->fetchColumn() > 0;
}

function addBookToWishlist(PDO $pdo, int $userId, int $bookId): void {
    $stmt = $pdo->prepare('INSERT IGNORE INTO liste_lecture (lecteur_id, livre_id) VALUES (?, ?)');
    $stmt->execute([$userId, $bookId]);
}

function removeBookFromWishlist(PDO $pdo, int $userId, int $bookId): void {
    $stmt = $pdo->prepare('DELETE FROM liste_lecture WHERE lecteur_id = ? AND livre_id = ?');
    $stmt->execute([$userId, $bookId]);
}
