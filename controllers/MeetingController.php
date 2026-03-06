<?php
/**
 * Admin - Meeting Controller
 */
class MeetingController
{
    public function __construct()
    {
        Auth::requireAdmin();
    }

    public function index()
    {
        $meetings = Database::fetchAll(
            "SELECT m.*, k.name as kuri_name FROM meetings m
             LEFT JOIN kuris k ON m.kuri_id = k.id
             ORDER BY m.meeting_date DESC"
        );

        View::adminLayout('admin/meetings/index', [
            'meetings' => $meetings,
            'pageTitle' => 'Meeting Schedule',
        ]);
    }

    public function create()
    {
        $kuris = Database::fetchAll("SELECT id, name FROM kuris WHERE status = 'active' ORDER BY name");
        View::adminLayout('admin/meetings/form', [
            'kuris' => $kuris,
            'meeting' => null,
            'pageTitle' => 'Schedule Meeting',
        ]);
    }

    public function store()
    {
        CSRF::verify();
        require_once __DIR__ . '/../services/NotificationService.php';

        $data = Validator::sanitizeArray($_POST);
        $validator = new Validator($data);
        $validator->required('title', 'Title')->required('meeting_date', 'Meeting Date');

        if ($validator->fails()) {
            Response::backWithError($validator->firstError());
            return;
        }

        $meetingId = Database::insert('meetings', [
            'kuri_id' => $data['kuri_id'] ?: null,
            'title' => $data['title'],
            'meeting_date' => $data['meeting_date'],
            'location' => $data['location'] ?? '',
            'agenda' => $data['agenda'] ?? '',
            'created_by' => Auth::id(),
        ]);

        NotificationService::sendMeetingReminder($meetingId);
        View::flash('success', 'Meeting scheduled successfully.');
        Response::redirect('admin/meetings');
    }

    public function delete($id)
    {
        CSRF::verify();
        Database::update('meetings', ['status' => 'cancelled'], 'id = ?', [$id]);
        View::flash('success', 'Meeting cancelled.');
        Response::redirect('admin/meetings');
    }
}
