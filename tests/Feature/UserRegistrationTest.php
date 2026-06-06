<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Database\QueryException;
use Tests\TestCase;
use App\Models\User;

class UserRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register(): void
    {
        $user = User::factory()->create([
            'name'=>'テストユーザー',
            'email'=> 'test@example.com'
        ]);

        $this->assertDatabaseHas('users', [
            'name' => 'テストユーザー',
            'email' => 'test@example.com'
        ]);
    }

    public function test_email_must_be_unique()
    {
        // 既に存在するユーザーを作成
        User::factory()->create([
            'email' => 'tata@example.com'
        ]);

        //この後、同じメールアドレスでユーザーを作成しようとするとエラーになることを確認
        $this->expectException(QueryException::class);

        User::factory()->create([
        'email' => 'tata@example.com',
        ]);
    }
}
