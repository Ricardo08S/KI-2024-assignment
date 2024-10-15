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
        if (!$aes->isEmpty())
            return redirect('/biodata/update');
        return view('biodata.create', compact('aes'));
    }

    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'nik' => 'required|string|max:16',
            'id_card' => 'required|mimes:jpg,jpeg,png',
            'document_file' => 'required|mimes:pdf,doc,docx,xls,xlsx',
            'video_file' => 'required|mimes:mp4,mov,avi',
        ]);

        // Kelola file        
        $id_card_file = $request->file('id_card');
        $document_file = $request->file('document_file');
        $video_file = $request->file('video_file');

        // Generate nama file baru berdasarkan timestamp
        $id_card_new = date('ymdhis') . "." . $id_card_file->extension();
        $document_new = date('ymdhis') . "." . $document_file->extension();
        $video_new = date('ymdhis') . "." . $video_file->extension();

        // Cek apakah folder ada, jika tidak buat folder baru
        if (!file_exists(storage_path('app/public/id-card'))) {
            mkdir(storage_path('app/public/id-card'), 0775, true);
        }
        

        if (!file_exists(storage_path('app/public/document'))) {
            mkdir(storage_path('app/public/document'), 0775, true);
        }

        if (!file_exists(storage_path('app/public/video'))) {
            mkdir(storage_path('app/public/video'), 0775, true);
        }

        // Simpan file ke storage/app/public tanpa enkripsi
        $id_card_path = $id_card_file->storeAs('public/id-card', $id_card_new);
        $document_path = $document_file->storeAs('public/document', $document_new);
        $video_path = $video_file->storeAs('public/video', $video_new);

        // Cek apakah file tersimpan dengan benar
        if (!file_exists(storage_path('app/public/id-card/' . $id_card_new))) {
            dd('File ID Card tidak tersimpan');
        }

        // Simpan nama file dan data personal ke database
        Aes::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'nik' => $request->nik,
            'id_card' => $id_card_new,
            'document_file' => $document_new,
            'video_file' => $video_new,
            'key' => 'asd',
            'user_id' => Auth::id(),
        ]);

        return redirect('/biodata');
    }

    // AES encryption using key from config/app.php
//     public function AESencrypt($data, $is_file, $key)
//     {
//         if ($is_file == 1) {
//             $plaintext = file_get_contents($data);
//         } else {
//             $plaintext = $data;
//         }

//         $ciphertext = Crypt::encryptString($plaintext); // Laravel's AES-256 encryption

//         if ($is_file == 1) {
//             file_put_contents($data, $ciphertext);
//         } else {
//             return $ciphertext;
//         }
//     }

//     public function Desencrypt($data, $key, $iv)
//     {
//         return openssl_encrypt($data, 'des-cbc', $key, 0, $iv) . "::" . bin2hex($iv);
//     }

//     public function Rc4encrypt($data, $key)
//     {
//         $cipher = '';
//         $S = range(0, 255);
//         $j = 0;

//         for ($i = 0; $i < 256; $i++) {
//             $j = ($j + $S[$i] + ord($key[$i % strlen($key)])) % 256;
//             [$S[$i], $S[$j]] = [$S[$j], $S[$i]];
//         }

//         $i = $j = 0;
//         for ($k = 0; $k < strlen($data); $k++) {
//             $i = ($i + 1) % 256;
//             $j = ($j + $S[$i]) % 256;
//             [$S[$i], $S[$j]] = [$S[$j], $S[$i]];
//             $cipher .= $data[$k] ^ chr($S[($S[$i] + $S[$j]) % 256]);
//         }

//         return bin2hex($cipher);
//     }

//     public function AESdecrypt($data, $is_file, $key)
//     {
//         if ($is_file == 1) {
//             $ciphertext = file_get_contents($data);
//         } else {
//             $ciphertext = $data;
//         }

//         return Crypt::decryptString($ciphertext); // Laravel's decryption
//     }

//     public function Desdecrypt($data, $key, $iv)
//     {
//         $data = explode("::", $data);
//         return openssl_decrypt($data[0], 'des-cbc', $key, 0, hex2bin($data[1]));
//     }

//     public function Rc4decrypt($data, $key)
//     {
//         $ciphertext = hex2bin($data);
//         return $this->Rc4encrypt($ciphertext, $key);
//     }
}
