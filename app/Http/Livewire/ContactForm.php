<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use App\Mail\ContactMail;

class ContactForm extends Component
{
    public $firstName;
    public $lastName;
    public $email;
    public $subject;
    public $message;

    // Anti-bot honeypot and time-gate fields
    public $b_hp_name = '';
    public $website_url = '';
    public $formLoadedAt;

    protected $rules = [
        'firstName' => 'required|string',
        'lastName' => 'required|string',
        'email' => 'required|email',
        'subject' => 'required',
        'message' => 'required|string',
    ];

    public function mount()
    {
        $this->formLoadedAt = microtime(true);
    }
    
    public function render()
    {
        return view('livewire.contact-form');
    }

    public function sendMessage()
    {
        // 1. Honeypot trap: if bot filled hidden fields, silently discard
        if (!empty($this->b_hp_name) || !empty($this->website_url)) {
            session()->flash('success', 'Your message has been sent successfully.');
            $this->reset(['firstName', 'lastName', 'email', 'subject', 'message', 'b_hp_name', 'website_url']);
            return;
        }

        // 2. Time-gate: reject superhumanly fast automated submissions (< 2.0s)
        if (!empty($this->formLoadedAt) && (microtime(true) - (float) $this->formLoadedAt) < 2.0) {
            session()->flash('success', 'Your message has been sent successfully.');
            $this->reset(['firstName', 'lastName', 'email', 'subject', 'message', 'b_hp_name', 'website_url']);
            return;
        }

        $this->validate();

        // 3. Rate limiting per IP (max 5 submissions per hour)
        $throttleKey = 'contact_form:' . request()->ip();
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            session()->flash('success', 'Your message has been sent successfully.');
            $this->reset(['firstName', 'lastName', 'email', 'subject', 'message', 'b_hp_name', 'website_url']);
            return;
        }
        RateLimiter::hit($throttleKey, 3600);

        // 4. Blacklisted disposable / bot test email domains
        $emailParts = explode('@', $this->email);
        $emailDomain = strtolower(end($emailParts));
        $blacklistedDomains = [
            'formtests.info', 'mailinator.com', 'guerrillamail.com', 'tempmail.com',
            '10minutemail.com', 'throwawaymail.com', 'yopmail.com', 'sharklasers.com',
            'dispostable.com', 'trashmail.com', 'getairmail.com', 'test.com', 'example.com'
        ];
        if (in_array($emailDomain, $blacklistedDomains)) {
            session()->flash('success', 'Your message has been sent successfully.');
            $this->reset(['firstName', 'lastName', 'email', 'subject', 'message', 'b_hp_name', 'website_url']);
            return;
        }

        // 5. Keyword filter for unsolicited book promotion, cover design, and cold agency marketing
        $combinedText = strtolower(
            ($this->firstName ?? '') . ' ' .
            ($this->lastName ?? '') . ' ' .
            ($this->subject ?? '') . ' ' .
            ($this->message ?? '')
        );

        $solicitationKeywords = [
            'book cover', 'cover design', 'cover redesign', 'book designer',
            'illustrator', 'illustration', 'illustrations', 'book illustration',
            'book promotion', 'promote your book', 'promote books', 'book marketing',
            'marketing agency', 'digital marketing agency', 'seo service', 'seo ranking',
            'kdp publishing', 'amazon kdp', 'kdp ranking', 'bestseller campaign',
            'bestseller ranking', 'amazon review', 'book review service', 'formatting and publishing',
            'publish your book', 'ghostwriting', 'ghostwriter', 'audiobook narration',
            'wikipedia page', 'wiki page creation', 'guest post', 'press release distribution',
            'social media marketing agency', 'increase your book sales', 'get your book into stores',
            'graphic designer', 'portfolio link', 'design portfolio', 'freelance designer'
        ];

        foreach ($solicitationKeywords as $kw) {
            if (str_contains($combinedText, $kw)) {
                // Silently discard unsolicited commercial pitch (pretend success to avoid retries)
                session()->flash('success', 'Your message has been sent successfully.');
                $this->reset(['firstName', 'lastName', 'email', 'subject', 'message', 'b_hp_name', 'website_url']);
                return;
            }
        }

        $data = [
            'firstName' => $this->firstName,
            'lastName' => $this->lastName,
            'email' => $this->email,
            'subject' => $this->subject,
            'message' => $this->message,
        ];

        Mail::to('contact@bimboilori.com')->send(new ContactMail($data));

        session()->flash('success', 'Your message has been sent successfully.');
        $this->reset(['firstName', 'lastName', 'email', 'subject', 'message', 'b_hp_name', 'website_url']);
    }

    public function subscribe()
    {
        $this->validate([
            'newsletterEmail' => 'required|email',
        ]);

        Mail::to('contact@bimboilori.com')->send(new NewsletterMail($this->newsletterEmail));

        $this->newsletterMessage = 'Thanks for subscribing!';
        $this->reset('newsletterEmail');
    }
    
}
