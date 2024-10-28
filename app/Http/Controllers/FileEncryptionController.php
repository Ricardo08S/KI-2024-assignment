<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aes;
use App\Models\Des;
use App\Models\Rc4;
use App\Models\User;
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
    $aes = Aes::where('user_id', Auth::user()->id)->first();
    $des = Des::where('user_id', Auth::user()->id)->first();
    $rc4 = Rc4::where('user_id', Auth::user()->id)->first();

    // Decrypt first_name and last_name for AES
    $decrypted_aes_fullname = $aes ? $this->AESdecrypt($aes->first_name, hex2bin($aes->key), hex2bin($aes->iv)) . ' ' . $this->AESdecrypt($aes->last_name, hex2bin($aes->key), hex2bin($aes->iv)) : null;
    // Check if biodata is complete
    $is_biodata_complete = $aes || $des || $rc4;

    return view('dashboard', compact('aes', 'des', 'rc4', 'is_biodata_complete', 'decrypted_aes_fullname'));
}

    public function seeFriends()
    {
        $aes = Aes::where('user_id', Auth::user()->id)->get();
        $usernames = User::select('users.id', 'users.name')
                            ->join('aes', 'users.id', '=', 'aes.user_id')
                            ->where('users.id', '!=', Auth::user()->id)
                            ->get();
        return view('friends', compact('usernames', 'aes'));
    }
    // Display the create form
    public function create()
    {
        $aes = Aes::where('user_id', Auth::user()->id)->get();
        if (!$aes->isEmpty()) {
            return redirect('/biodata/update');
        }
        return view('biodata.create', compact('aes'));
    }

    public function edit()
    {
        // Fetch encrypted data for the authenticated user
        $aes = Aes::where('user_id', Auth::user()->id)->firstOrFail();

        // Decrypt the first name, last name, and NIK
        $decrypted_first_name = $this->AESdecrypt($aes->first_name, hex2bin($aes->key), hex2bin($aes->iv));
        $decrypted_last_name = $this->AESdecrypt($aes->last_name, hex2bin($aes->key), hex2bin($aes->iv));
        $decrypted_nik = $this->AESdecrypt($aes->nik, hex2bin($aes->key), hex2bin($aes->iv));

        // Pass decrypted values to the view
        return view('biodata.update', compact('decrypted_first_name', 'decrypted_last_name', 'decrypted_nik'));
    }

    function ensureDirectoryExists($path) {
        if (!is_dir($path)) {
            if (!mkdir($path, 0755, true)) {
                throw new \RuntimeException(sprintf('Directory "%s" was not created', $path));
            }
        }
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

        $this->ensureDirectoryExists('app/public/id_card');
        $this->ensureDirectoryExists('app/public/document');
        $this->ensureDirectoryExists('app/public/video');
        $this->ensureDirectoryExists('app/public/id_card/aes/');
        $this->ensureDirectoryExists('app/public/id_card/des/');
        $this->ensureDirectoryExists('app/public/id_card/rc4/');
        $this->ensureDirectoryExists('app/public/document/aes/');
        $this->ensureDirectoryExists('app/public/document/des/');
        $this->ensureDirectoryExists('app/public/document/rc4/');
        $this->ensureDirectoryExists('app/public/video/aes/');
        $this->ensureDirectoryExists('app/public/video/des/');
        $this->ensureDirectoryExists('app/public/video/rc4/');

        // File handling
        $id_card_file = $request->file('id_card');
        $document_file = $request->file('document_file');
        $video_file = $request->file('video_file');

        $id_card_new = date('ymdhis') . "." . $id_card_file->extension();
        $document_new = date('ymdhis') . "." . $document_file->extension();
        $video_new = date('ymdhis') . "." . $video_file->extension();

        // Store the files temporarily
        $id_card_file->storeAs('public/id_card/aes', $id_card_new);
        $id_card_file->storeAs('public/id_card/des', $id_card_new);
        $id_card_file->storeAs('public/id_card/rc4', $id_card_new);
        $document_file->storeAs('public/document/aes', $document_new);
        $document_file->storeAs('public/document/des', $document_new);
        $document_file->storeAs('public/document/rc4', $document_new);
        $video_file->storeAs('public/video/aes', $video_new);
        $video_file->storeAs('public/video/des', $video_new);
        $video_file->storeAs('public/video/rc4', $video_new);

        // Generate keys and IVs for encryption
        $key_des = random_bytes(16); // DES key (56-bit or 7 bytes)
        $iv_des = random_bytes(8);  // DES IV
        $key_rc4 = Str::random(16); // RC4 key
        $key_aes = random_bytes(32); // AES key for CBC mode
        $iv_aes = random_bytes(16); // AES IV

        // Encrypt individual fields for AES
        $first_name_aes = $this->AESencrypt($request->first_name, 0, $key_aes, $iv_aes);
        $last_name_aes = $this->AESencrypt($request->last_name, 0, $key_aes, $iv_aes);
        $nik_aes = $this->AESencrypt($request->nik, 0, $key_aes, $iv_aes);

        // Encrypt individual fields for DES
        $first_name_des = $this->Desencrypt($request->first_name, 0, $key_des, $iv_des);
        $last_name_des = $this->Desencrypt($request->last_name, 0, $key_des, $iv_des);
        $nik_des = $this->Desencrypt($request->nik, 0, $key_des, $iv_des);

        // Encrypt individual fields for RC4
        $first_name_rc4 = $this->Rc4encrypt($request->first_name, 0, $key_rc4);
        $last_name_rc4 = $this->Rc4encrypt($request->last_name, 0, $key_rc4);
        $nik_rc4 = $this->Rc4encrypt($request->nik, 0, $key_rc4);

        // Encrypt and store files (same encryption logic applies)
        $this->AESencrypt(storage_path('app/public/id_card/aes/' . $id_card_new), 1, $key_aes, $iv_aes);
        $this->AESencrypt(storage_path('app/public/document/aes/' . $document_new), 1, $key_aes, $iv_aes);
        $this->AESencrypt(storage_path('app/public/video/aes/' . $video_new), 1, $key_aes, $iv_aes);

        $this->DESencrypt(storage_path('app/public/id_card/des/' . $id_card_new), 1, $key_des, $iv_des);
        $this->DESencrypt(storage_path('app/public/document/des/' . $document_new), 1, $key_des, $iv_des);
        $this->DESencrypt(storage_path('app/public/video/des/' . $video_new), 1, $key_des, $iv_des);

        $this->RC4encrypt(storage_path('app/public/id_card/rc4/' . $id_card_new), 1, $key_rc4);
        $this->RC4encrypt(storage_path('app/public/document/rc4/' . $document_new), 1, $key_rc4);
        $this->RC4encrypt(storage_path('app/public/video/rc4/' . $video_new), 1, $key_rc4);

        // Save AES encrypted data
        Aes::create([
            'first_name' => $first_name_aes,
            'last_name' => $last_name_aes,
            'nik' => $nik_aes,
            'id_card' => $id_card_new,
            'document_file' => $document_new,
            'video_file' => $video_new,
            'key' => bin2hex($key_aes),
            'iv' => bin2hex($iv_aes),
            'user_id' => Auth::id(),
        ]);

        // Save DES encrypted data
        Des::create([
            'first_name' => base64_encode($first_name_des),
            'last_name' => base64_encode($last_name_des),
            'nik' => base64_encode($nik_des),
            'id_card' => $id_card_new,
            'document_file' => $document_new,
            'video_file' => $video_new,
            'key' => bin2hex($key_des),
            'iv' => bin2hex($iv_des),
            'user_id' => Auth::id(),
        ]);

        // Save RC4 encrypted data
        Rc4::create([
            'first_name' => base64_encode($first_name_rc4),
            'last_name' => base64_encode($last_name_rc4),
            'nik' => base64_encode($nik_rc4),
            'id_card' => $id_card_new,
            'document_file' => $document_new,
            'video_file' => $video_new,
            'key' => $key_rc4,
            'user_id' => Auth::id(),
        ]);

        return redirect('/dashboard');
    }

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
        
        $this->ensureDirectoryExists('app/public/id_card');
        $this->ensureDirectoryExists('app/public/document');
        $this->ensureDirectoryExists('app/public/video');
        $this->ensureDirectoryExists('app/public/id_card/aes/');
        $this->ensureDirectoryExists('app/public/id_card/des/');
        $this->ensureDirectoryExists('app/public/id_card/rc4/');
        $this->ensureDirectoryExists('app/public/document/aes/');
        $this->ensureDirectoryExists('app/public/document/des/');
        $this->ensureDirectoryExists('app/public/document/rc4/');
        $this->ensureDirectoryExists('app/public/video/aes/');
        $this->ensureDirectoryExists('app/public/video/des/');
        $this->ensureDirectoryExists('app/public/video/rc4/');
        
        // Retrieve existing records
        $aes = Aes::where('user_id', Auth::user()->id)->firstOrFail();
        $des = Des::where('user_id', Auth::user()->id)->firstOrFail();
        $rc4 = Rc4::where('user_id', Auth::user()->id)->firstOrFail();
        
        // Encrypt and update first_name, last_name, and nik
        $first_name_aes = $this->AESencrypt($request->first_name, 0, hex2bin($aes->key), hex2bin($aes->iv));
        $last_name_aes = $this->AESencrypt($request->last_name, 0, hex2bin($aes->key), hex2bin($aes->iv));
        $nik_aes = $this->AESencrypt($request->nik, 0, hex2bin($aes->key), hex2bin($aes->iv));
        
        $first_name_des = $this->Desencrypt($request->first_name, 0, hex2bin($des->key), hex2bin($des->iv));
        $last_name_des = $this->Desencrypt($request->last_name, 0, hex2bin($des->key), hex2bin($des->iv));
        $nik_des = $this->Desencrypt($request->nik, 0, hex2bin($des->key), hex2bin($des->iv));
        
        $first_name_rc4 = $this->Rc4encrypt($request->first_name, 0, $rc4->key);
        $last_name_rc4 = $this->Rc4encrypt($request->last_name, 0, $rc4->key);
        $nik_rc4 = $this->Rc4encrypt($request->nik, 0, $rc4->key);
        
        // Update the encrypted data in the database
        $aes->first_name = $first_name_aes;
        $aes->last_name = $last_name_aes;
        $aes->nik = $nik_aes;
        
        $des->first_name = base64_encode($first_name_des);
        $des->last_name = base64_encode($last_name_des);
        $des->nik = base64_encode($nik_des);
        
        $rc4->first_name = base64_encode($first_name_rc4);
        $rc4->last_name = base64_encode($last_name_rc4);
        $rc4->nik = base64_encode($nik_rc4);
        
        // Update files if provided
        if ($request->hasFile('id_card')) {
            $id_card_file = $request->file('id_card');
            $id_card_new = date('ymdhis') . "." . $id_card_file->extension();
            $id_card_file->storeAs('public/id_card/aes', $id_card_new);
            $id_card_file->storeAs('public/id_card/des', $id_card_new);
            $id_card_file->storeAs('public/id_card/rc4', $id_card_new);
            
            $this->AESencrypt(storage_path('app/public/id_card/aes/' . $id_card_new), 1, hex2bin($aes->key), hex2bin($aes->iv));
            $this->Desencrypt(storage_path('app/public/id_card/des/' . $id_card_new), 1, hex2bin($des->key), hex2bin($des->iv));
            $this->Rc4encrypt(storage_path('app/public/id_card/rc4/' . $id_card_new), 1, $rc4->key);
            
            $aes->id_card = $id_card_new;
            $des->id_card = $id_card_new;
            $rc4->id_card = $id_card_new;
        }
    
        if ($request->hasFile('document_file')) {
            $document_file = $request->file('document_file');
            $document_new = date('ymdhis') . "." . $document_file->extension();
            $document_file->storeAs('public/document/aes', $document_new);
            $document_file->storeAs('public/document/des', $document_new);
            $document_file->storeAs('public/document/rc4', $document_new);
            
            $this->AESencrypt(storage_path('app/public/document/aes/' . $document_new), 1, hex2bin($aes->key), hex2bin($aes->iv));
            $this->Desencrypt(storage_path('app/public/document/des/' . $document_new), 1, hex2bin($des->key), hex2bin($des->iv));
            $this->Rc4encrypt(storage_path('app/public/document/rc4/' . $document_new), 1, $rc4->key);
            
            $aes->document_file = $document_new;
            $des->document_file = $document_new;
            $rc4->document_file = $document_new;
        }
        
        if ($request->hasFile('video_file')) {
            $video_file = $request->file('video_file');
            $video_new = date('ymdhis') . "." . $video_file->extension();
            $video_file->storeAs('public/video/aes', $video_new);
            $video_file->storeAs('public/video/des', $video_new);
            $video_file->storeAs('public/video/rc4', $video_new);
            
            $this->AESencrypt(storage_path('app/public/video/aes/' . $video_new), 1, hex2bin($aes->key), hex2bin($aes->iv));
            $this->Desencrypt(storage_path('app/public/video/des/' . $video_new), 1, hex2bin($des->key), hex2bin($des->iv));
            $this->Rc4encrypt(storage_path('app/public/video/rc4/' . $video_new), 1, $rc4->key);
    
            $aes->video_file = $video_new;
            $des->video_file = $video_new;
            $rc4->video_file = $video_new;
        }
    
        // Save the updates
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

    // AES decryption method
    public function AESdecrypt($ciphertext, $key, $iv)
    {
        $start_usage = getrusage();
        return openssl_decrypt($ciphertext, 'aes-256-cbc', $key, 0, $iv);
        $end_usage = getrusage();

        // Output user run time and system run time from usage statistics
        $user_time = $end_usage["ru_utime.tv_sec"] - $start_usage["ru_utime.tv_sec"];
        $user_time += ($end_usage["ru_utime.tv_usec"] - $start_usage["ru_utime.tv_usec"]) / 1000000;

        $system_time = $end_usage["ru_stime.tv_sec"] - $start_usage["ru_stime.tv_sec"];
        $system_time += ($end_usage["ru_stime.tv_usec"] - $start_usage["ru_stime.tv_usec"]) / 1000000;

        error_log("AES Decryption user run time : " . $user_time . " second");
        error_log("AES Decryption system run time : " . $system_time . " second");

        $total_time = $user_time + $system_time;
        error_log("AES Decryption total time : " . $total_time . " second");
    }

    // DES encryption using openssl_encrypt
    public function Desencrypt($data, $is_file, $key, $iv)
    {
        if ($is_file == 1) {
            $plaintext = file_get_contents($data);
        } else {
            $plaintext = $data;
        }

        $ciphertext = openssl_encrypt($plaintext, 'des-ede3-cbc', $key, OPENSSL_RAW_DATA, $iv);

        if ($is_file == 1) {
            file_put_contents($data, $ciphertext);
        } else {
            return $ciphertext; 
        }
    }

    // DES decryption method
    public function Desdecrypt($ciphertext, $key, $iv)
    {
        return openssl_decrypt($ciphertext, 'des-ede3-cbc', $key, OPENSSL_RAW_DATA, $iv);
    }

    // RC4 encryption (custom implementation)
    public function Rc4encrypt($data, $is_file, $key)
    {
        if ($is_file == 1) {
            $plaintext = file_get_contents($data);
        } else {
            $plaintext = $data;
        }

        $cipher = '';
        $keyLength = strlen($key);
        $S = range(0, 255);
        $j = 0;

        for ($i = 0; $i < 256; $i++) {
            $j = ($j + $S[$i] + ord($key[$i % $keyLength])) % 256;
            $temp = $S[$i];
            $S[$i] = $S[$j];
            $S[$j] = $temp;
        }

        $i = $j = 0;
        for ($n = 0; $n < strlen($plaintext); $n++) {
            $i = ($i + 1) % 256;
            $j = ($j + $S[$i]) % 256;
            $temp = $S[$i];
            $S[$i] = $S[$j]; 
            $S[$j] = $temp;

            $K = $S[($S[$i] + $S[$j]) % 256];
            $cipher .= chr(ord($plaintext[$n]) ^ $K);
        }
        
        if ($is_file == 1) {
            file_put_contents($data, $cipher);
        } else {
            return $cipher;
        }
    }

    public function Rc4decrypt($data, $key)
    {
        $plaintext = '';
        $keyLength = strlen($key);
        $S = range(0, 255);
        $j = 0;

        for ($i = 0; $i < 256; $i++) {
            $j = ($j + $S[$i] + ord($key[$i % $keyLength])) % 256;
            $temp = $S[$i];
            $S[$i] = $S[$j];
            $S[$j] = $temp;
        }

        $i = $j = 0;
        for ($n = 0; $n < strlen($data); $n++) {
            $i = ($i + 1) % 256;
            $j = ($j + $S[$i]) % 256;
            $temp = $S[$i];
            $S[$i] = $S[$j]; 
            $S[$j] = $temp;

            $K = $S[($S[$i] + $S[$j]) % 256];
            $plaintext .= chr(ord($data[$n]) ^ $K);
        }
        
        return $plaintext;
    }
    
    // Download encrypted files
    // Download encrypted files and decrypt before sending
