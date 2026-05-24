<?php

namespace App\Http\Controllers\clients;

use App\Http\Controllers\Controller;
use App\Models\clients\Tours;
use Illuminate\Http\Request;

class DestinationController extends Controller
{
    private $tours;
    public function __construct(){
        $this->tours = new Tours();
    }

    public function index(Request $request)
    {
        $title = 'Điểm đến';
        $domain = $request->query('domain');

        if (in_array($domain, ['b', 't', 'n'])) {
            $tours = $this->tours->getToursByDomain($domain); // không giới hạn
        } else {
            $tours = $this->tours->getAllTours(); // không giới hạn
        }

        return view('clients.destination', compact('title', 'tours', 'domain'));
    }

    
}
