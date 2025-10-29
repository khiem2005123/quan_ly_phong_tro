<?php
namespace App\Controller;
use App\Core\View;
use App\Core\Etag;
use App\Model\Room;

class HomeController {
    public function index(): void {
        $rooms = Room::all();
        $body = View::render('home', ['rooms'=>$rooms]);
        Etag::handle($body);
        echo $body;
    }
}
