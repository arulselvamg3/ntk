<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Support\Access;
use Illuminate\Database\Seeder;

/** Starter roles. Safe to run again: existing roles are left as they are. */
class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $full = fn (array $modules) => collect($modules)
            ->flatMap(fn ($m) => array_map(fn ($a) => "$m.$a", Access::MODULES[$m][2]))->all();

        $roles = [
            'Content Editor' => [
                'Manages schemes, topics, videos, photos, pages and leaders. Reads messages.',
                [...$full(['schemes', 'categories', 'videos', 'gallery', 'albums', 'pages', 'leaders']), 'messages.view'],
            ],
            'Media Team' => [
                'Adds and edits videos and photos. Can look at schemes but not change them.',
                ['videos.view', 'videos.create', 'videos.edit', 'gallery.view', 'gallery.create', 'gallery.edit', 'albums.view', 'albums.create', 'albums.edit', 'schemes.view', 'categories.view'],
            ],
            'Volunteer Desk' => [
                'Answers contact messages and member requests only.',
                ['messages.view', 'messages.delete'],
            ],
            'Viewer' => [
                'Can look at every content section but cannot change anything.',
                ['schemes.view', 'categories.view', 'videos.view', 'gallery.view', 'albums.view', 'pages.view', 'leaders.view'],
            ],
        ];

        foreach ($roles as $name => [$description, $permissions]) {
            Role::firstOrCreate(['name' => $name], ['description' => $description, 'permissions' => Access::clean($permissions)]);
        }
    }
}
