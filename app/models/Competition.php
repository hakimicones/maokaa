<?php
// app/models/Competition.php

class Competition {
    private $pdo;
    private $table = 'competitions';

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAll($limit = null, $offset = 0) {
        $sql = "SELECT * FROM {$this->table} WHERE status = 'published'
                ORDER BY date_debut ASC, id ASC";
        if ($limit) {
            $sql .= " LIMIT " . (int)$limit . " OFFSET " . (int)$offset;
        }
        return $this->pdo->query($sql)->fetchAll();
    }

    public function getAllAdmin() {
        $sql = "SELECT * FROM {$this->table} ORDER BY date_debut ASC, id ASC";
        return $this->pdo->query($sql)->fetchAll();
    }

    // Compétitions à venir (date_fin >= aujourd'hui, ou date_debut >= aujourd'hui)
    public function getUpcoming($limit = 6) {
        $sql = "SELECT * FROM {$this->table} WHERE status = 'published'
                AND (date_fin >= CURDATE() OR date_debut >= CURDATE())
                ORDER BY date_debut ASC LIMIT " . (int)$limit;
        return $this->pdo->query($sql)->fetchAll();
    }

    public function getByType($type, $limit = 20) {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM {$this->table} WHERE status = 'published' AND type = ?
             ORDER BY date_debut ASC LIMIT " . (int)$limit
        );
        $stmt->execute([$type]);
        return $stmt->fetchAll();
    }

    public function getTypes() {
        $sql = "SELECT DISTINCT type FROM {$this->table} WHERE type IS NOT NULL AND type <> ''
                ORDER BY type ASC";
        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_COLUMN);
    }

    public function getById($id) {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM {$this->table} WHERE id = ? AND status = 'published'"
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    // Sans filtre de statut (usage admin : édition des brouillons).
    public function getByIdAdmin($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $stmt->execute([(int)$id]);
        return $stmt->fetch();
    }

    public function getBySlug($slug) {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM {$this->table} WHERE slug = ? AND status = 'published'"
        );
        $stmt->execute([$slug]);
        return $stmt->fetch();
    }

    public function create($data) {
        $slug = $this->generateSlug($data['title']);
        $stmt = $this->pdo->prepare(
            "INSERT INTO {$this->table} (title, slug, content, excerpt, type, lieu, date_debut, date_fin, image, status, author_id)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        return $stmt->execute([
            $data['title'],
            $slug,
            $data['content'] ?? '',
            $data['excerpt'] ?? '',
            $data['type'] ?? null,
            $data['lieu'] ?? null,
            $data['date_debut'] ?? null,
            $data['date_fin'] ?? null,
            $data['image'] ?? null,
            $data['status'] ?? 'draft',
            $data['author_id'] ?? null
        ]);
    }

    public function update($id, $data) {
        $stmt = $this->pdo->prepare(
            "UPDATE {$this->table} SET title = ?, content = ?, excerpt = ?, type = ?,
             lieu = ?, date_debut = ?, date_fin = ?, image = ?, status = ? WHERE id = ?"
        );
        return $stmt->execute([
            $data['title'],
            $data['content'] ?? '',
            $data['excerpt'] ?? '',
            $data['type'] ?? null,
            $data['lieu'] ?? null,
            $data['date_debut'] ?? null,
            $data['date_fin'] ?? null,
            $data['image'] ?? null,
            $data['status'] ?? 'draft',
            $id
        ]);
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM {$this->table} WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function count($published = true) {
        $sql = "SELECT COUNT(*) as total FROM {$this->table}";
        if ($published) {
            $sql .= " WHERE status = 'published'";
        }
        $result = $this->pdo->query($sql)->fetch();
        return $result['total'] ?? 0;
    }

    private function generateSlug($text) {
        $text = preg_replace('~[^\pL\d]+~u', '-', $text);
        $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
        $text = preg_replace('~[^-\w]+~', '', $text);
        $text = preg_replace('~-+~', '-', $text);
        $text = trim($text, '-');
        return strtolower($text);
    }
}
