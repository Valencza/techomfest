<?php

namespace App\Imports;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Validators\Failure;
use Maatwebsite\Excel\Concerns\WithValidation;

class UsersImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnFailure
{
    use SkipsFailures;

    // To store failures and return them to the controller
    public $validationFailures = [];

    /**
     * Validate the columns in the file
     */
    public function headingRow(): int
    {
        return 1; // Assuming the header row is the first row
    }

    public function model(array $row)
    {
        return new User([
            'email' => $row['email'],
            'nama' => $row['nama'],
            'password' => Hash::make($row['password']),
            'nomor_induk' => $row['nim'],
            'level' => $row['level'],
        ]);
    }

    /**
     * Define validation rules for each row
     */
    public function rules(): array
    {
        return [
            '*.email' => 'required|email|unique:users,email',
            '*.nama' => 'required|string|max:255',
            '*.password' => 'required|string|min:6',
            '*.nim' => 'required',
            '*.level' => 'required', // Assuming only specific roles are allowed
        ];
    }

    /**
     * Handle validation failures
     */
    public function onFailure(Failure ...$failures)
    {
        // Store the validation failures with row and error messages
        foreach ($failures as $failure) {
            $this->validationFailures[] = [
                'row' => $failure->row(), // Row where error occurred
                'attribute' => $failure->attribute(), // Field name that caused error
                'errors' => $failure->errors(), // Error messages
            ];
        }
    }

    /**
     * Return validation failures to the controller
     */
    public function getFailures()
    {
        return $this->validationFailures;
    }
}
