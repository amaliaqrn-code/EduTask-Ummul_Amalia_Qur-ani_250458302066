<?php

namespace App\Filament\Dosen\Resources\Courses\RelationManagers;

use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DetachAction;
use Filament\Tables\Actions\DetachBulkAction;
use Filament\Forms\Components\FileUpload;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Notifications\Notification;

use Maatwebsite\Excel\Facades\Excel;
use App\Imports\StudentCourseImport;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup as ActionsBulkActionGroup;
use Filament\Actions\DetachAction as ActionsDetachAction;
use Filament\Actions\DetachBulkAction as ActionsDetachBulkAction;
use Illuminate\Support\Facades\Storage;

class MahasiswasRelationManager extends RelationManager
{
    protected static string $relationship = 'mahasiswas';

    public function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('nim')
            ->columns([
                TextColumn::make('nim'),
                TextColumn::make('user.name')->label('Nama'),
                TextColumn::make('major')->label('Jurusan'),
                TextColumn::make('class')->label('Kelas'),
                TextColumn::make('year')->label('Angkatan'),
            ])

            ->headerActions([
                Action::make('import')
                    ->label('Import Mahasiswa')
                    ->icon('heroicon-m-arrow-up-tray')
                    ->form([
                FileUpload::make('file')
                    ->label('Upload Excel')
                    ->required()
                    ->disk('public')
                    ->directory('imports-temp')
                    ->preserveFilenames()
                    ->saveUploadedFileUsing(function ($file) {
                        return $file->store('imports-temp', 'public');
                    })

                    ])
                    ->action(function (array $data) {
                        // Ambil course dari owner record relation manager
                        $course = $this->getOwnerRecord();

                        if (!$course) {
                            Notification::make()
                                ->title('Course tidak ditemukan!')
                                ->danger()
                                ->send();
                            return;
                        }

                        $absolutePath = Storage::disk('public')->path($data['file']);

                        if (! file_exists($absolutePath)) {
                            Notification::make()
                                ->title('File tidak ditemukan!')
                                ->danger()
                                ->send();

                            return;
                        }

                        $import = new StudentCourseImport($course);
                        
                        try {
                            Excel::import($import, $absolutePath);

                            $summary = $import->getSummary();

                            // Hapus file temporary
                            Storage::disk('public')->delete($data['file']);

                            // Tampilkan notifikasi berdasarkan hasil
                            if ($summary['success'] > 0 && empty($summary['errors'])) {
                                Notification::make()
                                    ->title('Import Berhasil!')
                                    ->body("{$summary['success']} mahasiswa berhasil didaftarkan ke course.")
                                    ->success()
                                    ->send();
                            } elseif ($summary['success'] > 0 && !empty($summary['errors'])) {
                                Notification::make()
                                    ->title('Import Selesai dengan Peringatan')
                                    ->body("{$summary['success']} berhasil, {$summary['skipped']} dilewati. Periksa detail error di bawah.")
                                    ->warning()
                                    ->send();
                                    
                                // Tampilkan error detail
                                foreach (array_slice($summary['errors'], 0, 5) as $error) {
                                    Notification::make()
                                        ->title('Error Detail')
                                        ->body($error)
                                        ->danger()
                                        ->send();
                                }
                            } else {
                                Notification::make()
                                    ->title('Import Gagal!')
                                    ->body('Tidak ada data yang berhasil diimport. ' . implode(' | ', array_slice($summary['errors'], 0, 3)))
                                    ->danger()
                                    ->send();
                            }
                            
                        } catch (\Exception $e) {
                            Notification::make()
                                ->title('Error saat import!')
                                ->body($e->getMessage())
                                ->danger()
                                ->send();
                        }
                    })
            ])

            ->recordActions([
                ActionsDetachAction::make()->label('Hapus dari Mata Kuliah'),
            ])

            ->bulkActions([
                ActionsBulkActionGroup::make([
                    ActionsDetachBulkAction::make(),
                ])
            ]);
    }
}
