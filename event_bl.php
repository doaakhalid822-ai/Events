<?php
require_once __DIR__ . '/event_dalnew.php';
class EventBL
{
    private EventDAL $dal;
    public function __construct(PDO $db) { $this->dal = new EventDAL($db); }
    public function getEvents(): array { return $this->dal->getEvents(); }
    private function validate(array $data): array {
        $result = [];
        foreach (['title' => 100, 'city' => 50, 'price' => 10, 'image' => 255, 'description' => 10000, 'full_location' => 255, 'event_date' => 100, 'event_time' => 100] as $field => $max) {
            if (!isset($data[$field]) || !is_scalar($data[$field])) throw new InvalidArgumentException('All event fields are required.');
            $value = trim((string) $data[$field]);
            if ($value === '' || strlen($value) > $max) throw new InvalidArgumentException('Invalid or oversized field: ' . $field);
            $result[] = $value;
        }
        // Prices are whole SAR, matching the original database schema.
        if (filter_var($result[2], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 1000000]]) === false) throw new InvalidArgumentException('Price must be a whole SAR amount from 0 to 1,000,000.');
        if (!preg_match('~\Aassets/[a-zA-Z0-9_/-]+\.(?:png|jpe?g|webp)\z~i', $result[3]) || !is_file(__DIR__ . '/' . $result[3])) throw new InvalidArgumentException('Choose an existing image inside assets/.');
        return $result;
    }
    public function addEvent(array $data): bool { return $this->dal->addEvent($this->validate($data)); }
    public function updateEvent(int $id, array $data): bool { return $this->dal->updateEvent($id, $this->validate($data)); }
    public function deleteEvent(int $id): bool { return $this->dal->deleteEvent($id); }
}
