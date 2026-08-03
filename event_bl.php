<?php
require_once 'event_dalnew.php';

class EventBL {

    private $eventDAL;

    public function __construct($db) {
        $this->eventDAL = new EventDAL($db);
    }

    // ✅ READ
    public function getEvents() {
        return $this->eventDAL->getEvents();
    }

    // ✅ INSERT + VALIDATION
    public function addEvent($data) {

        // 🔴 Validation
        if (empty($data['title']) || empty($data['city']) || empty($data['price'])) {
            return "All required fields must be filled";
        }

        if (!is_numeric($data['price'])) {
            return "Price must be a number";
        }

        if ($data['price'] < 0) {
            return "Price cannot be negative";
        }

        // ✅ إذا كل شيء صحيح
        return $this->eventDAL->addEvent(
            $data['title'],
            $data['city'],
            $data['price'],
            $data['image'],
            $data['description'],
            $data['full_location'],
            $data['event_date'],
            $data['event_time']
        );
    }

 public function updateEvent($data) {
    if (empty($data['id'])) {
        return "Event ID is required";
    }

    if (empty($data['title']) || empty($data['city']) || empty($data['price'])) {
        return "All required fields must be filled";
    }

    if (!is_numeric($data['price'])) {
        return "Price must be a number";
    }

    if ($data['price'] < 0) {
        return "Price cannot be negative";
    }

    return $this->eventDAL->updateEvent(
        $data['id'],
        $data['title'],
        $data['city'],
        $data['price'],
        $data['image'],
        $data['description'],
        $data['full_location'],
        $data['event_date'],
        $data['event_time']
    );
}

public function deleteEvent($id) {
    if (empty($id)) {
        return "Event ID is required";
    }

    return $this->eventDAL->deleteEvent($id);
}
}
?>