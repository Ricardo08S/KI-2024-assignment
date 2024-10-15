<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aes;
use App\Models\Des;
use App\Models\Rc4;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Str;

class FileEncryptionController extends Controller
{
    public function dashboard()
    {
        $aes = Aes::where('user_id', Auth::user()->id)->get();
        $des = Des::where('user_id', Auth::user()->id)->get();
        $rc4 = Rc4::where('user_id', Auth::user()->id)->get();
        return view('dashboard', compact('aes', 'des', 'rc4'));
    }

    public function create()
    {
        $aes = Aes::where('user_id', Auth::user()->id)->get();
        if (!$aes->isEmpty()) return redirect('/biodata/update');
        return view('biodata.create', compact('aes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'nik' => 'required|string|max:16',
            'id_card' => 'required|mimes:jpg,jpeg,png',
            'document_file' => 'required|mimes:pdf,doc,docx,xls,xlsx',
            'video_file' => 'required|mimes:mp4,mov,avi',
        ]);

        // Generate keys for DES, RC4
        $key_des = random_bytes(7); // DES 56-bit key
        $iv_des = random_bytes(8);  // DES 64-bit IV
        $key_rc4 = date('ymdhis');  // Simple RC4 key
        $aes_key = Config::get('app.key'); // AES key from config

        // File management
        $id_card_file = $request->file('id_card');
        $document_file = $request->file('document_file');
        $video_file = $request->file('video_file');

        // Generate new filenames based on timestamp
        $id_card_new = date('ymdhis') . "." . $id_card_file->extension();
        $document_new = date('ymdhis') . "." . $document_file->extension();
        $video_new = date('ymdhis') . "." . $video_file->extension();

        // Encrypt and store the files using DES, RC4, and AES
        // DES encryption
        $id_card_file->storeAs('public/id-card/des', $id_card_new);
        $this->Desencrypt(storage_path('app/public/id-card/des/' . $id_card_new), $key_des, $iv_des, 1);

        $document_file->storeAs('public/document/des', $document_new);
        $this->Desencrypt(storage_path('app/public/document/des/' . $document_new), $key_des, $iv_des, 1);

        $video_file->storeAs('public/video/des', $video_new);
        $this->Desencrypt(storage_path('app/public/video/des/' . $video_new), $key_des, $iv_des, 1);

        // RC4 encryption
        $id_card_file->storeAs('public/id-card/rc4', $id_card_new);
        $this->Rc4encrypt(storage_path('app/public/id-card/rc4/' . $id_card_new), $key_rc4, 1);

        $document_file->storeAs('public/document/rc4', $document_new);
        $this->Rc4encrypt(storage_path('app/public/document/rc4/' . $document_new), $key_rc4, 1);

        $video_file->storeAs('public/video/rc4', $video_new);
        $this->Rc4encrypt(storage_path('app/public/video/rc4/' . $video_new), $key_rc4, 1);

        // AES encryption
        $id_card_file->storeAs('public/id-card/aes', $id_card_new);
        $this->AESencrypt(storage_path('app/public/id-card/aes/' . $id_card_new), 1, $aes_key);

        $document_file->storeAs('public/document/aes', $document_new);
        $this->AESencrypt(storage_path('app/public/document/aes/' . $document_new), 1, $aes_key);

        $video_file->storeAs('public/video/aes', $video_new);
        $this->AESencrypt(storage_path('app/public/video/aes/' . $video_new), 1, $aes_key);

        // Encrypt first_name, last_name, and nik
        // AES encryption
        $first_name_aes = $this->AESencrypt($request->first_name, 0, $aes_key);
        $last_name_aes = $this->AESencrypt($request->last_name, 0, $aes_key);
        $nik_aes = $this->AESencrypt($request->nik, 0, $aes_key);

        // DES encryption
        $first_name_des = $this->Desencrypt($request->first_name, $key_des, $iv_des);
        $last_name_des = $this->Desencrypt($request->last_name, $key_des, $iv_des);
        $nik_des = $this->Desencrypt($request->nik, $key_des, $iv_des);

        // RC4 encryption
        $first_name_rc4 = $this->Rc4encrypt($request->first_name, $key_rc4);
        $last_name_rc4 = $this->Rc4encrypt($request->last_name, $key_rc4);
        $nik_rc4 = $this->Rc4encrypt($request->nik, $key_rc4);

        // Save encrypted file names and personal data to the database
        Aes::create([
            'first_name' => base64_encode($first_name_aes), // Encrypted first_name
            'last_name' => base64_encode($last_name_aes),   // Encrypted last_name
            'nik' => base64_encode($nik_aes),               // Encrypted NIK
            'id_card' => $id_card_new,                      // Encrypted filename
            'document' => $document_new,                    // Encrypted filename
            'video' => $video_new,                          // Encrypted filename
            'key' => base64_encode($aes_key),               // AES key from config
            'user_id' => Auth::id(),
        ]);

        Des::create([
            'first_name' => base64_encode($first_name_des), // Encrypted first_name
            'last_name' => base64_encode($last_name_des),   // Encrypted last_name
            'nik' => base64_encode($nik_des),               // Encrypted NIK
            'id_card' => $id_card_new,                      // Encrypted filename
            'document' => $document_new,                    // Encrypted filename
            'video' => $video_new,                          // Encrypted filename
            'key' => bin2hex($key_des),
            'iv' => bin2hex($iv_des),
            'user_id' => Auth::id(),
        ]);

        Rc4::create([
            'first_name' => base64_encode($first_name_rc4), // Encrypted first_name
            'last_name' => base64_encode($last_name_rc4),   // Encrypted last_name
            'nik' => base64_encode($nik_rc4),               // Encrypted NIK
            'id_card' => $id_card_new,                      // Encrypted filename
            'document' => $document_new,                    // Encrypted filename
            'video' => $video_new,                          // Encrypted filename
            'key' => $key_rc4,
            'user_id' => Auth::id(),
        ]);

        return redirect('/biodata');
    }


