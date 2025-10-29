<?php
namespace App\Controller;
use App\Core\View;
use App\Core\Csrf;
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
}
