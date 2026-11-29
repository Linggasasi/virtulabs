<?php

namespace Tests\Feature;

use App\Models\Experiment;
use App\Models\Material;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_adds_the_idempotent_laboratory_and_catalog(): void
    {
        $this->seed();
        $this->seed();

        $this->assertDatabaseCount('users', 0);
        $this->assertDatabaseCount('laboratories', 3);
        $this->assertDatabaseCount('materials', 11);
        $this->assertDatabaseCount('experiments', 11);
        $this->assertDatabaseHas('laboratories', ['slug' => 'fisika']);
        $this->assertDatabaseHas('laboratories', ['slug' => 'kimia']);
        $this->assertDatabaseHas('laboratories', ['slug' => 'biologi']);

        $laboratoryBySimulation = [
            'mechanics-3d' => 'fisika',
            'electromagnetism-3d' => 'fisika',
            'optics-waves-3d' => 'fisika',
            'astronomy-3d' => 'fisika',
            'atomic-orbitals-3d' => 'kimia',
            'molecular-geometry-3d' => 'kimia',
            'organic-crystal-3d' => 'kimia',
            'kinetics-equilibrium-3d' => 'kimia',
            'cell-molecular-3d' => 'biologi',
            'human-anatomy-3d' => 'biologi',
            'botany-ecology-3d' => 'biologi',
        ];

        $experiments = Experiment::query()->with(['laboratory', 'material'])->get();

        $expectedSimulationTypes = array_keys($laboratoryBySimulation);
        sort($expectedSimulationTypes);

        $this->assertSame(
            $expectedSimulationTypes,
            $experiments->pluck('simulation_type')->sort()->values()->all(),
        );

        foreach ($experiments as $experiment) {
            $this->assertNotNull($experiment->material);
            $this->assertSame(
                $laboratoryBySimulation[$experiment->simulation_type],
                $experiment->laboratory->slug,
            );
            $this->assertSame(
                $experiment->laboratory_id,
                $experiment->material->laboratory_id,
            );
        }
    }

    public function test_four_physics_materials_store_structured_json_theory(): void
    {
        $this->seed();

        $titles = [
            'Gelombang & Optik',
            'Listrik & Magnet',
            'Mekanika & Gerak',
            'Tata Surya & Astrofisika',
        ];

        foreach ($titles as $title) {
            $material = Material::query()->where('title', $title)->firstOrFail();
            $theory = json_decode($material->content, true);

            $this->assertIsArray($theory);
            $this->assertArrayHasKey('objective', $theory);
            $this->assertArrayHasKey('overview', $theory);
            $this->assertArrayHasKey('sections', $theory);
            $this->assertArrayHasKey('formulas', $theory);
            $this->assertArrayHasKey('simulation_3d_notes', $theory);
        }
    }

    public function test_four_chemistry_materials_store_structured_json_theory(): void
    {
        $this->seed();

        $titles = [
            'Struktur Atom & Sistem Periodik',
            'Ikatan & Geometri Molekul',
            'Kimia Organik & Kristalografi',
            'Kinetika & Kesetimbangan Kimia',
        ];

        foreach ($titles as $title) {
            $material = Material::query()->where('title', $title)->firstOrFail();
            $theory = json_decode($material->content, true);

            $this->assertIsArray($theory);
            $this->assertArrayHasKey('objective', $theory);
            $this->assertArrayHasKey('overview', $theory);
            $this->assertArrayHasKey('sections', $theory);
            $this->assertArrayHasKey('formulas', $theory);
            $this->assertArrayHasKey('simulation_3d_notes', $theory);
        }
    }

    public function test_three_biology_materials_store_structured_json_theory(): void
    {
        $this->seed();

        $titles = [
            'Anatomi & Fisiologi Manusia',
            'Biologi Sel & Molekuler',
            'Botani & Ekologi',
        ];

        foreach ($titles as $title) {
            $material = Material::query()->where('title', $title)->firstOrFail();
            $theory = json_decode($material->content, true);

            $this->assertIsArray($theory);
            $this->assertArrayHasKey('objective', $theory);
            $this->assertArrayHasKey('overview', $theory);
            $this->assertArrayHasKey('sections', $theory);
            $this->assertArrayHasKey('formulas', $theory);
            $this->assertArrayHasKey('simulation_3d_notes', $theory);
        }
    }
}
