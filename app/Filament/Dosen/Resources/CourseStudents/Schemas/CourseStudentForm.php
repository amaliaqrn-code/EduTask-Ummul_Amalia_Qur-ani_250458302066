<?php

namespace App\Filament\Dosen\Resources\CourseStudents\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;

class CourseStudentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('course_id')
                    ->label('Mata Kuliah')
                    ->required()
                    ->relationship(
                        name: 'course',
                        titleAttribute: 'name',
                        modifyQueryUsing: fn ($query) =>
                            $query->where('dosen_id', Auth::user()->dosen->id)
                    ),
                Select::make('mahasiswa_id')
                    ->label('Nama Mahasiswa')
                    ->required()
                    ->options(
                        \App\Models\Mahasiswa::query()
                            ->whereHas('user', fn ($q) => $q->where('role', 'mahasiswa'))
                            ->with('user')
                            ->get()
                            ->pluck('user.name', 'id')
                    )
                    ->searchable()
            ]);
    }
}
