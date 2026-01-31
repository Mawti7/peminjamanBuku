<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class BukuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('buku')->insert([
            [
                'id_buku' => 1,
                'kode_buku' => 'BK001',
                'judul_buku' => 'Laravel untuk Pemula',
                'penulis' => 'Fahmy',
                'penerbit' => 'Tech Press',
                'tanggal_terbit' => '2023-01-01',
                'kategori_id' => 2,
                'stok' => 10,
                'created_at' => now(),
                'updated_at' => now(),
                'sampul' => '1.jpg',
                    'deskripsi' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Necessitatibus sapiente deserunt nobis earum explicabo magni
                        blanditiis ducimus facere eveniet saepe. Cum possimus quisquam veritatis soluta ea eos quos officiis quam expedita
                        nostrum explicabo eligendi laboriosam nisi voluptates minima unde debitis iusto nihil cupiditate tenetur vero, odio,
                        veniam reiciendis! Tempore omnis, aliquid ex aut laudantium, distinctio enim nesciunt dolore eum modi repellat incidunt.
                        Repellat provident alias ipsum cupiditate commodi, officiis saepe, nulla facere iure quas adipisci sint laboriosam
                        consequatur repellendus totam quis temporibus, in qui? Tenetur fuga molestiae, voluptate ullam minima libero aliquam,
                        veniam assumenda blanditiis exercitationem voluptatibus quos magnam amet consectetur dicta sunt officia ut soluta
                        praesentium neque nisi ratione pariatur. Suscipit iste eos rem aliquid assumenda voluptas omnis quaerat. Architecto
                        ipsam deserunt aspernatur inventore unde est dicta voluptas, odio quam consequatur itaque, quis distinctio modi eos
                        nesciunt. Incidunt, totam nobis! Facere natus et debitis! Earum dolor sunt corporis magni a ea reprehenderit veniam
                        incidunt, quis doloribus laborum at ducimus nisi, illo modi perspiciatis commodi, quaerat harum soluta fugit repellendus
                        repellat nihil. Incidunt illo perspiciatis modi laboriosam nemo tempore voluptatum soluta quas iste asperiores
                        obcaecati, aliquam reiciendis. Tempore iusto officiis ut ullam quos id, odio repellat velit dignissimos repudiandae
                        officia!',
            ],
        ]);
    }
}
