<?php

namespace App\Console\Commands;
use Illuminate\Support\Facades\Schema;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use App\Models\Status;
use App\Models\Speciality;
use App\Models\SubSpeciality;
use App\Models\Institution;
use App\Models\Practitioner;
use App\Models\Degree;
use App\Models\Qualification;
use App\Models\Contact;

class KmpdcSafeImport extends Command
{
    protected $signature = 'kmpdc:import';
    protected $description = 'Safely imports KMPDC data into database, including practitioners.';

    public function handle()
    {
        $this->info('📂 Importing KMPDC data safely...');
        $dataPath = storage_path('app/kmpdc-data');

        // --- Reference tables ---
        $this->importStatuses($dataPath);
        $this->importSpecialities($dataPath);
        $this->importSubSpecialities($dataPath);
        $this->importInstitutions($dataPath);
        $this->importDegrees($dataPath);

        // --- Practitioners & related data ---
        $this->importPractitioners($dataPath);

        $this->info('✅ KMPDC data import completed successfully!');
    }

    // ---------------- Reference Imports ----------------

    protected function importStatuses($dataPath)
    {
        $path = "{$dataPath}/statuses.json";
        if (!File::exists($path)) {
            return;
        }

        $statuses = json_decode(File::get($path), true);
        foreach ($statuses as $status) {
            $name = is_array($status) ? $status['name'] ?? 'UNKNOWN' : $status;
            Status::firstOrCreate(['name' => $name]);
            $this->info("✅ Imported status: {$name}");
        }
    }

    protected function importSpecialities($dataPath)
    {
        $path = "{$dataPath}/specialities.json";
        if (!File::exists($path)) {
            return;
        }

        $specialities = json_decode(File::get($path), true);
        foreach ($specialities as $speciality) {
            $name = is_array($speciality) ? $speciality['name'] ?? 'UNKNOWN' : $speciality;
            Speciality::firstOrCreate(['name' => $name]);
            $this->info("✅ Imported speciality: {$name}");
        }
    }

    protected function importSubSpecialities($dataPath)
    {
        $path = "{$dataPath}/subspecialities.json";
        if (!File::exists($path)) {
            return;
        }

        $data = json_decode(File::get($path), true);
        foreach ($data as $specialityName => $subList) {
            $speciality = Speciality::firstOrCreate(['name' => trim($specialityName)]);
            if (!is_array($subList)) {
                continue;
            }

            foreach ($subList as $subName) {
                if (empty($subName)) {
                    continue;
                }
                SubSpeciality::firstOrCreate([
                    'name' => trim(html_entity_decode($subName)),
                    'speciality_id' => $speciality->id,
                ]);
                $this->info("✅ Imported sub-speciality: {$subName}");
            }
        }
    }

    protected function importInstitutions($dataPath)
{
    $path = "{$dataPath}/institutions.json";
    if (!File::exists($path)) return;

    $institutions = json_decode(File::get($path), true);

    foreach ($institutions as $inst) {
        $abbrev = is_array($inst) ? ($inst['name'] ?? 'UNKNOWN') : $inst;

        Institution::firstOrCreate(
            ['abbrev' => $abbrev]
        );

        $this->info("✅ Imported institution: {$abbrev}");
    }
}

   protected function importDegrees($dataPath)
{
    $path = "{$dataPath}/degrees.json";
    if (!File::exists($path)) return;

    $degrees = json_decode(File::get($path), true);
    foreach ($degrees as $deg) {
        // if $deg is a string, use it as name and abbrev
        if (is_string($deg)) {
            $name = $deg;
            $abbrev = $deg;
            $description = $deg;
        } else {
            $name = $deg['name'] ?? '';
            $abbrev = $deg['abbreviation'] ?? $name;
            $description = $deg['description'] ?? $name;
        }

        Degree::updateOrCreate(
            ['name' => $name],
            [
                'description' => $description,
                'abbreviation' => $abbrev
            ]
        );

        $this->info("✅ Imported degree: {$name} ({$abbrev})");
    }
}

    // ---------------- Practitioners ----------------

    protected function importPractitioners($dataPath)
{
    $path = "{$dataPath}/practitioners.json";
    if (!File::exists($path)) {
        $this->warn("⚠️ practitioners.json not found, skipping.");
        return;
    }

    $records = json_decode(File::get($path), true);
    if (!is_array($records)) {
        $this->warn("⚠️ Invalid practitioners.json structure");
        return;
    }

    $this->info("👩‍⚕️ Importing " . count($records) . " practitioners...");

    foreach ($records as $row) {
        // --- Ensure required columns exist ---
        if (!Schema::hasColumn('practitioners', 'registration_number')) {
            $this->error("❌ Column 'registration_number' missing in practitioners table!");
            return;
        }

        // --- Resolve foreign keys, fallback to UNKNOWN ---
        $statusId = Status::firstOrCreate(['name' => $row['status'] ?? 'UNKNOWN'])->id;
        $specId = Speciality::firstOrCreate(['name' => $row['speciality'] ?? 'UNKNOWN'])->id;
        $subSpecId = SubSpeciality::firstOrCreate(
            ['name' => $row['sub_speciality'] ?? 'UNKNOWN', 'speciality_id' => $specId]
        )->id;

        // --- Insert practitioner safely ---
$practitioner = Practitioner::updateOrCreate(
    ['registration_number' => $row['registration_number'] ?? null],
    [
        'full_name' => $row['full_name'] ?? 'UNKNOWN',
        'status_id' => $statusId ?? null,
        'speciality_id' => $specId ?? null,
        'sub_speciality_id' => $subSpecId ?? null
    ]
);

// --- Contacts safely ---
if (!empty($row['address']) && Schema::hasColumn('contacts', 'practitioner_id') && Schema::hasColumn('contacts', 'type') && Schema::hasColumn('contacts', 'value')) {
    Contact::updateOrCreate(
        ['practitioner_id' => $practitioner->id, 'type' => 'address'],
        ['value' => $row['address'], 'is_primary' => true]
    );
}

// --- Qualifications safely ---
if (!empty($row['qualifications']) && is_array($row['qualifications'])) {
    foreach ($row['qualifications'] as $qual) {
        $degreeId = Degree::firstOrCreate(
            ['name' => $qual['degree'] ?? 'UNKNOWN'],
            ['abbreviation' => $qual['degree'] ?? 'UNKNOWN', 'description' => $qual['degree'] ?? 'UNKNOWN']
        )->id;

        $institutionId = Institution::firstOrCreate(
            ['abbrev' => $qual['institution'] ?? 'UNKNOWN']
        )->id;

        // Ensure year_awarded is an integer or null
        $yearAwarded = is_numeric($qual['year'] ?? null) ? (int) $qual['year'] : null;

        Qualification::firstOrCreate([
            'practitioner_id' => $practitioner->id,
            'degree_id' => $degreeId,
            'institution_id' => $institutionId,
            'specialization' => $qual['speciality'] ?? null,
            'year_awarded' => $yearAwarded
        ]);
    }
}
        $this->info("✅ Imported practitioner: " . ($row['full_name'] ?? 'UNKNOWN'));
    }
}
}