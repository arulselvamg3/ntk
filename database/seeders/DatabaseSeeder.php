<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Leader;
use App\Models\Page;
use App\Models\Scheme;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Starter content — everything is editable from the admin panel.
 * Scheme wording is a summary of press reports on the 2026 manifesto:
 * check it against the official manifesto before going live.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => env('ADMIN_EMAIL', 'admin@ntk.local')], [
            'name' => 'NTK Admin',
            'password' => Hash::make(env('ADMIN_PASSWORD', 'ChangeMe@2026')),
            'is_admin' => true,
            'is_active' => true,
        ]);

        // Starter roles for the CMS user access control (Users → Roles & Permissions).
        $this->call(RoleSeeder::class);
        $this->call(PortalSeeder::class); // IT Wing portal: forum boards + IT Wing roles

        // Text left empty here falls back to the built-in (translated) wording.
        Setting::put([
            'site_name' => 'Naam Tamilar Katchi',
            'site_name_ta' => 'நாம் தமிழர் கட்சி',
            'tagline' => 'All lives are equal by birth',
            'tagline_ta' => 'பிறப்பொக்கும் எல்லா உயிர்க்கும்',
            'about_short' => 'Naam Tamilar Katchi works for the rights, language, land, water and dignity of the Tamil people.',
            'about_short_ta' => 'தமிழ் மக்களின் உரிமை, மொழி, நிலம், நீர், மானம் காக்க உழைக்கும் இயக்கம் நாம் தமிழர் கட்சி.',
            'symbol_name' => 'Farmer',
            'symbol_name_ta' => 'விவசாயி',
            'footer_text' => 'Naam Tamilar Katchi',
            'footer_text_ta' => 'நாம் தமிழர் கட்சி',
        ]);

        $cats = collect([
            ['Agriculture', 'உழவு', 'crop'],
            ['Water & Environment', 'நீர் & சுற்றுச்சூழல்', 'water'],
            ['Education', 'கல்வி', 'book'],
            ['Health', 'மருத்துவம்', 'health'],
            ['Governance', 'நல்லாட்சி', 'govern'],
            ['Industry & Jobs', 'தொழில் & வேலைவாய்ப்பு', 'factory'],
            ['Transport', 'போக்குவரத்து', 'train'],
        ])->mapWithKeys(fn ($c, $i) => [$c[0] => Category::updateOrCreate(
            ['slug' => Str::slug($c[0])],
            ['name' => $c[0], 'name_ta' => $c[1], 'icon' => $c[2], 'sort_order' => $i + 1]
        )]);

        // [category, title, title_ta, featured, audiences, summary, summary_ta, benefits, benefits_ta]
        $schemes = [
            ['Agriculture', 'Farming as a National Occupation', 'உழவே தேசியத் தொழில்', true, 'farmers,youth,families',
                'Farming is the foundation of the nation. Farmers will get the dignity, income and security of a national occupation.',
                'உழவே நாட்டின் அடித்தளம். உழவர்களுக்கு தேசியத் தொழிலுக்குரிய மதிப்பும், வருமானமும், பாதுகாப்பும் கிடைக்கும்.',
                "Respect and recognition for farmers\nFair, assured price for every crop\nSupport for youth to take up farming\nFarmland protected from being sold off",
                "உழவர்களுக்கு மதிப்பும் அங்கீகாரமும்\nஒவ்வொரு விளைச்சலுக்கும் நியாயமான உறுதியான விலை\nஇளைஞர்கள் உழவுக்கு வர உதவி\nவிளைநிலங்கள் விற்கப்படாமல் பாதுகாப்பு"],
            ['Water & Environment', 'Restore Every Water Body', 'நீர்நிலைகள் மீட்பு', true, 'farmers,families',
                'Lakes, ponds, canals and rivers will be cleaned and protected, so every village has water for drinking and farming.',
                'ஏரி, குளம், கால்வாய், ஆறு அனைத்தும் தூர்வாரி பாதுகாக்கப்படும். ஒவ்வொரு ஊருக்கும் குடிக்கவும் உழவுக்கும் நீர் கிடைக்கும்.',
                "Lakes and ponds cleaned and deepened\nEncroachments on water bodies removed\nGroundwater raised in every district",
                "ஏரி, குளங்கள் தூர்வாரப்படும்\nநீர்நிலை ஆக்கிரமிப்புகள் அகற்றப்படும்\nஒவ்வொரு மாவட்டத்திலும் நிலத்தடி நீர் உயரும்"],
            ['Water & Environment', 'Free Drinking Water — No Sale of Water', 'இலவசக் குடிநீர் — நீர் விற்பனைக்குத் தடை', true, 'families,women,elderly',
                'Water is a right, not a product. Safe drinking water will be free for every home, and selling drinking water will be stopped.',
                'நீர் ஒரு உரிமை, விற்பனைப் பொருள் அல்ல. ஒவ்வொரு வீட்டுக்கும் பாதுகாப்பான குடிநீர் இலவசம்; குடிநீர் விற்பனை நிறுத்தப்படும்.',
                "Safe drinking water free for every home\nNo more buying water cans\nPublic water points in towns and villages",
                "ஒவ்வொரு வீட்டுக்கும் இலவசப் பாதுகாப்பான குடிநீர்\nஇனி தண்ணீர் கேன் வாங்கத் தேவையில்லை\nஊர்தோறும் பொதுக் குடிநீர் மையங்கள்"],
            ['Education', 'Free Education for All', 'அனைவருக்கும் இலவசக் கல்வி', true, 'students,families,youth',
                'Good education, free of cost, from school to college — no child will stop studying because of money.',
                'பள்ளி முதல் கல்லூரி வரை தரமான கல்வி இலவசம் — பணம் இல்லாததால் எந்தக் குழந்தையும் படிப்பை நிறுத்தக் கூடாது.',
                "No fees, from school to college\nBetter government schools and colleges\nLearning rooted in Tamil",
                "பள்ளி முதல் கல்லூரி வரை கட்டணம் இல்லை\nஅரசுப் பள்ளிகள், கல்லூரிகள் மேம்படும்\nதமிழ் வழிக் கல்விக்கு முன்னுரிமை"],
            ['Health', 'Free Healthcare for All', 'அனைவருக்கும் இலவச மருத்துவம்', true, 'families,elderly,women,workers',
                'Every person will get good treatment free of cost, through strong government hospitals.',
                'வலுவான அரசு மருத்துவமனைகள் மூலம் ஒவ்வொருவருக்கும் தரமான சிகிச்சை இலவசமாகக் கிடைக்கும்.',
                "Free treatment in government hospitals\nWell-equipped health centres near you\nCare for prevention and traditional medicine",
                "அரசு மருத்துவமனைகளில் இலவசச் சிகிச்சை\nஅருகிலேயே வசதியான சுகாதார நிலையங்கள்\nநோய்த் தடுப்புக்கும் மரபு மருத்துவத்துக்கும் முக்கியத்துவம்"],
            ['Governance', 'Five Capitals for Balanced Growth', 'சமமான வளர்ச்சிக்கு ஐந்து தலைநகரங்கள்', true, 'families,workers',
                'Government will work from five regional capitals, so development and offices reach every region equally.',
                'ஐந்து மண்டலத் தலைநகரங்களிலிருந்து அரசு இயங்கும்; வளர்ச்சியும் அலுவலகங்களும் எல்லாப் பகுதிகளுக்கும் சமமாகச் சேரும்.',
                "Government offices closer to you\nEqual growth for every region\nLess crowding in one city",
                "அரசு அலுவலகங்கள் உங்கள் அருகில்\nஎல்லாப் பகுதிகளுக்கும் சம வளர்ச்சி\nஒரே நகரத்தில் நெரிசல் குறையும்"],
            ['Transport', 'State-run Railway Network', 'மாநில அரசின் தொடர்வண்டிச் சேவை', false, 'workers,students,families',
                'A railway run by the state will connect towns and villages with cheap, reliable travel.',
                'மாநில அரசு நடத்தும் தொடர்வண்டிச் சேவை நகரங்களையும் கிராமங்களையும் மலிவான, நம்பகமான பயணத்தால் இணைக்கும்.',
                "Better travel for villages\nLow fares for workers and students\nMore trade for local markets",
                "கிராமங்களுக்கு நல்ல போக்குவரத்து\nதொழிலாளர், மாணவர்களுக்குக் குறைந்த கட்டணம்\nஉள்ளூர் வணிகம் பெருகும்"],
            ['Industry & Jobs', 'Zero-Waste Industries', 'கழிவில்லாத் தொழிற்சாலைகள்', false, 'youth,workers',
                'Industries that turn waste into resources, with strict checks — jobs for our youth without harming our land and health.',
                'கழிவை வளமாக மாற்றும் தொழிற்சாலைகள், கடுமையான கண்காணிப்புடன் — நிலத்தையும் உடல்நலத்தையும் கெடுக்காமல் இளைஞர்களுக்கு வேலை.',
                "Waste turned into resources\nRegular pollution checks on factories\nGreen jobs for local youth",
                "கழிவு வளமாக மாற்றப்படும்\nதொழிற்சாலைகளுக்கு முறையான மாசுக் கண்காணிப்பு\nஉள்ளூர் இளைஞர்களுக்குப் பசுமை வேலைகள்"],
            ['Governance', 'Supreme Court Bench in Tamil Nadu', 'தமிழ்நாட்டில் உச்சநீதிமன்றக் கிளை', false, 'families',
                'A bench of the Supreme Court in Tamil Nadu, so justice is closer and cheaper for our people.',
                'தமிழ்நாட்டில் உச்சநீதிமன்றக் கிளை — நம் மக்களுக்கு நீதி அருகிலும் குறைந்த செலவிலும் கிடைக்கும்.',
                "Faster, cheaper access to justice\nNo long trips to Delhi",
                "விரைவான, செலவு குறைந்த நீதி\nடெல்லிக்கு நீண்ட பயணம் தேவையில்லை"],
        ];

        foreach ($schemes as $i => [$cat, $title, $ta, $featured, $who, $sum, $sumTa, $ben, $benTa]) {
            Scheme::updateOrCreate(['slug' => Str::slug($title)], [
                'category_id' => $cats[$cat]->id,
                'title' => $title, 'title_ta' => $ta,
                'summary' => $sum, 'summary_ta' => $sumTa,
                'benefits' => $ben, 'benefits_ta' => $benTa,
                'who_benefits' => $who,
                'body' => '<p><em>Add full details, eligibility and the implementation plan from the admin panel (Schemes → Edit).</em></p>',
                'body_ta' => '<p><em>முழு விவரங்களை நிர்வாகப் பகுதியில் (Schemes → Edit) சேர்க்கவும்.</em></p>',
                'is_featured' => $featured, 'is_published' => true, 'sort_order' => $i + 1,
            ]);
        }

        Leader::updateOrCreate(['name' => 'Seeman'], [
            'name_ta' => 'சீமான்',
            'designation' => 'Chief Coordinator',
            'designation_ta' => 'தலைமை ஒருங்கிணைப்பாளர்',
            'bio' => 'Chief Coordinator of Naam Tamilar Katchi. Add a biography and official photo from the admin panel (Leaders → Edit).',
            'bio_ta' => 'நாம் தமிழர் கட்சியின் தலைமை ஒருங்கிணைப்பாளர்.',
            'sort_order' => 1,
            'is_published' => true,
        ]);

        $pages = [
            ['About Us', 'எங்களைப் பற்றி', 'about', true, 1,
                '<p>Naam Tamilar Katchi is a Tamil nationalist party led by Chief Coordinator Seeman, working for the rights, language, land, water, environment and dignity of the Tamil people.</p><p><em>Edit this page from the admin panel (CMS Pages).</em></p>',
                '<p>நாம் தமிழர் கட்சி, தலைமை ஒருங்கிணைப்பாளர் சீமான் அவர்கள் தலைமையில், தமிழ் மக்களின் உரிமை, மொழி, நிலம், நீர், சுற்றுச்சூழல், மானம் காக்க உழைக்கும் தமிழ்த் தேசியக் கட்சி.</p>'],
            ['Manifesto 2026', 'தேர்தல் அறிக்கை 2026', 'manifesto-2026', true, 2,
                '<p>Our plan for good governance in Tamil Nadu. See every scheme on the <a href="../schemes">Schemes</a> page.</p><p><em>Add a link to the full manifesto PDF here.</em></p>',
                '<p>தமிழ்நாட்டின் நல்லாட்சிக்கான எங்கள் திட்டம். ஒவ்வொரு திட்டத்தையும் <a href="../schemes">திட்டங்கள்</a> பக்கத்தில் காணுங்கள்.</p>'],
        ];
        foreach ($pages as [$title, $titleTa, $slug, $menu, $order, $content, $contentTa]) {
            Page::updateOrCreate(['slug' => $slug], [
                'title' => $title, 'title_ta' => $titleTa, 'show_in_menu' => $menu, 'menu_order' => $order,
                'content' => $content, 'content_ta' => $contentTa, 'is_published' => true,
            ]);
        }
    }
}
