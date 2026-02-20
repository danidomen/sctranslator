@if(config('turnstile.enabled') && config('turnstile.site_key'))
<div class="mt-4">
    <div class="cf-turnstile" data-sitekey="{{ config('turnstile.site_key') }}" data-theme="light" data-size="normal"></div>
    <x-input-error :messages="$errors->get('cf-turnstile-response')" class="mt-2" />
</div>
@endif
