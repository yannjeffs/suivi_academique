<?php

namespace Tests\Feature;

use App\Models\Salle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class SalleTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_get_salle(): void
    {
        $response = $this->withHeaders([
            'Authorization' => 'Bearer' . '4|i6WyqUJXB61wxWVPyPAytyZKx2D7W4HhYZVhkOlu48a873f2',
        ])->get('/salles');

        $response->assertStatus(200);
    }

    public function test_create_salle(): void
    {
        $salle = Salle::factory()->make();
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . '4|i6WyqUJXB61wxWVPyPAytyZKx2D7W4HhYZVhkOlu48a873f2',
            'X-XSRF-TOKEN' => 'eyJpdiI6IlJPMm5jOTZqb2dQWjVRZ1hvMXFTdEE9PSIsInZhbHVlIjoiRWx4bEd2b0ZRM2FudncyUUZnZEhORGZtckNJMytGTkN5Ylowd1lzdjhhalk4SnB1U0l5M3VOZlFoek0zbzNDWVFUYVlraEt0b0dzUnBFQVZkS0dFZjFlRGZBamYrM3hMYmZaSGhDMmxGRW9DN2RBS0hySEJEMnBHbnpUSXBHcHgiLCJtYWMiOiI2NjE1MmFlN2Y1MTU4NTBmY2VlZmVmNTJjZDhlNGZmZDQ5MWM4ZjI4M2RlOWY5ZTAxNjQ2NjIxOTFjMjQzYjEwIiwidGFnIjoiIn0'
        ])->post('/salles', [
                    'num_salle' => $salle->num_salle,
                    'contenance' => $salle->contenance,
                    'statut' => $salle->statut,
                ]);

        // Affichez l'erreur complète
        if ($response->status() !== 201) {
            dd($response->json(), $response->content());
        }

        $response->assertStatus(201);
    }

    public function test_update_salle(): void
    {
        $salle = Salle::factory()->create();

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . '4|i6WyqUJXB61wxWVPyPAytyZKx2D7W4HhYZVhkOlu48a873f2', // Notez l'espace après "Bearer"
            'Accept' => 'application/json',
        ])->put('salles/' . $salle->num_salle, [
                    'contenance' => 150,
                ]);

        if ($response->status() !== 200) {
            dd($response->json(), $response->content());
        }

        $response->assertStatus(200);
    }

    public function test_delete_salle(): void
    {
        $salle = Salle::factory()->create();
        $response = $this->withHeaders([
            'Authorization' => 'Bearer' . '4|i6WyqUJXB61wxWVPyPAytyZKx2D7W4HhYZVhkOlu48a873f2',
        ])->delete('salles/' . $salle->num_salle);

        $response->assertStatus(200);
    }
}
