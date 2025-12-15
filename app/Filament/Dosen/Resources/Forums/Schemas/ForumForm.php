<?php

namespace App\Filament\Dosen\Resources\Forums\Schemas;

use App\Models\Dosen;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;

class ForumForm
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
                Hidden::make('user_id')
                    ->default(fn () => Auth::id()),
                RichEditor::make('content')
                    ->required()
                    ->label('Isi Forum')
                    ->toolbarButtons(['bold', 'italic', 'underline', 'bulletList', 'blockquote', 'codeBlock', 'orderedList', 'undo', 'redo', 'link', 'table'])
                    ->required()
                    ->helperText('Ukuran gambar maksimal 4MB'),
            ]);
    }
}
