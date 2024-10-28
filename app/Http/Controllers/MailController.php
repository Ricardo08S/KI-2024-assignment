<?php

namespace App\Http\Controllers;

use App\Models\Mails;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoremailRequest;
use App\Http\Requests\UpdatemailRequest;
use Illuminate\Support\Facades\Redirect;

class MailController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function create_inbox($filetype, $id)
    {
        Mails::create([
            'owner_user_id' => $id,
            'client_user_id' => Auth::user()->id,
            'filetype' => $filetype,
            'sym_key' => null,
            'iv' => null,
            'encrypted_data' => null,
        ]);

        return redirect()->back();
    }

    public function inbox()
    {
        $mails = Mails::where('owner_user_id', Auth::user()->id)
        ->where('accepted', 0)
        ->join('users', 'mails.client_user_id', '=', 'users.id')
        ->select(
            'mails.id as mail_id',
            'mails.filetype', 
            'users.id as user_id',
            'users.name as user_name'
        )
        ->get();
        return view('inbox', compact('mails'));
    }

    public function response_inbox($id)
    {
        $inbox = Mails::where('id'. $id);
        $inbox->update([
            'accepted' => true,
            // 'sym_key' => base64_encode($symkey),
            // 'iv' => base64_encode($iv_data),
        ]);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $inbox = Mails::where('id', $id);
        $inbox->update([
            'accepted' => -1,
        ]);

        return Redirect::to('/inbox');
    }
}
