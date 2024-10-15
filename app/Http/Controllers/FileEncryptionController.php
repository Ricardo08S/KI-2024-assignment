<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aes;
use App\Models\Des;
use App\Models\Rc4;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileEncryptionController extends Controller
{
    public function create()
    {
        return view('encryption.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'nik' => 'required|string|max:16',
            'id_card' => 'required|mimes:jpg,jpeg,png|max:2048',
            'document_file' => 'required|mimes:pdf,doc,docx,xls,xlsx|max:5120',
            'video_file' => 'required|mimes:mp4,mov,avi|max:10240',
        ]);

        $aes_key = openssl_random_pseudo_bytes(32);
        $des_key = openssl_random_pseudo_bytes(8);
        $rc4_key = Str::random(16);
        $iv = openssl_random_pseudo_bytes(16);

        $id_card_file = $request->file('id_card');
        $document_file = $request->file('document_file');
        $video_file = $request->file('video_file');

        $aes_start_time = microtime(true);
        $first_name_aes = $this->AESencrypt($request->first_name, $aes_key, $iv);
        $last_name_aes = $this->AESencrypt($request->last_name, $aes_key, $iv);
        $nik_aes = $this->AESencrypt($request->nik, $aes_key, $iv);
        $id_card_aes = $this->AESencrypt(file_get_contents($id_card_file), $aes_key, $iv);
        $document_aes = $this->AESencrypt(file_get_contents($document_file), $aes_key, $iv);
        $video_aes = $this->AESencryptStream($video_file->getRealPath(), $aes_key, $iv);
        $aes_end_time = microtime(true);
        $aes_duration = $aes_end_time - $aes_start_time;

        $des_start_time = microtime(true);
        $first_name_des = $this->Desencrypt($request->first_name, $des_key, $iv);
        $last_name_des = $this->Desencrypt($request->last_name, $des_key, $iv);
        $nik_des = $this->Desencrypt($request->nik, $des_key, $iv);
        $id_card_des = $this->Desencrypt(file_get_contents($id_card_file), $des_key, $iv);
        $document_des = $this->Desencrypt(file_get_contents($document_file), $des_key, $iv);
        $video_des = $this->Desencrypt(file_get_contents($video_file), $des_key, $iv);
        $des_end_time = microtime(true);
        $des_duration = $des_end_time - $des_start_time;

        $rc4_start_time = microtime(true);
        $first_name_rc4 = $this->Rc4encrypt($request->first_name, $rc4_key);
        $last_name_rc4 = $this->Rc4encrypt($request->last_name, $rc4_key);
        $nik_rc4 = $this->Rc4encrypt($request->nik, $rc4_key);
        $id_card_rc4 = $this->Rc4encrypt(file_get_contents($id_card_file), $rc4_key);
        $document_rc4 = $this->Rc4encrypt(file_get_contents($document_file), $rc4_key);
        $video_rc4 = $this->Rc4encrypt(file_get_contents($video_file), $rc4_key);
        $rc4_end_time = microtime(true);
        $rc4_duration = $rc4_end_time - $rc4_start_time;

        Aes::create([
            'first_name' => base64_encode($first_name_aes),
            'last_name' => base64_encode($last_name_aes),
            'nik' => base64_encode($nik_aes),
            'id_card' => base64_encode($id_card_aes),
            'document_file' => base64_encode($document_aes),
            'video_file' => base64_encode($video_aes),
            'key' => base64_encode($aes_key),
            'iv' => base64_encode($iv),
            'user_id' => Auth::id(),
            'encryption_time' => $aes_duration,
        ]);

        Des::create([
            'first_name' => base64_encode($first_name_des),
            'last_name' => base64_encode($last_name_des),
            'nik' => base64_encode($nik_des),
            'id_card' => base64_encode($id_card_des),
            'document' => base64_encode($document_des),
            'video' => base64_encode($video_des),
            'key' => base64_encode($des_key),
            'iv' => base64_encode($iv),
            'user_id' => Auth::id(),
            'encryption_time' => $des_duration,
        ]);

        Rc4::create([
            'first_name' => base64_encode($first_name_rc4),
            'last_name' => base64_encode($last_name_rc4),
            'nik' => base64_encode($nik_rc4),
            'id_card' => base64_encode($id_card_rc4),
            'document' => base64_encode($document_rc4),
            'video' => base64_encode($video_rc4),
            'key' => $rc4_key,
            'user_id' => Auth::id(),
            'encryption_time' => $rc4_duration,
        ]);

        return redirect()->back()->with('success', 'Files and personal data encrypted successfully.')
            ->with('aes_duration', $aes_duration)
            ->with('des_duration', $des_duration)
            ->with('rc4_duration', $rc4_duration);
    }

    public function AESencryptStream($filePath, $key, $iv)
    {
        $output = fopen('php://temp', 'wb+'); // Temporary storage
        $input = fopen($filePath, 'rb'); // Open file for reading

        if ($input === false || $output === false) {
            throw new \Exception('Unable to open file for encryption');
        }

        // Process file in chunks (8KB chunks here)
        while (!feof($input)) {
            $chunk = fread($input, 8192); // Read 8KB chunk
            $encryptedChunk = openssl_encrypt($chunk, 'aes-256-ctr', $key, 0, $iv);
            fwrite($output, $encryptedChunk); // Write encrypted chunk
        }

        rewind($output); // Rewind to beginning of the stream
        $encryptedData = stream_get_contents($output);

        fclose($input);
        fclose($output);

        return $encryptedData; // Return the encrypted data stream
    }


    public function update(Request $request, $id)
    {
        $aes = Aes::where('user_id', Auth::id())->first();
        $des = Des::where('user_id', Auth::id())->first();
        $rc4 = Rc4::where('user_id', Auth::id())->first();

        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'nik' => 'required|string|max:16',
            'id_card' => 'nullable|mimes:jpg,jpeg,png|max:2048',
            'document_file' => 'nullable|mimes:pdf,doc,docx,xls,xlsx|max:5120',
            'video_file' => 'nullable|mimes:mp4,mov,avi|max:10240',
        ]);

        $aes_key = openssl_random_pseudo_bytes(32);
        $des_key = openssl_random_pseudo_bytes(8);
        $rc4_key = Str::random(16);
        $iv = openssl_random_pseudo_bytes(16);

        $aes->first_name = base64_encode($this->AESencrypt($request->first_name, $aes_key, $iv));
        $aes->last_name = base64_encode($this->AESencrypt($request->last_name, $aes_key, $iv));
        $aes->nik = base64_encode($this->AESencrypt($request->nik, $aes_key, $iv));
        $aes->key = base64_encode($aes_key);
        $aes->iv = base64_encode($iv);

        $des->first_name = base64_encode($this->Desencrypt($request->first_name, $des_key, $iv));
        $des->last_name = base64_encode($this->Desencrypt($request->last_name, $des_key, $iv));
        $des->nik = base64_encode($this->Desencrypt($request->nik, $des_key, $iv));
        $des->key = base64_encode($des_key);
        $des->iv = base64_encode($iv);

        $rc4->first_name = base64_encode($this->Rc4encrypt($request->first_name, $rc4_key));
        $rc4->last_name = base64_encode($this->Rc4encrypt($request->last_name, $rc4_key));
        $rc4->nik = base64_encode($this->Rc4encrypt($request->nik, $rc4_key));
        $rc4->key = $rc4_key;

        if ($request->hasFile('id_card')) {
            $id_card_file = $request->file('id_card');
            $aes->id_card = base64_encode($this->AESencrypt(file_get_contents($id_card_file), $aes_key, $iv));
            $des->id_card = base64_encode($this->Desencrypt(file_get_contents($id_card_file), $des_key, $iv));
            $rc4->id_card = base64_encode($this->Rc4encrypt(file_get_contents($id_card_file), $rc4_key));
        }

        if ($request->hasFile('document_file')) {
            $document_file = $request->file('document_file');
            $aes->document_file = base64_encode($this->AESencrypt(file_get_contents($document_file), $aes_key, $iv));
            $des->document = base64_encode($this->Desencrypt(file_get_contents($document_file), $des_key, $iv));
            $rc4->document = base64_encode($this->Rc4encrypt(file_get_contents($document_file), $rc4_key));
        }

        if ($request->hasFile('video_file')) {
            $video_file = $request->file('video_file');
            $aes->video_file = base64_encode($this->AESencrypt(file_get_contents($video_file), $aes_key, $iv));
            $des->video = base64_encode($this->Desencrypt(file_get_contents($video_file), $des_key, $iv));
            $rc4->video = base64_encode($this->Rc4encrypt(file_get_contents($video_file), $rc4_key));
        }

        $aes->save();
        $des->save();
        $rc4->save();

        return redirect()->back()->with('success', 'Files and personal data updated and re-encrypted successfully.');
    }

    public function download($algo, $type)
    {
        $userId = Auth::id();
        $fileName = '';

        if ($algo === 'aes') {
            $data = Aes::where('user_id', $userId)->first();
            $fileName = $data->$type;
            $key = base64_decode($data->key);
            $iv = base64_decode($data->iv);
            $decryptedFile = $this->AESdecrypt(base64_decode($fileName), $key, $iv);
        } elseif ($algo === 'des') {
            $data = Des::where('user_id', $userId)->first();
            $fileName = $data->$type;
            $key = base64_decode($data->key);
            $iv = base64_decode($data->iv);
            $decryptedFile = $this->Desdecrypt(base64_decode($fileName), $key, $iv);
        } elseif ($algo === 'rc4') {
            $data = Rc4::where('user_id', $userId)->first();
            $fileName = $data->$type;
            $key = $data->key;
            $decryptedFile = $this->Rc4decrypt(base64_decode($fileName), $key);
        } else {
            return abort(404, 'Invalid encryption algorithm');
        }

        if (!$decryptedFile) {
            return abort(500, 'Decryption failed');
        }

        return response($decryptedFile)
            ->header('Content-Type', 'application/octet-stream')
            ->header('Content-Disposition', 'attachment; filename="' . $type . '.dec"');
    }


    public function AESencrypt($data, $key, $iv)
    {
        return openssl_encrypt($data, 'aes-256-ctr', $key, 0, $iv);
    }

    public function AESdecrypt($data, $key, $iv)
    {
        return openssl_decrypt($data, 'aes-256-ctr', $key, 0, $iv);
    }

    public function Desencrypt($data, $key, $iv)
    {
        return openssl_encrypt($data, 'des-ede-cfb', $key, 0, $iv);
    }

    public function Desdecrypt($data, $key, $iv)
    {
        return openssl_decrypt($data, 'des-ede-cfb', $key, 0, $iv);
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

    public function Rc4decrypt($data, $key)
    {
        $ciphertext = hex2bin($data);
        return $this->Rc4encrypt($ciphertext, $key);
    }
}
