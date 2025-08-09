<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;

class WelcomeController extends Controller
{
    public function index(){
        $records = [
            [ "id" => "1","name" => "John Doe", "email" => "john@gmail.com", "phone" => "1234567890" ],
            [ "id" => "2","name" => "Jane Smith", "email" => "jane@gmail.com", "phone" => "0987654321" ],
            [ "id" => "3","name" => "Alice Johnson", "email" => "Alice@gmail.com", "phone" => "1122334455" ],
            [ "id" => "4","name" => "Bob Brown", "email" => "bob@gmail.com", "phone" => "5566778899" ],    
        ];
        return view("welcome", compact("records"));
    }
}
?>