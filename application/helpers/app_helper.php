
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
|--------------------------------------------------------------------------
| Helper Format Rupiah
|--------------------------------------------------------------------------
*/
function rupiah($angka)
{
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

/*
|--------------------------------------------------------------------------
| Helper URL Gambar Produk
|--------------------------------------------------------------------------
*/
function gambar_url($gambar = NULL)
{
    if (empty($gambar)) {
        return base_url('assets/img/no-image.png');
    }

    return base_url('assets/img/produk/' . $gambar);
}

/*
|--------------------------------------------------------------------------
| Helper Pesan Validasi Bahasa Indonesia
|--------------------------------------------------------------------------
*/
function val_message_id()
{
    return array(
        'required' =>
            '%s wajib diisi.',

        'min_length' =>
            '%s minimal harus memiliki %s karakter.',

        'max_length' =>
            '%s maksimal hanya boleh memiliki %s karakter.',

        'is_unique' =>
            '%s sudah digunakan. Gunakan data lain.',

        'alpha_numeric' =>
            '%s hanya boleh berisi huruf dan angka.',

        'greater_than' =>
            '%s harus lebih besar dari %s.',

        'greater_than_equal_to' =>
            '%s harus lebih besar atau sama dengan %s.',

        'integer' =>
            '%s harus berupa angka bulat.',

        'in_list' =>
            '%s memiliki pilihan yang tidak valid.'
    );
}
