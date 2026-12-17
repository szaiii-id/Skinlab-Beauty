<?php

namespace Tests\Feature\Security;

use App\Http\Requests\StoreOrderReturnRequest;
use App\Support\UploadRules;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class UploadValidationTest extends TestCase
{
    public function test_image_rule_rejects_decompression_bombs(): void
    {
        $file = UploadedFile::fake()->image('besar.jpg', 5000, 5000);

        $validator = Validator::make(
            ['image' => $file],
            ['image' => UploadRules::image()],
        );

        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('image', $validator->errors()->toArray());
    }

    public function test_image_rule_accepts_a_normal_photo(): void
    {
        $file = UploadedFile::fake()->image('normal.webp', 800, 600);

        $validator = Validator::make(
            ['image' => $file],
            ['image' => UploadRules::image()],
        );

        $this->assertTrue($validator->passes());
    }

    public function test_stored_extension_comes_from_content_not_client_filename(): void
    {
        $file = UploadedFile::fake()->image('gambar.php.jpg', 40, 40);

        $this->assertSame('jpg', UploadRules::extension($file));
    }

    public function test_return_evidence_rule_caps_upload_size_and_uses_indonesian_copy(): void
    {
        $rules = (new StoreOrderReturnRequest)->rules();
        $messages = (new StoreOrderReturnRequest)->messages();

        $this->assertStringContainsString('max:10240', $rules['evidence']);
        $this->assertStringNotContainsString('English', json_encode($messages));
        $this->assertMatchesRegularExpression('/[a-zA-Z]/', $messages['evidence.max']);
        $this->assertStringNotContainsString('Maximum file size', $messages['evidence.max']);
    }
}
