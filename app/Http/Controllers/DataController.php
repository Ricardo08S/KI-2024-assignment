<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aes;
use App\Models\Des;
use App\Models\Rc4;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use phpseclib3\Crypt\RSA;

class DataController extends Controller
{

    public function decrypt_rsa(Request $request){
        $private = Auth::user()->private_key;
        $decrypted = null;
        $success = openssl_private_decrypt(base64_decode($request->encsymkey), $decrypted, $private, OPENSSL_PKCS1_PADDING);
        if ($success) {
            $response = ['status' => 'success', 'decrypted' => $decrypted];
        } else {
            $response = ['status' => 'error', 'decrypted' => 'Failed to decrypt the symmetric key'];
        }

        return response()->json($response);
    }

    public function temp(Request $request){
        return response()->json($request);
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
