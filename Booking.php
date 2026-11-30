<?php
class Booking {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function addBooking($userId, $eventId, $quantity, $totalPrice) {
        $sql = "INSERT INTO bookings (user_id, event_id, quantity, total_price)
                VALUES (:user_id, :event_id, :quantity, :total_price)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindParam(':event_id', $eventId, PDO::PARAM_INT);
        $stmt->bindParam(':quantity', $quantity, PDO::PARAM_INT);
        $stmt->bindParam(':total_price', $totalPrice, PDO::PARAM_INT);

        if ($stmt->execute()) {
            return $this->conn->lastInsertId();
        }

        return false;
    }

    public function getBookingById($bookingId) {
        $sql = "SELECT
                    bookings.id,
                    bookings.user_id,
                    bookings.quantity,
                    bookings.total_price,
                    bookings.booking_date,
                    events.title AS event_title,
                    users.name AS user_name
                FROM bookings
                INNER JOIN events ON bookings.event_id = events.id
                INNER JOIN users ON bookings.user_id = users.id
                WHERE bookings.id = :booking_id
                LIMIT 1";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':booking_id', $bookingId, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>
