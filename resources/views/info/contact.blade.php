@extends('layouts.info')
@section('title', 'Contact Us')
@section('intro', 'Send the platform team a question about your account, billing, a payment or your privacy.')

@section('content')
    <section class="mb-6 rounded-xl border border-slate-200 bg-slate-50/80 p-4 text-sm text-slate-700">
        <div class="grid gap-3 sm:grid-cols-2">
            <div>
                <p class="font-semibold text-slate-900">Happy Pay (Happay)</p>
                <p class="mt-0.5">
                    Operated by <a href="https://www.thecloudlink.in/" target="_blank" rel="noopener" class="font-medium text-brand-700 hover:underline">The Cloud Link</a>
                    — a unit of <a href="https://sv.thecloudlink.in/" target="_blank" rel="noopener" class="font-medium text-brand-700 hover:underline">Siddhi Vinayak</a>
                </p>
                <p class="mt-1 text-xs text-slate-500">Rajpur Sonarpur, West Bengal · Connecting Ideas. Creating Technology.</p>
            </div>
            <div class="space-y-1 sm:text-right">
                <p><strong>WhatsApp / Phone:</strong> <a href="https://wa.me/919547110730" target="_blank" rel="noopener" class="text-brand-700 hover:underline">+91 95471 10730</a></p>
                <p><strong>Support Email:</strong> <a href="mailto:hiisupriya@gmail.com" class="text-brand-700 hover:underline">hiisupriya@gmail.com</a></p>
                <p class="text-xs text-slate-500"><strong>Organisation Email:</strong> <a href="mailto:org.siddhivinayak@gmail.com" class="hover:underline">org.siddhivinayak@gmail.com</a></p>
            </div>
        </div>
    </section>

    @if(session('contact_sent'))
        <p class="info-success" role="status"><x-icon name="check-circle" /> Your message has reached the support inbox.</p>
    @endif
    <form id="contact-form" class="contact-form" method="POST" action="{{ route('contact.store') }}">
        @csrf
        @foreach (['name' => ['Your name', 'text', 100], 'email' => ['Email address', 'email', 254], 'subject' => ['Subject', 'text', 160]] as $field => [$label, $type, $limit])
            <div @class(['contact-wide' => $field === 'subject'])>
                <label for="contact-{{ $field }}" class="label">{{ $label }}</label>
                @php($value = old($field, $field === 'subject' ? '' : auth()->user()?->{$field}))
                <input class="input" id="contact-{{ $field }}" name="{{ $field }}" type="{{ $type }}" maxlength="{{ $limit }}" required
                    @if($field !== 'subject') autocomplete="{{ $field }}" @endif
                    @error($field) aria-invalid="true" aria-describedby="error-{{ $field }}" @enderror
                    value="{{ is_string($value) ? $value : '' }}">
                @error($field)<p class="contact-error" id="error-{{ $field }}">{{ $message }}</p>@enderror
            </div>
        @endforeach
        <div class="contact-wide">
            <label for="contact-message" class="label">Message</label>
            <textarea class="input" id="contact-message" name="message" rows="6" maxlength="4000" required
                aria-describedby="message-hint @error('message') error-message @enderror" @error('message') aria-invalid="true" @enderror>{{ is_string(old('message')) ? old('message') : '' }}</textarea>
            <p class="help" id="message-hint">An order or invoice number is enough. Keep passwords, API keys, OTPs and UPI PINs private.</p>
            @error('message')<p class="contact-error" id="error-message">{{ $message }}</p>@enderror
        </div>
        <div class="contact-actions contact-wide">
            <p>We use these details to handle your request. <a href="{{ route('privacy') }}">Privacy Policy</a></p>
            <div class="flex flex-wrap items-center gap-2.5">
                <button type="button" id="whatsapp-send-btn" class="btn btn-secondary">
                    Send via WhatsApp
                </button>
                <button type="submit" class="btn btn-primary">Send message <x-icon name="arrow-right" class="w-4 h-4" /></button>
            </div>
        </div>
    </form>

    <script>
        document.getElementById('whatsapp-send-btn')?.addEventListener('click', function () {
            const name = (document.getElementById('contact-name')?.value || '').trim();
            const email = (document.getElementById('contact-email')?.value || '').trim();
            const subject = (document.getElementById('contact-subject')?.value || '').trim();
            const message = (document.getElementById('contact-message')?.value || '').trim();

            if (!message) {
                document.getElementById('contact-message')?.focus();
                return;
            }

            const lines = [
                'Hello Happy Pay (Happay) Support,',
                name ? 'Name: ' + name : '',
                email ? 'Email: ' + email : '',
                subject ? 'Subject: ' + subject : '',
                '',
                message,
            ].filter(Boolean).join('\n');

            window.open('https://wa.me/919547110730?text=' + encodeURIComponent(lines), '_blank', 'noopener');
        });
    </script>
@endsection
