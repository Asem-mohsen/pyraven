<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

/**
 * Initial content for the product pages. Safe to re-run: a project that already
 * has content (a short description) is left alone, so admin edits are kept.
 */
class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([$this->gymivida(), $this->pharos()] as $data) {
            $project = Project::firstOrNew(['slug' => $data['slug']]);

            if ($project->exists && filled($project->t('tagline', 'en'))) {
                continue;
            }

            $project->fill($data)->save();
        }
    }

    private function spec(string $keyEn, string $valueEn, string $keyAr, string $valueAr): array
    {
        return ['key' => ['en' => $keyEn, 'ar' => $keyAr], 'value' => ['en' => $valueEn, 'ar' => $valueAr]];
    }

    private function card(array $en, array $ar): array
    {
        return collect(['label', 'title', 'text', 'points'])
            ->mapWithKeys(fn ($k, $i) => [$k => ['en' => $en[$i], 'ar' => $ar[$i]]])
            ->all();
    }

    // Facts checked against gymivida.com (Nov 2026). Keep in sync with the live product.
    private function gymivida(): array
    {
        return [
            'slug' => 'gymivida',
            'order' => 1,
            'is_active' => true,
            'is_featured' => true,
            'url' => 'https://gymivida.com/en',
            'url_ar' => 'https://gymivida.com/ar',
            'name' => ['en' => 'Gymivida', 'ar' => 'Gymivida'],
            'badge' => ['en' => 'Featured product', 'ar' => 'منتج مميّز'],
            'category' => ['en' => 'Fitness technology', 'ar' => 'تقنيات اللياقة البدنية'],
            'tagline' => [
                'en' => 'A connected fitness ecosystem bringing together gym management tools and gym discovery in one platform.',
                'ar' => 'منظومة لياقة متكاملة تجمع أدوات إدارة الصالات الرياضية واكتشافها في منصة واحدة.',
            ],
            'tags' => ['en' => 'Gym management SaaS  /  Fitness marketplace', 'ar' => 'نظام SaaS لإدارة الصالات  /  سوق للياقة البدنية'],
            'description' => ['en' => null, 'ar' => null],
            'url_label' => ['en' => 'Visit gymivida.com', 'ar' => 'زر gymivida.com'],
            'cta_label' => ['en' => 'Build something similar', 'ar' => 'ابنِ منتجًا مشابهًا'],
            'specifications' => [
                $this->spec('Product', 'Gym management SaaS + fitness marketplace', 'المنتج', 'نظام SaaS لإدارة الصالات + سوق للياقة البدنية'),
                $this->spec('Market', 'Egypt', 'السوق', 'مصر'),
                $this->spec('Languages', 'English and Arabic', 'اللغات', 'العربية والإنجليزية'),
            ],
            'sections' => [
                $this->card(
                    ['For gym owners', 'Gym management SaaS', 'A gym management system that gym owners can register for online, with a 60-day free trial and no upfront payment.',
                        ['Online gym registration', '60-day free trial', 'Listing on the Gymivida marketplace']],
                    ['لأصحاب الصالات', 'نظام SaaS لإدارة الصالات الرياضية', 'نظام لإدارة الصالات الرياضية يمكن لأصحابها التسجيل فيه عبر الإنترنت، مع تجربة مجانية لمدة 60 يومًا ودون دفع مقدّم.',
                        ['تسجيل الصالة عبر الإنترنت', 'تجربة مجانية لمدة 60 يومًا', 'الظهور في سوق Gymivida']],
                ),
                $this->card(
                    ['For gym-goers', 'Fitness discovery marketplace', 'A place to find gyms across Egypt, compare them, and pick up unused memberships from other members.',
                        ['Search, sort, and map view', 'Filters for classes, services, amenities, and ratings', 'Membership resale: pay only for the days that remain', 'Secure payment through Paymob']],
                    ['للمتدرّبين', 'سوق لاكتشاف الصالات الرياضية', 'مكان للعثور على الصالات الرياضية في أنحاء مصر ومقارنتها، والحصول على اشتراكات غير مستخدمة من أعضاء آخرين.',
                        ['البحث والترتيب والعرض على الخريطة', 'تصفية حسب الحصص والخدمات والمرافق والتقييمات', 'إعادة بيع الاشتراكات: ادفع فقط مقابل الأيام المتبقية', 'دفع آمن عبر Paymob']],
                ),
            ],
            'why_eyebrow' => ['en' => 'Why we built it', 'ar' => 'لماذا بنيناه'],
            'why_title' => ['en' => 'One platform for both sides of the gym.', 'ar' => 'منصة واحدة لطرفَي الصالة الرياضية.'],
            'why_body' => [
                'en' => "Gym owners need software to run their business; gym-goers need a simple way to find the right gym. Gymivida connects the two: gyms that run on the management system can be discovered on the marketplace, and members can buy and resell memberships in one place.\n\nBuilding and operating our own product means we live with the same decisions we help clients make — architecture, payments, localisation, and support — long after launch.",
                'ar' => "يحتاج أصحاب الصالات إلى برمجيات لإدارة أعمالهم، ويحتاج المتدرّبون إلى طريقة بسيطة للعثور على الصالة المناسبة. تربط Gymivida بين الطرفين: يمكن اكتشاف الصالات التي تعمل بنظام الإدارة في السوق، ويمكن للأعضاء شراء الاشتراكات وإعادة بيعها في مكان واحد.\n\nبناء منتجنا الخاص وتشغيله يعني أننا نعيش القرارات نفسها التي نساعد عملاءنا على اتخاذها — البنية التقنية والمدفوعات والتعريب والدعم — حتى بعد الإطلاق بوقت طويل.",
            ],
            'meta_title' => [
                'en' => 'Gymivida — Gym management SaaS & fitness marketplace | Pyraven',
                'ar' => 'Gymivida — نظام لإدارة الصالات الرياضية وسوق للياقة البدنية | Pyraven',
            ],
            'meta_description' => [
                'en' => 'Gymivida, built by Pyraven, connects a gym management system for owners with a gym discovery and membership marketplace for gym-goers in Egypt.',
                'ar' => 'تجمع Gymivida، من تطوير Pyraven، بين نظام لإدارة الصالات الرياضية لأصحابها، وسوق لاكتشاف الصالات وتداول الاشتراكات للمتدرّبين في مصر.',
            ],
        ];
    }

    private function pharos(): array
    {
        return [
            'slug' => 'pharos',
            'order' => 2,
            'is_active' => true,
            'is_featured' => true,
            'url' => 'https://travel-agency.pyraven.com',
            'name' => ['en' => 'Pharos', 'ar' => 'Pharos'],
            'badge' => ['en' => 'Ready-made website', 'ar' => 'موقع جاهز'],
            'category' => ['en' => 'Travel & tourism', 'ar' => 'السفر والسياحة'],
            'tagline' => [
                'en' => 'A bilingual website and booking inbox for travel agencies: trips, activities and tailor-made requests in English and Arabic, managed from one admin panel.',
                'ar' => 'موقع إلكتروني ثنائي اللغة لوكالات السفر مع صندوق لطلبات الحجز: رحلات وأنشطة وطلبات رحلات مخصصة بالعربية والإنجليزية، تُدار كلها من لوحة تحكم واحدة.',
            ],
            'tags' => ['en' => 'Travel agency website  /  Booking inbox', 'ar' => 'موقع لوكالات السفر  /  صندوق للحجوزات'],
            'description' => [
                'en' => '<p>Pharos is a ready-to-launch website for travel agencies. Visitors explore trips, activities and destinations, filter by place, length and price, and send a booking request with a live price estimate. A four-step "Plan Your Trip" form collects tailor-made requests.</p>'
                    .'<p>Every request lands in one sales inbox, where the team assigns an owner, sets a follow-up date and replies by email or WhatsApp in one click. There is no online payment: staff confirm each booking directly, which is how most agencies already work.</p>'
                    .'<p>The agency edits everything itself: trips, itineraries, prices, photos, pages, reviews, and the brand name, logo and colours. The whole site works in English and Arabic, with a full right-to-left layout.</p>'
                    .'<p>See the live demo, then tell us about your agency. We\'ll launch it under your brand and domain.</p>',
                'ar' => '<p>فاروس موقع جاهز للإطلاق مخصص لوكالات السفر. يتصفح الزوار الرحلات والأنشطة والوجهات، ويبحثون حسب المكان والمدة والسعر، ثم يرسلون طلب حجز مع تقدير فوري للسعر. ونموذج «خطط لرحلتك» المكوّن من أربع خطوات يستقبل طلبات الرحلات المخصصة.</p>'
                    .'<p>تصل كل الطلبات إلى صندوق مبيعات واحد، يحدد فيه الفريق المسؤول عن كل طلب وموعد المتابعة، ويرد بنقرة واحدة عبر البريد أو واتساب. لا يوجد دفع إلكتروني، إذ يؤكد الفريق كل حجز مباشرةً، كما تعمل معظم الوكالات اليوم.</p>'
                    .'<p>تدير الوكالة كل المحتوى بنفسها: الرحلات وبرامجها وأسعارها وصورها، والصفحات والتقييمات، واسم العلامة وشعارها وألوانها. ويعمل الموقع بالكامل بالعربية والإنجليزية، مع تصميم كامل من اليمين إلى اليسار.</p>'
                    .'<p>شاهد النسخة التجريبية، ثم أخبرنا عن وكالتك، وسنطلقه باسم علامتك وعلى نطاقك الخاص.</p>',
            ],
            'url_label' => ['en' => 'See the live demo', 'ar' => 'شاهد النسخة التجريبية'],
            'cta_label' => ['en' => 'Launch it for your agency', 'ar' => 'أطلقه باسم وكالتك'],
            'specifications' => [
                $this->spec('Product', 'Travel agency website + booking inbox', 'المنتج', 'موقع لوكالات السفر + صندوق للحجوزات'),
                $this->spec('Industry', 'Travel & tourism', 'القطاع', 'السفر والسياحة'),
                $this->spec('Languages', 'English and Arabic (full RTL)', 'اللغات', 'العربية والإنجليزية (اتجاه كامل من اليمين إلى اليسار)'),
                $this->spec('Platform', 'Web (desktop and mobile)', 'المنصة', 'الويب (الحاسوب والجوال)'),
                $this->spec('Technology', 'Laravel 13, PHP 8.3', 'التقنية', 'Laravel 13, PHP 8.3'),
                $this->spec('Admin panel', 'Filament 4', 'لوحة التحكم', 'Filament 4'),
                $this->spec('Frontend', 'Tailwind CSS 4, Alpine.js', 'الواجهة', 'Tailwind CSS 4, Alpine.js'),
                $this->spec('Database', 'MySQL 8', 'قاعدة البيانات', 'MySQL 8'),
                $this->spec('Bookings', 'Request-based, confirmed by email or WhatsApp', 'الحجوزات', 'بالطلب، ويُؤكَّد عبر البريد أو واتساب'),
                $this->spec('SEO', 'Sitemap, structured data, hreflang, Open Graph', 'تحسين الظهور في البحث', 'خريطة الموقع، بيانات منظَّمة، hreflang، Open Graph'),
                $this->spec('Accessibility', 'WCAG AA contrast, keyboard friendly', 'سهولة الوصول', 'تباين WCAG AA، ويعمل بلوحة المفاتيح'),
                $this->spec('Delivery', 'Your brand, your domain', 'التسليم', 'باسم علامتك وعلى نطاقك'),
            ],
            'sections' => [
                $this->card(
                    ['For travellers', 'Trips, activities and tailor-made requests', 'Visitors explore trips, activities and destinations, and send a booking request with a live price estimate.',
                        ['Filter by place, length and price', 'Live price estimate on every request', 'Four-step "Plan Your Trip" form for tailor-made trips']],
                    ['للمسافرين', 'رحلات وأنشطة وطلبات مخصصة', 'يتصفح الزوار الرحلات والأنشطة والوجهات، ثم يرسلون طلب حجز مع تقدير فوري للسعر.',
                        ['البحث حسب المكان والمدة والسعر', 'تقدير فوري للسعر مع كل طلب', 'نموذج «خطط لرحلتك» من أربع خطوات للرحلات المخصصة']],
                ),
                $this->card(
                    ['For the sales team', 'One booking inbox', 'Every request lands in one inbox. Staff confirm each booking directly — there is no online payment.',
                        ['Assign an owner to each request', 'Set a follow-up date', 'Reply by email or WhatsApp in one click']],
                    ['لفريق المبيعات', 'صندوق حجوزات واحد', 'تصل كل الطلبات إلى صندوق واحد، ويؤكد الفريق كل حجز مباشرةً دون دفع إلكتروني.',
                        ['تحديد المسؤول عن كل طلب', 'تحديد موعد المتابعة', 'الرد بنقرة واحدة عبر البريد أو واتساب']],
                ),
                $this->card(
                    ['For the agency', 'Managed from one admin panel', 'The agency edits everything itself, in English and Arabic.',
                        ['Trips, itineraries, prices and photos', 'Pages and reviews', 'Brand name, logo and colours', 'Full right-to-left Arabic layout']],
                    ['للوكالة', 'إدارة كاملة من لوحة تحكم واحدة', 'تدير الوكالة كل المحتوى بنفسها، بالعربية والإنجليزية.',
                        ['الرحلات وبرامجها وأسعارها وصورها', 'الصفحات والتقييمات', 'اسم العلامة وشعارها وألوانها', 'تصميم عربي كامل من اليمين إلى اليسار']],
                ),
            ],
            'meta_title' => [
                'en' => 'Pharos — Travel agency website & booking inbox | Pyraven',
                'ar' => 'Pharos — موقع لوكالات السفر مع صندوق للحجوزات | Pyraven',
            ],
            'meta_description' => [
                'en' => 'Pharos is a ready-made bilingual website for travel agencies: trips, activities, tailor-made requests and one booking inbox, launched under your brand.',
                'ar' => 'Pharos موقع جاهز ثنائي اللغة لوكالات السفر: رحلات وأنشطة وطلبات مخصصة وصندوق حجوزات واحد، يُطلق باسم علامتك وعلى نطاقك.',
            ],
        ];
    }
}
