<?php
/**
 * Notification Service
 */
class NotificationService
{
    public static function create($userId, $title, $message, $type = 'general', $refType = null, $refId = null)
    {
        return Database::insert('notifications', [
            'user_id' => $userId,
            'title' => $title,
            'message' => $message,
            'type' => $type,
            'reference_type' => $refType,
            'reference_id' => $refId,
        ]);
    }

    public static function sendPaymentReminder($kuriMemberId, $amount, $dueDate)
    {
        $member = Database::fetch(
            "SELECT km.*, u.id as user_id, u.name, k.name as kuri_name
             FROM kuri_members km
             JOIN users u ON km.user_id = u.id
             JOIN kuris k ON km.kuri_id = k.id
             WHERE km.id = ?",
            [$kuriMemberId]
        );

        if ($member) {
            self::create(
                $member['user_id'],
                'Payment Due Reminder',
                "Your installment of ₹" . number_format($amount, 2) . " for {$member['kuri_name']} is due on " . date('d M Y', strtotime($dueDate)),
                'payment_due',
                'kuri_member',
                $kuriMemberId
            );
        }
    }

    public static function sendMeetingReminder($meetingId)
    {
        $meeting = Database::fetch("SELECT * FROM meetings WHERE id = ?", [$meetingId]);
        if (!$meeting) return;

        $members = [];
        if ($meeting['kuri_id']) {
            $members = Database::fetchAll(
                "SELECT u.id FROM kuri_members km JOIN users u ON km.user_id = u.id WHERE km.kuri_id = ?",
                [$meeting['kuri_id']]
            );
        } else {
            $members = Database::fetchAll("SELECT id FROM users WHERE role = 'user' AND status = 'active'");
        }

        foreach ($members as $member) {
            self::create(
                $member['id'],
                'Meeting Reminder: ' . $meeting['title'],
                "Meeting scheduled on " . date('d M Y h:i A', strtotime($meeting['meeting_date'])) . " at " . $meeting['location'],
                'meeting',
                'meeting',
                $meetingId
            );
        }
    }

    public static function sendAuctionResult($drawId)
    {
        $draw = Database::fetch(
            "SELECT kd.*, k.name as kuri_name, u.name as winner_name
             FROM kuri_draws kd
             JOIN kuris k ON kd.kuri_id = k.id
             LEFT JOIN kuri_members km ON kd.winner_member_id = km.id
             LEFT JOIN users u ON km.user_id = u.id
             WHERE kd.id = ?",
            [$drawId]
        );

        if (!$draw) return;

        $members = Database::fetchAll(
            "SELECT u.id FROM kuri_members km JOIN users u ON km.user_id = u.id WHERE km.kuri_id = ?",
            [$draw['kuri_id']]
        );

        foreach ($members as $member) {
            self::create(
                $member['id'],
                "Auction Result: {$draw['kuri_name']} - Month {$draw['month_number']}",
                "Winner: {$draw['winner_name']}, Prize: ₹" . number_format($draw['prize_amount'], 2),
                'auction_result',
                'draw',
                $drawId
            );
        }
    }

    public static function broadcastAnnouncement($announcementId)
    {
        $announcement = Database::fetch("SELECT * FROM announcements WHERE id = ?", [$announcementId]);
        if (!$announcement) return;

        $users = [];
        if ($announcement['kuri_id']) {
            $users = Database::fetchAll(
                "SELECT u.id FROM kuri_members km JOIN users u ON km.user_id = u.id WHERE km.kuri_id = ?",
                [$announcement['kuri_id']]
            );
        } else {
            $users = Database::fetchAll("SELECT id FROM users WHERE status = 'active'");
        }

        foreach ($users as $user) {
            self::create(
                $user['id'],
                $announcement['title'],
                $announcement['content'],
                'announcement',
                'announcement',
                $announcementId
            );
        }
    }

    public static function getUnreadCount($userId)
    {
        $result = Database::fetch("SELECT COUNT(*) as cnt FROM notifications WHERE user_id = ? AND is_read = 0", [$userId]);
        return $result['cnt'];
    }

    public static function getUserNotifications($userId, $limit = 20)
    {
        return Database::fetchAll(
            "SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT ?",
            [$userId, $limit]
        );
    }

    public static function markAsRead($notificationId, $userId)
    {
        Database::update('notifications', ['is_read' => 1], 'id = ? AND user_id = ?', [$notificationId, $userId]);
    }

    public static function markAllRead($userId)
    {
        Database::update('notifications', ['is_read' => 1], 'user_id = ?', [$userId]);
    }
}