    // AES encryption using key from config/app.php
    public function AESencrypt($data, $is_file, $key)
    {
        if ($is_file == 1) {
            $plaintext = file_get_contents($data);
        } else {
            $plaintext = $data;
        }

        $ciphertext = Crypt::encryptString($plaintext); // Laravel's AES-256 encryption

        if ($is_file == 1) {
            file_put_contents($data, $ciphertext);
        } else {
            return $ciphertext;
        }
    }

    public function Desencrypt($data, $key, $iv)
    {
        return openssl_encrypt($data, 'des-cbc', $key, 0, $iv) . "::" . bin2hex($iv);
    }

    public function Rc4encrypt($data, $key)
    {
        $cipher = '';
        $S = range(0, 255);
        $j = 0;

        for ($i = 0; $i < 256; $i++) {
            $j = ($j + $S[$i] + ord($key[$i % strlen($key)])) % 256;
            [$S[$i], $S[$j]] = [$S[$j], $S[$i]];
        }

        $i = $j = 0;
        for ($k = 0; $k < strlen($data); $k++) {
            $i = ($i + 1) % 256;
            $j = ($j + $S[$i]) % 256;
            [$S[$i], $S[$j]] = [$S[$j], $S[$i]];
            $cipher .= $data[$k] ^ chr($S[($S[$i] + $S[$j]) % 256]);
        }

        return bin2hex($cipher);
    }

    public function AESdecrypt($data, $is_file, $key)
    {
        if ($is_file == 1) {
            $ciphertext = file_get_contents($data);
        } else {
            $ciphertext = $data;
        }

        return Crypt::decryptString($ciphertext); // Laravel's decryption
    }

    public function Desdecrypt($data, $key, $iv)
    {
        $data = explode("::", $data);
        return openssl_decrypt($data[0], 'des-cbc', $key, 0, hex2bin($data[1]));
    }

    public function Rc4decrypt($data, $key)
    {
        $ciphertext = hex2bin($data);
        return $this->Rc4encrypt($ciphertext, $key);
    }
}
