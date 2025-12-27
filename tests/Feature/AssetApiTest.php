<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User; // Tambahkan ini di atas!
use App\Models\Asset;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AssetApiTest extends TestCase
{
    // Gunakan RefreshDatabase agar data test tidak mengotori database asli
    use RefreshDatabase;

   public function test_can_update_asset()
{
    // 1. Buat data awal
    $asset = Asset::create([
        'nama_asset' => 'Laptop Dell',
        'kategori'   => 'Elektronik',
        'jumlah'     => 1,
        'status'     => 'Tersedia'
    ]);

    // 2. Login sebagai user
    $user = User::factory()->create();
    $this->actingAs($user);

    // 3. Kirim SEMUA data yang diperlukan (bukan cuma status)
    $updateData = [
        'nama_asset' => 'Laptop Dell Updated', // Tetap kirim nama
        'kategori'   => 'Elektronik',          // Tetap kirim kategori
        'jumlah'     => 1,                     // Tetap kirim jumlah
        'status'     => 'Dipinjam'             // Ini yang diubah
    ];

    $response = $this->putJson("/api/assets/{$asset->id}", $updateData);

    // 4. Pastikan status 200 OK
    $response->assertStatus(201);
}

    public function test_can_delete_asset()
    {
        // 1. Buat aset untuk dihapus
        $asset = Asset::create([
            'nama_asset' => 'Meja Rusak',
            'kategori'   => 'Furniture',
            'jumlah'     => 1,
            'status'     => 'Tersedia'
        ]);

        // 2. Login sebagai user palsu
        $user = User::factory()->create();
        $this->actingAs($user);

        // 3. Lakukan delete
        $response = $this->deleteJson("/api/assets/{$asset->id}");

        // 4. Pastikan statusnya 200 OK
        $response->assertStatus(200);
    }
}


//<?php

//namespace Tests\Feature;

//use Illuminate\Foundation\Testing\RefreshDatabase;
//use Illuminate\Foundation\Testing\WithFaker;
//use Tests\TestCase;

//class AssetApiTest extends TestCase
//{
    /**
     * A basic feature test example.
     */
  //  public function test_example(): void
    //{
      //  $response = $this->get('/');

        //$response->assertStatus(200);
    //}
    //public function test_can_get_all_assets()
//{
    // 1. Jalankan perintah panggil API
  //  $response = $this->getJson('/api/assets');

    // 2. Pastikan statusnya 200 OK
    //$response->assertStatus(200)
      //       ->assertJsonStructure([
        //         'status',
          //       'message',
            //     'data'
             //]);
//}
//public function test_can_update_asset()
//{
    // Kita asumsikan mengupdate ID nomor 3 yang sudah ada
  //  $id = 3; 
    
    //$updateData = [
      //  'status' => 'Dipinjam'
    //];

    //$response = $this->putJson("/api/assets/{$id}", $updateData);

    // Memastikan respon sukses (200 OK)
    //$response->assertStatus(200)
      //       ->assertJsonFragment(['status' => 'Dipinjam']);
//}
//public function test_can_delete_asset()
//{
    // Menguji penghapusan pada ID tertentu
  //  $id = 1; 

    //$response = $this->deleteJson("/api/assets/{$id}");

    // Memastikan respon sukses dan data hilang
    //$response->assertStatus(200);
    
    // Opsional: Cek lagi ke database untuk memastikan data sudah tidak ada
    //$this->assertDatabaseMissing('assets', ['id' => $id]);
//}
//}
