<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\Aes;
use App\Models\Des;
use App\Models\Rc4;
use App\Models\User;
use App\Models\Mails;
use phpseclib3\Crypt\RSA;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class DataController extends Controller
{

    public function decrypt_rsa(Request $request){
        try { 
            $private = Auth::user()->private_key;
            $decrypted = null;

            $success = openssl_private_decrypt(
                base64_decode($request->encsymkey),
                $decrypted,
                $private,
                OPENSSL_PKCS1_PADDING
            );

            if (!$success) {
                $error = openssl_error_string();
                throw new Exception("Decryption failed: " . $error);
            }

            return response()->json(['status' => 'success', 'decrypted' => $decrypted]);

        } catch (Exception $e) {
            Log::error('Decryption error: ' . $e->getMessage());
            return response()->json([
                'status' => 'error', 
                'message' => 'Decryption failed. Please try again later.' 
            ], 500); 
        }
    }

    public function getUserData($filetype, $id)
    {
        $validFileTypes = ['first_name', 'last_name', 'nik'];

        if (!in_array($filetype, $validFileTypes)) {
            return response()->json(['error' => 'Invalid file type'], 400);
        }

        $hasAccess = Mails::where('owner_user_id', $id)
                    ->where('client_user_id', Auth::user()->id)
                    ->where('filetype', $filetype)
                    ->where('accepted', true)
                    ->exists();

        if (!$hasAccess) {
            return response()->json(['error' => 'Unauthorized access to ' . $filetype], 403);
        }

        $user = User::select($filetype, 'aes_key', 'aes_iv')->find($id);

        if (!$user) {
            return response()->json(['error' => 'User not found'], 404);
        }

        $key = hex2bin($user->aes_key);
        $iv = hex2bin($user->aes_iv);
        $decryptedData = $this->AESdecrypt($user->$filetype, $key, $iv);

        return response()->json([$filetype => $decryptedData]);
    }


    public function download($algo, $type, $id)
    {
        if (!in_array($type, ['id_card', 'document', 'video'])) {
            return abort(403, 'Invalid file type');
        }
        
        $typequery = null;
        if ($type == 'id_card'){
            $typequery = 'idcard';
        } else {
            $typequery = $type;
        }

        $Acc = Mails::where('owner_user_id', $id)
            ->where('client_user_id', Auth::user()->id)
            ->where('filetype', $typequery)
            ->where('accepted', true)
            ->first();
             
        if ((!$Acc && $id !== Auth::user()->id) || !$Acc) {
            return abort(403, 'Request is Not yet accepted / expired');
        }

        Mails::where('owner_user_id', $id)
            ->where('client_user_id', Auth::user()->id)
            ->where('filetype', $type)
            ->where('accepted', true)
            ->delete();

        $model = null;
        $file_column = null;

        $model = Aes::findOrFail($id);
        
        if ($type == 'id_card') {
            $file_column = 'id_card';
        } elseif ($type == 'document') {
            $file_column = 'document_file';
        } elseif ($type == 'video') {
            $file_column = 'video_file';
        }

        $file_path = storage_path('app/public/' . $type . '/' . $algo . '/' . $model->$file_column);

        $decrypted_content = $this->AESdecrypt(file_get_contents($file_path), hex2bin($model->key), hex2bin(string: $model->iv));

        $temp_path = storage_path('app/public/' . $model->$file_column);
        file_put_contents($temp_path, $decrypted_content);

        return response()->download($temp_path)->deleteFileAfterSend(true);
    }

    public function AESdecrypt($ciphertext, $key, $iv)
    {
        return openssl_decrypt($ciphertext, 'aes-256-cbc', $key, 0, $iv);
    }

    public function firstname($id)
    {
        $user = User::where('id', $id)->first();
        $aesuser = Aes::where('id', $id)->first();
        return view('data.firstname', compact( 'user', 'aesuser'));
    }

    public function lastname($id)
    {
        $user = User::where('id', $id)->first();
        $aesuser = Aes::where('id', $id)->first();
        return view('data.lastname', compact('user', 'aesuser'));
    }

    public function nik($id)
    {
        $user = User::where('id', $id)->first();
        $aesuser = Aes::where('id', $id)->first();
        return view('data.nik', compact('user', 'aesuser'));
    }

    public function idcard($id)
    {
        $user = User::where('id', $id)->first();
        $aesuser = Aes::where('id', $id)->first();
        return view('data.idcard', compact('user', 'aesuser'));
    }

    public function document($id)
    {
        $aes = Aes::where('user_id', Auth::user()->id)->get();
        $user = User::where('id', $id)->first();
        $aesuser = Aes::where('id', $id)->first();
        return view('data.document', compact('aes', 'user', 'aesuser'));
    }

    public function video($id)
    {
        $aes = Aes::where('user_id', Auth::user()->id)->get();
        $user = User::where('id', $id)->first();
        $aesuser = Aes::where('id', $id)->first();
        return view('data.video', compact('aes', 'user', 'aesuser'));
    }
}
