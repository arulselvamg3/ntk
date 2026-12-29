<?php

namespace Database\Seeders;

use App\Models\ForumBoard;
use App\Models\Role;
use App\Support\Access;
use Illuminate\Database\Seeder;

/** IT Wing portal starter data: forum boards and CMS roles for the IT Wing. Safe to run again. */
class PortalSeeder extends Seeder
{
    public function run(): void
    {
        $boards = [
            ['share-your-work', 'Share your work', 'உங்கள் படைப்புகள்', 'Post the link to a reel, short or post you published.', 'நீங்கள் வெளியிட்ட ரீல், ஷார்ட்ஸ் அல்லது பதிவின் இணைப்பைப் பகிருங்கள்.', 'film', true],
            ['feedback', 'Ask for feedback', 'கருத்து கேளுங்கள்', 'Share a draft and ask others how to make it better.', 'உங்கள் வரைவைப் பகிர்ந்து, அதை மேம்படுத்த மற்றவர்களிடம் கருத்து கேளுங்கள்.', 'chat', false],
            ['ideas', 'Ideas & content plans', 'யோசனைகள் & திட்டங்கள்', 'Topics, formats and campaigns we can make together.', 'நாம் சேர்ந்து உருவாக்கக்கூடிய தலைப்புகள், வடிவங்கள், பரப்புரைகள்.', 'bulb', false],
            ['help', 'Questions & help', 'கேள்விகள் & உதவி', 'Editing, tools, facts — ask and help each other.', 'எடிட்டிங், கருவிகள், தகவல்கள் — கேளுங்கள், ஒருவருக்கொருவர் உதவுங்கள்.', 'info', false],
        ];
        foreach ($boards as $i => [$slug, $name, $nameTa, $desc, $descTa, $icon, $wantsLink]) {
            ForumBoard::firstOrCreate(['slug' => $slug], [
                'name' => $name, 'name_ta' => $nameTa, 'description' => $desc, 'description_ta' => $descTa,
                'icon' => $icon, 'wants_link' => $wantsLink, 'sort_order' => $i + 1,
            ]);
        }

        // Official daily updates: written by the IT Wing in the CMS (Admin → Daily Updates), cadres comment.
        ForumBoard::firstOrCreate(['slug' => 'official-updates'], [
            'name' => 'Official updates', 'name_ta' => 'அதிகாரப்பூர்வ அறிவிப்புகள்',
            'description' => 'Daily updates from the NTK IT Wing.', 'description_ta' => 'தகவல் தொழில்நுட்பப் பாசறையின் நாள்தோறும் அறிவிப்புகள்.',
            'icon' => 'mic', 'is_locked' => true, 'is_official' => true, 'sort_order' => 0,
        ]);

        $full = fn (array $modules) => collect($modules)
            ->flatMap(fn ($m) => array_map(fn ($a) => "$m.$a", Access::MODULES[$m][2]))->all();

        $roles = [
            'IT Wing Coordinator' => [
                'Runs the cadre portal: verifies cadres, publishes resources, knowledge and announcements, moderates the forum, answers suggestions and sees reports.',
                [...$full(['cadres', 'resources', 'knowledge', 'announcements', 'updates', 'boards', 'forum', 'suggestions', 'reports']), 'categories.view'],
            ],
            'Fact-check Team' => [
                'Writes and updates knowledge base articles and fact checks, with references.',
                [...$full(['knowledge']), 'resources.view', 'categories.view'],
            ],
            'Forum Moderator' => [
                'Handles flagged posts and keeps the cadre forum clean. Can look up cadres.',
                [...$full(['forum']), 'boards.view', 'cadres.view', 'suggestions.view'],
            ],
        ];
        foreach ($roles as $name => [$description, $permissions]) {
            Role::firstOrCreate(['name' => $name], ['description' => $description, 'permissions' => Access::clean($permissions)]);
        }

        // Modules added later are granted to the existing coordinator role once (other permissions are left as edited).
        if ($coordinator = Role::firstWhere('name', 'IT Wing Coordinator')) {
            $coordinator->update(['permissions' => Access::clean(array_unique([...($coordinator->permissions ?? []), ...$full(['updates'])]))]);
        }
    }
}
