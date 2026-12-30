<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Centralized English + Tamil bilingual dictionary and language helper.
 */
class AlQiyama_I18n {

	/**
	 * Resolve current customer-facing language ('default', 'en', or 'ta').
	 */
	public static function get_lang() {
		if ( isset( $_GET['lang'] ) ) {
			$q = sanitize_key( wp_unslash( $_GET['lang'] ) );
			if ( in_array( $q, [ 'default', 'en', 'ta' ], true ) ) {
				return $q;
			}
		}
		if ( isset( $_POST['lang'] ) ) {
			$p = sanitize_key( wp_unslash( $_POST['lang'] ) );
			if ( in_array( $p, [ 'default', 'en', 'ta' ], true ) ) {
				return $p;
			}
		}
		return 'default';
	}

	/**
	 * Keys rendered in Tamil when in 'default' bilingual mode (matching original site layout).
	 */
	public static function get_default_ta_keys() {
		return [
			'hero_highlight_line',
			'about_lead',
			'about_copy',
			'about_hl_title',
			'about_hl_desc',
			'about_motto',
			'about_bullet_1',
			'about_bullet_2',
			'about_bullet_3',
			'about_btn_rate',
			'about_btn_calc',
			'rate_f1_tag',
			'rate_f1_title',
			'rate_f1_desc',
			'rate_f2_tag',
			'rate_f2_title',
			'rate_f2_desc',
			'rate_f3_tag',
			'rate_f3_title',
			'rate_f3_desc',
		];
	}

