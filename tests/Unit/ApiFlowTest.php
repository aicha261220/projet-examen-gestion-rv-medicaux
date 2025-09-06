<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class ApiFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_login()
    {
        $this->seed(RoleSeeder::class);
        $this->seed(SpecialiteSeeder::class);

        $res = $this->postJson('/api/register',[
            'name'=>'Pat Test','email'=>'pat@test.com','password'=>'secret123','role'=>'patient'
        ]);
        $res->assertStatus(200)->assertJsonStructure(['token']);
    }
}

