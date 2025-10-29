<?php
namespace App\Controller;
use App\Core\View;
use App\Core\Csrf;
use App\Core\Auth;
use App\Model\Contract;
use App\Model\Room;
use App\Model\Tenant;

class ContractController {
    public function index(): void {
        Auth::requireLogin();
        $contracts = Contract::all();
        echo View::render('contracts/index', ['contracts'=>$contracts]);
    }

    public function createForm(): void {
        Auth::requireLogin();
        $rooms = Room::all();
        $tenants = Tenant::all();
        echo View::render('contracts/create', ['rooms'=>$rooms, 'tenants'=>$tenants]);
    }

    public function store(): void {
        if (!Csrf::verify($_POST['csrf_token'] ?? null)) exit('CSRF token không hợp lệ');
        $room = intval($_POST['room_id']);
        $tenant = intval($_POST['tenant_id']);
        $start = $_POST['start_date'];
        $end = $_POST['end_date'] ?: null;
        $rent = floatval($_POST['rent']);
        Contract::create($room, $tenant, $start, $end, $rent);
        header('Location: /contracts');
        exit;
    }
}
