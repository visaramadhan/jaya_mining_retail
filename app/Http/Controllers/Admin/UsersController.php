<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RoleModel;
use App\Models\RoleUserModel;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\DataTables;

class UsersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = 'Kelola User';

        return view('admin.kelola_user.index', compact('title'));
    }

    public function data()
    {
        // $users = User::where('is_active', 1)->get();

        // return DataTables::of($users)
        //     ->addColumn('Aksi', function ($users) {
        //         return '
        //             <a href="'.route('kelola-user.edit', $users->id).'" class="btn btn-sm btn-primary"
        //                 data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
        //                 <i class="link-icon" height="19" width="19" data-feather="edit"></i>
        //             </a>
        //             <a href="'.route('kelola-user.destroy', $users->id).'" class="btn btn-sm btn-danger"
        //                 data-bs-toggle="tooltip" data-bs-placement="top" title="Matikan User">
        //                 <i class="link-icon" height="19" width="19" data-feather="trash-2"></i>
        //             </a>
        //         ';
        //     })
        //     ->addIndexColumn()
        //     ->rawColumns(['Aksi'])
        //     ->make(true);

        $users = User::where('is_active', 1)->get();

        return DataTables::of($users)
            ->addColumn('role', function ($users) {
                return $users->roleUser ? $users->roleUser->role->divisi->nama . ' - ' .$users->roleUser->role->jabatan : 'No Role';
            })
            ->addColumn('Aksi', function ($users) {
                return '
                    <a href="'.route('kelola-user.edit', $users->id).'" class="btn btn-sm btn-primary"
                        data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
                        <i class="link-icon" height="19" width="19" data-feather="edit"></i>
                    </a>
                    <form action="'.route('kelola-user.destroy', $users->id).'" method="POST" style="display: inline-block;" onsubmit="return confirm(\'Apakah Anda yakin ingin menonaktifkan user ini?\')">
                        '.csrf_field().'
                        '.method_field('DELETE').'
                        <button type="submit" class="btn btn-sm btn-danger"
                            data-bs-toggle="tooltip" data-bs-placement="top" title="Matikan User">
                            <i class="link-icon" height="19" width="19" data-feather="trash-2"></i>
                        </button>
                    </form>
                ';
            })
            ->addIndexColumn()
            ->rawColumns(['Aksi'])
            ->make(true);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = 'Tambah Kelola User';
        $roles = RoleModel::get();

        return view('admin.kelola_user.create', compact('title', 'roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'confirm_password' => 'required|string|min:8',
            'role' => 'required',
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

        // Validasi Start

        if ($request->password != $request->confirm_password)
        {
            return response()->json([
                'status' => 'error',
                'message' => 'Password dan Konfirmasi Password tidak sama!'
            ]);
        }

        $cek_username = User::where('username', $request->username)->first();
        if ($cek_username)
        {
            return response()->json([
                'status' => 'error',
                'message' => 'Username sudah digunakan!'
            ]);
        }

        $cek_email = User::where('email', $request->email)->first();
        if ($cek_email)
        {
            return response()->json([
                'status' => 'error',
                'message' => 'Email sudah digunakan!'
            ]);
        }

        // Validasi End

        DB::beginTransaction();

        try {
            $users = new User();
            $users->name = $request->name;
            $users->username = $request->username;
            $users->email = $request->email;
            $users->jabatan = $request->jabatan;
            $users->password = Hash::make($request->password);
            $users->is_admin = 1;

            if ($request->role == 'super_admin')
            $users->is_super_admin = 1;

            if ($request->role == 'finance')
            $users->is_finance = 1;

            $users->save();

            // Assign role to user
            // $role_user = new RoleUserModel();
            // $role_user->user_id = $users->id;
            // $role_user->role_id = $request->role;
            // $role_user->save();

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Data berhasil disimpan!'
            ]);
        }

        catch (\Throwable $e) {
            DB::rollback();
            // Send error trace to sentry
            app('sentry')->captureException($e);

            // Create text log file
            Log::channel('daily')->error('Error Store User: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Data User Gagal Disimpan, Harap Hubungi Tim Kami.',
            ]);
        }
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
        $user = User::where('id', $id)
            ->select('id', 'name', 'username', 'email', 'jabatan', 'is_admin', 'is_super_admin', 'is_finance')
            // ->with('roleUser')
            ->first();

        $roles = RoleModel::get();

        $title = 'Edit User';
        return view('admin.kelola_user.edit', compact('title', 'user', 'id', 'roles'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'username' => 'required|string',
            'email' => 'required|string|email',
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

        // Validation Start

        if ($request->password != $request->confirm_password)
        {
            return response()->json([
                'status' => 'error',
                'message' => 'Password dan Konfirmasi Password tidak sama!'
            ]);
        }
        $cek_username = User::where('username', $request->username)->where('id', '!=', $id)->first();
        if ($cek_username)
        {
            return response()->json([
                'status' => 'error',
                'message' => 'Username sudah digunakan!'
            ]);
        }

        $cek_email = User::where('email', $request->email)->where('id', '!=', $id)->first();
        if ($cek_email)
        {
            return response()->json([
                'status' => 'error',
                'message' => 'Email sudah digunakan!'
            ]);
        }

        // Validation End

        DB::beginTransaction();

        try {
            $users = User::find($id);
            $users->name = $request->name;
            $users->username = $request->username;
            $users->email = $request->email;
            $users->jabatan = $request->jabatan;

            if ($request->password != null)
            {
                $users->password = Hash::make($request->password);
            }

            // $users->is_admin = 1;

            // if ($request->role == 'super_admin')
            // $users->is_super_admin = 1;

            // if ($request->role == 'finance')
            // $users->is_finance = 1;

            $users->save();

            // Update role user
            // $role_user = RoleUserModel::where('user_id', $id)->first();
            // // dd($role_user);

            // if ($role_user)
            // {
            //     $role_user->role_id = $request->role;
            //     $role_user->save();
            //     // error in here
            // }
            // else
            // {
            //     $role_user = new RoleUserModel();
            //     $role_user->user_id = $users->id;
            //     $role_user->role_id = $request->role;
            //     $role_user->save();
            // }

            $updated = RoleUserModel::where('user_id', $id)->update([
                'role_id' => $request->role,
                'updated_at' => now(),
            ]);

            // If not found, create new
            if (!$updated) {
                $role_user = new RoleUserModel();
                $role_user->user_id = $id;
                $role_user->role_id = $request->role;
                $role_user->created_at = now();
                $role_user->updated_at = now();
                $role_user->save();
            }

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Data berhasil diubah!'
            ]);
        }

        catch (\Throwable $e) {
            DB::rollBack();
            app('sentry')->captureException($e);

            // Create text log file
            Log::channel('daily')->error('Error Update User: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Data User Gagal Diubah, Harap Hubungi Tim Kami.',
            ]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $user = User::find($id);
        $user->is_active = 0; // Set is_active to false
        $user->save();

        return redirect()->back()->with('deactivate', 'User '. $user->name .' berhasil dimatikan.');
    }
}
