<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$poskos = \App\Models\Posko::all();
$armadas = \App\Models\ArmadaMobil::all();
$kejadians = \App\Models\LaporanKejadian::with('armadaMobils')->get();

$out = "<?php\n\nnamespace Database\Seeders;\n\nuse Illuminate\Database\Seeder;\nuse App\Models\User;\n\nclass DatabaseSeeder extends Seeder\n{\n    public function run(): void\n    {\n";
$out .= "        User::create([\n            'name' => 'Admin User',\n            'email' => 'admin@example.com',\n            'password' => bcrypt('password'),\n        ]);\n\n";

foreach($poskos as $p) {
    $out .= "        \App\Models\Posko::create([\n            'id' => {$p->id},\n            'nama' => '".addslashes($p->nama)."',\n            'alamat' => '".addslashes($p->alamat)."'\n        ]);\n\n";
}

foreach($armadas as $a) {
    $gambar = $a->gambar ? "'".addslashes($a->gambar)."'" : "null";
    $out .= "        \App\Models\ArmadaMobil::create([\n            'id' => {$a->id},\n            'posko_id' => {$a->posko_id},\n            'tipe' => '".addslashes($a->tipe)."',\n            'plat_nomor' => '".addslashes($a->plat_nomor)."',\n            'gambar' => $gambar\n        ]);\n\n";
}

foreach($kejadians as $k) {
    $out .= "        \$k{$k->id} = \App\Models\LaporanKejadian::create([\n            'id' => {$k->id},\n            'posko_id' => {$k->posko_id},\n            'tanggal' => '".addslashes($k->tanggal)."',\n            'lokasi' => '".addslashes($k->lokasi)."',\n            'tingkat_bahaya' => '".addslashes($k->tingkat_bahaya)."'\n        ]);\n";
    $armada_ids = $k->armadaMobils->pluck('id')->toArray();
    if(count($armada_ids) > 0) {
        $ids_str = implode(',', $armada_ids);
        $out .= "        \$k{$k->id}->armadaMobils()->attach([$ids_str]);\n\n";
    }
}

$out .= "    }\n}\n";
file_put_contents('database/seeders/DatabaseSeeder.php', $out);
echo "DatabaseSeeder generated successfully.\n";
