<?php

namespace Tests\Feature;

use App\Mail\ContactMessage;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactPageTest extends TestCase
{
    public function test_contact_page_is_available_to_guests(): void
    {
        $response = $this->get(route('contact.show'));

        $response->assertOk();
        $response->assertSeeText('Contactos');
        $response->assertSeeText('Enviar mensagem');
    }

    public function test_contact_form_sends_message_to_configured_store_address(): void
    {
        Mail::fake();
        config(['services.contact.email' => 'store@example.com']);

        $response = $this->post(route('contact.store'), [
            'name' => 'Rita Silva',
            'email' => 'rita@example.com',
            'subject' => 'Estado da encomenda',
            'message' => 'Gostaria de saber o estado da minha encomenda.',
        ]);

        $response->assertRedirectToRoute('contact.show');
        $response->assertSessionHas('success');
        Mail::assertSent(ContactMessage::class, 'store@example.com');
        Mail::assertSent(ContactMessage::class, function (ContactMessage $mail): bool {
            return $mail->details['subject'] === 'Estado da encomenda'
                && $mail->details['email'] === 'rita@example.com'
                && $mail->hasReplyTo('rita@example.com');
        });
    }

    public function test_contact_form_rejects_invalid_email_and_missing_message(): void
    {
        Mail::fake();

        $response = $this->from(route('contact.show'))->post(route('contact.store'), [
            'name' => 'Rita Silva',
            'email' => 'invalid-email',
            'subject' => 'Dúvida',
            'message' => '',
        ]);

        $response->assertRedirectBackWithErrors(['email', 'message']);
        Mail::assertNothingSent();
    }
}
