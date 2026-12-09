<?php

namespace App\Http\Controllers;

use App\Http\Requests\User\UserRequest;
use App\Http\Requests\User\UserStatusRequest;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __construct(private readonly UserService $userService) {}

    /**
     * Daftar akun Superuser dan Admin.
     */
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        return view('users.index', [
            'users' => $this->userService->paginate($validated),
            'q' => (string) ($validated['q'] ?? ''),
        ]);
    }

    public function create(): View
    {
        return view('users.create');
    }

    public function store(UserRequest $request): RedirectResponse
    {
        $this->userService->create($request->validated());

        return redirect()
            ->route('users.index')
            ->with('status', 'Akun berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        return view('users.edit', ['account' => $user]);
    }

    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $this->userService->update($user, $request->user(), $request->validated());

        return redirect()
            ->route('users.index')
            ->with('status', 'Akun berhasil diperbarui.');
    }

    /**
     * Aktifkan atau nonaktifkan akun.
     */
    public function updateStatus(UserStatusRequest $request, User $user): RedirectResponse
    {
        $active = $request->boolean('is_active');

        $this->userService->setActive($user, $request->user(), $active);

        return redirect()
            ->route('users.index')
            ->with('status', $active ? 'Akun berhasil diaktifkan.' : 'Akun berhasil dinonaktifkan.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        $this->userService->delete($user, $request->user());

        return redirect()
            ->route('users.index')
            ->with('status', 'Akun berhasil dihapus.');
    }
}
