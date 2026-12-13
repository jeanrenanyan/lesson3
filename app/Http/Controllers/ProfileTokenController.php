<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileTokenController extends Controller
{
    public function show(Request $request)
    {
        $tokens = $request->user()
            ->tokens()
            ->orderByDesc('created_at')
            ->get();

        return view('profile.show', compact('tokens'));
    }

    public function store(Request $request)
    {
        $token = $request->user()->createToken('web-profile');

        return redirect()
            ->route('profile.show')
            ->with('newAccessToken', $token->accessToken)
            ->with('status', 'OAuth2-токен создан. Скопируйте его сейчас: повторно показать секрет нельзя.');
    }

    public function destroy(Request $request, string $tokenId)
    {
        $token = $request->user()->tokens()->findOrFail($tokenId);
        $token->revoke();

        return redirect()
            ->route('profile.show')
            ->with('status', 'Токен отозван.');
    }
}
