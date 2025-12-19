<?php
class Availability {
    private $conn;
    private $table = 'working_hours';

    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Initialize default hours for a new user
     */
    public function initDefaults($user_id) {
        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        $query = "INSERT INTO " . $this->table . " (user_id, day_of_week, start_time, end_time, is_day_off) VALUES (:user_id, :day, '09:00:00', '17:00:00', :is_off)";
        $stmt = $this->conn->prepare($query);

        foreach ($days as $day) {
            $is_off = ($day == 'Saturday' || $day == 'Sunday') ? 1 : 0;
            $stmt->bindParam(':user_id', $user_id);
            $stmt->bindParam(':day', $day);
            $stmt->bindParam(':is_off', $is_off);
            $stmt->execute();
        }
    }

    /**
     * Get working hours
     */
    public function getHours($user_id) {
        $query = "SELECT * FROM " . $this->table . " WHERE user_id = :user_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (count($result) == 0) {
            $this->initDefaults($user_id);
            return $this->getHours($user_id);
        }

        return $result;
    }

    /**
     * Update working hours
     */
    public function update($user_id, $data) {
        $query = "UPDATE " . $this->table . " SET start_time = :start, end_time = :end, is_day_off = :is_off WHERE user_id = :user_id AND day_of_week = :day";
        $stmt = $this->conn->prepare($query);

        foreach ($data['days'] as $day => $values) {
            $is_off = isset($values['is_off']) ? 1 : 0;
            $start = $values['start'];
            $end = $values['end'];

            $stmt->bindParam(':start', $start);
            $stmt->bindParam(':end', $end);
            $stmt->bindParam(':is_off', $is_off);
            $stmt->bindParam(':user_id', $user_id);
            $stmt->bindParam(':day', $day);
            $stmt->execute();
        }
        
        return ['status' => true, 'message' => 'Availability updated.'];
    }
}
