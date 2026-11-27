<?php
// app/models/Gallery.php

class Gallery {
    private $pdo;
    private $table = 'galeries';
    private $imagesTable = 'galerie_images';

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /* ---------- Albums ---------- */

    public function getAll() {
        $sql = "SELECT g.*, (SELECT COUNT(*) FROM {$this->imagesTable} gi WHERE gi.galerie_id = g.id) AS nb_images
                FROM {$this->table} g
                ORDER BY g.position ASC, g.id ASC";
        return $this->pdo->query($sql)->fetchAll();
    }

    public function getActive() {
        $sql = "SELECT g.*, (SELECT COUNT(*) FROM {$this->imagesTable} gi WHERE gi.galerie_id = g.id) AS nb_images
                FROM {$this->table} g
                WHERE g.active = 1
                ORDER BY g.position ASC, g.id ASC";
        return $this->pdo->query($sql)->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $stmt->execute([(int)$id]);
        return $stmt->fetch();
    }

    public function getBySlug($slug) {
        $stmt = $this->pdo->prepare("SELECT * FROM {$this->table} WHERE slug = ?");
        $stmt->execute([$slug]);
        return $stmt->fetch();
    }

    public function create($data) {
        $slug = $this->generateSlug($data['title']);

        $stmt = $this->pdo->prepare(
            "INSERT INTO {$this->table} (title, slug, cover_image, position, active) VALUES (?, ?, ?, ?, ?)"
        );
        $ok = $stmt->execute([
            $data['title'],
            $slug,
            $data['cover_image'] ?? null,
            (int)($data['position'] ?? $this->getNextPosition()),
            (int)($data['active'] ?? 1),
        ]);
        return $ok ? (int)$this->pdo->lastInsertId() : false;
    }

    public function update($id, $data) {
        $stmt = $this->pdo->prepare(
            "UPDATE {$this->table} SET title = ?, cover_image = ?, position = ?, active = ? WHERE id = ?"
        );
        return $stmt->execute([
            $data['title'],
            $data['cover_image'] ?? null,
            (int)($data['position'] ?? 0),
            (int)($data['active'] ?? 1),
            (int)$id,
        ]);
    }

    public function delete($id) {
        // Les images sont supprimées par la FK ON DELETE CASCADE
        $stmt = $this->pdo->prepare("DELETE FROM {$this->table} WHERE id = ?");
        return $stmt->execute([(int)$id]);
    }

    private function getNextPosition() {
        return (int)$this->pdo->query("SELECT COALESCE(MAX(position), 0) + 1 FROM {$this->table}")->fetchColumn();
    }

    private function generateSlug($title) {
        $slug = strtolower(trim($title));
        $translit = [
            'à' => 'a', 'â' => 'a', 'ä' => 'a',
            'ç' => 'c',
            'è' => 'e', 'é' => 'e', 'ê' => 'e', 'ë' => 'e',
            'î' => 'i', 'ï' => 'i',
            'ô' => 'o', 'ö' => 'o',
            'ù' => 'u', 'û' => 'u', 'ü' => 'u',
            "\u{2019}" => '', "\u{2013}" => '-', "\u{2014}" => '-',
        ];
        $slug = strtr($slug, $translit);
        $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
        $slug = trim($slug, '-');
        if ($slug === '') $slug = 'galerie';

        // Unicité
        $base = $slug;
        $i = 1;
        while ($this->slugExists($slug)) {
            $slug = $base . '-' . (++$i);
        }
        return $slug;
    }

    private function slugExists($slug) {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM {$this->table} WHERE slug = ?");
        $stmt->execute([$slug]);
        return (int)$stmt->fetchColumn() > 0;
    }

    /* ---------- Images d'un album ---------- */

    public function getImages($galerieId) {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM {$this->imagesTable} WHERE galerie_id = ? ORDER BY position ASC, id ASC"
        );
        $stmt->execute([(int)$galerieId]);
        return $stmt->fetchAll();
    }

    public function addImage($galerieId, $image, $position = 0) {
        $stmt = $this->pdo->prepare(
            "INSERT INTO {$this->imagesTable} (galerie_id, image, position) VALUES (?, ?, ?)"
        );
        return $stmt->execute([(int)$galerieId, $image, (int)$position]);
    }

    public function addImages($galerieId, array $images) {
        $this->pdo->beginTransaction();
        try {
            // position de départ = max actuel
            $q = $this->pdo->prepare("SELECT COALESCE(MAX(position), 0) FROM {$this->imagesTable} WHERE galerie_id = ?");
            $q->execute([(int)$galerieId]);
            $pos = (int)$q->fetchColumn();

            $stmt = $this->pdo->prepare(
                "INSERT INTO {$this->imagesTable} (galerie_id, image, position) VALUES (?, ?, ?)"
            );
            foreach ($images as $img) {
                $stmt->execute([(int)$galerieId, $img, ++$pos]);
            }
            $this->pdo->commit();
            return true;
        } catch (PDOException $e) {
            $this->pdo->rollBack();
            return false;
        }
    }

    public function deleteImage($imageId) {
        $stmt = $this->pdo->prepare("DELETE FROM {$this->imagesTable} WHERE id = ?");
        return $stmt->execute([(int)$imageId]);
    }

    public function setImagePosition($imageId, $position) {
        $stmt = $this->pdo->prepare("UPDATE {$this->imagesTable} SET position = ? WHERE id = ?");
        return $stmt->execute([(int)$position, (int)$imageId]);
    }

    /* ---------- Divers ---------- */

    public function count($activeOnly = false) {
        $sql = "SELECT COUNT(*) FROM {$this->table}";
        if ($activeOnly) $sql .= " WHERE active = 1";
        return (int)$this->pdo->query($sql)->fetchColumn();
    }
}
