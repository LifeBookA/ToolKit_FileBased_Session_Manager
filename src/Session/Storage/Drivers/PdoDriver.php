<?php

namespace Toolkit\Session\Storage\Drivers;

use Toolkit\Session\Contracts\StorageDriverInterface;
use Toolkit\Session\Exceptions\SessionException;
use PDO;

/**
 * Class PdoDriver
 *
 * Database storage driver using PDO.
 * Requires a database table for sessions.
 *
 * @package Toolkit\Session\Storage\Drivers
 */
class PdoDriver implements StorageDriverInterface
{
    private PDO $pdo;
    private string $table;
    private string $idColumn;
    private string $dataColumn;
    private string $expiryColumn;

    /**
     * Constructor.
     *
     * @param PDO $pdo PDO instance
     * @param string $table Table name
     * @param string $idColumn ID column name
     * @param string $dataColumn Data column name
     * @param string $expiryColumn Expiry column name
     */
    public function __construct(
        PDO $pdo,
        string $table = 'sessions',
        string $idColumn = 'session_id',
        string $dataColumn = 'session_data',
        string $expiryColumn = 'expires_at'
    ) {
        $this->pdo = $pdo;
        $this->table = $table;
        $this->idColumn = $idColumn;
        $this->dataColumn = $dataColumn;
        $this->expiryColumn = $expiryColumn;
    }

    /**
     * Read session data.
     */
    public function read(string $sessionId): ?array
    {
        $stmt = $this->pdo->prepare(
            "SELECT {$this->dataColumn} FROM {$this->table} WHERE {$this->idColumn} = :id AND {$this->expiryColumn} > :now"
        );
        $stmt->execute([
            ':id' => $sessionId,
            ':now' => time()
        ]);

        $data = $stmt->fetchColumn();
        if ($data === false) {
            return null;
        }

        return json_decode($data, true);
    }

    /**
     * Write session data.
     */
    public function write(string $sessionId, array $data): void
    {
        $ttl = $data['metadata']['ttl'] ?? 3600;
        $expiresAt = time() + $ttl;
        $encoded = json_encode($data);

        $stmt = $this->pdo->prepare(
            "INSERT INTO {$this->table} ({$this->idColumn}, {$this->dataColumn}, {$this->expiryColumn}) 
             VALUES (:id, :data, :expiry)
             ON DUPLICATE KEY UPDATE {$this->dataColumn} = :data, {$this->expiryColumn} = :expiry"
        );

        $stmt->execute([
            ':id' => $sessionId,
            ':data' => $encoded,
            ':expiry' => $expiresAt
        ]);
    }

    /**
     * Delete a session.
     */
    public function delete(string $sessionId): bool
    {
        $stmt = $this->pdo->prepare(
            "DELETE FROM {$this->table} WHERE {$this->idColumn} = :id"
        );
        return $stmt->execute([':id' => $sessionId]);
    }

    /**
     * Check if session exists.
     */
    public function exists(string $sessionId): bool
    {
        $stmt = $this->pdo->prepare(
            "SELECT COUNT(*) FROM {$this->table} WHERE {$this->idColumn} = :id AND {$this->expiryColumn} > :now"
        );
        $stmt->execute([
            ':id' => $sessionId,
            ':now' => time()
        ]);
        return (int)$stmt->fetchColumn() > 0;
    }

    /**
     * Get all session IDs.
     */
    public function keys(): array
    {
        $stmt = $this->pdo->query(
            "SELECT {$this->idColumn} FROM {$this->table} WHERE {$this->expiryColumn} > " . time()
        );
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    /**
     * Flush all sessions.
     */
    public function flush(): void
    {
        $this->pdo->exec("TRUNCATE TABLE {$this->table}");
    }
}
