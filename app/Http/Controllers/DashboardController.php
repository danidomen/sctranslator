<?php

namespace App\Http\Controllers;

use App\Helpers\GeneralHelper;
use App\Models\TranslationAccount;
use App\Models\TranslationAccountRecord;
use App\Models\TranslationAccountUser;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class DashboardController extends Controller
{
    public function index()
    {
        $accounts = auth()->user()->translationAccounts()
            ->withPivot('role')
            ->get();

        $allLocales = GeneralHelper::validLocales();
        $localesInfo = GeneralHelper::translationLocales();

        foreach ($accounts as $account) {
            $account->localeCounts = $account->getLocaleCounts();
            $account->localesWithoutRecords = array_values(array_diff($allLocales, array_keys($account->localeCounts)));
        }

        return view('dashboard.index', compact('accounts', 'localesInfo'));
    }

    public function migrateLegacyForm()
    {
        return view('dashboard.migrate-legacy');
    }

    public function migrateLegacy(Request $request)
    {
        $request->validate([
            'token' => ['required', 'string'],
        ]);

        $token = trim($request->input('token'));
        $user = auth()->user();

        $account = TranslationAccount::where('admin_token', $token)
            ->orWhere('review_token', $token)
            ->first();

        if (!$account) {
            return back()->withErrors(['token' => __('dashboard.token_invalid')]);
        }

        $role = ($account->admin_token === $token) ? TranslationAccountUser::ROLE_ADMIN : TranslationAccountUser::ROLE_EDITOR;

        TranslationAccountUser::firstOrCreate(
            [
                'account_id' => $account->id_account,
                'user_id' => $user->id,
            ],
            ['role' => $role]
        );

        return redirect()->route('dashboard')
            ->with('success', __('dashboard.migration_success'));
    }

    public function createAccountForm()
    {
        return view('dashboard.create-account');
    }

    public function createAccount(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'public' => ['boolean'],
        ]);

        $account = new TranslationAccount();
        $account->account_name = $request->input('name');
        $account->translation_hash = md5('hash_' . microtime());
        $account->admin_token = null;
        $account->review_token = null;
        $account->public = (bool) $request->input('public', false);
        $account->last_generated = now()->toDateString();
        $account->ips = '[]';
        $account->save();

        TranslationAccountUser::create([
            'account_id' => $account->id_account,
            'user_id' => auth()->id(),
            'role' => TranslationAccountUser::ROLE_ADMIN,
        ]);

        return redirect()->route('dashboard')
            ->with('success', __('dashboard.account_created'));
    }

    public function members(Request $request, $accountId)
    {
        $account = TranslationAccount::findOrFail($accountId);
        $this->authorizeAccountAdmin($account);

        $members = $account->accountUsers()->with('user')->get();

        return view('dashboard.members', compact('account', 'members'));
    }

    public function addMember(Request $request)
    {
        $request->validate([
            'account_id' => ['required', 'exists:translation_accounts,id_account'],
            'email' => ['required', 'email'],
            'role' => ['required', Rule::in(TranslationAccountUser::validRoles())],
        ]);

        $account = TranslationAccount::findOrFail($request->input('account_id'));
        $this->authorizeAccountAdmin($account);

        $user = User::where('email', $request->input('email'))->first();

        if (!$user) {
            return back()->withErrors(['email' => __('dashboard.user_not_found')]);
        }

        if ($account->accountUsers()->where('user_id', $user->id)->exists()) {
            return back()->withErrors(['email' => __('dashboard.user_already_member')]);
        }

        TranslationAccountUser::create([
            'account_id' => $account->id_account,
            'user_id' => $user->id,
            'role' => $request->input('role', TranslationAccountUser::ROLE_REVIEW),
        ]);

        return back()->with('success', __('dashboard.member_added'));
    }

    public function updateMemberRole(Request $request)
    {
        $request->validate([
            'account_id' => ['required', 'exists:translation_accounts,id_account'],
            'user_id' => ['required', 'exists:users,id'],
            'role' => ['required', Rule::in(TranslationAccountUser::validRoles())],
        ]);

        $account = TranslationAccount::findOrFail($request->input('account_id'));
        $this->authorizeAccountAdmin($account);

        $member = TranslationAccountUser::where('account_id', $account->id_account)
            ->where('user_id', $request->input('user_id'))
            ->firstOrFail();

        $member->update(['role' => $request->input('role')]);

        return back()->with('success', __('dashboard.role_updated'));
    }

    public function removeMember(Request $request)
    {
        $request->validate([
            'account_id' => ['required', 'exists:translation_accounts,id_account'],
            'user_id' => ['required', 'exists:users,id'],
        ]);

        $account = TranslationAccount::findOrFail($request->input('account_id'));
        $this->authorizeAccountAdmin($account);

        TranslationAccountUser::where('account_id', $account->id_account)
            ->where('user_id', $request->input('user_id'))
            ->delete();

        return back()->with('success', __('dashboard.member_removed'));
    }

    public function deleteLocaleRecords(Request $request)
    {
        $request->validate([
            'account_id' => ['required', 'exists:translation_accounts,id_account'],
            'locale' => ['required', 'string', Rule::in(GeneralHelper::validLocales())],
        ]);

        $account = TranslationAccount::findOrFail($request->input('account_id'));
        $this->authorizeAccountAdmin($account);

        $deleted = TranslationAccountRecord::where('id_account', $account->id_account)
            ->where('locale', $request->input('locale'))
            ->delete();

        return back()->with('success', __('dashboard.locale_records_deleted'));
    }

    public function deleteAccount(Request $request)
    {
        $request->validate([
            'account_id' => ['required', 'exists:translation_accounts,id_account'],
        ]);

        $account = TranslationAccount::findOrFail($request->input('account_id'));
        $this->authorizeAccountAdmin($account);

        $account->records()->delete();
        $account->accountUsers()->delete();
        $account->delete();

        return redirect()->route('dashboard')->with('success', __('dashboard.account_deleted'));
    }

    public function togglePublic(Request $request)
    {
        $request->validate([
            'account_id' => ['required', 'exists:translation_accounts,id_account'],
            'public' => ['required', 'boolean'],
        ]);

        $account = TranslationAccount::findOrFail($request->input('account_id'));
        $this->authorizeAccountAdmin($account);

        $account->update(['public' => (bool) $request->input('public')]);

        return back()->with('success', __('dashboard.visibility_updated'));
    }

    private function authorizeAccountAdmin(TranslationAccount $account): void
    {
        $pivot = $account->accountUsers()
            ->where('user_id', auth()->id())
            ->first();

        if (!$pivot || $pivot->role !== TranslationAccountUser::ROLE_ADMIN) {
            abort(403, 'Unauthorized');
        }
    }
}
