<?php

namespace App\Exports;

use App\Models\User;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class UsersExport implements FromCollection, WithHeadings
{
    public function collection(): Collection
    {
        return User::orderByDesc('created_at')->get()->map(function (User $user) {
            return [
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'status' => $user->status,
                'created' => $user->created_at->format('Y-m-d'),
            ];
        });
    }

    public function headings(): array
    {
        return ['Name', 'Email', 'Role', 'Status', 'Created'];
    }
}
