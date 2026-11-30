<?php
class EventDAL
{
    public function __construct(private PDO $conn) {}
    public function getEvents(): array {
        $stmt = $this->conn->query('CALL get_events()');
        $events = $stmt->fetchAll();
        $stmt->closeCursor();
        return $events;
    }
    private function call(string $sql, array $params): bool {
        $stmt = $this->conn->prepare($sql);
        $result = $stmt->execute($params);
        $stmt->closeCursor();
        return $result;
    }
    public function addEvent(array $data): bool { return $this->call('CALL add_event(?, ?, ?, ?, ?, ?, ?, ?)', $data); }
    public function updateEvent(int $id, array $data): bool { return $this->call('CALL update_event(?, ?, ?, ?, ?, ?, ?, ?, ?)', array_merge([$id], $data)); }
    public function deleteEvent(int $id): bool { return $this->call('CALL delete_event(?)', [$id]); }
}
