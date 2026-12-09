<?php

namespace App\Http\Requests\Auth;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    /**
     * Batas percobaan login per menit.
     */
    public const MAX_ATTEMPTS = 5;

    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'username' => ['required', 'string', 'max:50'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'username.required' => 'Nama pengguna wajib diisi.',
            'username.max' => 'Nama pengguna tidak boleh lebih dari 50 karakter.',
            'password.required' => 'Kata sandi wajib diisi.',
        ];
    }

    /**
     * Mencoba mengautentikasi kredensial dari permintaan.
     *
     * @throws ValidationException
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        $credentials = [
            'username' => $this->normalizedUsername(),
            'password' => (string) $this->input('password'),
        ];

        if (! Auth::attempt($credentials, $this->boolean('remember'))) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'username' => 'Nama pengguna atau kata sandi tidak cocok.',
            ]);
        }

        if (! Auth::user()->is_active) {
            Auth::logout();

            // Jangan invalidate(): data sesi (URL sebelumnya) dibutuhkan agar
            // pesan kesalahan bisa ditampilkan kembali di halaman login.
            $this->session()->regenerate();
            $this->session()->regenerateToken();

            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'username' => 'Akun ini sedang dinonaktifkan. Hubungi Superuser.',
            ]);
        }

        RateLimiter::clear($this->throttleKey());
    }

    /**
     * Username disimpan dan dicocokkan dalam huruf kecil tanpa spasi tepi.
     */
    protected function normalizedUsername(): string
    {
        return Str::lower(trim((string) $this->input('username')));
    }

    /**
     * Pastikan admin belum melewati batas percobaan login.
     *
     * @throws ValidationException
     */
    protected function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), self::MAX_ATTEMPTS)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'username' => "Terlalu banyak percobaan masuk. Coba lagi dalam {$seconds} detik.",
        ]);
    }

    /**
     * Kunci pembatas percobaan berdasarkan username dan alamat IP.
     */
    protected function throttleKey(): string
    {
        return Str::transliterate(
            $this->normalizedUsername().'|'.$this->ip()
        );
    }
}