public function download($algo, $type, $id)
{   
    // Change value to enable profiler
    $profileEncrypt = true;

    // Start calculating usage statistics (if profiler is on)
    if($profileEncrypt){
        $start_usage = getrusage();
    }
    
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

    $file_path = storage_path('app/public/' . $type . '/' . $algo . '/' . $model->$file_column);
    
    // Decrypt the file content before downloading (if profiler is on, it will decrypt more than once to get avg decrypt time)
    $decrypted_content = null;

    if($profileEncrypt) {     
            if ($algo == 'aes') {
                for ($i = 0; $i < 200; $i++) {
                    $decrypted_content = $this->AESdecrypt(file_get_contents($file_path), hex2bin($model->key), hex2bin($model->iv));
                }
            } elseif ($algo == 'des') {
                for ($i = 0; $i < 10; $i++) {
                    $decrypted_content = $this->Desdecrypt(file_get_contents($file_path), hex2bin($model->key), hex2bin($model->iv));
                }
            } elseif ($algo == 'rc4') {
                for ($i = 0; $i < 3; $i++) {
                    $decrypted_content = $this->Rc4decrypt(file_get_contents($file_path), $model->key);
                }
            }
    } else {
        if ($algo == 'aes') {
            $decrypted_content = $this->AESdecrypt(file_get_contents($file_path), hex2bin($model->key), hex2bin($model->iv));
        } elseif ($algo == 'des') {
            $decrypted_content = $this->Desdecrypt(file_get_contents($file_path), hex2bin($model->key), hex2bin($model->iv));
        } elseif ($algo == 'rc4') {
            $decrypted_content = $this->Rc4decrypt(file_get_contents($file_path), $model->key);
        }
    }

    // Save the decrypted content to a temporary file for download
    $temp_path = storage_path('app/public/' . $model->$file_column);
    file_put_contents($temp_path, $decrypted_content);
    
    // get end time
    if($profileEncrypt) {
        $end_usage = getrusage();

        $totaluserTimeMs = ($end_usage['ru_utime.tv_sec'] - $start_usage['ru_utime.tv_sec']) * 1000;
        $totaluserTimeMs += ($end_usage['ru_utime.tv_usec'] - $start_usage['ru_utime.tv_usec']) / 1000;

        $totalsystemTimeMs = ($end_usage['ru_stime.tv_sec'] - $start_usage['ru_stime.tv_sec']) * 1000;
        $totalsystemTimeMs += ($end_usage['ru_stime.tv_usec'] - $start_usage['ru_stime.tv_usec']) / 1000;
        
        $totalTimeMs = $totaluserTimeMs + $totalsystemTimeMs;

        $simloop = "";
        if ($algo == 'aes') {
            $simloop = 200;
        } elseif ($algo == 'des') {
            $simloop = 10;
        } elseif ($algo == 'rc4') {
            $simloop = 3;
        }

        $avgtotaluserTimeMs = $totaluserTimeMs / $simloop;
        $avgtotalsystemTimeMs = $totalsystemTimeMs / $simloop;
        $avgtotalTimeMs = $totalTimeMs / $simloop;


        error_log($algo . " time to decrypt " . $type . " Result:" );
        error_log("Average Decryption user run time : " . $avgtotaluserTimeMs . " Milisecond");
        error_log("Average Decryption system run time : " . $avgtotalsystemTimeMs . " Milisecond");
        error_log("Average Decryption total time : " . $avgtotalTimeMs . " Milisecond");
        error_log("");
    }

    return response()->download($temp_path)->deleteFileAfterSend(true);
}

}
