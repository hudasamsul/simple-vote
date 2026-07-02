<?php

namespace App\Services;

use App\Models\Election;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class ElectionService
{
    public function getAll(): LengthAwarePaginator
    {
        return Election::latest()->paginate(10);
    }

    public function store(array $data): Election
    {
        return Election::create([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'is_active' => false,
        ]);
    }

    public function update(Election $election, array $data): Election
    {
        $election->update([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
        ]);

        return $election;
    }

    public function delete(Election $election): void
    {
        $election->delete();
    }

    public function activate(Election $election): void
    {
        DB::transaction(function () use ($election) {

            Election::query()->update([
                'is_active' => false,
            ]);

            $election->update([
                'is_active' => true,
            ]);
        });
    }
}
