Untuk membuat user dengan role admin, cara pembuatannya khusus dengan manual seperti dibawah ini, jalankan di terminal vscode untuk php:

step 1
php artisan tinker

step 2
User::create([
    'name' => 'Admin',
    'email' => 'admin@gmail.com',
    'password' => bcrypt('123456'),
    'real_password' => '123456',
    'role' => 'admin'
]);
