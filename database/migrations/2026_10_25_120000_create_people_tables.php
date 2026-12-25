<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('people', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->timestamps();
        });

        Schema::create('person_title', function (Blueprint $table) {
            $table->foreignId('person_id')->constrained()->cascadeOnDelete();
            $table->foreignId('title_id')->constrained()->cascadeOnDelete();
            $table->string('role', 20);
            $table->unsignedSmallInteger('billing_order')->default(0);

            $table->primary(['title_id', 'person_id', 'role']);
        });

        $now = now();

        foreach (DB::table('titles')->select('id', 'director', 'cast')->orderBy('id')->get() as $title) {
            if (filled($title->director)) {
                $this->attach($title->id, trim($title->director), 'director', 0, $now);
            }

            $names = array_values(array_filter(array_map(
                trim(...),
                explode(',', (string) $title->cast),
            )));

            foreach ($names as $order => $name) {
                $this->attach($title->id, $name, 'actor', $order, $now);
            }
        }

        Schema::table('titles', function (Blueprint $table) {
            $table->dropColumn(['director', 'cast']);
        });
    }

    public function down(): void
    {
        Schema::table('titles', function (Blueprint $table) {
            $table->string('director')->nullable();
            $table->text('cast')->nullable();
        });

        $rows = DB::table('person_title')
            ->join('people', 'people.id', '=', 'person_title.person_id')
            ->orderBy('person_title.billing_order')
            ->get(['person_title.title_id', 'person_title.role', 'people.name']);

        $directors = [];
        $actors = [];

        foreach ($rows as $row) {
            if ($row->role === 'director') {
                $directors[$row->title_id][] = $row->name;
            }

            if ($row->role === 'actor') {
                $actors[$row->title_id][] = $row->name;
            }
        }

        foreach (array_unique([...array_keys($directors), ...array_keys($actors)]) as $titleId) {
            DB::table('titles')->where('id', $titleId)->update([
                'director' => isset($directors[$titleId]) ? implode(', ', $directors[$titleId]) : null,
                'cast' => isset($actors[$titleId]) ? implode(', ', $actors[$titleId]) : null,
            ]);
        }

        Schema::dropIfExists('person_title');
        Schema::dropIfExists('people');
    }

    private function attach(int $titleId, string $name, string $role, int $order, $now): void
    {
        $personId = DB::table('people')->where('name', $name)->value('id');

        if ($personId === null) {
            $personId = DB::table('people')->insertGetId([
                'name' => $name,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        DB::table('person_title')->insert([
            'person_id' => $personId,
            'title_id' => $titleId,
            'role' => $role,
            'billing_order' => $order,
        ]);
    }
};
