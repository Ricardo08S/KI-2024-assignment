<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aes;
use App\Models\Des;
use App\Models\Rc4;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DataController extends Controller
{
    public function firstname($id)
    {
        $aes = Aes::where('user_id', Auth::user()->id)->get();
        $user = User::where('id', $id)->first();
        $aesuser = Aes::where('id', $id)->first();
        return view('data.firstname', compact('aes', 'user', 'aesuser'));
    }

    public function lastname($id)
    {
        $aes = Aes::where('user_id', Auth::user()->id)->get();
        $user = User::where('id', $id)->first();
        $aesuser = Aes::where('id', $id)->first();
        return view('data.lastname', compact('aes', 'user', 'aesuser'));
    }

    public function nik($id)
    {
        $aes = Aes::where('user_id', Auth::user()->id)->get();
        $user = User::where('id', $id)->first();
        $aesuser = Aes::where('id', $id)->first();
        return view('data.nik', compact('aes', 'user', 'aesuser'));
    }

    public function idcard($id)
    {
        $aes = Aes::where('user_id', Auth::user()->id)->get();
        $user = User::where('id', $id)->first();
        $aesuser = Aes::where('id', $id)->first();
        return view('data.idcard', compact('aes', 'user', 'aesuser'));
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
