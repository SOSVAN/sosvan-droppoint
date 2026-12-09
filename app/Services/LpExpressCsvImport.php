<?php

namespace App\Services;

use App\Models\City;
use App\Models\DropPoint;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class LpExpressCsvImport
{
    private int $imported = 0;
    private int $skipped = 0;
    private array $errors = [];

    public function import(string $filePath, array $cities, string $type = 'udrop'): array
    {
        if (!file_exists($filePath)) {
            throw new \Exception('CSV failas nerastas');
        }

        // Read CSV properly with fgetcsv
        $csvData = [];
        if (($handle = fopen($filePath, 'r')) !== false) {
            // Skip BOM if present
            if (fgets($handle, 4) !== "\xef\xbb\xbf") {
                rewind($handle);
            }
            
            while (($row = fgetcsv($handle, 0, ',')) !== false) {
                $csvData[] = $row;
            }
            fclose($handle);
        }

        if (empty($csvData)) {
            throw new \Exception('CSV failas tuščias');
        }

        $headers = array_shift($csvData); // Remove header row
        
        // Remove BOM from first header if exists
        if (isset($headers[0])) {
            $headers[0] = preg_replace('/^\x{FEFF}/u', '', $headers[0]);
        }

        DB::beginTransaction();

        try {
            foreach ($csvData as $row) {
                $this->processRow($headers, $row, $cities, $type);
            }

            DB::commit();

            return [
                'success' => true,
                'imported' => $this->imported,
                'skipped' => $this->skipped,
                'errors' => $this->errors,
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    private function processRow(array $headers, array $row, array $cities, string $type): void
    {
        // Skip empty rows
        if (empty($row) || (count($row) === 1 && empty($row[0]))) {
            return;
        }

        // Fix rows with extra columns (merge extra columns into comment field)
        $headerCount = count($headers);
        $rowCount = count($row);
        
        if ($rowCount > $headerCount) {
            // Merge extra columns into the last column (comment)
            $extraColumns = array_slice($row, $headerCount - 1);
            $row = array_slice($row, 0, $headerCount - 1);
            $row[] = implode(', ', $extraColumns);
        } elseif ($rowCount < $headerCount) {
            // Skip rows with too few columns
            $this->errors[] = "Praleista eilutė su per mažai stulpelių";
            $this->skipped++;
            return;
        }

        // Map CSV columns
        $rowData = array_combine($headers, $row);

        // Filter only Lithuania
        if (!isset($rowData['countryCode']) || $rowData['countryCode'] !== 'LT') {
            $this->skipped++;
            return;
        }

        // Filter by selected cities
        $cityName = trim($rowData['city'] ?? '');
        if (!in_array($cityName, $cities)) {
            $this->skipped++;
            return;
        }

        // Find or create city
        $city = City::firstOrCreate(['name' => $cityName]);

        // Check if drop point already exists
        $dropPointCode = $rowData['id'] ?? null;
        if (empty($dropPointCode)) {
            $this->errors[] = "Praleistas įrašas be kodo: {$rowData['name']}";
            $this->skipped++;
            return;
        }

        // Check if already exists
        if (DropPoint::where('drop_point_code', $dropPointCode)->exists()) {
            $this->skipped++;
            return;
        }

        // Create user and drop point
        $user = $this->createUser($rowData, $cityName);
        $this->createDropPoint($user, $rowData, $city, $type);

        $this->imported++;
    }

    private function createUser(array $rowData, string $cityName): User
    {
        $terminalName = $rowData['name'] ?? 'Terminal';
        $userName = $this->sanitizeUserName($terminalName);
        $email = strtolower($userName) . '@lpexpress.lt';

        // Make sure email is unique
        $counter = 1;
        while (User::where('email', $email)->exists()) {
            $email = strtolower($userName) . $counter . '@lpexpress.lt';
            $counter++;
        }

        $user = User::create([
            'name' => $terminalName,
            'surname' => $cityName,
            'email' => $email,
            'phone' => '+370' . rand(60000000, 69999999),
            'password' => Hash::make(Str::random(16)),
            'is_email_verified' => true,
        ]);

        // Assign DropPoint role
        $dropPointRole = Role::where('name', 'DropPoint')->first();
        if ($dropPointRole) {
            $user->assignRole($dropPointRole);
        }

        return $user;
    }

    private function createDropPoint(User $user, array $rowData, City $city, string $type): void
    {
        $latitude = $rowData['latitude'] ?? null;
        $longitude = $rowData['longitude'] ?? null;

        $coordinates = null;
        if ($latitude && $longitude) {
            $coordinates = [
                'latitude' => (float) $latitude,
                'longitude' => (float) $longitude,
            ];
        }

        DropPoint::create([
            'user_id' => $user->id,
            'type' => $type,
            'city' => $city->id,
            'address' => $rowData['address'] ?? 'N/A',
            'zip_code' => $rowData['postalCode'] ?? '00000',
            'drop_point_code' => $rowData['id'],
            'coordinates' => $coordinates,
            'is_active' => true,
        ]);
    }

    private function sanitizeUserName(string $name): string
    {
        // Remove special characters and spaces, keep only alphanumeric
        $name = preg_replace('/[^a-zA-Z0-9\s]/', '', $name);
        $name = preg_replace('/\s+/', '', $name);
        return substr($name, 0, 30);
    }
}

