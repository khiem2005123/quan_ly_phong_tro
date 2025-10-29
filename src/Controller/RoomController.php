<?php
namespace App\Controller;
use App\Core\View;
use App\Core\Csrf;
use App\Core\Auth;
use App\Model\Room;
class RoomController {







    
    public function createForm(): void {
        echo View::render('rooms/create');
    }
    public function store(): void {
        if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
            http_response_code(403);
            exit('CSRF invalid');
        }
        $title = trim($_POST['title']);
        $price = floatval($_POST['price']);
        $imagePath = null;

        if (!empty($_FILES['image']['tmp_name'])) {
            $finfo = new \finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($_FILES['image']['tmp_name']);
            $allowed = ['image/jpeg'=>'jpg', 'image/png'=>'png'];
            if (!isset($allowed[$mime])) exit('Invalid file');
            $ext = $allowed[$mime];
            $name = bin2hex(random_bytes(8)) . '.' . $ext;
            $uploadDir = __DIR__ . '/../../public/uploads/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
            move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $name);
            $imagePath = 'uploads/' . $name;
        }

        Room::create($title, $price, $imagePath);
        header('Location: /');
        exit;
    }





     // Hiển thị danh sách phòng (có lọc)
    public function index(): void {
        $status = $_GET['status'] ?? '';
        if ($status) {
            $rooms = Room::filterByStatus($status);
        } else {
            $rooms = Room::all();
        }
        echo View::render('rooms/index', ['rooms'=>$rooms]);
    }

    public function show(): void {
        $id = intval($_GET['id'] ?? 0);
        $room = Room::find($id);
        if (!$room) {
            http_response_code(404);
            exit('Không tìm thấy phòng');
        }
        echo View::render('rooms/show', ['room'=>$room]);
    }

    public function editForm(): void {
        Auth::requireLogin();
        $id = intval($_GET['id'] ?? 0);
        $room = Room::find($id);
        if (!$room) exit('Không tìm thấy phòng');
        echo View::render('rooms/edit', ['room'=>$room]);
    }

    public function update(): void {
        if (!Csrf::verify($_POST['csrf_token'] ?? null)) exit('CSRF token không hợp lệ');
        $id = intval($_POST['id']);
        $title = trim($_POST['title']);
        $price = floatval($_POST['price']);
        $status = $_POST['status'];
        $imagePath = null;

        if (!empty($_FILES['image']['tmp_name'])) {
            $finfo = new \finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($_FILES['image']['tmp_name']);
            $allowed = ['image/jpeg'=>'jpg','image/png'=>'png'];
            if (!isset($allowed[$mime])) exit('File không hợp lệ');
            $ext = $allowed[$mime];
            $name = bin2hex(random_bytes(8)).".$ext";
            $dir = __DIR__.'/../../public/uploads/';
            move_uploaded_file($_FILES['image']['tmp_name'], $dir.$name);
            $imagePath = 'uploads/'.$name;
        }

        Room::update($id, $title, $price, $status, $imagePath);
        header('Location: /');
        exit;
    }

    public function destroy(): void {
        if (!Csrf::verify($_POST['csrf_token'] ?? null)) exit('CSRF token không hợp lệ');
        $id = intval($_POST['id']);
        Room::delete($id);
        header('Location: /');
        exit;
    }
}
