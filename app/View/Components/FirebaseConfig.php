<?php

namespace App\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

/**
 * Exposes ONLY the public Firebase web config (apiKey, projectId, appId,
 * VAPID public key) to the frontend. The service account private key never
 * leaves the server.
 */
class FirebaseConfig extends Component
{
    public function render(): View
    {
        return view('components.firebase-config');
    }
}
