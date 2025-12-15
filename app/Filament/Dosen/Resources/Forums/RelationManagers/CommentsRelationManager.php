<?php

namespace App\Filament\Dosen\Resources\Forums\RelationManagers;

use Filament\Actions\ActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\RichEditor;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Textarea;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class CommentsRelationManager extends RelationManager
{
    protected static string $relationship = 'comments';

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
                TextColumn::make('user.name')->label('Pengirim'),
                TextColumn::make('content')->wrap(),
                TextColumn::make('created_at')->dateTime()->label('Waktu'),
            ])
            ->headerActions([
                CreateAction::make()
                    ->mutateFormDataUsing(fn ($data) => [
                        ...$data,
                        'user_id' => Auth::id(),
                    ])
                    ->visible(fn () => in_array(Auth::user()->role, ['admin', 'dosen'])),
            ])
            ->recordActions([
                ActionGroup::make([
                    ViewAction::make(),
                    EditAction::make(),
                    DeleteAction::make(),
                ])
                ]);
    }
}
