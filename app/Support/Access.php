<?php

namespace App\Support;

/**
 * The CMS permission map: every admin module and the actions a role can be given on it.
 * A permission is written "module.action", e.g. "schemes.edit".
 */
class Access
{
    public const ACTIONS = [
        'view' => 'View',
        'create' => 'Add',
        'edit' => 'Edit',
        'delete' => 'Delete',
    ];

    /** module key => [label, group, allowed actions] */
    public const MODULES = [
        'schemes' => ['Schemes', 'Content', ['view', 'create', 'edit', 'delete']],
        'categories' => ['Topics (scheme categories)', 'Content', ['view', 'create', 'edit', 'delete']],
        'videos' => ['Videos & speeches', 'Content', ['view', 'create', 'edit', 'delete']],
        'gallery' => ['Gallery photos', 'Content', ['view', 'create', 'edit', 'delete']],
        'albums' => ['Albums', 'Content', ['view', 'create', 'edit', 'delete']],
        'pages' => ['CMS pages', 'Content', ['view', 'create', 'edit', 'delete']],
        'banner' => ['Home banner (background video)', 'Content', ['view', 'edit']],
        'leaders' => ['Leaders', 'Content', ['view', 'create', 'edit', 'delete']],
        'messages' => ['Messages & joins', 'People', ['view', 'delete']],
        'cadres' => ['Cadres (registration & verification)', 'IT Wing', ['view', 'create', 'edit', 'delete']],
        'resources' => ['Resource library', 'IT Wing', ['view', 'create', 'edit', 'delete']],
        'knowledge' => ['Knowledge base & fact checks', 'IT Wing', ['view', 'create', 'edit', 'delete']],
        'announcements' => ['Announcements', 'IT Wing', ['view', 'create', 'edit', 'delete']],
        'updates' => ['Official daily updates', 'IT Wing', ['view', 'create', 'edit', 'delete']],
        'boards' => ['Forum boards', 'IT Wing', ['view', 'create', 'edit', 'delete']],
        'forum' => ['Forum moderation', 'IT Wing', ['view', 'edit', 'delete']],
        'suggestions' => ['Suggestions & feedback', 'IT Wing', ['view', 'edit', 'delete']],
        'reports' => ['Portal reports', 'IT Wing', ['view']],
        'settings' => ['Site settings', 'System', ['view', 'edit']],
        'users' => ['Users', 'System', ['view', 'create', 'edit', 'delete']],
        'roles' => ['Roles & permissions', 'System', ['view', 'create', 'edit', 'delete']],
        'activity' => ['Activity log', 'System', ['view']],
        'mail' => ['Email (SMTP) settings & log', 'System', ['view', 'edit']],
        'push' => ['Push notifications', 'System', ['view', 'edit']],
    ];

    /** Controller method => action. */
    private const METHOD_ACTION = [
        'index' => 'view', 'show' => 'view',
        'create' => 'create', 'store' => 'create',
        'edit' => 'edit', 'update' => 'edit',
        'destroy' => 'delete',
        // extra actions used by the IT Wing modules
        'export' => 'view', 'download' => 'view', 'track' => 'view',
        'status' => 'edit', 'moderate' => 'edit', 'moderateReply' => 'edit', 'resolve' => 'edit',
        'destroyReply' => 'delete', 'test' => 'edit', 'send' => 'edit',
    ];

    /** Admin routes every signed-in CMS user may open. */
    public const OPEN_ROUTES = ['admin.dashboard', 'admin.logout', 'admin.password', 'admin.password.update', 'admin.denied', 'admin.push.subscribe', 'admin.push.unsubscribe'];

    /** Every valid permission string. */
    public static function all(): array
    {
        $out = [];
        foreach (self::MODULES as $module => [, , $actions]) {
            foreach ($actions as $a) {
                $out[] = "$module.$a";
            }
        }

        return $out;
    }

    /** Keep only real permission strings. */
    public static function clean(array $perms): array
    {
        return array_values(array_intersect(self::all(), $perms));
    }

    /**
     * The permission a named admin route needs, e.g. "admin.schemes.update" => "schemes.edit".
     * Returns null for open routes, and "*" (super admin only) for routes that are not mapped.
     */
    public static function forRoute(?string $name): ?string
    {
        if (! $name || in_array($name, self::OPEN_ROUTES, true)) {
            return null;
        }
        $parts = explode('.', $name); // admin, module, [method]
        $module = $parts[1] ?? null;
        $method = $parts[2] ?? 'index';
        $action = self::METHOD_ACTION[$method] ?? null;

        if (! isset(self::MODULES[$module]) || ! $action) {
            return '*';
        }

        return "$module.$action";
    }

    public static function moduleLabel(?string $module): string
    {
        return self::MODULES[$module][0] ?? (string) $module;
    }
}
