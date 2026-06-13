<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use League\Csv\Reader;
use App\Models\User;

class ImportUsers extends Command
{
    protected $signature = 'users:import {file : Path to CSV file}';
    protected $description = 'Import users from CSV. Expects columns matching users table. Existing passwords should be MD5 and will be stored in legacy_password.';

    public function handle()
    {
        $path = $this->argument('file');

        if (!file_exists($path) || !is_readable($path)) {
            $this->error("File not found or not readable: {$path}");
            return 1;
        }

        // Use league/csv if available; otherwise fallback to simple parsing
        if (class_exists(Reader::class)) {
            $csv = Reader::createFromPath($path, 'r');
            $csv->setHeaderOffset(0);
            $records = $csv->getRecords();
        } else {
            $handle = fopen($path, 'r');
            $headers = fgetcsv($handle);
            $records = [];
            while (($row = fgetcsv($handle)) !== false) {
                $records[] = array_combine($headers, $row);
            }
            fclose($handle);
        }

        $count = 0;
        foreach ($records as $row) {
            // map row keys directly; allow missing fields
            $data = [];
            // TODO update fields to correspond input CSV format
            $fields = ['nickname','email','phone','password','real_name','bio','contact','note','role','banned','must_change_password','untrusted','remember_token','created_at','updated_at'];
            foreach ($fields as $f) {
                if (array_key_exists($f, $row)) {
                    $data[$f] = $row[$f];
                }
            }

            // if password present in CSV, assume it's MD5 legacy and store in legacy_password
            if (!empty($data['password'])) {
                $data['legacy_password'] = $data['password'];
                unset($data['password']);
            }

            // cast booleans
            foreach (['banned','must_change_password','untrusted'] as $b) {
                if (isset($data[$b])) {
                    $data[$b] = in_array(strtolower($data[$b]), ['1','true','yes'], true);
                }
            }

            // create or update by email
            if (!empty($data['email'])) {
                $user = User::where('email', $data['email'])->first();
                if ($user) {
                    $user->fill($data);
                    $user->save();
                } else {
                    User::create($data + ['untrusted' => $data['untrusted'] ?? true]);
                }
                $count++;
            }
        }

        $this->info("Imported/updated {$count} users.");
        return 0;
    }
}
