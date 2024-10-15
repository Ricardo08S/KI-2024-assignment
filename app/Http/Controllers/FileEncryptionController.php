<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aes;
use App\Models\Des;
use App\Models\Rc4;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Config;

class FileEncryptionController extends Controller
{
    // Display dashboard with AES, DES, and RC4 records for the authenticated user
    public function dashboard()
    {
        $aes = Aes::where('user_id', Auth::user()->id)->get();
        $des = Des::where('user_id', Auth::user()->id)->get();
        $rc4 = Rc4::where('user_id', Auth::user()->id)->get();
        return view('dashboard', compact('aes', 'des', 'rc4'));
    }

    // Display the create form
    public function create()
    {
        $aes = Aes::where('user_id', Auth::user()->id)->get();
        if (!$aes->isEmpty()) {
            return redirect('biodata/update');
        }
        return view('biodata.create', compact('aes'));
    }

    public function edit()
    {
        $aess = Aes::where('user_id', Auth::user()->id)->get();
        return view('create.update', compact('aess'));
    }

    // Store encrypted files and data (AES, DES, RC4)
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

        // File handling
        $id_card_file = $request->file('id_card');
        $document_file = $request->file('document_file');
        $video_file = $request->file('video_file');

        $id_card_new = date('ymdhis') . "." . $id_card_file->extension();
        $document_new = date('ymdhis') . "." . $document_file->extension();
        $video_new = date('ymdhis') . "." . $video_file->extension();

        // Store the files temporarily
        $id_card_file->storeAs('public/id-card', $id_card_new);
        $document_file->storeAs('public/document', $document_new);
        $video_file->storeAs('public/video', $video_new);

        // Generate keys and IVs for encryption
        $key_des = random_bytes(8); // DES key (56-bit or 7 bytes)
        $iv_des = random_bytes(8);  // DES IV
        $key_rc4 = str::random(16); // RC4 key
        $key_aes = random_bytes(32); // AES key for CBC mode
        $iv_aes = random_bytes(16); // AES IV

        // Encrypt and store data (first_name, last_name, nik)
        $fullname = $request->first_name . ' ' . $request->last_name;

        $fullname_aes = $this->AESencrypt($fullname, 0, $key_aes, $iv_aes);
        $fullname_des = $this->Desencrypt($fullname, $key_des, $iv_des);
        $fullname_rc4 = $this->Rc4encrypt($fullname, $key_rc4);

        $nik_aes = $this->AESencrypt($request->nik, 0, $key_aes, $iv_aes);
        $nik_des = $this->Desencrypt($request->nik, $key_des, $iv_des);
        $nik_rc4 = $this->Rc4encrypt($request->nik, $key_rc4);

        // Encrypt files with AES, DES, and RC4
        $this->AESencrypt(storage_path('app/public/id-card/' . $id_card_new), 1, $key_aes, $iv_aes);
        $this->Desencrypt(storage_path('app/public/id-card/' . $id_card_new), $key_des, $iv_des);
        $this->Rc4encrypt(storage_path('app/public/id-card/' . $id_card_new), $key_rc4);

        $this->AESencrypt(storage_path('app/public/document/' . $document_new), 1, $key_aes, $iv_aes);
        $this->Desencrypt(storage_path('app/public/document/' . $document_new), $key_des, $iv_des);
        $this->Rc4encrypt(storage_path('app/public/document/' . $document_new), $key_rc4);

        $this->AESencrypt(storage_path('app/public/video/' . $video_new), 1, $key_aes, $iv_aes);
        $this->Desencrypt(storage_path('app/public/video/' . $video_new), $key_des, $iv_des);
        $this->Rc4encrypt(storage_path('app/public/video/' . $video_new), $key_rc4);

        // Store AES, DES, and RC4 records
        Aes::create([
            'first_name' => $fullname_aes,
            'last_name' => $fullname_aes,
            'nik' => $nik_aes,
            'id_card' => $id_card_new,
            'document_file' => $document_new,
            'video_file' => $video_new,
            'key' => bin2hex($key_aes),
            'iv' => bin2hex($iv_aes),
            'user_id' => Auth::id(),
        ]);

        Des::create([
            'first_name' => $fullname_des,
            'last_name' => $fullname_des,
            'nik' => $nik_des,
            'id_card' => $id_card_new,
            'document_file' => $document_new,
            'video_file' => $video_new,
            'key' => bin2hex($key_des),
            'iv' => bin2hex($iv_des),
            'user_id' => Auth::id(),
        ]);

        Rc4::create([
            'first_name' => $fullname_rc4,
            'last_name' => $fullname_rc4,
            'nik' => $nik_rc4,
            'id_card' => $id_card_new,
            'document_file' => $document_new,
            'video_file' => $video_new,
            'key' => $key_rc4,
            'user_id' => Auth::id(),
        ]);

