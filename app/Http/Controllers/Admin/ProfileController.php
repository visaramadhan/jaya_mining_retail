<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class ProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $title = 'Profile';
        return view('admin.profile.index', compact('title'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255',
            'email' => 'required|string|email|max:255',
        ]);

        if  ($validator->fails()) {
            $html = '';
            foreach ($validator->errors()->all() as $key => $failure)
            {
                if ($key == array_key_last($validator->errors()->all()))
                {
                    $html .= $failure;
                }
                else
                {
                    $html .= $failure . ', ';
                }
            }
            return response()->json([
                'status' => 'error',
                'message' => $html
            ]);
        }

        DB::beginTransaction();

        try {

            // Cek User ID sama atau tidak

            if ($id != Auth::user()->id)
            {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Profile Gagal Disimpan, Harap Hubungi Tim Kami.'
                ]);
            }

            $users = User::find($id);
            $users->name = $request->name;
            $users->username = $request->username;
            $users->email = $request->email;
            $users->save();

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Profile Berhasil Disimpan.'
            ]);
        }

        catch (\Throwable $e)
        {
            DB::rollBack();

            app('sentry')->captureException($e);

            // Create text log file
            Log::channel('daily')->error('Error Update Profil: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Profile Gagal Disimpan, Harap Hubungi Tim Kami.',
            ]);
        }
    }

    public function update_password(Request $request, string $id)
    {
        //
        $validator = Validator::make($request->all(), [
            'password_lama' => 'required|string|max:255',
            'password_baru' => 'required|string|max:255',
            'konfirmasi_password_baru' => 'required|string|max:255',
        ]);

        if  ($validator->fails()) {
            $html = '';
            foreach ($validator->errors()->all() as $key => $failure)
            {
                if ($key == array_key_last($validator->errors()->all()))
                {
                    $html .= $failure;
                }
                else
                {
                    $html .= $failure . ', ';
                }
            }
            return response()->json([
                'status' => 'error',
                'message' => $html
            ]);
        }

        DB::beginTransaction();

        try {

            // Cek User ID sama atau tidak
            if ($id != Auth::user()->id)
            {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Password Gagal Diubah, Harap Hubungi Tim Kami.'
                ]);
            }

            $users = User::find($id);
            // Cek password lama
            if (!password_verify($request->password_lama, $users->password))
            {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Password Lama Salah.'
                ]);
            }

            // Cek password baru dan konfirmasi password baru
            if ($request->password_baru != $request->konfirmasi_password_baru)
            {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Password Baru dan Konfirmasi Password Baru Tidak Sama.'
                ]);
            }

            $users->password = Hash::make($request->password_baru);
            $users->save();

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Password Berhasil Diubah.'
            ]);
        }

        catch (\Throwable $e)
        {
            DB::rollBack();
            app('sentry')->captureException($e);

            // Create text log file
            Log::channel('daily')->error('Error Update Password: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Password Gagal Disimpan, Harap Hubungi Tim Kami.',
            ]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
