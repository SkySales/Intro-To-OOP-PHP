<?php
class Database {
    protected PDO $pdo;
    protected string $table;
    protected array $fillable;

    public function __construct(string $dbFile = __DIR__ . "/database.db") {
        $this->pdo = new PDO("sqlite:" . $dbFile);
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->initSchema();
    }

    protected function initSchema(): void {
        // defined in subclasses if needed
    }

    public function create(array $data): int {
        $fields = array_intersect_key($data, array_flip($this->fillable));
        $cols = implode(",", array_keys($fields));
        $placeholders = implode(",", array_map(fn($f) => ":$f", array_keys($fields)));
        $stmt = $this->pdo->prepare("INSERT INTO {$this->table} ($cols) VALUES ($placeholders)");
        $stmt->execute($fields);
        return (int) $this->pdo->lastInsertId();
    }

    public function all(): array {
        return $this->pdo->query("SELECT * FROM {$this->table}")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find(int $id): ?array {
        $stmt = $this->pdo->prepare("SELECT * FROM {$this->table} WHERE id = :id");
        $stmt->execute([":id" => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function update(int $id, array $data): bool {
        $fields = array_intersect_key($data, array_flip($this->fillable));
        $set = implode(",", array_map(fn($f) => "$f = :$f", array_keys($fields)));
        $stmt = $this->pdo->prepare("UPDATE {$this->table} SET $set WHERE id = :id");
        $fields[":id"] = $id;
        return $stmt->execute($fields);
    }

    public function delete(int $id): bool {
        $stmt = $this->pdo->prepare("DELETE FROM {$this->table} WHERE id = :id");
        return $stmt->execute([":id" => $id]);
    }
}
