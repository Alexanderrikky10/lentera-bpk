<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Tambahkan username untuk login (menggantikan email pada form masuk).
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username', 50)->nullable()->unique()->after('name');
        });

        $this->backfillUsernames();
    }

    /**
     * Isi username akun lama dari bagian lokal email agar tetap bisa masuk.
     * Contoh: superuser@lentera.test → superuser.
     */
    protected function backfillUsernames(): void
    {
        $used = DB::table('users')
            ->whereNotNull('username')
            ->pluck('username')
            ->map(fn (mixed $value) => Str::lower((string) $value))
            ->all();

        $rows = DB::table('users')
            ->whereNull('username')
            ->select(['id', 'email'])
            ->orderBy('id')
            ->get();

        foreach ($rows as $row) {
            $base = Str::lower((string) preg_replace('/[^A-Za-z0-9._-]+/', '', Str::before((string) $row->email, '@')));

            if ($base === '') {
                $base = 'user'.$row->id;
            }

            $candidate = $base;
            $suffix = 1;

            while (in_array($candidate, $used, true)) {
                $candidate = $base.$suffix;
                $suffix++;
            }

            DB::table('users')->where('id', $row->id)->update(['username' => $candidate]);
            $used[] = $candidate;
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['username']);
            $table->dropColumn('username');
        });
    }
};
