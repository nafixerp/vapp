<?php
/**
 * Admin - Kuri Management Controller
 */
class KuriController
{
    public function __construct()
    {
        Auth::requireAdmin();
    }

    public function index()
    {
        $status = Validator::sanitize($_GET['status'] ?? '');
        $sql = "SELECT k.*, (SELECT COUNT(*) FROM kuri_members WHERE kuri_id = k.id) as member_count FROM kuris k";
        $params = [];

        if ($status) {
            $sql .= " WHERE k.status = ?";
            $params[] = $status;
        }
        $sql .= " ORDER BY k.created_at DESC";

        $kuris = Database::fetchAll($sql, $params);

        View::adminLayout('admin/kuri/index', [
            'kuris' => $kuris,
            'status' => $status,
            'pageTitle' => 'Kuri Management',
        ]);
    }

    public function create()
    {
        View::adminLayout('admin/kuri/form', ['pageTitle' => 'Create New Kuri', 'kuri' => null]);
    }

    public function store()
    {
        CSRF::verify();
        $data = Validator::sanitizeArray($_POST);

        $validator = new Validator($data);
        $validator->required('name', 'Kuri Name')
                  ->required('total_amount', 'Total Amount')
                  ->required('monthly_installment', 'Monthly Installment')
                  ->required('total_members', 'Total Members')
                  ->required('duration_months', 'Duration')
                  ->required('start_date', 'Start Date')
                  ->numeric('total_amount')
                  ->numeric('monthly_installment')
                  ->numeric('total_members');

        if ($validator->fails()) {
            Response::backWithError($validator->firstError());
            return;
        }

        $kuriCode = 'KR-' . strtoupper(substr(md5(time()), 0, 6));

        Database::insert('kuris', [
            'name' => $data['name'],
            'kuri_code' => $kuriCode,
            'total_amount' => $data['total_amount'],
            'monthly_installment' => $data['monthly_installment'],
            'total_members' => $data['total_members'],
            'duration_months' => $data['duration_months'],
            'commission_percent' => $data['commission_percent'] ?? 5.00,
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'] ?? null,
            'description' => $data['description'] ?? '',
            'status' => $data['status'] ?? 'upcoming',
            'created_by' => Auth::id(),
        ]);

        View::flash('success', 'Kuri created successfully.');
        Response::redirect('admin/kuri');
    }

    public function view($id)
    {
        $kuri = Database::fetch("SELECT * FROM kuris WHERE id = ?", [$id]);
        if (!$kuri) {
            Response::redirect('admin/kuri');
            return;
        }

        $members = Database::fetchAll(
            "SELECT km.*, u.name, u.email, u.phone
             FROM kuri_members km
             JOIN users u ON km.user_id = u.id
             WHERE km.kuri_id = ?
             ORDER BY km.ticket_number",
            [$id]
        );

        $draws = Database::fetchAll(
            "SELECT kd.*, u.name as winner_name
             FROM kuri_draws kd
             LEFT JOIN kuri_members km ON kd.winner_member_id = km.id
             LEFT JOIN users u ON km.user_id = u.id
             WHERE kd.kuri_id = ?
             ORDER BY kd.month_number",
            [$id]
        );

        $totalCollected = Database::fetch(
            "SELECT COALESCE(SUM(amount), 0) as total FROM payments WHERE kuri_id = ? AND status = 'paid' AND payment_type = 'installment'",
            [$id]
        )['total'];

        View::adminLayout('admin/kuri/view', [
            'kuri' => $kuri,
            'members' => $members,
            'draws' => $draws,
            'totalCollected' => $totalCollected,
            'pageTitle' => $kuri['name'],
        ]);
    }

    public function edit($id)
    {
        $kuri = Database::fetch("SELECT * FROM kuris WHERE id = ?", [$id]);
        if (!$kuri) {
            Response::redirect('admin/kuri');
            return;
        }
        View::adminLayout('admin/kuri/form', ['pageTitle' => 'Edit Kuri', 'kuri' => $kuri]);
    }

    public function update($id)
    {
        CSRF::verify();
        $data = Validator::sanitizeArray($_POST);

        Database::update('kuris', [
            'name' => $data['name'],
            'total_amount' => $data['total_amount'],
            'monthly_installment' => $data['monthly_installment'],
            'total_members' => $data['total_members'],
            'duration_months' => $data['duration_months'],
            'commission_percent' => $data['commission_percent'] ?? 5.00,
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'] ?? null,
            'description' => $data['description'] ?? '',
            'status' => $data['status'] ?? 'active',
        ], 'id = ?', [$id]);

        View::flash('success', 'Kuri updated successfully.');
        Response::redirect('admin/kuri');
    }

    public function members($id)
    {
        $kuri = Database::fetch("SELECT * FROM kuris WHERE id = ?", [$id]);
        $members = Database::fetchAll(
            "SELECT km.*, u.name, u.email, u.phone
             FROM kuri_members km JOIN users u ON km.user_id = u.id
             WHERE km.kuri_id = ? ORDER BY km.ticket_number",
            [$id]
        );
        $availableUsers = Database::fetchAll(
            "SELECT u.* FROM users u WHERE u.role = 'user' AND u.status = 'active'
             AND u.id NOT IN (SELECT user_id FROM kuri_members WHERE kuri_id = ?)
             ORDER BY u.name",
            [$id]
        );

        View::adminLayout('admin/kuri/members', [
            'kuri' => $kuri,
            'members' => $members,
            'availableUsers' => $availableUsers,
            'pageTitle' => 'Manage Members - ' . $kuri['name'],
        ]);
    }

    public function addMember()
    {
        CSRF::verify();
        $kuriId = (int)$_POST['kuri_id'];
        $userId = (int)$_POST['user_id'];

        $kuri = Database::fetch("SELECT * FROM kuris WHERE id = ?", [$kuriId]);
        $memberCount = Database::fetch("SELECT COUNT(*) as cnt FROM kuri_members WHERE kuri_id = ?", [$kuriId])['cnt'];

        if ($memberCount >= $kuri['total_members']) {
            Response::backWithError('Kuri is already full.');
            return;
        }

        $existing = Database::fetch("SELECT id FROM kuri_members WHERE kuri_id = ? AND user_id = ?", [$kuriId, $userId]);
        if ($existing) {
            Response::backWithError('User is already a member of this kuri.');
            return;
        }

        $nextTicket = ($memberCount + 1);

        Database::insert('kuri_members', [
            'kuri_id' => $kuriId,
            'user_id' => $userId,
            'ticket_number' => $nextTicket,
            'joined_date' => date('Y-m-d'),
        ]);

        View::flash('success', 'Member added successfully.');
        Response::redirect("admin/kuri/members/{$kuriId}");
    }

    public function removeMember()
    {
        CSRF::verify();
        $memberId = (int)$_POST['member_id'];
        $member = Database::fetch("SELECT * FROM kuri_members WHERE id = ?", [$memberId]);

        if ($member) {
            Database::update('kuri_members', ['status' => 'withdrawn'], 'id = ?', [$memberId]);
            View::flash('success', 'Member removed successfully.');
            Response::redirect("admin/kuri/members/{$member['kuri_id']}");
        } else {
            Response::backWithError('Member not found.');
        }
    }
}
