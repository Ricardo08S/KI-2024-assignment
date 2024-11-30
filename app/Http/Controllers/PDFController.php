<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use phpseclib3\Crypt\RSA;
use App\Models\User;
use App\Models\Aes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;


class PDFController extends Controller
{
   public function generateKey($id)
   {
      $private = RSA::createKey(4096);
      $public = $private->getPublicKey();

      $user = User::findorfail($id);

      $user->update([
          'private_key' => $private,
          'public_key' => $public
      ]);
   }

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


   public function AESdecrypt($data, $key, $iv, $is_file)
   {
      $ciphertext = file_get_contents($data);
      $plaintext = openssl_decrypt($ciphertext, 'AES-256-CBC', $key, 0, $iv);
        if ($is_file == 1)
            file_put_contents($data, $plaintext);
        else
            return $plaintext;
   }
   
   public function sign($id)
   {
      $user = User::findorfail($id);
      if ($user->is_signed) {
         return redirect()->back()->with('error', 'Already Signed !');
      }
      if ($user->private_key == null && $user->public_key == null) {
         $this->generateKey($id);
      }
      $userAes = Aes::where('user_id', Auth::user()->id)->firstOrFail();
      $document = $userAes->document_file;

      if (substr($document, -4) != ".pdf")
         return redirect()->back()->with('error', 'Your Document is not PDF !');

      $filePath = storage_path('app/public/document/aes/' . $document);

      $AESKey = $userAes->key;
      $iv = $userAes->iv;
      
      $dehashedValue = $this->AESdecrypt($filePath, hex2bin($AESKey), hex2bin($iv), 0);
      
      $digest = hash('sha256', $dehashedValue);
      $digitalSign = null;

      $success = openssl_private_encrypt($digest, $digitalSign, $user->private_key, OPENSSL_PKCS1_PADDING);

      $digitalSign = base64_encode($digitalSign);
      $data = $dehashedValue . 'Signature:' . $digitalSign;

      $user->update(['is_signed' => 1]);

      file_put_contents($filePath, $data);

      // $this->AESencrypt($filePath, $AESKey, $iv, 1);
      $this->AESencrypt($filePath, 1, hex2bin($AESKey), hex2bin($iv));

      return redirect()->back()->with('success', 'Your PDF is Signed !');
      
   }  

   public function verify(Request $request, $id)
   {
      $content = file_get_contents($request->file('document'));
      $pos = strpos($content, 'Signature:');

      if ($pos !== false) {
          $doc = substr($content, 0, $pos);
          $digsign = substr($content, $pos + strlen('Signature:'));
         //  dd($doc);
          $digest = hash('sha256', $doc);
          $public_key = User::findOrFail($id)->public_key;
          $decrypted_digsign = null;
          openssl_public_decrypt(base64_decode($digsign), $decrypted_digsign, $public_key, OPENSSL_PKCS1_PADDING);

          return redirect()->back()->with(['status' => 'success', 'digest' => $digest, 'decrypted_digsign' => $decrypted_digsign]);
      } else {
          return redirect()->back()->with(['status' => 'failed', 'message' => 'Signature not found!']);
      }
   }
}
