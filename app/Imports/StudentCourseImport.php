<?php

namespace App\Imports;

use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;

class StudentCourseImport implements ToCollection, WithHeadingRow, SkipsEmptyRows
{
    protected $course;
    public $errors = [];
    public $successCount = 0;
    public $skippedCount = 0;

    public function __construct($course)
    {
        $this->course = $course;
    }

    public function collection(Collection $rows)
    {
        foreach ($rows as $index => $row) {
            $rowNumber = $index + 2; // +2 karena row 1 adalah header, index mulai dari 0

            try {
                // Skip baris yang benar-benar kosong
                if (empty(array_filter($row->toArray()))) {
                    continue;
                }

                // Remove null keys and normalize (handle kolom kosong di Excel)
                $row = collect($row)
                    ->filter(function ($value, $key) {
                        return !is_null($key) && trim($key) !== '';
                    })
                    ->mapWithKeys(function ($value, $key) {
                        return [strtolower(trim($key)) => $value];
                    });

                // Validasi data wajib
                if (!$row->has('nim') || !$row->has('name') || empty($row['nim']) || empty($row['name'])) {
                    $availableKeys = implode(', ', $row->keys()->toArray());
                    $this->errors[] = "Baris {$rowNumber}: NIM dan Nama wajib diisi. Kolom tersedia: [{$availableKeys}]";
                    $this->skippedCount++;
                    continue;
                }

                // Trim dan bersihkan data
                $nim = trim((string)$row['nim']);
                $name = trim((string)$row['name']);
                $major = isset($row['major']) && !empty($row['major']) ? trim((string)$row['major']) : null;
                $class = isset($row['class']) && !empty($row['class']) ? trim((string)$row['class']) : null;
                $year = isset($row['year']) && !empty($row['year']) ? trim((string)$row['year']) : null;

                // Cari mahasiswa berdasarkan NIM
                $student = Mahasiswa::where('nim', $nim)->first();

                if (!$student) {
                    // Jika mahasiswa belum ada, buat user terlebih dahulu
                    $user = User::where('email', $nim . '@student.ac.id')->first();
                    
                    if (!$user) {
                        $user = User::create([
                            'name' => $name,
                            'email' => $nim . '@student.ac.id',
                            'password' => Hash::make($nim), // Default password = NIM
                            'role' => 'mahasiswa',
                        ]);
                    }

                    // Buat data mahasiswa baru
                    $student = Mahasiswa::create([
                        'user_id' => $user->id,
                        'nim' => $nim,
                        'major' => $major,
                        'class' => $class,
                        'year' => $year,
                        'total_points' => 0,
                    ]);
                } else {
                    // Update data mahasiswa jika sudah ada (opsional)
                    $student->update([
                        'major' => $major ?? $student->major,
                        'class' => $class ?? $student->class,
                        'year' => $year ?? $student->year,
                    ]);
                    
                    // Update nama di tabel users jika ada perubahan
                    if ($student->user && !empty($name)) {
                        $student->user->update(['name' => $name]);
                    }
                }

                // Cek apakah sudah terdaftar di course ini
                $isEnrolled = $this->course->mahasiswas()->where('mahasiswa_id', $student->id)->exists();

                if ($isEnrolled) {
                    $this->errors[] = "Baris {$rowNumber}: Mahasiswa {$nim} sudah terdaftar di course ini";
                    $this->skippedCount++;
                    continue;
                }

                // Attach mahasiswa ke course
                $this->course->mahasiswas()->attach($student->id);
                $this->successCount++;

            } catch (\Exception $e) {
                $this->errors[] = "Baris {$rowNumber}: Error - " . $e->getMessage();
                $this->skippedCount++;
            }
        }
    }

    public function getSummary()
    {
        return [
            'success' => $this->successCount,
            'skipped' => $this->skippedCount,
            'errors' => $this->errors,
        ];
    }
}
