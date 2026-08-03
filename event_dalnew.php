<?php
class EventDAL {

    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getEvents() {
        $result = $this->conn->query("CALL get_events()");
        $events = [];

        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $events[] = $row;
            }
            $result->free();
            while ($this->conn->more_results() && $this->conn->next_result()) {;}
        }

        return $events;
    }

    public function addEvent($title, $city, $price, $image, $description, $full_location, $event_date, $event_time) {
        $stmt = $this->conn->prepare("CALL add_event(?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssisssss", $title, $city, $price, $image, $description, $full_location, $event_date, $event_time);
        $result = $stmt->execute();
        $stmt->close();
        while ($this->conn->more_results() && $this->conn->next_result()) {;}
        return $result;
    }

 public function updateEvent($id, $title, $city, $price, $image, $description, $full_location, $event_date, $event_time) {
    $stmt = $this->conn->prepare("CALL update_event(?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ississsss", $id, $title, $city, $price, $image, $description, $full_location, $event_date, $event_time);
    $result = $stmt->execute();
    $stmt->close();
    while ($this->conn->more_results() && $this->conn->next_result()) {}
    return $result;
}

public function deleteEvent($id) {
    $stmt = $this->conn->prepare("CALL delete_event(?)");
    $stmt->bind_param("i", $id);
    $result = $stmt->execute();
    $stmt->close();
    while ($this->conn->more_results() && $this->conn->next_result()) {}
    return $result;
}
}
?>