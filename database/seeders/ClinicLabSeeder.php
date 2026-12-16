<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ClinicLabSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    private const ENCOUNTERS = 10_000;

    public function run(): void
    {
        DB::statement(<<<'SQL'
            INSERT INTO tenants (name, code, settings, created_at, updated_at)
            SELECT
                'Tenant' || n,
                'T' || n,
                '{}',
                now(),
                now()
            FROM generate_series(1, 5) AS n;
        SQL);

        DB::statement(<<<'SQL'
            INSERT INTO members(uuid, tenant_id, mrn, first_name, last_name, dob, status, meta, created_at, updated_at)
            SELECT
                gen_random_uuid(),
                (n%5)+1,
                'MRN-' || n,
                'First' || n,
                'Last' || n,
                date '1940-01-01' + (random() * 25000)::int,
                'active',
                '{}',
                now(),
                now()
            FROM generate_series(1, 2000) AS n;
        SQL);

        DB::statement(<<<'SQL'
            INSERT INTO providers(tenant_id, npi, first_name, last_name, specialty, is_active, created_at, updated_at)
            SELECT
                ((n-1)%5)+1,
                lpad(n::text, 10, '0'),
                'Provider' || n,
                'Doctor' || n,
                'Primary Care',
                true,
                now(),
                now()
            FROM generate_series(1, 200) AS n;
        SQL);

        DB::statement(<<<'SQL'
            INSERT INTO encounters (
                tenant_id, member_id, provider_id,
                service_date, status, type, created_at, updated_at
            )
            SELECT
                m.tenant_id,
                m.id,
                NULL,
                date '2024-01-01' + (random() * 700)::int,
                (ARRAY['scheduled', 'completed', 'cancelled'])
                    [1 + floor(random() * 3)::int],
                (ARRAY['awv', 'office_visit', 'telehealth'])
                    [1 + floor(random() * 3)::int],
                now(),
                now()
            FROM generate_series(1, ?::int) AS n
            JOIN members m ON m.id = 1 + (n % 2000)
        SQL, [self::ENCOUNTERS]);

        DB::statement('ANALYZE');

    }
}