	/**
	 * Return full translation dictionary for both languages.
	 */
	public static function get_dictionary() {
		return [
			'en' => [
				'seo_title'            => 'AL QIYAMAH GOLD — Old Gold Buying & Transparent Valuation',
				'promo_brand'          => 'AL QIYAMAH GOLD • TRUST IS OUR TREASURE',
				'promo_branches'       => 'Surandai • Sankarankovil • Alangulam • Kadayanallur',
				'brand_tagline'        => 'TRUST IS OUR TREASURE',
				'nav_about'            => 'About Us',
				'nav_rate'             => "Today's Rate",
				'nav_calculator'       => 'Calculator',
				'nav_process'          => 'How It Works',
				'nav_branches'         => 'Branches',
				'nav_contact'          => 'Contact',
				'nav_cta'              => 'Sell Old Gold',
				'mobile_nav_calc'      => 'Gold Calculator',
				'mobile_nav_process'   => 'How to Sell',
				'mobile_nav_branches'  => 'Our Branches',
				'mobile_nav_contact'   => 'Contact Us',
				'mobile_nav_cta'       => 'Calculate Gold Value',
				'menu_open_aria'       => 'Open menu',
				'lang_switcher_aria'   => 'Select language',
				'hero_eyebrow'         => 'AL QIYAMAH GOLD • TRUST IS OUR TREASURE',
				'hero_title'           => 'Get the Best Value for Your Old Gold!',
				'hero_subtitle'        => 'Looking to sell your old gold jewellery? Sell it to us and receive payment based on its evaluated value.',
				'hero_highlight_line'  => 'We Buy Old Gold Jewellery! Transparent gold evaluation and payment based on its assessed value.',
				'hero_cta_primary'     => "View Today's Gold Rate",
				'hero_cta_secondary'   => 'Sell Your Old Gold',
				'hero_trust_1_val'     => '100%',
				'hero_trust_1_lbl'     => 'Transparent Evaluation',
				'hero_trust_2_val'     => 'Live',
				'hero_trust_2_lbl'     => 'Daily Updated Rate',
				'hero_trust_3_val'     => '4 Branches',
				'hero_trust_3_lbl'     => 'Direct Inspection',
				'tile_1_tag'           => 'OLD GOLD BUYING',
				'tile_1_title'         => 'Sell Gold Ornaments',
				'tile_1_desc'          => "Direct purchase of old gold jewellery at today's rate.",
				'tile_2_tag'           => 'GOLD EVALUATION',
				'tile_2_title'         => 'Transparent Gold Evaluation',
				'tile_2_desc'          => 'Honest in-person evaluation for your old gold ornaments.',
				'tile_3_tag'           => '4 TRUSTED BRANCHES',
				'tile_3_title'         => 'In-Person Inspection',
				'tile_3_desc'          => 'Surandai • Sankarankovil • Alangulam • Kadayanallur',
				'about_eyebrow'        => 'ABOUT US',
				'about_tagline'        => 'Old Gold Purchase – Trust Is Our Treasure',
				'about_lead'           => 'Get the Best Value for Your Old Gold!',
				'about_copy'           => 'AL QIYAMAH GOLD purchases old gold jewellery directly from customers and offers payment based on its evaluated value. We are committed to trust, transparency and honest service.',
				'about_hl_title'       => 'We Buy Old Gold Jewellery!',
				'about_hl_desc'        => 'We evaluate your old gold jewellery and offer payment based on its assessed value.',
				'about_motto'          => 'Trust. Transparency. Honest Service.',
				'about_bullet_1'       => 'Direct purchase of old gold jewellery.',
				'about_bullet_2'       => 'Transparent gold evaluation.',
				'about_bullet_3'       => 'Payment based on the evaluated value.',
				'about_btn_rate'       => "View Today's Gold Rate",
				'about_btn_calc'       => 'Sell Your Old Gold',
				'about_bar_1_t'        => 'Trusted & Transparent',
				'about_bar_1_s'        => '100% Trust',
				'about_bar_2_t'        => 'Honest Evaluation',
				'about_bar_2_s'        => 'Evaluated Value Payment',
				'about_bar_3_t'        => 'Best Market Price',
				'about_bar_3_s'        => 'Fair Per-Gram Rate',
				'about_bar_4_t'        => 'Professional Service',
				'about_bar_4_s'        => 'Always With You',
				'rate_eyebrow'         => 'LIVE MARKET VALUATION',
				'rate_heading'         => "Today's Gold Rate",
				'rate_subtitle'        => 'Updated directly by our administration for fair, transparent old gold buying.',
				'rate_badge_live'      => 'LIVE ACTIVE RATE',
				'rate_badge_notice'    => 'RATE NOTICE',
				'rate_label'           => "TODAY'S GOLD RATE",
				'rate_unit_gram'       => '/ Gram',
				'rate_unit_g'          => '/ g',
				'rate_unavailable'     => 'Gold Rate Currently Unavailable',
				'rate_unavailable_sub' => 'Please check back shortly or contact your nearest branch.',
				'rate_applicable'      => 'Applicable Date:',
				'rate_updated'         => 'Updated',
				'rate_cta'             => 'Calculate Your Gold Value ›',
				'rate_f1_tag'          => 'PRECISION WEIGHING',
				'rate_f1_title'        => 'Honest Valuation for Every Gram of Your Gold',
				'rate_f1_desc'         => 'Whether you are selling antique ornaments, broken jewellery, or gold coins, our specialists weigh and verify your gold right in front of you with complete clarity.',
				'rate_f2_tag'          => 'TRANSPARENT PRICING',
				'rate_f2_title'        => 'Zero Hidden Charges',
				'rate_f2_desc'         => "Clear per-gram calculation based on today's published rate.",
				'rate_f3_tag'          => 'BRANCH ASSURANCE',
				'rate_f3_title'        => 'In-Person Verification',
				'rate_f3_desc'         => 'Purity & final purchase value confirmed transparently at our branch.',
				'rate_strip_1'         => '100% Transparent Market Rate',
				'rate_strip_2'         => 'Open & Accurate Weighing',
				'rate_strip_3'         => 'Direct Branch Inspection',
				'calc_heading'         => 'Gold Calculator',
				'calc_subtitle'        => 'Submit Your Old Gold Weight & Details',
				'calc_enter_weight'    => 'Enter Gold Weight (in grams)',
				'calc_weight_ph'       => 'e.g. 10 or 12.50',
				'calc_unit_grams'      => 'Grams',
				'calc_row_rate'        => "Today's Gold Rate",
				'calc_row_weight'      => 'Entered Weight',
				'calc_row_purity'      => 'Purity & Deductions',
				'calc_row_purity_val'  => 'Confirmed at branch inspection',
				'calc_row_est'         => 'Estimated Gold Value',
				'calc_disclaimer_lbl'  => 'Disclaimer:',
				'calc_disclaimer_text' => 'Final purchase value is subject to physical inspection and purity verification at your selected branch.',
				'form_title'           => 'Would You Like to Sell Your Old Gold Jewellery?',
				'form_subtitle'        => 'Complete the form to view your estimated gold value',
				'field_name'           => 'Your Name',
				'field_name_ph'        => 'Enter your full name',
				'field_mobile'         => 'Mobile Number',
				'field_mobile_ph'      => '10-digit mobile number (e.g. 9876543210)',
				'field_weight'         => 'Weight in Grams',
				'field_rate'           => "Today's Gold Price",
				'field_purity'         => 'Gold Purity',
				'field_purity_opt'     => '-- Select Purity --',
				'field_purchase_price' => 'Purchase Price',
				'field_branch'         => 'Select Your Branch',
				'field_branch_opt'     => '-- Choose Branch --',
				'btn_submit'           => 'Submit Inquiry ›',
				'btn_submitting'       => 'Submitting Inquiry...',
				'success_badge'        => 'INQUIRY SUBMITTED',
				'success_title'        => 'Your Inquiry Has Been Submitted Successfully.',
				'success_lbl_name'     => 'Customer Name:',
				'success_lbl_ref'      => 'Inquiry Reference:',
				'success_lbl_weight'   => 'Gold Weight:',
				'success_lbl_purity'   => 'Gold Purity:',
				'success_lbl_rate'     => "Today's Gold Price:",
				'success_lbl_purchase' => 'Purchase Price:',
				'success_lbl_total'    => 'Total Value:',
				'success_lbl_branch'   => 'Selected Branch:',
				'success_note'         => 'Final purchase value is subject to physical inspection and purity verification at your selected branch.',
				'btn_new_inquiry'      => 'Calculate Another Weight',
				'err_name'             => 'Please enter your full name.',
				'err_mobile_len'       => 'Enter all 10 digits',
				'err_mobile'           => 'Please enter a valid 10-digit Indian mobile number (starts with 6–9).',
				'err_weight'           => 'Please enter a valid gold weight greater than 0 grams.',
				'err_purity'           => 'Please select the gold purity.',
				'err_branch'           => 'Please select your preferred branch.',
				'err_rate_unavail'     => "Today's gold rate is currently unavailable for the selected purity.",
				'err_submit_fail'      => 'Unable to submit inquiry. Please try again.',
				'err_network'          => 'Network error while submitting inquiry. Please try again.',
				'ajax_success_sent'    => 'Our team will contact you shortly.',
				'ajax_success_fb'      => 'Your inquiry has been saved. Please contact your selected branch directly if needed.',
				'process_eyebrow'      => 'SIMPLE & TRANSPARENT',
				'process_heading'      => 'How It Works',
				'process_subtitle'     => 'Four simple steps from submitting your inquiry to receiving payment.',
				'step_1_title'         => 'Submit Your Inquiry',
				'step_1_desc'          => 'Enter your name, mobile number, and old gold weight in grams.',
				'step_2_title'         => 'Choose Your Nearest Branch',
				'step_2_desc'          => 'Select your preferred branch and submit to view your estimated gold value.',
				'step_3_title'         => 'Bring Gold for Evaluation',
				'step_3_desc'          => 'Bring your old gold jewellery to the selected branch for physical evaluation.',
				'step_4_title'         => 'Receive Payment',
				'step_4_desc'          => 'Receive payment based on the evaluated value after physical gold evaluation.',
				'branches_eyebrow'     => 'VISIT US',
				'branches_heading'     => 'Our Branches',
				'branches_subtitle'    => 'Choose your nearest AL QIYAMAH GOLD branch for physical gold inspection and verification.',
				'branch_loc_lbl'       => 'Location:',
				'branch_contact_lbl'   => 'Contact:',
				'branch_btn_dir'       => 'Get Directions',
				'branch_btn_contact'   => 'Contact',
				'contact_eyebrow'      => 'GET IN TOUCH',
				'contact_heading'      => 'Contact Us',
				'contact_subtitle'     => "Reach out to our team for today's gold rate, old gold evaluation inquiries, or branch directions.",
				'contact_card_title'   => 'Direct Business Contacts',
				'contact_card_lead'    => 'Speak directly with our branch specialists for transparent old gold valuation.',
				'contact_email_lbl'    => 'Email:',
				'contact_cta_tag'      => 'SELL OLD GOLD',
				'contact_cta_title'    => 'Ready to Value Your Gold?',
				'contact_cta_desc'     => 'Submit your old gold weight and details in our form to view your estimated gold value and connect with your preferred branch.',
				'contact_cta_btn1'     => 'Open Gold Calculator & Form',
				'contact_cta_btn2'     => 'Chat on WhatsApp',
				'footer_desc'          => 'Trusted old gold buying specialists purchasing old gold jewellery directly from customers with transparent live market rates, precision weighing, and branch evaluation.',
				'footer_disclaimer'    => "Note: Online calculator estimates are indicative based on today's rate. Final purchase value is subject to physical inspection and purity verification at your selected branch.",
				'footer_links_title'   => 'Quick Links',
				'footer_link_1'        => "Today's Gold Rate",
				'footer_link_2'        => 'Gold Value Calculator',
				'footer_link_3'        => 'How to Sell Old Gold',
				'footer_link_4'        => 'Our Branches',
				'footer_contact_title' => 'Contact Information',
				'footer_rights'        => 'AL QIYAMAH GOLD. All Rights Reserved.',
				'footer_bottom_tag'    => 'Old Gold Buying & Transparent Valuation',
				'unit_g_short'         => 'g',
				'unavailable_short'    => 'Unavailable',
			],
			'ta' => [
				'seo_title'            => 'AL QIYAMAH GOLD — பழைய தங்க நகைகள் கொள்முதல் மற்றும் வெளிப்படையான மதிப்பீடு',
				'promo_brand'          => 'AL QIYAMAH GOLD • நம்பிக்கையே எங்கள் பொக்கிஷம்',
				'promo_branches'       => 'சுரண்டை • சங்கரன்கோவில் • ஆலங்குளம் • கடையநல்லூர்',
				'brand_tagline'        => 'நம்பிக்கையே எங்கள் பொக்கிஷம்',
				'nav_about'            => 'எங்களைப் பற்றி',
				'nav_rate'             => 'இன்றைய விலை',
				'nav_calculator'       => 'மதிப்பீட்டாளர்',
				'nav_process'          => 'செயல்முறை',
				'nav_branches'         => 'கிளைகள்',
				'nav_contact'          => 'தொடர்புக்கு',
				'nav_cta'              => 'பழைய தங்கம் விற்க',
				'mobile_nav_calc'      => 'தங்க மதிப்பீட்டாளர்',
				'mobile_nav_process'   => 'விற்பனை முறை',
				'mobile_nav_branches'  => 'எங்கள் கிளைகள்',
				'mobile_nav_contact'   => 'தொடர்பு கொள்ள',
				'mobile_nav_cta'       => 'தங்க மதிப்பைக் கணக்கிடுங்கள்',
				'menu_open_aria'       => 'பட்டியலைத் திறக்கவும்',
				'lang_switcher_aria'   => 'மொழியைத் தேர்ந்தெடுக்கவும்',
				'hero_eyebrow'         => 'AL QIYAMAH GOLD • நம்பிக்கையே எங்கள் பொக்கிஷம்',
				'hero_title'           => 'உங்கள் பழைய தங்க நகைகளுக்கு சிறந்த விலை!',
				'hero_subtitle'        => 'பழைய தங்க நகைகளை விற்க விரும்புகிறீர்களா? உங்கள் நகைகளை எங்களிடம் விற்று, அதன் மதிப்பிற்கேற்ற பணத்தைப் பெற்றுக்கொள்ளுங்கள்.',
				'hero_highlight_line'  => 'பழைய தங்க நகைகளை வாங்குகிறோம்! உங்கள் பழைய தங்க நகைகளுக்கு முறையான மதிப்பீடு செய்து, அதன் மதிப்பிற்கேற்ற பணம் வழங்குகிறோம்.',
				'hero_cta_primary'     => 'இன்றைய தங்க விலையைப் பார்க்க',
				'hero_cta_secondary'   => 'பழைய தங்கம் விற்க',
				'hero_trust_1_val'     => '100%',
				'hero_trust_1_lbl'     => 'வெளிப்படையான மதிப்பீடு',
				'hero_trust_2_val'     => 'நேரலை',
				'hero_trust_2_lbl'     => 'தினசரி தங்க விலை',
				'hero_trust_3_val'     => '4 கிளைகள்',
				'hero_trust_3_lbl'     => 'நேரடி நகை மதிப்பீடு',
				'tile_1_tag'           => 'பழைய தங்கம் கொள்முதல்',
				'tile_1_title'         => 'தங்க நகைகளை விற்க',
				'tile_1_desc'          => 'இன்றைய விலையில் பழைய தங்க நகைகளை நேரடியாக வாங்குதல்.',
				'tile_2_tag'           => 'தங்க மதிப்பீடு',
				'tile_2_title'         => 'வெளிப்படையான தங்க மதிப்பீடு',
				'tile_2_desc'          => 'உங்கள் பழைய தங்க நகைகளுக்கு நேர்மையான நேரடி மதிப்பீடு.',
				'tile_3_tag'           => '4 நம்பகமான கிளைகள்',
				'tile_3_title'         => 'நேரடி நகை ஆய்வு',
				'tile_3_desc'          => 'சுரண்டை • சங்கரன்கோவில் • ஆலங்குளம் • கடையநல்லூர்',
				'about_eyebrow'        => 'எங்களைப் பற்றி',
				'about_tagline'        => 'பழைய தங்கம் கொள்முதல் – நம்பிக்கையே எங்கள் பொக்கிஷம்',
				'about_lead'           => 'உங்கள் பழைய தங்க நகைகளுக்கு சிறந்த விலை!',
				'about_copy'           => 'AL QIYAMAH GOLD நிறுவனம் வாடிக்கையாளர்களிடமிருந்து பழைய தங்க நகைகளை நேரடியாக வாங்கி, அவற்றின் மதிப்பிற்கேற்ப பணம் வழங்குகிறது. நம்பிக்கை, நேர்மை மற்றும் வெளிப்படையான மதிப்பீடு எங்கள் சேவையின் அடிப்படை.',
				'about_hl_title'       => 'பழைய தங்க நகைகளை வாங்குகிறோம்!',
				'about_hl_desc'        => 'உங்கள் பழைய தங்க நகைகளுக்கு முறையான மதிப்பீடு செய்து, அதன் மதிப்பிற்கேற்ற பணம் வழங்குகிறோம்.',
				'about_motto'          => 'நம்பிக்கை... நேர்மை... சிறந்த சேவை...',
				'about_bullet_1'       => 'பழைய தங்க நகைகளை நேரடியாக வாங்குதல்.',
				'about_bullet_2'       => 'நகைகளுக்கு வெளிப்படையான மதிப்பீடு.',
				'about_bullet_3'       => 'மதிப்பீட்டிற்கேற்ற பணம் வழங்குதல்.',
				'about_btn_rate'       => 'இன்றைய தங்க விலை',
				'about_btn_calc'       => 'பழைய தங்கம் விற்க',
				'about_bar_1_t'        => 'நம்பிக்கை & வெளிப்படைத்தன்மை',
				'about_bar_1_s'        => '100% நம்பிக்கை',
				'about_bar_2_t'        => 'நேர்மையான மதிப்பீடு',
				'about_bar_2_s'        => 'மதிப்பீட்டிற்கேற்ற பணம்',
				'about_bar_3_t'        => 'சிறந்த சந்தை விலை',
				'about_bar_3_s'        => 'நியாயமான கிராம் விலை',
				'about_bar_4_t'        => 'சிறந்த வாடிக்கையாளர் சேவை',
				'about_bar_4_s'        => 'எப்போதும் உங்களுடன்',
				'rate_eyebrow'         => 'நேரலை தங்க விலை மதிப்பீடு',
				'rate_heading'         => 'இன்றைய தங்க விலை',
				'rate_subtitle'        => 'நேர்மையான மற்றும் வெளிப்படையான பழைய தங்கம் கொள்முதலுக்காக எங்கள் நிர்வாகத்தால் நேரடியாகப் புதுப்பிக்கப்படுகிறது.',
				'rate_badge_live'      => 'நடப்பு தங்க விலை',
				'rate_badge_notice'    => 'விலை அறிவிப்பு',
				'rate_label'           => 'இன்றைய தங்க விலை',
				'rate_unit_gram'       => '/ கிராம்',
				'rate_unit_g'          => '/ கி',
				'rate_unavailable'     => 'தற்போது தங்க விலை கிடைக்கவில்லை',
				'rate_unavailable_sub' => 'சிறிது நேரம் கழித்து முயற்சிக்கவும் அல்லது அருகிலுள்ள கிளையைத் தொடர்பு கொள்ளவும்.',
				'rate_applicable'      => 'பொருந்தும் தேதி:',
				'rate_updated'         => 'புதுப்பிக்கப்பட்டது',
				'rate_cta'             => 'தங்க மதிப்பைக் கணக்கிடுங்கள் ›',
				'rate_f1_tag'          => 'துல்லியமான எடை',
				'rate_f1_title'        => 'உங்கள் தங்கத்தின் ஒவ்வொரு கிராமிற்கும் நேர்மையான மதிப்பீடு',
				'rate_f1_desc'         => 'பழமையான நகைகள், உடைந்த நகைகள் அல்லது தங்க நாணயங்கள் என எதுவாக இருந்தாலும், எங்கள் நிபுணர்கள் உங்கள் முன்னிலையிலேயே துல்லியமாக எடைபோட்டுச் சரிபார்க்கிறார்கள்.',
				'rate_f2_tag'          => 'வெளிப்படையான விலை',
				'rate_f2_title'        => 'மறைமுகக் கட்டணங்கள் இல்லை',
				'rate_f2_desc'         => 'இன்றைய வெளியிடப்பட்ட விலையின் அடிப்படையில் தெளிவான கிராம் கணக்கீடு.',
				'rate_f3_tag'          => 'கிளை உறுதிமொழி',
				'rate_f3_title'        => 'நேரடி சரிபார்ப்பு',
				'rate_f3_desc'         => 'தங்கத்தின் தூய்மை மற்றும் இறுதி விற்பனைத் தொகை எங்கள் கிளையில் வெளிப்படையாக உறுதிப்படுத்தப்படும்.',
				'rate_strip_1'         => '100% வெளிப்படையான சந்தை விலை',
				'rate_strip_2'         => 'நேரடி & துல்லியமான எடை',
				'rate_strip_3'         => 'நேரடி கிளை ஆய்வு',
				'calc_heading'         => 'தங்க மதிப்பீட்டாளர்',
				'calc_subtitle'        => 'உங்கள் பழைய தங்க எடை மற்றும் விவரங்களைப் பதிவு செய்யுங்கள்',
				'calc_enter_weight'    => 'தங்கத்தின் எடையை உள்ளிடுங்கள் (கிராம்)',
				'calc_weight_ph'       => 'எ.கா. 10 அல்லது 12.50',
				'calc_unit_grams'      => 'கிராம்',
				'calc_row_rate'        => 'இன்றைய தங்க விலை',
				'calc_row_weight'      => 'உள்ளிட்ட எடை',
				'calc_row_purity'      => 'தூய்மை & கழிவுகள்',
				'calc_row_purity_val'  => 'கிளை ஆய்வில் உறுதிப்படுத்தப்படும்',
				'calc_row_est'         => 'மதிப்பிடப்பட்ட தங்கத்தின் தொகை',
				'calc_disclaimer_lbl'  => 'குறிப்பு:',
				'calc_disclaimer_text' => 'இறுதி விற்பனைத் தொகை நேரடி நகை மதிப்பீடு மற்றும் தங்கத்தின் தூய்மையைச் சரிபார்த்த பிறகு உறுதிப்படுத்தப்படும்.',
				'form_title'           => 'உங்கள் பழைய தங்க நகைகளை விற்க விரும்புகிறீர்களா?',
				'form_subtitle'        => 'மதிப்பிடப்பட்ட தங்கத் தொகையைப் பார்க்க விவரங்களைப் பூர்த்தி செய்யுங்கள்',
				'field_name'           => 'உங்கள் பெயர்',
				'field_name_ph'        => 'உங்கள் முழுப் பெயரை உள்ளிடுங்கள்',
				'field_mobile'         => 'கைபேசி எண்',
				'field_mobile_ph'      => '10 இலக்க கைபேசி எண் (எ.கா. 9876543210)',
				'field_weight'         => 'எடை (கிராம்)',
				'field_rate'           => 'இன்றைய தங்க விலை',
				'field_purity'         => 'தங்கத் தூய்மை',
				'field_purity_opt'     => '-- தூய்மையைத் தேர்ந்தெடுக்கவும் --',
				'field_purchase_price' => 'கொள்முதல் விலை',
				'field_branch'         => 'கிளையைத் தேர்ந்தெடுக்கவும்',
				'field_branch_opt'     => '-- கிளையைத் தேர்ந்தெடுக்கவும் --',
				'btn_submit'           => 'விசாரணையைச் சமர்ப்பிக்கவும் ›',
				'btn_submitting'       => 'விசாரணை சமர்ப்பிக்கப்படுகிறது...',
				'success_badge'        => 'விசாரணை பெறப்பட்டது',
				'success_title'        => 'உங்கள் விசாரணை வெற்றிகரமாகப் பெறப்பட்டது.',
				'success_lbl_name'     => 'வாடிக்கையாளர் பெயர்:',
				'success_lbl_ref'      => 'விசாரணை எண்:',
				'success_lbl_weight'   => 'தங்கத்தின் எடை:',
				'success_lbl_purity'   => 'தங்கத் தூய்மை:',
				'success_lbl_rate'     => 'இன்றைய தங்க விலை:',
				'success_lbl_purchase' => 'கொள்முதல் விலை:',
				'success_lbl_total'    => 'மொத்தத் தொகை:',
				'success_lbl_branch'   => 'தேர்ந்தெடுக்கப்பட்ட கிளை:',
				'success_note'         => 'இறுதி விற்பனைத் தொகை நேரடி நகை மதிப்பீடு மற்றும் தங்கத்தின் தூய்மையைச் சரிபார்த்த பிறகு உறுதிப்படுத்தப்படும்.',
				'btn_new_inquiry'      => 'மற்றொரு எடையைக் கணக்கிடுங்கள்',
				'err_name'             => 'உங்கள் முழுப் பெயரை உள்ளிடுங்கள்.',
				'err_mobile_len'       => '10 இலக்கங்களையும் உள்ளிடுங்கள்',
				'err_mobile'           => 'சரியான 10 இலக்க இந்தியக் கைபேசி எண்ணை உள்ளிடுங்கள் (6–9 இல் தொடங்க வேண்டும்).',
				'err_weight'           => '0 கிராமுக்கு அதிகமான சரியான தங்க எடையை உள்ளிடுங்கள்.',
				'err_purity'           => 'தயவுசெய்து தங்கத் தூய்மையைத் தேர்ந்தெடுக்கவும்.',
				'err_branch'           => 'தயவுசெய்து உங்கள் விருப்பமான கிளையைத் தேர்ந்தெடுக்கவும்.',
				'err_rate_unavail'     => 'தேர்ந்தெடுக்கப்பட்ட தூய்மைக்கு இன்றைய தங்க விலை தற்போது கிடைக்கவில்லை.',
				'err_submit_fail'      => 'விசாரணையைச் சமர்ப்பிக்க முடியவில்லை. மீண்டும் முயற்சிக்கவும்.',
				'err_network'          => 'இணையப் பிழை ஏற்பட்டது. தயவுசெய்து மீண்டும் முயற்சிக்கவும்.',
				'ajax_success_sent'    => 'எங்கள் குழுவினர் விரைவில் உங்களைத் தொடர்புகொள்வார்கள்.',
				'ajax_success_fb'      => 'உங்கள் விசாரணை சேமிக்கப்பட்டது. தேவைப்பட்டால் உங்கள் கிளையை நேரடியாகத் தொடர்பு கொள்ளவும்.',
				'process_eyebrow'      => 'எளிய & வெளிப்படையான முறை',
				'process_heading'      => 'செயல்முறை',
				'process_subtitle'     => 'விசாரணை பதிவு செய்வதிலிருந்து பணம் பெறுவது வரையிலான நான்கு எளிய படிகள்.',
				'step_1_title'         => 'உங்கள் விவரங்களைப் பதிவு செய்யுங்கள்',
				'step_1_desc'          => 'உங்கள் பெயர், கைபேசி எண் மற்றும் பழைய தங்கத்தின் எடையை உள்ளிடுங்கள்.',
				'step_2_title'         => 'அருகிலுள்ள கிளையைத் தேர்வு செய்யுங்கள்',
				'step_2_desc'          => 'உங்களுக்கு அருகிலுள்ள கிளையைத் தேர்வுசெய்து மதிப்பிடப்பட்ட தொகையைப் பாருங்கள்.',
				'step_3_title'         => 'மதிப்பீட்டிற்காக நகைகளைக் கொண்டு வாருங்கள்',
				'step_3_desc'          => 'உங்கள் பழைய தங்க நகைகளைத் தேர்ந்தெடுத்த கிளைக்கு மதிப்பீட்டிற்காகக் கொண்டு வாருங்கள்.',
				'step_4_title'         => 'விற்பனைத் தொகையைப் பெற்றுக்கொள்ளுங்கள்',
				'step_4_desc'          => 'மதிப்பீட்டின் அடிப்படையில் விற்பனைத் தொகையைப் பெற்றுக்கொள்ளுங்கள்.',
				'branches_eyebrow'     => 'எங்கள் கிளைகளுக்கு வாருங்கள்',
				'branches_heading'     => 'எங்கள் கிளைகள்',
				'branches_subtitle'    => 'நேரடி தங்க ஆய்வு மற்றும் சரிபார்ப்பிற்கு அருகிலுள்ள AL QIYAMAH GOLD கிளையைத் தேர்வு செய்யுங்கள்.',
				'branch_loc_lbl'       => 'இடம்:',
				'branch_contact_lbl'   => 'தொடர்புக்கு:',
				'branch_btn_dir'       => 'வழிகாட்டுதலைப் பெற',
				'branch_btn_contact'   => 'தொடர்பு',
				'contact_eyebrow'      => 'தொடர்பு கொள்ள',
				'contact_heading'      => 'தொடர்புக்கு',
				'contact_subtitle'     => 'இன்றைய தங்க விலை, பழைய தங்க மதிப்பீட்டு விசாரணைகள் அல்லது கிளை வழிகாட்டலுக்கு எங்கள் குழுவைத் தொடர்பு கொள்ளுங்கள்.',
				'contact_card_title'   => 'நேரடி வணிகத் தொடர்புகள்',
				'contact_card_lead'    => 'வெளிப்படையான பழைய தங்க மதிப்பீட்டிற்கு எங்கள் கிளை நிபுணர்களுடன் நேரடியாகப் பேசுங்கள்.',
				'contact_email_lbl'    => 'மின்னஞ்சல்:',
				'contact_cta_tag'      => 'பழைய தங்கம் விற்க',
				'contact_cta_title'    => 'உங்கள் தங்கத்தை மதிப்பிடத் தயாரா?',
				'contact_cta_desc'     => 'மதிப்பிடப்பட்ட தங்கத் தொகையைப் பார்க்கவும், உங்கள் விருப்பமான கிளையுடன் இணையவும் எங்கள் படிவத்தில் விவரங்களைப் பதிவு செய்யுங்கள்.',
				'contact_cta_btn1'     => 'தங்க மதிப்பீட்டாளர் & படிவத்தைத் திறக்கவும்',
				'contact_cta_btn2'     => 'வாட்ஸ்அப்பில் உரையாடுங்கள்',
				'footer_desc'          => 'வாடிக்கையாளர்களிடமிருந்து பழைய தங்க நகைகளை நேரடியாக வாங்கி, வெளிப்படையான சந்தை விலை, துல்லியமான எடை மற்றும் கிளை மதிப்பீட்டை வழங்கும் நம்பகமான நிறுவனம்.',
				'footer_disclaimer'    => 'குறிப்பு: இணையக் கணிப்பான் மதிப்பீடு இன்றைய விலையின் அடிப்படையில் அமைந்தது. இறுதி விற்பனைத் தொகை நேரடி நகை மதிப்பீடு மற்றும் தங்கத்தின் தூய்மையைச் சரிபார்த்த பிறகு உறுதிப்படுத்தப்படும்.',
				'footer_links_title'   => 'விரைவு இணைப்புகள்',
				'footer_link_1'        => 'இன்றைய தங்க விலை',
				'footer_link_2'        => 'தங்க மதிப்பீட்டாளர்',
				'footer_link_3'        => 'பழைய தங்கம் விற்பனை முறை',
				'footer_link_4'        => 'எங்கள் கிளைகள்',
				'footer_contact_title' => 'தொடர்பு விவரங்கள்',
				'footer_rights'        => 'AL QIYAMAH GOLD. அனைத்து உரிமைகளும் பாதுகாக்கப்பட்டவை.',
				'footer_bottom_tag'    => 'பழைய தங்கம் கொள்முதல் & வெளிப்படையான மதிப்பீடு',
				'unit_g_short'         => 'கி',
				'unavailable_short'    => 'கிடைக்கவில்லை',
			],
		];
	}

