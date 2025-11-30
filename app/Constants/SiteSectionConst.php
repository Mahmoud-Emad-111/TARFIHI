<?php

namespace App\Constants;

class SiteSectionConst{
    const BREADCRUMB_SECTION      = "Breadcrumb Section";
    const BANNER_SECTION          = "Banner Section";
    const GALLERY_SECTION         = "Gallery Section";
    const HELPCENTER_SECTION      = "Help Center Section";
    const AGENT_SECTION           = "Agent Section";
    const TESTIMONIALS_SECTION    = "testimonials Section";
    const BRAND_SECTION           = "Brand Section";
    const ABOUT_US_SECTION        = "About Us Section";
    const SERVICES_SECTION        = "Services Section";
    const FEATURE_SECTION         = "Feature Section";
    const CLIENT_FEEDBACK_SECTION = "Client Feedback Section";
    const ANNOUNCEMENT_SECTION    = "Announcement Section";
    const HOW_IT_WORK_SECTION     = "How It Work";
    const FOOTER_SECTION          = "Footer Section";
    const ABOUT_PAGE_SECTION      = "About Page Section";
    const CONTACT_US_SECTION      = "Contact Us Section";
    const LOGIN_SECTION           = "Login Section";
    const REGISTER_SECTION        = "Register Section";

    const SOLUTIONS_SECTION   = "Solutions Section";
    const MONITORING_SECTION  = "Monitoring Section";
    const BEST_ITEM_SECTION   = "Best Item Section";
    const LATEST_ITEM_SECTION = "Latest Item Section";
    const GLANCE_SECTION      = "Glance Section";
    const INTRO_SECTION       = "Intro Section";


    const NOT_DISPLAY_COOKIE_SECTION     = "site_cookie";
    const NOT_DISPLAY_LOGIN_SECTION      = "login-section";
    const NOT_DISPLAY_REGISTER_SECTION   = "register-section";
    const NOT_DISPLAY_FOOTER_SECTION     = "footer-section";
    const NOT_DISPLAY_GLANCE_SECTION     = "glance-section";
    const NOT_DISPLAY_BANNER_SECTION     = "banner-section";
    const NOT_DISPLAY_BREADCRUMB_SECTION = "breadcrumb-section";
    const NOT_DISPLAY_CONTACT_SECTION = "contact-us-section";

    public static function notDisplaySections(): array{
        return [
            self::NOT_DISPLAY_COOKIE_SECTION,
            self::NOT_DISPLAY_LOGIN_SECTION,
            self::NOT_DISPLAY_REGISTER_SECTION,
            self::NOT_DISPLAY_FOOTER_SECTION,
            self::NOT_DISPLAY_GLANCE_SECTION,
            self::NOT_DISPLAY_BANNER_SECTION,
            self::NOT_DISPLAY_BREADCRUMB_SECTION,
            self::NOT_DISPLAY_CONTACT_SECTION,
        ];
    }

}
