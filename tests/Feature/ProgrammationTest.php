<?php

namespace Tests\Feature;

use App\Models\Programmation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ProgrammationTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_get_programmation(): void
    {
        $response = $this->withHeaders([
            'Authorization' => 'Bearer' . '4|i6WyqUJXB61wxWVPyPAytyZKx2D7W4HhYZVhkOlu48a873f2'
        ])->get('/programmations');

        $response->assertStatus(200);
    }

    public function test_create_programmation(): void
    {
        $programmation = Programmation::factory()->make();
        $response = $this->withHeaders([
            'Authorization' => 'Bearer' . '4|i6WyqUJXB61wxWVPyPAytyZKx2D7W4HhYZVhkOlu48a873f2',
            'X-XSRF-TOKEN' => 'eyJpdiI6IlJPMm5jOTZqb2dQWjVRZ1hvMXFTdEE9PSIsInZhbHVlIjoiRWx4bEd2b0ZRM2FudncyUUZnZEhORGZtckNJMytGTkN5Ylowd1lzdjhhalk4SnB1U0l5M3VOZlFoek0zbzNDWVFUYVlraEt0b0dzUnBFQVZkS0dFZjFlRGZBamYrM3hMYmZaSGhDMmxGRW9DN2RBS0hySEJEMnBHbnpUSXBHcHgiLCJtYWMiOiI2NjE1MmFlN2Y1MTU4NTBmY2VlZmVmNTJjZDhlNGZmZDQ5MWM4ZjI4M2RlOWY5ZTAxNjQ2NjIxOTFjMjQzYjEwIiwidGFnIjoiIn0'
        ])->post('/programmations', [
            'code_ec' => $programmation->code_ec,
            'num_salle' => $programmation->num_salle,
            'code_pers' => $programmation->code_pers,
            'date' => $programmation->date,
            'date_debut' => $programmation->date_debut,
            'date_fin' => $programmation->date_fin,
            'nbre_heure' => $programmation->nbre_heure,
            'statut' => $programmation->statut,
        ]);

        $response->assertStatus(201);
    }

    public function test_update_programmation(): void
    {
        $programmation = Programmation::factory()->create();
        $response = $this->withHeaders([
            'Authorization' => 'Bearer' . '4|i6WyqUJXB61wxWVPyPAytyZKx2D7W4HhYZVhkOlu48a873f2',
        ])->put('programmations/' . $programmation->code_ec . '/' . $programmation->num_salle . '/' . $programmation->code_pers, [
            'statut' => 'Updated Statut',
        ]);

        $response->assertStatus(200);
    }

    public function test_delete_programmation(): void
    {
        $programmation = Programmation::factory()->create();
        $response = $this->withHeaders([
            'Authorization' => 'Bearer' . '4|i6WyqUJXB61wxWVPyPAytyZKx2D7W4HhYZVhkOlu48a873f2',
        ])->delete('programmations/' . $programmation->code_ec . '/' . $programmation->num_salle . '/' . $programmation->code_pers);

        $response->assertStatus(200);
    }
}
