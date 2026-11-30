<?php

namespace Database\Seeders;

use App\Models\DocumentType;
use Illuminate\Database\Seeder;

class DocumentTypeSeeder extends Seeder
{
    public function run(): void
    {
        $documentTypes = [
            [
                'name' => 'Transcript of Records (TOR)',
                'description' => 'Official record of a student\'s academic performance and grades.',
                'processing_fee' => 0.00,
                'processing_days' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Certificate of Registration (COR)',
                'description' => 'Official document showing a student\'s current enrollment and registered subjects.',
                'processing_fee' => 0.00,
                'processing_days' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Certificate of Good Moral Character',
                'description' => 'Official certification of a student\'s good moral standing.',
                'processing_fee' => 0.00,
                'processing_days' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($documentTypes as $documentType) {
            DocumentType::firstOrCreate(
    ['name' => $documentType['name']],
    $documentType
);
        }
    }
}