	/**
	 * Translate a single key for the given or active language.
	 */
	public static function t( $key, $lang = null ) {
		$lang = $lang ?: self::get_lang();
		$dict = self::get_dictionary();
		if ( 'default' === $lang ) {
			$effective = in_array( $key, self::get_default_ta_keys(), true ) ? 'ta' : 'en';
			return $dict[ $effective ][ $key ] ?? ( $dict['en'][ $key ] ?? $key );
		}
		if ( isset( $dict[ $lang ][ $key ] ) ) {
			return $dict[ $lang ][ $key ];
		}
		return $dict['en'][ $key ] ?? $key;
	}

	/**
	 * Return branch name translations keyed by uppercase English DB name.
	 */
	public static function branch_name( $raw_name, $lang = null ) {
		$lang = $lang ?: self::get_lang();
		if ( 'ta' !== $lang ) {
			return $raw_name;
		}
		$map = [
			'SURANDAI'                 => 'சுரண்டை',
			'SANKARANKOVIL'            => 'சங்கரன்கோவில்',
			'ALANGULAM BRANCH'         => 'ஆலங்குளம் கிளை',
			'KADAYANALLUR MAIN BRANCH' => 'கடையநல்லூர் முதன்மைக் கிளை',
		];
		$upper = strtoupper( trim( (string) $raw_name ) );
		return $map[ $upper ] ?? $raw_name;
	}

