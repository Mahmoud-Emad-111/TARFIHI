
@php
    $default = selectedLang();
    $default_lang = system_default_lang();
    $section_slug = Illuminate\Support\Str::slug(App\Constants\SiteSectionConst::HELPCENTER_SECTION);
    $help_center_section = App\Models\Admin\SiteSections::getData($section_slug)->first();
@endphp

<section class="call-to-action-section bg--gray ptb-60">
    <div class="container">
        <div class="call-to-action-wrapper">
            <div class="call-to-action-content">
                <h2 class="title">{{ $help_center_section?->value?->language?->$default->title ?? $help_center_section?->value?->language?->$default_lang->title  }}</h2>
                <p>{{ $help_center_section?->value?->language?->$default?->sub_title ?? $help_center_section?->value?->language?->$default_lang?->sub_title }}</p>
            </div>
            <div class="call-to-action-contact">
                <div class="call-to-action-contact-icon">
                    <i class="las la-phone-volume"></i>
                </div>
                <div class="call-to-action-contact-content">
                    <span class="sub-title">{{ $help_center_section?->value?->language->$default?->call_text ?? $help_center_section?->value?->language?->$default_lang->call_text }}</span>
                    <h2 class="title">{{ $help_center_section?->value?->language?->$default?->phone ?? $help_center_section?->value?->language?->$default_lang->phone }}</h2>
                    <div class="call-to-action-btn">
                        <a href="{{ Route('contact') }}" class="btn--base w-100">{{ $help_center_section?->value?->language?->$default?->button_name ?? $help_center_section?->value?->language?->$default_lang?->button_name }}</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
