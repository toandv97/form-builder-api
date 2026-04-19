<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

use Carbon\Carbon;
use App\Models\User;

class FormSeeder extends Seeder
{
    public function run(): void
    {
        $adminId  = 0;
        $now      = Carbon::now();

        // Create a sample active form
        $formData = [
            'title'           => 'Customer Feedback Form',
            'description'     => 'Collect structured customer feedback.',
            'status'          => 'active',
            'current_version' => 1,
            'created_by'      => $adminId,
            'created_at'      => $now,
            'updated_at'      => $now,
        ];

        $formId = DB::table('forms')->insertGetId($formData);

        // create sample fields
        $commonFieldData = [
            'form_id'          => $formId,
            'created_by'       => $adminId,
            'created_at'       => $now,
        ];
        $fullNameFieldData = [
            'label'            => 'Full Name',
            'alias'            => 'full_name',
            'type'             => 'text',
            'required'         => true,
            'default_value'    => null,
            'placeholder'      => 'Your full name',
            'validation_rules'      => json_encode(['minLength' => 2, 'maxLength' => 100]),
            'additional_settings' => null,
            'conditional_logic'=> null,
            'order'            => 0,
        ];

        $ratingFieldData = [
            'label'            => 'Rating',
            'alias'            => 'rating',
            'type'             => 'select',
            'required'         => true,
            'default_value'    => null,
            'additional_settings'      => json_encode([
                'options' => [
                    ['value' => '1', 'label' => '1 - Poor'],
                    ['value' => '2', 'label' => '2 - Fair'],
                    ['value' => '3', 'label' => '3 - Good'],
                    ['value' => '4', 'label' => '4 - Very Good'],
                    ['value' => '5', 'label' => '5 - Excellent'],
                ]
            ]),
            'validation_rules' => null,
            'conditional_logic'=> null,
            'order'            => 1,
        ];

        $commentsFieldData = [
            'label'            => 'Comments',
            'alias'            => 'comments',
            'type'             => 'textarea',
            'required'         => false,
            'default_value'    => null,
            'validation_rules'      => json_encode(['rows' => 4, 'maxLength' => 1000]),
            // Show comments only if rating <= 3
            'conditional_logic'=> json_encode([
                'dependsOn' => 'rating',
                'operator'  => 'less_than',
                'value'     => '4',
            ]),
            'order'            => 2,
        ];

        $visitDateFieldData = [
            'label'            => 'Visit Date',
            'alias'            => 'visit_date',
            'type'             => 'date',
            'required'         => false,
            'default_value'    => null,
            'validation_rules'      => json_encode(['format' => 'Y-m-d', 'maxDate' => Carbon::today()->toDateString()]),
            'additional_settings' => json_encode([]),
            'conditional_logic'=> null,
            'order'            => 3,
        ];

        $fieldNameId = DB::table('form_fields')->insertGetId([...$commonFieldData, ...$fullNameFieldData]);
        $fieldRatingId = DB::table('form_fields')->insertGetId([...$commonFieldData, ...$ratingFieldData]);
        $fieldCommentsId = DB::table('form_fields')->insertGetId([...$commonFieldData, ...$commentsFieldData]);
        $fieldVisitDateId = DB::table('form_fields')->insertGetId([...$commonFieldData, ...$visitDateFieldData]);


        // Initial schema version snapshot
        $formVersionId = DB::table('form_versions')->insertGetId([
            'form_id'         => $formId,
            'version'         => 1,
            'schema_snapshot' => json_encode([
                'title'   => $formData['title'],
                'description'   => $formData['description'],
                'fields'  => [
                    ['id' => $fieldNameId, ...$fullNameFieldData],
                    ['id' => $fieldRatingId, ...$ratingFieldData],
                    ['id' => $fieldCommentsId, ...$commentsFieldData],
                    ['id' => $fieldVisitDateId, ...$visitDateFieldData],
                ],
            ]),
            'created_by' => $adminId,
            'created_at' => $now,
        ]);

        $this->command->info("Seeded sample form: Customer Feedback Form (ID: $formId)");
    }
}

