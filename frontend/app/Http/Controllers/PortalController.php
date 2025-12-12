<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

class PortalController extends Controller
{
    protected $apiUrl;

    public function __construct()
    {
        $this->apiUrl = env('API_URL');
    }

    public function showLogin() {
        return view('login');
    }

    public function showRegister() {
        return view('register');
    }

    public function register(Request $request) {
        $response = Http::post($this->apiUrl . '/register.php', [
            'username' => $request->username,
            'password' => $request->password
        ]);

        if ($response->successful() && isset($response['ok'])) {
            return redirect()->route('login')->with('success', 'User created');
        }

        return back()->with('error', 'User already exists');
    }

    public function login(Request $request) {
        $response = Http::post($this->apiUrl . '/login.php', [
            'username' => $request->username,
            'password' => $request->password
        ]);

        $data = $response->json();

        if ($response->successful() && isset($data['token'])) {
            Session::put('api_token', $data['token']);
            Session::put('username', $request->username);
            return redirect()->route('dashboard');
        }

        return back()->with('error', 'User or password incorrect');
    }

    public function dashboard() {
        $token = Session::get('api_token');

        $response = Http::withToken($token)->get($this->apiUrl . '/getTickets.php');
        
        $tickets = $response->json()['data'] ?? [];

        return view('dashboard', compact('tickets'));
    }

    public function storeTicket(Request $request) {
        $token = Session::get('api_token');

        $response = Http::withToken($token)->post($this->apiUrl . '/createTicket.php', [
            'title' => $request->title,
            'description' => $request->description,
            'priority' => $request->priority
        ]);

        return back()->with('success', 'Ticket created');
    }

    public function editTicket($id) {
        $token = Session::get('api_token');

        $response = Http::withToken($token)->get($this->apiUrl . '/listTicket.php/' . $id);
        
        if ($response->successful() && isset($response['data'])) {
            $ticket = $response['data'];
            return view('edit', compact('ticket'));
        }

        return back()->with('error', 'Error to load data');
    }

    public function updateTicket(Request $request, $id) {
        $token = Session::get('api_token');

        $response = Http::withToken($token)->put($this->apiUrl . '/editTicket.php/' . $id, [
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->status,
            'priority' => $request->priority
        ]);

        if ($response->successful()) {
            return redirect()->route('dashboard')->with('success', 'Ticket updated');
        }

        return back()->with('error', 'Error al actualizar el ticket');
    }

    public function deleteTicket($id) {
        $token = Session::get('api_token');
        
        Http::withToken($token)->delete($this->apiUrl . '/deleteTicket.php/' . $id);

        return back()->with('success', 'Ticket deleted');
    }

    public function logout() {
        Session::flush();
        return redirect()->route('login');
    }
}