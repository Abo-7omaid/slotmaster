<?php
class Booking {
    private $conn;
    private $table = 'bookings';

    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Get available time slots for a specific date and service
     */
    public function getAvailableSlots($business_id, $date, $duration_minutes) {
        // 1. Get working hours for this day
        $day_of_week = date('l', strtotime($date));
        $query = "SELECT * FROM working_hours WHERE user_id = :uid AND day_of_week = :day LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':uid', $business_id);
        $stmt->bindParam(':day', $day_of_week);
        $stmt->execute();
        $schedule = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$schedule || $schedule['is_day_off']) {
            return []; // Closed today
        }

        // 2. Get existing bookings for this day
        $query = "SELECT start_time, end_time FROM " . $this->table . " 
                  WHERE business_id = :uid AND booking_date = :date AND status != 'cancelled'";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':uid', $business_id);
        $stmt->bindParam(':date', $date);
        $stmt->execute();
        $existing_bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // 3. Generate slots
        $slots = [];
        $start = strtotime($date . ' ' . $schedule['start_time']);
        $end = strtotime($date . ' ' . $schedule['end_time']);
        $duration_sec = $duration_minutes * 60;

        while ($start + $duration_sec <= $end) {
            $slot_start = date('H:i:s', $start);
            $slot_end = date('H:i:s', $start + $duration_sec);
            
            if ($this->isSlotAvailable($slot_start, $slot_end, $existing_bookings)) {
                $slots[] = date('H:i', $start);
            }

            $start += (30 * 60); // Increment by 30 mins (or make this configurable)
        }

        return $slots;
    }

    private function isSlotAvailable($start, $end, $bookings) {
        foreach ($bookings as $booking) {
            // Check for overlap
            if (
                ($start >= $booking['start_time'] && $start < $booking['end_time']) ||
                ($end > $booking['start_time'] && $end <= $booking['end_time']) ||
                ($start <= $booking['start_time'] && $end >= $booking['end_time'])
            ) {
                return false;
            }
        }
        return true;
    }

    /**
     * Create a new booking
     */
    public function create($data) {
        $query = "INSERT INTO " . $this->table . " 
                  (service_id, business_id, customer_name, customer_email, customer_phone, booking_date, start_time, end_time) 
                  VALUES (:sid, :bid, :name, :email, :phone, :date, :start, :end)";
        
        $stmt = $this->conn->prepare($query);

        // Calculate End Time
        // We need to fetch service duration first, but for now let's assume it's passed or calculated before
        // Ideally, we should fetch service duration here to be safe.
        
        $stmt->bindParam(':sid', $data['service_id']);
        $stmt->bindParam(':bid', $data['business_id']);
        $stmt->bindParam(':name', $data['customer_name']);
        $stmt->bindParam(':email', $data['customer_email']);
        $stmt->bindParam(':phone', $data['customer_phone']);
        $stmt->bindParam(':date', $data['date']);
        $stmt->bindParam(':start', $data['start_time']);
        $stmt->bindParam(':end', $data['end_time']);

        if ($stmt->execute()) {
            // Create Notification
            require_once __DIR__ . '/Notification.php';
            $notify = new Notification($this->conn);
            $msg = "New booking: " . $data['customer_name'] . " for " . date('M d, g:i A', strtotime($data['date'] . ' ' . $data['start_time']));
            $notify->create($data['business_id'], $msg, 'booking');

            // Send Email Notification
            // 1. Get Business Owner Email
            $query = "SELECT email FROM users WHERE id = :uid";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':uid', $data['business_id']);
            $stmt->execute();
            $owner = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($owner) {
                $to = $owner['email'];
                $subject = "New Booking: " . $data['customer_name'];
                $message = "You have a new booking!\n\n";
                $message .= "Customer: " . $data['customer_name'] . "\n";
                $message .= "Service: " . $data['service_id'] . "\n"; // Ideally fetch service name
                $message .= "Date: " . $data['date'] . " at " . $data['start_time'] . "\n\n";
                $message .= "Login to your dashboard to view details.";
                $headers = "From: no-reply@slotmaster.com";

                // Send
                $sent = @mail($to, $subject, $message, $headers);

                // Log email for debugging (since localhost often fails to send)
                $log_entry = "[" . date('Y-m-d H:i:s') . "] To: $to | Subject: $subject | Status: " . ($sent ? 'Sent' : 'Failed (Localhost)') . "\n";
                file_put_contents(__DIR__ . '/../../logs/email_log.txt', $log_entry, FILE_APPEND);
            }

            return ['status' => true, 'message' => 'Booking confirmed!'];
        }
        return ['status' => false, 'message' => 'Error creating booking.'];
    }

    /**
     * Get recent bookings for dashboard
     */
    public function getRecent($business_id, $limit = 5) {
        $query = "SELECT b.*, s.name as service_name 
                  FROM " . $this->table . " b 
                  JOIN services s ON b.service_id = s.id 
                  WHERE b.business_id = :uid 
                  ORDER BY b.created_at DESC LIMIT :limit";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':uid', $business_id);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get stats for dashboard
     */
    public function getStats($business_id) {
        // Total Bookings
        $query = "SELECT COUNT(*) as total FROM " . $this->table . " WHERE business_id = :uid";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':uid', $business_id);
        $stmt->execute();
        $total = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

        // Today's Bookings
        $today = date('Y-m-d');
        $query = "SELECT COUNT(*) as total FROM " . $this->table . " WHERE business_id = :uid AND booking_date = :today";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':uid', $business_id);
        $stmt->bindParam(':today', $today);
        $stmt->execute();
        $today_count = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

        // Revenue (Completed only)
        $query = "SELECT SUM(s.price) as total 
                  FROM " . $this->table . " b 
                  JOIN services s ON b.service_id = s.id 
                  WHERE b.business_id = :uid AND b.status = 'completed'";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':uid', $business_id);
        $stmt->execute();
        $revenue = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

        return [
            'total_bookings' => $total,
            'today_bookings' => $today_count,
            'revenue' => $revenue
        ];
    }

    /**
     * Update booking status
     */
    public function updateStatus($booking_id, $status, $business_id) {
        $allowed = ['pending', 'confirmed', 'cancelled', 'completed'];
        if (!in_array($status, $allowed)) {
            return ['status' => false, 'message' => 'Invalid status.'];
        }

        $query = "UPDATE " . $this->table . " SET status = :status WHERE id = :id AND business_id = :uid";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':id', $booking_id);
        $stmt->bindParam(':uid', $business_id);

        if ($stmt->execute()) {
            return ['status' => true, 'message' => 'Status updated.'];
        }
        return ['status' => false, 'message' => 'Error updating status.'];
    }

    /**
     * Get bookings for the last 7 days for Chart
     */
    public function getDailyStats($business_id) {
        $stats = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $query = "SELECT COUNT(*) as count FROM " . $this->table . " 
                      WHERE business_id = :uid AND booking_date = :date";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':uid', $business_id);
            $stmt->bindParam(':date', $date);
            $stmt->execute();
            $count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
            
            $stats[] = [
                'date' => date('M d', strtotime($date)),
                'count' => $count
            ];
        }
        return $stats;
    }

    /**
     * Get unique customers
     */
    public function getCustomers($business_id) {
        $query = "SELECT customer_name, customer_email, customer_phone, 
                  COUNT(*) as total_bookings, 
                  MAX(booking_date) as last_booking 
                  FROM " . $this->table . " 
                  WHERE business_id = :uid 
                  GROUP BY customer_email, customer_name, customer_phone 
                  ORDER BY last_booking DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':uid', $business_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
