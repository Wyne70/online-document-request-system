@php
    $firebaseWebConfig = [
        'apiKey' => env('FIREBASE_FRONTEND_API_KEY'),
        'authDomain' => env('FIREBASE_PROJECT_ID', 'msu-tcto-document-notification') . '.firebaseapp.com',
        'projectId' => env('FIREBASE_PROJECT_ID', 'msu-tcto-document-notification'),
        'storageBucket' => env('FIREBASE_PROJECT_ID', 'msu-tcto-document-notification') . '.firebasestorage.app',
        'messagingSenderId' => env('FIREBASE_MESSAGING_SENDER_ID', '240114438889'),
        'appId' => env('FIREBASE_APP_ID', '1:240114438889:web:7eae844b4c65a837f9d678'),
        'vapidKey' => env('FIREBASE_VAPID_KEY'),
    ];
@endphp
<meta name="firebase-config" content="{{ json_encode($firebaseWebConfig) }}">