	/**
	 * Return branch address translations keyed by English DB address.
	 */
	public static function branch_address( $raw_addr, $lang = null ) {
		$lang = $lang ?: self::get_lang();
		if ( 'ta' !== $lang ) {
			return $raw_addr;
		}
		$map = [
			'surandai'     => 'சுரண்டை',
			'sankarankovil'=> 'சங்கரன்கோவில்',
			'alangulam'    => 'ஆலங்குளம்',
			'kadayanallur' => 'கடையநல்லூர்',
		];
		$lower = strtolower( trim( (string) $raw_addr ) );
		return $map[ $lower ] ?? $raw_addr;
	}

	/**
	 * Return branch maps for JS instant switching.
	 */
	public static function get_branch_maps() {
		return [
			'names' => [
				'en' => [
					'SURANDAI'                 => 'SURANDAI',
					'SANKARANKOVIL'            => 'SANKARANKOVIL',
					'ALANGULAM BRANCH'         => 'ALANGULAM BRANCH',
					'KADAYANALLUR MAIN BRANCH' => 'KADAYANALLUR MAIN BRANCH',
				],
				'ta' => [
					'SURANDAI'                 => 'சுரண்டை',
					'SANKARANKOVIL'            => 'சங்கரன்கோவில்',
					'ALANGULAM BRANCH'         => 'ஆலங்குளம் கிளை',
					'KADAYANALLUR MAIN BRANCH' => 'கடையநல்லூர் முதன்மைக் கிளை',
				],
			],
			'addresses' => [
				'en' => [
					'Surandai'      => 'Surandai',
					'Sankarankovil' => 'Sankarankovil',
					'Alangulam'     => 'Alangulam',
					'Kadayanallur'  => 'Kadayanallur',
				],
				'ta' => [
					'Surandai'      => 'சுரண்டை',
					'Sankarankovil' => 'சங்கரன்கோவில்',
					'Alangulam'     => 'ஆலங்குளம்',
					'Kadayanallur'  => 'கடையநல்லூர்',
				],
			],
		];
	}
}
