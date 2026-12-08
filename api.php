<?php
require_once 'config.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$response = ['success' => false, 'message' => 'Неизвестное действие'];

try {
    switch ($action) {
        case 'logout':
            session_destroy();
            redirect('/');
            break;

        case 'login':
            $stmt = Database::getInstance()->prepare('SELECT * FROM users WHERE login=?');
            $stmt->execute([$_POST['login'] ?? '']);
            $u = $stmt->fetch();
            if ($u && password_verify($_POST['password'] ?? '', $u['password_hash'])) {
                $_SESSION['user_id'] = $u['id'];
                $_SESSION['role'] = $u['role'];
                $_SESSION['name'] = $u['full_name'];
                $response = ['success' => true, 'redirect' => $u['role']==='admin' ? '/admin.php' : '/dashboard.php'];
            } else {
                $response = ['success' => false, 'errors' => ['global' => 'Неверный логин или пароль']];
            }
            break;

        case 'register':
            $login = trim($_POST['login'] ?? '');
            if (strlen($login) < 6) throw new Exception('Логин: минимум 6 символов');
            if (strlen($_POST['password'] ?? '') < 8) throw new Exception('Пароль: минимум 8 символов');
            if (empty($_POST['consent'])) throw new Exception('Нужно согласие на ПДн');
            
            $stmt = Database::getInstance()->prepare('SELECT id FROM users WHERE login=?');
            $stmt->execute([$login]);
            if ($stmt->fetch()) throw new Exception('Такой логин уже занят');

            Database::getInstance()->prepare('INSERT INTO users (login, password_hash, full_name, phone, email) VALUES (?,?,?,?,?)')
                ->execute([$login, password_hash($_POST['password'], PASSWORD_DEFAULT), $_POST['full_name'], $_POST['phone'], $_POST['email']]);
            
            $response = ['success' => true, 'redirect' => '/login.php'];
            break;

        case 'calculate_price':
            $bookingClass = new Booking();
            $price = $bookingClass->calculatePrice(
                $_POST['hall_id'], $_POST['date'], (int)$_POST['duration'], $_POST['services'] ?? [], $_POST['promocode'] ?? null
            );
            $response = ['success' => true, 'price' => $price];
            break;

        case 'get_schedule':
            $bookingClass = new Booking();
            $bookedHours = $bookingClass->getBookedHours($_POST['hall_id'], $_POST['date']);
            $response = ['success' => true, 'booked' => $bookedHours];
            break;

        case 'booking':
            if (!is_logged_in()) throw new Exception('Требуется вход');
            $date = $_POST['date'] ?? '';
            $startTime = $_POST['start_time'] ?? '';
            $duration = (int)($_POST['duration'] ?? 1);
            $hallId = (int)($_POST['hall_id'] ?? 0);
            $services = $_POST['services'] ?? [];
            $promocode = $_POST['promocode'] ?? null;

            $bookingClass = new Booking();
            $totalPrice = $bookingClass->calculatePrice($hallId, $date, $duration, $services, $promocode);
            
            if (!$bookingClass->isTimeAvailable($hallId, $date, $startTime, $duration)) {
                throw new Exception('Это время уже занято!');
            }

            Database::getInstance()->prepare("
                INSERT INTO bookings (user_id, hall_id, start_datetime, duration_hours, total_price, payment_method) 
                VALUES (?, ?, ?, ?, ?, ?)
            ")->execute([$_SESSION['user_id'], $hallId, "$date $startTime:00", $duration, $totalPrice, 'onsite']);
            
            $response = ['success' => true, 'redirect' => '/dashboard.php'];
            break;

        case 'cancel_booking':
            if (!is_logged_in()) throw new Exception('Нет доступа');
            Database::getInstance()->prepare("UPDATE bookings SET status='cancelled' WHERE id=? AND user_id=? AND status='new'")
                ->execute([$_POST['id'], $_SESSION['user_id']]);
            $response = ['success' => true];
            break;

        case 'update_profile':
            if (!is_logged_in()) throw new Exception('Нет доступа');
            Database::getInstance()->prepare("UPDATE users SET phone=?, email=? WHERE id=?")
                ->execute([$_POST['phone'], $_POST['email'], $_SESSION['user_id']]);
            $response = ['success' => true, 'message' => 'Данные обновлены'];
            break;
            
        case 'change_password':
            if (!is_logged_in()) throw new Exception('Нет доступа');
            $stmt = Database::getInstance()->prepare("SELECT password_hash FROM users WHERE id=?");
            $stmt->execute([$_SESSION['user_id']]);
            $user = $stmt->fetch();
            if (password_verify($_POST['old_password'] ?? '', $user['password_hash'])) {
                $newHash = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
                Database::getInstance()->prepare("UPDATE users SET password_hash=? WHERE id=?")->execute([$newHash, $_SESSION['user_id']]);
                $response = ['success' => true, 'message' => 'Пароль изменен'];
            } else {
                throw new Exception('Неверный старый пароль');
            }
            break;

        case 'review':
            if (!is_logged_in()) throw new Exception('Нет доступа');
            $stmt = Database::getInstance()->prepare("SELECT id FROM bookings WHERE id=? AND user_id=? AND status='completed'");
            $stmt->execute([$_POST['booking_id'], $_SESSION['user_id']]);
            if(!$stmt->fetch()) throw new Exception('Нельзя оставить отзыв для этой заявки');
            
            Database::getInstance()->prepare("INSERT INTO reviews (booking_id, rating, comment, is_approved) VALUES (?,?,?, 0)")
                ->execute([$_POST['booking_id'], $_POST['rating'], $_POST['comment']]);
            $response = ['success' => true, 'message' => 'Отзыв отправлен на модерацию'];
            break;

        case 'delete_review':
            if (!is_logged_in()) throw new Exception('Нет доступа');
            Database::getInstance()->prepare("DELETE r FROM reviews r JOIN bookings b ON r.booking_id = b.id WHERE r.id = ? AND b.user_id = ?")
                ->execute([$_POST['id'], $_SESSION['user_id']]);
            $response = ['success' => true];
            break;

        case 'change_status':
            if (!is_admin()) throw new Exception('Нет доступа');
            $bookingId = (int)$_POST['id'];
            $newStatus = $_POST['status'];

            Database::getInstance()->prepare('UPDATE bookings SET status=? WHERE id=?')->execute([$newStatus, $bookingId]);

            $stmt = Database::getInstance()->prepare("SELECT user_id FROM bookings WHERE id=?");
            $stmt->execute([$bookingId]);
            $booking = $stmt->fetch();

            if ($booking) {
                $statusNames = ['assigned' => 'Съёмка назначена', 'completed' => 'Съёмка завершена', 'cancelled' => 'Заявка отменена'];
                if (isset($statusNames[$newStatus])) {
                    $msg = "Статус вашей заявки №{$bookingId} изменен на «{$statusNames[$newStatus]}».";
                    Database::getInstance()->prepare("INSERT INTO notifications (user_id, message) VALUES (?, ?)")
                        ->execute([$booking['user_id'], $msg]);
                }
            }
            $response = ['success'=>true];
            break;

        case 'approve_review':
            if (!is_admin()) throw new Exception('Нет доступа');
            Database::getInstance()->prepare('UPDATE reviews SET is_approved=1 WHERE id=?')->execute([$_POST['id']]);
            $response = ['success'=>true];
            break;

        case 'delete_booking':
            if (!is_admin()) throw new Exception('Нет доступа');
            Database::getInstance()->prepare('DELETE FROM bookings WHERE id=?')->execute([$_POST['id']]);
            $response = ['success'=>true];
            break;

        default:
            throw new Exception('Метод не найден');
    }
} catch (Exception $e) {
    $response = ['success' => false, 'message' => $e->getMessage()];
}

json_response($response);
?>