<?php
/**
 * Admin - Announcement Controller
 */
class AnnouncementController
{
    public function __construct()
    {
        Auth::requireAdmin();
    }

    public function index()
    {
        $announcements = Database::fetchAll(
            "SELECT a.*, k.name as kuri_name FROM announcements a
             LEFT JOIN kuris k ON a.kuri_id = k.id
             ORDER BY a.created_at DESC"
        );

        View::adminLayout('admin/announcements/index', [
            'announcements' => $announcements,
            'pageTitle' => 'Announcements',
        ]);
    }

    public function create()
    {
        $kuris = Database::fetchAll("SELECT id, name FROM kuris WHERE status = 'active' ORDER BY name");
        View::adminLayout('admin/announcements/form', [
            'kuris' => $kuris,
            'pageTitle' => 'Create Announcement',
        ]);
    }

    public function store()
    {
        CSRF::verify();
        require_once __DIR__ . '/../services/NotificationService.php';

        $data = Validator::sanitizeArray($_POST);
        $validator = new Validator($data);
        $validator->required('title', 'Title')->required('content', 'Content');

        if ($validator->fails()) {
            Response::backWithError($validator->firstError());
            return;
        }

        $announcementId = Database::insert('announcements', [
            'title' => $data['title'],
            'content' => $data['content'],
            'target' => $data['target'] ?? 'all',
            'kuri_id' => $data['kuri_id'] ?: null,
            'priority' => $data['priority'] ?? 'normal',
            'created_by' => Auth::id(),
        ]);

        NotificationService::broadcastAnnouncement($announcementId);
        View::flash('success', 'Announcement published.');
        Response::redirect('admin/announcements');
    }

    public function delete($id)
    {
        CSRF::verify();
        Database::update('announcements', ['status' => 'archived'], 'id = ?', [$id]);
        View::flash('success', 'Announcement archived.');
        Response::redirect('admin/announcements');
    }
}
