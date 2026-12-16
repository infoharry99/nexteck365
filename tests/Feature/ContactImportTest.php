<?php

namespace Tests\Feature;

use App\Models\Business;
use App\Models\Contact;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class ContactImportTest extends TestCase
{
    use DatabaseTransactions;

    public function test_contact_import_saves_phone_and_social_media_urls(): void
    {
        $business = Business::first();
        $user = User::where('business_id', $business->id)->first();

        $csvContent = implode("\n", [
            'Name,Email,Phone,Social Media URL,Instagram,Facebook,TikTok',
            'Elena Rostova,elena@novatech.io,+1-555-0199,https://x.com/novatech,https://instagram.com/novatech,https://facebook.com/novatech,https://tiktok.com/@novatech',
        ]);

        $file = UploadedFile::fake()->createWithContent('contacts.csv', $csvContent);

        $previewResponse = $this->actingAs($user)->post(route('business.imports.preview'), [
            'file' => $file,
        ]);

        $previewResponse->assertStatus(200);
        $previewResponse->assertSee('Phone Number');
        $previewResponse->assertSee('Social Media Account URL');
        $previewResponse->assertSee('Instagram URL');
        $previewResponse->assertSee('Facebook URL');
        $previewResponse->assertSee('TikTok URL');

        $storedPath = $file->store('temp_imports');

        $processResponse = $this->actingAs($user)->post(route('business.imports.process'), [
            'temp_path' => $storedPath,
            'file_name' => 'contacts.csv',
            'mapping' => [
                'name' => 'Name',
                'email' => 'Email',
                'phone' => 'Phone',
                'social_media_url' => 'Social Media URL',
                'instagram_url' => 'Instagram',
                'facebook_url' => 'Facebook',
                'tiktok_url' => 'TikTok',
            ],
        ]);

        $processResponse->assertRedirect(route('business.imports.index'));

        $contact = Contact::where('business_id', $business->id)
            ->where('email', 'elena@novatech.io')
            ->first();

        $this->assertNotNull($contact);
        $this->assertEquals('+1-555-0199', $contact->phone);
        $this->assertEquals('https://x.com/novatech', $contact->social_media_url);
        $this->assertEquals('https://instagram.com/novatech', $contact->instagram_url);
        $this->assertEquals('https://facebook.com/novatech', $contact->facebook_url);
        $this->assertEquals('https://tiktok.com/@novatech', $contact->tiktok_url);
    }
}
