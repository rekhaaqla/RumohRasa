
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->nullable()->unique()->after('name');
        });

        $users = DB::table('users')
            ->select('id', 'name')
            ->orderBy('id')
            ->get();

        foreach ($users as $user) {
            $base = Str::slug($user->name, '_');

            if ($base === '') {
                $base = 'pengguna';
            }

            $base = substr($base, 0, 30);
            $username = $base;
            $counter = 1;

            while (DB::table('users')->where('username', $username)->exists()) {
                $suffix = '_' . $counter++;
                $username = substr($base, 0, 30 - strlen($suffix)) . $suffix;
            }

            DB::table('users')
                ->where('id', $user->id)
                ->update(['username' => $username]);
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['username']);
            $table->dropColumn('username');
        });
    }
};