<?php

namespace App\Http\Controllers;

use App\Models\Aes;
use App\Models\Des;
use App\Models\Rc4;
use App\Models\User;
use App\Models\Mails;
use App\Mail\ResponseMail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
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
            'users.id as req_user_id',
            'mails.owner_user_id as user_id',
            'users.name as user_name',
            'users.email as user_email'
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

    public function accRequest($main_id, $client_id, $type) {
        $inbox = Mails::where('owner_user_id', $main_id)
        ->where('client_user_id', $client_id)->where('filetype', $type);
        $inbox->update([
            'accepted' => 1
        ]);
        return;
    }

    public function encrypt_firstname($requested_id, $requesting_id) {
        $requesting_user = User::find($requesting_id);
        $public_key = $requesting_user->public_key;
        
        $requested_user = AES::find($requested_id);
        $firstname_id = $requested_user->key;
        $encrypted = null;
        $this->accRequest($requested_id, $requesting_id, 'firstname');
        $success = openssl_public_encrypt($firstname_id, $encrypted, $public_key, OPENSSL_PKCS1_PADDING);

        $subject = 'Requested Key';

        $body = base64_encode($encrypted);

        Mail::to($requesting_user->email)->send(new ResponseMail($subject, $body));
        
        return redirect()->back();
    }

    public function encrypt_lastname($requested_id, $requesting_id) {
        $requesting_user = User::find($requesting_id);
        $public_key = $requesting_user->public_key;
        
        $requested_user = AES::find($requested_id);
        $lastname_id = $requested_user->key;
        $encrypted = null;
        $this->accRequest($requested_id, $requesting_id, 'lastname');
        $success = openssl_public_encrypt($lastname_id, $encrypted, $public_key, OPENSSL_PKCS1_PADDING);

        $subject = 'Requested Key';

        $body = base64_encode($encrypted);

        Mail::to($requesting_user->email)->send(new ResponseMail($subject, $body));
        
        return redirect()->back();
    }    
    
    public function encrypt_nik($requested_id, $requesting_id) {
        $requesting_user = User::find($requesting_id);
        $public_key = $requesting_user->public_key;
        
        $requested_user = AES::find($requested_id);
        $nik_id = $requested_user->key;
        $encrypted = null;
        $this->accRequest($requested_id, $requesting_id, 'nik');
        $success = openssl_public_encrypt($nik_id, $encrypted, $public_key, OPENSSL_PKCS1_PADDING);

        $subject = 'Requested Key';

        $body = base64_encode($encrypted);

        Mail::to($requesting_user->email)->send(new ResponseMail($subject, $body));
        
        return redirect()->back();
    }

    public function encrypt_idcard($requested_id,  $requesting_id) {
        $requesting_user = User::find($requesting_id);
        $public_key = $requesting_user->public_key;
        
        $requested_user = AES::find($requested_id);
        $id_card_id = $requested_user->key;
        $encrypted = null;

        $this->accRequest($requested_id, $requesting_id, 'idcard');
        $success = openssl_public_encrypt($id_card_id, $encrypted, $public_key, OPENSSL_PKCS1_PADDING);

        $subject = 'Requested Key';

        $body = base64_encode($encrypted);

        Mail::to($requesting_user->email)->send(new ResponseMail($subject, $body));
        
        return redirect()->back();
    }

    public function encrypt_document($requested_id,  $requesting_id) {
        $requesting_user = User::find($requesting_id);
        $public_key = $requesting_user->public_key;
        
        $requested_user = AES::find($requested_id);
        $document_id = $requested_user->key;
        $encrypted = null;

        $this->accRequest($requested_id, $requesting_id, 'document');
        $success = openssl_public_encrypt($document_id, $encrypted, $public_key, OPENSSL_PKCS1_PADDING);

        $subject = 'Requested Key';

        $body = base64_encode($encrypted);

        Mail::to($requesting_user->email)->send(new ResponseMail($subject, $body));
        
        return redirect()->back();
    }

    public function encrypt_video($requested_id,  $requesting_id) {
        $requesting_user = User::find($requesting_id);
        $public_key = $requesting_user->public_key;
        
        $requested_user = AES::find($requested_id);
        $video_id = $requested_user->key;
        $encrypted = null;

        $this->accRequest($requested_id, $requesting_id, 'video');
        $success = openssl_public_encrypt($video_id, $encrypted, $public_key, OPENSSL_PKCS1_PADDING);

        $subject = 'Requested Key';

        $body = base64_encode($encrypted);

        Mail::to($requesting_user->email)->send(new ResponseMail($subject, $body));
        
        return redirect()->back();
    }
}
