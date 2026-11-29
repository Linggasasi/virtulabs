<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VirtuLabUiTest extends TestCase
{
    use RefreshDatabase;

    public function test_virtulab_dashboard_is_accessible(): void
    {
        $response = $this->get(route('virtulab.index'));

        $response->assertOk();
        $response->assertSee('Mekanika & Gerak');
        $response->assertSee('Listrik & Magnet');
        $response->assertSee('Botani & Ekologi');
        $response->assertSee('11 LABS');
        $response->assertSee('illustration-mechanics-3d');
        $response->assertSee('illustration-electromagnetism-3d');
        $response->assertSee('illustration-botany-ecology-3d');
        $response->assertSee('icon-[hugeicons--rocket-01]');
        $response->assertSee('icon-[hugeicons--leaf-01]');

        foreach ([
            'mechanics-3d',
            'electromagnetism-3d',
            'optics-waves-3d',
            'astronomy-3d',
            'atomic-orbitals-3d',
            'molecular-geometry-3d',
            'organic-crystal-3d',
            'kinetics-equilibrium-3d',
            'cell-molecular-3d',
            'human-anatomy-3d',
            'botany-ecology-3d',
        ] as $slug) {
            $response->assertSee('illustration-'.$slug);
            $response->assertSee('<svg class="ill-svg', false);
        }
    }

    public function test_virtulab_lab_pages_render_for_valid_slugs_and_404_for_invalid_slug(): void
    {
        $slugs = [
            'mechanics-3d',
            'electromagnetism-3d',
            'optics-waves-3d',
            'astronomy-3d',
            'atomic-orbitals-3d',
            'molecular-geometry-3d',
            'organic-crystal-3d',
            'kinetics-equilibrium-3d',
            'cell-molecular-3d',
            'human-anatomy-3d',
            'botany-ecology-3d',
        ];

        foreach ($slugs as $slug) {
            $this->get(route('virtulab.lab', $slug))
                ->assertOk()
                ->assertSee('vlSceneViewport')
                ->assertSee('data-lab="'.$slug.'"', false);
        }

        $this->get(route('virtulab.lab', 'unknown-lab'))
            ->assertNotFound();
    }

    public function test_physics_lab_pages_render_their_specific_control_panels(): void
    {
        $this->get(route('virtulab.lab', 'mechanics-3d'))
            ->assertOk()
            ->assertSee('Kecepatan awal');

        $this->get(route('virtulab.lab', 'electromagnetism-3d'))
            ->assertOk()
            ->assertSee('Kuat arus')
            ->assertSee('Jenis muatan');

        $this->get(route('virtulab.lab', 'optics-waves-3d'))
            ->assertOk()
            ->assertSee('Jarak benda')
            ->assertSee('Panjang gelombang');

        $this->get(route('virtulab.lab', 'astronomy-3d'))
            ->assertOk()
            ->assertSee('Kecepatan orbit')
            ->assertSee('Skenario');
    }
}
