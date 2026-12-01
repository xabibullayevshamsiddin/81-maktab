<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class SuperAdminClaimController extends Controller
{
    public const SETTING_KEY = 'super_admin_claim_token_hash';

    /**
     * Bir martalik maxfiy havola orqali tizimga kirgan foydalanuvchiga Super Admin rolini berish.
     */
    public function __invoke(Request $request, string $token): RedirectResponse
    {
        $user = $request->user();
        $token = trim($token);

        if (! $user instanceof User || $token === '' || strlen($token) < 24) {
            abort(404);
        }

        if (User::query()->byRole(Role::NAME_SUPER_ADMIN)->exists()) {
            abort(404);
        }

        $tokenHash = hash('sha256', $token);

        $claimed = DB::transaction(function () use ($user, $tokenHash): bool {
            if (User::query()->byRole(Role::NAME_SUPER_ADMIN)->lockForUpdate()->exists()) {
                return false;
            }

            $deleted = SiteSetting::query()
                ->where('key', self::SETTING_KEY)
                ->where('value', $tokenHash)
                ->delete();

            if ($deleted !== 1) {
                return false;
            }

            $superAdminRoleId = Role::query()
                ->where('name', Role::NAME_SUPER_ADMIN)
                ->value('id');

            if (! $superAdminRoleId) {
                throw new \RuntimeException('Super admin role topilmadi.');
            }

            $user->forceFill([
                'role_id' => $superAdminRoleId,
                'is_active' => true,
                'is_blocked' => false,
                'blocked_until' => null,
            ])->save();

            return true;
        });

        if (! $claimed) {
            abort(404);
        }

        Cache::forget('site_settings_all');
        Cache::forget('site_settings_uncached_all');
        Cache::forget('admin_dashboard_stats');

        return redirect()
            ->route('dashboard')
            ->with('success', "Tabriklaymiz! Hisobingizga bir martalik Super Admin huquqi berildi.");
    }
}