        return redirect('/dashboard');
    }

    // Update method to update records
    public function update(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'nik' => 'required|string|max:16',
            'id_card' => 'mimes:jpg,jpeg,png|nullable',
            'document_file' => 'mimes:pdf,doc,docx,xls,xlsx|nullable',
            'video_file' => 'mimes:mp4,mov,avi|nullable',
        ]);

        // Retrieve existing records
        $aes = Aes::where('user_id', Auth::user()->id)->firstOrFail();
        $des = Des::where('user_id', Auth::user()->id)->firstOrFail();
        $rc4 = Rc4::where('user_id', Auth::user()->id)->firstOrFail();

        // Encrypt and update first_name, last_name, and nik
        $fullname = $request->first_name . ' ' . $request->last_name;

        $fullname_aes = $this->AESencrypt($fullname, 0, hex2bin($aes->key), hex2bin($aes->iv));
        $fullname_des = $this->Desencrypt($fullname, hex2bin($des->key), hex2bin($des->iv));
        $fullname_rc4 = $this->Rc4encrypt($fullname, $rc4->key);

        $nik_aes = $this->AESencrypt($request->nik, 0, hex2bin($aes->key), hex2bin($aes->iv));
        $nik_des = $this->Desencrypt($request->nik, hex2bin($des->key), hex2bin($des->iv));
        $nik_rc4 = $this->Rc4encrypt($request->nik, $rc4->key);

        $aes->first_name = $fullname_aes;
        $des->first_name = $fullname_des;
        $rc4->first_name = $fullname_rc4;

        $aes->nik = $nik_aes;
        $des->nik = $nik_des;
        $rc4->nik = $nik_rc4;

        // Update files if provided
        if ($request->hasFile('id_card')) {
            $id_card_file = $request->file('id_card');
            $id_card_new = date('ymdhis') . "." . $id_card_file->extension();
            $id_card_file->storeAs('public/id-card', $id_card_new);

            $this->AESencrypt(storage_path('app/public/id-card/' . $id_card_new), 1, hex2bin($aes->key), hex2bin($aes->iv));
            $this->Desencrypt(storage_path('app/public/id-card/' . $id_card_new), hex2bin($des->key), hex2bin($des->iv));
            $this->Rc4encrypt(storage_path('app/public/id-card/' . $id_card_new), $rc4->key);

            $aes->id_card = $id_card_new;
            $des->id_card = $id_card_new;
            $rc4->id_card = $id_card_new;
        }

        if ($request->hasFile('document_file')) {
            $document_file = $request->file('document_file');
            $document_new = date('ymdhis') . "." . $document_file->extension();
            $document_file->storeAs('public/document', $document_new);

            $this->AESencrypt(storage_path('app/public/document/' . $document_new), 1, hex2bin($aes->key), hex2bin($aes->iv));
            $this->Desencrypt(storage_path('app/public/document/' . $document_new), hex2bin($des->key), hex2bin($des->iv));
            $this->Rc4encrypt(storage_path('app/public/document/' . $document_new), $rc4->key);

            $aes->document_file = $document_new;
            $des->document_file = $document_new;
            $rc4->document_file = $document_new;
        }

        if ($request->hasFile('video_file')) {
            $video_file = $request->file('video_file');
            $video_new = date('ymdhis') . "." . $video_file->extension();
            $video_file->storeAs('public/video', $video_new);

            $this->AESencrypt(storage_path('app/public/video/' . $video_new), 1, hex2bin($aes->key), hex2bin($aes->iv));
            $this->Desencrypt(storage_path('app/public/video/' . $video_new), hex2bin($des->key), hex2bin($des->iv));
            $this->Rc4encrypt(storage_path('app/public/video/' . $video_new), $rc4->key);

            $aes->video_file = $video_new;
            $des->video_file = $video_new;
            $rc4->video_file = $video_new;
        }

        $aes->save();
        $des->save();
        $rc4->save();

        return redirect('/dashboard');
    }

    // AES encryption using openssl (AES-256-CBC)
    public function AESencrypt($data, $is_file, $key, $iv)
    {
        if ($is_file == 1) {
            $plaintext = file_get_contents($data);
        } else {
            $plaintext = $data;
        }

        $ciphertext = openssl_encrypt($plaintext, 'aes-256-cbc', $key, 0, $iv);

        if ($is_file == 1) {
            file_put_contents($data, $ciphertext);
        } else {
            return $ciphertext;
        }
    }

    // DES encryption using openssl_encrypt
    public function Desencrypt($data, $key, $iv)
    {
        $ciphertext = openssl_encrypt($data, 'des-cbc', $key, 0, $iv);
        return $ciphertext . "::" . bin2hex($iv);
    }

    // RC4 encryption (custom implementation)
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

    // Download encrypted files
    public function download($algo, $type, $id)
    {
        $model = null;
        $file_column = null;

        // Determine model and file type
        if ($algo == 'aes') {
            $model = Aes::findOrFail($id);
        } elseif ($algo == 'des') {
            $model = Des::findOrFail($id);
        } elseif ($algo == 'rc4') {
            $model = Rc4::findOrFail($id);
        }

        // Determine the file column based on type
        if ($type == 'id_card') {
            $file_column = 'id_card';
        } elseif ($type == 'document') {
            $file_column = 'document_file';
        } elseif ($type == 'video') {
            $file_column = 'video_file';
        }

        $file_path = storage_path('app/public/' . $type . '/' . $model->$file_column);
        return response()->download($file_path);
    }
}

