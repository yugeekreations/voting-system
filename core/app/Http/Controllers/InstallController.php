<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class InstallController extends Controller
{
    public function index()
    {
        return view('install.index');
    }

    public function install(Request $request)
    {
        $request->validate([
            'app_name' => 'required',
            'db_host' => 'required',
            'db_name' => 'required',
            'db_user' => 'required',
            'db_pass' => 'nullable',
            'admin_email' => 'required|email',
            'admin_password' => 'required|min:6',
        ]);

        // Update .env
        $envPath = base_path('.env');
        File::put($envPath, preg_replace('/APP_NAME=.*/', 'APP_NAME="'.$request->app_name.'"', File::get($envPath)));
        File::append($envPath, "\nDB_HOST={$request->db_host}");
        File::append($envPath, "\nDB_DATABASE={$request->db_name}");
        File::append($envPath, "\nDB_USERNAME={$request->db_user}");
        File::append($envPath, "\nDB_PASSWORD={$request->db_pass}");

        // Reload env
        Artisan::call('config:clear');

        // Run migration
        try {
            DB::connection()->getPdo(); // Test DB
            Artisan::call('migrate:fresh --seed');
        } catch (\Exception $e) {
            return back()->withErrors(['db_error' => 'Database connection failed: ' . $e->getMessage()]);
        }

        // Create admin
        \App\Models\User::create([
            'name' => 'Admin',
            'email' => $request->admin_email,
            'password' => bcrypt($request->admin_password),
            'is_admin' => 1, // ensure you have this column
        ]);

        return view('install.complete');
    }
}

