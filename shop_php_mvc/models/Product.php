<?php
class Product
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getCategories(): array
    {
        $stmt = $this->pdo->query("SELECT id, name FROM categories ORDER BY id ASC");
        return $stmt->fetchAll();
    }

    public function getAll(?int $categoryId = null): array
    {
        $sql = "SELECT products.id, products.name, products.price,
                       products.quantity, categories.name AS category_name
                FROM products
                INNER JOIN categories ON products.category_id = categories.id";
        if ($categoryId !== null && $categoryId > 0) {
            $sql .= " WHERE products.category_id = :category_id";
        }
        $sql .= " ORDER BY products.id DESC";

        $stmt = $this->pdo->prepare($sql);
        if ($categoryId !== null && $categoryId > 0) {
            $stmt->bindValue(':category_id', $categoryId, PDO::PARAM_INT);
        }
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function create(string $name, float $price, int $quantity, int $categoryId): bool
    {
        $sql = "INSERT INTO products (name, price, quantity, category_id)
                VALUES (:name, :price, :quantity, :category_id)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':name' => $name,
            ':price' => $price,
            ':quantity' => $quantity,
            ':category_id' => $categoryId
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare("DELETE FROM products WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    public function categoryExists(int $id): bool
    {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM categories WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return (int)$stmt->fetchColumn() > 0;
    }
}
