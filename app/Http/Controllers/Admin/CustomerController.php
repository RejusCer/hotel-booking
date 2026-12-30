<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate(['q' => ['nullable', 'string', 'max:255']]);
        $customers = User::where('role', UserRole::Customer)->withCount('reservations')
            ->when($request->filled('q'), fn ($query) => $query->whereAny(['name', 'email'], 'like', '%'.$request->q.'%'))
            ->orderBy('name')->orderBy('id')->paginate(15)->withQueryString();

        return view('admin.customers.index', compact('customers'));
    }

    public function show(User $customer): View
    {
        abort_unless($customer->role === UserRole::Customer, 404);

        return view('admin.customers.show', [
            'customer' => $customer,
            'reservations' => $customer->reservations()->with(['room', 'user'])->orderByDesc('check_in')->orderByDesc('id')->paginate(10),
        ]);
    }

    public function update(Request $request, User $customer): RedirectResponse
    {
        abort_unless($customer->role === UserRole::Customer, 404);
        $customer->fill($request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique(User::class)->ignore($customer)],
        ]));
        if ($customer->isDirty('email')) {
            $customer->email_verified_at = null;
        }
        $customer->save();

        return to_route('admin.customers.show', $customer)->with('status', 'Customer details updated.');
    }
}
