<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use PragmaRX\Google2FALaravel\Support\Authenticator;
use PragmaRX\Google2FA\Google2FA;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Support\Facades\Auth;

class TwoFactorController extends Controller
{
    // Show QR code to set up 2FA
    public function setup()
    {
        $user = Auth::user();
        $google2fa = new Google2FA();

        if (!$user->google2fa_secret) {
            $user->google2fa_secret = $google2fa->generateSecretKey();
            $user->save();
        }

        $qrCodeUrl = $google2fa->getQRCodeUrl(
            config('app.name'),
            $user->email,
            $user->google2fa_secret
        );
        $renderer = new ImageRenderer(
            new RendererStyle(200),
            new SvgImageBackEnd()
        );
        $writer = new Writer($renderer);
        $qrCodeSvg = $writer->writeString($qrCodeUrl);
        return view('two-factor.setup', compact('qrCodeSvg'));
    }

    // Confirm the code and enable 2FA
    public function enable(Request $request)
    {
        $request->validate(['one_time_password' => 'required']);

        $google2fa = new Google2FA();
        $user = Auth::user();

        $valid = $google2fa->verifyKey($user->google2fa_secret, $request->one_time_password);

        if ($valid) {
            $user->two_factor_enabled = true;
            $user->save();
            return redirect()->route('dashboard')->with('success', 'Two-factor authentication enabled.');
        }

        return back()->withErrors(['one_time_password' => 'Invalid code. Please try again.']);
    }

    // Show login-time verification form
    public function verify()
    {
        return view('two-factor.verify');
    }

    // Check the code at login time
    public function check(Request $request)
    {
        $request->validate(['one_time_password' => 'required']);

        $google2fa = new Google2FA();
        $user = Auth::user();

        $valid = $google2fa->verifyKey($user->google2fa_secret, $request->one_time_password);

        if ($valid) {
            session(['2fa_passed' => true]);
            return redirect()->route('dashboard');
        }

        return back()->withErrors(['one_time_password' => 'Invalid code. Please try again.']);
    }

    // Disable 2FA
    public function disable()
    {
        $user = Auth::user();
        $user->two_factor_enabled = false;
        $user->google2fa_secret = null;
        $user->save();

        return back()->with('success', 'Two-factor authentication disabled.');
    }
}