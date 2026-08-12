<?php
declare(strict_types=1);
namespace Tests\Feature;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
final class AuthenticationTest extends TestCase
{
 use RefreshDatabase;
 public function test_login_page_is_available():void{$this->get('/login')->assertOk();}
 public function test_active_user_can_login():void{$u=User::create(['name'=>'Admin','email'=>'admin@test.local','password'=>'password','role'=>'admin','is_active'=>true]);$this->post('/login',['email'=>$u->email,'password'=>'password'])->assertRedirect('/');$this->assertAuthenticatedAs($u);}
}
