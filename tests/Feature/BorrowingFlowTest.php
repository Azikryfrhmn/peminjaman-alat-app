<?php

namespace Tests\Feature;

use App\Models\Borrowing;
use App\Models\Category;
use App\Models\Tool;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class BorrowingFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_redirects_users_by_role(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin-test@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $petugas = User::factory()->create([
            'email' => 'petugas-test@example.com',
            'password' => Hash::make('password'),
            'role' => 'petugas',
        ]);

        $user = User::factory()->create([
            'email' => 'user-test@example.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        $this->post('/login', ['email' => $admin->email, 'password' => 'password'])
            ->assertRedirect('/admin');
        $this->post('/logout');

        $this->post('/login', ['email' => $petugas->email, 'password' => 'password'])
            ->assertRedirect('/petugas');
        $this->post('/logout');

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect('/user');
    }

    public function test_role_access_is_restricted(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $petugas = User::factory()->create(['role' => 'petugas']);
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($admin)->get('/admin')->assertOk();
        $this->actingAs($petugas)->get('/petugas')->assertOk();
        $this->actingAs($user)->get('/user')->assertOk();

        $this->actingAs($user)->get('/admin')->assertForbidden();
        $this->actingAs($user)->get('/petugas')->assertForbidden();
    }

    public function test_user_can_submit_borrowing_request_when_stock_available(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $category = Category::create(['name' => 'Perkakas']);
        $tool = Tool::create([
            'name' => 'Obeng',
            'category_id' => $category->id,
            'stock' => 2,
            'description' => 'Obeng test',
        ]);

        $response = $this->actingAs($user)->post(route('borrowings.store'), [
            'tool_id' => $tool->id,
            'nama_peminjam' => 'Peminjam Test',
            'tanggal_pinjam' => now()->toDateString(),
            'tanggal_kembali' => now()->addDays(2)->toDateString(),
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('borrowings', [
            'user_id' => $user->id,
            'tool_id' => $tool->id,
            'status' => 'menunggu',
        ]);
    }

    public function test_borrowing_cannot_be_created_if_stock_is_empty(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $category = Category::create(['name' => 'Elektronik']);
        $tool = Tool::create([
            'name' => 'Multimeter',
            'category_id' => $category->id,
            'stock' => 0,
            'description' => 'Multimeter test',
        ]);

        $response = $this->actingAs($user)->from('/user')->post(route('borrowings.store'), [
            'tool_id' => $tool->id,
            'nama_peminjam' => 'Peminjam Test',
            'tanggal_pinjam' => now()->toDateString(),
            'tanggal_kembali' => now()->addDays(2)->toDateString(),
        ]);

        $response->assertSessionHasErrors('tool_id');
        $this->assertDatabaseMissing('borrowings', [
            'user_id' => $user->id,
            'tool_id' => $tool->id,
        ]);
    }

    public function test_petugas_can_approve_and_reject_valid_borrowing_flow(): void
    {
        $petugas = User::factory()->create(['role' => 'petugas']);
        $user = User::factory()->create(['role' => 'user']);
        $category = Category::create(['name' => 'Keamanan']);
        $tool = Tool::create([
            'name' => 'Helm Safety',
            'category_id' => $category->id,
            'stock' => 2,
            'description' => 'Helm test',
        ]);

        $borrowing = Borrowing::create([
            'user_id' => $user->id,
            'tool_id' => $tool->id,
            'status' => 'menunggu',
            'tanggal_pengajuan' => now(),
        ]);

        $this->actingAs($petugas)
            ->post(route('petugas.borrowings.approve', $borrowing))
            ->assertSessionHasNoErrors();

        $borrowing->refresh();
        $this->assertSame('dipinjam', $borrowing->status);
        $this->assertSame(1, $tool->fresh()->stock);

        $rejectedBorrowing = Borrowing::create([
            'user_id' => $user->id,
            'tool_id' => $tool->id,
            'status' => 'menunggu',
            'tanggal_pengajuan' => now(),
        ]);

        $this->actingAs($petugas)
            ->post(route('petugas.borrowings.reject', $rejectedBorrowing), [
                'alasan_ditolak' => 'Dokumen belum lengkap',
            ])
            ->assertSessionHasNoErrors();

        $rejectedBorrowing->refresh();
        $this->assertSame('ditolak', $rejectedBorrowing->status);
        $this->assertNotNull($rejectedBorrowing->tanggal_ditolak);
    }

    public function test_user_can_request_return_and_petugas_can_complete_it(): void
    {
        $petugas = User::factory()->create(['role' => 'petugas']);
        $user = User::factory()->create(['role' => 'user']);
        $category = Category::create(['name' => 'Perawatan']);
        $tool = Tool::create([
            'name' => 'Kompresor Mini',
            'category_id' => $category->id,
            'stock' => 1,
            'description' => 'Kompresor test',
        ]);

        $borrowing = Borrowing::create([
            'user_id' => $user->id,
            'tool_id' => $tool->id,
            'nama_peminjam' => 'Peminjam Test',
            'status' => 'dipinjam',
            'tanggal_pengajuan' => now()->subDays(2),
            'tanggal_disetujui' => now()->subDay(),
            'tanggal_pinjam' => now()->subDay()->toDateString(),
            'tanggal_kembali' => now()->addDays(2)->toDateString(),
        ]);

        $this->actingAs($user)
            ->post(route('borrowings.return', $borrowing))
            ->assertSessionHasNoErrors();

        $borrowing->refresh();
        $this->assertSame('pengembalian', $borrowing->status);

        $this->actingAs($petugas)
            ->post(route('petugas.borrowings.complete', $borrowing))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseMissing('borrowings', [
            'id' => $borrowing->id,
        ]);
        $this->assertSame(2, $tool->fresh()->stock);
    }
}
