<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NotifikasiController extends Controller
{
    //
    public function mark_as_read($id)
    {
        $admin = auth()->user();

        $notification = $admin->notifications()->find($id);

        if ($notification) {
            $notification->markAsRead();
        }

        return redirect()->back();

        // return json response
        // return response()->json([
        //     'id' => $id,
        //     'status' => 'success',
        //     'message' => 'Notification marked as read'
        // ]);
    }

    public function mark_all_as_read()
    {
        $admin = auth()->user();

        $admin->unreadNotifications->markAsRead();
        return redirect()->back();
        // return json response
        // return response()->json([
        //     'status' => 'success',
        //     'message' => 'Semua notifikasi sudah dibaca!'
        // ]);
    }
}
