<?php

namespace App\Filament\Dosen\Resources\Forums\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Support\Facades\Auth;

class RepliesRelationManager extends RelationManager
{
    protected static string $relationship = 'replies';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            RichEditor::make('question_text')
                    ->required()
                    ->label('Questions')
                    ->toolbarButtons(['bold', 'italic', 'underline', 'bulletList', 'blockquote', 'codeBlock', 'orderedList', 'undo', 'redo', 'link', 'table'])
                    ->required()
                    ->helperText('Ukuran gambar maksimal 4MB'),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')->label('Pengguna'),
                TextColumn::make('content')->wrap(),
                TextColumn::make('created_at')->dateTime()->label('Waktu'),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Balas')
                    ->mutateFormDataUsing(fn ($data) => [
                        ...$data,
                        'user_id' => Auth::id(),
                    ])
                    ->visible(fn () =>
                        in_array(Auth::user()->role, ['admin', 'dosen'])
                    ),
            ]);
    }
}
