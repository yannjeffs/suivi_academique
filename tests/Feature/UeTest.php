<?php

namespace Tests\Feature;

use App\Models\Ue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class UeTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_get_ue(): void
    {
        $response = $this->withHeaders([
            'Authorization' => 'Bearer' . '4|i6WyqUJXB61wxWVPyPAytyZKx2D7W4HhYZVhkOlu48a873f2'
        ])->get('/ues');

        $response->assertStatus(200);
    }

    public function test_create_ue(): void
    {
        $ue = Ue::factory()->make();
        $response = $this->withHeaders([
            'Authorization' => 'Bearer' . '4|i6WyqUJXB61wxWVPyPAytyZKx2D7W4HhYZVhkOlu48a873f2',
            'X-XSRF-TOKEN' => 'eyJpdiI6IlJPMm5jOTZqb2dQWjVRZ1hvMXFTdEE9PSIsInZhbHVlIjoiRWx4bEd2b0ZRM2FudncyUUZnZEhORGZtckNJMytGTkN5Ylowd1lzdjhhalk4SnB1U0l5M3VOZlFoek0zbzNDWVFUYVlraEt0b0dzUnBFQVZkS0dFZjFlRGZBamYrM3hMYmZaSGhDMmxGRW9DN2RBS0hySEJEMnBHbnpUSXBHcHgiLCJtYWMiOiI2NjE1MmFlN2Y1MTU4NTBmY2VlZmVmNTJjZDhlNGZmZDQ5MWM4ZjI4M2RlOWY5ZTAxNjQ2NjIxOTFjMjQzYjEwIiwidGFnIjoiIn0'
            ])->post('/ues', [
            'code_ue' => $ue->code_ue,
            'label_ue' => $ue->label_ue,
            'desc_ue' => $ue->desc_ue,
        ]);

        

        $response->assertStatus(201);
    }

    public function test_update_ue(): void
    {
        $ue = Ue::factory()->create();
        $response = $this->withHeaders([
            'Authorization' => 'Bearer' . '4|i6WyqUJXB61wxWVPyPAytyZKx2D7W4HhYZVhkOlu48a873f2'
        ])->put('ues/' . $ue->code_ue, [
            'label_ue' => 'Updated Label',
        ]);

        $response->assertStatus(200);
    }

    public function test_delete_ue(): void
    {
        $ue = Ue::factory()->create();
        $response = $this->withHeaders([
            'Authorization' => 'Bearer' . '4|i6WyqUJXB61wxWVPyPAytyZKx2D7W4HhYZVhkOlu48a873f2'
        ])->delete('ues/' . $ue->code_ue);

        $response->assertStatus(200);
    }
}
