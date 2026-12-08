<?php
class Booking {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::getInstance();
    }

    public function calculatePrice($hallId, $date, $durationHours, $services = [], $promocode = null) {
        $stmt = $this->pdo->prepare("SELECT price_per_hour FROM halls WHERE id = ?");
        $stmt->execute([$hallId]);
        $hall = $stmt->fetch();
        if (!$hall) return 0;
        
        $pricePerHour = $hall['price_per_hour'];
        $dayOfWeek = date('N', strtotime($date));

        if ($dayOfWeek >= 6) {
            $pricePerHour *= 1.2;
        }

        $total = $pricePerHour * $durationHours;

        if (!empty($services)) {
            $inQuery = implode(',', array_fill(0, count($services), '?'));
            $stmt = $this->pdo->prepare("SELECT SUM(price) as total_services FROM services WHERE id IN ($inQuery)");
            $stmt->execute($services);
            $servicesSum = $stmt->fetch()['total_services'];
            $total += $servicesSum;
        }

        if ($promocode) {
            $stmt = $this->pdo->prepare("SELECT * FROM promocodes WHERE code = ? AND valid_until >= CURDATE() AND times_used < usage_limit");
            $stmt->execute([$promocode]);
            $promo = $stmt->fetch();
            
            if ($promo) {
                if ($promo['discount_type'] === 'percent') {
                    $total -= ($total * ($promo['discount_value'] / 100));
                } else {
                    $total -= $promo['discount_value'];
                }
            }
        }

        return max(0, $total);
    }

    public function isTimeAvailable($hallId, $date, $startTime, $durationHours) {
        $endTime = date('H:i:s', strtotime("$date $startTime + $durationHours hours"));
        
        $stmt = $this->pdo->prepare("
            SELECT COUNT(*) FROM schedules 
            WHERE hall_id = ? AND date = ? 
            AND (
                (time_slot >= ? AND time_slot < ?)
            )
        ");
        $stmt->execute([$hallId, $date, $startTime, $endTime]);
        return $stmt->fetchColumn() == 0;
    }

    // НОВЫЙ МЕТОД ДЛЯ КАЛЕНДАРЯ
    public function getBookedHours($hallId, $date) {
        $stmt = $this->pdo->prepare("
            SELECT start_datetime, duration_hours 
            FROM bookings 
            WHERE hall_id = ? AND DATE(start_datetime) = ? AND status IN ('new', 'assigned')
        ");
        $stmt->execute([$hallId, $date]);
        $bookings = $stmt->fetchAll();

        $booked = [];
        foreach ($bookings as $b) {
            $startHour = (int)date('H', strtotime($b['start_datetime']));
            $duration = (int)$b['duration_hours'];
            for ($i = 0; $i < $duration; $i++) {
                $booked[] = $startHour + $i;
            }
        }
        return array_unique($booked);
    }
}
?>